<!-- File Manager Modal Component with Tailwind CSS -->

<!-- Modal Overlay -->
<div id="fileManagerModal" class="fixed inset-0 bg-black bg-opacity-50 z-[9999] hidden items-center justify-center p-4">
    <!-- Modal Content -->
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-6xl max-h-[90vh] flex flex-col">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-xl font-semibold text-gray-900">File Manager - Chọn file</h3>
            <button onclick="hideFileManagerModal()" class="text-gray-400 hover:text-gray-600 p-2 hover:bg-gray-100 rounded-lg transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- File Manager Header -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between p-6 border-b border-gray-200 gap-4">
            <!-- Breadcrumb -->
            <nav aria-label="Breadcrumb">
                <ol id="modalBreadcrumb" class="flex items-center space-x-1 text-sm text-gray-500">
                    <li>
                        <a href="#" onclick="navigateToFolderModal('')" class="text-blue-600 hover:text-blue-800 hover:bg-blue-50 px-2 py-1 rounded-md transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                            </svg>
                            Home
                        </a>
                    </li>
                </ol>
            </nav>

            <!-- Action Buttons -->
            <div class="flex items-center space-x-3">
                <input type="file" id="modalFileInput" style="display: none;" multiple accept="image/*,.pdf,.doc,.docx,.txt,.zip,.rar">

                <button onclick="document.getElementById('modalFileInput').click()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                    Upload Files
                </button>

                <button onclick="showCreateFolderModalInside()" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    New Folder
                </button>

                <button onclick="refreshModalFiles()" class="inline-flex items-center px-3 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Upload Progress Bar -->
        <div id="modalUploadProgress" class="hidden px-6">
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div id="modalUploadProgressFill" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
            </div>
        </div>

        <!-- Files Container -->
        <div class="flex-1 overflow-hidden">
            <div class="p-6 h-96 overflow-y-auto">
                <div id="modalFilesGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    <!-- Files will be loaded here -->
                </div>
            </div>
        </div>

        <!-- Selected File Info -->
        <div id="selectedFileInfo" class="hidden border-t border-gray-200 bg-gray-50 p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <img id="selectedFilePreview" src="" alt="Preview" class="w-16 h-16 object-cover rounded-lg border border-gray-200 hidden">
                    <div>
                        <h4 id="selectedFileName" class="font-semibold text-gray-900"></h4>
                        <p id="selectedFileDetails" class="text-sm text-gray-500"></p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="selectFile()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Chọn file này
                    </button>
                    <button onclick="clearSelection()" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Hủy
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create Folder Modal -->
<div id="createFolderModalInside" class="fixed inset-0 bg-black bg-opacity-50 z-[10000] hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md">
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Create New Folder</h3>
            <button onclick="hideCreateFolderModalInside()" class="text-gray-400 hover:text-gray-600 p-1 hover:bg-gray-100 rounded transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Form -->
        <form id="createFolderFormInside" class="p-6">
            <div class="mb-4">
                <label for="folderNameInside" class="block text-sm font-medium text-gray-700 mb-2">Folder Name</label>
                <input type="text" id="folderNameInside" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Enter folder name">
            </div>
            <div class="flex items-center justify-end space-x-3">
                <button type="button" onclick="hideCreateFolderModalInside()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition-colors">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Create Folder</button>
            </div>
        </form>
    </div>
</div>

<!-- Loading Overlay -->
<div id="modalLoadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-[10001] hidden items-center justify-center">
    <div class="bg-white rounded-lg p-6 shadow-xl">
        <div class="flex items-center space-x-3">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
            <span class="text-gray-700">Loading...</span>
        </div>
    </div>
</div>

<style>
    /* Custom styles for file items */
    .file-item {
        @apply relative bg-white border-2 border-transparent rounded-xl p-3 text-center cursor-pointer transition-all duration-200 hover:border-blue-500 hover:shadow-lg hover:-translate-y-1;
    }

    .file-item.selected {
        @apply border-blue-500 bg-blue-50;
    }

    .file-icon {
        @apply w-12 h-12 mx-auto mb-2 flex items-center justify-center rounded-lg;
    }

    .file-icon.folder {
        @apply bg-yellow-100 text-yellow-600;
    }

    .file-icon.document {
        @apply bg-red-100 text-red-600;
    }

    .file-icon.archive {
        @apply bg-purple-100 text-purple-600;
    }

    .file-icon.other {
        @apply bg-gray-100 text-gray-500;
    }

    .file-image {
        @apply w-12 h-12 mx-auto mb-2 rounded-lg object-cover border border-gray-200;
    }

    .file-name {
        @apply text-xs font-medium text-gray-700 break-words leading-tight;
    }

    .file-info {
        @apply text-xs text-gray-500 mt-1;
    }

    /* Breadcrumb separator */
    #modalBreadcrumb li:not(:last-child)::after {
        content: "/";
        @apply text-gray-400 mx-2;
    }
</style>

<script>
    // File Manager Modal Variables
    let modalCurrentPath = '';
    let selectedFileData = null;
    let fileManagerCallback = null;

    // Show File Manager Modal
    function showFileManagerModal(callback) {
        fileManagerCallback = callback;
        selectedFileData = null;
        clearSelection();
        document.getElementById('fileManagerModal').classList.remove('hidden');
        document.getElementById('fileManagerModal').classList.add('flex');
        loadModalFiles('');
    }

    // Hide File Manager Modal
    function hideFileManagerModal() {
        document.getElementById('fileManagerModal').classList.add('hidden');
        document.getElementById('fileManagerModal').classList.remove('flex');
        fileManagerCallback = null;
        selectedFileData = null;
        clearSelection();
    }

    // Load files for modal
    function loadModalFiles(path) {
        modalCurrentPath = path;
        showModalLoading();

        fetch(`{{ route('admin.file-manager.index') }}?path=${encodeURIComponent(path)}`)
            .then(response => response.text())
            .then(html => {
                // Parse the HTML to extract files data
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const filesGrid = doc.querySelector('.files-grid');

                if (filesGrid) {
                    const modalGrid = document.getElementById('modalFilesGrid');
                    modalGrid.innerHTML = '';

                    // Copy file items to modal
                    const fileItems = filesGrid.querySelectorAll('.file-item');
                    fileItems.forEach(item => {
                        const modalItem = item.cloneNode(true);

                        // Remove action buttons for modal
                        const actions = modalItem.querySelector('.file-actions');
                        if (actions) actions.remove();

                        // Add click handler for file selection
                        modalItem.addEventListener('click', function() {
                            selectModalFile(modalItem);
                        });

                        // Update double-click for folders
                        if (modalItem.dataset.type === 'dir') {
                            modalItem.addEventListener('dblclick', function() {
                                navigateToFolderModal(modalItem.dataset.path);
                            });
                        }

                        modalGrid.appendChild(modalItem);
                    });
                }

                updateModalBreadcrumb(path);
                hideModalLoading();
            })
            .catch(error => {
                hideModalLoading();
                console.error('Error loading files:', error);
            });
    }

    // Select file in modal
    function selectModalFile(fileItem) {
        // Remove previous selection
        document.querySelectorAll('#modalFilesGrid .file-item').forEach(item => {
            item.classList.remove('selected');
        });

        // Select current file
        fileItem.classList.add('selected');

        const fileName = fileItem.dataset.name;
        const filePath = fileItem.dataset.path;
        const fileType = fileItem.dataset.type;

        if (fileType === 'file') {
            selectedFileData = {
                name: fileName,
                path: filePath,
                url: `{{ url('uploads') }}/${filePath}`,
                type: fileType
            };

            showSelectedFileInfo();
        } else {
            selectedFileData = null;
            hideSelectedFileInfo();
        }
    }

    // Show selected file info
    function showSelectedFileInfo() {
        if (!selectedFileData) return;

        const infoPanel = document.getElementById('selectedFileInfo');
        const preview = document.getElementById('selectedFilePreview');
        const name = document.getElementById('selectedFileName');
        const details = document.getElementById('selectedFileDetails');

        name.textContent = selectedFileData.name;
        details.textContent = `URL: ${selectedFileData.url}`;

        // Show preview for images
        const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
        const extension = selectedFileData.name.split('.').pop().toLowerCase();

        if (imageExtensions.includes(extension)) {
            preview.src = selectedFileData.url;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }

        infoPanel.classList.remove('hidden');
    }

    // Hide selected file info
    function hideSelectedFileInfo() {
        document.getElementById('selectedFileInfo').classList.add('hidden');
    }

    // Clear selection
    function clearSelection() {
        selectedFileData = null;
        hideSelectedFileInfo();
        document.querySelectorAll('#modalFilesGrid .file-item').forEach(item => {
            item.classList.remove('selected');
        });
    }

    // Select file and return to editor
    function selectFile() {
        if (selectedFileData && fileManagerCallback) {
            fileManagerCallback(selectedFileData);
            hideFileManagerModal();
        }
    }

    // Navigate to folder in modal
    function navigateToFolderModal(folderPath) {
        loadModalFiles(folderPath);
    }

    // Update breadcrumb in modal
    function updateModalBreadcrumb(currentPath) {
        const breadcrumb = document.getElementById('modalBreadcrumb');
        breadcrumb.innerHTML = `
        <li>
            <a href="#" onclick="navigateToFolderModal('')" class="text-blue-600 hover:text-blue-800 hover:bg-blue-50 px-2 py-1 rounded-md transition-colors flex items-center">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
        </li>
    `;

        if (currentPath) {
            const parts = currentPath.split('/');
            let path = '';

            parts.forEach((part, index) => {
                path += (index > 0 ? '/' : '') + part;
                const isLast = index === parts.length - 1;

                const breadcrumbItem = document.createElement('li');

                if (isLast) {
                    breadcrumbItem.innerHTML = `<span class="text-gray-500">${part}</span>`;
                } else {
                    breadcrumbItem.innerHTML = `<a href="#" onclick="navigateToFolderModal('${path}')" class="text-blue-600 hover:text-blue-800 hover:bg-blue-50 px-2 py-1 rounded-md transition-colors">${part}</a>`;
                }

                breadcrumb.appendChild(breadcrumbItem);
            });
        }
    }

    // File upload in modal
    if (document.getElementById('modalFileInput')) {
        document.getElementById('modalFileInput').addEventListener('change', function(e) {
            handleModalFileUpload(e.target.files);
        });
    }

    function handleModalFileUpload(files) {
        if (files.length === 0) return;

        const formData = new FormData();
        for (let file of files) {
            formData.append('files[]', file);
        }
        formData.append('path', modalCurrentPath);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

        showModalProgress(0);

        fetch('{{ route('admin.file-manager.upload') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                hideModalProgress();

                if (data.success) {
                    refreshModalFiles();
                } else {
                    alert('Upload failed: ' + data.message);
                }
            })
            .catch(error => {
                hideModalProgress();
                alert('Upload failed: ' + error.message);
            });
    }

    // Create folder in modal
    function showCreateFolderModalInside() {
        document.getElementById('createFolderModalInside').classList.remove('hidden');
        document.getElementById('createFolderModalInside').classList.add('flex');
        document.getElementById('folderNameInside').focus();
    }

    function hideCreateFolderModalInside() {
        document.getElementById('createFolderModalInside').classList.add('hidden');
        document.getElementById('createFolderModalInside').classList.remove('flex');
        document.getElementById('folderNameInside').value = '';
    }

    if (document.getElementById('createFolderFormInside')) {
        document.getElementById('createFolderFormInside').addEventListener('submit', function(e) {
            e.preventDefault();
            createFolderInModal();
        });
    }

    function createFolderInModal() {
        const folderName = document.getElementById('folderNameInside').value.trim();
        if (!folderName) return;

        showModalLoading();

        fetch('{{ route('admin.file-manager.create-folder') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    name: folderName,
                    path: modalCurrentPath
                })
            })
            .then(response => response.json())
            .then(data => {
                hideModalLoading();

                if (data.success) {
                    hideCreateFolderModalInside();
                    refreshModalFiles();
                } else {
                    alert('Failed to create folder: ' + data.message);
                }
            })
            .catch(error => {
                hideModalLoading();
                alert('Failed to create folder: ' + error.message);
            });
    }

    // Refresh files in modal
    function refreshModalFiles() {
        loadModalFiles(modalCurrentPath);
    }

    // Modal loading functions
    function showModalLoading() {
        document.getElementById('modalLoadingOverlay').classList.remove('hidden');
        document.getElementById('modalLoadingOverlay').classList.add('flex');
    }

    function hideModalLoading() {
        document.getElementById('modalLoadingOverlay').classList.add('hidden');
        document.getElementById('modalLoadingOverlay').classList.remove('flex');
    }

    function showModalProgress(percent) {
        const progressBar = document.getElementById('modalUploadProgress');
        const progressFill = document.getElementById('modalUploadProgressFill');

        progressBar.classList.remove('hidden');
        progressFill.style.width = percent + '%';
    }

    function hideModalProgress() {
        document.getElementById('modalUploadProgress').classList.add('hidden');
        document.getElementById('modalUploadProgressFill').style.width = '0%';
    }

    // Close modal when clicking outside
    document.getElementById('fileManagerModal').addEventListener('click', function(e) {
        if (e.target === this) {
            hideFileManagerModal();
        }
    });

    document.getElementById('createFolderModalInside').addEventListener('click', function(e) {
        if (e.target === this) {
            hideCreateFolderModalInside();
        }
    });

    // Escape key to close modals
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (!document.getElementById('fileManagerModal').classList.contains('hidden')) {
                hideFileManagerModal();
            }
            if (!document.getElementById('createFolderModalInside').classList.contains('hidden')) {
                hideCreateFolderModalInside();
            }
        }
    });
</script>
