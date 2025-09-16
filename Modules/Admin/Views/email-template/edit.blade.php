@extends('Admin::master')

@section('title', 'Chỉnh sửa Template Email')

@push('js')
    <script>
        // Auto-hide flash messages after 5s
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                document.querySelectorAll('.bg-green-50, .bg-red-50').forEach(function(el) {
                    el.style.transition = 'opacity 0.5s';
                    el.style.opacity = '0';
                    setTimeout(function() {
                        el.remove();
                    }, 500);
                });
            }, 5000);
        });

        // Initialize TinyMCE
        tinymce.init({
            selector: '#content',
            height: 400,
            menubar: false,
            branding: false,
            promotion: false,
            license_key: 'gpl',
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount', 'emoticons'
            ],
            toolbar: 'undo redo | formatselect | ' +
                'bold italic backcolor | alignleft aligncenter ' +
                'alignright alignjustify | bullist numlist outdent indent | ' +
                'removeformat | link image media filemanager | code preview fullscreen | help',
            content_style: 'body { font-family:Inter,Helvetica,Arial,sans-serif; font-size:14px; line-height:1.6; color:#333; }',
            file_picker_callback: function(callback, value, meta) {
                if (meta.filetype === 'image' || meta.filetype === 'media') {
                    showFileManagerModal(function(file) {
                        callback(file.url, {
                            alt: file.name,
                            title: file.name
                        });
                    });
                }
            },
            setup: function(editor) {
                editor.ui.registry.addButton('filemanager', {
                    text: 'File Manager',
                    icon: 'browse',
                    tooltip: 'Chọn file từ File Manager',
                    onAction: function() {
                        showFileManagerModal(function(file) {
                            const ext = file.name.split('.').pop().toLowerCase();
                            const imgExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                            if (imgExts.includes(ext)) {
                                editor.insertContent(`<img src="${file.url}" alt="${file.name}" title="${file.name}" style="max-width:100%;height:auto;"/>`);
                            } else {
                                editor.insertContent(`<a href="${file.url}" target="_blank">${file.name}</a>`);
                            }
                        });
                    }
                });

                editor.on('init', function() {
                    @if (old('content', $template->content))
                        editor.setContent(`{!! str_replace(['`', '\\'], ['\\`', '\\\\'], old('content', $template->content)) !!}`);
                    @endif
                });
            }
        });

        // Slug generator
        function generateSlug() {
            let slug = document.getElementById('title').value
                .toLowerCase()
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd')
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            document.getElementById('slug').value = slug;
        }

        // Insert variable into editor
        function insertVariable(v) {
            const ed = tinymce.get('content');
            if (ed) ed.insertContent(v);
        }

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const t = document.getElementById('title').value.trim();
            const s = document.getElementById('slug').value.trim();
            const subj = document.querySelector('input[name="email_subject"]').value.trim();
            const cnt = tinymce.get('content')?.getContent({
                format: 'text'
            }).trim() || '';
            if (!t || !s || !subj || !cnt) {
                e.preventDefault();
                alert('Vui lòng điền đầy đủ thông tin bắt buộc!');
            }
        });
    </script>
@endpush

@section('content')
    <div class="p-6 min-h-screen bg-gray-50">
        @include('Admin::components.header', [
            'pageTitle' => 'Chỉnh sửa Template Email',
            'pageDescription' => 'Cập nhật thông tin template email',
        ])

        <!-- Template Info Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                    Thông tin Template
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="text-sm font-medium text-gray-600 mb-1">ID Template</div>
                        <div class="text-lg font-semibold text-gray-900">#{{ $template->id }}</div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="text-sm font-medium text-gray-600 mb-1">Slug</div>
                        <div class="text-lg font-mono text-purple-600">{{ $template->slug }}</div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="text-sm font-medium text-gray-600 mb-1">Ngày tạo</div>
                        <div class="text-lg font-semibold text-gray-900">{{ $template->created_at->format('d/m/Y') }}</div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="text-sm font-medium text-gray-600 mb-1">Trạng thái</div>
                        <div class="flex items-center">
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
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-xl flex items-center">
                <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-check text-green-600 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="font-medium">Thành công!</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
                <button type="button" class="text-green-600 hover:text-green-800 ml-3" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-xl flex items-center">
                <div class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="font-medium">Có lỗi xảy ra!</p>
                    <p class="text-sm">{{ session('error') }}</p>
                </div>
                <button type="button" class="text-red-600 hover:text-red-800 ml-3" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-xl">
                <div class="flex items-center mb-3">
                    <div class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                    </div>
                    <p class="font-medium">Vui lòng kiểm tra lại thông tin:</p>
                </div>
                <ul class="list-disc list-inside space-y-1 text-sm ml-9">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-edit text-blue-600 mr-3"></i>
                    Chỉnh sửa Template
                </h2>
            </div>

            <form action="{{ route('admin.email-template.update', $template->id) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Main Form -->
                    <div class="lg:col-span-2">
                        <!-- Title -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-heading text-blue-600 mr-2"></i>
                                Tiêu đề Template <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" id="title" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Nhập tiêu đề template..." value="{{ old('title', $template->title) }}"
                                onkeyup="generateSlug()">
                            @error('title')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Slug -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-link text-blue-600 mr-2"></i>
                                Slug <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="slug" id="slug" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono text-sm" placeholder="slug-tu-dong-tao" value="{{ old('slug', $template->slug) }}">
                            @error('slug')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Email Subject -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-envelope text-blue-600 mr-2"></i>
                                Tiêu đề Email <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="email_subject" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Nhập tiêu đề email..." value="{{ old('email_subject', $template->email_subject) }}">
                            @error('email_subject')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Content -->
                        <div class="mb-6">
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-file-alt text-blue-600 mr-2"></i>
                                Nội dung Email <span class="text-red-500">*</span>
                            </label>
                            <textarea name="content" id="content" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" rows="15">{{ old('content', $template->content) }}</textarea>
                            @error('content')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" {{ old('is_active', $template->is_active) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm font-medium text-gray-700">
                                    <i class="fas fa-toggle-on text-blue-600 mr-1"></i>
                                    Kích hoạt template
                                </span>
                            </label>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-4 pt-6 border-t border-gray-200">
                            <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 flex items-center shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                                <i class="fas fa-save mr-2"></i>
                                Cập nhật Template
                            </button>
                            <a href="{{ route('admin.email-template.preview', $template->id) }}" target="_blank" class="bg-purple-100 hover:bg-purple-200 text-purple-700 px-6 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center">
                                <i class="fas fa-eye mr-2"></i>
                                Xem trước
                            </a>
                            <a href="{{ route('admin.email-template.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Quay lại
                            </a>
                        </div>
                    </div>

                    <!-- Variables Panel -->
                    <div class="lg:col-span-1">
                        <div class="bg-gradient-to-b from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-code text-blue-600 mr-2"></i>
                                Biến có sẵn
                            </h3>
                            <p class="text-sm text-gray-600 mb-4">Nhấp vào biến để chèn vào nội dung email</p>

                            <div class="space-y-2">
                                <h4 class="text-sm font-medium text-gray-700 border-b border-blue-200 pb-1">
                                    Thông tin người dùng
                                </h4>
                                <div class="grid grid-cols-1 gap-2">
                                    <button type="button" class="text-left px-3 py-2 bg-white hover:bg-blue-50 border border-blue-200 rounded-lg text-sm font-mono text-blue-700 transition-colors duration-150" onclick="insertVariable('@{{ user_name }}')">
                                        @{{ user_name }}
                                    </button>
                                    <button type="button" class="text-left px-3 py-2 bg-white hover:bg-blue-50 border border-blue-200 rounded-lg text-sm font-mono text-blue-700 transition-colors duration-150" onclick="insertVariable('@{{ user_email }}')">
                                        @{{ user_email }}
                                    </button>
                                </div>

                                <h4 class="text-sm font-medium text-gray-700 border-b border-blue-200 pb-1 mt-4">
                                    Thông tin hệ thống
                                </h4>
                                <div class="grid grid-cols-1 gap-2">
                                    <button type="button" class="text-left px-3 py-2 bg-white hover:bg-blue-50 border border-blue-200 rounded-lg text-sm font-mono text-blue-700 transition-colors duration-150" onclick="insertVariable('@{{ company_name }}')">
                                        @{{ company_name }}
                                    </button>
                                    <button type="button" class="text-left px-3 py-2 bg-white hover:bg-blue-50 border border-blue-200 rounded-lg text-sm font-mono text-blue-700 transition-colors duration-150" onclick="insertVariable('@{{ site_url }}')">
                                        @{{ site_url }}
                                    </button>
                                    <button type="button" class="text-left px-3 py-2 bg-white hover:bg-blue-50 border border-blue-200 rounded-lg text-sm font-mono text-blue-700 transition-colors duration-150" onclick="insertVariable('@{{ current_date }}')">
                                        @{{ current_date }}
                                    </button>
                                    <button type="button" class="text-left px-3 py-2 bg-white hover:bg-blue-50 border border-blue-200 rounded-lg text-sm font-mono text-blue-700 transition-colors duration-150" onclick="insertVariable('@{{ current_year }}')">
                                        @{{ current_year }}
                                    </button>
                                </div>

                                <h4 class="text-sm font-medium text-gray-700 border-b border-blue-200 pb-1 mt-4">
                                    Liên kết
                                </h4>
                                <div class="grid grid-cols-1 gap-2">
                                    <button type="button" class="text-left px-3 py-2 bg-white hover:bg-blue-50 border border-blue-200 rounded-lg text-sm font-mono text-blue-700 transition-colors duration-150" onclick="insertVariable('@{{ login_url }}')">
                                        @{{ login_url }}
                                    </button>
                                    <button type="button" class="text-left px-3 py-2 bg-white hover:bg-blue-50 border border-blue-200 rounded-lg text-sm font-mono text-blue-700 transition-colors duration-150" onclick="insertVariable('@{{ unsubscribe_url }}')">
                                        @{{ unsubscribe_url }}
                                    </button>
                                </div>
                            </div>

                            <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <p class="text-xs text-yellow-800">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    <strong>Lưu ý:</strong> Các biến sẽ được thay thế bằng giá trị thực khi gửi email.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- File Manager Modal -->
        @include('Admin::file-manager.modal')
    </div>
@endsection
