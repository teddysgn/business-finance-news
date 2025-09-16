@extends('Admin::master')

@section('title', 'Chi tiết tài khoản Admin')

@section('content')
    @include('Admin::components.header', [
        'pageTitle' => 'Chi tiết tài khoản Admin',
        'pageDescription' => 'Xem chi tiết thông tin tài khoản Admin',
    ])
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-900">Chi tiết tài khoản Admin</h3>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.user-admin.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-md transition duration-150 ease-in-out">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Quay lại
                    </a>
                    <a href="{{ route('admin.user-admin.edit', $user->id) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium rounded-md transition duration-150 ease-in-out">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Chỉnh sửa
                    </a>
                </div>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- User Avatar & Basic Info -->
                    <div class="lg:col-span-1">
                        <div class="bg-gray-50 rounded-lg p-6 text-center">
                            <div class="mx-auto h-20 w-20 rounded-full bg-blue-600 flex items-center justify-center text-white text-2xl font-semibold mb-4">
                                {{ strtoupper(substr($user->full_name ?? 'A', 0, 2)) }}
                            </div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-1">{{ $user->full_name ?? 'N/A' }}</h4>
                            <p class="text-gray-600 mb-3">{{ $user->email }}</p>

                            @if ($user->id === 1)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                        </path>
                                    </svg>
                                    Super Admin
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                    Admin
                                </span>
                            @endif

                            <div class="mt-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $user->is_show ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        @if ($user->is_show)
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        @else
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                clip-rule="evenodd"></path>
                                        @endif
                                    </svg>
                                    {{ $user->is_show ? 'Hoạt động' : 'Vô hiệu hóa' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Information -->
                    <div class="lg:col-span-2">
                        <div class="bg-white border border-gray-200 rounded-lg">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h4 class="text-lg font-medium text-gray-900">Thông tin chi tiết</h4>
                            </div>
                            <div class="p-6 space-y-6">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">ID tài khoản:</label>
                                        <p class="text-sm text-gray-900">#{{ $user->id }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Họ tên:</label>
                                        <p class="text-sm text-gray-900">{{ $user->full_name ?? 'Chưa cập nhật' }}</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Email:</label>
                                        <p class="text-sm text-gray-900">
                                            <a href="mailto:{{ $user->email }}" class="text-blue-600 hover:text-blue-800 hover:underline">
                                                {{ $user->email }}
                                            </a>
                                        </p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại:</label>
                                        <p class="text-sm text-gray-900">
                                            @if ($user->phone)
                                                <a href="tel:{{ $user->phone }}" class="text-blue-600 hover:text-blue-800 hover:underline">
                                                    {{ $user->phone }}
                                                </a>
                                            @else
                                                <span class="text-gray-500">Chưa cập nhật</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ:</label>
                                    <p class="text-sm text-gray-900">{{ $user->address ?? 'Chưa cập nhật' }}</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Ngày tạo:</label>
                                        <p class="text-sm text-gray-900">
                                            @if ($user->created_at)
                                                {{ $user->created_at->format('d/m/Y H:i:s') }}
                                                <span class="text-gray-500 text-xs block">({{ $user->created_at->diffForHumans() }})</span>
                                            @else
                                                <span class="text-gray-500">N/A</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Cập nhật lần cuối:</label>
                                        <p class="text-sm text-gray-900">
                                            @if ($user->updated_at)
                                                {{ $user->updated_at->format('d/m/Y H:i:s') }}
                                                <span class="text-gray-500 text-xs block">({{ $user->updated_at->diffForHumans() }})</span>
                                            @else
                                                <span class="text-gray-500">N/A</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Permissions & Roles -->
                        <div class="mt-6 bg-white border border-gray-200 rounded-lg">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h4 class="text-lg font-medium text-gray-900">Quyền và vai trò</h4>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <h5 class="text-sm font-medium text-gray-900 mb-2">Vai trò hiện tại:</h5>
                                        @if ($user->id === 1)
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800 mb-2">
                                                Super Admin
                                            </span>
                                            <p class="text-sm text-gray-600">Có toàn quyền quản lý hệ thống</p>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800 mb-2">
                                                Admin
                                            </span>
                                            <p class="text-sm text-gray-600">Có quyền quản lý nội dung và người dùng</p>
                                        @endif
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-medium text-gray-900 mb-2">Quyền truy cập:</h5>
                                        <ul class="space-y-1 text-sm">
                                            <li class="flex items-center text-green-600">
                                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                                Quản lý tin tức
                                            </li>
                                            <li class="flex items-center text-green-600">
                                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                                Quản lý danh mục
                                            </li>
                                            <li class="flex items-center text-green-600">
                                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                                Quản lý bình luận
                                            </li>
                                            @if ($user->id === 1)
                                                <li class="flex items-center text-green-600">
                                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Quản lý admin
                                                </li>
                                                <li class="flex items-center text-green-600">
                                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Cấu hình hệ thống
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
