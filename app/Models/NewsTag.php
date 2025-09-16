<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NewsTag extends Model
{
    use HasFactory;

    protected $table = 'news_tags';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'color',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($tag) {
            if (empty($tag->slug)) {
                $tag->slug = static::generateSlug($tag->title);
            }
        });

        static::updating(function ($tag) {
            if ($tag->isDirty('title') && empty($tag->slug)) {
                $tag->slug = static::generateSlug($tag->title);
            }
        });
    }

    /**
     * Generate unique slug
     */
    public static function generateSlug($title)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Get news that have this tag
     */
    public function news()
    {
        return $this->belongsToMany(
            \Modules\News\Models\News::class,
            'news_tag_pivot',
            'tag_id',
            'news_id'
        )->withTimestamps();
    }

    /**
     * Get post count for this tag
     */
    public function getPostCountAttribute()
    {
        return $this->news()->count();
    }

    /**
     * Scope for active tags
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered tags
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    /**
     * Get popular tags
     */
    public static function getPopular($limit = 10)
    {
        return static::active()
            ->withCount('news')
            ->orderBy('news_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search tags
     */
    public static function search($query)
    {
        return static::where('title', 'LIKE', "%{$query}%")
            ->orWhere('slug', 'LIKE', "%{$query}%")
            ->active()
            ->ordered()
            ->get();
    }
}
