@extends('Admin::master')

@section('title', 'Test Permissions')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-xl font-semibold text-gray-900">Test Permissions System</h3>
                <p class="text-sm text-gray-600 mt-1">Kiểm tra quyền truy cập của user hiện tại</p>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- User Info -->
                    <div class="bg-blue-50 rounded-lg p-4">
                        <h4 class="font-semibold text-blue-900 mb-3">Thông tin User</h4>
                        <div class="space-y-2 text-sm">
                            <p><strong>Tên:</strong> {{ auth()->user()->full_name ?? 'N/A' }}</p>
                            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                            <p><strong>ID:</strong> {{ auth()->user()->id }}</p>
                        </div>
                    </div>

                    <!-- Roles -->
                    <div class="bg-green-50 rounded-lg p-4">
                        <h4 class="font-semibold text-green-900 mb-3">Vai trò (Roles)</h4>
                        <div class="space-y-1">
                            @if (auth()->user()->roles->count() > 0)
                                @foreach (auth()->user()->roles as $role)
                                    <span class="inline-block px-2 py-1 bg-green-200 text-green-800 text-xs rounded">
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                            @else
                                <p class="text-sm text-gray-500">Chưa có vai trò nào</p>
                            @endif
                        </div>
                    </div>

                    <!-- Permissions Count -->
                    <div class="bg-purple-50 rounded-lg p-4">
                        <h4 class="font-semibold text-purple-900 mb-3">Tổng số quyền</h4>
                        <div class="text-2xl font-bold text-purple-600">
                            {{ auth()->user()->getAllPermissions()->count() }}
                        </div>
                        <p class="text-sm text-purple-700">permissions</p>
                    </div>
                </div>

                <!-- Permissions Test -->
                <div class="mt-8">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Kiểm tra quyền truy cập</h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @php
                            $testPermissions = [
                                'dashboard.view' => 'Xem Dashboard',
                                'news.view' => 'Xem tin tức',
                                'news.create' => 'Tạo tin tức',
                                'news.edit' => 'Sửa tin tức',
                                'news.delete' => 'Xóa tin tức',
                                'banner.view' => 'Xem banner',
                                'banner.create' => 'Tạo banner',
                                'user_admin.view' => 'Xem admin users',
                                'user_admin.create' => 'Tạo admin user',
                                'user_admin.edit' => 'Sửa admin user',
                                'user_admin.delete' => 'Xóa admin user',
                                'permissions.view' => 'Xem phân quyền',
                                'permissions.assign' => 'Phân quyền',
                                'config.view' => 'Xem cấu hình',
                                'config.edit' => 'Sửa cấu hình',
                            ];
                        @endphp

                        @foreach ($testPermissions as $permission => $label)
                            <div class="flex items-center justify-between p-3 border rounded-lg {{ auth()->user()->can($permission) ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' }}">
                                <span class="text-sm font-medium">{{ $label }}</span>
                                @if (auth()->user()->can($permission))
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        Có quyền
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        Không có quyền
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- All Permissions List -->
                <div class="mt-8">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Tất cả quyền của user</h4>

                    @if (auth()->user()->getAllPermissions()->count() > 0)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex flex-wrap gap-2">
                                @foreach (auth()->user()->getAllPermissions() as $permission)
                                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">
                                        {{ $permission->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <p class="text-yellow-800">User này chưa có quyền nào được cấp.</p>
                        </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 flex space-x-4">
                    @can('permissions.view')
                        <a href="{{ route('admin.permissions.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition duration-150 ease-in-out">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m0 0a2 2 0 012 2m-2-2a2 2 0 00-2 2m2-2a2 2 0 00-2-2M9 5a2 2 0 012 2v6a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h2z"></path>
                            </svg>
                            Quản lý phân quyền
                        </a>
                    @else
                        <button disabled class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-500 text-sm font-medium rounded-md cursor-not-allowed">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            Không có quyền phân quyền
                        </button>
                    @endcan

                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-md transition duration-150 ease-in-out">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Về Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
