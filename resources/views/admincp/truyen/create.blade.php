@extends('layouts.app')

@section('content')
{{-- @include('layouts.nav') --}}

{{-- ============================================= --}}
{{-- ✨ CSS "ADMIN PRO" CHO GIAO DIỆN NHẤT QUÁN ✨ --}}
{{-- ============================================= --}}
<style>
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.05);
    }
    .card-header {
        background-color: #ffffff;
        border-bottom: 1px solid #e9ecef;
        font-weight: 700;
        font-size: 1.2rem;
        padding: 1rem 1.25rem;
    }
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
        border-color: #007bff;
        box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
    }
    .btn {
        border-radius: 8px;
        font-weight: 600;
        padding: 0.6rem 1.2rem;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Thêm Truyện Mới') }}</div>
                
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('truyen.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Tên Truyện</label>
                            <input type="text" class="form-control" onkeyup="ChangeToSlug()" name="tentruyen" value="{{ old('tentruyen') }}" id="slug" placeholder="Nhập tên truyện...">
                        </div>

                        <div class="form-group">
                            <label>Slug Truyện</label>
                            <input type="text" class="form-control" id="convert_slug" name="slugtruyen" value="{{ old('slugtruyen') }}" placeholder="Slug sẽ được tạo tự động...">
                        </div>
                        
                        <div class="form-group">
                            <label>Tác Giả</label>
                            <input type="text" class="form-control" name="tacgia" value="{{ old('tacgia') }}" placeholder="Nhập tên tác giả...">
                        </div>

                        <div class="form-group">
                            <label for="tomtat_chapter">Tóm Tắt Truyện</label>
                            <textarea id="tomtat_chapter" class="form-control" rows="5" style="resize:none" name="tomtattruyen">{{ old('tomtattruyen') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Từ Khóa</label>
                            <input type="text" class="form-control" name="tukhoa" value="{{ old('tukhoa') }}" placeholder="Ví dụ: kiếm hiệp, ngôn tình, ...">
                        </div>

                        <div class="form-group">
                            <label>Hình Ảnh Truyện</label>
                            <input type="file" class="form-control" name="hinhanhtruyen">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Danh Mục Truyện</label>
                                    <select name="danhmuctruyen" class="form-control custom-select">
                                        @foreach ($danhmuctruyen as $danhmuc)
                                        <option value="{{ $danhmuc->id }}">{{ $danhmuc->tendanhmuc }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Thể Loại Truyện</label>
                                    <select name="theloai" class="form-control custom-select">
                                        @foreach ($theloai as $the)
                                        <option value="{{ $the->id }}">{{ $the->tentheloai }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                {{-- ✨ ĐOẠN MÃ BỊ LỖI ĐÃ ĐƯỢC SỬA LẠI ✨ --}}
                                <div class="form-group">
                                    <label>Loại Truyện</label>
                                    <select name="loaitruyen" class="form-control custom-select">
                                        <option value="truyentranh">Truyện Tranh</option>
                                        <option value="truyendoc">Truyện Đọc</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Kích Hoạt</label>
                                    <select name="kichhoat" class="form-control custom-select">
                                        <option value="0">Kích Hoạt</option>
                                        <option value="1">Không Kích Hoạt</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Truyện Nổi Bật</label>
                                    <select name="truyennoibat" class="form-control custom-select">
                                        <option value="0">Truyện Mới</option>
                                        <option value="1">Truyện Nổi Bật</option>
                                        <option value="2">Truyện Xem Nhiều</option>
                                    </select>
                                </div>
                            </div>
                             <div class="col-md-6">
                                <div class="form-group">
                                    <label>Lượt Xem (Tùy chọn)</label>
                                    <input type="text" class="form-control" name="luotxem" value="{{ old('luotxem', '0') }}" placeholder="Mặc định là 0">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" name="themtruyen">Thêm Truyện</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection