@extends('Master::master')

@section('title', 'Hủy Đăng Ký Email')

@section('content')
    <div class="max-w-2xl mx-auto my-12 text-center px-5 py-10">
        <div class="bg-white rounded-xl shadow-lg p-10">
            <!-- Icon -->
            <div class="text-6xl text-gray-500 mb-5">
                <i class="fas fa-envelope-open"></i>
            </div>

            <!-- Title -->
            <h1 class="text-3xl font-bold text-gray-700 mb-4">Hủy Đăng Ký Email</h1>

            <!-- Description -->
            <p class="text-base text-gray-600 leading-relaxed mb-8">
                Chức năng hủy đăng ký email đang được phát triển.
                Nếu bạn muốn hủy đăng ký nhận email tin tức,
                vui lòng liên hệ với quản trị viên.
            </p>

            <!-- Action Button -->
            <div class="mt-6">
                <a href="{{ url('/') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                    <i class="fas fa-home mr-2"></i>
                    Về trang chủ
                </a>
            </div>
        </div>
    </div>
@endsection
