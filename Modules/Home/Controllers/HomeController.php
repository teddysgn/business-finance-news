<?php

namespace Modules\Home\Controllers;

use Modules\Master\Controllers\MasterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Arr;
use Modules\Master\Models\Banner;
use Modules\News\Models\News;
use Modules\News\Models\News_Group;
use Modules\News\Models\News_Setting;
use App\Models\NewsTag;
use Modules\Admin\Models\Video;

class HomeController extends MasterController
{
    public function Home(Request $request)
    {
        // Get current language
        $currentLang = config('app.locale', 'vi');

        // Get home settings
        $data['setting'] = News_Setting::getAllSettings();

        // Get featured news for main slider (3 news with is_focus = 1)
        $data['featured_slider'] = News::with(['category', 'tags'])
            ->where('is_focus', 1)
            ->where('is_show', 1)
            ->where('lang', $currentLang)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        // If not enough featured news, get regular news
        if ($data['featured_slider']->count() < 3) {
            $additionalNews = News::with(['category', 'tags'])
                ->where('is_show', 1)
                ->where('lang', $currentLang)
                ->whereNotIn('id', $data['featured_slider']->pluck('id'))
                ->orderBy('created_at', 'desc')
                ->limit(3 - $data['featured_slider']->count())
                ->get();

            $data['featured_slider'] = $data['featured_slider']->merge($additionalNews);
        }

        // Get featured news for right sidebar (2 news)
        $data['featured_sidebar'] = News::with(['category', 'tags'])
            ->where('is_show', 1)
            ->where('lang', $currentLang)
            ->whereNotIn('id', $data['featured_slider']->pluck('id'))
            ->orderBy('created_at', 'desc')
            ->limit(2)
            ->get();

        // Get latest news (8 articles for main content)
        $data['latest_news'] = News::with(['category', 'tags'])
            ->where('is_show', 1)
            ->where('lang', $currentLang)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Get videos for featured videos section
        $data['featured_videos'] = Video::where('is_show', 1)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        // Get technology news
        $techCategory = News_Group::where('title', 'LIKE', '%Công nghệ%')
            ->where('lang', $currentLang)
            ->first();

        if ($techCategory) {
            // Main technology news
            $data['tech_main'] = News::with(['category', 'tags'])
                ->where('group_id', $techCategory->group_id)
                ->where('is_show', 1)
                ->where('lang', $currentLang)
                ->orderBy('created_at', 'desc')
                ->first();

            // Technology news list (3 items)
            $data['tech_list'] = News::with(['category', 'tags'])
                ->where('group_id', $techCategory->group_id)
                ->where('is_show', 1)
                ->where('lang', $currentLang)
                ->where('id', '!=', $data['tech_main']?->id)
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get();

            $data['tech_category'] = $techCategory;
        } else {
            $data['tech_main'] = null;
            $data['tech_list'] = collect();
            $data['tech_category'] = null;
        }

        // Get sports news
        $sportsCategory = News_Group::where('title', 'LIKE', '%Thể thao%')
            ->where('lang', $currentLang)
            ->first();

        if ($sportsCategory) {
            // Main sports news (2 featured)
            $data['sports_main'] = News::with(['category', 'tags'])
                ->where('group_id', $sportsCategory->group_id)
                ->where('is_show', 1)
                ->where('lang', $currentLang)
                ->orderBy('created_at', 'desc')
                ->limit(2)
                ->get();

            // Sports news list (3 items)
            $data['sports_list'] = News::with(['category', 'tags'])
                ->where('group_id', $sportsCategory->group_id)
                ->where('is_show', 1)
                ->where('lang', $currentLang)
                ->whereNotIn('id', $data['sports_main']->pluck('id'))
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get();

            $data['sports_category'] = $sportsCategory;
        } else {
            $data['sports_main'] = collect();
            $data['sports_list'] = collect();
            $data['sports_category'] = null;
        }

        // Get popular news (most viewed - 5 items)
        $data['popular_news'] = News::with(['category'])
            ->where('is_show', 1)
            ->where('lang', $currentLang)
            ->orderBy('num_view', 'desc')
            ->limit(5)
            ->get();

        // Get trending tags for sidebar
        $data['trending_tags'] = NewsTag::where('is_active', 1)
            ->withCount('news')
            ->having('news_count', '>', 0)
            ->orderBy('news_count', 'desc')
            ->limit(10)
            ->get();

        // Get news categories for navigation
        $data['categories'] = News_Group::where('is_show', 1)
            ->where('lang', $currentLang)
            ->orderBy('show_order')
            ->get();

        return view('Home::Home', ['home' => $data]);
    }

    /**
     * Xử lý đăng ký nhận tin tức qua email
     */
    public function subscribe(Request $request)
    {
        try {
            // Validate dữ liệu đầu vào
            $validated = $request->validate([
                'fullname' => 'required|string|min:2|max:100|regex:/^[a-zA-ZÀ-ỹ\s]+$/u',
                'email' => 'required|email:rfc,dns|max:255'
            ], [
                'fullname.required' => 'Vui lòng nhập họ và tên!',
                'fullname.min' => 'Họ và tên phải có ít nhất 2 ký tự!',
                'fullname.max' => 'Họ và tên không được vượt quá 100 ký tự!',
                'fullname.regex' => 'Họ và tên chỉ được chứa chữ cái và khoảng trắng!',
                'email.required' => 'Vui lòng nhập địa chỉ email!',
                'email.email' => 'Địa chỉ email không hợp lệ!',
                'email.max' => 'Email không được vượt quá 255 ký tự!'
            ]);

            // Kiểm tra email đã tồn tại chưa
            $existingEmail = \Modules\Admin\Models\EmailList::where('email', $validated['email'])->first();

            if ($existingEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email này đã được đăng ký trước đó. Cảm ơn bạn đã quan tâm!'
                ], 409);
            }

            // Tạo bản ghi mới
            $emailSubscription = \Modules\Admin\Models\EmailList::create([
                'email' => $validated['email'],
                'fullname' => $validated['fullname'],
                'content' => 'Đăng ký nhận tin từ website',
                'show_order' => 0,
                'is_show' => 1,
            ]);

            // Log hoạt động
            Log::info('New newsletter subscription', [
                'email' => $validated['email'],
                'fullname' => $validated['fullname'],
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Đăng ký thành công! Cảm ơn bạn đã quan tâm đến tin tức của chúng tôi.'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ!',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Newsletter subscription error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi đăng ký. Vui lòng thử lại sau!'
            ], 500);
        }
    }
}
