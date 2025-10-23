@extends('layouts.app')

@section('content')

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
{{-- @include('layouts.nav') --}}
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