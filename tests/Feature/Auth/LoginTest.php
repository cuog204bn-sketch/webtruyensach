<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\NguoiDangTruyen; // Sử dụng Model của bạn
use Illuminate\Support\Facades\Hash;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function mot_nguoi_dung_da_dang_ky_co_the_dang_nhap()
    {
        // 1. Tạo một người dùng giả trong database
        $user = NguoiDangTruyen::create([
            'fullname' => 'Login User',
            'username' => 'loginuser',
            'sodienthoai' => '0987654321',
            'email' => 'login@example.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Giả lập gửi form đăng nhập với thông tin chính xác
        $response = $this->post(route('dangnhap-nguoidangtruyen'), [
            'username' => 'loginuser',
            'password' => 'password',
        ]);

        // 3. Kiểm tra kết quả
        // Kiểm tra xem session đăng nhập đã được tạo thành công chưa
        $response->assertSessionHas('dangnhap_nguoidangtruyen', true);
        $response->assertSessionHas('username', 'loginuser');

        // Kiểm tra chuyển hướng và thông báo thành công
        $response->assertRedirect();
        $response->assertSessionHas('status', 'Đăng nhập thành công');
    }

    /** @test */
    public function dang_nhap_that_bai_voi_mat_khau_sai()
    {
        // 1. Tạo người dùng giả
        $user = NguoiDangTruyen::create([
            'username' => 'loginuser',
            'password' => Hash::make('password'),
            // ... các trường khác
        ]);

        // 2. Gửi form với mật khẩu sai
        $response = $this->post(route('dangnhap-nguoidangtruyen'), [
            'username' => 'loginuser',
            'password' => 'wrongpassword',
        ]);

        // 3. Kiểm tra kết quả
        // Kiểm tra session đăng nhập không được tạo
        $this->assertFalse(session()->has('dangnhap_nguoidangtruyen'));

        // Kiểm tra thông báo thất bại
        $response->assertSessionHas('status', 'Đăng nhập không thành công');
    }
}
