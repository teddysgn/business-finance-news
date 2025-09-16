<?php

namespace Modules\News\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class News_Setting extends Model
{
    protected $table = 'news_setting';

    protected $fillable = [
        'setting_key',
        'setting_value',
        'admin_id'
    ];

    public $timestamps = true;

    /**
     * Get setting value by key
     *
     * @param string $key
     * @return string|null
     */
    public static function getValue($key)
    {
        $setting = self::where('setting_key', $key)->first();
        return $setting ? $setting->setting_value : null;
    }

    /**
     * Set setting value by key
     *
     * @param string $key
     * @param string $value
     * @param int $adminId
     * @return News_Setting
     */
    public static function setValue($key, $value, $adminId)
    {
        return self::updateOrCreate(
            ['setting_key' => $key],
            [
                'setting_value' => $value,
                'admin_id' => $adminId
            ]
        );
    }

    /**
     * Get all settings as key-value array
     *
     * @return array
     */
    public static function getAllSettings()
    {
        return self::all()->pluck('setting_value', 'setting_key')->toArray();
    }

    public static function getLink($lang = null)
    {
        $link = News_Setting::where('setting_key', 'news_link')->value('setting_value');
        return $link ?? 'tin-tuc';
    }
}
