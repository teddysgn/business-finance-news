<?php

namespace Modules\News\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Master\Controllers\MasterController;
use Modules\News\Models\News;
use Modules\News\Models\News_Group;
use Modules\News\Models\News_Setting;
use App\Models\NewsTag;
use Illuminate\Support\Facades\Log;

class NewsController extends MasterController
{
    public function News(Request $request)
    {
        $currentLang = config('app.locale', 'vi');

        // Lấy 4 filter từ request
        $categoryId = $request->get('category');
        $tagId      = $request->get('tag');
        $keyword    = $request->get('search');
        $sortBy     = $request->get('sort', 'newest');

        // Query gốc áp filter chung
        $baseQuery = News::with(['category', 'tags'])
            ->where('is_show', 1)
            ->where('lang',    $currentLang)
            // ngoại trừ tin nổi bật
            ->where('is_focus', 0);

        // 1) filter theo category
        if ($categoryId) {
            $baseQuery->where('group_id', $categoryId);
        }

        // 2) filter theo tag
        if ($tagId) {
            $baseQuery->whereHas('tags', function ($q) use ($tagId) {
                $q->where('slug', $tagId);
            });
        }

        // 3) filter theo keyword
        if ($keyword) {
            $baseQuery->where('title', 'like', '%' . $keyword . '%');
        }

        // 4) sort chung
        switch ($sortBy) {
            case 'oldest':
                $baseQuery->orderBy('created_at', 'asc');
                break;
            case 'popular':
                $baseQuery->orderBy('num_view', 'desc');
                break;
            case 'newest':
            default:
                $baseQuery->orderBy('created_at', 'desc');
                break;
        }

        // --- Các phần tin khác bây giờ clone từ $baseQuery --- //

        // tin mới nhất (non-featured)
        $data['latest_news'] = (clone $baseQuery)
            ->limit(10)
            ->get();

        // tin xem nhiều nhất (non-featured)
        $data['most_viewed'] = (clone $baseQuery)
            ->orderBy('num_view', 'desc')
            ->limit(5)
            ->get();

        // nếu bạn còn mục khác như filtered_news pagination:
        $data['filtered_news'] = (clone $baseQuery)
            ->paginate(12);

        // và mục tin nổi bật giữ nguyên như cũ
        $data['news_focus'] = News::with(['category', 'tags'])
            ->where('is_show', 1)
            ->where('lang',   $currentLang)
            ->where('is_focus', 1)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // (nếu không có focus thì fallback...)
        if ($data['news_focus']->isEmpty()) {
            $data['news_focus'] = (clone $baseQuery)
                ->limit(6)
                ->get();
        }

        // Các dữ liệu phụ khác...
        $data['news_lang'] = DB::table("news_lang")
            ->where("lang", $currentLang)
            ->get()->pluck("lang_value", "lang_key");
        $data['setting']     = News_Setting::getAllSettings();
        $data['news_groups'] = News_Group::where('is_show', 1)
            ->where('lang', $currentLang)
            ->orderBy('show_order')
            ->get();
        $data['trending_tags'] = NewsTag::where('is_active', 1)
            ->withCount('news')
            ->having('news_count', '>', 0)
            ->orderBy('news_count', 'desc')
            ->limit(5)
            ->get();
        $data['all_tags'] = NewsTag::where('is_active', 1)
            ->orderBy('title')
            ->get();

        return view("News::News", ['news' => $data]);
    }


    public function CategoryNews(Request $request, $category_slug)
    {
        // Get current language
        $currentLang = config('app.locale', 'vi');

        // Get category by friendly_link
        $category = News_Group::where('friendly_link', $category_slug)
            ->where('is_show', 1)
            ->where('lang', $currentLang)
            ->firstOrFail();

        // Get news language settings
        $data['news_lang'] = DB::table("news_lang")
            ->where("lang", $currentLang)
            ->get()->pluck("lang_value", "lang_key");

        // Get news settings
        $data['setting'] = News_Setting::getAllSettings();
        $data['current_category'] = $category;

        // Get news groups for categories
        $data['news_groups'] = News_Group::where('is_show', 1)
            ->where('lang', $currentLang)
            ->orderBy('show_order')
            ->get();

        // Get featured/focus news in this category
        $data['news_focus'] = News::with(['category', 'tags'])
            ->where('group_id', $category->group_id)
            ->where('is_focus', 1)
            ->where('is_show', 1)
            ->where('lang', $currentLang)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // If no focus news, get some regular news as featured
        if ($data['news_focus']->isEmpty()) {
            $data['news_focus'] = News::with(['category', 'tags'])
                ->where('group_id', $category->group_id)
                ->where('is_show', 1)
                ->where('lang', $currentLang)
                ->orderBy('created_at', 'desc')
                ->limit(6)
                ->get();
        }

        // Get latest news in this category
        $data['latest_news'] = News::with(['category', 'tags'])
            ->where('group_id', $category->group_id)
            ->where('is_show', 1)
            ->where('lang', $currentLang)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get most viewed news in this category
        $data['most_viewed'] = News::with(['category'])
            ->where('group_id', $category->group_id)
            ->where('is_show', 1)
            ->where('lang', $currentLang)
            ->orderBy('num_view', 'desc')
            ->limit(5)
            ->get();

        // Get trending tags
        $data['trending_tags'] = NewsTag::where('is_active', 1)
            ->withCount('news')
            ->having('news_count', '>', 0)
            ->orderBy('news_count', 'desc')
            ->limit(5)
            ->get();

        // Handle sorting and filtering
        $tagId = $request->get('tag');
        $sortBy = $request->get('sort', 'newest');

        $newsQuery = News::with(['category', 'tags'])
            ->where('group_id', $category->group_id)
            ->where('is_show', 1)
            ->where('lang', $currentLang);

        // Filter by tag (using slug)
        if ($tagId) {
            $newsQuery->whereHas('tags', function ($query) use ($tagId) {
                $query->where('slug', $tagId);
            });
        }

        // Sort
        switch ($sortBy) {
            case 'oldest':
                $newsQuery->orderBy('created_at', 'asc');
                break;
            case 'popular':
                $newsQuery->orderBy('num_view', 'desc');
                break;
            case 'newest':
            default:
                $newsQuery->orderBy('created_at', 'desc');
                break;
        }

        $data['filtered_news'] = $newsQuery->paginate(12);

        // Get all tags for filter
        $data['all_tags'] = NewsTag::where('is_active', 1)
            ->orderBy('title')
            ->get();

        return view("News::News", ['news' => $data]);
    }

    public function Detail(Request $request, $category_slug, $news_slug)
    {
        // Get current language
        $currentLang = config('app.locale', 'vi');

        // Get category by friendly_link
        $category = News_Group::where('friendly_link', $category_slug)
            ->where('is_show', 1)
            ->where('lang', $currentLang)
            ->firstOrFail();

        // Get news language settings
        $data['news_lang'] = DB::table("news_lang")
            ->where("lang", $currentLang)
            ->get()->pluck("lang_value", "lang_key");

        // Get news settings
        $data['setting'] = News_Setting::getAllSettings();

        // Get news detail with relationships
        $data['detail'] = News::with(['category', 'tags'])
            ->where('friendly_link', $news_slug)
            ->where('group_id', $category->group_id)
            ->where('is_show', 1)
            ->where('lang', $currentLang)
            ->firstOrFail();

        // Increment view count
        $data['detail']->increment('num_view');

        // Get related news (same category, exclude current)
        $data['related'] = News::with(['category', 'tags'])
            ->where('group_id', $data['detail']->group_id)
            ->where('id', '!=', $data['detail']->id)
            ->where('is_show', 1)
            ->where('lang', $currentLang)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();
        // Get news with same tags (only if current news has tags)
        if ($data['detail']->tags instanceof \Illuminate\Support\Collection && $data['detail']->tags->isNotEmpty()) {
            $data['similar'] = News::with(['category', 'tags'])
                ->whereHas('tags', function (
                    $query
                ) use ($data) {
                    $tagIds = $data['detail']->tags->pluck('id');
                    $query->whereIn('tag_id', $tagIds);
                })
                ->where('id', '!=', $data['detail']->id)
                ->where('is_show', 1)
                ->where('lang', $currentLang)
                ->orderBy('created_at', 'desc')
                ->limit(4)
                ->get();
        } else {
            // If no tags, get recent news from same category or general
            $data['similar'] = News::with(['category', 'tags'])
                ->where('group_id', $data['detail']->group_id)
                ->where('id', '!=', $data['detail']->id)
                ->where('is_show', 1)
                ->where('lang', $currentLang)
                ->orderBy('created_at', 'desc')
                ->limit(4)
                ->get();
        }

        // Get trending tags for sidebar
        $data['trending_tags'] = NewsTag::where('is_active', 1)
            ->withCount('news')
            ->having('news_count', '>', 0)
            ->orderBy('news_count', 'desc')
            ->limit(8)
            ->get();

        // Get approved comments for this news
        $data['comments'] = Comment::where('news_id', $data['detail']->id)
            ->where('status', Comment::STATUS_APPROVED)
            ->whereNull('parent_id') // Only top-level comments
            ->with('replies_comment', 'user') // Load replies
            ->orderBy('created_at', 'desc')
            ->get();
        // Log stock chart data for debugging
        if ($data['detail']->hasStockChart()) {
            Log::info('News has stock chart data', [
                'news_id' => $data['detail']->id,
                'stock_symbol' => $data['detail']->stock_symbol,
                'stock_type' => $data['detail']->stock_type,
                'trading_view_symbol' => $data['detail']->getTradingViewSymbol()
            ]);
        }

        return view('News::Detail', ['news' => $data]);
    }

    public function Charts(Request $request)
    {
        return view('News::Chart');
    }

    /**
     * Handle comment submission
     */
    public function submitComment(Request $request)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để bình luận',
                'redirect' => route('login')
            ], 401);
        }

        try {
            // Validate request
            $request->validate([
                'news_id' => 'required|exists:news,id',
                'content' => 'required|string|min:10|max:2000',
                'parent_id' => 'nullable|exists:comments,id',
            ], [
                'news_id.required' => 'ID bài viết không hợp lệ',
                'news_id.exists' => 'Bài viết không tồn tại',
                'content.required' => 'Vui lòng nhập nội dung bình luận',
                'content.min' => 'Nội dung bình luận phải có ít nhất 10 ký tự',
                'content.max' => 'Nội dung bình luận không được quá 2000 ký tự',
                'parent_id.exists' => 'Bình luận cha không tồn tại',
            ]);

            // Get authenticated user
            $user = auth()->user();

            // Create comment
            $comment = new Comment();
            $comment->news_id = $request->news_id;
            $comment->user_id = $user->id;
            $comment->user_name = $user->full_name ?? $user->name;
            $comment->user_email = $user->email;
            $comment->content = $request->content;
            $comment->ip_address = $request->ip();
            $comment->user_agent = $request->userAgent();
            $comment->parent_id = $request->parent_id ?? null;

            // Auto moderate comment
            $comment->autoModerate();

            $comment->save();

            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'Bình luận đã được gửi thành công! Bình luận sẽ được hiển thị sau khi được duyệt.',
                'comment' => [
                    'id' => $comment->id,
                    'user_name' => $comment->user_name,
                    'user_email' => $comment->user_email,
                    'content' => $comment->content,
                    'status' => $comment->status,
                    'created_at' => $comment->created_at->format('d/m/Y H:i'),
                    'parent_id' => $comment->parent_id,
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi gửi bình luận',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error submitting comment: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi gửi bình luận. Vui lòng thử lại sau.'
            ], 500);
        }
    }
    /**
     * Trang unsubscribe (tạm thời)
     */
    public function unsubscribe()
    {
        return view('News::unsubscribe');
    }
}
