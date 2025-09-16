@extends('Master::Master')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
@section('css')
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
@endsection
@push('js')
    <script src="{{ mix('js/app.js') }}"></script>
@endpush
@section('meta')
    <title>Đăng nhập</title>
    <meta name="description" content="Đăng nhập để trải nghiệm đầy đủ các tính năng và nhận thông tin cập nhật mới nhất từ chúng tôi.">
    <meta name="keywords" content="Đăng nhập, Đăng ký, Tài khoản, Báo Điện Tử">
    <meta name="author" content="Báo Điện Tử">
    <meta name="robots" content="index, follow">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0ea5e9">
@endsection
@section('content')
    <main class="w-full max-w-5xl mx-auto mt-10 overflow-hidden bg-white rounded-lg shadow-lg">
        <div class="container z-10 max-w-5xl mx-auto">
            <div class="flex flex-col overflow-hidden shadow-xl md:flex-row rounded-xl">
                <!-- Left Side - Image and Info -->
                <div class="relative flex flex-col justify-between p-8 overflow-hidden text-white md:w-1/2 bg-primary-600">
                    <div class="absolute top-0 left-0 w-full h-full opacity-10">
                        <img src="https://placehold.co/800x1200/0ea5e9/FFFFFF?text=News" alt="Background" class="object-cover w-full h-full">
                    </div>

                    <div class="relative z-10">
                        <a href="/" class="inline-flex items-center mb-8">
                            <i class="mr-2 text-3xl fas fa-newspaper"></i>
                            <span class="text-2xl font-bold">Báo Điện Tử</span>
                        </a>

                        <h1 class="mb-4 text-3xl font-bold md:text-4xl">Chào mừng trở lại!</h1>
                        <p class="mb-6 text-primary-100">Đăng nhập để trải nghiệm đầy đủ các tính năng và nhận thông tin cập nhật mới nhất từ chúng tôi.</p>

                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="p-2 mr-3 rounded-full bg-primary-500">
                                    <i class="fas fa-bookmark"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold">Lưu bài viết yêu thích</h3>
                                    <p class="text-sm text-primary-100">Dễ dàng lưu và truy cập các bài viết bạn quan tâm</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="p-2 mr-3 rounded-full bg-primary-500">
                                    <i class="fas fa-bell"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold">Thông báo cập nhật</h3>
                                    <p class="text-sm text-primary-100">Nhận thông báo về các tin tức mới nhất từ các chủ đề bạn quan tâm</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="p-2 mr-3 rounded-full bg-primary-500">
                                    <i class="fas fa-comment"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold">Bình luận và tương tác</h3>
                                    <p class="text-sm text-primary-100">Tham gia thảo luận và chia sẻ ý kiến của bạn với cộng đồng</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 mt-8">
                        <p class="text-sm text-primary-100">© 2025 Báo Điện Tử. Tất cả quyền được bảo lưu.</p>
                    </div>
                </div>

                <!-- Right Side - Auth Forms -->
                <div class="p-8 bg-white md:w-1/2">
                    <!-- Tabs -->
                    <div class="flex mb-8 border-b border-gray-200 auth-tabs">
                        <button id="login-tab" class="w-1/2 py-3 font-medium text-center border-b-2 text-primary-600 border-primary-500">Đăng Nhập</button>
                        <button id="register-tab" class="w-1/2 py-3 font-medium text-center text-gray-500">Đăng Ký</button>
                    </div>

                    <!-- Login Form -->
                    <div id="login-form" class="fade-in">
                        <div class="mb-6">
                            <h2 class="mb-2 text-2xl font-bold text-gray-800">Đăng nhập vào tài khoản</h2>
                            <p class="text-gray-600">Nhập thông tin đăng nhập của bạn để tiếp tục</p>
                        </div>

                        @if (session('success'))
                            <div class="text-green-600 success-message">
                                <i class="mr-2 fas fa-check-circle"></i> {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="text-red-600 error-message">
                                <i class="mr-2 fas fa-exclamation-circle"></i> {{ session('error') }}
                            </div>
                        @endif

                        <form class="space-y-4" action="{{ route('login') }}" method="POST">
                            @csrf
                            <div>
                                <label for="email" class="block mb-1 text-sm font-medium text-gray-700">Email hoặc tên đăng nhập</label>
                                <input type="text" id="email" name="email" class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none @error('email') border-red-500 @enderror" placeholder="example@email.com" value="{{ old('email') }}">
                                @error('email')
                                    <span class="text-red-600 error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label for="password" class="block text-sm font-medium text-gray-700">Mật khẩu</label>
                                    <a href="{{ route('password.request') }}" class="text-sm text-primary-600 hover:text-primary-700">Quên mật khẩu?</a>
                                </div>
                                <div class="relative">
                                    <input type="password" id="password" name="password" class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none @error('password') border-red-500 @enderror" placeholder="••••••••">
                                    <button type="button" class="absolute text-gray-500 transform -translate-y-1/2 right-3 top-1/2 hover:text-gray-700" id="toggle-password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="text-red-600 error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" id="remember" name="remember" class="w-4 h-4 border-gray-300 rounded text-primary-600 focus:ring-primary-500">
                                <label for="remember" class="block ml-2 text-sm text-gray-700">Ghi nhớ đăng nhập</label>
                            </div>

                            <button type="submit" class="flex items-center justify-center w-full px-4 py-2 text-white transition rounded-lg bg-primary-600 hover:bg-primary-700">
                                <i class="mr-2 fas fa-sign-in-alt"></i> Đăng Nhập
                            </button>
                        </form>

                        <div class="mt-6">
                            <div class="relative">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-gray-300"></div>
                                </div>
                                <div class="relative flex justify-center text-sm">
                                    <span class="px-2 text-gray-500 bg-white">Hoặc đăng nhập với</span>
                                </div>
                            </div>

                            <div class="mx-auto gap-3 mt-6">
                                <a href="{{ route('google.login') }}" class="flex items-center justify-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm social-btn hover:bg-gray-50">
                                    <i class="text-red-500 fab fa-google"></i>
                                </a>
                                {{-- <button type="button" class="flex items-center justify-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm social-btn hover:bg-gray-50">
                                    <i class="text-blue-600 fab fa-facebook"></i>
                                </button>
                                <button type="button" class="flex items-center justify-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm social-btn hover:bg-gray-50">
                                    <i class="text-gray-800 fab fa-apple"></i> --}}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Register Form (Hidden by default) -->
                    <div id="register-form" class="hidden fade-in">
                        <div class="mb-6">
                            <h2 class="mb-2 text-2xl font-bold text-gray-800">Tạo tài khoản mới</h2>
                            <p class="text-gray-600">Điền thông tin của bạn để đăng ký tài khoản</p>
                        </div>

                        <form class="space-y-4" action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div>
                                    <label for="name" class="block mb-1 text-sm font-medium text-gray-700">Họ tên</label>
                                    <input type="text" id="name" name="name" class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none @error('name') border-red-500 @enderror" placeholder="Nguyễn Văn A" value="{{ old('name') }}">
                                    @error('name')
                                        <span class="text-red-600 error-message">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label for="username" class="block mb-1 text-sm font-medium text-gray-700">Tên đăng nhập</label>
                                    <input type="text" id="username" name="username" class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none @error('username') border-red-500 @enderror" placeholder="username" value="{{ old('username') }}">
                                    @error('username')
                                        <span class="text-red-600 error-message">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="register-email" class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                                <input type="email" id="register-email" name="email" class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none @error('email') border-red-500 @enderror" placeholder="example@email.com" value="{{ old('email') }}">
                                @error('email')
                                    <span class="text-red-600 error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="register-password" class="block mb-1 text-sm font-medium text-gray-700">Mật khẩu</label>
                                <div class="relative">
                                    <input type="password" id="register-password" name="password" class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none @error('password') border-red-500 @enderror" placeholder="••••••••">
                                    <button type="button" class="absolute text-gray-500 transform -translate-y-1/2 right-3 top-1/2 hover:text-gray-700" id="toggle-register-password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="text-red-600 error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="block mb-1 text-sm font-medium text-gray-700">Xác nhận mật khẩu</label>
                                <div class="relative">
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-4 py-2 border border-gray-300 rounded-lg form-input focus:outline-none" placeholder="••••••••">
                                    <button type="button" class="absolute text-gray-500 transform -translate-y-1/2 right-3 top-1/2 hover:text-gray-700" id="toggle-confirm-password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="phone" class="block mb-1 text-sm font-medium text-gray-700">Số điện thoại</label>
                                <input type="tel" id="phone" name="phone" class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none @error('phone') border-red-500 @enderror" placeholder="0123456789" value="{{ old('phone') }}">
                                @error('phone')
                                    <span class="text-red-600 error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="address" class="block mb-1 text-sm font-medium text-gray-700">Địa chỉ</label>
                                <input type="text" id="address" name="address" class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none @error('address') border-red-500 @enderror" placeholder="Địa chỉ của bạn" value="{{ old('address') }}">
                                @error('address')
                                    <span class="text-red-600 error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex items-start">
                                <input type="checkbox" id="terms" name="terms" class="w-4 h-4 mt-1 border-gray-300 rounded text-primary-600 focus:ring-primary-500">
                                <label for="terms" class="block ml-2 text-sm text-gray-700">
                                    Tôi đồng ý với <a href="#" class="text-primary-600 hover:text-primary-700">Điều khoản dịch vụ</a> và <a href="#" class="text-primary-600 hover:text-primary-700">Chính sách bảo mật</a>
                                </label>
                            </div>
                            @error('terms')
                                <span class="text-red-600 error-message">{{ $message }}</span>
                            @enderror

                            <button type="submit" class="flex items-center justify-center w-full px-4 py-2 text-white transition rounded-lg bg-primary-600 hover:bg-primary-700">
                                <i class="mr-2 fas fa-user-plus"></i> Đăng Ký
                            </button>
                        </form>

                        <div class="mt-6">
                            <div class="relative">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-gray-300"></div>
                                </div>
                                <div class="relative flex justify-center text-sm">
                                    <span class="px-2 text-gray-500 bg-white">Hoặc đăng ký với</span>
                                </div>
                            </div>

                            <div class="mx-auto gap-3 mt-6">
                                <a href="{{ route('google.login') }}" class="flex items-center justify-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm social-btn hover:bg-gray-50">
                                    <i class="text-red-500 fab fa-google"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
@push('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Tab switching
            const loginTab = document.getElementById("login-tab");
            const registerTab = document.getElementById("register-tab");
            const loginForm = document.getElementById("login-form");
            const registerForm = document.getElementById("register-form");

            // Check if there are validation errors and which tab should be shown
            const hasValidationErrors = {{ $errors->any() ? 'true' : 'false' }};
            const currentTab = '{{ session('current_auth_tab', 'login') }}';

            // Function to switch to register tab
            function switchToRegisterTab() {
                registerForm.classList.remove("hidden");
                loginForm.classList.add("hidden");
                registerTab.classList.add("text-primary-600", "border-b-2", "border-primary-500");
                loginTab.classList.remove("text-primary-600", "border-b-2", "border-primary-500");
                loginTab.classList.add("text-gray-500");
            }

            // Function to switch to login tab
            function switchToLoginTab() {
                loginForm.classList.remove("hidden");
                registerForm.classList.add("hidden");
                loginTab.classList.add("text-primary-600", "border-b-2", "border-primary-500");
                registerTab.classList.remove("text-primary-600", "border-b-2", "border-primary-500");
                registerTab.classList.add("text-gray-500");
            }

            // Initialize tab based on validation errors or session
            if (hasValidationErrors && currentTab === 'register') {
                switchToRegisterTab();
            } else {
                switchToLoginTab();
            }

            // Clear the session variable after using it
            @if (session('current_auth_tab'))
                // Send AJAX request to clear session
                fetch('{{ route('clear.auth.tab') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    }
                });
            @endif

            loginTab.addEventListener("click", function() {
                switchToLoginTab();
            });

            registerTab.addEventListener("click", function() {
                switchToRegisterTab();
            });

            // Password visibility toggle
            function setupPasswordToggle(toggleId, inputId) {
                const toggle = document.getElementById(toggleId);
                const input = document.getElementById(inputId);

                if (toggle && input) {
                    toggle.addEventListener("click", function() {
                        const type = input.getAttribute("type") === "password" ? "text" : "password";
                        input.setAttribute("type", type);
                        this.querySelector("i").classList.toggle("fa-eye");
                        this.querySelector("i").classList.toggle("fa-eye-slash");
                    });
                }
            }

            setupPasswordToggle("toggle-password", "password");
            setupPasswordToggle("toggle-register-password", "register-password");
            setupPasswordToggle("toggle-confirm-password", "password_confirmation");
        });
    </script>
@endpush
