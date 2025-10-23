@extends('../layout')

@section('content')

{{-- ✨ CSS TÙY CHỈNH CHO TRANG TÌM KIẾM NÂNG CAO ✨ --}}
{{-- ====================================================== --}}
{{-- ✨ BẮT ĐẦU CSS CHO TRANG TÌM KIẾM NÂNG CAO ✨ --}}
{{-- ====================================================== --}}
<style>
    /* === Biến Màu & Font (Kế thừa từ layout) === */
    :root { /* Đảm bảo các biến màu hồng được định nghĩa ở layout */ }
     body { background-color: var(--bg-body); font-family: var(--bs-font-sans-serif); }

    /* === Breadcrumb (Nhất quán) === */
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


    /* === Cột Bộ lọc (Sidebar) === */
    .filter-sidebar {
        position: sticky;
        top: 80px; /* Điều chỉnh dựa trên chiều cao navbar + khoảng trống */
        align-self: flex-start; /* Ngăn cột filter bị kéo dài */
    }
    .filter-card {
        background: var(--card-bg, #ffffff);
        border-radius: 12px;
        border: 1px solid var(--border-color, #FADAE5);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        padding: 1.5rem; /* Giảm padding một chút */
    }
    .filter-title {
        font-size: 1.1rem; /* Nhỏ hơn chút */
        font-weight: 700;
        margin-bottom: 1.5rem; /* Tăng khoảng cách dưới */
        color: var(--primary-color, #E75480); /* Màu hồng */
        border-bottom: 2px solid var(--border-color, #FADAE5);
        padding-bottom: 0.75rem;
        display: block; /* Cho border chạy hết chiều ngang */
    }
    .filter-title i { margin-right: 8px; }

    /* --- Các Mục Lọc --- */
    .filter-section { margin-bottom: 1.75rem; } /* Tăng khoảng cách giữa các mục */
    .filter-section:last-of-type { margin-bottom: 1rem; } /* Giảm margin mục cuối */

    .filter-section h6 {
        font-weight: 600; /* Đậm hơn */
        margin-bottom: 0.8rem;
        color: var(--text-dark, #212529); /* Màu chữ đậm hơn */
        font-size: 0.9rem;
        text-transform: uppercase; /* Viết hoa */
        letter-spacing: 0.5px;
    }

    /* --- Checkbox Thể loại --- */
    .filter-scrollable { /* Vùng cuộn cho thể loại */
        max-height: 220px;
        overflow-y: auto;
        padding-right: 10px; /* Thêm padding để thanh cuộn không che chữ */
        border: 1px solid var(--border-color); /* Thêm viền nhẹ */
        border-radius: 8px;
        padding: 10px;
        background-color: #fcfcfc; /* Nền hơi khác biệt */
    }
     /* Tùy chỉnh thanh cuộn (cho Webkit browsers) */
    .filter-scrollable::-webkit-scrollbar { width: 6px; }
    .filter-scrollable::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 3px;}
    .filter-scrollable::-webkit-scrollbar-thumb { background: #ccc; border-radius: 3px;}
    .filter-scrollable::-webkit-scrollbar-thumb:hover { background: #aaa; }

    .filter-section .form-check { margin-bottom: 0.6rem; }
    .filter-section .form-check-label {
        font-size: 0.9rem;
        color: var(--text-dark); /* Màu chữ đậm hơn */
        cursor: pointer;
    }
    .filter-section .form-check-input {
        cursor: pointer;
        border-color: var(--border-color); /* Màu viền checkbox */
    }
    .filter-section .form-check-input:checked {
        background-color: var(--primary-color); /* Màu nền khi check */
        border-color: var(--primary-color);
    }
    .filter-section .form-check-input:focus {
        box-shadow: 0 0 0 0.2rem rgba(231, 84, 128, 0.25); /* Màu focus hồng */
    }

    /* --- Radio Tình trạng --- */
    .filter-section input[type="radio"] { cursor: pointer; }

    /* --- Select Sắp xếp --- */
    .filter-section .form-select {
        font-size: 0.9rem;
        border-radius: 8px;
        border-color: var(--border-color);
    }
    .filter-section .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(231, 84, 128, 0.25); /* Màu focus hồng */
    }

    /* --- Nút bấm Lọc/Đặt lại --- */
    .filter-card .btn {
        font-size: 0.9rem;
        font-weight: 600;
        padding: 0.6rem;
        border-radius: 8px;
    }
    .filter-card .btn-primary { /* Nút Áp dụng */
        /* Màu tự động lấy từ --primary-color */
    }
    .filter-card .btn-outline-secondary { /* Nút Đặt lại */
        color: var(--text-light);
        border-color: var(--border-color);
    }
     .filter-card .btn-outline-secondary:hover {
        background-color: var(--border-color);
        color: var(--text-dark);
     }


    /* === Cột Kết quả === */
    .results-column .page-title { /* Tiêu đề "Kết quả lọc" */
        font-size: 1.5rem; /* Nhỏ hơn chút */
        font-weight: 700;
        margin-bottom: 1.5rem; /* Giảm margin */
        color: var(--text-dark);
        border-bottom: none; /* Bỏ border dưới */
        padding-bottom: 0;
        display: block; /* Chiếm hết chiều ngang */
    }

    /* --- Styling Card Kết quả (Tái sử dụng) --- */
    .story-listing-section { padding-top: 0; }
    .story-card {
        background: var(--card-bg, #ffffff); border-radius: 12px;
        border: 1px solid var(--border-color, #e9ecef);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: all 0.3s ease;
        height: 100%; display: flex; flex-direction: column; overflow: hidden;
    }
    .story-card:hover {
        transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        border-color: rgba(231, 84, 128, 0.5); /* Border hồng mờ khi hover */
    }
    .story-card .card-img-wrapper { position: relative; overflow: hidden; aspect-ratio: 3 / 4; }
    .story-card .card-img-top { display: block; width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
    .story-card:hover .card-img-top { transform: scale(1.05); }
    .story-card .card-body { padding: 1rem; flex-grow: 1; display: flex; flex-direction: column; }
    .story-card .card-title { font-size: 1.05rem; font-weight: 600; margin-bottom: auto; padding-bottom: 0.5rem; }
    .story-card .card-title a {
        text-decoration: none; color: var(--text-dark); display: -webkit-box;
        -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color 0.2s ease;
    }
    .story-card .card-title a:hover { color: var(--primary-color); }
    .story-card .card-footer {
        background: none; border-top: 1px solid #f0f0f0; padding: 0.75rem 1rem;
        display: flex; justify-content: space-between; align-items: center; margin-top: auto;
    }
    .card-footer .btn-group .btn { font-size: 0.8rem; padding: 0.25rem 0.6rem; }
    .card-footer .views-count { display: inline-flex; align-items: center; color: var(--text-light); background-color: transparent !important; cursor: default; padding: 0.25rem 0; }
    .card-footer .views-count i { margin-right: 4px; color: var(--text-light); }

    /* --- Thông báo không có kết quả --- */
    .no-results-card {
        background-color: var(--card-bg); border-radius: 12px;
        border: 1px dashed var(--border-color); padding: 2.5rem; text-align: center; color: var(--text-light);
    }
    .no-results-card i { font-size: 3rem; margin-bottom: 1rem; display: block; color: #ced4da; }

    /* --- Phân trang --- */
    .pagination .page-item .page-link {
        border-radius: 50% !important; margin: 0 3px; border: none; color: var(--primary-color);
        background-color: var(--card-bg); box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .pagination .page-item.active .page-link {
        background-color: var(--primary-color); color: #fff; box-shadow: 0 2px 5px rgba(231, 84, 128, 0.3);
    }
    .pagination .page-item.disabled .page-link { color: #adb5bd; background-color: #f8f9fa; box-shadow: none; }

    /* --- Dark Mode Compatibility --- */
    :root.dark-mode-active .filter-card {
        background-color: var(--card-bg); border-color: var(--border-color);
    }
    :root.dark-mode-active .filter-title { color: var(--primary-color); border-bottom-color: var(--border-color); }
    :root.dark-mode-active .filter-section h6 { color: var(--text-light); }
    :root.dark-mode-active .filter-scrollable { background-color: var(--bg-body); border-color: var(--border-color); }
    :root.dark-mode-active .filter-section .form-check-label { color: var(--text-dark); }
    :root.dark-mode-active .filter-section .form-check-input { background-color: var(--card-bg); border-color: var(--border-color); }
    :root.dark-mode-active .filter-section .form-check-input:checked { background-color: var(--primary-color); border-color: var(--primary-color); }
    :root.dark-mode-active .filter-section .form-select { background-color: var(--card-bg); border-color: var(--border-color); color: var(--text-dark); }
    :root.dark-mode-active .filter-card .btn-outline-secondary { color: var(--text-light); border-color: var(--border-color); }
    :root.dark-mode-active .filter-card .btn-outline-secondary:hover { background-color: var(--border-color); color: var(--text-dark); }
    :root.dark-mode-active .results-column .page-title { color: var(--text-dark); }
    /* Story card và pagination tự động đổi màu theo biến CSS */

</style>
{{-- ====================================================== --}}
{{-- ✨ KẾT THÚC CSS CHO TRANG TÌM KIẾM NÂNG CAO ✨ --}}
{{-- ====================================================== --}}
{{-- ✨ KẾT THÚC CSS ✨ --}}

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mt-4">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Trang chủ</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tìm kiếm nâng cao</li>
  </ol>
</nav>

<div class="row">
    {{-- CỘT BỘ LỌC --}}
    <div class="col-lg-3">
        <div class="filter-card sticky-top" style="top: 80px;"> {{-- sticky-top để giữ bộ lọc khi cuộn --}}
            <h4 class="filter-title"><i class="fas fa-filter me-2"></i>Bộ Lọc</h4>
            <form action="{{ route('advanced.search') }}" method="GET">

                {{-- Lọc theo Thể loại --}}
                <div class="filter-section">
                    <h6>Thể Loại</h6>
                    <div style="max-height: 200px; overflow-y: auto; padding-right: 10px;"> {{-- Scroll nếu quá nhiều thể loại --}}
                        @foreach ($theloai as $item)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="theloai[]" value="{{ $item->id }}" id="theloai_{{ $item->id }}"
                                {{ in_array($item->id, $selectedTheloaiIds) ? 'checked' : '' }}>
                            <label class="form-check-label" for="theloai_{{ $item->id }}">
                                {{ $item->tentheloai }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Lọc theo Tình trạng --}}
                <div class="filter-section">
                    <h6>Tình Trạng</h6>
                     <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="status_all" value="" {{ !$selectedStatus ? 'checked' : '' }}>
                        <label class="form-check-label" for="status_all">Tất cả</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="status_ongoing" value="ongoing" {{ $selectedStatus == 'ongoing' ? 'checked' : '' }}>
                        <label class="form-check-label" for="status_ongoing">Đang ra</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="status_completed" value="completed" {{ $selectedStatus == 'completed' ? 'checked' : '' }}>
                        <label class="form-check-label" for="status_completed">Hoàn thành</label>
                    </div>
                </div>

                {{-- Sắp xếp --}}
                <div class="filter-section">
                    <h6>Sắp xếp theo</h6>
                    <select class="form-select" name="sort_by">
                        <option value="newest" {{ $sortBy == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="views" {{ $sortBy == 'views' ? 'selected' : '' }}>Xem nhiều</option>
                        {{-- <option value="rating" {{ $sortBy == 'rating' ? 'selected' : '' }}>Đánh giá cao</option> --}}
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-2">Áp Dụng</button>
                <a href="{{ route('advanced.search') }}" class="btn btn-outline-secondary w-100 mt-2">Đặt lại</a>

            </form>
        </div>
    </div>

    {{-- CỘT KẾT QUẢ --}}
    <div class="col-lg-9">
        <h3 class="page-title mb-4">Kết Quả Lọc</h3>

        <div class="story-listing-section pt-0">
            <div class="row">
                @if ($truyen->isEmpty())
                    <div class="col-12">
                        <div class="no-results-card">
                            <i class="fas fa-search"></i>
                            <p class="mb-0">Không tìm thấy truyện nào phù hợp với bộ lọc của bạn.</p>
                        </div>
                    </div>
                @else
                    @foreach ($truyen as $key => $value)
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-4 d-flex align-items-stretch">
                       {{-- TÁI SỬ DỤNG GIAO DIỆN STORY CARD TỪ CÁC TRANG KHÁC --}}
                        <div class="story-card">
                            <div class="card-img-wrapper">
                                <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}">
                                    {{-- Kiểm tra ảnh có tồn tại không --}}
                                    @if($value->hinhanhtruyen && file_exists(public_path('public/uploads/truyen/'.$value->hinhanhtruyen)))
<img class="card-img-top" src="{{ asset('public/uploads/truyen/'.$value->hinhanhtruyen) }}" alt="{{ $value->tentruyen }}">                                    @else
                                        {{-- Ảnh mặc định nếu không có hoặc bị lỗi --}}
                                        <img class="card-img-top" src="{{ asset('images/default_story.jpg') }}" alt="{{ $value->tentruyen }}">
                                    @endif
                                </a>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}" title="{{ $value->tentruyen }}">{{ $value->tentruyen }}</a>
                                </h5>
                            </div>
                            <div class="card-footer">
                                <div class="btn-group">
                                    <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}" class="btn btn-sm btn-outline-primary">Đọc Ngay</a>
                                </div>
                                <span class="views-count" title="Lượt xem"><i class="fas fa-eye"></i>{{ number_format($value->views) }}</span>
                            </div>
                        </div>
                       {{-- KẾT THÚC STORY CARD --}}
                    </div>
                    @endforeach
                @endif
            </div>

            {{-- PHÂN TRANG --}}
            @if ($truyen->hasPages())
            <div class="d-flex justify-content-center mt-4">
              {{ $truyen->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>
</div>

@endsection