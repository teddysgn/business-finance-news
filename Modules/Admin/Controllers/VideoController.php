<?php

namespace Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Modules\Admin\Models\Video;

class VideoController extends MasterAdminController
{
    public function __construct()
    {
        // Apply permission middleware to all methods
        $this->middleware('permission:video.view')->only(['index']);
        $this->middleware('permission:video.create')->only(['create', 'store']);
        $this->middleware('permission:video.edit')->only(['edit', 'update']);
        $this->middleware('permission:video.delete')->only(['destroy']);
        $this->middleware('permission:video.toggle')->only(['toggleStatus', 'toggleFeatured']);
    }

    public function index()
    {
        $videos = Video::orderBy('created_at', 'desc')->paginate(10);
        $stats = Video::getStats();
        return view('Admin::video.index', compact('videos', 'stats'));
    }

    public function create()
    {
        return view('Admin::video.create');
    }

    public function store(Request $request)
    {
        Log::info('Video creation request', $request->all());

        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'short' => 'nullable|string',
                'content' => 'nullable|string',
                'video_type' => 'required|in:youtube_url,file_manager',
                'youtube_url' => 'required_if:video_type,youtube_url|nullable|url',
                'video_file_manager' => 'required_if:video_type,file_manager|nullable|string',
                'thumbnail_file_manager' => 'nullable|string',
                'is_focus' => 'nullable|boolean',
                'is_show' => 'nullable|boolean',
                'meta_title' => 'nullable|string|max:255',
                'meta_desc' => 'nullable|string',
                'meta_key' => 'nullable|string'
            ], [
                'title.required' => 'Vui lòng nhập tiêu đề video',
                'video_type.required' => 'Vui lòng chọn loại video',
                'youtube_url.required_if' => 'Vui lòng nhập link YouTube',
                'video_file_manager.required_if' => 'Vui lòng chọn file video từ File Manager'
            ]);

            DB::beginTransaction();

            // Generate friendly link
            $friendlyLink = Str::slug($request->title);
            $originalFriendlyLink = $friendlyLink;
            $counter = 1;
            while (Video::where('friendly_link', $friendlyLink)->exists()) {
                $friendlyLink = $originalFriendlyLink . '-' . $counter;
                $counter++;
            }

            // Prepare video data
            $videoData = [
                'item_id' => 0,
                'group_id' => 1,
                'group_nav' => 'Video',
                'group_related' => '',
                'title' => $request->title,
                'short' => $request->short ?? '',
                'content' => $request->content ?? '',
                'friendly_link' => $friendlyLink,
                'meta_title' => $request->meta_title ?? $request->title,
                'meta_key' => $request->meta_key ?? '',
                'meta_desc' => $request->meta_desc ?? $request->short ?? '',
                'is_focus' => $request->has('is_focus') ? 1 : 0,
                'is_show' => $request->has('is_show') ? 1 : 1,
                'show_order' => Video::max('show_order') + 1,
                'lang' => 'vi',
                'admin_id' => Auth::id() ?? 1,
                'admin_full_name' => Auth::user()->name ?? 'Admin',
                'video_type' => $request->video_type
            ];

            // Handle video source
            if ($request->video_type === 'youtube_url') {
                $videoData['video'] = $request->youtube_url;
                $videoData['video_file'] = '';

                // Auto-generate thumbnail from YouTube if not provided
                if (!$request->thumbnail_file_manager) {
                    $videoId = $this->extractYouTubeId($request->youtube_url);
                    if ($videoId) {
                        $videoData['picture'] = "https://img.youtube.com/vi/{$videoId}/maxresdefault.jpg";
                    }
                }
            } else {
                // File manager video
                $videoData['video'] = '';
                $videoData['video_file'] = str_replace(url('/'), '', $request->video_file_manager);
            }

            // Handle thumbnail from file manager
            if ($request->thumbnail_file_manager) {
                $videoData['picture'] = str_replace(url('/'), '', $request->thumbnail_file_manager);
            }

            $video = Video::create($videoData);

            // Save friendly link record if needed
            $this->saveFriendlyLink($video);

            DB::commit();

            Log::info('Video created successfully', ['video_id' => $video->id]);

            return redirect()->route('admin.videos.index')
                ->with('success', 'Video đã được tạo thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating video', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi tạo video: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $video = Video::findOrFail($id);
        return view('Admin::video.edit', compact('video'));
    }

    public function update(Request $request, $id)
    {
        Log::info('Video update request', ['id' => $id, 'data' => $request->all()]);

        try {
            $video = Video::findOrFail($id);

            $request->validate([
                'title' => 'required|string|max:255',
                'short' => 'nullable|string',
                'content' => 'nullable|string',
                'video_type' => 'required|in:youtube_url,file_manager',
                'youtube_url' => 'required_if:video_type,youtube_url|nullable|url',
                'video_file_manager' => 'required_if:video_type,file_manager|nullable|string',
                'thumbnail_file_manager' => 'nullable|string',
                'is_focus' => 'nullable|boolean',
                'is_show' => 'nullable|boolean',
                'meta_title' => 'nullable|string|max:255',
                'meta_desc' => 'nullable|string',
                'meta_key' => 'nullable|string'
            ]);

            DB::beginTransaction();

            // Update friendly link if title changed
            $friendlyLink = $video->friendly_link;
            if ($video->title !== $request->title) {
                $friendlyLink = Str::slug($request->title);
                $originalFriendlyLink = $friendlyLink;
                $counter = 1;
                while (Video::where('friendly_link', $friendlyLink)->where('id', '!=', $id)->exists()) {
                    $friendlyLink = $originalFriendlyLink . '-' . $counter;
                    $counter++;
                }
            }

            // Update video data
            $video->update([
                'title' => $request->title,
                'short' => $request->short ?? '',
                'content' => $request->content ?? '',
                'friendly_link' => $friendlyLink,
                'meta_title' => $request->meta_title ?? $request->title,
                'meta_key' => $request->meta_key ?? '',
                'meta_desc' => $request->meta_desc ?? $request->short ?? '',
                'is_focus' => $request->has('is_focus') ? 1 : 0,
                'is_show' => $request->has('is_show') ? 1 : 0,
                'video_type' => $request->video_type
            ]);

            // Handle video source
            if ($request->video_type === 'youtube_url') {
                $video->video = $request->youtube_url;
                $video->video_file = '';

                // Auto-generate thumbnail from YouTube if not provided
                if (!$request->thumbnail_file_manager) {
                    $videoId = $this->extractYouTubeId($request->youtube_url);
                    if ($videoId) {
                        $video->picture = "https://img.youtube.com/vi/{$videoId}/maxresdefault.jpg";
                    }
                }
            } else {
                // File manager video
                $video->video = '';
                $video->video_file = str_replace(url('/'), '', $request->video_file_manager);
            }

            // Handle thumbnail from file manager
            if ($request->thumbnail_file_manager) {
                $video->picture = str_replace(url('/'), '', $request->thumbnail_file_manager);
            }

            $video->save();

            DB::commit();

            Log::info('Video updated successfully', ['video_id' => $video->id]);

            return redirect()->route('admin.videos.index')
                ->with('success', 'Video đã được cập nhật thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating video', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi cập nhật video: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $video = Video::findOrFail($id);

            DB::beginTransaction();

            // Delete friendly link record if exists
            if (Schema::hasTable('friendly_link')) {
                DB::table('friendly_link')
                    ->where('dbtable', 'video')
                    ->where('dbtable_id', $id)
                    ->delete();
            }

            $video->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Video đã được xóa thành công!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting video', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xóa video: ' . $e->getMessage()
            ], 500);
        }
    }

    public function toggleStatus($id)
    {
        try {
            $video = Video::findOrFail($id);
            $video->is_show = !$video->is_show;
            $video->save();

            return response()->json([
                'success' => true,
                'message' => 'Trạng thái video đã được cập nhật!',
                'new_status' => $video->is_show
            ]);
        } catch (\Exception $e) {
            Log::error('Error toggling video status', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi cập nhật trạng thái!'
            ], 500);
        }
    }

    public function toggleFeatured($id)
    {
        try {
            $video = Video::findOrFail($id);
            $video->is_focus = !$video->is_focus;
            $video->save();

            return response()->json([
                'success' => true,
                'message' => 'Video nổi bật đã được cập nhật!',
                'new_status' => $video->is_focus
            ]);
        } catch (\Exception $e) {
            Log::error('Error toggling video featured status', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi cập nhật trạng thái nổi bật!'
            ], 500);
        }
    }

    // Helper methods
    private function extractYouTubeId($url)
    {
        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';
        preg_match($pattern, $url, $matches);
        return isset($matches[1]) ? $matches[1] : null;
    }

    private function saveFriendlyLink($video)
    {
        // Check if friendly_link table exists
        if (Schema::hasTable('friendly_link')) {
            DB::table('friendly_link')->insert([
                'module' => 'video',
                'action' => 'detail',
                'friendly_link' => $video->friendly_link,
                'dbtable' => 'video',
                'dbtable_id' => $video->id,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
