@extends('../layout')

@section('content')

{{-- ✨ CSS TÙY CHỈNH CHO TRANG ỦNG HỘ ✨ --}}
<style>
    .support-card {
        background: var(--card-bg, #ffffff);
        border-radius: 12px;
        border: 1px solid var(--border-color, #FADAE5);
        box-shadow: 0 8px 30px rgba(0,0,0,0.07);
        padding: 2.5rem;
        margin-top: 2rem;
        text-align: center;
    }
    .support-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-color, #E75480);
        margin-bottom: 1.5rem;
    }
    .support-description {
        color: var(--text-light, #6c757d);
        margin-bottom: 2.5rem;
        line-height: 1.7;
    }
    .support-methods .method-item {
        margin-bottom: 2rem;
        padding: 1.5rem;
        border: 1px dashed var(--border-color, #FADAE5);
        border-radius: 8px;
    }
    .support-methods h5 {
        font-weight: 600;
        margin-bottom: 1rem;
        color: var(--text-dark, #212529);
    }
    .support-methods img.qr-code {
        max-width: 200px; /* Điều chỉnh kích thước QR nếu cần */
        height: auto;
        display: block;
        margin: 0.5rem auto 1rem auto; /* Căn giữa QR code */
        border: 1px solid var(--border-color, #FADAE5);
        padding: 5px;
        border-radius: 4px;
    }
    .support-methods .support-link {
        display: inline-block;
        margin-top: 0.5rem;
        font-weight: 500;
        color: var(--primary-color, #E75480);
        word-break: break-all; /* Ngăn link quá dài làm vỡ layout */
    }
    .thank-you-message {
        margin-top: 3rem;
        font-style: italic;
        color: var(--text-light, #6c757d);
    }
</style>
{{-- ✨ KẾT THÚC CSS ✨ --}}


<div class="support-card">
    <h1 class="support-title">Ủng Hộ Sachtruyen ❤️</h1>

    <p class="support-description">
        Sự ủng hộ của bạn, dù nhỏ, cũng là nguồn động viên to lớn giúp chúng tôi duy trì và phát triển website,
        mang đến nhiều truyện hay và trải nghiệm tốt hơn cho cộng đồng đọc giả.
    </p>

    <div class="row justify-content-center support-methods">
        {{-- VÍ DỤ: MOMO --}}
        <div class="col-md-5 method-item">
            <h5><i class="fas fa-mobile-alt me-2"></i>Ví Momo</h5>
            {{-- Thay thế 'link-den-anh-qr-momo.png' bằng đường dẫn thực tế --}}
           <img src="{{ asset('images/momo.jpg') }}" alt="QR Code Momo" class="qr-code">
            <p class="mb-0">Số điện thoại: <strong>084 253 6828</strong></p>
            <p>Chủ tài khoản: <strong>Nguyễn Mạnh Cường</strong></p>
            {{-- Thay thế '#' bằng link Momo của bạn nếu có --}}
            <a href="https://www.momo.vn/" class="support-link" target="_blank" rel="noopener noreferrer">Hoặc nhấn vào đây để mở Momo</a>
        </div>

        {{-- VÍ DỤ: NGÂN HÀNG --}}
        <div class="col-md-5 offset-md-1 method-item">
            <h5><i class="fas fa-university me-2"></i>Chuyển Khoản Ngân Hàng</h5>
             {{-- Thay thế 'link-den-anh-qr-bank.png' bằng đường dẫn thực tế --}}
            <img src="{{ asset('images/bankmb.jpg') }}" alt="QR Code Ngân Hàng" class="qr-code">
            <p class="mb-1">Ngân hàng: <strong>MB BANK</strong></p>
            <p class="mb-1">Số tài khoản: <strong>080720040</strong></p>
            <p>Chủ tài khoản: <strong>Nguyễn Mạnh Cường</strong></p>
            <p class="mt-2 small text-muted">(Nội dung chuyển khoản tùy tâm)</p>
        </div>

         {{-- THÊM CÁC PHƯƠNG THỨC KHÁC NẾU CẦN --}}
         {{-- <div class="col-md-4 method-item">
            <h5><i class="fab fa-paypal me-2"></i>PayPal</h5>
            <p>Email: <strong>your.paypal@email.com</strong></p>
            <a href="YOUR_PAYPAL_ME_LINK" class="support-link" target="_blank" rel="noopener noreferrer">Link PayPal.Me</a>
        </div> --}}

    </div>

    <p class="thank-you-message">
        Xin chân thành cảm ơn mọi sự đóng góp của bạn!
    </p>
</div>

@endsection