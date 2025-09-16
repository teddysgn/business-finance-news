<?php

namespace Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Modules\User\Models\User;
use Illuminate\Support\Facades\DB;

class PermissionController extends MasterAdminController
{
    /**
     * Display permissions management page
     */
    public function index()
    {
        $permissions = Permission::all();
        $roles = Role::with('users')->get();
        $adminUsers = User::where('email', 'LIKE', '%admin%')
            ->orWhere('id', 1)
            ->with('roles', 'permissions')
            ->get();

        // Ensure super_admin role has all permissions
        $superAdminRole = Role::where('name', 'super_admin')->first();
        if ($superAdminRole) {
            $superAdminRole->givePermissionTo($permissions);
        }

        $groupedPermissions = $permissions->groupBy(function ($permission) {
            return explode('.', $permission->name)[0];
        });

        $moduleDisplayNames = [
            'dashboard' => 'Dashboard',
            'news' => 'Tin tức',
            'banner' => 'Banner',
            'category' => 'Danh mục',
            'video' => 'Video',
            'user' => 'Người dùng',
            'user_admin' => 'Quản lý Admin',
            'comment' => 'Bình luận',
            'sensitive_words' => 'Từ khóa nhạy cảm',
            'chart' => 'Thống kê',
            'config' => 'Cấu hình',
            'permissions' => 'Phân quyền',
            'file_manager' => 'Quản lý tệp tin',
            'email_template' => 'Template Email',
            'news_email' => 'Gửi Email Tin tức',
            'tags' => 'Thẻ Tag',
        ];

        $actionDisplayNames = [
            'view' => 'Xem',
            'create' => 'Tạo mới',
            'edit' => 'Chỉnh sửa',
            'delete' => 'Xóa',
            'config' => 'Cấu hình',
            'group' => 'Nhóm',
            'toggle_status' => 'Thay đổi trạng thái',
            'assign' => 'Phân quyền',
            'bulk_delete' => 'Xóa hàng loạt',
            'toggle_featured' => 'Đánh dấu nổi bật',
            'export' => 'Xuất file',
            'update_status' => 'Cập nhật trạng thái',
            'approve' => 'Phê duyệt',
            'reject' => 'Từ chối',
            'spam' => 'Đánh dấu spam',
            'bulk_approve' => 'Phê duyệt hàng loạt',
            'bulk_reject' => 'Từ chối hàng loạt',
            'auto_moderation' => 'Tự động kiểm duyệt',
            'import' => 'Import',
            'test_smtp' => 'Test SMTP',
            'test_email' => 'Test Email',
            'upload' => 'Tải lên',
            'create_folder' => 'Tạo thư mục',
            'rename' => 'Đổi tên',
            'preview' => 'Xem trước',
            'send' => 'Gửi',
            'history' => 'Lịch sử',
            'unsubscribe' => 'Hủy đăng ký',
            'search' => 'Tìm kiếm',
            'popular' => 'Phổ biến',
        ];

        return view('Admin::permissions.index', compact(
            'permissions',
            'roles',
            'adminUsers',
            'groupedPermissions',
            'moduleDisplayNames',
            'actionDisplayNames'
        ));
    }

    /**
     * Assign permissions to user
     */
    public function assign(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:user,id',
            'role' => 'nullable|exists:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        try {
            DB::beginTransaction();

            $user = User::findOrFail($request->user_id);

            // Prevent modifying super admin
            if ($user->id === 1) {
                return redirect()->back()->with('error', 'Không thể thay đổi quyền của Super Admin!');
            }

            // Remove all current roles and permissions
            $user->syncRoles([]);
            $user->syncPermissions([]);

            // Assign role if selected
            if ($request->filled('role')) {
                $user->assignRole($request->role);
            }

            // Assign individual permissions if selected
            if ($request->filled('permissions')) {
                $user->givePermissionTo($request->permissions);
            }

            DB::commit();

            return redirect()->route('admin.permissions.index')
                ->with('success', 'Phân quyền thành công cho ' . $user->full_name);
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Get user permissions (AJAX)
     */
    public function getUserPermissions($userId)
    {
        $user = User::with('roles', 'permissions')->findOrFail($userId);

        return response()->json([
            'roles' => $user->roles->pluck('name'),
            'permissions' => $user->getAllPermissions()->pluck('name')
        ]);
    }

    /**
     * Create new role
     */
    public function createRole(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        try {
            $role = Role::create([
                'name' => $request->name,
                'guard_name' => 'web'
            ]);

            if ($request->filled('permissions')) {
                $role->givePermissionTo($request->permissions);
            }

            return redirect()->route('admin.permissions.index')
                ->with('success', 'Tạo vai trò mới thành công!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Update role permissions
     */
    public function updateRole(Request $request, $roleId)
    {
        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        try {
            $role = Role::findOrFail($roleId);

            // Prevent modifying super_admin role
            if ($role->name === 'super_admin') {
                return redirect()->back()->with('error', 'Không thể thay đổi quyền của Super Admin!');
            }

            $role->syncPermissions($request->permissions ?? []);

            return redirect()->route('admin.permissions.index')
                ->with('success', 'Cập nhật quyền cho vai trò thành công!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}
