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
    .current-image {
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        margin-top: 10px;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Cập Nhật Truyện') }}</div>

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

                    <form method="POST" action="{{ route('truyen.update', $truyen->id) }}" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="form-group">
                            <label>Tên Truyện</label>
                            <input type="text" class="form-control" onkeyup="ChangeToSlug()" name="tentruyen" value="{{ $truyen->tentruyen }}" id="slug">
                        </div>

                        <div class="form-group">
                            <label>Slug Truyện</label>
                            <input type="text" class="form-control" id="convert_slug" name="slugtruyen" value="{{ $truyen->slugtruyen }}">
                        </div>
                        
                        <div class="form-group">
                            <label>Tác Giả</label>
                            <input type="text" class="form-control" name="tacgia" value="{{ $truyen->tacgia }}">
                        </div>

                        <div class="form-group">
                            <label>Tóm Tắt Truyện</label>
                            <textarea class="form-control" rows="5" style="resize:none" name="tomtattruyen">{{ $truyen->tomtattruyen }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Từ Khóa</label>
                            <input type="text" class="form-control" name="tukhoa" value="{{ $truyen->tukhoa }}">
                        </div>

                        <div class="form-group">
                            <label>Hình Ảnh Hiện Tại</label>
                            <div>
                                <img class="current-image" src="{{ asset("public/uploads/truyen/$truyen->hinhanhtruyen") }}" alt="" width="100" height="120">
                            </div>
                            <label class="mt-3">Thay đổi hình ảnh (tùy chọn)</label>
                            <input type="file" class="form-control" name="hinhanhtruyen">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Danh Mục Truyện</label>
                                    <select name="danhmuctruyen" class="form-control custom-select">
                                        @foreach ($danhmuctruyen as $danhmuc)
                                        <option value="{{ $danhmuc->id }}" {{ $danhmuc->id == $truyen->id_danhmuc ? 'selected' : '' }}>
                                            {{ $danhmuc->tendanhmuc }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Thể Loại Truyện</label>
                                    <select name="theloai" class="form-control custom-select">
                                        @foreach ($theloai as $the)
                                        <option value="{{ $the->id }}" {{ $the->id == $truyen->id_theloai ? 'selected' : '' }}>
                                            {{ $the->tentheloai }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Loại Truyện</label>
                                    <select name="loaitruyen" class="form-control custom-select">
                                        <option value="truyentranh" {{ $truyen->loaitruyen == 'truyentranh' ? 'selected' : '' }}>Truyện Tranh</option>
                                        <option value="truyendoc" {{ $truyen->loaitruyen == 'truyendoc' ? 'selected' : '' }}>Truyện Đọc</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Trạng Thái</label>
                                    <select name="kichhoat" class="form-control custom-select">
                                        <option value="0" {{ $truyen->kichhoat == 0 ? 'selected' : '' }}>Kích Hoạt</option>
                                        <option value="1" {{ $truyen->kichhoat == 1 ? 'selected' : '' }}>Không Kích Hoạt</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Truyện Nổi Bật</label>
                                    <select name="truyennoibat" class="form-control custom-select">
                                        <option value="0" {{ $truyen->truyen_noibat == 0 ? 'selected' : '' }}>Truyện Mới</option>
                                        <option value="1" {{ $truyen->truyen_noibat == 1 ? 'selected' : '' }}>Truyện Nổi Bật</option>
                                        <option value="2" {{ $truyen->truyen_noibat == 2 ? 'selected' : '' }}>Truyện Xem Nhiều</option>
                                    </select>
                                </div>
                            </div>
                             <div class="col-md-6">
                                <div class="form-group">
                                    <label>Lượt Xem</label>
                                    <input type="text" class="form-control" name="luotxem" value="{{ $truyen->views }}">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" name="themtruyen">Cập Nhật Truyện</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection