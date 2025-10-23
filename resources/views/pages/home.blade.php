@extends('../layout')

@section('slide')
    @include('pages.slide')
@endsection

@section('content')

{{-- =================================================================
✨ BẮT ĐẦU KHỐI CSS "VIBRANT & CLEAN" CHO TRANG CHỦ ✨
================================================================== --}}
<style>
    /* === Tiêu đề các mục === */
    .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-top: 3rem; /* Tăng khoảng cách trên */
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--border-color);
        position: relative;
    }
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 80px;
        height: 2px;
        background-color: var(--primary-color);
    }
    .section-title i {
        margin-right: 12px;
        color: var(--primary-color); /* Icon màu hồng */
    }

    /* === Nút Xem Thêm === */
    .view-more-btn {
        font-weight: 500;
        padding: 0.4rem 1rem; /* Tăng padding nhẹ */
        font-size: 0.9rem;
    }

    /* === Khung Truyện (Story Card) - Giữ nguyên style cũ === */
    .story-card {
        background: var(--card-bg);
        border-radius: 12px;
        border: 1px solid var(--border-color);
        box-shadow: 0 5px 15px rgba(0,0,0,0.04);
        transition: all 0.3s ease;
        height: 100%;
        display: flex; /* Thêm để đảm bảo footer luôn ở dưới */
        flex-direction: column; /* Thêm */
    }
    .story-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.08);
        border-color: var(--primary-color);
    }
    .story-card .card-img-wrapper {
        position: relative;
        overflow: hidden;
        border-radius: 12px 12px 0 0;
    }
    .story-card .card-img-top {
        height: 260px; /* Hoặc dùng aspect-ratio nếu muốn */
        object-fit: cover;
        width: 100%; /* Đảm bảo ảnh chiếm hết chiều rộng */
        display: block; /* Tránh khoảng trắng dưới ảnh */
    }
    .story-card .story-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 50px;
        /* Thêm màu chữ trắng cho dễ đọc */
        color: white;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
    }
    .story-card .card-body {
        padding: 1rem;
        flex-grow: 1; /* Quan trọng để đẩy footer xuống */
    }
    .story-card .card-title { /* Thêm style giới hạn dòng */
        font-size: 1.05rem; /* Tăng nhẹ */
        font-weight: 600;
        margin-bottom: 0.5rem; /* Khoảng cách trước footer */
        line-height: 1.4;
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
     .story-card .card-title a:hover { color: var(--primary-color); }

    .story-card .card-footer {
        background: none;
        border-top: 1px solid var(--border-color); /* Dùng biến */
        padding: 0.75rem 1rem;
        margin-top: auto; /* Đảm bảo footer luôn ở dưới cùng */
    }
    .card-footer .btn-sm { font-size: 0.8rem; }
    .card-footer .text-muted { font-size: 0.85rem; }

    /* === Đường kẻ phân cách === */
    .section-divider {
        margin: 3rem 0; /* Tăng khoảng cách */
        border-top: 1px solid var(--border-color); /* Đường kẻ nhạt */
    }

    /* === Pagination === */
    .pagination .page-item .page-link {
        border-radius: 50% !important; margin: 0 3px; border: none; color: var(--primary-color);
        background-color: var(--card-bg); box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .pagination .page-item.active .page-link {
        background-color: var(--primary-color); color: #fff; box-shadow: 0 2px 5px rgba(231, 84, 128, 0.3);
    }
    .pagination .page-item.disabled .page-link { color: #adb5bd; background-color: #f8f9fa; box-shadow: none; }


</style>
{{-- =================================================================
✨ KẾT THÚC KHỐI CSS ✨
================================================================== --}}

{{-- HIỂN THỊ TRUYỆN THEO TỪNG DANH MỤC --}}
@foreach ($danhmuc_voi_truyen as $danhmuc_item)
    @if ($danhmuc_item->truyen->count() > 0)
        {{-- ✨ THÊM ĐƯỜNG KẺ PHÂN CÁCH NẾU KHÔNG PHẢI MỤC ĐẦU TIÊN ✨ --}}
        @if (!$loop->first)
            <hr class="section-divider">
        @endif

        <div class="d-flex justify-content-between align-items-center">
            <h3 class="section-title"><i class="fa-solid fa-layer-group"></i> {{ $danhmuc_item->tendanhmuc }}</h3>
            {{-- ✨ SỬA LẠI NÚT XEM THÊM ✨ --}}
            <a href="{{ url('danh-muc/'.$danhmuc_item->slugdanhmuc) }}" class="btn btn-primary view-more-btn">Xem thêm <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        <div class="album py-3">
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3"> {{-- Responsive columns --}}
                @foreach ($danhmuc_item->truyen as $value)
                <div class="col"> {{-- Bỏ class cũ, dùng class của row-cols --}}
                    <div class="story-card">
                        <div class="card-img-wrapper">
                            <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}">
                                {{-- ✨ THÊM loading="lazy" ✨ --}}
                                <img class="card-img-top" loading="lazy" src="{{ asset('public/uploads/truyen/'.$value->hinhanhtruyen) }}" alt="{{ $value->tentruyen }}">
                            </a>
                             {{-- Badge có thể đổi màu tùy ý --}}
                            <span class="badge bg-danger story-badge">{{ $value->theloai->tentheloai ?? 'N/A' }}</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}" title="{{ $value->tentruyen }}">{{ $value->tentruyen }}</a>
                            </h5>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}" class="btn btn-sm btn-outline-primary">Đọc ngay</a>
                            <small class="text-muted" title="Lượt xem"><i class="fas fa-eye me-1"></i>{{ number_format($value->views) }}</small>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    @endif
@endforeach

{{-- ✨ THÊM ĐƯỜNG KẺ TRƯỚC MỤC CUỐI ✨ --}}
<hr class="section-divider">

{{-- KHUNG CTA (Chỉ hiện khi chưa đăng nhập) --}}
@guest('nguoidangtruyen')
<div class="cta-card my-4 p-4 rounded shadow-sm" style="background-color: var(--card-bg); border: 1px solid var(--border-color);">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h4 style="color: var(--primary-color);">Tham gia Cộng đồng Sachtruyen!</h4>
            <p class="mb-md-0" style="color: var(--text-light);">Đăng ký hoặc đăng nhập để lưu truyện yêu thích, theo dõi truyện mới, lưu tiến độ đọc và tham gia bình luận nhé!</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('dang-nhap') }}" class="btn btn-outline-primary me-2">Đăng Nhập</a>
            <a href="{{ route('dang-ky') }}" class="btn btn-primary">Đăng Ký Ngay</a>
        </div>
    </div>
</div>
@endguest

{{-- HIỂN THỊ DANH SÁCH TRUYỆN MỚI CHUNG (CÓ PHÂN TRANG) --}}
<h3 class="section-title"><i class="fa-solid fa-star"></i> Tất Cả Truyện Mới</h3>
<div class="album py-3">
    {{-- ✨ SỬ DỤNG RESPONSIVE COLUMNS ✨ --}}
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3">
        @foreach ($truyen as $value)
        <div class="col">
            <div class="story-card">
                <div class="card-img-wrapper">
                    <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}">
                         {{-- ✨ THÊM loading="lazy" ✨ --}}
                        <img class="card-img-top" loading="lazy" src="{{ asset('public/uploads/truyen/'.$value->hinhanhtruyen) }}" alt="{{ $value->tentruyen }}">
                    </a>
                     {{-- Badge có thể đổi màu tùy ý --}}
                    <span class="badge bg-info story-badge">{{ $value->theloai->tentheloai ?? 'N/A' }}</span>
                </div>
                <div class="card-body">
                    <h5 class="card-title">
                        <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}" title="{{ $value->tentruyen }}">{{ $value->tentruyen }}</a>
                    </h5>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}" class="btn btn-sm btn-outline-primary">Đọc ngay</a>
                    <small class="text-muted" title="Lượt xem"><i class="fas fa-eye me-1"></i>{{ number_format($value->views) }}</small>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    {{-- Phân trang --}}
    @if ($truyen->hasPages())
    <div class="d-flex justify-content-center mt-4">{{ $truyen->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

{{-- KHUNG LINK HỖ TRỢ --}}
<div class="support-links-card text-center my-5 p-3 rounded" style="background-color: var(--card-bg); border: 1px solid var(--border-color);">
    <p class="mb-2" style="color: var(--text-dark);">Góp phần xây dựng Sachtruyen tốt hơn?</p>
    <a href="{{ route('feedback.show') }}" class="btn btn-sm btn-outline-secondary me-2">Gửi Góp ý</a>
    <a href="{{ route('support.show') }}" class="btn btn-sm btn-outline-danger">Ủng hộ Website ❤️</a>
</div>

@endsection