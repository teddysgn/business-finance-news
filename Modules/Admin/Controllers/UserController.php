<?php

namespace Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Modules\Admin\Models\User;
use Carbon\Carbon;

class UserController extends MasterAdminController
{
    public function __construct()
    {
        // Apply permission middleware to all methods
        $this->middleware('permission:user.view')->only(['index', 'show']);
        $this->middleware('permission:user.create')->only(['create', 'store']);
        $this->middleware('permission:user.edit')->only(['edit', 'update']);
        $this->middleware('permission:user.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getUsersData($request);
        }
        // Lấy thống kê cơ bản - chỉ user thường, không phải admin
        $stats = $this->getUserStats();
        return view('Admin::user.index', compact('stats'));
    }

    private function getUsersData(Request $request)
    {
        // Chỉ lấy user thường - loại trừ admin accounts
        $query = User::regularUsers();

        // Tìm kiếm
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Lọc theo trạng thái (chỉ 2 trạng thái: hoạt động và bị cấm)
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'active':
                    $query->active();
                    break;
                case 'banned':
                    $query->banned();
                    break;
            }
        }

        // Lọc theo thời gian
        if ($request->filled('date_filter')) {
            $now = Carbon::now();
            switch ($request->date_filter) {
                case 'today':
                    $query->whereDate('created_at', $now->toDateString());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [$now->startOfWeek(), $now->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', $now->month)
                        ->whereYear('created_at', $now->year);
                    break;
                case 'year':
                    $query->whereYear('created_at', $now->year);
                    break;
            }
        }

        // Sắp xếp
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);

        // Phân trang
        $perPage = $request->get('per_page', 10);
        $users = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $users->items(),
            'pagination' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem()
            ]
        ]);
    }

    private function getUserStats()
    {
        // Chỉ thống kê user thường, loại trừ admin
        $totalUsers = User::regularUsers()->count();
        $activeUsers = User::regularUsers()->active()->count();
        $newUsersToday = User::regularUsers()->whereDate('created_at', Carbon::today())->count();
        $bannedUsers = User::regularUsers()->banned()->count();

        return [
            'total' => $totalUsers,
            'active' => $activeUsers,
            'new_today' => $newUsersToday,
            'banned' => $bannedUsers
        ];
    }

    public function create()
    {
        return view('Admin::user.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:user,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6',
            'username' => 'nullable|string|max:150|unique:user,username',
            'is_active' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Đặt trạng thái dựa trên is_active
            $verified = $request->is_active ? 1 : 2;
            $isShow = $request->is_active ? 1 : 0;

            $user = User::create([
                'username' => $request->username ?? '',
                'password' => Hash::make($request->password),
                'email' => $request->email,
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'verified' => $verified,
                'is_show' => $isShow,
                'is_admin' => 0, // Mặc định là user thường
                // Các trường mặc định
                'session' => '',
                'date_login' => 0,
                'first_name' => '',
                'last_name' => '',
                'area' => '',
                'country' => '',
                'province' => '',
                'district' => '',
                'ward' => '',
                'address' => '',
                'user_code' => '',
                'show_order' => 0,
                'is_focus' => 0,
                'pass_reset' => '',
                'email_change' => '',
                'token_login' => '',
                'token_device' => '',
                'admin_id' => 0,
                'admin_full_name' => '',
                'remember_token' => ''
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tạo user thành công',
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = User::findOrFail($id);

            // Kiểm tra xem có phải admin không
            if ($user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xem thông tin admin từ đây'
                ], 403);
            }

            // Lấy thống kê của user
            $userStats = [
                'comments' => $user->comments()->count(),
                'likes' => 0,
                'shares' => 0
            ];

            return response()->json([
                'success' => true,
                'data' => $user,
                'stats' => $userStats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy user'
            ], 404);
        }
    }

    public function edit($id)
    {
        try {
            $user = User::findOrFail($id);

            // Kiểm tra xem có phải admin không
            if ($user->is_admin) {
                return redirect()->back()->with('error', 'Không thể chỉnh sửa admin từ đây');
            }

            return view('Admin::user.edit', compact('user'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Không tìm thấy user');
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:user,email,' . $id,
            'phone' => 'required|string|max:20',
            'username' => 'nullable|string|max:150|unique:user,username,' . $id,
            'password' => 'nullable|string|min:6',
            'is_active' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::findOrFail($id);

            // Kiểm tra xem có phải admin không
            if ($user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể chỉnh sửa admin từ đây'
                ], 403);
            }

            // Đặt trạng thái dựa trên is_active
            $verified = $request->is_active ? 1 : 2;
            $isShow = $request->is_active ? 1 : 0;

            $updateData = [
                'username' => $request->username ?? '',
                'email' => $request->email,
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'verified' => $verified,
                'is_show' => $isShow,
            ];

            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }

            $user->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật user thành công',
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);

            // Kiểm tra xem có phải admin không
            if ($user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xóa admin từ đây'
                ], 403);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Xóa user thành công'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            // Kiểm tra xem có phải admin không
            if ($user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể thay đổi trạng thái admin từ đây'
                ], 403);
            }

            // Chuyển đổi trạng thái
            $isActive = $request->is_active;
            $verified = $isActive ? 1 : 2;
            $isShow = $isActive ? 1 : 0;

            $user->update([
                'verified' => $verified,
                'is_show' => $isShow
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật trạng thái thành công'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    public function export(Request $request)
    {
        try {
            // Chỉ xuất user thường, loại trừ admin
            $query = User::regularUsers();

            // Áp dụng các bộ lọc tương tự như trong getUsersData
            if ($request->filled('search')) {
                $query->search($request->search);
            }

            $users = $query->get();

            $filename = 'users_export_' . date('Y-m-d_H-i-s') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function () use ($users) {
                $file = fopen('php://output', 'w');

                // UTF-8 BOM
                fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

                // Header
                fputcsv($file, [
                    'ID',
                    'Họ tên',
                    'Email',
                    'Số điện thoại',
                    'Username',
                    'Trạng thái',
                    'Ngày tạo'
                ]);

                // Data
                foreach ($users as $user) {
                    $status = '';
                    if ($user->verified == 1 && $user->is_show == 1) {
                        $status = 'Hoạt động';
                    } else {
                        $status = 'Bị cấm';
                    }

                    fputcsv($file, [
                        $user->id,
                        $user->full_name,
                        $user->email,
                        $user->phone,
                        $user->username,
                        $status,
                        $user->created_at->format('d/m/Y H:i:s')
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xuất file: ' . $e->getMessage()
            ], 500);
        }
    }
}
