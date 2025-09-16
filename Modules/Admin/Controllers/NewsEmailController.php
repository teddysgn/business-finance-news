<?php

namespace Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Modules\Admin\Models\EmailList;
use Modules\Admin\Models\EmailListSend;
use Modules\Admin\Models\EmailTemplate;
use Modules\News\Models\News;
use Modules\Admin\Jobs\SendNewsEmailJob;

class NewsEmailController extends MasterAdminController
{
    public function __construct()
    {
        // Apply permission middleware for news email management
        $this->middleware('permission:news_email.view')->only(['index', 'history', 'getNewsForSelect2']);
        $this->middleware('permission:news_email.send')->only(['sendNewsEmail', 'testQueue']);
    }

    /**
     * Hiển thị form gửi email tin tức
     */
    public function index()
    {
        try {
            // Lấy danh sách tin tức (giới hạn 20 tin mới nhất để tối ưu performance)
            $newsList = News::where('is_show', 1)
                ->orderBy('created_at', 'desc')
                ->select('id', 'title', 'picture', 'created_at')
                ->limit(20)
                ->get();

            // Lấy danh sách template email
            $templates = EmailTemplate::active()
                ->select('id', 'title', 'content')
                ->orderBy('title', 'asc')
                ->get();

            // Đếm số lượng email trong danh sách
            $emailCount = EmailList::countActiveEmails();

            return view('Admin::news-email.index', compact('newsList', 'templates', 'emailCount'));
        } catch (\Exception $e) {
            Log::error('Error loading news email form: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra khi tải trang. Vui lòng thử lại!');
        }
    }

    /**
     * Xử lý gửi email tin tức
     */
    public function sendNewsEmail(Request $request)
    {
        try {
            // Validate dữ liệu
            $validated = $request->validate([
                'news_ids' => 'required|array|min:1',
                'news_ids.*' => 'exists:news,id',
                'template_id' => 'required|exists:template_email,id',
                'custom_subject' => 'nullable|string|max:255',
                'delay_minutes' => 'nullable|integer|min:1|max:60'
            ], [
                'news_ids.required' => 'Vui lòng chọn ít nhất một tin tức!',
                'news_ids.min' => 'Vui lòng chọn ít nhất một tin tức!',
                'news_ids.*.exists' => 'Tin tức được chọn không hợp lệ!',
                'template_id.required' => 'Vui lòng chọn template email!',
                'template_id.exists' => 'Template email không hợp lệ!',
                'custom_subject.max' => 'Tiêu đề email không được vượt quá 255 ký tự!',
                'delay_minutes.integer' => 'Thời gian trễ phải là số nguyên!',
                'delay_minutes.min' => 'Thời gian trễ tối thiểu là 1 phút!',
                'delay_minutes.max' => 'Thời gian trễ tối đa là 60 phút!'
            ]);

            // Lấy danh sách email
            $emailList = EmailList::getActiveEmails();

            if ($emailList->isEmpty()) {
                return back()->with('error', 'Không có email nào trong danh sách để gửi!');
            }

            // Lấy tin tức được chọn
            $selectedNews = News::with('category')->whereIn('id', $validated['news_ids'])
                ->where('is_show', 1)
                ->get();

            if ($selectedNews->isEmpty()) {
                return back()->with('error', 'Không tìm thấy tin tức hợp lệ để gửi!');
            }

            // Lấy template email
            $emailTemplate = EmailTemplate::findOrFail($validated['template_id']);

            // Tạo nội dung email
            $emailContent = $this->generateEmailContent($selectedNews, $emailTemplate);

            // Tạo tiêu đề email
            $emailSubject = $validated['custom_subject'] ?? $emailTemplate->subject ?? 'Bản tin tin tức mới nhất';

            // Tạo log gửi email
            $emailLog = EmailListSend::createEmailLog(
                $emailTemplate->id,
                $emailList->pluck('email')->toArray(),
                $emailList->pluck('email')->toArray(),
                'Gửi tin tức: ' . $selectedNews->pluck('title')->implode(', '),
                $emailSubject,
                $emailContent,
                time()
            );

            // Thiết lập thời gian trễ (mặc định 1 phút)
            $delayMinutes = $validated['delay_minutes'] ?? 1;

            // Tạo job để gửi email
            $job = new SendNewsEmailJob(
                $emailList->toArray(),
                $emailSubject,
                $emailContent,
                $selectedNews->toArray(),
                $emailLog->id,
                Auth::user()->name ?? 'Admin'
            );

            // Dispatch job với delay
            if ($delayMinutes > 0) {
                Queue::later(now()->addMinutes($delayMinutes), $job);
            } else {
                // Gửi ngay lập tức nếu không có delay
                Queue::push($job);
            }

            // Log hoạt động
            Log::info('News email job created', [
                'admin_user' => Auth::user()->name ?? 'Unknown',
                'news_count' => count($selectedNews),
                'email_count' => count($emailList),
                'template_id' => $emailTemplate->id,
                'delay_minutes' => $delayMinutes,
                'job_id' => $emailLog->id
            ]);

            return back()->with(
                'success',
                "Đã tạo công việc gửi email thành công! " .
                    "Sẽ gửi " . count($selectedNews) . " tin tức đến " . count($emailList) . " email " .
                    ($delayMinutes > 0 ? "sau " . $delayMinutes . " phút nữa." : "ngay bây giờ.")
            );
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error sending news email: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return back()->with('error', 'Có lỗi xảy ra khi tạo công việc gửi email. Vui lòng thử lại!');
        }
    }

    /**
     * Tạo nội dung email từ tin tức và template
     */
    private function generateEmailContent($newsList, $emailTemplate)
    {
        $newsContent = '';

        foreach ($newsList as $news) {
            $newsUrl = route('news.detail', [$news->category->friendly_link, $news->friendly_link]);
            $imageUrl = $news->picture ? route('uploads', $news->picture) : '';

            $newsContent .= '<div style="margin-bottom: 30px; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">';

            if ($imageUrl) {
                $newsContent .= '<div style="text-align: center; margin-bottom: 15px;">';
                $newsContent .= '<img src="' . $imageUrl . '" alt="' . htmlspecialchars($news->title) . '" style="max-width: 100%; height: auto; border-radius: 4px;">';
                $newsContent .= '</div>';
            }

            $newsContent .= '<h3 style="margin: 0 0 10px 0; color: #333;">';
            $newsContent .= '<a href="' . $newsUrl . '" style="color: #2563eb; text-decoration: none;">' . htmlspecialchars($news->title) . '</a>';
            $newsContent .= '</h3>';

            if ($news->description) {
                $newsContent .= '<p style="margin: 0 0 10px 0; color: #666; line-height: 1.5;">' . strip_tags($news->description) . '</p>';
            }

            $newsContent .= '<p style="margin: 0; text-align: right;">';
            $newsContent .= '<a href="' . $newsUrl . '" style="color: #2563eb; text-decoration: none; font-weight: bold;">Đọc tiếp →</a>';
            $newsContent .= '</p>';

            $newsContent .= '</div>';
        }

        // Thay thế biến trong template
        $variables = [
            'news_content' => $newsContent,
            'news_count' => count($newsList),
            'company_name' => config('app.name', 'WebNews'),
            'site_url' => url('/'),
            'current_date' => now()->format('d/m/Y'),
            'current_year' => now()->year,
            'unsubscribe_url' => route('admin.news-email.unsubscribe')
        ];

        $content = $emailTemplate->content;
        foreach ($variables as $key => $value) {
            $content = str_replace('@{{ ' . $key . ' }}', $value, $content);
        }

        return $content;
    }

    /**
     * API lấy danh sách tin tức cho Select2
     */
    public function getNewsForSelect2(Request $request)
    {
        // Lấy keyword, trim khoảng trắng
        $search = trim($request->query('search', ''));

        // Số kết quả tối đa
        $limit = 20;

        // Query: chỉ những tin đang hiển thị và title/description khớp keyword
        $items = News::select('id', 'title', 'picture', 'content', 'created_at')
            ->where('is_show', 1)
            ->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('content', 'LIKE', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        // Format cho Select2
        $results = $items->map(function ($item) {
            return [
                'id'         => $item->id,
                'text'       => $item->title,  // Select2 dùng trường text để hiển thị
                'title'      => $item->title,
                'image'      => $item->picture
                    ? asset("uploads/{$item->picture}")
                    : asset('images/default-news.jpg'),
                'excerpt'    => Str::limit(strip_tags($item->description), 100, '...'),
                'created_at' => $item->created_at->format('d/m/Y H:i'),
            ];
        });

        return response()->json([
            'data'     => $results,
        ]);
    }

    /**
     * Xem lịch sử gửi email
     */
    public function history()
    {
        try {
            $emailHistory = EmailListSend::visible()
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            return view('Admin::news-email.history', compact('emailHistory'));
        } catch (\Exception $e) {
            Log::error('Error loading email history: ' . $e->getMessage());

            return back()->with('error', 'Có lỗi xảy ra khi tải lịch sử email!');
        }
    }

    /**
     * Test queue system
     */
    public function testQueue()
    {
        try {
            // Tạo một test job đơn giản
            $testJob = new \Modules\Admin\Jobs\SendNewsEmailJob(
                [['email' => 'test@example.com', 'fullname' => 'Test User']],
                'Test Email',
                '<h1>Test Email Content</h1><p>This is a test email to check if queue is working.</p>',
                [],
                0,
                'Test Admin'
            );

            // Dispatch job ngay lập tức
            Queue::push($testJob);

            Log::info('Test queue job dispatched');

            return response()->json([
                'success' => true,
                'message' => 'Test job đã được tạo thành công. Kiểm tra logs để xem kết quả.'
            ]);
        } catch (\Exception $e) {
            Log::error('Test queue failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
}
