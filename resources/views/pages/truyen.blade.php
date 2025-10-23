@extends('../layout')

@section('content')

{{-- ... (CSS và phần chi tiết truyện giữ nguyên) ... --}}
<style>
    :root {
        --primary-color: #E75480; /* <-- SỬA MÀU HỒNG */
        --text-dark: #212529;
        --text-light: #6c757d;
        --bg-body: #FFF5F7; /* <-- SỬA MÀU HỒNG */
        --border-color: #FADAE5; /* <-- SỬA MÀU HỒNG */
        --card-bg: #ffffff;
    }
    /* --- Breadcrumb --- */
    .breadcrumb {
        background-color: var(--card-bg);
        padding: 0.85rem 1.25rem;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
    }
    .breadcrumb-item a { text-decoration: none; color: var(--text-light); }
    .breadcrumb-item a:hover { color: var(--primary-color); }
    .breadcrumb-item.active { color: var(--text-dark); font-weight: 600; }
    .breadcrumb-item + .breadcrumb-item::before {
        content: "\f054"; font-family: "Font Awesome 6 Free"; font-weight: 900;
        color: var(--text-light); padding: 0 0.75rem;
    }
    /* --- Khung Chi Tiết Truyện --- */
    .story-details-card {
        background-color: var(--card-bg);
        border-radius: 12px;
        border: 1px solid var(--border-color);
        padding: 1.5rem;
    }
    .story-cover {
        border-radius: 8px;
        width: 100%;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .story-info-list { list-style: none; padding: 0; margin: 0; }
    .story-info-list li {
        display: flex; justify-content: space-between;
        padding: 0.75rem 0; border-bottom: 1px solid #f0f0f0;
    }
    .story-info-list li:last-child { border-bottom: none; }
    .story-info-list .info-label { font-weight: 600; }
    .story-info-list .info-value a { text-decoration: none; color: var(--primary-color); }
    .action-buttons { margin-top: 1rem; display: flex; flex-wrap: wrap; gap: 10px; }
    /* --- Các Tiêu đề Mục & Nội dung --- */
    .section-title { font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem; }
    .section-divider { margin: 2.5rem 0; }
    .summary-content { line-height: 1.8; color: var(--text-light); }
    /* --- Danh Sách Chương --- */
    .chapter-list { list-style: none; padding: 0; column-count: 3; column-gap: 20px; }
    .chapter-list li a {
        display: block; padding: 8px 12px; text-decoration: none;
        color: var(--text-dark); border-radius: 6px; transition: all 0.2s ease-in-out;
    }
    .chapter-list li a:hover {
        background-color: #FFF0F5; color: var(--primary-color); transform: translateX(5px); /* <-- SỬA MÀU HỒNG */
    }
    /* --- CSS cho "Truyện Cùng Danh Mục" --- */
    .related-story-card {
        position: relative; border-radius: 12px; overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: all 0.3s ease;
        display: block; height: 100%;
    }
    .related-story-card:hover { transform: translateY(-8px); box-shadow: 0 12px 28px rgba(0,0,0,0.15); }
    .related-story-card .card-img-top {
        width: 100%; height: 240px; object-fit: cover; transition: transform 0.4s ease;
    }
    .related-story-card:hover .card-img-top { transform: scale(1.08); }
    .related-story-card .card-overlay {
        position: absolute; bottom: 0; left: 0; right: 0; padding: 1.5rem 1rem 1rem 1rem;
        background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0) 100%);
    }
    .related-story-card .card-title {
        font-size: 1rem; font-weight: 600; color: #ffffff; margin-bottom: 0.25rem;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
    }
    .related-story-card .card-views { font-size: 0.8rem; color: rgba(255, 255, 255, 0.8); }
    /* --- CSS CHO SIDEBAR WIDGETS --- */
    .sidebar-widget {
        background-color: var(--card-bg, #ffffff); border-radius: 12px;
        border: 1px solid var(--border-color, #e9ecef); margin-bottom: 1.5rem;
        overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.04);
    }
    .sidebar-widget .widget-header {
        padding: 0.85rem 1.25rem; font-weight: 700; font-size: 1rem;
        color: var(--text-dark, #212529); background-color: #f8f9fa;
        border-bottom: 1px solid var(--border-color, #e9ecef); display: flex; align-items: center;
    }
    .widget-header::before {
        font-family: "Font Awesome 6 Free"; font-weight: 900; margin-right: 10px;
        color: var(--primary-color, #E75480); /* <-- SỬA MÀU HỒNG */
    }
    .widget-header.header-noibat::before { content: "\f005"; }
    .widget-header.header-xemnhieu::before { content: "\f06d"; }
    .widget-header.header-yeuthich::before { content: "\f004"; }
    .sidebar-widget .widget-body { padding: 1rem; }
    .widget-story-item {
        display: flex; align-items: flex-start; padding-bottom: 1rem;
        margin-bottom: 1rem; border-bottom: 1px solid #f0f0f0; position: relative;
    }
    .widget-story-item:last-child { margin-bottom: 0; padding-bottom: 0; border-bottom: none; }
    .widget-story-rank {
        font-size: 1.5rem; font-weight: 700; color: #ced4da;
        width: 40px; flex-shrink: 0; line-height: 1; transition: color 0.3s ease;
    }
    .widget-story-item:hover .widget-story-rank { color: var(--primary-color, #E75480); } /* <-- SỬA MÀU HỒNG */
    .widget-story-image img {
        width: 60px; height: 80px; object-fit: cover; border-radius: 6px;
        margin-right: 15px; transition: transform 0.3s ease;
    }
    .widget-story-item:hover .widget-story-image img { transform: scale(1.08); }
    .widget-story-title a {
        text-decoration: none; color: var(--text-dark, #212529); font-weight: 600;
        font-size: 0.95rem; line-height: 1.4; transition: color 0.2s ease-in-out;
    }
    .widget-story-item:hover .widget-story-title a { color: var(--primary-color, #E75480); } /* <-- SỬA MÀU HỒNG */
    .average-rating-display {
    display: flex;
    align-items: center;
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 1rem;
}
.star-rating-summary {
    position: relative;
    display: inline-block;
    font-size: 1.5rem;
    color: #d3d3d3; /* Màu sao rỗng */
}
.star-rating-summary::before {
    content: "★★★★★";
}
.star-rating-summary .star-rating-filled {
    position: absolute;
    top: 0;
    left: 0;
    white-space: nowrap;
    overflow: hidden;
    color: #f5c518; /* Màu sao đầy */
}
.star-rating-summary .star-rating-filled::before {
    content: "★★★★★";
}
.average-rating-display .rating-count {
    font-size: 0.9rem;
    color: var(--text-light);
    margin-left: 10px;
}

/* Form để người dùng đánh giá */
.user-rating-form {
    background-color: #f9f9f9;
    padding: 1rem;
    border-radius: 8px;
    border: 1px solid var(--border-color);
}
.user-rating-form .rating-message {
    font-weight: 600;
    margin-bottom: 0.5rem;
}
.rating-input-group {
    display: inline-block;
}
.rating-input-group > input { /* Ẩn các radio button */
    display: none;
}
.rating-input-group > label {
    cursor: pointer;
    font-size: 1.8rem;
    color: #d3d3d3;
    transition: color 0.2s;
}
.rating-input-group > label::before {
    content: "\f005"; /* Font Awesome star */
    font-family: "Font Awesome 6 Free";
    font-weight: 900;
}
/* CSS cho hiệu ứng hover */
.rating-input-group:not(:hover) > input:checked ~ label,
.rating-input-group:hover > input:hover ~ label {
    color: #f5c518;
}
/* Đảo ngược thứ tự sao để hover từ trái sang phải */
.rating-input-group > input:checked + label:hover,
.rating-input-group > input:checked ~ label:hover,
.rating-input-group > label:hover ~ input:checked ~ label,
.rating-input-group > input:checked ~ label:hover ~ label {
    color: #f5c518;
}
/* Đảo ngược thứ tự hiển thị của label */
.rating-input-group {
    direction: rtl;
}
.rating-input-group > label {
    direction: ltr;

}
/* ... (Giữ nguyên CSS cũ khác) ... */

/* ==================================== */
/* ✨ CSS NÂNG CẤP CHO DANH SÁCH THÔNG TIN TRUYỆN ✨ */
/* ==================================== */
.story-info-list {
    list-style: none;
    padding: 0;
    margin: 1rem 0 0 0; /* Thêm margin top */
}

.story-info-list li {
    display: flex;
    /* justify-content: space-between; Bỏ justify để label và value gần nhau hơn */
    align-items: center; /* Căn giữa theo chiều dọc */
    padding: 0.8rem 0; /* Tăng nhẹ padding */
    border-bottom: 1px dashed #e9ecef; /* Border nét đứt nhẹ nhàng hơn */
    font-size: 0.95rem; /* Điều chỉnh kích thước chữ chung */
}

.story-info-list li:last-child {
    border-bottom: none;
}

/* --- Nhãn (Label) --- */
.story-info-list .info-label {
    font-weight: 500; /* Giảm độ đậm */
    color: var(--text-light); /* Màu xám nhạt */
    min-width: 90px; /* Đặt độ rộng tối thiểu để căn chỉnh */
    margin-right: 15px; /* Khoảng cách giữa label và value */
    display: inline-flex; /* Để icon và text thẳng hàng */
    align-items: center;
}
/* Thêm icon cho từng label */
.story-info-list .info-label::before {
    font-family: "Font Awesome 6 Free"; /* Hoặc Solid nếu cần */
    font-weight: 900; /* Hoặc 400 cho regular */
    margin-right: 8px; /* Khoảng cách giữa icon và text */
    color: var(--primary-color); /* Màu icon */
    font-size: 0.9em; /* Kích thước icon nhỏ hơn chữ */
    width: 1.2em; /* Đảm bảo icon chiếm đủ không gian */
    text-align: center;
}
/* Định nghĩa icon cho từng label (Bạn có thể đổi icon) */
.story-info-list li:nth-child(1) .info-label::before { content: "\f007"; } /* Icon User (Tác giả) */
.story-info-list li:nth-child(2) .info-label::before { content: "\f07c"; } /* Icon Folder (Danh mục) */
.story-info-list li:nth-child(3) .info-label::before { content: "\f02b"; } /* Icon Tag (Thể loại) */
.story-info-list li:nth-child(4) .info-label::before { content: "\f12d"; } /* Icon Book/Spine (Loại truyện) */
.story-info-list li:nth-child(5) .info-label::before { content: "\f06e"; } /* Icon Eye (Lượt xem) */
.story-info-list li:nth-child(6) .info-label::before { content: "\f017"; } /* Icon Clock (Ngày đăng) */


/* --- Giá trị (Value) --- */
.story-info-list .info-value {
    font-weight: 500;
    color: var(--text-dark);
    text-align: left; /* Căn trái */
    flex-grow: 1; /* Cho phép value chiếm phần còn lại */
}

/* Style riêng cho các link (Danh mục, Thể loại) */
.story-info-list .info-value a {
    text-decoration: none;
    color: var(--primary-color);
    background-color: rgba(231, 84, 128, 0.1); /* <-- SỬA MÀU HỒNG */
    padding: 0.2rem 0.6rem; /* Padding nhỏ */
    border-radius: 4px; /* Bo góc nhẹ */
    font-size: 0.85rem; /* Chữ nhỏ hơn */
    font-weight: 500;
    transition: all 0.2s ease;
    display: inline-block; /* Để padding hoạt động đúng */
    margin-right: 5px; /* Khoảng cách nếu có nhiều link */
    margin-bottom: 3px;
}

.story-info-list .info-value a:hover {
    background-color: var(--primary-color);
    color: white;
}

/* Style cho badge (Loại truyện) */
.story-info-list .info-value .badge {
    font-size: 0.8rem;
    padding: 0.3em 0.6em;
}
/* ==================================== */
/* ✨ KẾT THÚC CSS NÂNG CẤP ✨ */
/* ==================================== */
/* ... (giữ nguyên CSS cũ) ... */

/* ==================================== */
/* ✨ CSS MỚI CHO HIỂN THỊ TAGS ✨ */
/* ==================================== */
.story-tags-container {
    margin-top: 1rem; /* Khoảng cách phía trên */
    padding-top: 1rem;
    border-top: 1px dashed #e9ecef; /* Ngăn cách nhẹ */
}
.story-tags-label {
    font-weight: 600;
    color: var(--text-light);
    margin-right: 10px;
    font-size: 0.9rem;
}
.story-tag-link {
    display: inline-block;
    background-color: #e9ecef; /* Màu nền xám nhạt */
    color: var(--text-dark); /* Màu chữ tối */
    padding: 0.3rem 0.8rem; /* Padding */
    border-radius: 15px; /* Bo tròn nhiều */
    font-size: 0.8rem; /* Chữ nhỏ */
    font-weight: 500;
    text-decoration: none;
    margin-right: 6px; /* Khoảng cách giữa các tag */
    margin-bottom: 6px; /* Khoảng cách dòng nếu nhiều tag */
    transition: all 0.2s ease;
}
.story-tag-link:hover {
    background-color: var(--primary-color); /* Đổi nền hồng khi hover */
    color: white; /* Đổi chữ trắng khi hover */
}
.story-tag-link i { /* Icon tag nhỏ (tùy chọn) */
    margin-right: 4px;
    font-size: 0.7em;
}
/* ... (Giữ nguyên CSS cũ khác) ... */

/* ==================================== */
/* ✨ CSS NÂNG CẤP CHO DANH SÁCH CHƯƠNG ✨ */
/* ==================================== */
.chapter-list {
    list-style: none;
    padding: 0;
    margin-top: 1rem; /* Thêm khoảng cách trên */
    column-count: 3; /* Giữ 3 cột */
    column-gap: 25px; /* Tăng khoảng cách cột */
    border: 1px solid var(--border-color, #e9ecef); /* Thêm viền nhẹ */
    border-radius: 8px; /* Bo góc */
    padding: 1rem; /* Thêm padding bên trong */
    background-color: #fcfcfc; /* Nền hơi khác biệt */
}

/* Style cho từng mục chương */
.chapter-list li {
    margin-bottom: 0.5rem; /* Khoảng cách giữa các dòng */
    /* Break inside avoid giúp tránh ngắt dòng giữa chừng khi chia cột */
    -webkit-column-break-inside: avoid;
            page-break-inside: avoid;
                 break-inside: avoid;
}

.chapter-list li a {
    display: block;
    padding: 0.5rem 0.8rem; /* Điều chỉnh padding */
    text-decoration: none;
    color: var(--text-dark); /* Màu chữ tối */
    border-radius: 6px;
    font-size: 0.9rem; /* Chữ nhỏ hơn một chút */
    transition: all 0.2s ease-in-out;
    border-bottom: 1px solid transparent; /* Chuẩn bị cho border hover */
    white-space: nowrap; /* Ngăn xuống dòng */
    overflow: hidden; /* Giấu phần text thừa */
    text-overflow: ellipsis; /* Hiển thị dấu ... */
}

/* Hiệu ứng Hover */
.chapter-list li a:hover {
    background-color: rgba(231, 84, 128, 0.08); /* <-- SỬA MÀU HỒNG */
    color: var(--primary-color);
    /* transform: translateX(5px); Bỏ hiệu ứng translate */
    border-bottom: 1px solid rgba(231, 84, 128, 0.2); /* <-- SỬA MÀU HỒNG */
}
.chapter-list {
    list-style: none;
    padding: 0;
    margin-top: 1rem;
    /* column-count: 3; */ /* <-- Bỏ hoặc comment dòng này */
    /* column-gap: 25px; */ /* <-- Bỏ hoặc comment dòng này */
    border: 1px solid var(--border-color, #e9ecef);
    border-radius: 8px;
    padding: 1rem;
    background-color: #fcfcfc;
}
.pagination .page-item .page-link {
        border-radius: 50% !important; margin: 0 3px; border: none; color: var(--primary-color);
        background-color: var(--card-bg); box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        min-width: 38px; /* Đảm bảo nút tròn đều */
        height: 38px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 0.9rem;
    }
    .pagination .page-item.active .page-link {
        background-color: var(--primary-color); color: #fff; box-shadow: 0 2px 5px rgba(231, 84, 128, 0.3);
    }
    .pagination .page-item.disabled .page-link { color: #adb5bd; background-color: #f8f9fa; box-shadow: none; cursor: default; }
    .pagination .page-link:hover {
         background-color: #f8f9fa; /* Màu nền hover nhẹ */
    }
     .pagination .page-item.active .page-link:hover {
        background-color: var(--primary-color); /* Giữ nguyên màu nền active khi hover */
    }
/* ==================================== */
/* ✨ KẾT THÚC CSS NÂNG CẤP ✨ */
/* ==================================== */

/* ... (Giữ nguyên CSS cũ khác) ... */
</style>
<div id="rating-alert-container" style="position: fixed; top: 100px; right: 20px; z-index: 1050;"></div>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="{{ url('danh-muc/'.$truyen->danhmuctruyen->slugdanhmuc) }}">{{ $truyen->danhmuctruyen->tendanhmuc }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $truyen->tentruyen }}</li>
    </ol>
</nav>

<div class="row">
    {{-- CỘT NỘI DUNG CHÍNH --}}
    <div class="col-lg-9">
        {{-- ... (Phần chi tiết truyện giữ nguyên) ... --}}
        <div class="story-details-card">
            <div class="row">
                <div class="col-md-4">
                    <img class="story-cover" src="{{ asset('public/uploads/truyen/'.$truyen->hinhanhtruyen) }}" alt="{{ $truyen->tentruyen }}">
                </div>
                <div class="col-md-8">
                    <h2 class="mb-3">{{ $truyen->tentruyen }}</h2>
                    <ul class="story-info-list">
                        <li><span class="info-label">Tác Giả</span> <span class="info-value">{{ $truyen->tacgia }}</span></li>
                        <li><span class="info-label">Danh Mục</span> <span class="info-value"><a href="{{ url('danh-muc/'.$truyen->danhmuctruyen->slugdanhmuc) }}">{{ $truyen->danhmuctruyen->tendanhmuc }}</a></span></li>
                        <li><span class="info-label">Thể Loại</span> <span class="info-value"><a href="{{ url('the-loai/'.$truyen->theloai->slug_theloai) }}">{{ $truyen->theloai->tentheloai }}</a></span></li>
                        <li><span class="info-label">Loại Truyện</span> <span class="info-value">@if($truyen->loaitruyen=='truyentranh')<span class="badge bg-danger">Truyện tranh</span>@else<span class="badge bg-primary">Truyện đọc</span>@endif</span></li>
                        <li><span class="info-label">Lượt Xem</span> <span class="info-value">{{ $truyen->views }}</span></li>
                        <li><span class="info-label">Ngày Đăng</span> <span class="info-value">{{ $truyen->created_at->diffForHumans() }}</span></li>
                    </ul>
                    @if (!empty($truyen->tukhoa))
                        <div class="story-tags-container">
                            <span class="story-tags-label"><i class="fas fa-tags"></i> Tags:</span>
                            @php
                                $tags = explode(',', $truyen->tukhoa);
                            @endphp
                            @foreach ($tags as $tag)
                                @php
                                    $trimmedTag = trim($tag);
                                    $tagSlug = Str::slug($trimmedTag);
                                @endphp
                                @if (!empty($trimmedTag))
                                    <a href="{{ url('tag/'.$tagSlug) }}" class="story-tag-link">
                                        {{ $trimmedTag }}
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @endif
                    <input type="hidden" value="{{$truyen->tentruyen}}" class="wishlist_title">
                    <input type="hidden" value="{{URL::current()}}" class="wishlist_url">
                    <input type="hidden" value="{{$truyen->id}}" class="wishlist_id">
                    <input type="hidden" value="{{ asset('public/uploads/truyen/'.$truyen->hinhanhtruyen) }}" class="wishlist_img">

                    {{-- ✨✨✨ KHỐI ACTION BUTTONS ĐÃ CẬP NHẬT ✨✨✨ --}}
                    <div class="action-buttons">
                        <button class="btn btn-outline-danger btn-thich_truyen"><i class="fa fa-heart"></i> Yêu thích</button>

                        {{-- NÚT THEO DÕI --}}
                        @auth('nguoidangtruyen')
                            @if ($isFollowing)
                                <button class="btn btn-outline-info" id="btn-toggle-follow" data-id="{{ $truyen->id }}" data-action="unfollow">
                                    <i class="fas fa-check"></i> Đang theo dõi
                                </button>
                            @else
                                <button class="btn btn-info" id="btn-toggle-follow" data-id="{{ $truyen->id }}" data-action="follow">
                                    <i class="fas fa-rss"></i> Theo dõi
                                </button>
                            @endif
                        @else
                            <a href="{{ route('dang-nhap') }}" class="btn btn-outline-info" title="Đăng nhập để theo dõi">
                                <i class="fas fa-rss"></i> Theo dõi
                            </a>
                        @endauth
                        {{-- KẾT THÚC NÚT THEO DÕI --}}

                       {{-- ✨ NÚT ĐỌC TIẾP ✨ --}}
    @if ($lastReadChapter)
        <a class="btn btn-warning" href="{{ url('xem-chapter/'.$truyen->slugtruyen.'/'.$lastReadChapter->slug_chapter) }}" title="Đọc tiếp {{ $lastReadChapter->tieude_chapter }}">
            <i class="fas fa-bookmark"></i> Đọc tiếp
        </a>
    @endif
    {{-- ✨ KẾT THÚC NÚT ĐỌC TIẾP ✨ --}}

    @if ($chapter_dau)
         {{-- Bỏ nút "Đọc từ đầu" nếu đã có nút "Đọc tiếp" để tránh rối --}}
         @if (!$lastReadChapter)
            <a class="btn btn-primary" href="{{ url('xem-chapter/'.$chapter_dau->truyen->slugtruyen.'/'.$chapter_dau->slug_chapter) }}">Đọc từ đầu</a>
         @endif
        <a class="btn btn-success" href="{{ url('xem-chapter/'.$chapter_moinhat->truyen->slugtruyen.'/'.$chapter_moinhat->slug_chapter) }}">Đọc mới nhất</a>
    @endif
</div>
                    {{-- ✨✨✨ KẾT THÚC KHỐI ACTION BUTTONS ✨✨✨ --}}

                    @if (!$chapter_dau)
                        <div class="alert alert-warning mt-3">Hiện tại chưa có chương nào để đọc.</div>
                    @endif
                </div>
            </div>
        </div>
<div class="average-rating-display mt-4">
            <div class="star-rating-summary">
                <div class="star-rating-filled" style="width: {{ ($averageRating / 5) * 100 }}%;"></div>
            </div>
            <strong class="ms-2">{{ $averageRating }} / 5</strong>
            <span class="rating-count">({{ $ratingCount }} lượt đánh giá)</span>
        </div>

        @auth('nguoidangtruyen')
        <div class="user-rating-form mt-3">
            <p class="rating-message">Bạn đánh giá truyện này:</p>
            <div class="rating-input-group" data-truyen-id="{{ $truyen->id }}">
                <input type="radio" id="star5" name="rating" value="5" {{ $userRating && $userRating->rating == 5 ? 'checked' : '' }} /><label for="star5"></label>
                <input type="radio" id="star4" name="rating" value="4" {{ $userRating && $userRating->rating == 4 ? 'checked' : '' }} /><label for="star4"></label>
                <input type="radio" id="star3" name="rating" value="3" {{ $userRating && $userRating->rating == 3 ? 'checked' : '' }} /><label for="star3"></label>
                <input type="radio" id="star2" name="rating" value="2" {{ $userRating && $userRating->rating == 2 ? 'checked' : '' }} /><label for="star2"></label>
                <input type="radio" id="star1" name="rating" value="1" {{ $userRating && $userRating->rating == 1 ? 'checked' : '' }} /><label for="star1"></label>
            </div>
        </div>
        @else
        <div class="alert alert-info mt-3">
            Vui lòng <a href="{{ route('dang-nhap') }}">đăng nhập</a> để đánh giá truyện này.
        </div>
        @endauth
        <hr class="section-divider">
        <h3 class="section-title">Tóm Tắt</h3>
        <div class="summary-content">{!! $truyen->tomtattruyen !!}</div>

        <hr class="section-divider">
        <h3 class="section-title">Danh Sách Chương</h3>
      <ul class="chapter-list">
    @forelse ($chapter as $key => $chap )
        {{-- ✨ THÊM KIỂM TRA ĐÃ ĐỌC ✨ --}}
        @php
            $isRead = $lastReadChapter && $chap->id <= $lastReadChapter->id;
        @endphp
        <li>
            <a href="{{ url('xem-chapter/'.$chap->truyen->slugtruyen.'/'.$chap->slug_chapter) }}" class="{{ $isRead ? 'text-muted fst-italic' : '' }}" title="{{ $isRead ? '(Đã đọc)' : '' }}">
                {{ $chap->tieude_chapter }}
            </a>
        </li>
    @empty
        <li>Hiện tại chưa có chương nào.</li>
    @endforelse
</ul>
@if ($chapter->hasPages()) {{-- Chỉ hiển thị nếu có nhiều hơn 1 trang --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $chapter->links('pagination::bootstrap-5') }}
    </div>
    @endif
        {{-- ================================================================= --}}
        {{-- ✨ [VỊ TRÍ MỚI] BẮT ĐẦU KHU VỰC BÌNH LUẬN ✨ --}}
        {{-- ================================================================= --}}
        <hr class="section-divider">
        <h3 class="section-title">Bình Luận</h3>

        <div class="comment-section">

            {{-- FORM GỬI BÌNH LUẬN (Giữ nguyên) --}}
            @auth('nguoidangtruyen')
                <div class="card mb-4">
                    <div class="card-body">
                        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
                        @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

                        <form action="{{ route('comment.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="truyen_id" value="{{ $truyen->id }}">
                            <div class="form-group">
                                <textarea class="form-control" name="noidung" rows="4" placeholder="Viết bình luận của bạn với tư cách {{ Auth::guard('nguoidangtruyen')->user()->fullname }}..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary mt-2">Gửi Bình Luận</button>
                        </form>
                    </div>
                </div>
            @endauth
            @guest('nguoidangtruyen')
                <div class="alert alert-info">
                    Vui lòng <a href="{{ route('dang-nhap') }}" class="fw-bold">đăng nhập</a> hoặc <a href="{{ route('dang-ky') }}" class="fw-bold">đăng ký</a> để có thể bình luận.
                </div>
            @endguest

            {{-- ======================================================== --}}
            {{-- ✨ DANH SÁCH BÌNH LUẬN (ĐÃ CẬP NHẬT) ✨ --}}
            {{-- ======================================================== --}}
            <div class="comment-list mt-4">
                @forelse ($truyen->comments as $comment)

                    @if ($comment->user)
                        <div class="d-flex mb-4">
                            <div class="flex-shrink-0 me-3">
                                <img class="rounded-circle" src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->fullname) }}&background=random&size=50" alt="{{ $comment->user->fullname }}">
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mt-0 mb-1">{{ $comment->user->fullname }}</h5>
                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>

                                {{-- Hiển thị nội dung bình luận --}}
                                <p class="mt-2 mb-0" id="comment-text-{{ $comment->id }}">
                                    {{ $comment->noidung }}
                                </p>

                                {{-- Form Sửa (ẩn) --}}
                                <div class="edit-form-container" id="edit-form-{{ $comment->id }}" style="display: none;">
                                    <textarea class="form-control mt-2" rows="3">{{ $comment->noidung }}</textarea>
                                    <button class="btn btn-sm btn-primary mt-2 btn-save-comment" data-id="{{ $comment->id }}">Lưu</button>
                                    <button class="btn btn-sm btn-secondary mt-2 btn-cancel-edit" data-id="{{ $comment->id }}">Hủy</button>
                                </div>

                                {{-- Nút Sửa/Xóa (Chỉ chủ nhân mới thấy) --}}
                                @if(Auth::guard('nguoidangtruyen')->check() && Auth::guard('nguoidangtruyen')->id() == $comment->user_id)
                                    <div class="comment-actions mt-2">
                                        <button class="btn btn-sm btn-outline-primary btn-edit-comment" data-id="{{ $comment->id }}">Sửa</button>

                                        <form action="{{ route('comment.destroy', $comment->id) }}" method="POST" class="d-inline ms-2">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc muốn xóa bình luận này?')">Xóa</button>
                                        </form>
                                    </div>
                                @endif

                            </div>
                        </div>
                    @else
                         {{-- (Phần "Người dùng đã bị xóa" giữ nguyên) --}}
                         <div class="d-flex mb-4">
                            <div class="flex-shrink-0 me-3"><img class="rounded-circle" src="https://ui-avatars.com/api/?name=?&background=random&size=50" alt="Đã xóa"></div>
                            <div class="flex-grow-1">
                                <h5 class="mt-0 mb-1 fst-italic text-muted">Người dùng đã bị xóa</h5>
                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                <p class="mt-2 mb-0 fst-italic text-muted">{{ $comment->noidung }}</p>
                            </div>
                        </div>
                    @endif
                @empty
                    <p>Chưa có bình luận nào. Hãy là người đầu tiên bình luận!</p>
                @endforelse
            </div>
        </div>
        {{-- ================================================================= --}}
        {{-- ✨ KẾT THÚC KHU VỰC BÌNH LUẬN ✨ --}}
        {{-- ================================================================= --}}


        <hr class="section-divider">
        <h3 class="section-title">Truyện Cùng Danh Mục</h3>
        <div class="row">
            @foreach ($cungdanhmuc as $key => $value)
                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}" class="related-story-card">
                        <img class="card-img-top" src="{{ asset('public/uploads/truyen/'.$value->hinhanhtruyen) }}" alt="{{ $value->tentruyen }}">
                        <div class="card-overlay">
                            <h5 class="card-title" title="{{ $value->tentruyen }}">{{ $value->tentruyen }}</h5>
                            <small class="card-views"><i class="fas fa-eye me-1"></i>{{ $value->views }}</small>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

    </div>

    {{-- CỘT SIDEBAR (Giữ nguyên) --}}
    <div class="col-lg-3">
        {{-- ... (Phần Sidebar giữ nguyên) ... --}}
        <div class="sidebar-widget">
            <h5 class="widget-header header-noibat">Truyện Nổi Bật</h5>
            <div class="widget-body">
                @foreach ($truyennoibat as $key => $nb)
                    <div class="widget-story-item">
                        <div class="widget-story-rank">{{ $key + 1 }}</div>
                        <div class="widget-story-image">
                            <a href="{{ url('xem-truyen/'.$nb->slugtruyen )}}"><img src="{{ asset('public/uploads/truyen/'.$nb->hinhanhtruyen) }}" alt="{{ $nb->tentruyen }}"></a>
                        </div>
                        <div class="widget-story-title">
                            <a href="{{ url('xem-truyen/'.$nb->slugtruyen )}}" title="{{ $nb->tentruyen }}">{{ $nb->tentruyen }}</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="sidebar-widget">
            <h5 class="widget-header header-xemnhieu">Truyện Xem Nhiều</h5>
            <div class="widget-body">
                @foreach ($truyenxemnhieu as $key => $xn)
                    <div class="widget-story-item">
                        <div class="widget-story-rank">{{ $key + 1 }}</div>
                        <div class="widget-story-image">
                             <a href="{{ url('xem-truyen/'.$xn->slugtruyen )}}"><img src="{{ asset('public/uploads/truyen/'.$xn->hinhanhtruyen) }}" alt="{{ $xn->tentruyen }}"></a>
                        </div>
                        <div class="widget-story-title">
                            <a href="{{ url('xem-truyen/'.$xn->slugtruyen )}}" title="{{ $xn->tentruyen }}">{{ $xn->tentruyen }}</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="sidebar-widget">
            <h5 class="widget-header header-yeuthich">Yêu Thích</h5>
            <div id="yeuthich" class="widget-body"></div>
        </div>
    </div>
</div>

@endsection
@push('scripts_custom')
<script>
$(document).ready(function() {

    // Khi nhấn nút "Sửa"
    $('.btn-edit-comment').on('click', function() {
        var commentId = $(this).data('id');
        // Ẩn nội dung text
        $('#comment-text-' + commentId).hide();
        // Ẩn các nút Sửa/Xóa
        $(this).closest('.comment-actions').hide();
        // Hiện form edit
        $('#edit-form-' + commentId).show();
    });

    // Khi nhấn nút "Hủy"
    $('.btn-cancel-edit').on('click', function() {
        var commentId = $(this).data('id');
        // Ẩn form edit
        $('#edit-form-' + commentId).hide();
        // Hiện lại nội dung text
        $('#comment-text-' + commentId).show();
        // Hiện lại các nút Sửa/Xóa
        $(this).closest('.flex-grow-1').find('.comment-actions').show();
    });

    // Khi nhấn nút "Lưu"
    $('.btn-save-comment').on('click', function() {
        var commentId = $(this).data('id');
        var editContainer = $('#edit-form-' + commentId);
        var newNoidung = editContainer.find('textarea').val();

        // Gửi AJAX
        $.ajax({
            url: "{{ url('/binh-luan') }}/" + commentId,
            type: 'POST', // Dùng POST và thêm _method: 'PUT'
            data: {
                _token: "{{ csrf_token() }}",
                _method: 'PUT',
                noidung: newNoidung
            },
            success: function(response) {
                // Cập nhật nội dung text
                $('#comment-text-' + commentId).text(response.noidung_moi);
                // Ẩn form
                editContainer.hide();
                // Hiện lại nội dung text
                $('#comment-text-' + commentId).show();
                // Hiện lại các nút Sửa/Xóa
                editContainer.closest('.flex-grow-1').find('.comment-actions').show();

                alert('Cập nhật thành công!');
            },
            error: function(xhr) {
                alert('Đã xảy ra lỗi. Vui lòng thử lại.');
                console.log(xhr.responseText);
            }
        });
    });
$('.rating-input-group input').on('change', function() {
        var rating = $(this).val();
        var truyen_id = $(this).closest('.rating-input-group').data('truyen-id');
        var _token = "{{ csrf_token() }}";

        // Gửi AJAX
        $.ajax({
            url: "{{ route('rating.store') }}",
            type: 'POST',
            data: {
                _token: _token,
                truyen_id: truyen_id,
                rating: rating
            },
            success: function(response) {
                // Cập nhật lại điểm trung bình
                var newWidth = (response.averageRating / 5) * 100;
                $('.star-rating-filled').css('width', newWidth + '%');
                $('.average-rating-display strong').text(response.averageRating + ' / 5');
                $('.rating-count').text('(' + response.ratingCount + ' lượt đánh giá)');

                // Hiển thị thông báo thành công
                showAlert('success', response.success);
            },
            error: function(xhr) {
                showAlert('danger', 'Đã xảy ra lỗi. Vui lòng thử lại.');
                console.log(xhr.responseText);
            }
        });
    });

    // Hàm hiển thị thông báo
    function showAlert(type, message) {
        var alert = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`;

        $('#rating-alert-container').html(alert);

        // Tự động đóng sau 5 giây
        setTimeout(function() {
            $('#rating-alert-container .alert').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);
    }
    // =============================================
    // ✨ BẮT ĐẦU CODE XỬ LÝ THEO DÕI ✨
    // =============================================
    $(document).on('click', '#btn-toggle-follow', function() {
        var button = $(this);
        var truyen_id = button.data('id');
        var action = button.data('action'); // 'follow' or 'unfollow'
        var url = (action === 'follow') ? "{{ route('truyen.follow') }}" : "{{ route('truyen.unfollow') }}";
        var _token = "{{ csrf_token() }}";

        // Thêm trạng thái loading cho nút
        button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Đang xử lý...');

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: _token,
                truyen_id: truyen_id
            },
            success: function(response) {
                if (response.status === 'followed') {
                    // Cập nhật button sang trạng thái "Đang theo dõi"
                    button.removeClass('btn-info').addClass('btn-outline-info');
                    button.html('<i class="fas fa-check"></i> Đang theo dõi');
                    button.data('action', 'unfollow');
                } else if (response.status === 'unfollowed') {
                    // Cập nhật button sang trạng thái "Theo dõi"
                    button.removeClass('btn-outline-info').addClass('btn-info');
                    button.html('<i class="fas fa-rss"></i> Theo dõi');
                    button.data('action', 'follow');
                }
                button.prop('disabled', false); // Bỏ trạng thái loading
            },
            error: function(xhr) {
                if(xhr.status === 401) { // Lỗi 401 (Chưa đăng nhập)
                    alert('Vui lòng đăng nhập để thực hiện chức năng này.');
                    window.location.href = "{{ route('dang-nhap') }}";
                } else {
                    alert('Đã xảy ra lỗi. Vui lòng thử lại.');
                    // Reset nút về trạng thái ban đầu nếu có lỗi
                    if(action === 'follow') {
                        button.prop('disabled', false).html('<i class="fas fa-rss"></i> Theo dõi');
                    } else {
                        button.prop('disabled', false).html('<i class="fas fa-check"></i> Đang theo dõi');
                    }
                }
            }
        });
    });
    // =============================================
    // ✨ KẾT THÚC CODE XỬ LÝ THEO DÕI ✨
    // =============================================

}); // Kết thúc $(document).ready()

</script>
@endpush