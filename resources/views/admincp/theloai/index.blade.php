@extends('layouts.app')
@section('content')
{{-- @include('layouts.nav') --}}
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Liệt Kê Thể Loại') }}</div>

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
      <th scope="col">Tên Thể Loại</th>
      <th scope="col">Slug Thể Loại</th>
      <th scope="col">Mô Tả</th>
      <th scope="col">Trạng Thái</th>
      <th scope="col">Quản Lý</th>
      
    </tr>
  </thead>
  <tbody>
    @foreach ( $theloaitruyen as $key => $theloai )
    <tr>
      <th scope="row">{{ $key }}</th>
      <td>{{ $theloai->tentheloai }}</td>
      <td>{{ $theloai->slug_theloai }}</td>
      <td>{{ $theloai->mota_theloai }}</td>
      <td>
        @if($theloai->kichhoat == 0)
        <span class="text text-success">Kích hoạt</span>
        @else
       <span class="text text-danger">Không kích hoạt</span>
        @endif
      </td>
      <td>
        <a href="{{ route('theloai.edit', $theloai->id) }}" class="btn btn-primary">Sửa</a>
        <form action="{{ route('theloai.destroy', $theloai->id) }}" method="POST">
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