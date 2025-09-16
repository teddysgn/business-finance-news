<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview: {{ $template->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-100 min-h-screen">
    <!-- Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-8 rounded-xl mb-8 shadow-lg">
        <div class="max-w-6xl mx-auto">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold flex items-center">
                        <i class="fas fa-eye mr-3"></i>
                        Xem trước Template Email
                    </h1>
                    <p class="mt-2 opacity-90">{{ $template->title }}</p>
                </div>
                <div class="flex space-x-3">
                    <button onclick="window.print()" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-print mr-2"></i>
                        In
                    </button>
                    <a href="{{ route('admin.email-template.edit', $template->id) }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-edit mr-2"></i>
                        Chỉnh sửa
                    </a>
                    <button onclick="window.close()" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-times mr-2"></i>
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Email Preview -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-envelope text-purple-600 mr-3"></i>
                            Email Preview
                        </h2>
                    </div>

                    <!-- Email Header -->
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                        <div class="space-y-3">
                            <div class="flex items-center">

                                <span class="text-sm font-medium text-gray-600 w-20">Từ:</span>
                                <span class="text-sm text-gray-900">{{ $sampleData['company_name'] }} &lt;noreply@example.com&gt;</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-sm font-medium text-gray-600 w-20">Đến:</span>
                                <span class="text-sm text-gray-900">{{ $sampleData['user_name'] }} &lt;{{ $sampleData['user_email'] }}&gt;</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-sm font-medium text-gray-600 w-20">Tiêu đề:</span>
                                <span class="text-sm font-semibold text-gray-900">{{ $processedSubject }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Email Body -->
                    <div class="p-6">
                        <div class="prose max-w-none">
                            {!! $processedContent !!}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Template Info -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                            Thông tin Template
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <div class="text-sm font-medium text-gray-600 mb-1">ID Template</div>
                            <div class="text-lg font-semibold text-gray-900">#{{ $template->id }}</div>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-600 mb-1">Tiêu đề</div>
                            <div class="text-sm text-gray-900">{{ $template->title }}</div>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-600 mb-1">Slug</div>
                            <div class="text-sm font-mono text-purple-600 bg-purple-50 px-2 py-1 rounded">{{ $template->slug }}</div>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-600 mb-1">Trạng thái</div>
                            <div>
                                @if ($template->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Kích hoạt

                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Vô hiệu hóa
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-600 mb-1">Ngày tạo</div>
                            <div class="text-sm text-gray-900">{{ $template->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-600 mb-1">Cập nhật lần cuối</div>
                            <div class="text-sm text-gray-900">{{ $template->updated_at->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Sample Data Used -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mt-6">
                    <div class="bg-gradient-to-r from-yellow-50 to-orange-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-database text-yellow-600 mr-3"></i>
                            Dữ liệu mẫu
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3 text-sm">
                            @foreach ($sampleData as $key => $value)
                                <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-b-0">
                                    <span class="font-mono text-gray-600">{{ '{{' . $key . ' ?>' }}'}</span>
                                    <span class="text-gray-900 font-medium">{{ $value }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <p class="text-xs text-yellow-800">
                                <i class="fas fa-info-circle mr-1"></i>
                                <strong>Lưu ý:</strong> Đây là dữ liệu mẫu để xem trước. Khi gửi email thực tế, các biến sẽ được thay thế bằng dữ liệu thực.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Print Styles -->
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .shadow-sm,
            .shadow-lg {
                box-shadow: none !important;
            }

            .rounded-xl {
                border-radius: 0 !important;
            }
        }
    </style>
</body>

</html>
