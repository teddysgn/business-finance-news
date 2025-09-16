<?php

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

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
        'google_id',
        'google_avatar'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_show' => 'boolean',
        'date_login' => 'datetime'
    ];

    protected $primaryKey = 'id';

    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    public function isUser()
    {
        return $this->hasRole('user');
    }

    public function isGoogleUser()
    {
        return !empty($this->google_id);
    }

    public function getGoogleAvatar()
    {
        return $this->google_avatar;
    }
}
