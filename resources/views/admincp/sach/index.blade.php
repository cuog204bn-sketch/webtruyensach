@extends('layouts.app')
@section('content')
<style>
    /* Thêm CSS để giới hạn chiều cao và thêm thanh cuộn cho nội dung HTML */
    .html-content-wrapper {
        max-height: 150px;
        overflow-y: auto;
        border: 1px solid #eee;
        padding: 10px;
        border-radius: 5px;
        background: #f9f9f9;
    }
</style>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Liệt Kê Sách') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Tên Sách</th>
                                    <th scope="col">Hình Ảnh</th>
                                    <th scope="col">Tóm Tắt (HTML)</th>
                                    <th scope="col">Trạng Thái</th>
                                    <th scope="col">Ngày Tạo</th>
                                    <th scope="col">Quản Lý</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list_sach as $key => $sh)
                                <tr>
                                    <th scope="row">{{ $key + 1 }}</th>
                                    <td>{{ $sh->tensach }}</td>
                                    <td>
                                        <img src="{{ asset('public/uploads/sach/'.$sh->hinhanh_sach) }}" alt="{{ $sh->tensach }}" width="80" height="80" style="object-fit: cover;">
                                    </td>
                                    <td>
                                        {{-- SỬ DỤNG {!! !!} ĐỂ RENDER HTML --}}
                                        {{-- Bọc trong div để không làm vỡ layout --}}
                                        <div class="html-content-wrapper">
                                            {!! $sh->tomtat_sach !!}
                                        </div>
                                    </td>
                                    <td>
                                       @if($sh->kichhoat == 0)
                                            <span class="badge bg-success text-white">Kích hoạt</span>
                                        @else
                                            <span class="badge bg-danger text-white">Không kích hoạt</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $sh->created_at->format('d/m/Y') }}<br>
                                        <small class="text-muted">{{ $sh->created_at->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('sach.edit', $sh->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                                            <form action="{{ route('sach.destroy', $sh->id) }}" method="POST" class="d-inline">
                                                @method('DELETE')
                                                @csrf
                                                <button class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xoá sách này?')">Xoá</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($list_sach->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $list_sach->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection