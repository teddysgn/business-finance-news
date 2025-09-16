@extends('Admin::master')

@section('title', 'File Manager - Quản lý tệp')

@section('css')
    <style>
        .file-manager {
            background: #f8fafc;
            min-height: calc(100vh - 120px);
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .breadcrumb-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .breadcrumb-item:not(:last-child)::after {
            content: '/';
            color: #6b7280;
            margin-left: 0.5rem;
        }

        .breadcrumb-link {
            color: #3b82f6;
            text-decoration: none;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
            transition: all 0.2s;
        }

        .breadcrumb-link:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .breadcrumb-current {
            color: #374151;
            font-weight: 500;
        }

        .file-manager-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.875rem;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
            color: white;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
            color: white;
        }

        .file-manager-content {
            padding: 2rem;
        }

        .files-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .file-item {
            background: white;
            border: 2px solid transparent;
            border-radius: 0.75rem;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .file-item:hover {
            border-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .file-item.selected {
            border-color: #3b82f6;
            background: #eff6ff;
        }

        .file-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            font-size: 1.5rem;
        }

        .file-icon.folder {
            background: #fef3c7;
            color: #f59e0b;
        }

        .file-icon.image {
            background: #ecfdf5;
            color: #10b981;
        }

        .file-icon.document {
            background: #eff6ff;
            color: #3b82f6;
        }

        .file-icon.archive {
            background: #fdf2f8;
            color: #ec4899;
        }

        .file-icon.other {
            background: #f3f4f6;
            color: #6b7280;
        }

        .file-image {
            width: 60px;
            height: 60px;
            margin: 0 auto 0.75rem;
            border-radius: 0.5rem;
            object-fit: cover;
            border: 1px solid #e5e7eb;
        }

        .file-name {
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.25rem;
            word-break: break-word;
            font-size: 0.875rem;
        }

        .file-info {
            font-size: 0.75rem;
            color: #6b7280;
        }

        .file-actions {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .file-item:hover .file-actions {
            opacity: 1;
        }

        .file-action-btn {
            background: rgba(0, 0, 0, 0.7);
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: 0.25rem;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.75rem;
        }

        .file-action-btn:hover {
            background: #3b82f6;
        }

        .upload-zone {
            border: 2px dashed #d1d5db;
            border-radius: 0.75rem;
            padding: 3rem 2rem;
            text-align: center;
            background: white;
            transition: all 0.2s;
            margin-bottom: 2rem;
        }

        .upload-zone.dragover {
            border-color: #3b82f6;
            background: #eff6ff;
        }

        .upload-zone-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .upload-icon {
            width: 48px;
            height: 48px;
            background: #eff6ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3b82f6;
            font-size: 1.5rem;
        }

        .upload-text {
            color: #374151;
            font-weight: 500;
        }

        .upload-subtext {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .file-input {
            display: none;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 0.75rem;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #374151;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #6b7280;
            cursor: pointer;
            padding: 0;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s;
        }

        .modal-close:hover {
            background: #f3f4f6;
            color: #374151;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #374151;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: all 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .modal-actions {
            display: flex;
            gap: 0.75rem;
            justify-content: flex-end;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #e5e7eb;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 1rem;
        }

        .progress-fill {
            height: 100%;
            background: #3b82f6;
            transition: width 0.3s;
            width: 0%;
        }

        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }

        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #3b82f6;
        }

        .context-menu {
            position: fixed;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 0.5rem 0;
            z-index: 1001;
            display: none;
            min-width: 150px;
        }

        .context-menu-item {
            padding: 0.5rem 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #374151;
            text-decoration: none;
            transition: background 0.2s;
        }

        .context-menu-item:hover {
            background: #f3f4f6;
            color: #374151;
        }

        .context-menu-item.danger:hover {
            background: #fee2e2;
            color: #dc2626;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1002;
        }

        .loading-spinner {
            width: 48px;
            height: 48px;
            border: 4px solid #e5e7eb;
            border-top: 4px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #6b7280;
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            background: #f3f4f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: #9ca3af;
        }

        @media (max-width: 768px) {
            .files-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }

            .file-manager-content {
                padding: 1rem;
            }

            .file-manager-actions {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
@endsection

@section('content')
    <div class="file-manager">
        @include('Admin::components.header', [
            'pageTitle' => 'File Manager',
            'pageDescription' => 'Quản lý tệp tin và thư mục',
        ])

        <div class="file-manager-content">
            <!-- Breadcrumb Navigation -->
            <nav aria-label="Breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    @foreach ($breadcrumbs as $breadcrumb)
                        <li class="breadcrumb-item">
                            @if ($loop->last)
                                <span class="breadcrumb-current">{{ $breadcrumb['name'] }}</span>
                            @else
                                <a href="?path={{ $breadcrumb['path'] }}" class="breadcrumb-link">{{ $breadcrumb['name'] }}</a>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>

            <!-- Action Buttons -->
            <div class="file-manager-actions mb-4">
                @can('file_manager.upload')
                    <input type="file" id="fileInput" class="file-input" multiple accept="image/*,.pdf,.doc,.docx,.txt,.zip,.rar">
                    <button class="btn btn-primary" onclick="document.getElementById('fileInput').click()">
                        <i class="fas fa-upload"></i>
                        Upload Files
                    </button>
                @endcan

                @can('file_manager.create_folder')
                    <button class="btn btn-success" onclick="showCreateFolderModal()">
                        <i class="fas fa-folder-plus"></i>
                        New Folder
                    </button>
                @endcan

                <button class="btn btn-secondary" onclick="refreshFiles()">
                    <i class="fas fa-sync-alt"></i>
                    Refresh
                </button>
            </div>

            <div id="alertContainer"></div>

            @can('file_manager.upload')
                <div class="upload-zone" id="uploadZone">
                    <div class="upload-zone-content">
                        <div class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="upload-text">Drag and drop files here to upload</div>
                        <div class="upload-subtext">or click "Upload Files" button above</div>
                        <div class="progress-bar" id="uploadProgress" style="display: none;">
                            <div class="progress-fill" id="uploadProgressFill"></div>
                        </div>
                    </div>
                </div>
            @endcan

            <div class="files-container">
                @if (empty($files))
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">No files found</h3>
                        <p class="text-gray-600">Upload some files to get started</p>
                    </div>
                @else
                    <div class="files-grid" id="filesGrid">
                        @foreach ($files as $file)
                            <div class="file-item" data-name="{{ $file['name'] }}" data-path="{{ $file['path'] }}" data-type="{{ $file['type'] }}" @if ($file['type'] === 'dir') ondblclick="navigateToFolder('{{ $file['path'] }}')" @endif>

                                <div class="file-actions">
                                    @if ($file['type'] === 'file')
                                        <button class="file-action-btn" onclick="viewFile('{{ $file['path'] }}')" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    @endif

                                    @can('file_manager.rename')
                                        <button class="file-action-btn" onclick="showRenameModal('{{ $file['path'] }}', '{{ $file['name'] }}')" title="Rename">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    @endcan

                                    @can('file_manager.delete')
                                        <button class="file-action-btn" onclick="deleteFile('{{ $file['path'] }}')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @endcan
                                </div>

                                @if ($file['type'] === 'dir')
                                    <div class="file-icon folder">
                                        <i class="fas fa-folder"></i>
                                    </div>
                                @elseif($file['isImage'])
                                    <img src="{{ $file['url'] }}" alt="{{ $file['name'] }}" class="file-image" loading="lazy">
                                @else
                                    <div class="file-icon {{ $file['extension'] === 'pdf' ? 'document' : ($file['extension'] === 'zip' || $file['extension'] === 'rar' ? 'archive' : 'other') }}">
                                        <i class="fas {{ $file['icon'] }}"></i>
                                    </div>
                                @endif

                                <div class="file-name" title="{{ $file['name'] }}">{{ $file['name'] }}</div>
                                @if ($file['type'] === 'file')
                                    <div class="file-info">{{ $file['size'] }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Create Folder Modal -->
    <div class="modal" id="createFolderModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Create New Folder</h3>
                <button class="modal-close" onclick="hideCreateFolderModal()">&times;</button>
            </div>
            <form id="createFolderForm">
                <div class="form-group">
                    <label class="form-label" for="folderName">Folder Name</label>
                    <input type="text" id="folderName" class="form-input" placeholder="Enter folder name" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="hideCreateFolderModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Folder</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Rename Modal -->
    <div class="modal" id="renameModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Rename</h3>
                <button class="modal-close" onclick="hideRenameModal()">&times;</button>
            </div>
            <form id="renameForm">
                <input type="hidden" id="renameFilePath" value="">
                <div class="form-group">
                    <label class="form-label" for="newName">New Name</label>
                    <input type="text" id="newName" class="form-input" placeholder="Enter new name" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="hideRenameModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Rename</button>
                </div>
            </form>
        </div>
    </div>

    <!-- File View Modal -->
    <div class="modal" id="fileViewModal">
        <div class="modal-content" style="max-width: 90%; max-height: 90%;">
            <div class="modal-header">
                <h3 class="modal-title" id="fileViewTitle">File Preview</h3>
                <button class="modal-close" onclick="hideFileViewModal()">&times;</button>
            </div>
            <div id="fileViewContent" style="text-align: center; padding: 2rem;">
                <!-- File content will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- Context Menu -->
    <div class="context-menu" id="contextMenu">
        <a href="#" class="context-menu-item" onclick="downloadFile()">
            <i class="fas fa-download"></i>
            Download
        </a>
        <a href="#" class="context-menu-item" onclick="copyUrl()">
            <i class="fas fa-link"></i>
            Copy URL
        </a>
        <a href="#" class="context-menu-item danger" onclick="deleteSelectedFile()">
            <i class="fas fa-trash"></i>
            Delete
        </a>
    </div>
@endsection

@section('js')
    <script>
        let currentPath = '{{ $currentPath }}';
        let selectedFile = null;

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            initializeFileManager();
        });

        function initializeFileManager() {
            // File input change handler
            document.getElementById('fileInput').addEventListener('change', function(e) {
                handleFileUpload(e.target.files);
            });

            // Drag and drop handlers
            const uploadZone = document.getElementById('uploadZone');

            uploadZone.addEventListener('dragover', function(e) {
                e.preventDefault();
                uploadZone.classList.add('dragover');
            });

            uploadZone.addEventListener('dragleave', function(e) {
                e.preventDefault();
                uploadZone.classList.remove('dragover');
            });

            uploadZone.addEventListener('drop', function(e) {
                e.preventDefault();
                uploadZone.classList.remove('dragover');
                handleFileUpload(e.dataTransfer.files);
            });

            // Create folder form handler
            document.getElementById('createFolderForm').addEventListener('submit', function(e) {
                e.preventDefault();
                createFolder();
            });

            // Rename form handler
            document.getElementById('renameForm').addEventListener('submit', function(e) {
                e.preventDefault();
                renameFile();
            });

            // Context menu
            document.addEventListener('contextmenu', function(e) {
                const fileItem = e.target.closest('.file-item');
                if (fileItem) {
                    e.preventDefault();
                    showContextMenu(e, fileItem);
                }
            });

            // Hide context menu on click outside
            document.addEventListener('click', function() {
                hideContextMenu();
            });

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Delete' && selectedFile) {
                    deleteFile(selectedFile.dataset.path);
                }
                if (e.key === 'F2' && selectedFile) {
                    showRenameModal(selectedFile.dataset.path, selectedFile.dataset.name);
                }
                if (e.key === 'Escape') {
                    hideAllModals();
                }
            });
        }

        function handleFileUpload(files) {
            if (files.length === 0) return;

            const formData = new FormData();
            for (let file of files) {
                formData.append('files[]', file);
            }
            formData.append('path', currentPath);

            showLoading();
            showProgress(0);

            fetch('{{ route('admin.file-manager.upload') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    hideProgress();

                    if (data.success) {
                        showAlert('success', data.message);
                        refreshFiles();
                    } else {
                        showAlert('error', data.message);
                    }
                })
                .catch(error => {
                    hideLoading();
                    hideProgress();
                    showAlert('error', 'Upload failed: ' + error.message);
                });
        }

        function createFolder() {
            const folderName = document.getElementById('folderName').value.trim();
            if (!folderName) return;

            showLoading();

            fetch('{{ route('admin.file-manager.create-folder') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        name: folderName,
                        path: currentPath
                    })
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.success) {
                        showAlert('success', data.message);
                        hideCreateFolderModal();
                        refreshFiles();
                    } else {
                        showAlert('error', data.message);
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAlert('error', 'Failed to create folder: ' + error.message);
                });
        }

        function deleteFile(filePath) {
            if (!confirm('Are you sure you want to delete this item?')) return;

            showLoading();

            fetch('{{ route('admin.file-manager.delete') }}', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        path: filePath
                    })
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.success) {
                        showAlert('success', data.message);
                        refreshFiles();
                    } else {
                        showAlert('error', data.message);
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAlert('error', 'Failed to delete: ' + error.message);
                });
        }

        function renameFile() {
            const filePath = document.getElementById('renameFilePath').value;
            const newName = document.getElementById('newName').value.trim();

            if (!newName) return;

            showLoading();

            fetch('{{ route('admin.file-manager.rename') }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        path: filePath,
                        new_name: newName
                    })
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.success) {
                        showAlert('success', data.message);
                        hideRenameModal();
                        refreshFiles();
                    } else {
                        showAlert('error', data.message);
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAlert('error', 'Failed to rename: ' + error.message);
                });
        }

        function navigateToFolder(folderPath) {
            window.location.href = `?path=${encodeURIComponent(folderPath)}`;
        }

        function refreshFiles() {
            window.location.reload();
        }

        function viewFile(filePath) {
            // Get file extension
            const extension = filePath.split('.').pop().toLowerCase();
            const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

            if (imageExtensions.includes(extension)) {
                const fileUrl = `{{ url('uploads') }}/${filePath}`;
                document.getElementById('fileViewTitle').textContent = 'Image Preview';
                document.getElementById('fileViewContent').innerHTML = `
            <img src="${fileUrl}" alt="File preview" style="max-width: 100%; max-height: 60vh; border-radius: 0.5rem;">
        `;
                showFileViewModal();
            } else {
                // For other file types, just download
                const fileUrl = `{{ url('uploads') }}/${filePath}`;
                window.open(fileUrl, '_blank');
            }
        }

        // Modal functions
        function showCreateFolderModal() {
            document.getElementById('createFolderModal').classList.add('show');
            document.getElementById('folderName').focus();
        }

        function hideCreateFolderModal() {
            document.getElementById('createFolderModal').classList.remove('show');
            document.getElementById('folderName').value = '';
        }

        function showRenameModal(filePath, currentName) {
            document.getElementById('renameFilePath').value = filePath;
            document.getElementById('newName').value = currentName;
            document.getElementById('renameModal').classList.add('show');
            document.getElementById('newName').focus();
        }

        function hideRenameModal() {
            document.getElementById('renameModal').classList.remove('show');
            document.getElementById('newName').value = '';
            document.getElementById('renameFilePath').value = '';
        }

        function showFileViewModal() {
            document.getElementById('fileViewModal').classList.add('show');
        }

        function hideFileViewModal() {
            document.getElementById('fileViewModal').classList.remove('show');
        }

        function hideAllModals() {
            hideCreateFolderModal();
            hideRenameModal();
            hideFileViewModal();
            hideContextMenu();
        }

        // Context menu functions
        function showContextMenu(e, fileItem) {
            selectedFile = fileItem;
            const contextMenu = document.getElementById('contextMenu');
            contextMenu.style.display = 'block';
            contextMenu.style.left = e.pageX + 'px';
            contextMenu.style.top = e.pageY + 'px';
        }

        function hideContextMenu() {
            document.getElementById('contextMenu').style.display = 'none';
            selectedFile = null;
        }

        function downloadFile() {
            if (selectedFile && selectedFile.dataset.type === 'file') {
                const fileUrl = `{{ url('uploads') }}/${selectedFile.dataset.path}`;
                const link = document.createElement('a');
                link.href = fileUrl;
                link.download = selectedFile.dataset.name;
                link.click();
            }
            hideContextMenu();
        }

        function copyUrl() {
            if (selectedFile && selectedFile.dataset.type === 'file') {
                const fileUrl = `${window.location.origin}{{ url('uploads') }}/${selectedFile.dataset.path}`;
                navigator.clipboard.writeText(fileUrl).then(() => {
                    showAlert('success', 'URL copied to clipboard');
                });
            }
            hideContextMenu();
        }

        function deleteSelectedFile() {
            if (selectedFile) {
                deleteFile(selectedFile.dataset.path);
            }
            hideContextMenu();
        }

        // UI Helper functions
        function showAlert(type, message) {
            const alertContainer = document.getElementById('alertContainer');
            const alertId = 'alert-' + Date.now();

            const alertHtml = `
        <div id="${alertId}" class="alert alert-${type}">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
            ${message}
        </div>
    `;

            alertContainer.insertAdjacentHTML('beforeend', alertHtml);

            // Auto remove after 5 seconds
            setTimeout(() => {
                const alert = document.getElementById(alertId);
                if (alert) {
                    alert.remove();
                }
            }, 5000);
        }

        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').style.display = 'none';
        }

        function showProgress(percent) {
            const progressBar = document.getElementById('uploadProgress');
            const progressFill = document.getElementById('uploadProgressFill');

            progressBar.style.display = 'block';
            progressFill.style.width = percent + '%';
        }

        function hideProgress() {
            document.getElementById('uploadProgress').style.display = 'none';
            document.getElementById('uploadProgressFill').style.width = '0%';
        }
    </script>
@endsection
