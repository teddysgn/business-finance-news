<?php

namespace Modules\Admin\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailList extends Model
{
    use HasFactory;

    protected $table = 'emaillist';

    protected $fillable = [
        'email',
        'fullname',
        'content',
        'show_order',
        'is_show',
        'admin_id',
        'admin_full_name'
    ];

    protected $casts = [
        'is_show' => 'boolean',
        'show_order' => 'integer',
        'admin_id' => 'integer'
    ];

    /**
     * Scope cho email active
     */
    public function scopeActive($query)
    {
        return $query->where('is_show', 1);
    }

    /**
     * Lấy danh sách email active
     */
    public static function getActiveEmails()
    {
        return static::active()
            ->orderBy('show_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();
    }

    /**
     * Đếm số lượng email active
     */
    public static function countActiveEmails()
    {
        return static::active()->count();
    }
}
