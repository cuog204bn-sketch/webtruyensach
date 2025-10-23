@extends('layouts.app')

@section('content')
{{-- @include('layouts.nav') --}}
<style>
    /* === General Admin Page Styling === */
body {
    background-color: #f4f7f6; /* Light gray background */
    font-family: 'Inter', sans-serif; /* Consistent font if available */
}

.container {
    padding-top: 2rem; /* Add some space at the top */
}

/* === Card Styling (Consistent across pages) === */
.card {
    border: none;
    border-radius: 0.75rem;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    margin-bottom: 2rem;
}

.card-header {
    background-color: #ffffff;
    border-bottom: 1px solid #dee2e6;
    font-weight: 600;
    font-size: 1.1rem;
    padding: 1rem 1.5rem;
    color: #212529;
    border-top-left-radius: 0.75rem;
    border-top-right-radius: 0.75rem;
}

.card-body {
    padding: 2rem; /* More padding inside the card */
}

/* === Form Styling (for create.blade.php & edit.blade.php) === */
.form-group {
    margin-bottom: 1.5rem; /* Space between form fields */
}

.form-group label {
    font-weight: 500;
    color: #495057; /* Slightly darker label text */
    margin-bottom: 0.5rem;
    display: block; /* Ensure label takes full width */
}

.form-control,
.custom-select { /* Style both text inputs and selects */
    border-radius: 0.35rem; /* Slightly less rounded corners */
    border: 1px solid #ced4da;
    padding: 0.6rem 0.9rem; /* Adjust padding */
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    height: auto; /* Allow height to adjust naturally */
}
.form-control:focus,
.custom-select:focus {
    border-color: #86b7fe; /* Bootstrap focus blue */
    outline: 0;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

textarea.form-control {
    min-height: 120px; /* Set a minimum height for textareas */
}

/* === Button Styling (Primary action button) === */
.btn-primary {
    font-weight: 500;
    padding: 0.6rem 1.5rem;
    border-radius: 0.35rem;
    transition: background-color 0.2s ease;
}
.btn-primary:hover {
    background-color: #0b5ed7; /* Darker blue on hover */
    border-color: #0a58ca;
}

/* === Table Styling (for index.blade.php) === */
.table-responsive { /* Add this class around your table if needed */
    border: 1px solid #dee2e6;
    border-radius: 0.5rem;
    overflow: hidden;
}

.table {
    margin-bottom: 0;
}

.table thead th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    color: #6c757d;
    padding: 0.75rem 1rem;
    letter-spacing: 0.5px;
    vertical-align: middle; /* Align header text vertically */
}

.table tbody th, /* Row number */
.table tbody td {
    vertical-align: middle;
    padding: 0.9rem 1rem; /* Increase row padding slightly */
    border-top: 1px solid #dee2e6;
    color: #212529;
}
.table tbody th {
    text-align: center;
    width: 50px;
    color: #6c757d;
}

/* Status Text Styling */
.table .text-success {
    font-weight: 500;
    color: #198754 !important; /* Ensure Bootstrap success color */
}
.table .text-danger {
    font-weight: 500;
    color: #dc3545 !important; /* Ensure Bootstrap danger color */
}

/* Action Buttons in Table */
.table td form {
    display: inline-block; /* Make forms sit side-by-side */
    margin-left: 5px; /* Add space between buttons */
}
.table td .btn {
    padding: 0.25rem 0.6rem; /* Smaller buttons in table */
    font-size: 0.8rem;
}
.table td .btn-primary {
    /* Optional: Specific style for edit button */
}
.table td .btn-danger {
    /* Optional: Specific style for delete button */
}

/* === Alert Styling (Success/Error messages) === */
.alert {
    border-radius: 0.35rem;
    margin-bottom: 1.5rem; /* Add space below alerts */
}
.alert ul {
    margin-bottom: 0; /* Remove default margin from list in errors */
    padding-left: 1.5rem; /* Add padding to error list */
}
</style>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Thêm Chapter Truyện') }}</div>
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
                    <form method="POST" action="{{ route('chapter.store') }}">
                        @csrf
                        <div class="form-group">
                            <label for="exampleInputEmail1">Tên Chapter</label>
                            <input type="text" class="form-control" onkeyup="ChangeToSlug()" aria-describedby="emailHelp"
                                placeholder="Tên Chapter...." name="tieude_chapter" value="{{ old('tieude_chapter') }}" id="slug">

                        </div>
                         <div class="form-group">
                            <label for="exampleInputEmail1">Slug Chapter</label>
                            <input type="text" class="form-control" id="convert_slug" aria-describedby="emailHelp"
                                placeholder="Slug Danh Mục...." name="slug_chapter" value="{{ old('slug_chapter') }}">

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Tóm Tắt Chapter</label>
                            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
                                placeholder="Mô Tả Chapter...." name="tomtat_chapter" value="{{ old('tomtat_chapter') }}">

                        </div>
                         <div class="form-group">
                            <label for="exampleInputEmail1">Nội Dung Chapter</label>
                            <textarea name="noidung_chapter" id="noidung_chapter" class="form-control" rows="5" style="resize: none"></textarea>

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Thuộc Truyện</label>
                            <select name="id_truyen" class="custom-select">
                                @foreach ( $truyen as $key => $value )
                                  <option value="{{ $value->id }}">{{ $value->tentruyen }}</option>
                                @endforeach
                              
                               
                            </select>

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Trạng Thái Chapter</label>
                            <select name="kichhoat_chapter" class="custom-select">
                                <option value="0">Kích Hoạt</option>
                                <option value="1">Không Kích Hoạt</option>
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