<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\DanhmucTruyenController;
use App\Http\Controllers\TheloaiController;
use App\Http\Controllers\TruyenController;
use App\Http\Controllers\SachController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\NguoiDangTruyenController;
use App\Http\Middleware\CheckUserLogin;

//======================================================================
// CÁC ROUTE CÔNG KHAI (DÀNH CHO KHÁCH)
//======================================================================

Route::get('/', [IndexController::class, 'home']);
Route::get('/danh-muc/{slug}', [IndexController::class, 'danhmuc']);
Route::get('/xem-truyen/{slug}', [IndexController::class, 'xemtruyen']);
Route::get('/xem-chapter/{slugtruyen}/{slug}', [IndexController::class, 'xemchapter']);
Route::get('/the-loai/{slug}', [IndexController::class, 'theloai']);
Route::get('/doc-sach', [IndexController::class, 'docsach']);
Route::get('/tag/{tag}', [IndexController::class, 'tag']);
Route::get('/kytu/{kytu}', [IndexController::class, 'kytu']);
Route::get('/thong-tin-ca-nhan', [IndexController::class, 'showProfile'])->name('profile.show');
Route::get('/chinh-sua-thong-tin', [IndexController::class, 'editProfile'])->name('profile.edit')->middleware('auth:nguoidangtruyen');
Route::put('/cap-nhat-thong-tin', [IndexController::class, 'updateProfile'])->name('profile.update')->middleware('auth:nguoidangtruyen');
// Route tìm kiếm và Ajax
Route::post('/xemsachnhanh', [IndexController::class, 'xemsachnhanh']);
Route::post('/autocomplete-ajax', [IndexController::class, 'autocomplete_ajax']);
Route::post('/tim-kiem', [IndexController::class, 'timkiem']);
Route::post('/timkiem-ajax', [IndexController::class, 'timkiem_ajax']);
Route::post('/tabs-danhmuc', [IndexController::class, 'tab_danhmuc']);

//======================================================================
// ROUTE ĐĂNG NHẬP, ĐĂNG KÝ (DÀNH CHO KHÁCH)
//======================================================================
Route::get('/dang-nhap', [IndexController::class, 'dangnhap'])->name('dang-nhap');
Route::get('/dang-ky', [IndexController::class, 'dangky'])->name('dang-ky');
// SỬA THÀNH POST ĐỂ BẢO MẬT
Route::post('/dang-xuat', [IndexController::class, 'dang_xuat'])->name('dang-xuat');
Route::post('/dangnhap-nguoidangtruyen', [IndexController::class, 'dangnhap_nguoidangtruyen'])->name('dangnhap-nguoidangtruyen');
Route::post('/dangky-nguoidangtruyen', [IndexController::class, 'dangky_nguoidangtruyen'])->name('dangky-nguoidangtruyen');

// Route bình luận (yêu cầu người dùng phải đăng nhập bằng hệ thống của khách)
// SỬA LẠI MIDDLEWARE CHO ĐÚNG
Route::post('/binh-luan', [TruyenController::class, 'storeComment'])->name('comment.store')->middleware('auth:nguoidangtruyen');
Route::put('/binh-luan/{comment_id}', [TruyenController::class, 'updateComment'])->name('comment.update')->middleware('auth:nguoidangtruyen');
Route::delete('/binh-luan/{comment_id}', [TruyenController::class, 'destroyComment'])->name('comment.destroy')->middleware('auth:nguoidangtruyen');
//======================================================================
// CÁC ROUTE DÀNH CHO ADMIN (Được bảo vệ và có tiền tố /admin)
//======================================================================
Route::post('/danh-gia', [TruyenController::class, 'storeRating'])->name('rating.store')->middleware('auth:nguoidangtruyen');
Route::prefix('admin')->group(function () {

    // Auth::routes() sẽ tạo ra các route như /admin/login, /admin/register
    Auth::routes();

    // Các route này sẽ yêu cầu phải đăng nhập admin (dùng guard 'web' mặc định)
    Route::middleware('auth')->group(function () {
        Route::get('/home', [HomeController::class, 'index'])->name('home');

        // Các route quản lý
        Route::resource('/danhmuc', DanhmucTruyenController::class);
        Route::resource('/truyen', TruyenController::class);
        Route::resource('/sach', SachController::class);
        Route::resource('/chapter', ChapterController::class);
        Route::resource('/theloai', TheloaiController::class);
        Route::resource('/nguoidangtruyen', NguoiDangTruyenController::class);
    });
});
// SỬA ROUTE HIỆN TẠI (hoặc tạo mới nếu muốn giữ route cũ)
Route::get('/doc-sach', [IndexController::class, 'danhSachSach'])->name('sach.index'); // Route để xem danh sách sách

// THÊM ROUTE MỚI ĐỂ XEM CHI TIẾT SÁCH (ĐỌC SÁCH)
Route::get('/doc-sach/{slug_sach}', [IndexController::class, 'xemSach'])->name('sach.show');
// Middleware CheckUserLogin của bạn
Route::middleware([CheckUserLogin::class])->group(function () {
    // ...
});


// ... (các route khác)

// Nhóm các route cần đăng nhập (guard 'nguoidangtruyen')
Route::middleware(['auth:nguoidangtruyen'])->group(function () {

    // ... (Các route khác cần đăng nhập như profile.update...)

    // Route cho chức năng Theo dõi
    Route::post('/truyen/follow', [IndexController::class, 'followTruyen'])->name('truyen.follow');
    Route::post('/truyen/unfollow', [IndexController::class, 'unfollowTruyen'])->name('truyen.unfollow');
    Route::delete('/notifications/{notification}', [IndexController::class, 'deleteNotification'])->name('notifications.delete');
    Route::get('/notifications/unread', [IndexController::class, 'getUnreadNotifications'])->name('notifications.unread');
    Route::post('/notifications/{notification}/read', [IndexController::class, 'markNotificationAsRead'])->name('notifications.markAsRead');
    Route::post('/notifications/mark-all-read', [IndexController::class, 'markAllNotificationsAsRead'])->name('notifications.markAllRead');
    Route::post('/reading-progress/update', [IndexController::class, 'updateReadingProgress'])->name('reading.progress.update');
});
Route::get('/ung-ho', [IndexController::class, 'showSupportPage'])->name('support.show');
// ĐÃ XÓA DẤU } THỪA Ở ĐÂY
Route::get('/gop-y', [IndexController::class, 'showFeedbackForm'])->name('feedback.show'); // <-- KIỂM TRA DÒNG NÀY
Route::post('/gop-y', [IndexController::class, 'storeFeedback'])->name('feedback.store');
Route::get('/tim-kiem-nang-cao', [IndexController::class, 'showAdvancedSearch'])->name('advanced.search');
