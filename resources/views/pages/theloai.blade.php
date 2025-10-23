@extends('../layout')

@section('content')

{{-- =================================================================
✨ BẮT ĐẦU KHỐI CSS "VIBRANT & CLEAN" CHO TRANG THỂ LOẠI ✨
================================================================== --}}
<style>
    /* --- Breadcrumb --- */
    .breadcrumb {
        background-color: var(--card-bg, #ffffff);
        padding: 0.85rem 1.25rem;
        border-radius: 8px;
        border: 1px solid var(--border-color, #e9ecef);
        font-size: 0.9rem;
    }
    .breadcrumb-item a {
        text-decoration: none;
        color: var(--text-light, #6c757d);
    }
    .breadcrumb-item.active {
        color: var(--text-dark, #212529);
        font-weight: 600;
    }
    .breadcrumb-item + .breadcrumb-item::before {
        content: "\f054"; font-family: "Font Awesome 6 Free"; font-weight: 900;
        color: var(--text-light, #6c757d); padding: 0 0.75rem;
    }

    /* --- Tiêu đề trang --- */
    .page-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-dark, #212529);
        margin-top: 1.5rem;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--border-color, #e9ecef);
        position: relative;
    }
    .page-title::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 80px;
        height: 2px;
        background-color: var(--primary-color, #E75480); /* <-- SỬA MÀU HỒNG */
    }

    /* --- Khung Truyện (Story Card) --- */
    .story-card {
        background: var(--card-bg, #ffffff);
        border-radius: 12px;
        border: 1px solid var(--border-color, #e9ecef);
        box-shadow: 0 5px 15px rgba(0,0,0,0.04);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .story-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.08);
        border-color: var(--primary-color, #E75480); /* <-- SỬA MÀU HỒNG */
    }
    .story-card .card-img-wrapper {
        position: relative;
        overflow: hidden;
        border-radius: 12px 12px 0 0;
    }
    .story-card .card-img-top {
        height: 260px;
        object-fit: cover;
    }
    .story-card .card-body {
        padding: 1rem;
        flex-grow: 1; /* Đẩy footer xuống dưới */
    }
    .story-card .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .story-card .card-title a { 
        text-decoration: none; 
        color: var(--text-dark, #212529); 
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.2s ease;
    }
    .story-card .card-title a:hover {
        color: var(--primary-color);
    }
    
    .story-card .card-text { 
        font-size: 0.9rem; 
        color: var(--text-light, #6c757d); 
        display: -webkit-box;
        -webkit-line-clamp: 3; /* Giới hạn 3 dòng cho tóm tắt */
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .story-card .card-footer {
        background: none;
        border-top: 1px solid #f0f0f0;
        padding: 0.75rem 1rem;
    }
    
    /* --- Thông báo khi không có truyện --- */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background-color: var(--card-bg, #ffffff);
        border-radius: 12px;
        border: 1px dashed var(--border-color, #e9ecef);
    }
    .empty-state i { font-size: 3rem; color: #ced4da; }
    .empty-state p { margin-top: 1rem; font-size: 1.1rem; color: var(--text-light, #6c757d); font-weight: 500; }
    
    /* --- CSS cho Phân trang --- */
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
{{-- =================================================================
✨ KẾT THÚC KHỐI CSS ✨
================================================================== --}}

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Trang chủ</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $tentheloai }}</li>
    </ol>
</nav>

<h3 class="page-title">{{ $tentheloai }}</h3>

<div class="album py-3">
    <div class="container-fluid p-0">
        <div class="row">
            @if($truyen->isEmpty())
                <div class="col-12">
                    <div class="empty-state">
                        <i class="fa-solid fa-book-open"></i>
                        <p>Chưa có truyện nào thuộc thể loại này. Vui lòng quay lại sau!</p>
                    </div>
                </div>
            @else
                @foreach ($truyen as $key => $value)
                <div class="col-lg-3 col-md-4 col-6 mb-4 d-flex align-items-stretch">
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
                            <p class="card-text">{{ Str::limit(strip_tags($value->tomtattruyen), 75) }}</p>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}" class="btn btn-sm btn-outline-primary">Đọc ngay</a>
                            <small class="text-muted" title="Lượt xem"><i class="fas fa-eye me-1"></i>{{ $value->views }}</small>
                        </div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>
        
        {{-- Thêm phân trang nếu có --}}
        @if(method_exists($truyen, 'links'))
            <div class="d-flex justify-content-center mt-4">
                {{ $truyen->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection