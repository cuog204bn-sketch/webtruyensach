@extends('../layout')

@section('content') 

{{-- ✨ CSS TÙY CHỈNH CHO TRANG GÓP Ý (Tương tự trang đăng nhập) ✨ --}}
<style>
    .feedback-wrapper { padding: 4rem 0; }
    .feedback-card {
        background: var(--card-bg, #ffffff);
        border-radius: 12px;
        border: 1px solid var(--border-color, #FADAE5);
        box-shadow: 0 8px 30px rgba(0,0,0,0.07);
        padding: 2.5rem;
        max-width: 700px; /* Rộng hơn chút */
        margin: auto;
    }
    .feedback-card .feedback-title {
        font-size: 1.8rem; font-weight: 700; color: var(--text-dark, #212529);
        text-align: center; margin-bottom: 2rem;
    }
    .feedback-card .form-label { font-weight: 600; color: var(--text-light, #6c757d); }
    .feedback-card .form-control {
        border-radius: 8px; padding: 0.75rem 1rem;
        border: 1px solid var(--border-color, #FADAE5);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .feedback-card .form-control:focus {
        border-color: var(--primary-color, #E75480);
        box-shadow: 0 0 0 0.25rem rgba(231, 84, 128, 0.25);
    }
    .feedback-card textarea.form-control { min-height: 150px; } /* Cao hơn cho textarea */
    .feedback-card .btn-primary {
        width: 100%; padding: 0.75rem; font-weight: 600;
        border-radius: 8px; margin-top: 1.5rem;
    }
</style>
{{-- ✨ KẾT THÚC CSS ✨ --}}

<div class="feedback-wrapper">
    <div class="feedback-card">
        <h3 class="feedback-title">Gửi Góp Ý 📝</h3>

        {{-- Hiển thị lỗi validation --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Hiển thị thông báo thành công --}}
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('feedback.store') }}">
            @csrf

            {{-- Tự động điền nếu user đã đăng nhập --}}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Tên của bạn</label>
                    {{-- Sử dụng $user->fullname nếu $user tồn tại --}}
                    <input type="text" name="name" class="form-control" id="name" value="{{ old('name', $user->fullname ?? '') }}">
                    <small class="text-muted">(Không bắt buộc)</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email liên hệ</label>
                    {{-- Sử dụng $user->email nếu $user tồn tại --}}
                    <input type="email" name="email" class="form-control" id="email" value="{{ old('email', $user->email ?? '') }}">
                     <small class="text-muted">(Không bắt buộc, để chúng tôi có thể phản hồi)</small>
                </div>
            </div>

            <div class="mb-3">
                <label for="subject" class="form-label">Chủ đề</label>
                <input type="text" name="subject" class="form-control" id="subject" value="{{ old('subject') }}">
                <small class="text-muted">(Không bắt buộc, ví dụ: Báo lỗi chương, Góp ý giao diện...)</small>
            </div>

            <div class="mb-3">
                <label for="message" class="form-label">Nội dung góp ý <span class="text-danger">*</span></label>
                <textarea name="message" class="form-control" id="message" rows="5" required>{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Gửi Góp Ý</button>
        </form>
    </div>
</div>

@endsection