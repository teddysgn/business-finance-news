<?php

namespace Modules\Admin\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EmailTemplate extends Model
{
    use HasFactory;

    protected $table = 'template_email';

    protected $fillable = [
        'title',
        'slug',
        'subject',
        'content',
        'is_active',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($template) {
            if (empty($template->slug)) {
                $template->slug = Str::slug($template->title);
            }
        });

        static::updating(function ($template) {
            if ($template->isDirty('title') && empty($template->slug)) {
                $template->slug = Str::slug($template->title);
            }
        });
    }

    /**
     * Get template by slug
     */
    public static function findBySlug($slug)
    {
        return static::where('slug', $slug)->where('is_active', true)->first();
    }

    /**
     * Get active templates
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get template content with variables replaced
     */
    public function getContentWithVariables($variables = [])
    {
        $content = $this->content;

        foreach ($variables as $key => $value) {
            $content = str_replace('{{' . $key . '}}', $value, $content);
        }

        return $content;
    }

    /**
     * Get available variables for templates
     */
    public static function getAvailableVariables()
    {
        return [
            'user_name' => 'Tên người dùng',
            'user_email' => 'Email người dùng',
            'company_name' => 'Tên công ty',
            'company_email' => 'Email công ty',
            'company_phone' => 'Số điện thoại công ty',
            'company_address' => 'Địa chỉ công ty',
            'current_date' => 'Ngày hiện tại',
            'current_year' => 'Năm hiện tại',
            'verification_link' => 'Liên kết xác thực',
            'reset_password_link' => 'Liên kết đặt lại mật khẩu',
            'login_link' => 'Liên kết đăng nhập',
        ];
    }

    /**
     * Get email subject accessor for compatibility with views
     */
    public function getEmailSubjectAttribute()
    {
        return $this->subject;
    }

    /**
     * Set email subject mutator for compatibility with forms
     */
    public function setEmailSubjectAttribute($value)
    {
        $this->attributes['subject'] = $value;
    }
}
