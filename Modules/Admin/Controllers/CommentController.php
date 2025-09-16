<?php

namespace Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\SensitiveWord;
use App\Models\User;
use Modules\News\Models\News;
use Modules\User\Models\User as ModuleUser;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CommentController extends MasterAdminController
{
    public function __construct()
    {
        // Comment permissions
        $this->middleware('permission:comment.view')->only(['index', 'show', 'sensitiveWordsPage', 'sensitiveWordsIndex']);
        $this->middleware('permission:comment.approve')->only(['approve', 'bulkApprove']);
        $this->middleware('permission:comment.reject')->only(['reject', 'bulkReject']);
        $this->middleware('permission:comment.spam')->only(['markAsSpam']);
        $this->middleware('permission:comment.delete')->only(['destroy', 'bulkDelete']);

        // Sensitive words permissions - using the correct permission names from routes
        $this->middleware('permission:sensitive_words.view')->only(['getSensitiveWords', 'getSensitiveWord']);
        $this->middleware('permission:sensitive_words.create')->only(['storeSensitiveWord', 'importSensitiveWords']);
        $this->middleware('permission:sensitive_words.edit')->only(['updateSensitiveWord']);
        $this->middleware('permission:sensitive_words.toggle_status')->only(['toggleSensitiveWordStatus']);
        $this->middleware('permission:sensitive_words.delete')->only(['deleteSensitiveWord', 'bulkDeleteSensitiveWords']);
    }

    /**
     * Display comment management page
     */
    public function index(Request $request)
    {
        // Eager load news relation
        $query = Comment::with('news', 'user');

        // Lọc theo từ khoá
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('content', 'like', "%$search%")
                    ->orWhere('user_name', 'like', "%$search%")
                    ->orWhere('user_email', 'like', "%$search%")
                    // Có thể tìm theo tiêu đề bài viết
                    ->orWhereHas('news', function ($n) use ($search) {
                        $n->where('title', 'like', "%$search%");
                    });
            });
        }
        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        // Lọc theo bài viết (news_id)
        if ($request->filled('article_filter')) {
            $query->where('news_id', $request->article_filter);
        }
        // Lọc theo user
        if ($request->filled('user_filter')) {
            $query->where('user_id', $request->user_filter);
        }
        // Lọc theo thời gian
        if ($request->filled('date_filter')) {
            $this->applyDateFilter($query, $request->date_filter);
        }

        $comments = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->query());

        // Simple statistics
        $stats = [
            'total' => Comment::count(),
            'pending' => Comment::where('status', 'pending')->count(),
            'approved' => Comment::where('status', 'approved')->count(),
            'rejected' => Comment::where('status', 'rejected')->count(),
            'spam' => Comment::where('status', 'spam')->count(),
            'sensitive' => 0,
            'growth' => [
                'total' => 12,
                'pending' => 8,
                'approved' => 15,
                'rejected' => -5,
                'sensitive' => 3,
            ]
        ];

        // Get filter options
        $filterOptions = [
            'articles' => News::select('id', 'title')
                ->where('is_show', 1)
                ->orderBy('title')
                ->get()
                ->map(function ($news) {
                    return [
                        'id' => $news->id,
                        'title' => $news->title
                    ];
                }),
            'users' => ModuleUser::select('id', 'full_name', 'email')
                ->where('id', '!=', 1)
                ->where('email', 'NOT LIKE', '%admin%')
                ->whereNotNull('full_name')
                ->orderBy('full_name')
                ->get()
                ->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->full_name ?: 'Không tên',
                        'email' => $user->email
                    ];
                })
        ];

        // Handle AJAX requests
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $comments->map(function ($comment) {
                    return array_merge($comment->toArray(), [
                        'news_title' => $comment->news ? $comment->news->title : 'Không xác định',
                        'news_id' => $comment->news_id,
                        'category_slug' => $comment->news ? ($comment->news->category_slug ?? ($comment->news->category->slug ?? null)) : null,
                        'news_slug' => $comment->news ? $comment->news->slug : null,
                    ]);
                }),
                'pagination' => [
                    'current_page' => $comments->currentPage(),
                    'last_page' => $comments->lastPage(),
                    'per_page' => $comments->perPage(),
                    'total' => $comments->total(),
                    'from' => $comments->firstItem(),
                    'to' => $comments->lastItem(),
                ],
                'stats' => $stats,
                'filterOptions' => $filterOptions,
            ]);
        }

        // Gán news_title cho từng comment trước khi truyền sang view
        $comments->getCollection()->transform(function ($comment) {
            $comment->news_title = $comment->news ? $comment->news->title : 'Không xác định';
            $comment->news_id = $comment->news_id;
            return $comment;
        });
        return view('Admin::comment.index', compact('comments', 'stats', 'filterOptions'));
    }

    /**
     * Display sensitive words management page
     */
    public function sensitiveWordsPage(Request $request)
    {
        return view('Admin::comment.sensitive-words');
    }

    /**
     * Display sensitive words management as standalone page
     */
    public function sensitiveWordsIndex(Request $request)
    {
        $query = SensitiveWord::query()->with(['creator', 'updater']);

        // Search
        if ($request->filled('search')) {
            $query->where('word', 'like', '%' . $request->search . '%');
        }

        // Status
        if ($request->filled('status') && in_array($request->status, ['0', '1'])) {
            $query->where('is_active', $request->status);
        }

        // Sort
        $sort = $request->get('sort', 'word');
        if (in_array($sort, ['word', 'created_at', 'updated_at'])) {
            $query->orderBy($sort);
        } else {
            $query->orderBy('word');
        }

        $words = $query->get();

        $stats = [
            'total' => SensitiveWord::count(),
            'active' => SensitiveWord::where('is_active', true)->count(),
            'inactive' => SensitiveWord::where('is_active', false)->count(),
        ];

        return view('Admin::comment.sensitive-words', compact('stats', 'words'));
    }

    /**
     * Get comment details
     */
    public function show($id): JsonResponse
    {
        $comment = Comment::with('news', 'user')->findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => array_merge($comment->toArray(), [
                'news_title' => $comment->news ? $comment->news->title : 'Không xác định',
                'news_id' => $comment->news_id,
                'category_slug' => $comment->news ? ($comment->news->category_slug ?? ($comment->news->category->slug ?? null)) : null,
                'news_slug' => $comment->news ? $comment->news->slug : null,
                'user_avatar' => $comment->user ? $comment->user->avatar : null,
                'user_name' => $comment->user ? $comment->user->full_name : null,
                'user_email' => $comment->user ? $comment->user->email : null,
            ]),
        ]);
    }

    /**
     * Approve comment
     */
    public function approve(Request $request, $id): JsonResponse
    {
        $comment = Comment::findOrFail($id);
        $comment->status = Comment::STATUS_APPROVED;
        $comment->save();

        return response()->json([
            'success' => true,
            'message' => "Đã duyệt bình luận của {$comment->user_name}",
        ]);
    }

    /**
     * Reject comment
     */
    public function reject(Request $request, $id): JsonResponse
    {
        $comment = Comment::findOrFail($id);
        $comment->status = Comment::STATUS_REJECTED;
        $comment->save();

        return response()->json([
            'success' => true,
            'message' => "Đã từ chối bình luận của {$comment->user_name}",
        ]);
    }

    /**
     * Mark comment as spam
     */
    public function markAsSpam(Request $request, $id): JsonResponse
    {
        $comment = Comment::findOrFail($id);
        $comment->status = Comment::STATUS_SPAM;
        $comment->save();

        return response()->json([
            'success' => true,
            'message' => "Đã đánh dấu bình luận của {$comment->user_name} là spam",
        ]);
    }

    /**
     * Delete comment
     */
    public function destroy($id): JsonResponse
    {
        $comment = Comment::findOrFail($id);
        $userName = $comment->user_name;
        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => "Đã xóa bình luận của {$userName}",
        ]);
    }

    /**
     * Bulk approve comments
     */
    public function bulkApprove(Request $request): JsonResponse
    {
        $ids = $request->input('ids', []);
        $count = Comment::whereIn('id', $ids)->update(['status' => Comment::STATUS_APPROVED]);

        return response()->json([
            'success' => true,
            'message' => "Đã duyệt {$count} bình luận",
        ]);
    }

    /**
     * Bulk reject comments
     */
    public function bulkReject(Request $request): JsonResponse
    {
        $ids = $request->input('ids', []);
        $count = Comment::whereIn('id', $ids)->update(['status' => Comment::STATUS_REJECTED]);

        return response()->json([
            'success' => true,
            'message' => "Đã từ chối {$count} bình luận",
        ]);
    }

    /**
     * Bulk delete comments
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $ids = $request->input('ids', []);
        $count = Comment::whereIn('id', $ids)->delete();

        return response()->json([
            'success' => true,
            'message' => "Đã xóa {$count} bình luận",
        ]);
    }

    /**
     * Export comments to Excel
     */
    public function export(Request $request): JsonResponse
    {
        // This would implement Excel export functionality
        // For now, just return a success message
        return response()->json([
            'success' => true,
            'message' => 'Đang xuất file Excel...',
        ]);
    }

    /**
     * Toggle auto moderation
     */
    public function toggleAutoModeration(Request $request): JsonResponse
    {
        $enabled = $request->input('enabled', false);

        // Lưu trạng thái vào bảng news_setting
        \Modules\News\Models\News_Setting::setValue('auto_moderation', $enabled ? '1' : '0', auth()->id() ?? 1);

        return response()->json([
            'success' => true,
            'message' => $enabled ? 'Đã bật tự động kiểm duyệt bình luận' : 'Đã tắt tự động kiểm duyệt bình luận',
        ]);
    }

    /**
     * Get statistics for dashboard
     */
    private function getStatistics(): array
    {
        $total = Comment::count();
        $pending = Comment::pending()->count();
        $approved = Comment::approved()->count();
        $rejected = Comment::rejected()->count();
        $spam = Comment::spam()->count();
        $sensitive = Comment::withSensitiveWords()->count();

        // Calculate growth percentages (mock data for now)
        return [
            'total' => $total,
            'pending' => $pending,
            'approved' => $approved,
            'rejected' => $rejected,
            'spam' => $spam,
            'sensitive' => $sensitive,
            'growth' => [
                'total' => 12,
                'pending' => 8,
                'approved' => 15,
                'rejected' => -5,
                'sensitive' => 3,
            ]
        ];
    }

    /**
     * Get filter options
     */
    private function getFilterOptions(): array
    {
        // Get unique articles from comments
        $articles = Comment::select('news_id', 'news_title')
            ->whereNotNull('news_id')
            ->whereNotNull('news_title')
            ->distinct()
            ->limit(50)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->news_id,
                    'title' => $item->news_title,
                    'type' => 'article'
                ];
            });

        // Get unique users who have commented
        $users = Comment::select('user_id', 'user_name', 'user_email')
            ->whereNotNull('user_id')
            ->distinct()
            ->limit(50)
            ->get();

        return [
            'articles' => $articles,
            'users' => $users,
        ];
    }

    /**
     * Apply date filter to query
     */
    private function applyDateFilter($query, string $dateFilter): void
    {
        $now = Carbon::now();

        switch ($dateFilter) {
            case 'today':
                $query->whereDate('created_at', $now->toDateString());
                break;
            case 'week':
                $query->whereBetween('created_at', [
                    $now->startOfWeek()->toDateTimeString(),
                    $now->endOfWeek()->toDateTimeString()
                ]);
                break;
            case 'month':
                $query->whereMonth('created_at', $now->month)
                    ->whereYear('created_at', $now->year);
                break;
            case 'year':
                $query->whereYear('created_at', $now->year);
                break;
        }
    }

    // ==================== SENSITIVE WORDS MANAGEMENT ====================

    /**
     * Get sensitive words list
     */
    public function getSensitiveWords(Request $request): JsonResponse
    {
        $query = SensitiveWord::query()->with(['creator', 'updater']);

        // Search
        if ($request->filled('search')) {
            $query->where('word', 'like', '%' . $request->search . '%');
        }

        // Status
        if ($request->filled('status') && in_array($request->status, ['0', '1'])) {
            $query->where('is_active', $request->status);
        }

        // Sort
        $sort = $request->get('sort', 'word');
        if (in_array($sort, ['word', 'created_at', 'updated_at'])) {
            $query->orderBy($sort);
        } else {
            $query->orderBy('word');
        }

        $words = $query->get();

        // Calculate statistics
        $stats = [
            'total' => SensitiveWord::count(),
            'active' => SensitiveWord::where('is_active', true)->count(),
            'inactive' => SensitiveWord::where('is_active', false)->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $words,
            'stats' => $stats,
        ]);
    }

    /**
     * Get single sensitive word
     */
    public function getSensitiveWord($id): JsonResponse
    {
        try {
            $word = SensitiveWord::with(['creator', 'updater'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $word,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy từ khóa',
            ], 404);
        }
    }

    /**
     * Store new sensitive word
     */
    public function storeSensitiveWord(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'word' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
                'is_active' => 'boolean',
            ], [
                'word.required' => 'Từ khóa không được để trống',
                'word.max' => 'Từ khóa không được quá 255 ký tự',
                'description.max' => 'Mô tả không được quá 1000 ký tự',
            ]);

            // Check if word already exists
            if (SensitiveWord::wordExists($request->word)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Từ khóa này đã tồn tại',
                ], 422);
            }

            $word = SensitiveWord::create([
                'word' => $request->word,
                'description' => $request->description,
                'is_active' => $request->boolean('is_active', true),
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            // Clear cache
            Comment::clearSensitiveWordsCache();

            return response()->json([
                'success' => true,
                'message' => 'Đã thêm từ khóa nhạy cảm thành công',
                'data' => $word->load(['creator', 'updater']),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi thêm từ khóa',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi thêm từ khóa. Vui lòng thử lại sau.'
            ], 500);
        }
    }

    /**
     * Update sensitive word
     */
    public function updateSensitiveWord(Request $request, $id): JsonResponse
    {
        try {
            $word = SensitiveWord::findOrFail($id);

            $request->validate([
                'word' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
                'is_active' => 'boolean',
            ], [
                'word.required' => 'Từ khóa không được để trống',
                'word.max' => 'Từ khóa không được quá 255 ký tự',
                'description.max' => 'Mô tả không được quá 1000 ký tự',
            ]);

            // Check if word already exists (excluding current word)
            if (SensitiveWord::wordExists($request->word, $id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Từ khóa này đã tồn tại',
                ], 422);
            }

            $word->update([
                'word' => $request->word,
                'description' => $request->description,
                'is_active' => $request->boolean('is_active', true),
                'updated_by' => auth()->id(),
            ]);

            // Clear cache
            Comment::clearSensitiveWordsCache();

            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật từ khóa nhạy cảm thành công',
                'data' => $word->load(['creator', 'updater']),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi cập nhật từ khóa',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi cập nhật từ khóa. Vui lòng thử lại sau.'
            ], 500);
        }
    }

    /**
     * Delete sensitive word
     */
    public function deleteSensitiveWord($id): JsonResponse
    {
        try {
            $word = SensitiveWord::findOrFail($id);
            $wordText = $word->word;
            $word->delete();

            // Clear cache
            Comment::clearSensitiveWordsCache();

            return response()->json([
                'success' => true,
                'message' => "Đã xóa từ khóa '{$wordText}' thành công",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xóa từ khóa. Vui lòng thử lại sau.'
            ], 500);
        }
    }

    /**
     * Toggle sensitive word status
     */
    public function toggleSensitiveWordStatus($id): JsonResponse
    {
        try {
            $word = SensitiveWord::findOrFail($id);
            $word->update([
                'is_active' => !$word->is_active,
                'updated_by' => auth()->id(),
            ]);

            // Clear cache
            Comment::clearSensitiveWordsCache();

            $status = $word->is_active ? 'bật' : 'tắt';
            return response()->json([
                'success' => true,
                'message' => "Đã {$status} từ khóa '{$word->word}'",
                'data' => $word->load(['creator', 'updater']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi thay đổi trạng thái từ khóa. Vui lòng thử lại sau.'
            ], 500);
        }
    }

    /**
     * Bulk delete sensitive words
     */
    public function bulkDeleteSensitiveWords(Request $request): JsonResponse
    {
        try {
            $ids = $request->input('ids', []);

            if (empty($ids)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng chọn từ khóa cần xóa',
                ], 422);
            }

            $count = SensitiveWord::whereIn('id', $ids)->delete();

            // Clear cache
            Comment::clearSensitiveWordsCache();

            return response()->json([
                'success' => true,
                'message' => "Đã xóa {$count} từ khóa thành công",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xóa từ khóa. Vui lòng thử lại sau.'
            ], 500);
        }
    }

    /**
     * Import sensitive words from text
     */
    public function importSensitiveWords(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'words' => 'required|string',
            ], [
                'words.required' => 'Vui lòng nhập danh sách từ khóa',
            ]);

            $wordsText = $request->words;
            $words = array_filter(array_map('trim', explode("\n", $wordsText)));

            if (empty($words)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không có từ khóa hợp lệ để import',
                ], 422);
            }

            $imported = 0;
            $skipped = 0;

            foreach ($words as $word) {
                if (empty($word) || strlen($word) > 255) {
                    $skipped++;
                    continue;
                }

                // Check if word already exists
                if (SensitiveWord::wordExists($word)) {
                    $skipped++;
                    continue;
                }

                SensitiveWord::create([
                    'word' => $word,
                    'is_active' => true,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);

                $imported++;
            }

            // Clear cache
            Comment::clearSensitiveWordsCache();

            $message = "Đã import {$imported} từ khóa thành công";
            if ($skipped > 0) {
                $message .= ", bỏ qua {$skipped} từ khóa (trùng lặp hoặc không hợp lệ)";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'imported' => $imported,
                    'skipped' => $skipped,
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi import từ khóa',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error importing sensitive words: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi import từ khóa. Vui lòng thử lại sau.'
            ], 500);
        }
    }

    /**
     * API: Get sensitive words list for AJAX (standalone page)
     */
    public function getSensitiveWordsIndex(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = SensitiveWord::query()->with(['creator', 'updater']);
        // Search
        if ($request->filled('search')) {
            $query->where('word', 'like', '%' . $request->search . '%');
        }
        // Status
        if ($request->filled('status') && in_array($request->status, ['0', '1'])) {
            $query->where('is_active', $request->status);
        }
        // Sort
        $sort = $request->get('sort', 'word');
        if (in_array($sort, ['word', 'created_at', 'updated_at'])) {
            $query->orderBy($sort);
        } else {
            $query->orderBy('word');
        }
        $words = $query->get();
        return response()->json([
            'success' => true,
            'data' => $words,
        ]);
    }

    /**
     * Lấy trạng thái tự động kiểm duyệt bình luận
     */
    public function getAutoModeration()
    {
        $enabled = \Modules\News\Models\News_Setting::getValue('auto_moderation') == '1';
        return response()->json(['enabled' => $enabled]);
    }
}
