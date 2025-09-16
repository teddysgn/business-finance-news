<?php

namespace Modules\Admin\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class User extends Model
{
    use HasFactory;

    protected $table = 'user';

    protected $fillable = [
        'username',
        'password',
        'session',
        'date_login',
        'email',
        'first_name',
        'last_name',
        'full_name',
        'phone',
        'area',
        'country',
        'province',
        'district',
        'ward',
        'address',
        'user_code',
        'show_order',
        'is_focus',
        'is_show',
        'pass_reset',
        'email_change',
        'token_login',
        'token_device',
        'admin_id',
        'admin_full_name',
        'verified',
        'remember_token',
        'is_admin'
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'token_login',
        'token_device'
    ];

    protected $casts = [
        'date_login' => 'integer',
        'show_order' => 'integer',
        'is_focus' => 'boolean',
        'is_show' => 'boolean',
        'admin_id' => 'integer',
        'verified' => 'integer',
        'is_admin' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function getStatusTextAttribute()
    {
        // Chỉ 2 trạng thái: Hoạt động và Bị cấm
        if ($this->verified == 1 && $this->is_show == 1) {
            return 'Hoạt động';
        } else {
            return 'Bị cấm';
        }
    }

    public function getStatusColorAttribute()
    {
        // Chỉ 2 màu: xanh cho hoạt động, đỏ cho bị cấm
        if ($this->verified == 1 && $this->is_show == 1) {
            return 'green';
        } else {
            return 'red';
        }
    }

    public function getIsActiveAttribute()
    {
        return $this->verified == 1 && $this->is_show == 1;
    }

    public function getAvatarUrlAttribute()
    {
        // Có thể thêm logic để lấy avatar từ storage hoặc sử dụng default
        return '/images/default-avatar.svg';
    }

    public function getCreatedAtFormattedAttribute()
    {
        return $this->created_at ? $this->created_at->format('d/m/Y H:i') : '';
    }

    public function getLastLoginFormattedAttribute()
    {
        if ($this->date_login && $this->date_login > 0) {
            return Carbon::createFromTimestamp($this->date_login)->format('d/m/Y H:i');
        }
        return 'Chưa đăng nhập';
    }

    // Relationships
    public function comments()
    {
        // Sử dụng bảng comments thực tế
        return $this->hasMany(\App\Models\Comment::class, 'user_id');
    }

    // Scopes
    public function scopeRegularUsers($query)
    {
        // Scope để lọc chỉ user thường, không phải admin
        return $query->where('is_admin', 0)->orWhereNull('is_admin');
    }

    public function scopeAdminUsers($query)
    {
        // Scope để lọc chỉ admin users
        return $query->where('is_admin', 1);
    }

    public function scopeActive($query)
    {
        return $query->where('verified', 1)->where('is_show', 1);
    }

    public function scopeBanned($query)
    {
        return $query->where('verified', 2);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays($days));
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('full_name', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%")
                ->orWhere('phone', 'LIKE', "%{$search}%")
                ->orWhere('username', 'LIKE', "%{$search}%");
        });
    }
}
