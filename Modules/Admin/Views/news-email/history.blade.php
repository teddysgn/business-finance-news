@extends('Admin::master')

@section('title', 'Lịch Sử Gửi Email')

@section('content')
    @include('Admin::components.header', [
        'pageTitle' => 'Lịch Sử Gửi Email',
        'pageDescription' => 'Theo dõi các email tin tức đã được gửi',
    ])

    <!-- Main Content Card -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-6">
            @if ($emailHistory->count() > 0)
                @foreach ($emailHistory as $history)
                    <div class="border border-gray-200 rounded-lg mb-4 overflow-hidden">
                        <!-- History Header -->
                        <div class="bg-gray-50 px-5 py-4 border-b border-gray-200 flex justify-between items-center">
                            <h3 class="font-semibold text-gray-700 m-0">{{ $history->title }}</h3>
                            <div class="text-gray-500 text-sm">{{ $history->created_at->format('d/m/Y H:i:s') }}</div>
                        </div>

                        <!-- History Body -->
                        <div class="p-5">
                            <!-- History Meta Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                                <div class="bg-gray-50 p-3 rounded-md border-l-4 border-indigo-500">
                                    <div class="text-xs uppercase text-gray-500 font-semibold mb-1">Tiêu đề email</div>
                                    <div class="text-sm text-gray-700 font-medium">{{ $history->subject }}</div>
                                </div>

                                <div class="bg-gray-50 p-3 rounded-md border-l-4 border-indigo-500">
                                    <div class="text-xs uppercase text-gray-500 font-semibold mb-1">Template ID</div>
                                    <div class="text-sm text-gray-700 font-medium">#{{ $history->template_id }}</div>
                                </div>

                                <div class="bg-gray-50 p-3 rounded-md border-l-4 border-indigo-500">
                                    <div class="text-xs uppercase text-gray-500 font-semibold mb-1">Số email gửi</div>
                                    <div class="text-sm text-gray-700 font-medium">{{ $history->total_emails }}</div>
                                </div>

                                <div class="bg-gray-50 p-3 rounded-md border-l-4 border-indigo-500">
                                    <div class="text-xs uppercase text-gray-500 font-semibold mb-1">Thành công</div>
                                    <div class="text-sm text-gray-700 font-medium">{{ $history->success_count }}</div>
                                </div>

                                <div class="bg-gray-50 p-3 rounded-md border-l-4 border-indigo-500">
                                    <div class="text-xs uppercase text-gray-500 font-semibold mb-1">Thất bại</div>
                                    <div class="text-sm text-gray-700 font-medium">{{ $history->failed_count }}</div>
                                </div>

                                <div class="bg-gray-50 p-3 rounded-md border-l-4 border-indigo-500">
                                    <div class="text-xs uppercase text-gray-500 font-semibold mb-1">Trạng thái</div>
                                    <div class="text-sm font-medium">
                                        @if ($history->status == 'completed')
                                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold uppercase">
                                                Hoàn thành
                                            </span>
                                        @elseif($history->status == 'failed')
                                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold uppercase">
                                                Thất bại
                                            </span>
                                        @else
                                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold uppercase">
                                                Đang xử lý
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Tin tức được gửi -->
                            @if ($history->news_ids)
                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Tin tức được gửi:</h4>
                                    <div class="bg-gray-50 border border-gray-200 rounded-md p-3 max-h-32 overflow-y-auto">
                                        @php
                                            $newsIds = is_string($history->news_ids) ? json_decode($history->news_ids, true) : $history->news_ids;
                                            if (!is_array($newsIds)) {
                                                $newsIds = [];
                                            }
                                        @endphp
                                        @foreach ($newsIds as $newsId)
                                            <span class="inline-block bg-indigo-500 text-white px-2 py-1 rounded-full text-xs m-1">
                                                ID: {{ $newsId }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Email content preview -->
                            @if ($history->email_content)
                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Xem trước nội dung email:</h4>
                                    <div class="max-h-48 overflow-y-auto border border-gray-300 rounded-md p-3 bg-gray-50 text-sm text-gray-600">
                                        {!! $history->email_content !!}
                                    </div>
                                </div>
                            @endif

                            <!-- Danh sách email nhận -->
                            @if ($history->recipients)
                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Danh sách email nhận:</h4>
                                    <div class="bg-gray-50 border border-gray-200 rounded-md p-3 max-h-32 overflow-y-auto">
                                        @php
                                            $recipients = is_string($history->recipients) ? json_decode($history->recipients, true) : $history->recipients;
                                            if (!is_array($recipients)) {
                                                $recipients = [];
                                            }
                                        @endphp
                                        @foreach ($recipients as $email)
                                            <span class="inline-block bg-indigo-500 text-white px-2 py-1 rounded-full text-xs m-1">
                                                {{ $email }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Chi tiết lỗi -->
                            @if ($history->error_details)
                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Chi tiết lỗi:</h4>
                                    <div class="bg-red-50 border border-red-200 rounded-md p-3">
                                        @php
                                            $errors = is_string($history->error_details) ? json_decode($history->error_details, true) : $history->error_details;
                                            if (!is_array($errors)) {
                                                $errors = [$history->error_details];
                                            }
                                        @endphp
                                        @foreach ($errors as $error)
                                            <div class="text-red-600 text-xs mb-1 p-1 bg-white rounded">
                                                {{ is_string($error) ? $error : json_encode($error) }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                <!-- Pagination -->
                @if ($emailHistory->hasPages())
                    <div class="mt-8 flex justify-center">
                        {{ $emailHistory->links() }}
                    </div>
                @endif
            @else
                <!-- No History State -->
                <div class="text-center py-16 text-gray-500">
                    <div class="text-5xl mb-5 opacity-50">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Chưa có lịch sử gửi email</h3>
                    <p class="text-gray-400 mb-6">
                        Khi bạn gửi email tin tức, lịch sử sẽ được hiển thị tại đây.
                    </p>
                    <a href="{{ route('admin.news-email.index') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>
                        Gửi email đầu tiên
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="mt-6 flex justify-between items-center">
        <a href="{{ route('admin.news-email.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Quay lại gửi email
        </a>

        <div class="flex space-x-2">
            <button onclick="window.location.reload()" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                <i class="fas fa-sync-alt mr-2"></i>
                Làm mới
            </button>
        </div>
    </div>
@endsection
