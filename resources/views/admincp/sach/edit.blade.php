@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Sửa Sách') }}</div>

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
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('sach.update', $sach->id) }}" enctype="multipart/form-data" id="formSuaSach">
                        @method('PUT')
                        @csrf
                        
                        <div class="form-group">
                            <label for="tensach">Tên Sách</label>
                            <input type="text" class="form-control" id="tensach" name="tensach" value="{{ old('tensach', $sach->tensach) }}">
                        </div>
                       
                        <div class="form-group">
                            <label for="tukhoa">Từ Khóa</label>
                            <input type="text" class="form-control" id="tukhoa" name="tukhoa" value="{{ old('tukhoa', $sach->tukhoa) }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="luotxem">Lượt Xem</label>
                            <input type="number" class="form-control" id="luotxem" name="luotxem" value="{{ old('luotxem', $sach->luotxem) }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="slug_sach">Slug Sách</label>
                            <input type="text" class="form-control" id="slug_sach" name="slug_sach" value="{{ old('slug_sach', $sach->slug_sach) }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="hinhanh_sach">Hình Ảnh Sách</label>
                            <input type="file" class="form-control-file" id="hinhanh_sach" name="hinhanh_sach">
                            @if($sach->hinhanh_sach)
                                <div class="mt-2">
                                    <img src="{{ asset('public/uploads/sach/'.$sach->hinhanh_sach) }}" alt="{{ $sach->tensach }}" width="100px" height="100px" style="object-fit: cover; border-radius: 0.35rem;">
                                    <p class="text-muted small mt-1">Ảnh hiện tại</p>
                                </div>
                            @endif
                        </div>
                        <div class="form-group">
                        <label for="file_sach">File Sách (PDF)</label>
                        <input type="file" class="form-control-file @error('file_sach') is-invalid @enderror" id="file_sach" name="file_sach" accept=".pdf">
                        <small class="form-text text-muted">Để trống nếu không muốn thay đổi file PDF hiện tại.</small>
                        @error('file_sach')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        {{-- Hiển thị link file PDF hiện tại nếu có --}}
                        @if($sach->file_sach)
                            <div class="mt-2">
                                <p>File hiện tại:
                                    <a href="{{ asset('public/uploads/sach_files/'.$sach->file_sach) }}" target="_blank">{{ $sach->file_sach }}</a>
                                </p>
                            </div>
                        @endif
                    </div>
                        <div class="form-group">
                            <label for="tomtat_sach">Tóm Tắt Sách</label>
                            <textarea id="tomtat_sach" class="form-control" rows="5" name="tomtat_sach">{{ old('tomtat_sach', $sach->tomtat_sach) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="noidung_sach">Nội Dung Sách</label>
                            <textarea id="noidung_sach" class="form-control" rows="5" name="noidung_sach">{{ old('noidung_sach', $sach->noidung_sach) }}</textarea>
                        </div>
                      
                        <div class="form-group">
                            <label for="kichhoat">Kích Hoạt</label>
                            <select name="kichhoat" class="custom-select" id="kichhoat">
                                <option value="0" {{ old('kichhoat', $sach->kichhoat) == 0 ? 'selected' : '' }}>Kích Hoạt</option>
                                <option value="1" {{ old('kichhoat', $sach->kichhoat) == 1 ? 'selected' : '' }}>Không Kích Hoạt</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" name="capnhatsach">Cập Nhật Sách</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
<script>
// Hàm khởi tạo CKEditor
function initCKEditor() {
    if (typeof CKEDITOR === 'undefined') {
        return;
    }
    
    try {
        CKEDITOR.replace('tomtat_sach', { height: 200, toolbar: [['Source', '-', 'Bold', 'Italic'], ['NumberedList', 'BulletedList'], ['Link', 'Unlink']] });
        CKEDITOR.replace('noidung_sach', { height: 400 }); // Toolbar đầy đủ mặc định
    } catch (error) {
        console.error('Lỗi khi khởi tạo CKEditor:', error);
    }
}

// Hàm cập nhật giá trị từ CKEditor vào textarea
function updateCKEditorValues() {
    for (var instance in CKEDITOR.instances) {
        CKEDITOR.instances[instance].updateElement();
    }
}

// Script chuyển đổi slug
function ChangeToSlug() {
    var title = document.getElementById('tensach').value;
    var slug = title.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[đĐ]/g, 'd').replace(/([^0-9a-z-\s])/g, '').replace(/(\s+)/g, '-').replace(/-+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('slug_sach').value = slug;
}

// Chạy các script sau khi DOM đã tải xong
document.addEventListener('DOMContentLoaded', function() {
    initCKEditor();
    document.getElementById('tensach').addEventListener('input', ChangeToSlug);
    var form = document.getElementById('formSuaSach');
    if (form) {
        form.addEventListener('submit', function(e) {
            updateCKEditorValues();
        });
    }
});
</script>
@endsection