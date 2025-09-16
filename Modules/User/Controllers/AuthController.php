<?php

namespace Modules\User\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\User\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Modules\Master\Controllers\MasterController;
use Laravel\Socialite\Facades\Socialite;
use App\Helpers\GuzzleHelper;

class AuthController extends MasterController
{
    public function showLogin()
    {
        return view('User::auth.login');
    }

    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => 'required',
                'password' => 'required',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Store current tab as login tab
            session(['current_auth_tab' => 'login']);
            throw $e;
        }

        // Check if input is email or username
        $loginField = filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $loginCredentials = [
            $loginField => $credentials['email'],
            'password' => $credentials['password']
        ];

        if (Auth::attempt($loginCredentials, $request->boolean('remember'))) {
            $user = Auth::user();

            // Check if account is active (using is_show field)
            if (isset($user->is_show) && (int)$user->is_show !== 1) {
                Auth::logout();
                session(['current_auth_tab' => 'login']);
                return back()->withErrors([
                    'email' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ admin để được hỗ trợ.',
                ])->withInput($request->only('email', 'remember'));
            }

            // Update last login info if fields exist
            // try {
            //     $user->update([
            //         'last_login_at' => now(),
            //         'last_login_ip' => $request->ip(),
            //     ]);
            // } catch (\Exception $e) {
            //     // Ignore if columns don't exist
            // }

            // Redirect based on user type - simple check without roles
            if ($user->is_admin) {
                return redirect()->route('admin.dashboard');
            }

            // Redirect to home route, fallback to root if route doesn't exist
            try {
                return redirect()->intended(route('home'));
            } catch (\Exception $e) {
                return redirect()->intended('/');
            }
        }

        session(['current_auth_tab' => 'login']);
        return back()->withErrors([
            'email' => 'Email/tên đăng nhập hoặc mật khẩu không đúng.',
        ])->withInput($request->only('email', 'remember'));
    }

    public function showRegister()
    {
        return view('User::auth.login'); // Same view with tabs
    }

    public function register(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'username' => 'nullable|string|max:255|unique:user,username',
                'email' => 'required|string|email|max:255|unique:user,email',
                'password' => 'required|string|min:8|confirmed',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:255',
                'terms' => 'required|accepted',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Store current tab as register tab
            session(['current_auth_tab' => 'register']);
            throw $e;
        }

        // Check if this is the first user (master admin)
        $isFirstUser = User::count() === 0;

        $userData = [
            'full_name' => $request->name, // Use full_name as per actual table structure
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'is_show' => 1, // Use is_show instead of status
        ];

        // Add username if provided
        if ($request->username) {
            $userData['username'] = $request->username;
        }

        $user = User::create($userData);

        // Auto login after registration
        Auth::login($user);

        if ($isFirstUser) {
            return redirect()->route('admin.dashboard')->with('success', 'Tài khoản Admin đã được tạo thành công!');
        }

        // Redirect to home route, fallback to root if route doesn't exist
        try {
            return redirect()->intended(route('home'))->with('success', 'Đăng ký thành công!');
        } catch (\Exception $e) {
            return redirect()->intended('/')->with('success', 'Đăng ký thành công!');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Đăng xuất thành công!');
    }

    public function showForgotPassword()
    {
        return view('User::auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:user,email',
        ]);

        $token = Str::random(64);
        $user = User::where('email', $request->email)->first();
        $user->remember_token = $token;
        $user->save();

        // Send email with reset link
        try {
            Mail::send('User::auth.reset-password-email', ['token' => $token, 'email' => $request->email], function ($message) use ($request) {
                $message->to($request->email);
                $message->subject('Đặt lại mật khẩu');
            });

            return back()->with('success', 'Chúng tôi đã gửi link đặt lại mật khẩu vào email của bạn!');
        } catch (\Exception $e) {
            Log::error('Error sending reset email: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra khi gửi email. Vui lòng thử lại sau.');
        }
    }

    public function showResetPassword($token)
    {
        return view('User::auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:user,email',
            'password' => 'required|string|min:8|confirmed',
            'token' => 'required'
        ]);

        $user = User::where('email', $request->email)
            ->where('remember_token', $request->token)
            ->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Token không hợp lệ hoặc đã hết hạn.']);
        }

        $user->password = Hash::make($request->password);
        $user->remember_token = null;
        $user->save();

        return redirect()->route('login')->with('success', 'Mật khẩu đã được đặt lại thành công!');
    }

    public function clearAuthTab()
    {
        session()->forget('current_auth_tab');
        return response()->json(['success' => true]);
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Check if user already exists
            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            if ($user) {
                // Update Google ID if user exists but doesn't have it
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->getId(),
                        'google_avatar' => $googleUser->getAvatar(),
                    ]);
                }
            } else {
                // Create new user
                $user = User::create([
                    'full_name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'google_avatar' => $googleUser->getAvatar(),
                    'is_show' => 1,
                    'verified' => 1, // Google users are verified
                ]);
            }

            // Login the user
            Auth::login($user);

            // Redirect based on user type
            if ($user->is_admin) {
                return redirect()->route('admin.dashboard')->with('success', 'Đăng nhập bằng Google thành công!');
            }

            // Redirect to home route, fallback to root if route doesn't exist
            try {
                return redirect()->intended(route('home'))->with('success', 'Đăng nhập bằng Google thành công!');
            } catch (\Exception $e) {
                return redirect()->intended('/')->with('success', 'Đăng nhập bằng Google thành công!');
            }
        } catch (\Exception $e) {
            Log::error('Google OAuth error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Có lỗi xảy ra khi đăng nhập bằng Google. Vui lòng thử lại.');
        }
    }
}
