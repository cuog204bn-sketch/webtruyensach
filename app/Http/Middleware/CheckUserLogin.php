<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session; // Thêm dòng này

class CheckUserLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra xem session 'dangnhap_nguoidangtruyen' có tồn tại không
        if (!Session::get('dangnhap_nguoidangtruyen')) {
            // Nếu không tồn tại (chưa đăng nhập), chuyển hướng về trang đăng nhập
            // Kèm theo một thông báo để người dùng biết
            return redirect()->route('dang-nhap')->with('status', 'Bạn cần đăng nhập để xem được nội dung này!');
        }

        // Nếu đã đăng nhập, cho phép đi tiếp
        return $next($request);
    }
}
