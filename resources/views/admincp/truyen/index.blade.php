@extends('layouts.app')
@section('content')
@include('layouts.nav')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Liệt Kê Truyện') }}</div>

                <div class="card-body">
                    @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                    @endif
                    <table class="table table-striped table-responsive">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Tên Truyện</th>
      <th scope="col">Loại Truyện</th>

      <th scope="col">Từ Khóa</th>
      <th scope="col">Tác Giả</th>
      <th scope="col">Lượt Xem</th>
      <th scope="col">Slug Truyện</th>
      {{-- <th scope="col">Tóm Tắt Truyện</th> --}}
      <th scope="col">Danh Mục Truyện</th>
       <th scope="col">Thể Loại Truyện</th>
      <th scope="col">Hình Ảnh</th>
      <th scope="col">Trạng Thái</th>
      <th scope="col">Ngày Tạo</th>
      <th scope="col">Ngày Cập Nhật</th>
      <th scope="col">Quản Lý</th>
      
    </tr>
  </thead>
  <tbody>
    @foreach ( $listtruyen as $key => $truyen )
    <tr>
      <th scope="row">{{ $key }}</th>
      <td>{{ $truyen->tentruyen }}</td>
<td>
    {{ $truyen->loaitruyen == 0 ? 'Truyện Tranh' : 'Truyện Đọc' }}
</td>  <td>{{ $truyen->tukhoa }}</td>
      <td>{{ $truyen->tacgia }}</td>
      <td>{{ $truyen->views }}</td>
      <td>{{ $truyen->slugtruyen }}</td>
      {{-- <td>{{ $truyen->tomtattruyen }}</td> --}}
      <td>{{ $truyen->danhmuctruyen->tendanhmuc }}</td>
        <td>{{ $truyen->theloai->tentheloai }}</td>

      <td><img src="{{ asset("public/uploads/truyen/$truyen->hinhanhtruyen") }}" alt="" width="100px" height="100px"></td>
      <td>
        @if($truyen->kichhoat == 0)
        <span class="text text-success">Kích hoạt</span>
        @else
       <span class="text text-danger">Không kích hoạt</span>
        @endif
      </td>
      
        <td>{{ $truyen->created_at }} - {{ $truyen->created_at->diffForHumans() }}</td>

        <td>
          @if ($truyen->updated_at!='')
          
        
          {{ $truyen->updated_at }} - {{ $truyen->updated_at->diffForHumans() }}
          @endif</td>
        <td>
          <td><a href="{{ route('truyen.edit', $truyen->id) }}" class="btn btn-primary">Sửa</a>
        <form action="{{ route('truyen.destroy', $truyen->id) }}" method="POST">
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