<?php

namespace Modules\User\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Modules\User\Models\User_Lang;
use Modules\User\Models\User_Setting;
use Modules\Product\Models\Product;
use Modules\Product\Models\Product_Info;
use Modules\Product\Models\Product_Lang;
use Modules\Product\Models\Product_Utility;
use Modules\User\Models\User;
use Modules\News\Models\News;
use Illuminate\Support\Facades\Hash;
use Modules\Master\Controllers\MasterController;

class UserController extends MasterController
{
    public function getRegister()
    {
        return view('User::auth.login');
    }

    // public function update(Request $request)
    // {
    //     $lang = User_Lang::get()->pluck('lang_value', 'lang_key');
    //     if (empty($request->all())) {
    //         return back()->withError('Data Error!');
    //     }
    //     $user = User::find(auth()->user()->id)->update([
    //         'email' => $request->email,
    //         'phone' => $request->phone,
    //         'first_name' => $request->first_name,
    //         'last_name' => $request->last_name,
    //         'full_name' => $request->first_name . ' ' . $request->last_name,
    //     ]);

    //     if ($user) {
    //         return back()->withSuccess($lang['success_update_info']);
    //     }
    //     return back()->withError('Server Error');
    // }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect(route('login'));
    }

    public function getUpdatePassword(Request $request)
    {
        return view('User::ForgotPassword');
    }

    /**
     * Update the authenticated user's password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'          => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Cập nhật mật khẩu thành công');
    }

    /**
     * Display the authenticated user's profile.
     */
    public function showProfile()
    {
        $user = Auth::user();
        return view('User::profile', compact('user'));
    }

    /**
     * Update the authenticated user's profile information.
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'address'   => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $user->full_name = $request->full_name;
        $user->phone     = $request->phone;
        $user->address   = $request->address;
        $user->save();

        return back()->with('success', 'Cập nhật thông tin thành công');
    }

    /**
     * Show user dashboard.
     */
    public function dashboard()
    {
        return view('Home::Home');
    }

    /**
     * Update user profile via AJAX
     */
    public function updateProfileAjax(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'address'   => 'nullable|string|max:255',
        ]);

        try {
            $user = Auth::user();
            $user->full_name = $request->full_name;
            $user->phone     = $request->phone;
            $user->address   = $request->address;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật thông tin thành công'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi cập nhật thông tin'
            ], 500);
        }
    }

    /**
     * Update password via AJAX
     */
    public function updatePasswordAjax(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        try {
            $user = Auth::user();

            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mật khẩu hiện tại không chính xác'
                ], 422);
            }

            $user->password = Hash::make($request->password);
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật mật khẩu thành công'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi cập nhật mật khẩu'
            ], 500);
        }
    }

    /**
     * Update user avatar
     */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|max:2048'
        ]);

        try {
            $user = Auth::user();

            // Delete old avatar if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Store new avatar
            $avatarPath = $request->file('avatar')->store('avatars', 'public');

            $user->avatar = $avatarPath;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật avatar thành công',
                'avatar_url' => Storage::url($avatarPath)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi cập nhật avatar'
            ], 500);
        }
    }

    /**
     * Remove user avatar
     */
    public function removeAvatar(Request $request)
    {
        try {
            $user = Auth::user();

            // Delete avatar file if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = null;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Xóa avatar thành công'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xóa avatar'
            ], 500);
        }
    }

    /**
     * Get reading history
     */
    public function getReadingHistory(Request $request)
    {
        try {
            $ids = $request->get('ids', []);

            if (empty($ids)) {
                return response()->json([
                    'success' => true,
                    'data' => []
                ]);
            }

            // Convert string to array if needed
            if (is_string($ids)) {
                $ids = explode(',', $ids);
            }

            // Filter valid IDs
            $ids = array_filter($ids, function ($id) {
                return is_numeric($id) && $id > 0;
            });

            if (empty($ids)) {
                return response()->json([
                    'success' => true,
                    'data' => []
                ]);
            }

            $news = News::whereIn('id', $ids)
                ->where('is_show', 1)
                ->orderBy('created_at', 'desc')
                ->get(['id', 'title', 'friendly_link', 'num_view', 'created_at']);

            return response()->json([
                'success' => true,
                'data' => $news
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tải lịch sử đọc'
            ], 500);
        }
    }

    // Legacy methods - keep for backward compatibility
    public function User(Request $request)
    {
        if (auth()->guest()) {
            Session::put('url', route('user'));
            return redirect(route('login'));
        }
        $user['setting'] = User_Setting::where('lang', Config('ims.cur.lang'))
            ->get()
            ->pluck('setting_value', 'setting_key');
        $user['user_lang'] = User_Lang::get()->pluck('lang_value', 'lang_key');
        $user['user'] = auth()->user();
        $list = explode(',', auth()->user()->list_save ?? '');
        $user['products'] = Product::whereIn('item_id', $list)->get();
        $info = Product_Info::get();
        $user['arr_info'] = [];
        foreach ($info as $key => $item) {
            $user['arr_info'][$item->item_id] = $item;
        }
        $user['arr_utility'] = Product_Utility::get();
        $user['product_lang'] = Product_Lang::where("lang", Config("ims.cur.lang"))
            ->get()->pluck("lang_value", "lang_key");
        return view('User::User', ['user' => $user]);
    }

    // Utility methods for AJAX requests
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
        $captcha = captcha_src() ?? '';
        return response()->json([
            'errors' => empty($captcha),
            'src' => $captcha
        ]);
    }

    public function checkCaptcha(Request $request)
    {
        $captcha = empty($request->captcha) ? 'a' : $request->captcha;
        return response()->json([
            'errors' => !captcha_check($captcha)
        ]);
    }

    public function getDistrict(Request $request)
    {
        try {
            $district = getAllDistrict($request->city);
            $html = '<option value="">Chọn --</option>';
            foreach ($district as $key => $item) {
                $html .= '<option value="' . $item->code . '">' . $item->title ?? '' . '</option>';
            }
            return response()->json([
                'errors' => false,
                'html' => $html
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'errors' => true,
                'html' => '<option value="">Chọn --</option>'
            ]);
        }
    }

    public function getWard(Request $request)
    {
        try {
            $ward = getAllWard($request->city, $request->district);
            $html = '<option value="">Chọn --</option>';
            foreach ($ward as $key => $item) {
                $html .= '<option value="' . $item->code . '">' . $item->title ?? '' . '</option>';
            }
            return response()->json([
                'errors' => false,
                'html' => $html
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'errors' => true,
                'html' => '<option value="">Chọn --</option>'
            ]);
        }
    }
}
