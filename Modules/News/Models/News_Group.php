<?php

namespace Modules\News\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;

class News_Group extends Model
{
    use HasFactory;

    protected $table = 'news_group';

    protected $fillable = [
        'group_id',
        'group_nav',
        'group_level',
        'parent_id',
        'group_related',
        'picture',
        'title',
        'short',
        'content',
        'friendly_link',
        'meta_title',
        'meta_key',
        'meta_desc',
        'pic_show',
        'type_show',
        'home_show',
        'home_color',
        'num_show',
        'is_focus',
        'is_show_menu',
        'show_order',
        'is_show',
        'lang',
        'admin_id',
        'admin_full_name'
    ];

    protected $casts = [
        'is_focus' => 'boolean',
        'is_show_menu' => 'boolean',
        'is_show' => 'boolean',
        'home_show' => 'boolean',
        'show_order' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function getRouteKeyName(): string
    {
        return 'friendly_link';
    }

    // protected static function booted()
    // {
    //     static::addGlobalScope('show_lang_default', function (Builder $builder) {
    //         $builder->where('is_show', 1)
    //             ->where('lang', Config('ims.cur.lang'))
    //             ->orderBy('show_order');
    //     });
    // }

    public function news()
    {
        return $this->hasMany(News::class, 'group_id', 'group_id');
    }

    public function parent()
    {
        return $this->belongsTo(News_Group::class, 'parent_id', 'group_id');
    }

    public function children()
    {
        return $this->hasMany(News_Group::class, 'parent_id', 'group_id');
    }
}
