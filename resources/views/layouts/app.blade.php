<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Quản Lý</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    {{-- =================================================================
    ✨ BẮT ĐẦU KHỐI CSS "ADMIN PRO" CHO TOÀN BỘ LAYOUT ✨
    ================================================================== --}}
    <style>
        :root {
            --primary-color: #007bff;
            --primary-rgb: 13, 110, 253;
            --sidebar-bg: #ffffff;
            --body-bg: #f8f9fa;
            --border-color: #e9ecef;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--body-bg);
        }
        #app {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .admin-wrapper {
            display: flex;
            flex-grow: 1;
        }
        /* --- Sidebar --- */
        .admin-sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            padding: 1.5rem 1rem;
            flex-shrink: 0;
        }
        .admin-sidebar .nav-link {
            font-weight: 600;
            color: #495057;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }
        .admin-sidebar .nav-link i {
            width: 20px;
            margin-right: 15px;
            font-size: 0.9rem;
        }
        .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active {
            background-color: #eef2ff;
            color: var(--primary-color);
        }
        .admin-sidebar .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .admin-sidebar .dropdown-item:active {
            background-color: var(--primary-color);
        }

        /* --- Main Content --- */
        .main-content {
            flex-grow: 1;
            padding: 2rem;
            overflow-y: auto;
        }

        /* --- Main Navbar (Top) --- */
        .navbar-main {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
            border-bottom: 1px solid var(--border-color);
        }
    </style>
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light navbar-main">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                    Admin Dashboard
                </a>
                {{-- User Dropdown --}}
                <ul class="navbar-nav ms-auto">
                    @guest
                        {{-- Login/Register links --}}
                    @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                <i class="fa-solid fa-user-circle me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                            </div>
                        </li>
                    @endguest
                </ul>
            </div>
        </nav>

        <div class="admin-wrapper">
            {{-- Sidebar --}}
            <aside class="admin-sidebar">
                @include('layouts.nav')
            </aside>

            {{-- Main Content --}}
            <main class="main-content">
                @yield(section: 'content')
            </main>
        </div>
    </div>
<script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>


<script>
var url='{{ env("APP_URL") }}';
        var options = {
            filebrowserImageBrowseUrl: '/laravel-filemanager?type=Images',
            filebrowserImageUploadUrl: '/laravel-filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: '/laravel-filemanager?type=Files',
            filebrowserUploadUrl: '/laravel-filemanager/upload?type=Files&_token='
        };
    </script>
<script>
    //  CKEDITOR.replace('noidung_chapter',options);
    // CKEDITOR.replace('ckeditor_truyen',options)
    // CKEDITOR.replace('ckeditor_sach',options);

   </script>
     <script type="text/javascript">
 
    function ChangeToSlug()
        {
            var slug;
         
            //Lấy text từ thẻ input title 
            slug = document.getElementById("slug").value;
            slug = slug.toLowerCase();
            //Đổi ký tự có dấu thành không dấu
                slug = slug.replace(/á|à|ả|ạ|ã|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ/gi, 'a');
                slug = slug.replace(/é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ/gi, 'e');
                slug = slug.replace(/i|í|ì|ỉ|ĩ|ị/gi, 'i');
                slug = slug.replace(/ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ/gi, 'o');
                slug = slug.replace(/ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự/gi, 'u');
                slug = slug.replace(/ý|ỳ|ỷ|ỹ|ỵ/gi, 'y');
                slug = slug.replace(/đ/gi, 'd');
                //Xóa các ký tự đặt biệt
                slug = slug.replace(/\`|\~|\!|\@|\#|\||\$|\%|\^|\&|\*|\(|\)|\+|\=|\,|\.|\/|\?|\>|\<|\'|\"|\:|\;|_/gi, '');
                //Đổi khoảng trắng thành ký tự gạch ngang
                slug = slug.replace(/ /gi, "-");
                //Đổi nhiều ký tự gạch ngang liên tiếp thành 1 ký tự gạch ngang
                //Phòng trường hợp người nhập vào quá nhiều ký tự trắng
                slug = slug.replace(/\-\-\-\-\-/gi, '-');
                slug = slug.replace(/\-\-\-\-/gi, '-');
                slug = slug.replace(/\-\-\-/gi, '-');
                slug = slug.replace(/\-\-/gi, '-');
                //Xóa các ký tự gạch ngang ở đầu và cuối
                slug = '@' + slug + '@';
                slug = slug.replace(/\@\-|\-\@|\@/gi, '');
                //In slug ra textbox có id “slug”
            document.getElementById('convert_slug').value = slug;
        }
         

   
   
</script>
</body>

</html>