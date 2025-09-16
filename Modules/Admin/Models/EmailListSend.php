<?php

namespace Modules\Admin\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailListSend extends Model
{
    use HasFactory;

    protected $table = 'emaillist_send';

    protected $fillable = [
        'template_id',
        'mail_sent',
        'mail_to',
        'title',
        'subject',
        'content',
        'show_order',
        'is_show',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'is_show' => 'boolean',
        'show_order' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'integer'
    ];

    /**
     * Tạo record gửi email mới
     */
    public static function createEmailLog($templateId, $mailSent, $mailTo, $title, $subject, $content, $showOrder = 0)
    {
        return static::create([
            'template_id' => $templateId,
            'mail_sent' => json_encode($mailSent),
            'mail_to' => json_encode($mailTo),
            'title' => $title,
            'subject' => $subject,
            'content' => $content,
            'show_order' => $showOrder,
            'is_show' => 1,
            'created_at' => now(),
            'updated_at' => time()
        ]);
    }

    /**
     * Lấy danh sách đã gửi
     */
    public function scopeVisible($query)
    {
        return $query->where('is_show', 1);
    }

    /**
     * Decode mail_sent
     */
    public function getMailSentAttribute($value)
    {
        return json_decode($value, true);
    }

    /**
     * Decode mail_to
     */
    public function getMailToAttribute($value)
    {
        return json_decode($value, true);
    }
}
