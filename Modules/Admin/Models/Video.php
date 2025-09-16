<?php

namespace Modules\Admin\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Video extends Model
{
    use HasFactory;

    protected $table = 'video';

    protected $fillable = [
        'item_id',
        'group_id',
        'group_nav',
        'group_related',
        'picture',
        'video_type',
        'video_file',
        'video',
        'title',
        'short',
        'content',
        'friendly_link',
        'meta_title',
        'meta_key',
        'meta_desc',
        'is_focus',
        'show_order',
        'is_show',
        'lang',
        'admin_id',
        'admin_full_name'
    ];

    protected $casts = [
        'is_focus' => 'boolean',
        'is_show' => 'boolean',
        'show_order' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_show', 1);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_focus', 1);
    }

    public function scopeByLanguage($query, $lang = 'vi')
    {
        return $query->where('lang', $lang);
    }

    public function scopeYouTube($query)
    {
        return $query->where('video_type', 'youtube_url');
    }

    public function scopeFileManager($query)
    {
        return $query->where('video_type', 'file_manager');
    }

    // Accessors
    public function getThumbnailUrlAttribute()
    {
        if ($this->picture) {
            return asset($this->picture);
        }

        // Generate YouTube thumbnail if it's a YouTube video
        if ($this->video_type === 'youtube_url' && $this->video) {
            $videoId = $this->extractYouTubeId($this->video);
            if ($videoId) {
                return "https://img.youtube.com/vi/{$videoId}/maxresdefault.jpg";
            }
        }

        return asset('images/video-placeholder.jpg');
    }

    public function getVideoUrlAttribute()
    {
        if ($this->video_type === 'youtube_url') {
            return $this->video;
        }

        // For file manager videos
        return $this->video_file ? asset($this->video_file) : null;
    }

    public function getEmbedUrlAttribute()
    {
        if ($this->video_type === 'youtube_url') {
            $videoId = $this->extractYouTubeId($this->video);
            return $videoId ? "https://www.youtube.com/embed/{$videoId}" : null;
        }

        return $this->video_url;
    }

    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d/m/Y H:i');
    }

    public function getStatusTextAttribute()
    {
        return $this->is_show ? 'Hiển thị' : 'Ẩn';
    }

    public function getTypeTextAttribute()
    {
        return $this->video_type === 'youtube_url' ? 'YouTube' : 'File Manager';
    }

    // Helper methods
    private function extractYouTubeId($url)
    {
        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';
        preg_match($pattern, $url, $matches);
        return isset($matches[1]) ? $matches[1] : null;
    }

    public function getYouTubeId()
    {
        return $this->extractYouTubeId($this->video);
    }

    // Static methods
    public static function getStats()
    {
        return [
            'total' => self::count(),
            'featured' => self::featured()->count(),
            'youtube' => self::youTube()->count(),
            'file_manager' => self::fileManager()->count(),
            'active' => self::active()->count(),
            'hidden' => self::where('is_show', 0)->count()
        ];
    }
}
