@extends('layouts.app')
@section('content')
{{-- @include('layouts.nav') --}}
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Liệt Kê Danh Mục Truyện') }}</div>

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
      <th scope="col">Tên Danh Mục</th>
      <th scope="col">Slug Danh Mục</th>
      <th scope="col">Mô Tả</th>
      <th scope="col">Lượt xem</th> 
      <th scope="col">Trạng Thái</th>
      <th scope="col">Quản Lý</th>
      
    </tr>
  </thead>
  <tbody>
    @foreach ( $danhmuctruyen as $key => $danhmuc )
    <tr>
      <th scope="row">{{ $key }}</th>
      <td>{{ $danhmuc->tendanhmuc }}</td>
      <td>{{ $danhmuc->slugdanhmuc }}</td>
      <td>{{ $danhmuc->motadanhmuc }}</td>
      <td>{{ $danhmuc->views }}</td>
      <td>
        @if($danhmuc->kichhoat == 0)
        <span class="text text-success">Kích hoạt</span>
        @else
       <span class="text text-danger">Không kích hoạt</span>
        @endif
      </td>
      <td>
        <a href="{{ route('danhmuc.edit', $danhmuc->id) }}" class="btn btn-primary">Sửa</a>
        <form action="{{ route('danhmuc.destroy', $danhmuc->id) }}" method="POST">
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