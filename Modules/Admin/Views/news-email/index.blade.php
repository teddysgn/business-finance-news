@extends('Admin::master')

@section('title', 'Gửi Email Tin Tức')

@push('css')
    <style>
        /* Select2 customization với Tailwind */
        .select2-container--default .select2-selection--multiple {
            border: 2px solid #e5e7eb !important;
            border-radius: 8px !important;
            min-height: 120px !important;
            padding: 8px !important;
        }

        .select2-container--default .select2-selection--multiple:focus {
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1) !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #4f46e5 !important;
            border: none !important;
            border-radius: 6px !important;
            color: white !important;
            padding: 5px 10px !important;
            margin: 3px !important;
            font-size: 13px !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: white !important;
            margin-right: 8px !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: #fecaca !important;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .loading-spinner {
            animation: spin 1s linear infinite;
        }
    </style>
@endpush

@section('content')
    @include('Admin::components.header', [
        'pageTitle' => 'Gửi Email Tin Tức',
        'pageDescription' => 'Chọn tin tức và gửi email đến danh sách người đăng ký',
    ])

    <!-- Email Statistics -->
    <div class="bg-gradient-to-r from-pink-400 to-red-500 p-5 rounded-xl text-white text-center mb-8">
        <div class="text-3xl font-bold mb-1">{{ $emailCount }}</div>
        <div class="text-sm opacity-90">Tổng số email trong danh sách</div>
    </div>

    <!-- Main Form Card -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-6">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <h4 class="font-semibold mb-2">Có lỗi xảy ra:</h4>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.news-email.send') }}" method="POST" id="newsEmailForm">
                @csrf

                <!-- Chọn tin tức -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-newspaper mr-1"></i>
                        Chọn tin tức để gửi *
                    </label>
                    <select name="news_ids[]" id="newsSelect" multiple="multiple" class="w-full border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-300" style="min-height: 120px;">
                    </select>
                    <p class="text-sm text-gray-600 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Click để xem 20 tin tức mới nhất, hoặc gõ ít nhất 3 ký tự để tìm kiếm chi tiết. Tìm kiếm có độ trễ 2 giây để tối ưu hiệu suất.
                    </p>
                </div>

                <!-- Template Email -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-file-alt mr-1"></i>
                        Template Email *
                    </label>
                    <select name="template_id" id="templateSelect" class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-300" required>
                        <option value="">-- Chọn template --</option>
                        @foreach ($templates as $template)
                            <option value="{{ $template->id }}" data-content="{{ $template->content }}">
                                {{ $template->title }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Template Preview -->
                    <div id="templatePreview" class="hidden mt-3 bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-700 mb-2">Xem trước template:</h4>
                        <div class="max-h-48 overflow-y-auto border border-gray-300 rounded-md p-3 bg-white text-sm text-gray-600">
                        </div>
                    </div>
                </div>

                <!-- Tiêu đề Email -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-tag mr-1"></i>
                        Tiêu đề email (tùy chọn)
                    </label>
                    <input type="text" name="custom_subject" class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-300" placeholder="Nhập tiêu đề email tùy chỉnh (để trống sẽ dùng tiêu đề mặc định)">
                    <p class="text-sm text-gray-600 mt-2">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Nếu để trống, hệ thống sẽ tự động tạo tiêu đề từ tin tức được chọn
                    </p>
                </div>

                <!-- Thời gian delay -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-clock mr-1"></i>
                        Thời gian nghỉ giữa các email
                    </label>
                    <div class="flex items-center gap-3">
                        <input type="number" name="delay_minutes" value="5" min="1" max="60" class="w-24 border-2 border-gray-300 rounded-lg px-3 py-2 text-center focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-300">
                        <span class="text-gray-600 text-sm">phút</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-2">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Khoảng thời gian nghỉ giữa các email để tránh spam (1-60 phút)
                    </p>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-between">
                    <button type="submit"
                        class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold py-4 px-8 rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 disabled:opacity-60 disabled:cursor-not-allowed disabled:transform-none"
                        id="submitBtn">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Gửi Email Tin Tức
                    </button>

                    <a href="{{ route('admin.news-email.history') }}" class="text-indigo-600 hover:text-indigo-800 font-medium transition-colors duration-200">
                        <i class="fas fa-history mr-1"></i>
                        Xem lịch sử gửi email
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="text-center">
            <div class="w-12 h-12 border-4 border-gray-300 border-t-indigo-500 rounded-full loading-spinner mb-4"></div>
            <p class="text-white text-lg">Đang xử lý gửi email...</p>
        </div>
    </div>

    <!-- Template cho hiển thị tin tức được chọn -->
    <div class="news-item-template hidden">
        <div class="flex items-start p-3 border border-gray-200 rounded-lg bg-gray-50 mb-2">
            <img src="" alt="" class="w-16 h-16 object-cover rounded-lg mr-3 news-image">
            <div class="flex-1">
                <h4 class="font-semibold text-gray-800 text-sm mb-1 news-title"></h4>
                <p class="text-gray-600 text-xs news-excerpt"></p>
                <div class="text-xs text-gray-500 mt-1">
                    <span class="news-date"></span> |
                    <span class="news-category"></span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script type="module">
        $(function() {

            // Destroy Select2 nếu đã được khởi tạo từ master.blade.php
            if ($('#newsSelect').hasClass('select2-hidden-accessible')) {
                $('#newsSelect').select2('destroy');
                console.log('Destroyed existing Select2 instance');
            }

            // Khởi tạo Select2 cho tin tức với AJAX config
            $('#newsSelect').select2({
                ajax: {
                    url: '{{ route('admin.news-email.news-select2') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            keyword: params.term || '',
                        };
                    },
                    processResults: function(json) {
                        return {
                            results: json.data
                        };
                    },
                    cache: true
                },
                minimumInputLength: 3, // chỉ search khi ≥3 ký tự
                placeholder: 'Gõ ít nhất 3 ký tự…'
            });
            // Xử lý template preview
            $('#templateSelect').change(function() {
                var selectedTemplate = $(this).find(':selected');
                var content = selectedTemplate.data('content');

                if (content) {
                    $('#templatePreview').removeClass('hidden');
                    $('#templatePreview .max-h-48').html(content);
                } else {
                    $('#templatePreview').addClass('hidden');
                }
            });

            // Xử lý form submit
            $('#newsEmailForm').submit(function(e) {
                e.preventDefault();

                var selectedNews = $('#newsSelect').val();
                var selectedTemplate = $('#templateSelect').val();

                if (!selectedNews || selectedNews.length === 0) {
                    alert('Vui lòng chọn ít nhất một tin tức!');
                    return false;
                }

                if (!selectedTemplate) {
                    alert('Vui lòng chọn template email!');
                    return false;
                }

                if (confirm('Bạn có chắc chắn muốn gửi email tin tức đến ' + {{ $emailCount }} + ' người đăng ký?')) {
                    $('#loadingOverlay').removeClass('hidden').addClass('flex');
                    $('#submitBtn').prop('disabled', true);
                    this.submit();
                }
            })

        });
    </script>
@endpush
