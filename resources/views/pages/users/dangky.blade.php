@extends('../layout')

@section('content')

{{-- =================================================================
✨ BẮT ĐẦU KHỐI CSS CHO FORM "VIBRANT & CLEAN" ✨
================================================================== --}}
<style>
    .auth-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 4rem 0;
    }
    .auth-card {
        background: var(--card-bg, #ffffff);
        border-radius: 12px;
        border: 1px solid var(--border-color, #FADAE5); /* Sửa border */
        box-shadow: 0 8px 30px rgba(0,0,0,0.07);
        padding: 2.5rem;
        width: 100%;
        max-width: 450px; /* Giới hạn chiều rộng của form */
    }
    .auth-card .auth-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-dark, #212529);
        text-align: center;
        margin-bottom: 2rem;
    }
    .auth-card .form-label {
        font-weight: 600;
        color: var(--text-light, #6c757d);
    }
    .auth-card .form-control {
        border-radius: 8px;
        padding: 0.75rem 1rem;
        border: 1px solid var(--border-color, #FADAE5); /* Sửa border */
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .auth-card .form-control:focus {
        border-color: var(--primary-color, #E75480); /* <-- SỬA MÀU HỒNG */
        box-shadow: 0 0 0 0.25rem rgba(231, 84, 128, 0.25); /* <-- SỬA MÀU HỒNG */
    }
    .auth-card .btn-primary {
        width: 100%;
        padding: 0.75rem;
        font-weight: 600;
        border-radius: 8px;
        margin-top: 1rem;
        /* Nút sẽ tự động lấy màu hồng từ layout.blade.php */
    }
    .auth-card .auth-links {
        text-align: center;
        margin-top: 1.5rem;
        font-size: 0.9rem;
    }
</style>
{{-- =================================================================
✨ KẾT THÚC KHỐI CSS ✨
================================================================== --}}

<div class="auth-wrapper">
    <div class="auth-card">
        <h3 class="auth-title">Tạo Tài Khoản</h3>
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('dangky-nguoidangtruyen') }}">
            @csrf
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input type="text" name="fullname" class="form-control" id="fullname" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Tên đăng nhập</label>
                <input type="text" name="username" class="form-control" id="username" required>
            </div>
             <div class="mb-3">
                <label for="sodienthoai" class="form-label">Số điện thoại</label>
                <input type="text" name="sodienthoai" class="form-control" id="sodienthoai" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" id="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" id="password" required>
            </div>
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Nhập lại mật khẩu</label>
                <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" required>
            </div>
            <button type="submit" class="btn btn-primary">Đăng Ký</button>

             <div class="auth-links">
                <p class="mb-0">Đã có tài khoản? <a href="{{ route('dang-nhap') }}">Đăng nhập</a></p>
            </div>
        </form>
    </div>
</div>

@endsection