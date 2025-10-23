@extends('layouts.app') {{-- Hoặc layout admin của bạn --}}

@section('content')

{{-- CSS "Admin Pro" (Giữ nguyên hoặc tùy chỉnh thêm nếu cần) --}}
<style>
    /* === Biến Màu & Font (Kế thừa từ layout) === */
    :root { /* Đảm bảo các biến này được định nghĩa đúng trong layout.blade.php */ }

    body {
        background-color: var(--bs-body-bg); /* Đổi sang biến Bootstrap nếu dùng layout Bootstrap */
        font-family: var(--bs-font-sans-serif);
    }

    /* === Card Styling Chung === */
    .card {
        border: 1px solid var(--border-color, #FADAE5);
        border-radius: 0.75rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        background-color: var(--card-bg, #ffffff);
    }
    .card-header {
        background-color: transparent;
        border-bottom: 1px solid var(--border-color, #FADAE5);
        font-weight: 600;
        font-size: 1rem;
        padding: 1rem 1.25rem;
        color: var(--text-dark, #212529);
        border-top-left-radius: calc(0.75rem - 1px);
        border-top-right-radius: calc(0.75rem - 1px);
    }
    .card-header i { margin-right: 0.5rem; color: var(--primary-color, #E75480); }
    .card-body { padding: 1.25rem; }

    /* === Stat Cards (Thẻ Thống kê) - ĐÃ SỬA LỖI CĂN CHỈNH === */
    .stat-card {
        border: 1px solid var(--border-color, #FADAE5);
        padding: 1.5rem;
        display: flex; /* Dùng flexbox */
        align-items: center; /* Căn giữa theo chiều dọc */
        justify-content: space-between; /* Đẩy icon và text ra hai bên */
        background-color: var(--card-bg, #ffffff);
        border-radius: 0.75rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.07);
    }
    .stat-card .stat-icon {
        font-size: 2rem; /* Giảm nhẹ kích thước icon */
        opacity: 0.7;
        padding: 12px;
        background-color: rgba(231, 84, 128, 0.1); /* Nền hồng mặc định */
        border-radius: 50%;
        width: 55px;
        height: 55px;
        display: flex; /* Căn giữa icon bên trong vòng tròn */
        align-items: center;
        justify-content: center;
        flex-shrink: 0; /* Ngăn icon bị co lại */
        margin-left: 1rem; /* Tạo khoảng cách với text */
        order: 2; /* Đảm bảo icon luôn ở bên phải */
    }
    .stat-card .stat-info {
        flex-grow: 1; /* Cho phép khối text co giãn */
        text-align: left; /* Căn trái text trong khối info */
        order: 1; /* Đảm bảo text luôn ở bên trái */
    }
    .stat-card .stat-info h5 { /* Số liệu */
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.1rem;
        color: var(--text-dark, #212529);
    }
    .stat-card .stat-info span { /* Tiêu đề */
        font-size: 0.8rem;
        color: var(--text-light, #6c757d);
        font-weight: 500;
        text-transform: uppercase;
        display: block; /* Cho tiêu đề xuống hàng nếu cần */
    }
    /* Màu icon theo ngữ cảnh (Giữ nguyên) */
    .stat-icon.text-primary { color: var(--primary-color, #E75480) !important; background-color: rgba(231, 84, 128, 0.1); }
    .stat-icon.text-success { color: #198754 !important; background-color: rgba(25, 135, 84, 0.1); }
    .stat-icon.text-info { color: #0dcaf0 !important; background-color: rgba(13, 202, 240, 0.1); }
    .stat-icon.text-warning { color: #ffc107 !important; background-color: rgba(255, 193, 7, 0.1); }

    /* === Danh sách Hoạt động Gần đây === */
    .list-group-flush .list-group-item { /* ... (Giữ nguyên) ... */ }
    .list-group-flush .list-group-item:last-child { /* ... (Giữ nguyên) ... */ }
    .list-group-item { /* ... (Giữ nguyên) ... */ }
    .list-group-item:hover { /* ... (Giữ nguyên) ... */ }
    .list-group-item .text-muted { /* ... (Giữ nguyên) ... */ }
    .list-group-item strong { /* ... (Giữ nguyên) ... */ }
    .list-group-item a { /* ... (Giữ nguyên) ... */ }
    .list-group-item a strong { /* ... (Giữ nguyên) ... */ }
    .list-group-item p.fst-italic { /* ... (Giữ nguyên) ... */ }

    /* === Bảng Top Lists === */
    .table-responsive { /* ... (Giữ nguyên) ... */ }
    .table { /* ... (Giữ nguyên) ... */ }
    .table thead th { /* ... (Giữ nguyên) ... */ }
    .table tbody th, .table tbody td { /* ... (Giữ nguyên) ... */ }
    .table tbody th { /* ... (Giữ nguyên) ... */ }
    .table tbody td.text-end { /* ... (Giữ nguyên) ... */ }
    .table-hover tbody tr:hover { /* ... (Giữ nguyên) ... */ }

    /* === Nút Lối tắt Nhanh === */
    .quick-actions .btn { /* ... (Giữ nguyên) ... */ }
     .quick-actions .btn i { /* ... (Giữ nguyên) ... */ }

    /* === Dark Mode Compatibility === */
    :root.dark-mode-active .card,
    :root.dark-mode-active .stat-card { background-color: var(--card-bg); border-color: var(--border-color); }
    :root.dark-mode-active .card-header { color: var(--text-dark); border-bottom-color: var(--border-color); }
    :root.dark-mode-active .card-header i { color: var(--primary-color); }
    :root.dark-mode-active .stat-card .stat-info h5 { color: var(--text-dark); }
    :root.dark-mode-active .stat-card .stat-info span { color: var(--text-light); }
    /* Giữ lại màu icon theo ngữ cảnh */
    :root.dark-mode-active .stat-icon.text-primary { /* ... */ }
    :root.dark-mode-active .stat-icon.text-success { /* ... */ }
    :root.dark-mode-active .stat-icon.text-info { /* ... */ }
    :root.dark-mode-active .stat-icon.text-warning { /* ... */ }
    :root.dark-mode-active .list-group-flush .list-group-item { border-color: var(--border-color); }
    :root.dark-mode-active .list-group-item:hover { background-color: rgba(255, 255, 255, 0.05); }
    :root.dark-mode-active .list-group-item strong,
    :root.dark-mode-active .list-group-item a { color: var(--primary-color); }
    :root.dark-mode-active .list-group-item .text-muted { color: var(--text-light) !important; }
    :root.dark-mode-active .list-group-item p.fst-italic { border-left-color: var(--border-color); }
    :root.dark-mode-active .table thead th { color: var(--text-light); border-bottom-color: var(--border-color); }
    :root.dark-mode-active .table tbody th,
    :root.dark-mode-active .table tbody td { color: var(--text-dark); border-top-color: var(--border-color); }
    :root.dark-mode-active .table tbody th { color: var(--text-light); }
    :root.dark-mode-active .table tbody td.text-end { color: var(--text-dark); }
    :root.dark-mode-active .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.08); }
</style>

<div class="container">
    {{-- Chào mừng Admin --}}
    <h3 class="mb-4">Chào mừng trở lại, {{ Auth::user()->name }}!</h3>

    {{-- HÀNG 1: THỐNG KÊ TỔNG QUAN --}}
    <div class="row">
        {{-- Card Tổng Truyện --}}
        <div class="col-xl-3 col-md-6">
            <div class="stat-card border-primary">
                <div class="stat-info text-end">
                    <h5>{{ number_format($totalTruyen) }}</h5>
                    <span>Tổng Truyện</span>
                </div>
                <div class="stat-icon text-primary">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>
        {{-- Card Tổng Chương --}}
        <div class="col-xl-3 col-md-6">
            <div class="stat-card border-success">
                <div class="stat-info text-end">
                    <h5>{{ number_format($totalChapter) }}</h5>
                    <span>Tổng Chương</span>
                </div>
                <div class="stat-icon text-success">
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>
        </div>
        {{-- Card Tổng User --}}
        <div class="col-xl-3 col-md-6">
            <div class="stat-card border-info">
                <div class="stat-info text-end">
                    <h5>{{ number_format($totalUsers) }}</h5>
                    <span>Tổng User</span>
                </div>
                <div class="stat-icon text-info">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
        {{-- Card Tổng Bình luận --}}
        <div class="col-xl-3 col-md-6">
            <div class="stat-card border-warning">
                <div class="stat-info text-end">
                    <h5>{{ number_format($totalComments) }}</h5>
                    <span>Tổng Bình Luận</span>
                </div>
                <div class="stat-icon text-warning">
                    <i class="fas fa-comments"></i>
                </div>
            </div>
        </div>
        {{-- Thêm Card Feedback nếu có --}}
        {{-- <div class="col-xl-3 col-md-6"> ... Total Feedback ... </div> --}}
    </div>

    {{-- HÀNG 2: HOẠT ĐỘNG GẦN ĐÂY & TOP LISTS --}}
    <div class="row mt-3">

        {{-- CỘT TRÁI: HOẠT ĐỘNG GẦN ĐÂY (Lớn hơn) --}}
        <div class="col-lg-8">
            {{-- Card Truyện Mới Nhất --}}
            <div class="card mb-4">
                <div class="card-header">Truyện Mới Thêm Gần Đây</div>
                <div class="card-body p-0"> {{-- p-0 để list group sát viền card --}}
                     <ul class="list-group list-group-flush">
                        @forelse($latestTruyen as $truyen)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <a href="{{ route('truyen.edit', $truyen->id) }}" class="text-decoration-none"><strong>{{ $truyen->tentruyen }}</strong></a>
                                    <small class="d-block text-muted">Tác giả: {{ $truyen->tacgia ?? 'N/A' }}</small>
                                </div>
                                <span class="text-muted">{{ $truyen->created_at->diffForHumans() }}</span>
                            </li>
                        @empty
                            <li class="list-group-item text-muted text-center">Chưa có truyện nào mới.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- Card Bình Luận Mới Nhất --}}
             <div class="card mb-4">
                <div class="card-header">Bình Luận Mới Nhất</div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($latestComments as $comment)
                            <li class="list-group-item">
                                <div>
                                    <strong>{{ $comment->user->fullname ?? 'Người dùng đã xóa' }}</strong> đã bình luận về truyện
                                    <a href="{{ url('xem-truyen/'.$comment->truyen->slugtruyen) }}#comment-text-{{$comment->id}}" target="_blank" class="text-decoration-none"><strong>{{ $comment->truyen->tentruyen ?? 'Truyện đã xóa' }}</strong></a>:
                                </div>
                                <p class="mb-1 fst-italic text-muted">"{{ Str::limit($comment->noidung, 100) }}"</p>
                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                {{-- Thêm nút duyệt/xóa nhanh nếu muốn --}}
                                {{-- <a href="#" class="btn btn-sm btn-outline-danger float-end">Xóa</a> --}}
                            </li>
                        @empty
                             <li class="list-group-item text-muted text-center">Chưa có bình luận nào mới.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

             {{-- Thêm Card User Mới Nhất --}}
             <div class="card mb-4">
                <div class="card-header">Người Dùng Mới Nhất</div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($latestUsers as $user)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-user me-2 text-info"></i> {{ $user->fullname }} ({{ $user->username }})</span>
                                <span class="text-muted">{{ $user->date_created ? \Carbon\Carbon::parse($user->date_created)->diffForHumans() : 'N/A' }}</span>
                            </li>
                        @empty
                             <li class="list-group-item text-muted text-center">Chưa có người dùng nào mới.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

        </div>

        {{-- CỘT PHẢI: TOP LISTS (Nhỏ hơn) --}}
        <div class="col-lg-4">
            {{-- Card Top Danh Mục --}}
            <div class="card mb-4">
                <div class="card-header">Top 5 Danh Mục Xem Nhiều</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0"> {{-- table-sm cho bảng nhỏ gọn hơn --}}
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Tên Danh Mục</th>
                                    <th scope="col" class="text-end">Lượt Xem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($top_danhmuc as $key => $danhmuc)
                                <tr>
                                    <th scope="row">{{ $key + 1 }}</th>
                                    <td>{{ $danhmuc->tendanhmuc }}</td>
                                    <td class="text-end fw-bold">{{ number_format($danhmuc->views) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Chưa có dữ liệu.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Card Top Truyện --}}
             <div class="card mb-4">
                <div class="card-header">Top 5 Truyện Xem Nhiều</div>
                <div class="card-body">
                   <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Tên Truyện</th>
                                    <th scope="col" class="text-end">Lượt Xem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($top_truyen as $key => $truyen)
                                <tr>
                                    <th scope="row">{{ $key + 1 }}</th>
                                    <td>{{ $truyen->tentruyen }}</td>
                                    <td class="text-end fw-bold">{{ number_format($truyen->views) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Chưa có dữ liệu.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Card Lối tắt nhanh (Tùy chọn) --}}
            <div class="card">
                <div class="card-header">Lối Tắt Nhanh</div>
                 <div class="card-body">
                     <a href="{{ route('truyen.create') }}" class="btn btn-primary d-block mb-2"><i class="fas fa-plus me-1"></i> Thêm Truyện Mới</a>
                     <a href="{{ route('chapter.create') }}" class="btn btn-success d-block mb-2"><i class="fas fa-plus me-1"></i> Thêm Chương Mới</a>
                     <a href="{{ route('danhmuc.create') }}" class="btn btn-info d-block mb-2 text-white"><i class="fas fa-plus me-1"></i> Thêm Danh Mục</a>
                     {{-- Thêm link quản lý bình luận nếu có route --}}
                     {{-- <a href="#" class="btn btn-warning d-block text-white"><i class="fas fa-comments me-1"></i> Quản lý Bình luận</a> --}}
                 </div>
            </div>

        </div>
    </div>
</div>
@endsection