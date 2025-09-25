<div class="container">
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <!-- <a class="navbar-brand" href="#">Navbar</a>
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button> -->
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Admin</a>
                        <!-- </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#">Quản Lý Danh Mục</a>
                                    </li> -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Quản Lý Danh Mục
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('danhmuc.create') }}">Thêm Danh
                                    Mục</a></li>
                            <li><a class="dropdown-item" href="{{ route('danhmuc.index') }}">Liệt Kê
                                    Danh Mục</a></li>
                        </ul>

                    </li>
                      <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Thể Loại
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('theloai.create') }}">Thêm Thể Loại
                                    </a></li>
                            <li><a class="dropdown-item" href="{{ route('theloai.index') }}">Liệt Kê Thể Loại
                                    </a></li>
                        </ul>

                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Quản Lý Truyện Sách
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('truyen.create') }}">Thêm
                                    Truyện
                                    Sách</a></li>
                            <li><a class="dropdown-item" href="{{ route('truyen.index') }}">Liệt Kê
                                    Truyện Sách</a></li>
                        </ul>

                    </li>
                       <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Chapter
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('chapter.create') }}">Thêm
                                    Chapter
                                    </a></li>
                            <li><a class="dropdown-item" href="{{ route('chapter.index') }}">Liệt Kê
                                    Chapter</a></li>
                        </ul>

                    </li>

                </ul>

                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>
</div>