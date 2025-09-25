@extends('layouts.app')

@section('content')

@include('layouts.nav')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Liệt Kê Chapter') }}</div>

                <div class="card-body">
                    @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                    @endif
                    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Tên Chapter</th>
      <th scope="col">Slug Chapter</th>
      <th scope="col">Tóm Tắt Chapter</th>
      <th scope="col">Thuộc Truyện</th>
      <th scope="col">Kích Hoạt</th>
      <th scope="col">Quản Lý</th>
      
    </tr>
  </thead>
  <tbody>
    @foreach ( $chapter as $key => $chap )
    <tr>
      <th scope="row">{{ $key }}</th>
      <td>{{ $chap->tieude_chapter }}</td>
      <td>{{ $chap->slug_chapter }}</td>
      <td>{{ $chap->tomtat_chapter }}</td>
      
      <td>{{ $chap->truyen->tentruyen }}</td>
      <td>
        @if($chap->kichhoat == 0)
        <span class="text text-success">Kích hoạt</span>
        @else
       <span class="text text-danger">Không kích hoạt</span>
        @endif
      </td>
      <td>
        <a href="{{ route('chapter.edit', $chap->id) }}" class="btn btn-primary">Sửa</a>
        <form action="{{ route('chapter.destroy', $chap->id) }}" method="POST">
            @method('DELETE')
            @csrf
            <button class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn xoá?')">Xoá</button>

        </form>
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
@endsection