<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Admin\Models\User;
use Modules\Master\Models\Post;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'news_id',
        'user_id',
        'user_name',
        'user_email',
        'user_avatar',
        'content',
        'status',
        'priority',
        'sensitive_words',
        'likes',
        'replies',
        'ip_address',
        'user_agent',
        'parent_id',
    ];

    protected $casts = [
        'sensitive_words' => 'array',
        'likes' => 'integer',
        'replies' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_SPAM = 'spam';

    // Priority constants
    const PRIORITY_HIGH = 'high';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_LOW = 'low';

    /**
     * Get sensitive words from database or cache
     */
    public static function getSensitiveWords(): array
    {
        // Try to get from cache first
        $cachedWords = cache('sensitive_words');
        if ($cachedWords !== null) {
            return $cachedWords;
        }

        // Get from database
        $words = \App\Models\SensitiveWord::where('is_active', 1)
            ->pluck('word')
            ->toArray();

        // Cache for 1 hour
        cache(['sensitive_words' => $words], 3600);

        return $words;
    }

    /**
     * Clear sensitive words cache
     */
    public static function clearSensitiveWordsCache(): void
    {
        cache()->forget('sensitive_words');
    }

    /**
     * Get the user that owns the comment
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the post that owns the comment (if comment on post)
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * Get the news that owns the comment (if comment on news)
     */
    public function news(): BelongsTo
    {
        return $this->belongsTo(\Modules\News\Models\News::class);
    }

    /**
     * Get the parent comment
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    /**
     * Get the child comments (replies)
     */
    public function replies_comment(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id')->where('status', self::STATUS_APPROVED);
    }

    /**
     * Scope for approved comments
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Scope for pending comments
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope for rejected comments
     */
    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    /**
     * Scope for spam comments
     */
    public function scopeSpam($query)
    {
        return $query->where('status', self::STATUS_SPAM);
    }

    /**
     * Scope for comments with sensitive words
     */
    public function scopeWithSensitiveWords($query)
    {
        return $query->whereNotNull('sensitive_words')
            ->where('sensitive_words', '!=', '[]');
    }

    /**
     * Detect sensitive words in content
     */
    public function detectSensitiveWords(): array
    {
        $detectedWords = [];
        $content = strtolower($this->content);

        foreach (self::getSensitiveWords() as $word) {
            if (strpos($content, strtolower($word)) !== false) {
                $detectedWords[] = $word;
            }
        }

        return $detectedWords;
    }

    /**
     * Auto moderate comment based on sensitive words
     */
    public function autoModerate(): void
    {
        // Lấy cấu hình auto_moderation từ bảng news_setting
        $autoModeration = \Modules\News\Models\News_Setting::getValue('auto_moderation');
        $autoModeration = (string)$autoModeration === '1';

        $sensitiveWords = $this->detectSensitiveWords();

        if (!empty($sensitiveWords)) {
            $this->sensitive_words = $sensitiveWords;
            $this->priority = self::PRIORITY_HIGH;

            // Auto reject if too many sensitive words
            if (count($sensitiveWords) >= 3) {
                $this->status = self::STATUS_SPAM;
            } else {
                $this->status = self::STATUS_PENDING;
            }
        } else {
            $this->priority = self::PRIORITY_LOW;
            // Nếu bật auto_moderation thì duyệt tự động, ngược lại luôn chờ duyệt
            $this->status = $autoModeration ? self::STATUS_APPROVED : self::STATUS_PENDING;
        }

        $this->save();
    }

    /**
     * Get status badge info
     */
    public function getStatusBadgeAttribute(): array
    {
        $statusMap = [
            self::STATUS_APPROVED => [
                'class' => 'bg-green-500',
                'text' => 'Đã duyệt',
                'icon' => 'fa-check-circle',
            ],
            self::STATUS_PENDING => [
                'class' => 'bg-yellow-500',
                'text' => 'Chờ duyệt',
                'icon' => 'fa-clock'
            ],
            self::STATUS_REJECTED => [
                'class' => 'bg-red-500',
                'text' => 'Từ chối',
                'icon' => 'fa-times-circle',
            ],
            self::STATUS_SPAM => [
                'class' => 'bg-purple-500',
                'text' => 'Spam',
                'icon' => 'fa-ban'
            ],
        ];

        return $statusMap[$this->status] ?? $statusMap[self::STATUS_PENDING];
    }

    /**
     * Get priority badge info
     */
    public function getPriorityBadgeAttribute(): array
    {
        $priorityMap = [
            self::PRIORITY_HIGH => [
                'class' => 'bg-red-500',
                'text' => 'Cao',
                'icon' => 'fa-exclamation'
            ],
            self::PRIORITY_MEDIUM => [
                'class' => 'bg-yellow-500',
                'text' => 'Trung bình',
                'icon' => 'fa-minus'
            ],
            self::PRIORITY_LOW => [
                'class' => 'bg-green-500',
                'text' => 'Thấp',
                'icon' => 'fa-check'
            ],
        ];

        return $priorityMap[$this->priority] ?? $priorityMap[self::PRIORITY_LOW];
    }

    /**
     * Get article info (post or news)
     */
    public function getArticleAttribute(): ?object
    {
        if ($this->post_id) {
            return $this->post;
        } elseif ($this->news_id) {
            return $this->news;
        }

        return null;
    }

    /**
     * Get article title
     */
    public function getArticleTitleAttribute(): string
    {
        $article = $this->article;
        return $article ? $article->title : 'Không xác định';
    }

    /**
     * Get article slug
     */
    public function getArticleSlugAttribute(): string
    {
        $article = $this->article;
        return $article ? $article->friendly_link ?? $article->slug ?? '' : '';
    }
}
