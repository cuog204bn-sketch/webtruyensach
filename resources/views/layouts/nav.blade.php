{{-- Cấu trúc mới cho menu dọc (sidebar) --}}
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">
            <i class="fa-solid fa-house"></i>
            Dashboard
        </a>
    </li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('nguoidangtruyen.index') }}">
        <i class="fa-solid fa-users"></i>
        Khách Hàng
    </a>
</li>
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-list"></i>
            Danh Mục
        </a>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('danhmuc.create') }}">Thêm Mới</a></li>
            <li><a class="dropdown-item" href="{{ route('danhmuc.index') }}">Liệt Kê</a></li>
        </ul>
    </li>

    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-tags"></i>
            Thể Loại
        </a>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('theloai.create') }}">Thêm Mới</a></li>
            <li><a class="dropdown-item" href="{{ route('theloai.index') }}">Liệt Kê</a></li>
        </ul>
    </li>

    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-book-open"></i>
            Truyện
        </a>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('truyen.create') }}">Thêm Mới</a></li>
            <li><a class="dropdown-item" href="{{ route('truyen.index') }}">Liệt Kê</a></li>
        </ul>
    </li>

    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-book"></i>
            Sách
        </a>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('sach.create') }}">Thêm Mới</a></li>
            <li><a class="dropdown-item" href="{{ route('sach.index') }}">Liệt Kê</a></li>
        </ul>
    </li>

    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-file-lines"></i>
            Chapter
        </a>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('chapter.create') }}">Thêm Mới</a></li>
            <li><a class="dropdown-item" href="{{ route('chapter.index') }}">Liệt Kê</a></li>
        </ul>
    </li>
</ul>