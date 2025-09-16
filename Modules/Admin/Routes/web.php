<?php

use Illuminate\Support\Facades\App;
use Modules\Admin\Controllers\AdminController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Modules\Admin\Controllers\CategoryController;
use Modules\User\Middleware\CheckRole;
use Modules\Admin\Controllers\NewsController;
use Modules\User\Controllers\AuthController;
use Modules\Admin\Controllers\UserController;
use Modules\Admin\Controllers\PermissionController;
use Modules\Admin\Controllers\FileManagerController;
use Modules\Admin\Controllers\CommentController;
use App\Http\Controllers\Modules\Admin\Controllers\TagController;
use Modules\Admin\Controllers\VideoController;
use Modules\Admin\Controllers\EmailTemplateController;
use Modules\Admin\Controllers\NewsEmailController;

$namespace = 'Modules\\Admin\\Controllers';

// Public admin routes (no auth required)
Route::middleware('web')->prefix('admin')->group(function () {
    // Auth routes

});

// Protected admin routes (require auth and admin role)
Route::middleware(['web', 'auth'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/trang-chu', [AdminController::class, 'index'])->name('admin.dashboard')->middleware('permission:dashboard.view');

    // News management - Quản lý tin tức
    Route::prefix('tin-tuc')->middleware('permission:news.view')->group(function () {
        Route::get('/', [NewsController::class, 'index'])->name('admin.news.index');
        Route::get('/tao-moi', [NewsController::class, 'create'])->name('admin.news.create')->middleware('permission:news.create');
        Route::post('/luu-tin', [NewsController::class, 'store'])->name('admin.news.store')->middleware('permission:news.create');
        Route::get('/chinh-sua/{id}', [NewsController::class, 'edit'])->name('admin.news.edit')->middleware('permission:news.edit');
        Route::put('/cap-nhat/{id}', [NewsController::class, 'update'])->name('admin.news.update')->middleware('permission:news.edit');
        Route::delete('/xoa/{id}', [NewsController::class, 'destroy'])->name('admin.news.destroy')->middleware('permission:news.delete');
        Route::post('/xoa-hang-loat', [NewsController::class, 'bulkDestroy'])->name('admin.news.bulk-destroy')->middleware('permission:news.bulk_delete');
        Route::post('/noi-bat-hang-loat', [NewsController::class, 'bulkFeature'])->name('admin.news.bulk-feature')->middleware('permission:news.toggle_featured');
        Route::get('/cau-hinh', [NewsController::class, 'config'])->name('admin.news.config')->middleware('permission:news.config');
        Route::post('/luu-cau-hinh', [NewsController::class, 'configSave'])->name('admin.news.config.save')->middleware('permission:news.config');
    });

    // Category management - Quản lý danh mục
    Route::prefix('danh-muc')->middleware('permission:category.view')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('admin.category.index');
        Route::get('/tao-moi', [CategoryController::class, 'create'])->name('admin.category.create')->middleware('permission:category.create');
        Route::post('/luu-danh-muc', [CategoryController::class, 'store'])->name('admin.category.store')->middleware('permission:category.create');
        Route::get('/chinh-sua/{id}', [CategoryController::class, 'edit'])->name('admin.category.edit')->middleware('permission:category.edit');
        Route::put('/cap-nhat/{id}', [CategoryController::class, 'update'])->name('admin.category.update')->middleware('permission:category.edit');
        Route::delete('/xoa/{id}', [CategoryController::class, 'destroy'])->name('admin.category.destroy')->middleware('permission:category.delete');
        Route::post('/xoa-hang-loat', [CategoryController::class, 'bulkDestroy'])->name('admin.category.bulk-destroy')->middleware('permission:category.bulk_delete');
    });

    // Tags management - Quản lý thẻ tag
    Route::prefix('the-tag')->middleware('permission:tags.view')->group(function () {
        Route::get('/', [TagController::class, 'index'])->name('admin.tags.index');
        Route::post('/luu-tag', [TagController::class, 'store'])->name('admin.tags.store')->middleware('permission:tags.create');
        Route::put('/cap-nhat/{id}', [TagController::class, 'update'])->name('admin.tags.update')->middleware('permission:tags.edit');
        Route::delete('/xoa/{id}', [TagController::class, 'destroy'])->name('admin.tags.destroy')->middleware('permission:tags.delete');
        Route::post('/doi-trang-thai/{id}', [TagController::class, 'toggleStatus'])->name('admin.tags.toggle-status')->middleware('permission:tags.toggle_status');
        Route::get('/tim-kiem', [TagController::class, 'search'])->name('admin.tags.search')->middleware('permission:tags.search');
        Route::get('/pho-bien', [TagController::class, 'popular'])->name('admin.tags.popular')->middleware('permission:tags.popular');
    });

    // File Manager - Quản lý tệp tin
    Route::prefix('quan-ly-tep')->middleware('permission:file_manager.view')->group(function () {
        Route::get('/', [FileManagerController::class, 'index'])->name('admin.file-manager.index');
        Route::get('/thong-tin-tep', [FileManagerController::class, 'getFileInfo'])->name('admin.file-manager.file-info');

        // Upload files - requires upload permission
        Route::post('/tai-len', [FileManagerController::class, 'upload'])
            ->name('admin.file-manager.upload')
            ->middleware('permission:file_manager.upload');

        // Create folder - requires create_folder permission
        Route::post('/tao-thu-muc', [FileManagerController::class, 'createFolder'])
            ->name('admin.file-manager.create-folder')
            ->middleware('permission:file_manager.create_folder');

        // Delete file/folder - requires delete permission
        Route::delete('/xoa', [FileManagerController::class, 'delete'])
            ->name('admin.file-manager.delete')
            ->middleware('permission:file_manager.delete');

        // Rename file/folder - requires rename permission
        Route::put('/doi-ten', [FileManagerController::class, 'rename'])
            ->name('admin.file-manager.rename')
            ->middleware('permission:file_manager.rename');
    });

    // Comment Management - Quản lý bình luận
    Route::prefix('binh-luan')->middleware('permission:comment.view')->group(function () {
        Route::get('/', [CommentController::class, 'index'])->name('admin.comments.index');
        Route::get('/tu-dong-kiem-duyet', [\Modules\Admin\Controllers\CommentController::class, 'getAutoModeration'])->name('admin.comments.get-auto-moderation');
        Route::get('/{id}', [CommentController::class, 'show'])->name('admin.comments.show');
        Route::post('/{id}/phe-duyet', [CommentController::class, 'approve'])->name('admin.comments.approve')->middleware('permission:comment.approve');
        Route::post('/{id}/tu-choi', [CommentController::class, 'reject'])->name('admin.comments.reject')->middleware('permission:comment.reject');
        Route::post('/{id}/spam', [CommentController::class, 'markAsSpam'])->name('admin.comments.spam')->middleware('permission:comment.spam');
        Route::delete('/{id}', [CommentController::class, 'destroy'])->name('admin.comments.delete')->middleware('permission:comment.delete');
        Route::post('/phe-duyet-hang-loat', [CommentController::class, 'bulkApprove'])->name('admin.comments.bulk-approve')->middleware('permission:comment.bulk_approve');
        Route::post('/tu-choi-hang-loat', [CommentController::class, 'bulkReject'])->name('admin.comments.bulk-reject')->middleware('permission:comment.bulk_reject');
        Route::delete('/xoa-hang-loat', [CommentController::class, 'bulkDelete'])->name('admin.comments.bulk-delete')->middleware('permission:comment.bulk_delete');
        Route::get('/xuat-file', [CommentController::class, 'export'])->name('admin.comments.export')->middleware('permission:comment.export');
        Route::post('/tu-dong-kiem-duyet', [CommentController::class, 'toggleAutoModeration'])->name('admin.comments.auto-moderation')->middleware('permission:comment.auto_moderation');

        // Sensitive Words Management - Quản lý từ khóa nhạy cảm
    });
    Route::prefix('tu-khoa-nhay-cam')->middleware('permission:sensitive_words.view')->group(function () {
        Route::get('/', [CommentController::class, 'sensitiveWordsIndex'])->name('admin.sensitive-words.standalone');
        Route::get('/danh-sach', [CommentController::class, 'getSensitiveWords'])->name('admin.sensitive-words.index');
        Route::get('/trang', [CommentController::class, 'sensitiveWordsPage'])->name('admin.sensitive-words.page');
        Route::get('/{id}', [CommentController::class, 'getSensitiveWord'])->name('admin.sensitive-words.show');
        Route::post('/', [CommentController::class, 'storeSensitiveWord'])->name('admin.sensitive-words.store')->middleware('permission:sensitive_words.create');
        Route::put('/{id}', [CommentController::class, 'updateSensitiveWord'])->name('admin.sensitive-words.update')->middleware('permission:sensitive_words.edit');
        Route::delete('/{id}', [CommentController::class, 'deleteSensitiveWord'])->name('admin.sensitive-words.delete')->middleware('permission:sensitive_words.delete');
        Route::post('/{id}/doi-trang-thai', [CommentController::class, 'toggleSensitiveWordStatus'])->name('admin.sensitive-words.toggle-status')->middleware('permission:sensitive_words.toggle_status');
        Route::delete('/xoa-hang-loat', [CommentController::class, 'bulkDeleteSensitiveWords'])->name('admin.sensitive-words.bulk-delete')->middleware('permission:sensitive_words.bulk_delete');
        Route::post('/import', [CommentController::class, 'importSensitiveWords'])->name('admin.sensitive-words.import')->middleware('permission:sensitive_words.import');
    });

    // Standalone Sensitive Words Management - Trang riêng quản lý từ khóa nhạy cảm

    // Other admin pages - Các trang admin khác
    Route::get('/cau-hinh', [AdminController::class, 'config'])->name('admin.config')->middleware('permission:config.view');
    Route::post('/luu-cau-hinh', [AdminController::class, 'configSave'])->name('admin.config.save')->middleware('permission:config.edit');
    Route::post('/kiem-tra-ket-noi-smtp', [AdminController::class, 'testSmtpConnection'])->name('admin.config.test-connection')->middleware('permission:config.test_smtp');
    Route::post('/gui-email-thu', [AdminController::class, 'testEmail'])->name('admin.config.test-email')->middleware('permission:config.test_email');
    Route::get('/banner', [AdminController::class, 'banner'])->name('admin.banner.index')->middleware('permission:banner.view');
    Route::get('/nhom-banner', [AdminController::class, 'bannerGroup'])->name('admin.banner.group')->middleware('permission:banner.group');
    Route::get('/bieu-do', [AdminController::class, 'chart'])->name('admin.chart')->middleware('permission:chart.view');
    Route::get('/video', [VideoController::class, 'index'])->name('admin.video')->middleware('permission:video.view');

    // User Management - Quản lý người dùng
    Route::prefix('nguoi-dung')->middleware('permission:user.view')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/xuat-file', [UserController::class, 'export'])->name('admin.users.export')->middleware('permission:user.export');
        Route::post('/', [UserController::class, 'store'])->name('admin.users.store')->middleware('permission:user.create');
        Route::get('/{id}', [UserController::class, 'show'])->name('admin.users.show');
        Route::put('/{id}', [UserController::class, 'update'])->name('admin.users.update')->middleware('permission:user.edit');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy')->middleware('permission:user.delete');
        Route::post('/{id}/trang-thai', [UserController::class, 'updateStatus'])->name('admin.users.status')->middleware('permission:user.update_status');
    });

    Route::get('/user', [AdminController::class, 'user'])->name('admin.user')->middleware('permission:user.view');

    // Admin User Management - Quản lý tài khoản admin
    Route::prefix('quan-tri-vien')->middleware('permission:user_admin.view')->group(function () {
        Route::get('/', [AdminController::class, 'userAdminIndex'])->name('admin.user-admin.index');
        Route::get('/tao-moi', [AdminController::class, 'userAdminCreate'])->name('admin.user-admin.create')->middleware('permission:user_admin.create');
        Route::post('/luu-admin', [AdminController::class, 'userAdminStore'])->name('admin.user-admin.store')->middleware('permission:user_admin.create');
        Route::get('/xem/{id}', [AdminController::class, 'userAdminShow'])->name('admin.user-admin.show');
        Route::get('/chinh-sua/{id}', [AdminController::class, 'userAdminEdit'])->name('admin.user-admin.edit')->middleware('permission:user_admin.edit');
        Route::put('/cap-nhat/{id}', [AdminController::class, 'userAdminUpdate'])->name('admin.user-admin.update')->middleware('permission:user_admin.edit');
        Route::delete('/xoa/{id}', [AdminController::class, 'userAdminDelete'])->name('admin.user-admin.delete')->middleware('permission:user_admin.delete');
        Route::post('/doi-trang-thai/{id}', [AdminController::class, 'userAdminToggleStatus'])->name('admin.user-admin.toggle-status')->middleware('permission:user_admin.toggle_status');
    });

    // Permission Management (Super Admin only) - Quản lý quyền hạn
    Route::prefix('phan-quyen')->middleware('permission:permissions.view')->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('admin.permissions.index');
        Route::post('/gan-quyen', [PermissionController::class, 'assign'])->name('admin.permissions.assign')->middleware('permission:permissions.assign');
        Route::get('/nguoi-dung/{id}', [PermissionController::class, 'getUserPermissions'])->name('admin.permissions.user');
        Route::post('/vai-tro', [PermissionController::class, 'createRole'])->name('admin.permissions.role.create')->middleware('permission:permissions.create');
        Route::put('/cap-nhat-vai-tro/{id}', [PermissionController::class, 'updateRole'])->name('admin.permissions.role.update')->middleware('permission:permissions.edit');
    });

    // Test permissions page - Trang test quyền hạn
    Route::get('/kiem-tra-quyen', function () {
        return view('Admin::test-permissions');
    })->name('admin.test-permissions');

    Route::post('/dang-xuat', [AdminController::class, 'logout'])->name('admin.logout');

    // Video Management Routes - Quản lý video
    Route::prefix('video')->name('admin.videos.')->middleware('permission:video.view')->group(function () {
        Route::get('/', [VideoController::class, 'index'])->name('index');
        Route::get('/tao-moi', [VideoController::class, 'create'])->name('create')->middleware('permission:video.create');
        Route::post('/', [VideoController::class, 'store'])->name('store')->middleware('permission:video.create');
        Route::get('/{id}/chinh-sua', [VideoController::class, 'edit'])->name('edit')->middleware('permission:video.edit');
        Route::put('/{id}', [VideoController::class, 'update'])->name('update')->middleware('permission:video.edit');
        Route::delete('/{id}', [VideoController::class, 'destroy'])->name('destroy')->middleware('permission:video.delete');
        Route::post('/{id}/doi-trang-thai', [VideoController::class, 'toggleStatus'])->name('toggle-status')->middleware('permission:video.toggle_status');
        Route::post('/{id}/noi-bat', [VideoController::class, 'toggleFeatured'])->name('toggle-featured')->middleware('permission:video.toggle_featured');
    });

    // Email Template Management Routes - Quản lý template email
    Route::prefix('template-email')->name('admin.email-template.')->middleware('permission:email_template.view')->group(function () {
        Route::get('/', [EmailTemplateController::class, 'index'])->name('index');
        Route::get('/xem-truoc/{id}', [EmailTemplateController::class, 'preview'])->name('preview')->middleware('permission:email_template.preview');

        // Create template - requires create permission
        Route::get('/tao-moi', [EmailTemplateController::class, 'create'])->name('create')->middleware('permission:email_template.create');
        Route::post('/luu-template', [EmailTemplateController::class, 'store'])->name('store')->middleware('permission:email_template.create');

        // Edit template - requires edit permission
        Route::get('/chinh-sua/{id}', [EmailTemplateController::class, 'edit'])->name('edit')->middleware('permission:email_template.edit');
        Route::put('/cap-nhat/{id}', [EmailTemplateController::class, 'update'])->name('update')->middleware('permission:email_template.edit');
        Route::post('/doi-trang-thai/{id}', [EmailTemplateController::class, 'toggleStatus'])->name('toggle-status')->middleware('permission:email_template.toggle_status');

        // Delete template - requires delete permission
        Route::delete('/xoa/{id}', [EmailTemplateController::class, 'destroy'])->name('destroy')->middleware('permission:email_template.delete');
    });

    // Routes cho Gửi Email Tin Tức
    Route::prefix('gui-email-tin-tuc')->middleware('permission:news_email.view')->group(function () {
        Route::get('/', [NewsEmailController::class, 'index'])->name('admin.news-email.index');
        Route::get('/api/tin-tuc-select2', [NewsEmailController::class, 'getNewsForSelect2'])->name('admin.news-email.news-select2');
        Route::get('/lich-su', [NewsEmailController::class, 'history'])->name('admin.news-email.history')->middleware('permission:news_email.history');
        Route::get('/huy-dang-ky', [NewsEmailController::class, 'unsubscribe'])->name('admin.news-email.unsubscribe')->middleware('permission:news_email.unsubscribe');

        // Send email - requires send permission
        Route::post('/gui-email', [NewsEmailController::class, 'sendNewsEmail'])->name('admin.news-email.send')->middleware('permission:news_email.send');
        Route::get('/test-queue', [NewsEmailController::class, 'testQueue'])->name('admin.news-email.test-queue');
    });

    // Dashboard statistics API for Chart.js
    Route::get('/dashboard-stats', [AdminController::class, 'dashboardStats'])->name('admin.dashboard.stats')->middleware('permission:dashboard.view');
});

// Friendly link handling
Route::group(['module' => 'Admin', 'namespace' => $namespace, 'middleware' => 'web'], function () {
    $friendly_link = DB::table('friendly_link')
        ->where('friendly_link', Str::afterLast(Request()->path(), '/'))
        ->first();
    App::setLocale($friendly_link->lang ?? 'vi');
});

// Routes chung không cần auth
