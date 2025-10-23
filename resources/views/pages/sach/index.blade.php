@extends('../layout')
@section('content')

{{-- ====================================================== --}}
{{-- ✨ BẮT ĐẦU CSS CHO TRANG DANH SÁCH SÁCH ✨ --}}
{{-- ====================================================== --}}
{{-- ====================================================== --}}
{{-- ✨ BẮT ĐẦU CSS CHO TRANG DANH SÁCH SÁCH ✨ --}}
{{-- ====================================================== --}}
<style>
    /* --- Biến Màu & Font (Kế thừa từ layout) --- */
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

    /* --- Breadcrumb (Nhất quán) --- */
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

    /* --- Tiêu đề Trang --- */
    .page-title {
        font-size: 1.8rem; /* Kích thước lớn hơn */
        font-weight: 700;
        margin-bottom: 2rem; /* Tăng khoảng cách dưới */
        color: var(--text-dark);
        border-bottom: 3px solid var(--primary-color); /* Đường gạch chân dày hơn (sẽ là màu hồng) */
        padding-bottom: 0.6rem;
        display: inline-block; /* Chỉ gạch chân dưới text */
    }

    /* --- Khu vực hiển thị sách --- */
    .story-listing-section {
        background-color: transparent; /* Bỏ nền xám cũ của .album */
        padding-top: 0; /* Bỏ padding trên */
        padding-bottom: 2rem;
    }

    /* --- Story Card Styling (Tái sử dụng) --- */
    .story-card {
        background: var(--card-bg, #ffffff);
        border-radius: 12px;
        border: 1px solid var(--border-color, #e9ecef);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05); /* Shadow nhẹ */
        transition: all 0.3s ease;
        height: 100%; /* Đảm bảo các card cao bằng nhau trong grid */
        display: flex;
        flex-direction: column;
        overflow: hidden; /* Giấu phần ảnh tràn khi hover */
    }
    .story-card:hover {
        transform: translateY(-5px); /* Hiệu ứng nhấc lên nhẹ hơn */
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        border-color: rgba(231, 84, 128, 0.5); /* <-- SỬA MÀU HỒNG */
    }
    .story-card .card-img-wrapper {
        position: relative;
        overflow: hidden; /* Giấu phần ảnh tràn */
        aspect-ratio: 3 / 4; /* Giữ tỷ lệ khung ảnh 3:4 */
    }
    .story-card .card-img-top {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover; /* Đảm bảo ảnh fill khung */
        transition: transform 0.4s ease; /* Hiệu ứng zoom ảnh khi hover card */
    }
    .story-card:hover .card-img-top {
        transform: scale(1.05); /* Zoom nhẹ ảnh */
    }
    .story-card .card-body {
        padding: 1rem;
        flex-grow: 1; /* Cho phép body co giãn */
        display: flex;
        flex-direction: column;
    }
    .story-card .card-title {
        font-size: 1.05rem; /* Tăng nhẹ size chữ */
        font-weight: 600;
        margin-bottom: auto; /* Quan trọng để đẩy footer xuống */
        padding-bottom: 0.5rem; /* Khoảng cách nhỏ trước footer */
    }
    .story-card .card-title a {
        text-decoration: none;
        color: var(--text-dark);
        display: -webkit-box;
        -webkit-line-clamp: 2; /* Giới hạn 2 dòng */
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.2s ease;
    }
    .story-card .card-title a:hover {
        color: var(--primary-color);
    }
    .story-card .card-footer {
        background: none;
        border-top: 1px solid #f0f0f0;
        padding: 0.75rem 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto; /* Đảm bảo footer luôn ở dưới */
    }
    .card-footer .btn-group .btn {
        font-size: 0.8rem;
        padding: 0.25rem 0.6rem;
    }
    .card-footer .views-count { /* Style cho nút lượt xem */
        display: inline-flex;
        align-items: center;
        /* margin-left: 5px; Bỏ margin nếu chỉ có 1 span */
        color: var(--text-light);
        background-color: transparent !important;
        /* border: 1px solid var(--border-color) !important; Bỏ border */
        cursor: default; /* Bỏ con trỏ */
        padding: 0.25rem 0; /* Thêm padding nhẹ */
    }
    .card-footer .views-count i {
        margin-right: 4px;
        color: var(--text-light);
    }
    .card-footer small.text-muted {
        font-size: 0.8rem;
    }

    /* --- Styling cho thông báo "Không tìm thấy" --- */
    .no-results-card {
        background-color: var(--card-bg);
        border-radius: 12px;
        border: 1px solid var(--border-color);
        padding: 2.5rem;
        text-align: center;
        color: var(--text-light);
    }
    .no-results-card i {
        font-size: 3rem; margin-bottom: 1rem; display: block; color: #ced4da;
    }

     /* --- Pagination Styling --- */
    .pagination .page-item .page-link {
        border-radius: 50% !important; margin: 0 3px; border: none;
        color: var(--primary-color); background-color: var(--card-bg);
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .pagination .page-item.active .page-link {
        background-color: var(--primary-color); color: #fff;
        box-shadow: 0 2px 5px rgba(231, 84, 128, 0.3); /* <-- SỬA MÀU HỒNG */
    }
    .pagination .page-item.disabled .page-link {
        color: #adb5bd; background-color: var(--bs-light); box-shadow: none;
    }
</style>
{{-- ====================================================== --}}
{{-- ✨ KẾT THÚC CSS CHO TRANG DANH SÁCH SÁCH ✨ --}}
{{-- ====================================================== --}}
{{-- ====================================================== --}}
{{-- ✨ KẾT THÚC CSS CHO TRANG DANH SÁCH SÁCH ✨ --}}
{{-- ====================================================== --}}

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Trang chủ</a></li>
    <li class="breadcrumb-item active" aria-current="page">Đọc Sách</li>
  </ol>
</nav>

<h3 class="page-title">Danh Sách Sách</h3>

<div class="story-listing-section">
    <div class="container"> {{-- Sửa lại container-fluid thành container nếu muốn căn giữa --}}
        <div class="row">
            @if ($list_sach->isEmpty())
                <div class="col-12">
                    <div class="no-results-card">
                         <i class="fas fa-book-open"></i> {{-- Icon sách --}}
                         <p class="mb-0">Hiện chưa có sách nào được cập nhật.</p>
                     </div>
                </div>
            @else
                @foreach ($list_sach as $key => $sach)
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-4 d-flex align-items-stretch">
                    <div class="story-card"> {{-- Sử dụng lại .story-card --}}
                        <div class="card-img-wrapper">
                            <a href="{{ route('sach.show', $sach->slug_sach) }}">
                                <img class="card-img-top" src="{{ asset('public/uploads/sach/'.$sach->hinhanh_sach) }}" alt="{{ $sach->tensach }}">
                            </a>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('sach.show', $sach->slug_sach) }}" title="{{ $sach->tensach }}">{{ $sach->tensach }}</a>
                            </h5>
                        </div>
                        <div class="card-footer">
                            <div class="btn-group">
                              <a href="{{ route('sach.show', $sach->slug_sach) }}" class="btn btn-sm btn-outline-primary">Đọc Ngay</a>
                              {{-- BỎ SPAN BAO NGOÀI LƯỢT XEM --}}
                            </div>
                            {{-- SPAN LƯỢT XEM ĐỂ RIÊNG --}}
                            <span class="views-count" title="Lượt xem"><i class="fas fa-eye"></i>{{ number_format($sach->luotxem) }}</span>
                          </div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>

        {{-- Phân trang --}}
        @if ($list_sach->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $list_sach->links() }} {{-- Sử dụng $list_sach thay vì $sach --}}
        </div>
        @endif {{-- ✨ THÊM @endif VÀO ĐÂY ✨ --}}
    </div> {{-- ✨ THÊM DIV ĐÓNG CỦA CONTAINER VÀO ĐÂY ✨ --}}
</div>
@endsection