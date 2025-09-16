<?php

namespace Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SysOption;
use Illuminate\Support\Facades\Log;

class MasterAdminController extends Controller
{
    public function __construct()
    {
        // Get all system options
        $master['settings'] = SysOption::all()->pluck('option_value', 'option_name')->toArray();

        // Debug log instead of dd() to avoid stopping execution
        Log::info('MasterAdminController: $master data', [
            'settings_count' => count($master['settings']),
            'settings_keys' => array_keys($master['settings']),
            'sample_settings' => array_slice($master['settings'], 0, 5, true)
        ]);

        // Share the master variable with all views
        view()->share('master', $master);
    }
}
