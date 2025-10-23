@extends('layouts.app')

@section('content')
{{-- @include('layouts.nav') --}}
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Sửa Danh Mục Truyện') }}</div>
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
                    <form method="POST" action="{{ route('danhmuc.update', $danhmuc->id) }}"> 
                        @method('PUT') 
                        @csrf
                           
                        <div class="form-group">
                            <label for="exampleInputEmail1">Tên Danh Mục</label>
                            <input type="text" class="form-control" id="slug" onkeyup="ChangeToSlug()" aria-describedby="emailHelp"
                                placeholder="Tên Danh Mục...." name="tendanhmuc" value="{{ $danhmuc->tendanhmuc }}">

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Slug Danh Mục</label>
                            <input type="text" class="form-control" id="convert_slug" aria-describedby="emailHelp"
                                placeholder="Slug Danh Mục...." name="slugdanhmuc" value="{{ $danhmuc->slugdanhmuc }}">

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Mô Tả Danh Mục</label>
                            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
                                placeholder="Mô Tả Danh Mục...." name="motadanhmuc" value="{{ $danhmuc->motadanhmuc }}">

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Trạng Thái Danh Mục</label>
                            <select name="kichhoat" class="custom-select" >
                                @if ($danhmuc->kichhoat == 0)
                                <option selected value="0">Kích Hoạt</option>
                                <option value="1">Không Kích Hoạt</option>
                                @else
                                <option value="0">Kích Hoạt</option>
                                <option selected value="1">Không Kích Hoạt</option>
                                @endif
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" name="themdanhmuc">Sửa</button>
                    </form>
                    

                </div>
            </div>
        </div>
    </div>
</div>
@endsection