@extends('Admin::master')

@section('content')
    <!-- Success/Error Messages -->
    @if (session()->has('success'))
        <div id="success-toast" class="fixed z-50 px-6 py-3 text-white transition-transform duration-300 transform translate-x-full bg-green-500 rounded-lg shadow-lg top-4 right-4">
            <div class="flex items-center">
                <i class="mr-2 fas fa-check-circle"></i>
                <span id="toast-message">{{ session('success') }}</span>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const toast = document.getElementById('success-toast');
                toast.classList.remove('translate-x-full');
                setTimeout(() => {
                    toast.classList.add('translate-x-full');
                }, 3000);
            });
        </script>
    @endif

    @if (session()->has('error'))
        <div id="error-toast" class="fixed z-50 px-6 py-3 text-white transition-transform duration-300 transform translate-x-full bg-red-500 rounded-lg shadow-lg top-4 right-4">
            <div class="flex items-center">
                <i class="mr-2 fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const toast = document.getElementById('error-toast');
                toast.classList.remove('translate-x-full');
                setTimeout(() => {
                    toast.classList.add('translate-x-full');
                }, 3000);
            });
        </script>
    @endif

    <!-- Main Dashboard Content -->
    <main class="">
        @include('Admin::components.header', [
            'pageTitle' => 'Quản lý Tags',
            'pageDescription' => 'Quản lý và phân loại tags cho bài viết',
        ])

        <!-- Add/Edit Tag Modal -->
        <div id="tagModal" class="fixed inset-0 z-50 hidden bg-gray-600 bg-opacity-50">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="w-full max-w-md bg-white rounded-lg shadow-xl">
                    <div class="p-6 border-b">
                        <h3 id="modalTitle" class="text-lg font-semibold text-gray-800">Thêm Tag mới</h3>
                    </div>
                    <form id="tagForm" class="p-6">
                        <div class="mb-4">
                            <label class="block mb-2 text-sm font-medium text-gray-700">Tiêu đề *</label>
                            <input type="text" id="tagTitle" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Nhập tiêu đề tag">
                        </div>
                        <div class="mb-4">
                            <label class="block mb-2 text-sm font-medium text-gray-700">Mô tả</label>
                            <textarea id="tagDescription" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Mô tả tag (tùy chọn)"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block mb-2 text-sm font-medium text-gray-700">Màu sắc</label>
                            <input type="color" id="tagColor" value="#3B82F6" class="w-full h-10 border border-gray-300 rounded-lg">
                        </div>
                        <div class="mb-6">
                            <label class="block mb-2 text-sm font-medium text-gray-700">Thứ tự sắp xếp</label>
                            <input type="number" id="tagSortOrder" min="0" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                                Hủy
                            </button>
                            <button type="submit" class="px-4 py-2 text-white rounded-lg bg-primary hover:bg-blue-600">
                                Lưu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tags Management Section -->
        <div class="p-6">
            <div class="px-4 py-6 mb-4 bg-white border border-gray-200 rounded-lg">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center">
                        <h3 class="pl-4 mb-4 text-lg font-semibold text-gray-800 sm:mb-0">Quản lý Tags</h3>
                    </div>
                    <div class="flex flex-wrap items-center justify-end space-x-3 sm:space-x-4">
                        @can('news.create')
                            <button onclick="openAddModal()" class="inline-flex items-center px-4 py-2 text-white rounded-lg bg-primary hover:bg-blue-600">
                                <i class="w-4 h-4 mr-2 fas fa-plus"></i>
                                Thêm Tag mới
                            </button>
                        @endcan
                    </div>
                </div>
            </div>
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-3">
                <div class="p-6 bg-white rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="p-3 w-10 h-10 flex items-center justify-center text-blue-600 bg-blue-100 rounded-full">
                            <i class="fas fa-tags"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Tổng số tags</p>
                            <p id="totalTags" class="text-2xl font-semibold text-gray-900">{{ $stats['total'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 bg-white rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="p-3 w-10 h-10 flex items-center justify-center text-green-600 bg-green-100 rounded-full">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Tags đang hoạt động</p>
                            <p id="activeTags" class="text-2xl font-semibold text-gray-900">{{ $stats['active'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 bg-white rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="p-3 w-10 h-10 flex items-center justify-center text-purple-600 bg-purple-100 rounded-full">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Tags đã sử dụng</p>
                            <p id="usedTags" class="text-2xl font-semibold text-gray-900">{{ $stats['used'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tags Table -->
            <div class="bg-white rounded-lg shadow">
                <!-- Filters -->
                <div class="p-6 border-b bg-gray-50">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="lg:w-full">
                            <label class="block mb-2 text-sm font-medium text-gray-700">Tìm kiếm</label>
                            <input type="text" id="searchInput" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Tìm theo tên hoặc slug...">
                        </div>
                        <div class="lg:w-full">
                            <label class="block mb-2 text-sm font-medium text-gray-700">Trạng thái</label>
                            <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Tất cả</option>
                                <option value="active">Đang hoạt động</option>
                                <option value="inactive">Không hoạt động</option>
                                <option value="used">Đã sử dụng</option>
                                <option value="unused">Chưa sử dụng</option>
                            </select>
                        </div>
                        <div class="lg:w-full">
                            <label class="block mb-2 text-sm font-medium text-gray-700">Sắp xếp</label>
                            <select id="sortFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="name">Theo tên</option>
                                <option value="created">Mới nhất</option>
                                <option value="usage">Theo lượt sử dụng</option>
                                <option value="sort_order">Theo thứ tự</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Tag</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Slug</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Màu sắc</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Sử dụng</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Trạng thái</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Ngày tạo</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody id="tagsTableBody" class="bg-white divide-y divide-gray-200">
                            @foreach ($tags as $tag)
                                <tr data-tag-id="{{ $tag->id }}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-3 h-3 mr-3 rounded-full" style="background-color: {{ $tag->color }}"></div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $tag->title }}</div>
                                                @if ($tag->description)
                                                    <div class="text-sm text-gray-500">{{ Str::limit($tag->description, 50) }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $tag->slug }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-6 h-6 border rounded" style="background-color: {{ $tag->color }}"></div>
                                            <span class="ml-2 text-sm text-gray-600">{{ $tag->color }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $tag->news_count > 0 ? 'bg-success/10 text-success' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $tag->news_count }} bài viết
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @can('news.edit')
                                            <button onclick="toggleStatus({{ $tag->id }})" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $tag->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $tag->is_active ? 'Hoạt động' : 'Tạm dừng' }}
                                            </button>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $tag->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $tag->is_active ? 'Hoạt động' : 'Tạm dừng' }}
                                            </span>
                                        @endcan
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                        {{ $tag->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                                        @can('news.edit')
                                            <button onclick="editTag({{ $tag->id }})" class="mr-3 text-primary hover:text-blue-600">
                                                <i class="w-4 h-4 fas fa-edit"></i>
                                            </button>
                                        @endcan
                                        @can('news.delete')
                                            <button onclick="deleteTag({{ $tag->id }})" class="text-danger hover:text-red-600">
                                                <i class="w-4 h-4 fas fa-trash"></i>
                                            </button>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Article Tags Demo Section -->
            <div class="mt-6 bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Demo: Chọn Tags cho bài viết</h3>
                </div>
                <div class="p-6">
                    <div class="mb-4">
                        <label class="block mb-2 text-sm font-medium text-gray-700">Tags cho bài viết</label>
                        <div class="relative">
                            <input type="text" id="tagAutocomplete" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Nhập để tìm kiếm tags...">
                            <div id="autocompleteResults" class="absolute z-10 hidden w-full overflow-y-auto bg-white border border-gray-300 rounded-lg shadow-lg max-h-48"></div>
                        </div>
                    </div>
                    <div id="selectedTags" class="flex flex-wrap gap-2 mt-4">
                        <!-- Selected tags will appear here -->
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('js')
    <script type="module">
        // Global variables
        let tags = @json($tags);
        let selectedArticleTags = [];
        let editingTagId = null;

        // Permission variables
        const canEdit = @json(auth()->user()->can('news.edit'));
        const canDelete = @json(auth()->user()->can('news.delete'));

        // Initialize
        $(document).ready(function() {
            setupEventListeners();
        });

        function setupEventListeners() {
            // Search filter
            $('#searchInput').on('input', filterTags);
            $('#statusFilter').on('change', filterTags);
            $('#sortFilter').on('change', filterTags);

            // Tag form submission
            $('#tagForm').on('submit', handleTagSubmit);

            // Autocomplete
            $('#tagAutocomplete').on('input', handleAutocomplete);
            $('#tagAutocomplete').on('focus', handleAutocomplete);
        }

        function filterTags() {
            const search = $('#searchInput').val().toLowerCase();
            const status = $('#statusFilter').val();
            const sort = $('#sortFilter').val();

            let filteredTags = tags.filter(tag => {
                const matchesSearch = tag.title.toLowerCase().includes(search) || tag.slug.includes(search);
                let matchesStatus = true;

                if (status === 'active') matchesStatus = tag.is_active;
                else if (status === 'inactive') matchesStatus = !tag.is_active;
                else if (status === 'used') matchesStatus = tag.news_count > 0;
                else if (status === 'unused') matchesStatus = tag.news_count === 0;

                return matchesSearch && matchesStatus;
            });

            // Sort
            filteredTags.sort((a, b) => {
                switch (sort) {
                    case 'name':
                        return a.title.localeCompare(b.title);
                    case 'created':
                        return new Date(b.created_at) - new Date(a.created_at);
                    case 'usage':
                        return b.news_count - a.news_count;
                    case 'sort_order':
                        return a.sort_order - b.sort_order;
                    default:
                        return 0;
                }
            });

            renderFilteredTags(filteredTags);
        }

        function renderFilteredTags(filteredTags) {
            const $tbody = $('#tagsTableBody');
            $tbody.empty();

            filteredTags.forEach(tag => {
                const row = createTagRow(tag);
                $tbody.append(row);
            });
        }

        function createTagRow(tag) {
            const statusClass = tag.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
            const statusText = tag.is_active ? 'Hoạt động' : 'Tạm dừng';
            const usageClass = tag.news_count > 0 ? 'bg-success/10 text-success' : 'bg-gray-100 text-gray-800';

            const $row = $(`
                <tr data-tag-id="${tag.id}">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-3 h-3 mr-3 rounded-full" style="background-color: ${tag.color}"></div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">${tag.title}</div>
                                ${tag.description ? `<div class="text-sm text-gray-500">${tag.description.substring(0, 50)}${tag.description.length > 50 ? '...' : ''}</div>` : ''}
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            ${tag.slug}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-6 h-6 border rounded" style="background-color: ${tag.color}"></div>
                            <span class="ml-2 text-sm text-gray-600">${tag.color}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${usageClass}">
                            ${tag.news_count} bài viết
                        </span>
                    </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                        ${canEdit ?
                            `<button onclick="toggleStatus(${tag.id})" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusClass}">
                                                                        ${statusText}
                                                                    </button>` :
                            `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusClass}">
                                                                        ${statusText}
                                                                    </span>`
                        }
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                        ${new Date(tag.created_at).toLocaleDateString('vi-VN')}
                    </td>
                                        <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                        ${canEdit ?
                            `<button onclick="editTag(${tag.id})" class="mr-3 text-primary hover:text-blue-600">
                                                                <i class="w-4 h-4 fas fa-edit"></i>
                                                            </button>` : ''
                        }
                        ${canDelete ?
                            `<button onclick="deleteTag(${tag.id})" class="text-danger hover:text-red-600">
                                                                <i class="w-4 h-4 fas fa-trash"></i>
                                                            </button>` : ''
                        }
                    </td>
                </tr>
            `);
            return $row;
        }

        function openAddModal() {
            editingTagId = null;
            $('#modalTitle').text('Thêm Tag mới');
            $('#tagTitle').val('');
            $('#tagDescription').val('');
            $('#tagColor').val('#3B82F6');
            $('#tagSortOrder').val('0');
            $('#tagModal').removeClass('hidden');
        }

        function editTag(id) {
            const tag = tags.find(t => t.id === id);
            if (tag) {
                editingTagId = id;
                $('#modalTitle').text('Chỉnh sửa Tag');
                $('#tagTitle').val(tag.title);
                $('#tagDescription').val(tag.description || '');
                $('#tagColor').val(tag.color);
                $('#tagSortOrder').val(tag.sort_order);
                $('#tagModal').removeClass('hidden');
            }
        }

        function closeModal() {
            $('#tagModal').addClass('hidden');
        }

        function handleTagSubmit(e) {
            e.preventDefault();

            const title = $('#tagTitle').val().trim();
            const description = $('#tagDescription').val().trim();
            const color = $('#tagColor').val();
            const sortOrder = $('#tagSortOrder').val();

            if (!title) {
                showToast('Vui lòng nhập tiêu đề tag', 'error');
                return;
            }

            const formData = {
                title,
                description,
                color,
                sort_order: sortOrder
            };

            const url = editingTagId ?
                `{{ route('admin.tags.update', '') }}/${editingTagId}` :
                '{{ route('admin.tags.store') }}';

            const method = editingTagId ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                method: method,
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(result) {
                    if (result.success) {
                        showToast(result.message, 'success');
                        closeModal();
                        location.reload(); // Reload to get fresh data
                    } else {
                        showToast(result.message, 'error');
                    }
                },
                error: function(xhr) {
                    const errorMessage = xhr.responseJSON?.message || 'Có lỗi xảy ra';
                    showToast(errorMessage, 'error');
                }
            });
        }

        function deleteTag(id) {
            if (!confirm('Bạn có chắc chắn muốn xóa tag này?')) {
                return;
            }

            $.ajax({
                url: `{{ route('admin.tags.destroy', '') }}/${id}`,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(result) {
                    if (result.success) {
                        showToast(result.message, 'success');
                        location.reload();
                    } else {
                        showToast(result.message, 'error');
                    }
                },
                error: function(xhr) {
                    const errorMessage = xhr.responseJSON?.message || 'Có lỗi xảy ra';
                    showToast(errorMessage, 'error');
                }
            });
        }

        function toggleStatus(id) {
            $.ajax({
                url: `{{ route('admin.tags.toggle-status', '') }}/${id}`,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(result) {
                    if (result.success) {
                        showToast(result.message, 'success');
                        // Update the tag in local data
                        const tag = tags.find(t => t.id === id);
                        if (tag) {
                            tag.is_active = result.is_active;
                            filterTags(); // Re-render with updated data
                        }
                    } else {
                        showToast(result.message, 'error');
                    }
                },
                error: function(xhr) {
                    const errorMessage = xhr.responseJSON?.message || 'Có lỗi xảy ra';
                    showToast(errorMessage, 'error');
                }
            });
        }

        function handleAutocomplete() {
            const $input = $('#tagAutocomplete');
            const $results = $('#autocompleteResults');
            const query = $input.val().toLowerCase();

            if (query.length === 0) {
                $results.addClass('hidden');
                return;
            }

            $.ajax({
                url: `{{ route('admin.tags.search') }}`,
                method: 'GET',
                data: {
                    q: query
                },
                success: function(searchTags) {
                    const filteredTags = searchTags.filter(tag =>
                        !selectedArticleTags.some(selected => selected.id === tag.id)
                    );

                    if (filteredTags.length === 0) {
                        $results.addClass('hidden');
                        return;
                    }

                    $results.empty();
                    filteredTags.forEach(tag => {
                        const $div = $(`
                            <div class="px-4 py-2 border-b border-gray-100 cursor-pointer hover:bg-gray-100 last:border-b-0">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 mr-2 rounded-full" style="background-color: ${tag.color}"></div>
                                    <div>
                                        <div class="font-medium">${tag.title}</div>
                                        <div class="text-sm text-gray-500">${tag.slug} • ${tag.news_count} bài viết</div>
                                    </div>
                                </div>
                            </div>
                        `);
                        $div.on('click', () => selectTag(tag));
                        $results.append($div);
                    });

                    $results.removeClass('hidden');
                },
                error: function(xhr) {
                    console.error('Error fetching tags:', xhr);
                }
            });
        }

        function selectTag(tag) {
            selectedArticleTags.push(tag);
            $('#tagAutocomplete').val('');
            $('#autocompleteResults').addClass('hidden');
            renderSelectedTags();
        }

        function removeSelectedTag(tagId) {
            selectedArticleTags = selectedArticleTags.filter(tag => tag.id !== tagId);
            renderSelectedTags();
        }

        // Make functions globally available
        window.openAddModal = openAddModal;
        window.editTag = editTag;
        window.closeModal = closeModal;
        window.deleteTag = deleteTag;
        window.toggleStatus = toggleStatus;
        window.removeSelectedTag = removeSelectedTag;

        function renderSelectedTags() {
            const $container = $('#selectedTags');
            $container.empty();

            selectedArticleTags.forEach(tag => {
                const $span = $(`
                    <span class="inline-flex items-center px-3 py-1 text-sm font-medium rounded-full" style="background-color: ${tag.color}20; color: ${tag.color}">
                        <div class="w-2 h-2 mr-2 rounded-full" style="background-color: ${tag.color}"></div>
                        ${tag.title}
                        <button onclick="removeSelectedTag(${tag.id})" class="ml-2 hover:text-red-600">
                            <i class="w-3 h-3 fas fa-times"></i>
                        </button>
                    </span>
                `);
                $container.append($span);
            });
        }

        function showToast(message, type = 'success') {
            const $toast = $(`
                <div class="fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white">
                    <div class="flex items-center">
                        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>
                        <span>${message}</span>
                    </div>
                </div>
            `);

            $('body').append($toast);

            setTimeout(() => {
                $toast.removeClass('translate-x-full');
            }, 100);

            setTimeout(() => {
                $toast.addClass('translate-x-full');
                setTimeout(() => {
                    $toast.remove();
                }, 300);
            }, 3000);
        }

        // Close autocomplete when clicking outside
        $(document).on('click', function(e) {
            const $autocomplete = $('#tagAutocomplete');
            const $results = $('#autocompleteResults');

            if (!$autocomplete.is(e.target) && $autocomplete.has(e.target).length === 0 &&
                !$results.is(e.target) && $results.has(e.target).length === 0) {
                $results.addClass('hidden');
            }
        });

        // Close modal when clicking outside
        $('#tagModal').on('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
@endpush
