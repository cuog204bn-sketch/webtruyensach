<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NguoiDangTruyen; // Sử dụng Model người dùng của bạn
use App\Models\TruyenModels;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ApiController extends Controller
{
    // Hàm lấy danh sách truyện cũ của bạn
    public function index()
    {
        $danh_sach_truyen = TruyenModels::where('kichhoat', 0)
            ->orderBy('created_at', 'DESC')
            ->take(10)
            ->get(['tentruyen', 'slugtruyen']);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách truyện thành công!',
            'data'    => $danh_sach_truyen
        ]);
    }

    // ==========================================================
    // ✨ DÁN ĐOẠN MÃ LOGIN VÀO ĐÂY ✨
    // ==========================================================
    public function login(Request $request)
    {
        // 1. Validate dữ liệu đầu vào
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // 2. Tìm người dùng bằng username
        $user = NguoiDangTruyen::where('username', $request->username)->first();

        // 3. Kiểm tra người dùng và mật khẩu
        if (! $user || ! Hash::check($request->password, $user->password)) {
            // Nếu sai, trả về lỗi 401 (Unauthorized)
            return response()->json([
                'success' => false,
                'message' => 'Tên đăng nhập hoặc mật khẩu không chính xác.',
            ], 401);
        }

        // 4. Nếu đúng, tạo token và trả về kết quả thành công
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Đăng nhập thành công!',
            'user'    => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
            ],
            'token'   => $token
        ]);
    }
}
