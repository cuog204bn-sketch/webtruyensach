@extends('../layout')
{{-- @section('slide')
@include('pages.slide')
@endsection --}}
@section('content')

{{-- ====================================================== --}}
{{-- ✨ BẮT ĐẦU CSS CHO TRANG TAG ✨ --}}
{{-- ====================================================== --}}
<style>
    /* --- Breadcrumb (Kế thừa từ layout, có thể tùy chỉnh thêm nếu cần) --- */
    .breadcrumb {
        background-color: var(--card-bg, #ffffff);
        padding: 0.85rem 1.25rem;
        border-radius: 8px;
        border: 1px solid var(--border-color, #e9ecef);
        font-size: 0.9rem;
        margin-bottom: 2rem; /* Tăng khoảng cách dưới */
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
        font-size: 1.6rem; /* Kích thước lớn hơn */
        font-weight: 700;
        margin-bottom: 2rem; /* Tăng khoảng cách dưới */
        color: var(--text-dark);
        border-bottom: 3px solid var(--primary-color); /* <-- SỬA MÀU HỒNG */
        padding-bottom: 0.6rem;
        display: inline-block; /* Chỉ gạch chân dưới text */
    }
    .page-title .tag-highlight {
        color: var(--primary-color); /* <-- SỬA MÀU HỒNG */
        font-style: italic; /* Giữ in nghiêng */
        font-weight: 600; /* Đậm hơn chút */
    }

    /* --- Khu vực hiển thị truyện --- */
    .story-listing-section {
        background-color: transparent; /* Bỏ nền xám cũ của .album */
        padding-top: 0; /* Bỏ padding trên */
        padding-bottom: 2rem;
    }

    /* --- Story Card Styling (Tái sử dụng & Tinh chỉnh) --- */
    .story-card {
        background: var(--card-bg, #ffffff);
        border-radius: 12px;
        border: 1px solid var(--border-color, #e9ecef);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05); /* Shadow nhẹ hơn */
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
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: auto; /* Đẩy footer xuống */
        padding-bottom: 0.5rem; /* Khoảng cách trước footer */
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
    /* Bỏ phần tóm tắt cho gọn */
    /* .story-card .card-text { ... } */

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
    .card-footer .btn-group .views-count {
        display: inline-flex;
        align-items: center;
        margin-left: 5px;
        color: var(--text-light); /* Màu xám cho view count */
        background-color: transparent !important; /* Bỏ nền xám mặc định */
        border: none !important; /* Bỏ viền */
        padding-left: 0;
    }
    .card-footer .views-count i {
        margin-right: 4px;
        color: var(--text-light); /* Màu icon xám */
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
    .no-results-card i { /* Icon buồn (ví dụ) */
        font-size: 3rem;
        margin-bottom: 1rem;
        display: block;
        color: #ced4da;
    }

    /* --- Pagination Styling (Tái sử dụng từ layout nếu có, hoặc thêm vào đây) --- */
    .pagination .page-item .page-link {
        border-radius: 50% !important;
        margin: 0 3px;
        border: none;
        color: var(--primary-color);
        background-color: var(--card-bg);
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .pagination .page-item.active .page-link {
        background-color: var(--primary-color);
        color: #fff;
        box-shadow: 0 2px 5px rgba(231, 84, 128, 0.3); /* <-- SỬA MÀU HỒNG */
    }
    .pagination .page-item.disabled .page-link {
        color: #adb5bd;
        background-color: var(--bs-light);
        box-shadow: none;
    }
</style>
{{-- ====================================================== --}}
{{-- ✨ KẾT THÚC CSS CHO TRANG TAG ✨ --}}
{{-- ====================================================== --}}

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Trang chủ</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tag: {{ $tag }}</li> {{-- Sửa lại text --}}
  </ol>
</nav>

{{-- Tiêu đề trang --}}
<h3 class="page-title">Truyện có tag: <span class="tag-highlight">{{ $tag }}</span></h3>

<div class="story-listing-section">
    <div class="container">
        <div class="row">
            {{-- Kiểm tra xem có truyện nào không --}}
            @if ($truyen->isEmpty())
                <div class="col-12">
                  <div class="no-results-card">
                    <i class="fas fa-search"></i> {{-- Icon tìm kiếm --}}
                    <p class="mb-0">Rất tiếc, không tìm thấy truyện nào phù hợp với tag "{{ $tag }}".</p>
                  </div>
                </div>
            @else
                {{-- Lặp qua danh sách truyện --}}
                @foreach ($truyen as $key => $value)
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-4 d-flex align-items-stretch">
                    <div class="story-card">
                        <div class="card-img-wrapper">
                            <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}">
                                <img class="card-img-top" src="{{ asset('public/uploads/truyen/'.$value->hinhanhtruyen) }}" alt="{{ $value->tentruyen }}">
                            </a>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}" title="{{ $value->tentruyen }}">{{ $value->tentruyen }}</a>
                            </h5>
                            {{-- Tạm ẩn tóm tắt cho gọn --}}
                            {{-- <p class="card-text">{{ Str::limit(strip_tags($value->tomtattruyen), 100) }}</p> --}}
                        </div>
                        <div class="card-footer">
                            <div class="btn-group">
                              <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}" class="btn btn-sm btn-outline-primary">Đọc Ngay</a>
                            </div>
                                                          <span class="btn btn-sm views-count" title="Lượt xem"><i class="fas fa-eye"></i>{{ number_format($value->views) }}</span>

                            {{-- <small class="text-muted" title="{{ $value->created_at->format('d/m/Y H:i') }}">{{ $value->created_at->diffForHumans() }}</small> --}}
                          </div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>

        {{-- HIỂN THỊ PHÂN TRANG --}}
        @if (!$truyen->isEmpty() && $truyen->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $truyen->links() }} {{-- Hiển thị nút phân trang --}}
        </div>
        @endif
    </div>
</div>
@endsection