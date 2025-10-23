@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Thêm Sách') }}</div>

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

                    <form method="POST" action="{{ route('sach.store') }}" enctype="multipart/form-data" id="formThemSach">
                        @csrf
                        <div class="form-group">
                            <label for="tensach">Tên Sách</label>
                            <input type="text" class="form-control" id="tensach" placeholder="Tên Sách...." 
                                   name="tensach" value="{{ old('tensach') }}">
                        </div>
                       
                        <div class="form-group">
                            <label for="tukhoa">Từ Khóa</label>
                            <input type="text" class="form-control" id="tukhoa" placeholder="Từ Khóa...." 
                                   name="tukhoa" value="{{ old('tukhoa') }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="luotxem">Lượt Xem</label>
                            <input type="number" class="form-control" id="luotxem" placeholder="Lượt Xem...." 
                                   name="luotxem" value="{{ old('luotxem') }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="slug_sach">Slug Sách</label>
                            <input type="text" class="form-control" id="slug_sach" placeholder="Slug Sách...." 
                                   name="slug_sach" value="{{ old('slug_sach') }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="hinhanh_sach">Hình Ảnh Sách</label>
                            <input type="file" class="form-control-file" id="hinhanh_sach" name="hinhanh_sach">
                        </div>
                        <div class="form-group">
                        <label for="file_sach">File Sách (PDF)</label>
                        <input type="file" class="form-control-file @error('file_sach') is-invalid @enderror" id="file_sach" name="file_sach" accept=".pdf">
                        <small class="form-text text-muted">Chọn file PDF của sách.</small>
                         @error('file_sach')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                        <div class="form-group">
                            <label for="tomtat_sach">Tóm Tắt Sách</label>
                            <textarea id="tomtat_sach" class="form-control" rows="5" name="tomtat_sach">{{ old('tomtat_sach') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="noidung_sach">Nội Dung Sách</label>
                            <textarea id="noidung_sach" class="form-control" rows="5" name="noidung_sach">{{ old('noidung_sach') }}</textarea>
                        </div>
                      
                        <div class="form-group">
                            <label for="kichhoat">Kích Hoạt</label>
                            <select name="kichhoat" class="custom-select" id="kichhoat">
                                <option value="0" selected>Kích Hoạt</option>
                                <option value="1">Không Kích Hoạt</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" name="themsach">Thêm Sách</button>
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
    var form = document.getElementById('formThemSach');
    if (form) {
        form.addEventListener('submit', function() {
            for (var instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }
        });
    }
});
</script>
@endsection