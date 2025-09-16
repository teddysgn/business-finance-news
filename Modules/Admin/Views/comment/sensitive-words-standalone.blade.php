@extends('Admin::master')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/sensitive-words.css') }}">
@endsection

@section('content')
    <main class="bg-gray-50">
        <div class="container mx-auto py-8">
            <h2 class="text-2xl font-bold mb-4">Quản lý Từ khóa Nhạy cảm</h2>
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif
            <div class="flex justify-between items-center mb-4">
                <div>
                    <span class="font-semibold">Tổng từ khóa:</span> {{ $stats['total'] ?? 0 }}
                    <span class="ml-4 font-semibold">Đang hoạt động:</span> {{ $stats['active'] ?? 0 }}
                    <span class="ml-4 font-semibold">Đã tắt:</span> {{ $stats['inactive'] ?? 0 }}
                </div>
                <button class="bg-primary-600 text-white px-4 py-2 rounded hover:bg-primary-700" onclick="openAddModal()">
                    <i class="fas fa-plus mr-1"></i> Thêm từ khóa
                </button>
            </div>
            <div class="bg-white rounded shadow overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">STT</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Từ khóa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mô tả</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Người tạo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thời gian</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($words as $index => $word)
                            <tr>
                                <td class="px-6 py-4">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-semibold">{{ $word->word }}</td>
                                <td class="px-6 py-4">{{ $word->description ?? 'Không có mô tả' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-2 py-1 rounded text-xs {{ $word->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $word->is_active ? 'Đang hoạt động' : 'Đã tắt' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">{{ $word->creator->full_name ?? ($word->creator->name ?? 'Hệ thống') }}</td>
                                <td class="px-6 py-4">{{ $word->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4">
                                    <button class="text-blue-600 hover:text-blue-800 mr-2" onclick="openEditModal({{ $word->id }}, '{{ addslashes($word->word) }}', '{{ addslashes($word->description ?? '') }}', {{ $word->is_active ? 'true' : 'false' }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-600 hover:text-red-800" onclick="openDeleteModal({{ $word->id }}, '{{ addslashes($word->word) }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-8 text-gray-500">Chưa có từ khóa nhạy cảm nào</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div id="wordModal" class="fixed inset-0 bg-black bg-opacity-40 z-50 hidden flex items-center justify-center">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
                <h3 class="text-lg font-semibold mb-4" id="modalTitle">Thêm từ khóa nhạy cảm</h3>
                <form id="wordForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">
                    <input type="hidden" name="id" id="wordId">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Từ khóa <span class="text-red-500">*</span></label>
                        <input type="text" name="word" id="wordInput" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Mô tả</label>
                        <textarea name="description" id="descriptionInput" class="w-full border rounded px-3 py-2"></textarea>
                    </div>
                    <div class="mb-4 flex items-center">
                        <input type="checkbox" name="is_active" id="isActiveInput" class="mr-2" checked>
                        <label for="isActiveInput" class="text-sm">Đang hoạt động</label>
                    </div>
                    <div class="flex justify-end space-x-2">
                        <button type="button" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300" onclick="closeWordModal()">Hủy</button>
                        <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded hover:bg-primary-700" id="saveWordBtn">Lưu</button>
                    </div>
                </form>
                <button class="absolute top-2 right-2 text-gray-400 hover:text-gray-600" onclick="closeWordModal()"><i class="fas fa-times"></i></button>
            </div>
        </div>

        <!-- Delete Modal -->
        <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-40 z-50 hidden flex items-center justify-center">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-sm p-6 relative">
                <h3 class="text-lg font-semibold mb-4">Xác nhận xóa từ khóa</h3>
                <p class="mb-6">Bạn có chắc chắn muốn xóa từ khóa <span id="deleteWordText" class="font-bold"></span>?</p>
                <form id="deleteForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="hidden" name="id" id="deleteWordId">
                    <div class="flex justify-end space-x-2">
                        <button type="button" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300" onclick="closeDeleteModal()">Hủy</button>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Xóa</button>
                    </div>
                </form>
                <button class="absolute top-2 right-2 text-gray-400 hover:text-gray-600" onclick="closeDeleteModal()"><i class="fas fa-times"></i></button>
            </div>
        </div>
    </main>
@endsection

@push('js')
    <script>
        function openAddModal() {
            document.getElementById('modalTitle').innerText = 'Thêm từ khóa nhạy cảm';
            document.getElementById('wordForm').reset();
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('wordForm').action = '{{ route('admin.sensitive-words.standalone.store') }}';
            document.getElementById('wordModal').classList.remove('hidden');
            document.getElementById('isActiveInput').checked = true;
        }

        function openEditModal(id, word, description, isActive) {
            document.getElementById('modalTitle').innerText = 'Chỉnh sửa từ khóa nhạy cảm';
            document.getElementById('wordForm').reset();
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('wordForm').action = '/admin/tu-khoa-nhay-cam/' + id;
            document.getElementById('wordId').value = id;
            document.getElementById('wordInput').value = word;
            document.getElementById('descriptionInput').value = description;
            document.getElementById('isActiveInput').checked = isActive;
            document.getElementById('wordModal').classList.remove('hidden');
        }

        function closeWordModal() {
            document.getElementById('wordModal').classList.add('hidden');
        }

        function openDeleteModal(id, word) {
            document.getElementById('deleteWordText').innerText = word;
            document.getElementById('deleteForm').action = '/admin/tu-khoa-nhay-cam/' + id;
            document.getElementById('deleteWordId').value = id;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
@endpush
