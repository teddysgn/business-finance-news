<?php

namespace Modules\Admin\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Modules\User\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Modules\News\Models\News;
use App\Models\Comment;
use App\Models\SysOption;
use Illuminate\Support\Facades\Cache;
use Modules\Admin\Controllers\MasterAdminController;

class AdminController extends MasterAdminController
{
    public function __construct()
    {
        // Apply permission middleware to all methods
        $this->middleware('permission:dashboard.view')->only(['index', 'dashboardStats']);

        $this->middleware('permission:config.view')->only(['config']);
        $this->middleware('permission:config.edit')->only(['configSave']);
        $this->middleware('permission:banner.view')->only(['banner']);
        $this->middleware('permission:banner.group')->only(['bannerGroup']);
        $this->middleware('permission:chart.view')->only(['chart']);
        $this->middleware('permission:category.view')->only(['category']);
        $this->middleware('permission:category.create')->only(['categoryCreate']);

        $this->middleware('permission:user.view')->only(['user']);
        $this->middleware('permission:comment.view')->only(['comment']);
        $this->middleware('permission:user_admin.view')->only(['userAdminIndex', 'userAdminShow']);
        $this->middleware('permission:user_admin.create')->only(['userAdminCreate', 'userAdminStore']);
        $this->middleware('permission:user_admin.edit')->only(['userAdminEdit', 'userAdminUpdate']);
        $this->middleware('permission:user_admin.delete')->only(['userAdminDelete']);
        $this->middleware('permission:user_admin.toggle_status')->only(['userAdminToggleStatus']);
    }

    public function index()
    {
        return view("Admin::dashboard.index");
    }



    public function config()
    {
        // Get current configuration values
        $config = [
            'company_name' => SysOption::get('company_name', ''),
            'company_email' => SysOption::get('company_email', ''),
            'company_phone' => SysOption::get('company_phone', ''),
            'company_address' => SysOption::get('company_address', ''),
            'company_logo' => SysOption::get('company_logo', ''),
            'sender_name' => SysOption::get('sender_name', ''),
            'sender_email' => SysOption::get('sender_email', ''),
            'email_subject' => SysOption::get('email_subject', ''),
            'email_content' => SysOption::get('email_content', ''),
            // SMTP Configuration
            'mail_driver' => SysOption::get('mail_driver', 'smtp'),
            'smtp_host' => SysOption::get('smtp_host', ''),
            'smtp_port' => SysOption::get('smtp_port', '587'),
            'smtp_username' => SysOption::get('smtp_username', ''),
            'smtp_password' => SysOption::get('smtp_password', ''),
            'site_favicon' => SysOption::get('site_favicon', ''),
            'smtp_encryption' => SysOption::get('smtp_encryption', 'tls'),
            // Footer fields
            'editor_in_chief' => SysOption::get('editor_in_chief', ''),
            'deputy_editor_1' => SysOption::get('deputy_editor_1', ''),
            'deputy_editor_2' => SysOption::get('deputy_editor_2', ''),
            'license_number' => SysOption::get('license_number', ''),
            'license_date' => SysOption::get('license_date', ''),
            'copyright_text' => SysOption::get('copyright_text', ''),
            'copyright_disclaimer' => SysOption::get('copyright_disclaimer', ''),
            'dmca_badge' => SysOption::get('dmca_badge', true),
            'ssl_badge' => SysOption::get('ssl_badge', true),
            'government_verification_url' => SysOption::get('government_verification_url', ''),
            'mobile_app_ios' => SysOption::get('mobile_app_ios', ''),
            'mobile_app_android' => SysOption::get('mobile_app_android', ''),
            'about_url' => SysOption::get('about_url', ''),
            'terms_url' => SysOption::get('terms_url', ''),
            'privacy_url' => SysOption::get('privacy_url', ''),
            'advertising_url' => SysOption::get('advertising_url', ''),
            'careers_url' => SysOption::get('careers_url', ''),
            'contact_url' => SysOption::get('contact_url', ''),
            'social_instagram' => SysOption::get('social_instagram', ''),
            'social_tiktok' => SysOption::get('social_tiktok', ''),
        ];
        return view("Admin::config.index", compact('config'));
    }

    public function configSave(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|email|max:255',
            'company_phone' => 'required|string|max:20',
            'company_address' => 'required|string',
            'company_logo' => 'nullable|string',
            'sender_name' => 'nullable|string|max:255',
            'sender_email' => 'nullable|email|max:255',
            'email_subject' => 'nullable|string|max:255',
            'email_content' => 'nullable|string',
            'site_favicon' => 'nullable|string',
            // SMTP validation
            'mail_driver' => 'required|in:smtp,sendmail,mailgun',
            'smtp_host' => 'required_if:mail_driver,smtp|string|max:255',
            'smtp_port' => 'required_if:mail_driver,smtp|integer|min:1|max:65535',
            'smtp_username' => 'required_if:mail_driver,smtp|string|max:255',
            'smtp_password' => 'required_if:mail_driver,smtp|string|max:255',
            'smtp_encryption' => 'nullable|in:tls,ssl',
            'social_instagram' => 'nullable|string',
            'social_tiktok' => 'nullable|string',
            'editor_in_chief' => 'nullable|string',
            'deputy_editor_1' => 'nullable|string',
            'deputy_editor_2' => 'nullable|string',
            'license_number' => 'nullable|string',
            'license_date' => 'nullable|string',
            'copyright_text' => 'nullable|string',
            'copyright_disclaimer' => 'nullable|string',
            'dmca_badge' => 'nullable|boolean',
            'ssl_badge' => 'nullable|boolean',
            'government_verification_url' => 'nullable|string',
            'mobile_app_ios' => 'nullable|string',
            'mobile_app_android' => 'nullable|string',
            'about_url' => 'nullable|string',
            'terms_url' => 'nullable|string',
            'privacy_url' => 'nullable|string',
            'advertising_url' => 'nullable|string',
            'careers_url' => 'nullable|string',
            'contact_url' => 'nullable|string',
        ]);

        try {
            // Handle logo path - no need to upload, just save the path from file manager
            $logoPath = $request->company_logo ?? \App\Models\SysOption::get('company_logo', '');

            // Save configuration options
            $options = [
                'company_name' => [
                    'value' => $request->company_name,
                    'type' => 'string',
                    'description' => 'Tên công ty'
                ],
                'company_email' => [
                    'value' => $request->company_email,
                    'type' => 'string',
                    'description' => 'Email liên hệ công ty'
                ],
                'company_phone' => [
                    'value' => $request->company_phone,
                    'type' => 'string',
                    'description' => 'Số điện thoại công ty'
                ],
                'company_address' => [
                    'value' => $request->company_address,
                    'type' => 'string',
                    'description' => 'Địa chỉ công ty'
                ],
                'company_logo' => [
                    'value' => $logoPath,
                    'type' => 'string',
                    'description' => 'Logo công ty'
                ],
                'sender_name' => [
                    'value' => $request->sender_name ?? '',
                    'type' => 'string',
                    'description' => 'Tên người gửi email'
                ],
                'sender_email' => [
                    'value' => $request->sender_email ?? '',
                    'type' => 'string',
                    'description' => 'Email người gửi'
                ],
                'email_subject' => [
                    'value' => $request->email_subject ?? '',
                    'type' => 'string',
                    'description' => 'Chủ đề email mặc định'
                ],
                'email_content' => [
                    'value' => $request->email_content ?? '',
                    'type' => 'string',
                    'description' => 'Nội dung email mặc định'
                ],
                // SMTP Configuration
                'mail_driver' => [
                    'value' => $request->mail_driver ?? 'smtp',
                    'type' => 'string',
                    'description' => 'Mail driver'
                ],
                'smtp_host' => [
                    'value' => $request->smtp_host ?? '',
                    'type' => 'string',
                    'description' => 'SMTP Host'
                ],
                'smtp_port' => [
                    'value' => $request->smtp_port ?? '587',
                    'type' => 'string',
                    'description' => 'SMTP Port'
                ],
                'smtp_username' => [
                    'value' => $request->smtp_username ?? '',
                    'type' => 'string',
                    'description' => 'SMTP Username'
                ],
                'smtp_password' => [
                    'value' => $request->smtp_password ?? '',
                    'type' => 'string',
                    'description' => 'SMTP Password'
                ],
                'smtp_encryption' => [
                    'value' => $request->smtp_encryption ?? 'tls',
                    'type' => 'string',
                    'description' => 'SMTP Encryption'
                ],
                'site_favicon' => [
                    'value' => $request->site_favicon ?? '',
                    'type' => 'string',
                    'description' => 'Favicon'
                ],
                // Footer fields
                'editor_in_chief' => [
                    'value' => $request->editor_in_chief ?? '',
                    'type' => 'string',
                    'description' => 'Tổng Biên tập'
                ],
                'deputy_editor_1' => [
                    'value' => $request->deputy_editor_1 ?? '',
                    'type' => 'string',
                    'description' => 'Phó Tổng Biên tập 1'
                ],
                'deputy_editor_2' => [
                    'value' => $request->deputy_editor_2 ?? '',
                    'type' => 'string',
                    'description' => 'Phó Tổng Biên tập 2'
                ],
                'license_number' => [
                    'value' => $request->license_number ?? '',
                    'type' => 'string',
                    'description' => 'Giấy phép số'
                ],
                'license_date' => [
                    'value' => $request->license_date ?? '',
                    'type' => 'string',
                    'description' => 'Ngày cấp giấy phép'
                ],
                'copyright_text' => [
                    'value' => $request->copyright_text ?? '',
                    'type' => 'string',
                    'description' => 'Bản quyền footer'
                ],
                'copyright_disclaimer' => [
                    'value' => $request->copyright_disclaimer ?? '',
                    'type' => 'string',
                    'description' => 'Chú thích bản quyền footer'
                ],
                'dmca_badge' => [
                    'value' => $request->dmca_badge ?? true,
                    'type' => 'boolean',
                    'description' => 'Hiển thị DMCA badge'
                ],
                'ssl_badge' => [
                    'value' => $request->ssl_badge ?? true,
                    'type' => 'boolean',
                    'description' => 'Hiển thị SSL badge'
                ],
                'government_verification_url' => [
                    'value' => $request->government_verification_url ?? '',
                    'type' => 'string',
                    'description' => 'Link xác thực Bộ TT&TT'
                ],
                'mobile_app_ios' => [
                    'value' => $request->mobile_app_ios ?? '',
                    'type' => 'string',
                    'description' => 'Link app iOS'
                ],
                'mobile_app_android' => [
                    'value' => $request->mobile_app_android ?? '',
                    'type' => 'string',
                    'description' => 'Link app Android'
                ],
                'about_url' => [
                    'value' => $request->about_url ?? '',
                    'type' => 'string',
                    'description' => 'Link giới thiệu'
                ],
                'terms_url' => [
                    'value' => $request->terms_url ?? '',
                    'type' => 'string',
                    'description' => 'Link điều khoản'
                ],
                'privacy_url' => [
                    'value' => $request->privacy_url ?? '',
                    'type' => 'string',
                    'description' => 'Link chính sách bảo mật'
                ],
                'advertising_url' => [
                    'value' => $request->advertising_url ?? '',
                    'type' => 'string',
                    'description' => 'Link quảng cáo'
                ],
                'careers_url' => [
                    'value' => $request->careers_url ?? '',
                    'type' => 'string',
                    'description' => 'Link tuyển dụng'
                ],
                'contact_url' => [
                    'value' => $request->contact_url ?? '',
                    'type' => 'string',
                    'description' => 'Link liên hệ'
                ],
                'social_instagram' => [
                    'value' => $request->social_instagram ?? '',
                    'type' => 'string',
                    'description' => 'Instagram'
                ],
                'social_tiktok' => [
                    'value' => $request->social_tiktok ?? '',
                    'type' => 'string',
                    'description' => 'TikTok'
                ],
            ];

            \App\Models\SysOption::setMany($options);
            Cache::forget('admin_settings');
            return redirect()->route('admin.config')
                ->with('success', 'Cấu hình đã được lưu thành công!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function testSmtpConnection(Request $request)
    {
        $request->validate([
            'smtp_host' => 'required|string',
            'smtp_port' => 'required|integer',
            'smtp_username' => 'required|string',
            'smtp_password' => 'required|string',
            'smtp_encryption' => 'nullable|in:tls,ssl',
        ]);

        try {
            // Configure mail settings temporarily
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => $request->smtp_host,
                'mail.mailers.smtp.port' => $request->smtp_port,
                'mail.mailers.smtp.username' => $request->smtp_username,
                'mail.mailers.smtp.password' => $request->smtp_password,
                'mail.mailers.smtp.encryption' => $request->smtp_encryption,
            ]);

            // Test connection by attempting to create a socket connection
            $fp = @fsockopen($request->smtp_host, $request->smtp_port, $errno, $errstr, 10);

            if (!$fp) {
                throw new \Exception("Cannot connect to {$request->smtp_host}:{$request->smtp_port} - {$errstr}");
            }

            fclose($fp);

            return response()->json([
                'success' => true,
                'message' => 'Kết nối SMTP thành công!'
            ]);
        } catch (\Exception $e) {
            Log::error('SMTP connection test failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Kết nối thất bại: ' . $e->getMessage()
            ]);
        }
    }

    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
            'sender_name' => 'required|string',
            'sender_email' => 'required|email',
            'email_subject' => 'required|string',
            'email_content' => 'required|string',
        ]);

        try {
            // Get current SMTP configuration
            $smtpConfig = [
                'host' => \App\Models\SysOption::get('smtp_host'),
                'port' => \App\Models\SysOption::get('smtp_port', 587),
                'username' => \App\Models\SysOption::get('smtp_username'),
                'password' => \App\Models\SysOption::get('smtp_password'),
                'encryption' => \App\Models\SysOption::get('smtp_encryption', 'tls'),
            ];

            // Configure mail settings
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => $smtpConfig['host'],
                'mail.mailers.smtp.port' => $smtpConfig['port'],
                'mail.mailers.smtp.username' => $smtpConfig['username'],
                'mail.mailers.smtp.password' => $smtpConfig['password'],
                'mail.mailers.smtp.encryption' => $smtpConfig['encryption'],
                'mail.from.address' => $request->sender_email,
                'mail.from.name' => $request->sender_name,
            ]);

            // Send test email
            Mail::send([], [], function ($message) use ($request) {
                $message->to($request->test_email)
                    ->subject($request->email_subject)
                    ->html($request->email_content);
            });

            return response()->json([
                'success' => true,
                'message' => 'Email đã được gửi thành công!'
            ]);
        } catch (\Exception $e) {
            Log::error('Test email failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gửi email thất bại: ' . $e->getMessage()
            ]);
        }
    }

    public function banner()
    {
        return view("Admin::banner.index");
    }

    public function bannerGroup()
    {
        return view("Admin::banner.group");
    }

    public function chart()
    {
        return view("Admin::chart.index");
    }

    public function category()
    {
        return view("Admin::category.index");
    }

    public function categoryCreate()
    {
        return view("Admin::category.create");
    }



    public function user()
    {
        return view("Admin::user.index");
    }

    public function comment()
    {
        return view("Admin::comment.index");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Đăng xuất thành công');
    }

    public function getUpdatePassword(Request $request)
    {
        return view('User::ForgotPassword');
    }

    public function updatePassword(Request $request)
    {
        if (empty($request->all())) {
            return back()
                ->withInput()
                ->withError('Data Error!');
        }

        $user = User::where('email', $request->email)->first();
        if (empty($user)) {
            return back()->with('error', 'Không tìm thấy email đã đăng ký');
        }

        if (!empty($request->token) && $request->token != $user->remember_token) {
            return back()->with('error', 'Mã bảo mật không đúng. Vui lòng kiểm tra lại email.');
        }

        try {
            User::where('email', $request->email)->update([
                'password' => $this->md25($request->password),
            ]);
            return redirect(route('cart.checkout.step1'))->withSuccess('Cập nhật mật khẩu thành công');
        } catch (Exception $e) {
            Log::debug('Error update password: ' . $e->getMessage());
            return back()->withError('Server Errors !');
        }
    }

    // public function User(Request $request)
    // {
    //     if (auth()->guest()) {
    //         Session::put('url', route('user'));
    //         return redirect(route('login'));
    //     }
    //     $user['setting'] = User_Setting::where('lang', Config('ims.cur.lang'))
    //         ->get()
    //         ->pluck('setting_value', 'setting_key');
    //     $user['user_lang'] = User_Lang::get()->pluck('lang_value', 'lang_key');
    //     $user['user'] = auth()->user();
    //     $list = explode(',', auth()->user()->list_save ?? '');
    //     $user['products'] = Product::whereIn('item_id', $list)->get();
    //     $info = Product_Info::get();
    //     $user['arr_info'] = [];
    //     foreach ($info as $key => $item) {
    //         $user['arr_info'][$item->item_id] = $item;
    //     }
    //     $user['arr_utility'] = Product_Utility::get();
    //     $user['product_lang'] = Product_Lang::where("lang", Config("ims.cur.lang"))
    //         ->get()->pluck("lang_value", "lang_key");
    //     return view('User::User', ['user' => $user]);
    // }

    public function checkEmailRegister(Request $request)
    {
        if (empty($request->email)) {
            return response()->json([
                'errors' => true,
                'msg' => 'Email trống',
            ]);
        }

        $check = User::where('email', $request->email)->count();
        return response()->json([
            'errors' => $check > 0,
            'msg' => $check > 0 ? 'Email này đã được đăng ký.' : '',
        ]);
    }

    public function renderCaptcha()
    {
        // captcha();
        // $captcha = captcha_src() ?? '';
        $captcha = '';
        return response()->json([
            'errors' => empty($captcha),
            'src' => $captcha
        ]);
    }

    public function checkCaptcha(Request $request)
    {
        $captcha = empty($request->captcha) ? 'a' : $request->captcha;
        return response()->json([
            'errors' => true // !captcha_check($captcha) - function not available
        ]);
    }

    // Admin User Management Methods

    /**
     * Display a listing of admin users.
     */
    public function userAdminIndex()
    {
        $users = User::where('email', 'LIKE', '%admin%')
            ->orWhere('id', 1)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('Admin::user_admin.index', compact('users'));
    }

    /**
     * Show the form for creating a new admin user.
     */
    public function userAdminCreate()
    {
        return view('Admin::user_admin.create');
    }

    /**
     * Store a newly created admin user.
     */
    public function userAdminStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:user,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'role' => 'required|in:admin,super_admin,editor',
        ]);

        // Check if user can create super admin
        // if ($request->role === 'super_admin' && !auth()->user()->hasRole('super_admin')) {
        //     return redirect()->back()->with('error', 'Bạn không có quyền tạo Super Admin!');
        // }

        $userData = [
            'full_name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'is_show' => 1, // Use is_show instead of status based on database schema
        ];

        $user = User::create($userData);

        // Assign role to user
        $user->assignRole($request->role);

        return redirect()->route('admin.user-admin.index')
            ->with('success', 'Tài khoản admin đã được tạo thành công!');
    }

    /**
     * Display the specified admin user.
     */
    public function userAdminShow($id)
    {
        $user = User::findOrFail($id);
        return view('Admin::user_admin.show', compact('user'));
    }

    /**
     * Show the form for editing the specified admin user.
     */
    public function userAdminEdit($id)
    {
        $user = User::findOrFail($id);
        return view('Admin::user_admin.edit', compact('user'));
    }

    /**
     * Update the specified admin user.
     */
    public function userAdminUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('user', 'email')->ignore($id)],
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'role' => 'required|in:admin,super_admin',
        ]);

        $userData = [
            'full_name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        // Debug: Check current data and update
        Log::info('Before update:', [
            'user_id' => $id,
            'current_full_name' => $user->full_name,
            'new_full_name' => $request->name,
            'update_data' => $userData
        ]);

        $result = $user->update($userData);

        // Refresh the model to get updated data
        $user->refresh();

        Log::info('After update:', [
            'update_result' => $result,
            'updated_full_name' => $user->full_name,
            'all_user_data' => $user->toArray()
        ]);

        return redirect()->route('admin.user-admin.index')
            ->with('success', 'Tài khoản admin đã được cập nhật thành công!');
    }

    /**
     * Remove the specified admin user.
     */
    public function userAdminDelete($id)
    {
        $user = User::findOrFail($id);

        // Prevent deleting the first admin (super admin)
        if ($user->id === 1) {
            return redirect()->route('admin.user-admin.index')
                ->with('error', 'Không thể xóa tài khoản Super Admin!');
        }

        $user->delete();

        return redirect()->route('admin.user-admin.index')
            ->with('success', 'Tài khoản admin đã được xóa thành công!');
    }

    /**
     * Toggle user status (active/inactive).
     */
    public function userAdminToggleStatus($id)
    {
        $user = User::findOrFail($id);

        // Prevent deactivating the first admin
        if ($user->id === 1) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể thay đổi trạng thái Super Admin!'
            ]);
        }

        $user->is_show = $user->is_show ? 0 : 1; // Use is_show instead of status
        $user->save();

        return response()->json([
            'success' => true,
            'status' => $user->is_show,
            'message' => $user->is_show ? 'Tài khoản đã được kích hoạt!' : 'Tài khoản đã được vô hiệu hóa!'
        ]);
    }

    /**
     * API: Dashboard statistics for Chart.js
     */
    public function dashboardStats(Request $request)
    {
        // Get period from request, default to 30 days
        $period = $request->get('period', 30);
        $days = (int) $period;

        // Current month statistics
        $currentMonth = now()->startOfMonth();
        $previousMonth = now()->subMonth()->startOfMonth();

        // Tổng số bài viết
        $totalNews = News::count();
        $currentMonthNews = News::where('created_at', '>=', $currentMonth)->count();
        $previousMonthNews = News::whereBetween('created_at', [$previousMonth, $currentMonth])->count();
        $newsGrowth = $previousMonthNews > 0 ? round((($currentMonthNews - $previousMonthNews) / $previousMonthNews) * 100, 1) : 0;

        // Tổng số người dùng (user thường, không phải admin)
        $totalUsers = User::where('is_admin', 0)->count();
        $currentMonthUsers = User::where('is_admin', 0)
            ->where('created_at', '>=', $currentMonth)->count();
        $previousMonthUsers = User::where('is_admin', 0)
            ->whereBetween('created_at', [$previousMonth, $currentMonth])->count();
        $usersGrowth = $previousMonthUsers > 0 ? round((($currentMonthUsers - $previousMonthUsers) / $previousMonthUsers) * 100, 1) : 0;

        // Tổng số bình luận
        $totalComments = Comment::count();
        $currentMonthComments = Comment::where('created_at', '>=', $currentMonth)->count();
        $previousMonthComments = Comment::whereBetween('created_at', [$previousMonth, $currentMonth])->count();
        $commentsGrowth = $previousMonthComments > 0 ? round((($currentMonthComments - $previousMonthComments) / $previousMonthComments) * 100, 1) : 0;

        // Tổng lượt xem
        $totalViews = News::sum('num_view');
        $currentMonthViews = News::where('created_at', '>=', $currentMonth)->sum('num_view');
        $previousMonthViews = News::whereBetween('created_at', [$previousMonth, $currentMonth])->sum('num_view');
        $viewsGrowth = $previousMonthViews > 0 ? round((($currentMonthViews - $previousMonthViews) / $previousMonthViews) * 100, 1) : 0;

        // Thống kê lượt xem theo ngày trong khoảng thời gian được chọn
        $viewsByDay = News::selectRaw('DATE(created_at) as date, SUM(num_view) as views')
            ->where('created_at', '>=', now()->subDays($days - 1))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Thống kê bài viết theo tháng trong 12 tháng gần nhất
        $newsByMonth = News::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top 4 bài báo nhiều lượt xem hôm nay
        $topNewsToday = News::where('is_show', 1)
            ->whereDate('created_at', now()->toDateString())
            ->orderByDesc('num_view')
            ->limit(4)
            ->get(['id', 'title', 'num_view', 'picture', 'created_at', 'friendly_link', 'group_id']);
        // Top 4 bài báo nhiều lượt xem tuần này
        $topNewsWeek = News::where('is_show', 1)
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->orderByDesc('num_view')
            ->limit(4)
            ->get(['id', 'title', 'num_view', 'picture', 'created_at', 'friendly_link', 'group_id']);
        // Top 4 bài báo nhiều lượt xem tháng này
        $topNewsMonth = News::where('is_show', 1)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->orderByDesc('num_view')
            ->limit(4)
            ->get(['id', 'title', 'num_view', 'picture', 'created_at', 'friendly_link', 'group_id']);

        return response()->json([
            'total_news' => $totalNews,
            'total_users' => $totalUsers,
            'total_comments' => $totalComments,
            'total_views' => $totalViews,
            'growth' => [
                'news' => $newsGrowth,
                'users' => $usersGrowth,
                'comments' => $commentsGrowth,
                'views' => $viewsGrowth,
            ],
            'views_by_day' => $viewsByDay,
            'news_by_month' => $newsByMonth,
            'top_news_today' => $topNewsToday,
            'top_news_week' => $topNewsWeek,
            'top_news_month' => $topNewsMonth,
            'period' => $period,
        ]);
    }
}
