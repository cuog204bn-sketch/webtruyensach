@extends('layouts.app')

@section('content')
{{-- @include('layouts.nav') --}}
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Sửa Thể Loại') }}</div>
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
                    <form method="POST" action="{{ route('theloai.update', $theloai->id) }}"> 
                        @method('PUT') 
                        @csrf
                           
                        <div class="form-group">
                            <label for="exampleInputEmail1">Tên Thể Loại</label>
                            <input type="text" class="form-control" id="slug" onkeyup="ChangeToSlug()" aria-describedby="emailHelp"
                                placeholder="Tên Thể Loại...." name="tentheloai" value="{{ $theloai->tentheloai }}">

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Slug Thể Loại</label>
                            <input type="text" class="form-control" id="convert_slug" aria-describedby="emailHelp"
                                placeholder="Slug Thể Loại...." name="slug_theloai" value="{{ $theloai->slug_theloai }}">

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Mô Tả Thể Loại</label>
                            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
                                placeholder="Mô Tả Thể Loại...." name="mota_theloai" value="{{ $theloai->mota_theloai }}">

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Trạng Thái Thể Loại</label>
                            <select name="kichhoat" class="custom-select" >
                                @if ($theloai->kichhoat == 0)
                                <option selected value="0">Kích Hoạt</option>
                                <option value="1">Không Kích Hoạt</option>
                                @else
                                <option value="0">Kích Hoạt</option>
                                <option selected value="1">Không Kích Hoạt</option>
                                @endif
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" name="themtheloai">Sửa</button>
                    </form>
                    

                </div>
            </div>
        </div>
    </div>
</div>
@endsection