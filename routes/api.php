<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController; // Import Controller của bạn

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Tại đây bạn có thể đăng ký các route API cho ứng dụng của mình. Các route
| này được RouteServiceProvider tải trong một nhóm được gán
| middleware "api". Hãy tận hưởng việc xây dựng API của bạn!
|
*/

// Route mặc định của Laravel (giữ hoặc xóa tùy ý)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// === CÁC ROUTE API MỚI ĐỂ KIỂM THỬ NGUOIDANGTRUYEN ===

// Route API để đăng ký 'nguoidangtruyen'
// URL sẽ là: http://your-domain.com/api/register-nguoidangtruyen
Route::post('/register-nguoidangtruyen', [IndexController::class, 'apiRegisterNguoiDangTruyen']);

// Route API để đăng nhập 'nguoidangtruyen'
// URL sẽ là: http://your-domain.com/api/login-nguoidangtruyen
Route::post('/login-nguoidangtruyen', [IndexController::class, 'apiLoginNguoiDangTruyen']);
// routes/api.php

// Route để LẤY thông tin profile (TẠM BỎ MIDDLEWARE ĐỂ TEST)
Route::middleware('auth:sanctum')->get('/profile', [IndexController::class, 'apiShowProfile']);
Route::middleware('auth:sanctum')->put('/profile', [IndexController::class, 'apiUpdateProfile']);
Route::middleware('auth:sanctum')->post('/logout-nguoidangtruyen', [IndexController::class, 'apiLogoutNguoiDangTruyen']);
