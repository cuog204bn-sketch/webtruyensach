@extends('layouts.app')

@section('content')
{{-- @include('layouts.nav') --}}
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Cập Nhập Chapter Truyện') }}</div>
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
                    <form method="POST" action="{{ route('chapter.update', $chapter->id) }}">
                        @method('PUT')
                        @csrf
                        <div class="form-group">
                            <label for="exampleInputEmail1">Tên Chapter</label>
                            <input type="text" class="form-control" onkeyup="ChangeToSlug()" aria-describedby="emailHelp"
                                placeholder="Tên Chapter...." name="tieude_chapter" value="{{ $chapter->tieude_chapter }}" id="slug">

                        </div>
                         <div class="form-group">
                            <label for="exampleInputEmail1">Slug Chapter</label>
                            <input type="text" class="form-control" id="convert_slug" aria-describedby="emailHelp"
                                placeholder="Slug Danh Mục...." name="slug_chapter" value="{{$chapter->slug_chapter }}">

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Tóm Tắt Chapter</label>
                            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
                                placeholder="Mô Tả Chapter...." name="tomtat_chapter" value="{{$chapter->tomtat_chapter}}">

                        </div>
                         <div class="form-group">
                            <label for="exampleInputEmail1">Nội Dung Chapter</label>
                            <textarea name="noidung_chapter" id="noidung_chapter" class="form-control" rows="5" style="resize: none">{{$chapter->noidung_chapter}}</textarea>

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Thuộc Truyện</label>
                            <select name="id_truyen" class="custom-select">
                                @foreach ( $truyen as $key => $value )
                                  <option {{ $chapter->id_truyen==$value->id ? 'selected' : '' }} value="{{ $value->id }}">{{ $value->tentruyen }}</option>
                                @endforeach
                              
                               
                            </select>

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Trạng Thái Chapter</label>
                            <select name="kichhoat_chapter" class="custom-select">
                                @if ($chapter->kichhoat == 0)
                                <option selected value="0">Kích Hoạt</option>
                                <option value="1">Không Kích Hoạt</option>
                                @else
                                <option value="0">Kích Hoạt</option>
                                <option selected value="1">Không Kích Hoạt</option>
                                @endif
                            </select>

                        </div>
                        <button type="submit" class="btn btn-primary" name="themdanhmuc">Thêm</button>
                    </form>
                    

                </div>
            </div>
        </div>
    </div>
</div>
@endsection