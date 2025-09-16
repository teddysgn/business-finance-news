<?php

namespace Modules\News\Models;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\News\Models\News_Group;
use \Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';

    public $timestamps = true;

    protected $fillable = [
        'picture',
        'title',
        'content',
        'short',
        'meta_desc',
        'meta_title',
        'num_view',
        'friendly_link',
        'group_id',
        'is_show',
        'is_focus',
        'scheduled_time',
        'published_at',
        'lang',
        'stock_symbol',
        'stock_type'
    ];

    public function getRouteKeyName(): string
    {
        return 'friendly_link';
    }

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'scheduled_time' => 'datetime',
        'published_at' => 'datetime'
    ];

    // Stock type constants
    const STOCK_TYPE_VIETNAM = 'vietnam-stocks';
    const STOCK_TYPE_GLOBAL = 'global-stocks';
    const STOCK_TYPE_CRYPTO = 'crypto';
    const STOCK_TYPE_COMMODITY = 'gold';

    // Stock type options
    public static function getStockTypeOptions()
    {
        return [
            self::STOCK_TYPE_VIETNAM => 'Chứng khoán Việt Nam',
            self::STOCK_TYPE_GLOBAL => 'Chứng khoán Thế Giới',
            self::STOCK_TYPE_CRYPTO => 'Cryptocurrency',
            self::STOCK_TYPE_COMMODITY => 'Vàng & Hàng hóa'
        ];
    }

    // Check if news has stock chart
    public function hasStockChart()
    {
        return !empty($this->stock_symbol) && !empty($this->stock_type);
    }

    // Get formatted stock symbol for TradingView
    public function getTradingViewSymbol()
    {
        if (!$this->hasStockChart()) {
            return null;
        }

        $symbol = strtoupper($this->stock_symbol);

        switch ($this->stock_type) {
            case self::STOCK_TYPE_VIETNAM:
                // Add HOSE: or HNX: prefix for Vietnam stocks
                if (!str_contains($symbol, 'HOSE:') && !str_contains($symbol, 'HNX:')) {
                    // Default to HOSE for Vietnam stocks
                    return 'HOSE:' . $symbol;
                }
                return $symbol;

            case self::STOCK_TYPE_GLOBAL:
                // For global stocks, return as is (e.g., AAPL, GOOGL)
                return $symbol;

            case self::STOCK_TYPE_CRYPTO:
                // For crypto, add BINANCE: prefix if not present
                if (!str_contains($symbol, 'BINANCE:') && !str_contains($symbol, 'COINBASE:')) {
                    return 'BINANCE:' . $symbol;
                }
                return $symbol;

            case self::STOCK_TYPE_COMMODITY:
                // For commodities, return as is (e.g., XAUUSD, XAGUSD)
                return $symbol;

            default:
                return $symbol;
        }
    }

    // Get stock type display name
    public function getStockTypeDisplayName()
    {
        $options = self::getStockTypeOptions();
        return $options[$this->stock_type] ?? 'Không xác định';
    }

    public function getShortNormalLimitAttribute()
    {
        $str = html_entity_decode($this->short);
        return Str::limit(strip_tags($str), 57);
    }

    public function getShortFocusLimitAttribute()
    {
        $str = html_entity_decode($this->short);
        return Str::limit(strip_tags($str), 256);
    }

    public function getTitleLimitAttribute()
    {
        $str = html_entity_decode($this->title);
        return Str::limit(strip_tags($str), 35);
    }

    public function category()
    {
        return $this->belongsTo(News_Group::class, 'group_id', 'group_id');
    }

    /**
     * Get tags associated with this news
     */
    public function tags()
    {
        return $this->belongsToMany(
            \App\Models\NewsTag::class,
            'news_tag_pivot',
            'news_id',
            'tag_id'
        )->withTimestamps();
    }

    // relation comment
    public function comments()
    {
        return $this->hasMany(Comment::class, 'news_id');
    }

    // protected static function booted()
    // {
    //     static::addGlobalScope('show_lang_default', function (Builder $builder) {
    //         $builder->where('is_show', 1)->where('lang', Config('ims.cur.lang'))->orderBy('show_order');
    //     });
    // }


}
