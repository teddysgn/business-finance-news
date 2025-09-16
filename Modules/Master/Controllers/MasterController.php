<?php

namespace Modules\Master\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Master\Models\Banner;
use Modules\Master\Models\Menu;
use Modules\News\Models\News_Group;
use Modules\News\Models\News_Setting;
use Illuminate\Support\Facades\View;
use App\Models\SysOption;

class MasterController extends Controller
{
    public function __construct()
    {
        $master = [];

        // Get current language
        $currentLang = config('app.locale', 'vi');

        // Get site settings
        $master['settings'] = SysOption::all()->pluck('option_value', 'option_name')->toArray();

        $master['news_settings'] = News_Setting::all()->pluck('setting_value', 'setting_key')->toArray();
        // Get news categories for navigation
        $master['categories'] = News_Group::where('is_show', 1)
            ->where('lang', $currentLang)
            ->orderBy('show_order')
            ->get();
        // Site info for SEO
        $master['site'] = [
            'name' => $master['settings']['company_name'] ?? 'Báo Điện Tử',
            'description' => $master['settings']['company_address'] ?? 'Thông tin nhanh - Chính xác',
            'keywords' => '', // nếu có key keywords thì lấy ở đây
            'logo' => $master['settings']['company_logo'] ?? null,
            'site_favicon' => $master['settings']['site_favicon'] ?? null,
            'url' => url('/'),
            'email' => $master['settings']['company_email'] ?? 'contact@example.com',
            'phone' => $master['settings']['company_phone'] ?? '',
            'address' => $master['settings']['company_address'] ?? '',
            // Nếu có các trường social thì lấy thêm
            'facebook' => $master['settings']['social_facebook'] ?? '',
            'twitter' => $master['settings']['social_twitter'] ?? '',
            'youtube' => $master['settings']['social_youtube'] ?? '',
        ];
        // Weather info (can be integrated with weather API later)
        $master['weather'] = [
            'city' => 'Hà Nội',
            'temperature' => '28°C',
            'condition' => 'Nắng nhẹ',
            'icon' => 'fas fa-cloud-sun'
        ];

        // Share master data with all views
        View::share('master', $master);
    }
}
