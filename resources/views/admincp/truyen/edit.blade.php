@extends('layouts.app')

@section('content')
@include('layouts.nav')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Sửa Truyện') }}</div>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                <div class="card-body">
                    @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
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
                            <label for="exampleInputEmail1">Tên Truyện</label>
                            <input type="text" class="form-control" onkeyup="ChangeToSlug()" aria-describedby="emailHelp"
                                placeholder="Tên Truyện...." name="tentruyen" value="{{ ($truyen->tentruyen) }}" id="slug">

                        </div>
                         <div class="form-group">
                            <label for="exampleInputEmail1">Loại Truyện</label>
                            <select name="loaitruyen" class="custom-select">
                                 @if ($truyen->loaitruyen == 0)
                                <option selected value="truyentranh">Truyện Tranh</option>
                                <option value="truyendoc">Truyện Đọc</option>
                                @else
                                <option value="truyentranh">Truyện Tranh</option>
                                <option selected value="truyendoc">Truyện Đọc</option>
                                @endif
                            </select>

                        </div>
                         <div class="form-group">
                            <label for="exampleInputEmail1">Từ Khóa</label>
                            <input type="text" class="form-control" onkeyup="ChangeToSlug()" aria-describedby="emailHelp"
                                placeholder="Từ Khóa...." name="tukhoa" value="{{ ($truyen->tukhoa) }}" id="slug">

                        </div>
                        
                        <div class="form-group">
                            <label for="exampleInputEmail1">Lượt Xem</label>
                            <input type="text" class="form-control" onkeyup="ChangeToSlug()" aria-describedby="emailHelp"
                                placeholder="Lượt Xem...." name="luotxem" value="{{ ($truyen->views) }}" id="slug">

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Tác Giả</label>
                            <input type="text" class="form-control"  aria-describedby="emailHelp"
                                placeholder="Tên Tác Giả...." name="tacgia" value="{{ ($truyen->tacgia) }}" >

                        </div>
                         <div class="form-group">
                            <label for="exampleInputEmail1">Slug Truyện</label>
                            <input type="text" class="form-control" id="convert_slug" aria-describedby="emailHelp"
                                placeholder="Slug Truyện...." name="slugtruyen" value="{{ ($truyen->slugtruyen) }}">

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Hình Ảnh Truyện</label>
                            <input type="file" class="form-control-file"  
                                 name="hinhanhtruyen">
                            <img src="{{ asset("public/uploads/truyen/$truyen->hinhanhtruyen") }}" alt="" width="100px" height="100px">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Tóm Tắt Truyện</label>
                            <textarea class="form-control" rows="5" style="resize:none" name="tomtattruyen" id="">{{ $truyen->tomtattruyen }}</textarea>

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Danh Mục Truyện</label>
                            <select name="danhmuctruyen" class="custom-select">
                                @foreach ( $danhmuctruyen as $key => $danhmuc )
                                <option {{ $danhmuc->id == $truyen->id_danhmuc ? 'selected' : '' }} value="{{ $danhmuc->id }}">{{ $danhmuc->tendanhmuc }}</option>
                                @endforeach
                                
                               
                            </select>

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Thể Loại Truyện</label>
                            <select name="theloai" class="custom-select">
                                @foreach ( $theloai as $key => $the )
                                <option {{ $the->id == $truyen->id_theloai ? 'selected' : '' }} value="{{ $the->id }}">{{ $the->tentheloai }}</option>
                                @endforeach
                                
                               
                            </select>

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Trạng Thái Truyện</label>
                            <select name="kichhoat" class="custom-select">
                                 @if ($truyen->kichhoat == 0)
                                <option selected value="0">Kích Hoạt</option>
                                <option value="1">Không Kích Hoạt</option>
                                @else
                                <option value="0">Kích Hoạt</option>
                                <option selected value="1">Không Kích Hoạt</option>
                                @endif
                            </select>

                        </div>
                        <button type="submit" class="btn btn-primary" name="themtruyen">Sửa</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection