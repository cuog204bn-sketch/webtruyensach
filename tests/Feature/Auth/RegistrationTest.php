<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\NguoiDangTruyen; // Sử dụng Model của bạn

class RegistrationTest extends TestCase
{
    use RefreshDatabase; // Tự động làm mới database sau mỗi lần test

    /** @test */
    public function mot_nguoi_dung_co_the_dang_ky_thanh_cong()
    {
        // 1. Chuẩn bị dữ liệu giả để điền vào form
        $userData = [
            'fullname' => 'Test User',
            'username' => 'testuser',
            'sodienthoai' => '0123456789',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];

        // 2. Giả lập gửi form đăng ký (POST request)
        $response = $this->post(route('dangky-nguoidangtruyen'), $userData);

        // 3. Kiểm tra kết quả
        // Kiểm tra xem người dùng có được tạo trong database không
        $this->assertDatabaseHas('tbl_nguoidangtruyen', [
            'username' => 'testuser',
            'email' => 'test@example.com',
        ]);

        // Kiểm tra xem trang có chuyển hướng về và hiển thị thông báo thành công không
        $response->assertRedirect();
        $response->assertSessionHas('status', 'Đăng ký  thành công');
    }

    /** @test */
    public function ten_dang_nhap_la_bat_buoc()
    {
        // Gửi form với username rỗng
        $response = $this->post(route('dangky-nguoidangtruyen'), [
            'username' => '', // Để trống username
            // ... các trường khác
        ]);

        // Kiểm tra xem có lỗi validation cho trường 'username' không
        $response->assertSessionHasErrors('username');
    }
}
