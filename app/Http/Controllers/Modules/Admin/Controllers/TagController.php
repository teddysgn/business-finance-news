<?php

namespace App\Http\Controllers\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Models\NewsTag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:news.view')->only(['index']);
        $this->middleware('permission:news.create')->only(['store']);
        $this->middleware('permission:news.edit')->only(['update', 'toggleStatus']);
        $this->middleware('permission:news.delete')->only(['destroy']);
    }

    /**
     * Display tags management page
     */
    public function index()
    {
        $tags = NewsTag::withCount('news')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        $stats = [
            'total' => NewsTag::count(),
            'active' => NewsTag::where('is_active', true)->count(),
            'used' => NewsTag::has('news')->count(),
        ];

        return view('Admin::tags.index', compact('tags', 'stats'));
    }

    /**
     * Store a new tag
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        try {
            $tag = NewsTag::create([
                'title' => $request->title,
                'slug' => NewsTag::generateSlug($request->title),
                'description' => $request->description,
                'color' => $request->color ?: '#3B82F6',
                'sort_order' => $request->sort_order ?: 0,
                'is_active' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tag đã được tạo thành công!',
                'tag' => $tag->load('news:id')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update an existing tag
     */
    public function update(Request $request, $id)
    {
        $tag = NewsTag::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        try {
            $tag->update([
                'title' => $request->title,
                'slug' => $request->title !== $tag->title ? NewsTag::generateSlug($request->title) : $tag->slug,
                'description' => $request->description,
                'color' => $request->color ?: $tag->color,
                'sort_order' => $request->sort_order ?? $tag->sort_order,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tag đã được cập nhật thành công!',
                'tag' => $tag->fresh()->load('news:id')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a tag
     */
    public function destroy($id)
    {
        try {
            $tag = NewsTag::findOrFail($id);

            // Check if tag is being used
            if ($tag->news()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xóa tag đang được sử dụng bởi ' . $tag->news()->count() . ' bài viết!'
                ], 400);
            }

            $tag->delete();

            return response()->json([
                'success' => true,
                'message' => 'Tag đã được xóa thành công!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle tag status
     */
    public function toggleStatus($id)
    {
        try {
            $tag = NewsTag::findOrFail($id);
            $tag->update(['is_active' => !$tag->is_active]);

            return response()->json([
                'success' => true,
                'message' => 'Trạng thái tag đã được cập nhật!',
                'is_active' => $tag->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search tags for autocomplete
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $tags = NewsTag::where('title', 'LIKE', "%{$query}%")
            ->orWhere('slug', 'LIKE', "%{$query}%")
            ->active()
            ->withCount('news')
            ->orderBy('title')
            ->limit(20)
            ->get();

        return response()->json($tags);
    }

    /**
     * Get popular tags
     */
    public function popular()
    {
        $tags = NewsTag::getPopular(10);
        return response()->json($tags);
    }
}
