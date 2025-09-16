@extends('Master::Master')
@section('css')
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
@endsection
@section('js')
    <script src="{{ mix('js/app.js') }}"></script>
@endsection
@section('meta')
    <title>Quên mật khẩu</title>
    <meta name="description" content="Quên mật khẩu để đặt lại mật khẩu của bạn.">
    <meta name="keywords" content="Quên mật khẩu, Đặt lại mật khẩu, Tài khoản">
    <meta name="author" content="Báo Điện Tử">
    <meta name="robots" content="index, follow">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0ea5e9">
@endsection
@section('content')
    <main class="container mx-auto my-8">
        <div class="max-w-md mx-auto space-y-8">
            <div>
                <div class="mx-auto h-12 w-12 flex items-center justify-center rounded-full bg-primary-100">
                    <i class="fas fa-key text-primary-600 text-xl"></i>
                </div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Quên mật khẩu?
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Nhập email của bạn và chúng tôi sẽ gửi link đặt lại mật khẩu
                </p>
            </div>

            @if (session('success'))
                <div class="success-message text-green-600">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="error-message text-red-600">
                    <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
                </div>
            @endif

            <form class="mt-8 space-y-6" action="{{ route('password.email') }}" method="POST">
                @csrf
                <div>
                    <label for="email" class="sr-only">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                        class="form-input relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500 focus:z-10 sm:text-sm @error('email') border-red-500 @enderror" placeholder="Địa chỉ email"
                        value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-paper-plane text-primary-500 group-hover:text-primary-400"></i>
                        </span>
                        Gửi link đặt lại mật khẩu
                    </button>
                </div>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="font-medium text-primary-600 hover:text-primary-500">
                        <i class="fas fa-arrow-left mr-1"></i> Quay lại đăng nhập
                    </a>
                </div>
            </form>
        </div>
    </main>
@endsection
