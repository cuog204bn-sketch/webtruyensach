@extends('layouts.app')
@section('content')
{{-- @include('layouts.nav') --}}

{{-- DÁN KHỐI CSS "ADMIN PRO" VÀO ĐÂY --}}
<style>
    /* --- Ghi đè biến và Style tổng thể --- */
    :root {
        --primary-color: #007bff;
        --primary-rgb: 13, 110, 253;
        --text-dark: #212529;
        --text-light: #6c757d;
        --bg-body: #f8f9fa;
        --border-color: #e9ecef;
        --card-bg: #ffffff;
    }
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.05);
    }
    .card-header {
        background-color: var(--card-bg);
        border-bottom: 1px solid var(--border-color);
        font-weight: 700;
        font-size: 1.2rem;
        padding: 1rem 1.25rem;
    }
    .container, .container-fluid {
        animation: fadeIn 0.5s ease-out;
    }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    /* --- Bảng Danh Sách (index.blade.php) --- */
    .table thead th {
        background-color: #f8f9fa;
        border-bottom: 2px solid var(--border-color);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
    }
    .table td, .table th {
        vertical-align: middle;
    }
    .table tbody tr:hover {
        background-color: #f8f9fa;
    }
    .table img {
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    /* Badges trạng thái */
    .badge-status {
        padding: 5px 10px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.8rem;
    }
    .badge-success { background-color: rgba(40, 167, 69, 0.1); color: #19692c; }
    .badge-danger { background-color: rgba(220, 53, 69, 0.1); color: #842029; }

    /* --- Form (create.blade.php & edit.blade.php) --- */
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-group label {
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .form-control, .custom-select {
        border-radius: 8px;
        padding: 0.75rem 1rem;
        border: 1px solid #ced4da;
    }
    .form-control:focus, .custom-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.25rem rgba(var(--primary-rgb), 0.25);
    }
    .form-control-file {
        padding: 0.5rem;
    }

    /* --- Nút bấm --- */
    .btn {
        border-radius: 8px;
        font-weight: 600;
        padding: 0.6rem 1.2rem;
    }
</style>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Liệt Kê Truyện') }}</div>
                <div class="card-body">
                    @if (session('status'))
                    <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tên Truyện</th>
                                    <th>Hình Ảnh</th>
                                    <th>Loại Truyện</th>
                                    <th>Danh Mục</th>
                                    <th>Trạng Thái</th>
                                    <th>Nổi Bật</th>
                                    <th>Quản Lý</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ( $listtruyen as $key => $truyen )
                                <tr>
                                    <th scope="row">{{ $key + 1 }}</th>
                                    <td>{{ $truyen->tentruyen }}</td>
                                    <td><img src="{{ asset("public/uploads/truyen/$truyen->hinhanhtruyen") }}" alt="" width="80" height="100"></td>
                                    <td>{{ $truyen->loaitruyen == 'truyentranh' ? 'Truyện Tranh' : 'Truyện Đọc' }}</td>
                                    <td>{{ $truyen->danhmuctruyen->tendanhmuc }}</td>
                                    <td>
                                        @if($truyen->kichhoat == 0)
                                            <span class="badge-status badge-success">Kích hoạt</span>
                                        @else
                                            <span class="badge-status badge-danger">Tắt</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($truyen->truyen_noibat == 1)
                                            <span class="badge-status badge-success">Nổi Bật</span>
                                        @elseif($truyen->truyen_noibat == 2)
                                            <span class="badge-status badge-success">Xem Nhiều</span>
                                        @else
                                            <span class="text-muted">Không</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('truyen.edit', $truyen->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                                            <form action="{{ route('truyen.destroy', $truyen->id) }}" method="POST">
                                                @method('DELETE')
                                                @csrf
                                                <button class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xoá?')">Xoá</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection