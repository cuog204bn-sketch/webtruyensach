@extends('../layout')
@section('content')

{{-- ====================================================== --}}
{{-- ✨ BẮT ĐẦU CSS CHO TRANG ĐỌC SÁCH ✨ --}}
{{-- ====================================================== --}}
{{-- ====================================================== --}}
{{-- ✨ BẮT ĐẦU CSS CHO TRANG ĐỌC SÁCH ✨ --}}
{{-- ====================================================== --}}
<style>
    /* === Biến Màu & Font (Kế thừa từ layout) === */
    :root {
        --primary-color: #E75480; /* <-- SỬA MÀU HỒNG */
        --text-dark: #212529;
        --text-light: #6c757d;
        --bg-body: #FFF5F7; /* <-- SỬA MÀU HỒNG */
        --border-color: #FADAE5; /* <-- SỬA MÀU HỒNG */
        --card-bg: #ffffff;
        --bs-font-sans-serif: 'Inter', sans-serif;
    }
     body {
        background-color: var(--bg-body);
        font-family: var(--bs-font-sans-serif);
    }

    /* === Breadcrumb (Nhất quán) === */
    .breadcrumb {
        background-color: var(--card-bg, #ffffff);
        padding: 0.85rem 1.25rem;
        border-radius: 8px;
        border: 1px solid var(--border-color, #e9ecef);
        font-size: 0.9rem;
        margin-bottom: 2rem;
    }
    .breadcrumb-item a { text-decoration: none; color: var(--text-light); }
    .breadcrumb-item a:hover { color: var(--primary-color); }
    .breadcrumb-item.active { color: var(--text-dark); font-weight: 600; }
    .breadcrumb-item + .breadcrumb-item::before {
        content: "\f054"; font-family: "Font Awesome 6 Free"; font-weight: 900;
        color: var(--text-light); padding: 0 0.75rem;
    }

    /* === Tiêu đề Sách === */
    .book-title {
        font-size: 2rem; /* Lớn hơn */
        font-weight: 700;
        margin-bottom: 2rem; /* Tăng khoảng cách dưới */
        text-align: center;
        color: var(--text-dark);
    }

    /* === Khung Hiển Thị PDF === */
    .pdf-viewer-card { /* Bọc khung PDF trong card */
        background-color: var(--card-bg);
        border-radius: 12px;
        border: 1px solid var(--border-color);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        padding: 1rem; /* Padding xung quanh iframe */
        margin-bottom: 3rem; /* Khoảng cách dưới */
    }
    .pdf-viewer-container {
        width: 100%;
        height: 85vh; /* Tăng chiều cao lên 85% */
        border: none; /* Bỏ border mặc định */
        display: block; /* Đảm bảo iframe là block */
        background-color: #f1f1f1; /* Nền nhẹ khi PDF đang tải */
    }
    .pdf-viewer-container iframe {
        border-radius: 6px; /* Bo góc nhẹ cho iframe */
    }
    .pdf-viewer-container a { /* Style link tải về */
        color: var(--primary-color);
        font-weight: 500;
        text-decoration: underline;
    }
    /* Style nút fullscreen */
    #fullscreen-btn i { margin-right: 5px; }


    /* === Thông báo khi không có file === */
    .alert-no-file {
        background-color: #fff3cd; /* Màu vàng nhạt */
        border-color: #ffeeba;
        color: #664d03;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 3rem;
    }

    /* === Khu vực "Sách Khác" === */
    .other-books-section hr {
        border-top: 1px solid var(--border-color);
    }
    .other-books-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        color: var(--text-dark);
    }

    /* --- Story Card Styling (Tái sử dụng & Tinh chỉnh cho Sách Khác) --- */
    .other-books .story-card {
        background: var(--card-bg, #ffffff);
        border-radius: 10px; /* Bo góc ít hơn chút */
        border: 1px solid var(--border-color, #e9ecef);
        box-shadow: 0 4px 10px rgba(0,0,0,0.04);
        transition: all 0.25s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .other-books .story-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.07);
        border-color: rgba(231, 84, 128, 0.3); /* <-- SỬA MÀU HỒNG */
    }
    .other-books .card-img-wrapper {
        overflow: hidden;
        aspect-ratio: 3 / 4;
    }
    .other-books .card-img-top {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .other-books .story-card:hover .card-img-top {
        transform: scale(1.03); /* Zoom nhẹ hơn */
    }
    .other-books .card-body {
        padding: 0.8rem; /* Padding nhỏ hơn */
        flex-grow: 1;
    }
    .other-books .card-title {
        font-size: 0.9rem; /* Chữ nhỏ hơn */
        font-weight: 600;
        margin-bottom: 0;
    }
    .other-books .card-title a {
        text-decoration: none;
        color: var(--text-dark);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.2s ease;
    }
     .other-books .card-title a:hover {
        color: var(--primary-color);
    }
    /* Bỏ footer cho sách khác */
    .other-books .card-footer { display: none; }

</style>
{{-- ====================================================== --}}
{{-- ✨ KẾT THÚC CSS CHO TRANG ĐỌC SÁCH ✨ --}}
{{-- ====================================================== --}}
{{-- ====================================================== --}}
{{-- ✨ KẾT THÚC CSS CHO TRANG ĐỌC SÁCH ✨ --}}
{{-- ====================================================== --}}

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Trang chủ</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/doc-sach') }}">Đọc Sách</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $sach->tensach }}</li>
  </ol>
</nav>

<h1 class="book-title">{{ $sach->tensach }}</h1>

{{-- Kiểm tra xem có file PDF không --}}
@if ($sach->file_sach)
    <div class="pdf-viewer-card">

        {{-- ✨ NÚT TOÀN MÀN HÌNH ✨ --}}
        <div class="text-end mb-2">
            <button id="fullscreen-btn" class="btn btn-sm btn-outline-secondary" title="Xem toàn màn hình">
                <i class="fas fa-expand"></i> Toàn màn hình
            </button>
        </div>

        {{-- Container chứa iframe, có ID --}}
        <div class="pdf-viewer-container" id="pdf-container">
            <iframe src="{{ asset('public/uploads/sach_files/'.$sach->file_sach) }}" width="100%" height="100%" frameborder="0">
                Trình duyệt của bạn không hỗ trợ hiển thị PDF. Bạn có thể <a href="{{ asset('public/uploads/sach_files/'.$sach->file_sach) }}">tải file về</a>.
            </iframe>
        </div>
    </div>
@else
    <div class="alert alert-warning text-center alert-no-file">
        <i class="fas fa-exclamation-triangle fa-2x mb-3"></i><br>
        Rất tiếc, file nội dung của sách này chưa được cập nhật.
    </div>
@endif

{{-- Hiển thị sách khác --}}
@if ($sach_khac->isNotEmpty())
    <div class="other-books-section">
        <hr class="my-5">
        <h3 class="other-books-title">Sách Khác Có Thể Bạn Thích</h3>
        <div class="row other-books">
            @foreach ($sach_khac as $other)
            <div class="col-lg col-md-4 col-6 mb-4 d-flex align-items-stretch">
                <div class="story-card">
                     <div class="card-img-wrapper">
                         <a href="{{ route('sach.show', $other->slug_sach) }}">
                             <img class="card-img-top" src="{{ asset('public/uploads/sach/'.$other->hinhanh_sach) }}" alt="{{ $other->tensach }}">
                         </a>
                     </div>
                     <div class="card-body">
                         <h5 class="card-title">
                             <a href="{{ route('sach.show', $other->slug_sach) }}" title="{{ $other->tensach }}">{{ Str::limit($other->tensach, 40) }}</a>
                         </h5>
                     </div>
                 </div>
             </div>
            @endforeach
        </div>
    </div>
@endif

@endsection

{{-- ================================================================= --}}
{{-- ✨ BẮT ĐẦU: JAVASCRIPT CHO TOÀN MÀN HÌNH ✨ --}}
{{-- ================================================================= --}}
@push('scripts_custom')
<script>
// Đặt bên trong document ready nếu bạn dùng jQuery, hoặc để ngoài nếu không dùng
document.addEventListener('DOMContentLoaded', (event) => { // Chạy khi HTML tải xong

    const fullscreenBtn = document.getElementById('fullscreen-btn');
    const pdfContainer = document.getElementById('pdf-container'); // Lấy div chứa iframe

    if (fullscreenBtn && pdfContainer) {
        fullscreenBtn.addEventListener('click', () => {
            if (!document.fullscreenElement) {
                // Nếu chưa ở chế độ toàn màn hình -> Yêu cầu toàn màn hình cho div container
                if (pdfContainer.requestFullscreen) {
                    pdfContainer.requestFullscreen();
                } else if (pdfContainer.mozRequestFullScreen) { /* Firefox */
                    pdfContainer.mozRequestFullScreen();
                } else if (pdfContainer.webkitRequestFullscreen) { /* Chrome, Safari & Opera */
                    pdfContainer.webkitRequestFullscreen();
                } else if (pdfContainer.msRequestFullscreen) { /* IE/Edge */
                    pdfContainer.msRequestFullscreen();
                }
                // Thay đổi icon/text nút
                fullscreenBtn.innerHTML = '<i class="fas fa-compress"></i> Thoát';
                fullscreenBtn.title = 'Thoát toàn màn hình';
            } else {
                 // Nếu đang ở chế độ toàn màn hình -> Thoát
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.mozCancelFullScreen) { /* Firefox */
                    document.mozCancelFullScreen();
                } else if (document.webkitExitFullscreen) { /* Chrome, Safari & Opera */
                    document.webkitExitFullscreen();
                } else if (document.msExitFullscreen) { /* IE/Edge */
                    document.msExitFullscreen();
                }
                 // Thay đổi lại icon/text nút
                 fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i> Toàn màn hình';
                 fullscreenBtn.title = 'Xem toàn màn hình';
            }
        });

        // Lắng nghe sự kiện thay đổi trạng thái toàn màn hình (ví dụ: nhấn ESC)
        document.addEventListener('fullscreenchange', exitHandler);
        document.addEventListener('webkitfullscreenchange', exitHandler);
        document.addEventListener('mozfullscreenchange', exitHandler);
        document.addEventListener('MSFullscreenChange', exitHandler);

        function exitHandler() {
            // Nếu không còn phần tử nào ở chế độ toàn màn hình -> Đặt lại nút
            if (!document.fullscreenElement && !document.webkitIsFullScreen && !document.mozFullScreen && !document.msFullscreenElement) {
                if (fullscreenBtn) { // Kiểm tra lại nút có tồn tại không
                   fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i> Toàn màn hình';
                   fullscreenBtn.title = 'Xem toàn màn hình';
                }
            }
        }
    }

}); // Kết thúc DOMContentLoaded
</script>
@endpush
{{-- ================================================================= --}}
{{-- ✨ KẾT THÚC: JAVASCRIPT CHO TOÀN MÀN HÌNH ✨ --}}
{{-- ================================================================= --}}