<?php

namespace Modules\Admin\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Master\Models\Friendly_Link;
use Modules\News\Models\News_Group;
use Illuminate\Support\Str;

class CategoryController extends MasterAdminController
{
    public function __construct()
    {
        // Apply permission middleware to all methods
        $this->middleware('permission:category.view')->only(['index']);
        $this->middleware('permission:category.create')->only(['create', 'store']);
        $this->middleware('permission:category.edit')->only(['edit', 'update']);
        $this->middleware('permission:category.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $query = News_Group::where('lang', 'vi');

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_show', 1);
            } elseif ($request->status === 'inactive') {
                $query->where('is_show', 0);
            }
        } else {
            // Default show only active categories
            $query->where('is_show', 1);
        }

        // Filter by search keyword
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('group_nav', 'like', '%' . $search . '%')
                    ->orWhere('friendly_link', 'like', '%' . $search . '%');
            });
        }

        $categories = $query->orderBy('show_order')->get()
            ->map(function ($category) {
                // Lấy tên nhóm cha nếu có
                $parentName = '';
                if ($category->parent_id > 0) {
                    $parent = News_Group::where('group_id', $category->parent_id)
                        ->where('lang', 'vi')
                        ->first();
                    if ($parent) {
                        $parentName = $parent->group_nav;
                    }
                }

                return [
                    'id' => $category->group_id,
                    'name' => $category->group_nav,
                    'slug' => $category->friendly_link,
                    'parent' => $category->parent_id,
                    'parentName' => $parentName,
                    'status' => $category->is_show ? 'active' : 'inactive',
                    'createdAt' => $category->created_at,
                    'banner' => $category->picture,
                    'seoTitle' => $category->meta_title,
                    'seoDescription' => $category->meta_desc,
                    'seoContent' => $category->content
                ];
            });

        return view('Admin::category.index', compact('categories'));
    }

    public function create()
    {
        $categories = News_Group::where('is_show', 1)
            ->where('lang', 'vi')
            ->orderBy('show_order')
            ->get();

        return view('Admin::category.create', compact('categories'));
    }

    public function store(Request $request)
    {
        try {
            Log::info('Category Store Request:', $request->all());

            // Validate request
            $validated = $request->validate([
                'categoryName' => 'required|string|max:255',
                'categorySlug' => 'required|string|max:255|unique:news_group,friendly_link',
                'parentCategory' => 'nullable|exists:news_group,group_id',
                'bannerFromManager' => 'nullable|string|max:500',
                'seoTitle' => 'nullable|string|max:60',
                'seoDescription' => 'nullable|string|max:160',
                'seoContent' => 'nullable|string'
            ]);

            DB::beginTransaction();

            // Generate group_id
            $maxGroupId = News_Group::max('group_id') ?? 0;
            $group_id = $maxGroupId + 1;

            Log::info('Generated group_id:', ['group_id' => $group_id]);

            // Handle banner from File Manager
            $bannerUrl = null;
            if ($request->filled('picture')) {
                $bannerUrl = $request->picture;
                Log::info('Using banner from File Manager:', ['url' => $bannerUrl]);
            }

            // Create news group
            $newsGroup = News_Group::create([
                'group_id' => $group_id,
                'group_nav' => $request->categoryName,
                'group_level' => $request->parentCategory ? 2 : 1,
                'parent_id' => $request->parentCategory ?? 0,
                'group_related' => '',
                'picture' => $bannerUrl ?? '',
                // 'picture' => 'https://picsum.photos/200/300',
                'title' => $request->categoryName,
                'short' => $request->seoDescription ?? '',
                'content' => $request->seoContent ?? '',
                'friendly_link' => $request->categorySlug,
                'meta_title' => $request->seoTitle ?? $request->categoryName,
                'meta_key' => '',
                'meta_desc' => $request->seoDescription ?? '',
                'pic_show' => 'grid',
                'type_show' => 'list_item',
                'home_show' => 0,
                'home_color' => '#000000',
                'num_show' => 10,
                'is_focus' => 0,
                'is_show_menu' => 1,
                'show_order' => 0,
                'is_show' => 1,
                'lang' => 'vi',
                'admin_id' => Auth::id(),
                'admin_full_name' => Auth::user()->name ?? 'Admin'
            ]);

            Log::info('News group created:', ['news_group' => $newsGroup->toArray()]);

            // Create friendly link
            $friendlyLink = Friendly_Link::create([
                'module' => 'news',
                'action' => 'detail',
                'dbtable' => 'news_group',
                'dbtable_id' => $group_id,
                'lang' => 'vi',
                'friendly_link' => $request->categorySlug
            ]);

            Log::info('Friendly link created:', ['friendly_link' => $friendlyLink->toArray()]);

            DB::commit();

            return redirect()->route('admin.category.index')
                ->with('success', 'Thêm nhóm tin tức thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating category:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $category = News_Group::where('group_id', $id)
            ->where('lang', 'vi')
            ->firstOrFail();

        $categories = News_Group::where('is_show', 1)
            ->where('lang', 'vi')
            ->where('group_id', '!=', $id) // Exclude current category
            ->orderBy('show_order')
            ->get();

        return view('Admin::category.create', compact('category', 'categories'));
    }

    public function update(Request $request, $id)
    {
        try {
            Log::info('Category Update Request:', $request->all());

            // Validate request
            $validated = $request->validate([
                'categoryName' => 'required|string|max:255',
                'categorySlug' => 'required|string|max:255|unique:news_group,friendly_link,' . $id . ',group_id',
                'parentCategory' => 'nullable|exists:news_group,group_id',
                'picture' => 'nullable|string|max:500',
                'seoTitle' => 'nullable|string|max:60',
                'seoDescription' => 'nullable|string|max:160',
                'seoContent' => 'nullable|string'
            ]);

            DB::beginTransaction();

            // Handle banner from File Manager
            $bannerUrl = null;
            if ($request->filled('picture')) {
                $bannerUrl = $request->picture;
                Log::info('Using banner from File Manager:', ['url' => $bannerUrl]);
            }

            // Update news group
            $newsGroup = News_Group::where('group_id', $id)
                ->where('lang', 'vi')
                ->firstOrFail();

            $newsGroup->update([
                'group_nav' => $request->categoryName,
                'group_level' => $request->parentCategory ? 2 : 1,
                'parent_id' => $request->parentCategory ?? 0,
                'group_related' => '',
                'picture' => $bannerUrl ?? $newsGroup->picture,
                'title' => $request->categoryName,
                'short' => $request->seoDescription ?? '',
                'content' => $request->seoContent ?? '',
                'friendly_link' => $request->categorySlug,
                'meta_title' => $request->seoTitle ?? $request->categoryName,
                'meta_key' => '',
                'meta_desc' => $request->seoDescription ?? '',
                'admin_id' => Auth::id(),
                'admin_full_name' => Auth::user()->name ?? 'Admin'
            ]);

            Log::info('News group updated:', ['news_group' => $newsGroup->toArray()]);

            // Update friendly link
            $friendlyLink = Friendly_Link::where('dbtable', 'news_group')
                ->where('dbtable_id', $id)
                ->where('lang', 'vi')
                ->first();

            if ($friendlyLink) {
                $friendlyLink->update([
                    'friendly_link' => $request->categorySlug
                ]);
            } else {
                Friendly_Link::create([
                    'module' => 'news',
                    'action' => 'detail',
                    'dbtable' => 'news_group',
                    'dbtable_id' => $id,
                    'lang' => 'vi',
                    'friendly_link' => $request->categorySlug
                ]);
            }

            Log::info('Friendly link updated');

            DB::commit();

            return redirect()->route('admin.category.index')
                ->with('success', 'Cập nhật nhóm tin tức thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating category:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $category = News_Group::where('group_id', $id)
                ->where('lang', 'vi')
                ->firstOrFail();

            $categoryName = $category->group_nav;

            // Check if category has child categories
            $hasChildren = News_Group::where('parent_id', $id)
                ->where('lang', 'vi')
                ->exists();

            if ($hasChildren) {
                $message = "Không thể xóa nhóm tin tức '{$categoryName}' vì nó có nhóm con.";

                if (request()->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 422);
                }

                return redirect()->route('admin.category.index')
                    ->with('error', $message);
            }

            // Check if category has associated news
            $hasNews = \Modules\News\Models\News::where('group_id', $id)->exists();

            if ($hasNews) {
                $message = "Không thể xóa nhóm tin tức '{$categoryName}' vì nó có bài viết liên quan.";

                if (request()->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 422);
                }

                return redirect()->route('admin.category.index')
                    ->with('error', $message);
            }

            DB::beginTransaction();

            // Delete friendly link
            Friendly_Link::where('dbtable', 'news_group')
                ->where('dbtable_id', $id)
                ->where('lang', 'vi')
                ->delete();

            // Delete the category
            $category->delete();

            DB::commit();

            Log::info('Category deleted successfully', [
                'category_id' => $id,
                'category_name' => $categoryName,
                'user_id' => auth()->id()
            ]);

            $message = "Nhóm tin tức '{$categoryName}' đã được xóa thành công!";

            // Check if request is Ajax
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'id' => $id
                ]);
            }

            return redirect()->route('admin.category.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting category', [
                'category_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $errorMessage = 'Có lỗi xảy ra khi xóa nhóm tin tức: ' . $e->getMessage();

            // Check if request is Ajax
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }

            return redirect()->route('admin.category.index')
                ->with('error', $errorMessage);
        }
    }

    public function bulkDestroy(Request $request)
    {
        try {
            // Validate request
            $request->validate([
                'ids' => 'required|array|min:1',
                'ids.*' => 'required|integer|exists:news_group,group_id'
            ], [
                'ids.required' => 'Vui lòng chọn ít nhất một nhóm tin tức để xóa',
                'ids.array' => 'Dữ liệu không hợp lệ',
                'ids.min' => 'Vui lòng chọn ít nhất một nhóm tin tức để xóa',
                'ids.*.exists' => 'Một số nhóm tin tức không tồn tại'
            ]);

            $ids = $request->ids;
            $count = count($ids);

            // Get categories for logging
            $categories = News_Group::whereIn('group_id', $ids)
                ->where('lang', 'vi')
                ->get(['group_id', 'group_nav']);

            // Check for categories with children
            $categoriesWithChildren = News_Group::whereIn('parent_id', $ids)
                ->where('lang', 'vi')
                ->pluck('parent_id')
                ->unique();

            if ($categoriesWithChildren->count() > 0) {
                $categoryNames = News_Group::whereIn('group_id', $categoriesWithChildren)
                    ->where('lang', 'vi')
                    ->pluck('group_nav')
                    ->implode(', ');

                return response()->json([
                    'success' => false,
                    'message' => "Không thể xóa các nhóm tin tức sau vì chúng có nhóm con: {$categoryNames}"
                ], 422);
            }

            // Check for categories with associated news
            $categoriesWithNews = \Modules\News\Models\News::whereIn('group_id', $ids)
                ->pluck('group_id')
                ->unique();

            if ($categoriesWithNews->count() > 0) {
                $categoryNames = News_Group::whereIn('group_id', $categoriesWithNews)
                    ->where('lang', 'vi')
                    ->pluck('group_nav')
                    ->implode(', ');

                return response()->json([
                    'success' => false,
                    'message' => "Không thể xóa các nhóm tin tức sau vì chúng có bài viết liên quan: {$categoryNames}"
                ], 422);
            }

            DB::beginTransaction();

            // Delete friendly links
            Friendly_Link::where('dbtable', 'news_group')
                ->whereIn('dbtable_id', $ids)
                ->where('lang', 'vi')
                ->delete();

            // Delete categories
            $deletedCount = News_Group::whereIn('group_id', $ids)
                ->where('lang', 'vi')
                ->delete();

            DB::commit();

            // Log the bulk deletion
            Log::info('Bulk categories deleted successfully', [
                'deleted_count' => $deletedCount,
                'requested_ids' => $ids,
                'categories' => $categories->toArray(),
                'user_id' => auth()->id()
            ]);

            $message = $deletedCount === $count
                ? "Đã xóa thành công {$deletedCount} nhóm tin tức!"
                : "Đã xóa thành công {$deletedCount}/{$count} nhóm tin tức!";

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

            Log::error('Error in bulk delete categories', [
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
}
