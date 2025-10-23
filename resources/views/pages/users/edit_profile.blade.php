@extends('../layout')

@section('content')
{{-- Tái sử dụng CSS của form đăng ký --}}
<style>
    .auth-wrapper { padding: 4rem 0; }
    .auth-card { background: var(--card-bg, #ffffff); border-radius: 12px; border: 1px solid var(--border-color, #FADAE5); box-shadow: 0 8px 30px rgba(0,0,0,0.07); padding: 2.5rem; width: 100%; max-width: 600px; margin: auto; } /* Tăng max-width */
    .auth-card .auth-title { font-size: 1.8rem; font-weight: 700; color: var(--text-dark, #212529); text-align: center; margin-bottom: 2rem; }
    .auth-card .form-label { font-weight: 600; color: var(--text-light, #6c757d); }
    .auth-card .form-control { border-radius: 8px; padding: 0.75rem 1rem; border: 1px solid var(--border-color, #FADAE5); transition: border-color 0.2s ease, box-shadow 0.2s ease; }
    .auth-card .form-control:focus { 
        border-color: var(--primary-color, #E75480); /* <-- SỬA MÀU HỒNG */
        box-shadow: 0 0 0 0.25rem rgba(231, 84, 128, 0.25); /* <-- SỬA MÀU HỒNG */
    }
    .auth-card .btn-primary { width: 100%; padding: 0.75rem; font-weight: 600; border-radius: 8px; margin-top: 1rem; }
    .auth-card .auth-links { text-align: center; margin-top: 1.5rem; font-size: 0.9rem; }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        <h3 class="auth-title">Chỉnh Sửa Thông Tin Cá Nhân</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT') {{-- Dùng method PUT cho việc cập nhật --}}

            {{-- Thông tin cơ bản --}}
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input type="text" name="fullname" class="form-control" id="fullname" value="{{ old('fullname', $user->fullname) }}" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Tên đăng nhập</label>
                <input type="text" name="username" class="form-control" id="username" value="{{ old('username', $user->username) }}" required>
            </div>
             <div class="mb-3">
                <label for="sodienthoai" class="form-label">Số điện thoại</label>
                <input type="text" name="sodienthoai" class="form-control" id="sodienthoai" value="{{ old('sodienthoai', $user->sodienthoai) }}" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email (Không thể thay đổi)</label>
                <input type="email" name="email" class="form-control" id="email" value="{{ $user->email }}" disabled readonly>
                 <small class="text-muted">Email không thể thay đổi sau khi đăng ký.</small>
            </div>

            <hr class="my-4">

             {{-- Đổi mật khẩu (Không bắt buộc) --}}
             <h5 class="mb-3">Đổi Mật Khẩu (Để trống nếu không muốn đổi)</h5>
             <div class="mb-3">
                <label for="current_password" class="form-label">Mật khẩu hiện tại</label>
                <input type="password" name="current_password" class="form-control" id="current_password">
                <small class="text-muted">Nhập mật khẩu hiện tại nếu bạn muốn đổi mật khẩu mới.</small>
            </div>
            <div class="mb-3">
                <label for="new_password" class="form-label">Mật khẩu mới</label>
                <input type="password" name="new_password" class="form-control" id="new_password">
            </div>
            <div class="mb-4">
                <label for="new_password_confirmation" class="form-label">Nhập lại mật khẩu mới</label>
                <input type="password" name="new_password_confirmation" class="form-control" id="new_password_confirmation">
            </div>

            <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>

             <div class="auth-links">
                <a href="{{ route('profile.show') }}">Quay lại trang thông tin</a>
            </div>
        </form>
    </div>
</div>
@endsection