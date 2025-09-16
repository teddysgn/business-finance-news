<?php

namespace Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\News\Models\News;
use Modules\News\Models\News_Group;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use App\Models\NewsTag;

class NewsController extends MasterAdminController
{
    public function __construct()
    {
        // Apply permission middleware to all methods
        $this->middleware('permission:news.view')->only(['index']);
        $this->middleware('permission:news.create')->only(['create', 'store']);
        $this->middleware('permission:news.edit')->only(['edit', 'update']);
        $this->middleware('permission:news.delete')->only(['destroy', 'bulkDestroy']);
        $this->middleware('permission:news.config')->only(['config', 'configSave']);
    }

    public function index(Request $request)
    {
        // Build query with filters
        $query = News::with('category');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('short', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category') && $request->category !== '') {
            $query->where('group_id', $request->category);
        }

        // Status filter
        if ($request->filled('status') && $request->status !== '') {
            switch ($request->status) {
                case 'published':
                    $query->where('is_show', 1);
                    break;
                case 'scheduled':
                    $query->where('is_show', 0)
                        ->whereNotNull('published_at')
                        ->where('published_at', '>', now());
                    break;
                case 'draft':
                    $query->where('is_show', 0)
                        ->where(function ($q) {
                            $q->whereNull('published_at')
                                ->orWhere('published_at', '<=', now());
                        });
                    break;
                case 'archived':
                    $query->where('is_show', 0)->where('deleted_at', '!=', null);
                    break;
            }
        }

        // Date filter
        if ($request->filled('date') && $request->date !== '') {
            $now = now();
            switch ($request->date) {
                case 'today':
                    $query->whereDate('created_at', $now->toDateString());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [$now->startOfWeek(), $now->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereYear('created_at', $now->year)
                        ->whereMonth('created_at', $now->month);
                    break;
                case 'year':
                    $query->whereYear('created_at', $now->year);
                    break;
            }
        }

        // Bộ lọc tin nổi bật
        if ($request->filled('is_focus') && $request->is_focus !== '') {
            $query->where('is_focus', $request->is_focus);
        }

        // Order by created_at desc
        $query->orderBy('created_at', 'desc');

        // Paginate results
        $news = $query->paginate(10);

        // Append query parameters to pagination links
        $news->appends($request->query());

        $categories = News_Group::where('is_show', 1)
            ->where('lang', 'vi')
            ->orderBy('show_order')
            ->get();

        $stats = [
            'total' => News::count(),
            'published' => News::where('is_show', 1)->count(),
            'scheduled' => News::where('is_show', 0)
                ->whereNotNull('published_at')
                ->where('published_at', '>', now())
                ->count(),
            'draft' => News::where('is_show', 0)
                ->where(function ($q) {
                    $q->whereNull('published_at')
                        ->orWhere('published_at', '<=', now());
                })
                ->count(),
            'views' => News::sum('num_view')
        ];

        return view('Admin::news.index', compact('news', 'categories', 'stats'));
    }

    public function create()
    {
        $categories = News_Group::where('is_show', 1)
            ->where('lang', 'vi')
            ->orderBy('show_order')
            ->get();

        $tags = NewsTag::active()->ordered()->get();

        return view('Admin::news.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        Log::info('Starting news creation process', [
            'request' => $request->all(),
            'files' => $request->allFiles()
        ]);

        try {
            // Validate category first
            if (!$request->has('category') || empty($request->category)) {
                Log::error('Category is missing or empty');
                return back()
                    ->withInput()
                    ->with('error', 'Vui lòng chọn nhóm tin tức');
            }

            // Log category value
            Log::info('Category value', [
                'category' => $request->category,
                'category_type' => gettype($request->category)
            ]);

            // Debug content received
            Log::info('Content received in request', [
                'content_length' => strlen($request->content ?? ''),
                'content_preview' => substr($request->content ?? '', 0, 100)
            ]);

            $request->validate([
                'title' => 'required|max:255',
                'slug' => 'required|max:255|unique:news,friendly_link',
                'shortDescription' => 'nullable|max:500',
                'content' => 'required',
                'category' => 'required|exists:news_group,group_id',
                'status' => 'required|in:draft,published,scheduled',
                'scheduledTime' => 'nullable|required_if:status,scheduled|date',
                // 'mainImage' => 'nullable|image|max:5120', // max 5MB
                'sections.*.title' => 'nullable|max:255',
                'sections.*.content' => 'nullable',
                'sections.*.image' => 'nullable|image|max:5120',
                'sections.*.imageName' => 'nullable|max:255',
                'tags' => 'nullable|array',
                'tags.*' => 'exists:news_tags,id',
                'stock_symbol' => 'nullable|string|max:50',
                'stock_type' => 'nullable|in:vietnam-stocks,global-stocks,crypto,gold',
            ], [
                'category.required' => 'Vui lòng chọn nhóm tin tức',
                'category.exists' => 'Nhóm tin tức không tồn tại',
                'title.required' => 'Vui lòng nhập tiêu đề bài viết',
                'content.required' => 'Vui lòng nhập nội dung bài viết',
                'slug.required' => 'Vui lòng nhập slug',
                'slug.unique' => 'Slug này đã tồn tại',
                'stock_type.in' => 'Loại mã chứng khoán không hợp lệ'
            ]);

            DB::beginTransaction();

            // Handle main image upload
            $mainImagePath = null;
            if ($request->hasFile('mainImage')) {
                Log::info('Processing main image upload');
                $mainImagePath = $this->uploadImage($request->file('mainImage'));
                if (!$mainImagePath) {
                    throw new \Exception('Không thể upload ảnh chính');
                }
                Log::info('Main image uploaded', ['path' => $mainImagePath]);
            } elseif ($request->has('mainImageFromManager') && !empty($request->mainImageFromManager)) {
                // Use image from file manager - remove /uploads/ prefix if present
                $mainImagePath = $request->mainImageFromManager;
                $mainImagePath = str_replace([url('/uploads/'), '/uploads/'], '', $mainImagePath);
                Log::info('Using image from file manager', ['path' => $mainImagePath]);
            }

            // Create news article
            $publishedAt = null;
            if ($request->status === 'scheduled' && $request->scheduledTime) {
                // Parse the scheduled time properly
                $publishedAt = \Carbon\Carbon::parse($request->scheduledTime);
                Log::info('Parsed scheduled time', [
                    'original' => $request->scheduledTime,
                    'parsed' => $publishedAt->toDateTimeString()
                ]);
            } elseif ($request->status === 'published') {
                $publishedAt = now();
                Log::info('Set published time to now', ['time' => $publishedAt->toDateTimeString()]);
            }

            $newsData = [
                'title' => $request->title,
                'friendly_link' => $request->slug,
                'short' => $request->shortDescription,
                'content' => $request->content,
                'picture' => $mainImagePath ?? null,
                'group_id' => $request->category,
                'is_show' => $request->status === 'published' ? 1 : 0,
                'is_focus' => $request->isFeatured === 'on',
                'meta_title' => $request->title,
                'meta_desc' => $request->shortDescription,
                'lang' => 'vi',
                'stock_symbol' => $request->stock_symbol ? strtoupper(trim($request->stock_symbol)) : null,
                'stock_type' => $request->stock_type ?: null,
                'published_at' => $publishedAt,
            ];

            Log::info('Creating news with data', ['data' => $newsData]);
            Log::info('Content from request', ['content' => $request->content]);

            $news = News::create($newsData);

            Log::info('News article created', [
                'news_id' => $news->id,
                'saved_content_length' => strlen($news->content ?? ''),
                'saved_title' => $news->title
            ]);

            // Save friendly link
            $friendlyLinkData = [
                'module' => 'news',
                'action' => 'detail',
                'friendly_link' => $request->slug,
                'dbtable' => 'news',
                'dbtable_id' => $news->id,
                'created_at' => now(),
                'updated_at' => now()
            ];

            Log::info('Saving friendly link', ['data' => $friendlyLinkData]);

            DB::table('friendly_link')->insert($friendlyLinkData);

            Log::info('Friendly link saved');

            // Handle sections
            if ($request->has('sections')) {
                Log::info('Processing sections', ['count' => count($request->sections)]);
                foreach ($request->sections as $index => $section) {
                    $sectionImagePath = null;
                    if (isset($section['image']) && $section['image']) {
                        Log::info('Processing section image', ['section_index' => $index]);
                        $sectionImagePath = $this->uploadImage($section['image']);
                        if (!$sectionImagePath) {
                            Log::warning('Failed to upload section image', ['section_index' => $index]);
                        }
                        Log::info('Section image uploaded', ['path' => $sectionImagePath]);
                    }

                    $sectionData = [
                        'title' => $section['title'] ?? null,
                        'content' => $section['content'] ?? null,
                        'image' => $sectionImagePath,
                        'image_name' => $section['imageName'] ?? null,
                        'order' => $section['order'] ?? $index
                    ];

                    Log::info('Creating section', ['data' => $sectionData]);

                    $news->sections()->create($sectionData);
                }
                Log::info('Sections processed');
            }

            // Handle tags
            if ($request->has('tags') && is_array($request->tags)) {
                Log::info('Processing tags', ['tags' => $request->tags]);

                // Convert tags to JSON format for storage
                $tagsData = [];
                foreach ($request->tags as $tagId) {
                    $tag = NewsTag::find($tagId);
                    if ($tag) {
                        $tagsData[] = [
                            'id' => $tag->id,
                            'title' => $tag->title,
                            'slug' => $tag->slug,
                            'color' => $tag->color
                        ];
                    }
                }

                $news->tags = json_encode($tagsData);
                $news->save();

                Log::info('Tags processed and saved', ['tags_count' => count($tagsData)]);
            }

            DB::commit();
            Log::info('News creation completed successfully');

            return redirect()
                ->route('admin.news.index')
                ->with('success', 'Bài viết đã được tạo thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating news article', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi tạo bài viết: ' . $e->getMessage());
        }
    }

    private function uploadImage($file)
    {
        if (!$file) {
            Log::warning('No file provided for upload');
            return null;
        }

        try {
            Log::info('Starting image upload', [
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize()
            ]);

            // Generate unique filename
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();

            // Create directory if it doesn't exist
            $uploadPath = 'uploads/news';
            if (!File::exists(public_path($uploadPath))) {
                File::makeDirectory(public_path($uploadPath), 0755, true);
            }

            // Move file to uploads directory
            $file->move(public_path($uploadPath), $filename);

            $imagePath = str_replace('uploads/', '', $uploadPath) . '/' . $filename;

            Log::info('Image uploaded successfully', ['path' => $imagePath]);

            return $imagePath;
        } catch (\Exception $e) {
            Log::error('Error uploading image', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    public function edit($id)
    {
        $news = News::with('category')->findOrFail($id);
        $categories = News_Group::where('is_show', 1)
            ->where('lang', 'vi')
            ->orderBy('show_order')
            ->get();

        $tags = NewsTag::active()->ordered()->get();

        // Format news data for the form
        $newsData = [
            'id' => $news->id,
            'title' => $news->title,
            'slug' => $news->friendly_link,
            'shortDescription' => $news->short,
            'content' => $news->content,
            'image' => $news->picture ? route('uploads', $news->picture) : asset('images/placeholder.svg'),
            'category' => $news->group_id,
            'status' => $news->is_show ? 'published' : 'draft',
            'isFeatured' => $news->is_focus,
            'scheduledTime' => $news->published_at,
            'seoTitle' => $news->meta_title,
            'seoDescription' => $news->meta_desc,
            'sections' => $news->sections ? json_decode($news->sections, true) : [],
            'tags' => $news->tags ? json_decode($news->tags, true) : [],
            'stock_symbol' => $news->stock_symbol,
            'stock_type' => $news->stock_type,
        ];

        return view('Admin::news.create', compact('newsData', 'categories', 'tags'));
    }

    public function update(Request $request, $id)
    {
        Log::info('Starting news update process', [
            'news_id' => $id,
            'request' => $request->all(),
            'files' => $request->allFiles()
        ]);

        try {
            $news = News::findOrFail($id);

            // Validate category first
            if (!$request->has('category') || empty($request->category)) {
                Log::error('Category is missing or empty');
                return back()
                    ->withInput()
                    ->with('error', 'Vui lòng chọn nhóm tin tức');
            }

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'slug' => 'required|string|max:255|unique:news,friendly_link,' . $id,
                'shortDescription' => 'nullable|string|max:500',
                'content' => 'required|string',
                'category' => 'required|exists:news_group,group_id',
                'status' => 'required|in:draft,published,scheduled',
                'scheduledTime' => 'nullable|required_if:status,scheduled|date',
                'mainImage' => 'nullable|image|max:5120', // max 5MB
                'sections' => 'nullable|array',
                'sections.*.title' => 'nullable|string|max:255',
                'sections.*.content' => 'nullable|string',
                'sections.*.image' => 'nullable|image|max:5120',
                'sections.*.imageName' => 'nullable|string|max:255',
                'tags' => 'nullable|array',
                'tags.*' => 'exists:news_tags,id',
                'stock_symbol' => 'nullable|string|max:50',
                'stock_type' => 'nullable|in:vietnam-stocks,global-stocks,crypto,gold',
            ], [
                'category.required' => 'Vui lòng chọn nhóm tin tức',
                'category.exists' => 'Nhóm tin tức không tồn tại',
                'title.required' => 'Vui lòng nhập tiêu đề bài viết',
                'content.required' => 'Vui lòng nhập nội dung bài viết',
                'slug.required' => 'Vui lòng nhập slug',
                'slug.unique' => 'Slug này đã tồn tại',
                'stock_type.in' => 'Loại mã chứng khoán không hợp lệ'
            ]);

            Log::info('Validation passed for update');

            DB::beginTransaction();

            // Handle main image upload
            if ($request->hasFile('mainImage')) {
                Log::info('Processing main image upload for update');
                $mainImagePath = $this->uploadImage($request->file('mainImage'));
                if ($mainImagePath) {
                    $news->picture = $mainImagePath;
                    Log::info('Main image updated', ['path' => $mainImagePath]);
                } else {
                    Log::warning('Failed to upload main image during update');
                }
            } elseif ($request->has('mainImageFromManager') && !empty($request->mainImageFromManager)) {
                // Use image from file manager - remove /uploads/ prefix if present
                $mainImagePath = $request->mainImageFromManager;
                $mainImagePath = str_replace([url('/uploads/'), '/uploads/'], '', $mainImagePath);
                $news->picture = $mainImagePath;
                Log::info('Using image from file manager for update', ['path' => $mainImagePath]);
            }

            // Update basic info
            $news->title = $validated['title'];
            $news->friendly_link = $validated['slug'];
            $news->short = $validated['shortDescription'];
            $news->content = $validated['content'];
            $news->group_id = $validated['category'];
            $news->is_show = $validated['status'] === 'published' ? 1 : 0;
            $news->is_focus = $request->has('isFeatured');

            // Handle published_at with proper date parsing
            $publishedAt = null;
            if ($validated['status'] === 'scheduled' && $validated['scheduledTime']) {
                // Parse the scheduled time properly
                $publishedAt = \Carbon\Carbon::parse($validated['scheduledTime']);
                Log::info('Parsed scheduled time for update', [
                    'original' => $validated['scheduledTime'],
                    'parsed' => $publishedAt->toDateTimeString()
                ]);
            } elseif ($validated['status'] === 'published') {
                $publishedAt = now();
                Log::info('Set published time to now for update', ['time' => $publishedAt->toDateTimeString()]);
            }
            $news->published_at = $publishedAt;

            $news->meta_title = $validated['title']; // Use title as meta_title
            $news->meta_desc = $validated['shortDescription'];
            $news->stock_symbol = $request->stock_symbol ? strtoupper(trim($request->stock_symbol)) : null;
            $news->stock_type = $request->stock_type ?: null;

            Log::info('Basic info updated', ['news_id' => $news->id]);

            // Handle sections
            if ($request->has('sections')) {
                Log::info('Processing sections for update', ['count' => count($request->sections)]);
                $sections = [];
                foreach ($request->sections as $index => $section) {
                    $sectionImagePath = null;
                    if (isset($section['image']) && $section['image']) {
                        Log::info('Processing section image for update', ['section_index' => $index]);
                        $sectionImagePath = $this->uploadImage($section['image']);
                        if (!$sectionImagePath) {
                            Log::warning('Failed to upload section image during update', ['section_index' => $index]);
                        }
                    }

                    $sectionData = [
                        'title' => $section['title'] ?? null,
                        'content' => $section['content'] ?? null,
                        'image' => $sectionImagePath,
                        'imageName' => $section['imageName'] ?? null
                    ];

                    $sections[] = $sectionData;
                }
                $news->sections = json_encode($sections);
                Log::info('Sections updated');
            }

            // Handle tags
            if ($request->has('tags') && is_array($request->tags)) {
                Log::info('Processing tags for update', ['tags' => $request->tags]);

                // Convert tags to JSON format for storage
                $tagsData = [];
                foreach ($request->tags as $tagId) {
                    $tag = NewsTag::find($tagId);
                    if ($tag) {
                        $tagsData[] = [
                            'id' => $tag->id,
                            'title' => $tag->title,
                            'slug' => $tag->slug,
                            'color' => $tag->color
                        ];
                    }
                }

                $news->tags = json_encode($tagsData);
                Log::info('Tags updated', ['tags_count' => count($tagsData)]);
            }

            $news->save();

            // Update friendly link
            DB::table('friendly_link')
                ->where('dbtable', 'news')
                ->where('dbtable_id', $news->id)
                ->update([
                    'friendly_link' => $validated['slug'],
                    'updated_at' => now()
                ]);

            DB::commit();
            Log::info('News update completed successfully', ['news_id' => $news->id]);

            return redirect()
                ->route('admin.news.index')
                ->with('success', 'Bài viết đã được cập nhật thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating news article', [
                'news_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi cập nhật bài viết: ' . $e->getMessage());
        }
    }

    public function config()
    {
        // Get current settings using the model
        $settings = \Modules\News\Models\News_Setting::getAllSettings();

        return view("Admin::news.config", ['settings' => $settings]);
    }

    public function configSave(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'newsPerPage' => 'required|integer|min:5|max:50',
                'relatedNewsCount' => 'required|integer|min:3|max:10',
                'newsSlug' => 'required|string|max:255',
                'seoTitle' => 'nullable|string|max:255',
                'seoDescription' => 'nullable|string|max:500',
                'seoContent' => 'nullable|string',
                'newsBanner' => 'nullable|string'
            ], [
                'newsPerPage.required' => 'Vui lòng chọn số tin tức trên trang',
                'relatedNewsCount.required' => 'Vui lòng chọn số tin tức liên quan',
                'newsSlug.required' => 'Vui lòng nhập slug tin tức'
            ]);

            // Handle banner path
            $bannerPath = null;
            if ($request->has('newsBanner') && !empty($request->newsBanner)) {
                // Remove domain from URL if present
                $bannerPath = str_replace(url('/'), '', $request->newsBanner);
                // Remove leading slash if present
                $bannerPath = ltrim($bannerPath, '/');
            }

            $settings = [
                'news_per_page' => $request->newsPerPage,
                'related_news_count' => $request->relatedNewsCount,
                'news_slug' => $request->newsSlug,
                'seo_title' => $request->seoTitle ?? '',
                'seo_description' => $request->seoDescription ?? '',
                'seo_content' => $request->seoContent ?? '',
                'news_banner' => $bannerPath ?? '',
            ];

            foreach ($settings as $key => $value) {
                \Modules\News\Models\News_Setting::setValue($key, $value, auth()->id() ?? 1);
            }

            // Update friendly link using DB facade
            $result = DB::table('friendly_link')
                ->updateOrInsert(
                    [
                        'module' => 'news',
                        'action' => 'news',
                        'dbtable' => 'news_setting',
                        'dbtable_id' => 'news_link',
                        'lang' => 'vi'
                    ],
                    [
                        'friendly_link' => $request->newsSlug,
                        'updated_at' => now()
                    ]
                );

            if (!$result) {
                throw new \Exception('Không thể cập nhật friendly link');
            }

            Log::info('News config saved successfully', [
                'settings' => $settings,
                'user_id' => auth()->id()
            ]);

            return redirect()->route('admin.news.config')
                ->with('success', 'Cấu hình tin tức đã được lưu thành công!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Vui lòng kiểm tra lại thông tin nhập vào');
        } catch (\Exception $e) {
            Log::error('Error saving news config', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return redirect()->route('admin.news.config')
                ->with('error', 'Có lỗi xảy ra khi lưu cấu hình: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $news = News::findOrFail($id);
            $title = $news->title;

            // Delete friendly link
            DB::table('friendly_link')
                ->where('dbtable', 'news')
                ->where('dbtable_id', $id)
                ->delete();

            // Delete the news article
            $news->delete();

            Log::info('News article deleted successfully', [
                'news_id' => $id,
                'title' => $title,
                'user_id' => auth()->id()
            ]);

            // Check if request is Ajax
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Bài viết '{$title}' đã được xóa thành công!",
                    'id' => $id
                ]);
            }

            return redirect()->route('admin.news.index')
                ->with('success', "Bài viết '{$title}' đã được xóa thành công!");
        } catch (\Exception $e) {
            Log::error('Error deleting news article', [
                'news_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Check if request is Ajax
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra khi xóa bài viết: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('admin.news.index')
                ->with('error', 'Có lỗi xảy ra khi xóa bài viết: ' . $e->getMessage());
        }
    }

    public function bulkDestroy(Request $request)
    {
        try {
            // Validate request
            $request->validate([
                'ids' => 'required|array|min:1',
                'ids.*' => 'required|integer|exists:news,id'
            ], [
                'ids.required' => 'Vui lòng chọn ít nhất một bài viết để xóa',
                'ids.array' => 'Dữ liệu không hợp lệ',
                'ids.min' => 'Vui lòng chọn ít nhất một bài viết để xóa',
                'ids.*.exists' => 'Một số bài viết không tồn tại'
            ]);

            $ids = $request->ids;
            $count = count($ids);

            // Get news articles for logging
            $newsArticles = News::whereIn('id', $ids)->get(['id', 'title']);

            DB::beginTransaction();

            // Delete friendly links
            DB::table('friendly_link')
                ->where('dbtable', 'news')
                ->whereIn('dbtable_id', $ids)
                ->delete();

            // Delete news articles
            $deletedCount = News::whereIn('id', $ids)->delete();

            DB::commit();

            // Log the bulk deletion
            Log::info('Bulk news articles deleted successfully', [
                'deleted_count' => $deletedCount,
                'requested_ids' => $ids,
                'articles' => $newsArticles->toArray(),
                'user_id' => auth()->id()
            ]);

            $message = $deletedCount === $count
                ? "Đã xóa thành công {$deletedCount} bài viết!"
                : "Đã xóa thành công {$deletedCount}/{$count} bài viết!";

            return response()->json([
                'success' => true,
                'message' => $message,
                'deleted_count' => $deletedCount,
                'requested_count' => $count
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error in bulk delete news articles', [
                'requested_ids' => $request->ids ?? [],
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xóa hàng loạt: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk update is_focus (featured) status for selected news articles
     */
    public function bulkFeature(Request $request)
    {
        $this->middleware('permission:news.edit');
        try {
            $request->validate([
                'ids' => 'required|array|min:1',
                'ids.*' => 'required|integer|exists:news,id',
                'is_focus' => 'required|in:0,1',
            ], [
                'ids.required' => 'Vui lòng chọn ít nhất một bài viết',
                'ids.*.exists' => 'Một số bài viết không tồn tại',
                'is_focus.required' => 'Thiếu trạng thái nổi bật',
                'is_focus.in' => 'Trạng thái nổi bật không hợp lệ',
            ]);

            $ids = $request->ids;
            $isFocus = (int)$request->is_focus;

            $updated = News::whereIn('id', $ids)->update(['is_focus' => $isFocus]);

            \Log::info('Bulk update is_focus for news', [
                'ids' => $ids,
                'is_focus' => $isFocus,
                'updated_count' => $updated,
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => $isFocus ? "Đã đánh dấu nổi bật cho {$updated} bài viết." : "Đã bỏ nổi bật cho {$updated} bài viết.",
                'updated_count' => $updated
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error in bulk feature news', [
                'requested_ids' => $request->ids ?? [],
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi thay đổi trạng thái nổi bật: ' . $e->getMessage()
            ], 500);
        }
    }
}
