<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sachtruyen - Thế giới truyện trong tầm tay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/owl.theme.default.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> {{-- Giữ lại bản 6.0.0 là đủ --}}
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"> --}} {{-- Bỏ bản 7.0.1 nếu không cần icon quá mới --}}
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
<style>
    /* === Biến Màu & Font === */
    :root {
        --primary-color: #E75480;
        --text-dark: #212529;
        --text-light: #6c757d;
        --bg-body: #FFF5F7;
        --border-color: #FADAE5;
        --card-bg: #ffffff;
        --bs-font-sans-serif: 'Inter', sans-serif; /* Thêm font mặc định */
    }
    /* === Dark Mode === */
    :root.dark-mode-active {
        --primary-color: #E75480;
        --bg-body: #1a1a2e;
        --card-bg: #2a2a4e;
        --text-dark: #ffffff;
        --text-light: #a9a9d4;
        --border-color: #3a3a5e;
    }
    /* === Body === */
    body { background-color: var(--bg-body); font-family: var(--bs-font-sans-serif); }

    /* === Navbar === */
    .navbar-vibrant {
        background-color: var(--card-bg, #ffffff); box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08); padding: 0.5rem 0;
        position: sticky; top: 0; z-index: 1030; border-bottom: 1px solid var(--border-color, #e9ecef); transition: background-color 0.3s ease;
    }
    .navbar-vibrant .navbar-brand { font-weight: 700; font-size: 1.8rem; color: var(--primary-color) !important; padding-top: 0; padding-bottom: 0; }
    .navbar-vibrant .nav-link { font-weight: 500; color: var(--text-light) !important; padding: 0.6rem 1.1rem; border-radius: 8px; margin: 0 2px; transition: all 0.25s ease-out; position: relative; overflow: hidden; }
    .navbar-vibrant .nav-link:hover, .navbar-vibrant .nav-link.active { color: var(--primary-color) !important; background-color: rgba(231, 84, 128, 0.08); }
    .navbar-vibrant .nav-link::after { display: none; }
    .navbar-vibrant .nav-link.active { font-weight: 600; box-shadow: inset 0 -2px 0 var(--primary-color); }
    .navbar-vibrant .dropdown-menu { border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: none; padding: 0.5rem 0; margin-top: 0.5rem; animation: fadeInDropdown 0.2s ease-out forwards; opacity: 0; }
    @keyframes fadeInDropdown { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
    .navbar-vibrant .dropdown-item { padding: 0.6rem 1.2rem; font-weight: 500; transition: all 0.2s ease; color: var(--text-dark); }
    .navbar-vibrant .dropdown-item:hover { background-color: rgba(231, 84, 128, 0.08); color: var(--primary-color); padding-left: 1.5rem; }
    .navbar-vibrant .dropdown-item:active { background-color: rgba(231, 84, 128, 0.12); }
    .navbar-vibrant .navbar-nav .dropdown-menu-end { right: 0; left: auto; }
    .navbar-vibrant .navbar-nav .nav-link i { margin-right: 6px; }
    .navbar-vibrant .navbar-nav .dropdown-toggle::after { margin-left: 0.4em; vertical-align: 0.15em; }

    /* === Search Form & AJAX (Đã sửa lỗi hiển thị) === */
    .search-form { position: relative; display: flex; }
    .navbar-vibrant .search-form .form-control { border-radius: 20px 0 0 20px; border: 1px solid var(--border-color); border-right: none; transition: border-color 0.3s ease; padding-left: 1rem; flex-grow: 1; }
    .navbar-vibrant .search-form .form-control:focus { box-shadow: none; border-color: var(--primary-color); z-index: 2; }
    .navbar-vibrant .search-form .btn { border-radius: 0 20px 20px 0; background-color: var(--primary-color); border-color: var(--primary-color); transition: background-color 0.3s ease, border-color 0.3s ease; color: white; z-index: 1; }
    .navbar-vibrant .search-form .btn:hover { background-color: #C24168; border-color: #C24168; }
    #search_ajax { position: absolute; top: calc(100% + 8px); left: 0; width: 100%; background-color: var(--card-bg, #ffffff); border: 1px solid var(--border-color, #FADAE5); border-radius: 10px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); z-index: 1050; display: none; overflow: hidden; padding: 0.5rem 0; }
    #search_ajax .dropdown-menu { display: block; width: 100%; border: none; box-shadow: none; margin: 0; padding: 0; background: none; border-radius: 0; }
    #search_ajax .li_search_ajax { list-style: none; padding: 0; margin: 0; border-bottom: 1px solid var(--border-color, #FADAE5); }
    #search_ajax .li_search_ajax:last-child { border-bottom: none; }
    #search_ajax .li_search_ajax a { display: block; padding: 0.75rem 1.25rem; color: #0d6efd; text-decoration: none; transition: background-color 0.2s ease; font-size: 0.95rem; }
    #search_ajax .li_search_ajax a:hover { background-color: #f8f9fa; color: #0a58ca; }
    input[type="search"]::-webkit-search-cancel-button { -webkit-appearance: none; height: 1em; width: 1em; background: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23777'><path d='M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z'/></svg>") center/1em auto no-repeat; cursor: pointer; opacity: 0.6; margin-right: 5px; }
    input[type="search"]:focus::-webkit-search-cancel-button { opacity: 1; }

    /* === Dark Mode Compatibility (Navbar, Search, Dropdowns) === */
    :root.dark-mode-active .navbar-vibrant .nav-link { color: var(--text-light) !important; }
    :root.dark-mode-active .navbar-vibrant .nav-link:hover,
    :root.dark-mode-active .navbar-vibrant .nav-link.active { color: var(--primary-color) !important; background-color: rgba(231, 84, 128, 0.1); }
    :root.dark-mode-active .navbar-vibrant .dropdown-menu { background-color: var(--card-bg); box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
    :root.dark-mode-active .navbar-vibrant .dropdown-item { color: var(--text-dark); }
    :root.dark-mode-active .navbar-vibrant .dropdown-item:hover { background-color: rgba(231, 84, 128, 0.1); color: var(--primary-color); }
    :root.dark-mode-active .navbar-vibrant .search-form .form-control { background-color: var(--bg-body); border-color: var(--border-color); color: var(--text-dark); }
    :root.dark-mode-active .navbar-vibrant .search-form .form-control:focus { border-color: var(--primary-color); }
    :root.dark-mode-active #search_ajax { background-color: var(--card-bg); border-color: var(--border-color); }
    :root.dark-mode-active #search_ajax .li_search_ajax { border-bottom-color: var(--border-color); }
    :root.dark-mode-active #search_ajax .li_search_ajax a { color: #69a6f8; }
    :root.dark-mode-active #search_ajax .li_search_ajax a:hover { background-color: var(--bg-body); color: #8cbcfc; }
    .dark-mode-icon { cursor: pointer; font-size: 1.25rem; padding-top: 0.3rem !important; padding-bottom: 0.3rem !important; }
    .dark-mode-icon i { transition: transform 0.3s ease; }
    .dark-mode-icon:hover i { transform: scale(1.1) rotate(15deg); }

    /* === Footer === */
    .footer-vibrant { background-color: var(--card-bg); color: var(--text-light); padding: 2.5rem 0; border-top: 1px solid var(--border-color); margin-top: 3rem; }
    .footer-vibrant h5 { color: var(--text-dark); font-weight: 600; }
    .footer-vibrant a { color: var(--primary-color); text-decoration: none; }

    /* === Wishlist Button === */
    .btn-delete-wishlist { background-color: #ff4d4d; color: white; border: none; border-radius: 4px; padding: 2px 8px; font-size: 0.8rem; font-weight: 500; cursor: pointer; transition: background-color 0.2s; float: right; }
    .btn-delete-wishlist:hover { background-color: #c0392b; }
    /* Fix alignment for wishlist button in card footer */
    .story-card .card-footer { display: flex; justify-content: space-between; align-items: center; }

    /* === Popup === */
    #popup-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.7); z-index: 9999; display: none; justify-content: center; align-items: center; }
    #popup-container { position: relative; background-color: #fff; padding: 10px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); max-width: 800px; width: 90%; animation: fadeInScaleUp 0.5s ease-out; }
    #popup-content img { width: 100%; display: block; border-radius: 10px; }
    #close-popup { position: absolute; top: -15px; right: -15px; width: 35px; height: 35px; background-color: #e74c3c; color: white; border: 2px solid white; border-radius: 50%; font-size: 20px; font-weight: bold; line-height: 30px; text-align: center; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.2); transition: transform 0.2s ease; }
    #close-popup:hover { transform: scale(1.1); background-color: #c0392b; }
    @keyframes fadeInScaleUp { from { opacity: 0; transform: scale(0.8); } to { opacity: 1; transform: scale(1); } }
</style>

{{-- Script chống lóe Dark Mode --}}
<script>
(function() {
    var theme = localStorage.getItem('theme');
    if (theme === 'dark') { document.documentElement.classList.add('dark-mode-active'); }
    else { document.documentElement.classList.remove('dark-mode-active'); }
})();
</script>

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light navbar-vibrant">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Sachtruyen</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                {{-- Menu Trái --}}
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"> <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" aria-current="page" href="{{ url('/') }}">Trang Chủ</a> </li>
                    <li class="nav-item"> <a class="nav-link {{ Request::is('doc-sach*') ? 'active' : '' }}" href="{{ url('/doc-sach') }}">Sách</a> </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ Request::is('danh-muc*') ? 'active' : '' }}" href="#" id="navbarDropdownDanhMuc" role="button" data-bs-toggle="dropdown" aria-expanded="false">Danh Mục</a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownDanhMuc">
                            @foreach ($danhmuc as $key => $danh)
                            <li><a class="dropdown-item" href="{{ url('danh-muc/'.$danh->slugdanhmuc) }}">{{ $danh->tendanhmuc }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ Request::is('the-loai*') ? 'active' : '' }}" href="#" id="navbarDropdownTheLoai" role="button" data-bs-toggle="dropdown" aria-expanded="false">Thể Loại</a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownTheLoai">
                            @foreach ($theloai as $key => $the)
                            <li><a class="dropdown-item" href="{{ url('the-loai/'.$the->slug_theloai) }}">{{ $the->tentheloai }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                     {{-- ✨✨✨ LINK BỘ LỌC ĐÃ THÊM ✨✨✨ --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('tim-kiem-nang-cao*') ? 'active' : '' }}" href="{{ route('advanced.search') }}"><i class="fas fa-filter"></i> Bộ Lọc</a>
                    </li>
                    <li class="nav-item"> <a class="nav-link {{ Request::is('ung-ho*') ? 'active' : '' }}" href="{{ route('support.show') }}">Ủng Hộ</a> </li>
                    <li class="nav-item"> <a class="nav-link {{ Request::is('gop-y*') ? 'active' : '' }}" href="{{ route('feedback.show') }}">Góp ý</a> </li>
                </ul>

                {{-- Form Tìm Kiếm --}}
                <form autocomplete="off" class="d-flex me-3 search-form" method="POST" action="{{ url('tim-kiem') }}">
                    @csrf
                    <input id="keywords" class="form-control" type="search" name="tukhoa" placeholder="Tìm kiếm..." aria-label="Search">
                    <div id="search_ajax"></div>
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                </form>

                {{-- Menu Phải (User, Dark Mode, Thông báo) --}}
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    {{-- Nút Dark Mode --}}
                    <li class="nav-item dark-mode d-flex align-items-center">
                        <a class="nav-link dark-mode-icon" href="javascript:;" title="Chuyển chế độ Sáng/Tối">
                            <i class="fas fa-moon"></i>
                        </a>
                    </li>
                    {{-- Chuông Thông báo (Chỉ hiện khi đăng nhập) --}}
                    @auth('nguoidangtruyen')
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="#" id="navbarDropdownNotifications" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thông báo">
                            <i class="fas fa-bell"></i>
                            <span class="badge rounded-pill bg-danger" id="notification-count" style="position: relative; top: -10px; left: -5px; display: none;">0</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownNotifications" id="notification-dropdown-list" style="width: 350px; max-height: 400px; overflow-y: auto;">
                            <li class="px-3 py-2 text-center text-muted small" id="notification-loading">Đang tải...</li>
                            <li><hr class="dropdown-divider"></li>
                            <li class="d-flex justify-content-between px-3 py-2">
                                <a href="{{ route('profile.show') }}#notification-list" class="small text-decoration-none">Xem tất cả</a>
                                <a href="#" class="small text-decoration-none" id="mark-all-read-btn">Đánh dấu đã đọc</a>
                            </li>
                        </ul>
                    </li>
                    @endauth
                    {{-- Menu User / Khách --}}
                    @guest('nguoidangtruyen')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user-cog"></i> Khách</a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownUser">
                                <li><a class="dropdown-item" href="{{ route('dang-ky') }}">Đăng Ký</a></li>
                                <li><a class="dropdown-item" href="{{ route('dang-nhap') }}">Đăng Nhập</a></li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownProfile" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user"></i> {{ Auth::guard('nguoidangtruyen')->user()->fullname }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownProfile">
                                <li><a class="dropdown-item" href="{{ route('profile.show') }}">Thông tin & Yêu thích</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('dang-xuat') }}" onclick="event.preventDefault(); document.getElementById('logout-form-guest').submit();"> Đăng Xuất </a>
                                    <form id="logout-form-guest" action="{{ route('dang-xuat') }}" method="POST" class="d-none"> @csrf </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4"> {{-- Thêm mt-4 để tạo khoảng cách dưới navbar --}}
        @yield('slide')
        @yield('content')
    </div>

    {{-- Footer --}}
     <footer class="footer-vibrant">
        <div class="container">
            <p class="float-end mb-1">
                <a href="#">Lên đầu trang</a>
                 | <a href="{{ route('support.show') }}">Ủng hộ</a>
                 | <a href="{{ route('feedback.show') }}">Góp ý</a>
            </p>
            <h5 class="mb-2">Sachtruyen</h5>
            <div class="mb-1">&copy; {{ date('Y') }} Sachtruyen. Khám phá thế giới truyện tranh và tiểu thuyết vô tận. Nguyễn Mạnh Cường</div> {{-- Sửa thẻ <g> thành <div> --}}
        </div>
    </footer>

    {{-- Popup --}}
    <div id="popup-overlay" style="display: none;">
        <div id="popup-container">
            <button id="close-popup">&times;</button>
            <div id="popup-content">
                 <a href="#"> <img src="{{ asset('uploads/banner.png') }}" style="max-height: 80vh; width: auto;" alt="Banner"> </a> {{-- Giới hạn chiều cao popup --}}
            </div>
        </div>
    </div>
    {{-- CSS Popup đã được chuyển vào khối <style> chính ở trên --}}


{{-- JavaScript Libraries --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
{{-- Bootstrap JS (được import từ app.js qua Vite) --}}

<script>
    // Hàm xử lý Wishlist (localStorage)
    function show_wishlist() {
        const data = localStorage.getItem("wishlist_truyen") ? JSON.parse(localStorage.getItem("wishlist_truyen")) : [];
        data.reverse();
        const sidebarElement = $('#yeuthich');
        if (sidebarElement.length) {
            sidebarElement.empty();
            if (data.length === 0) { sidebarElement.html('<p class="text-muted small p-2">Chưa có truyện yêu thích.</p>'); }
            else {
                data.forEach(item => {
                    const itemHTML = `
                        <div class="widget-story-item">
                            <div class="widget-story-image"><a href="${item.url}"><img src="${item.img}" alt="${item.title}" style="width: 60px; height: 80px; object-fit: cover; border-radius: 6px; margin-right: 15px;"></a></div>
                            <div class="widget-story-title"><a href="${item.url}" title="${item.title}">${item.title}</a><br><button class="btn-delete-wishlist" data-id="${item.id}">Xóa</button></div>
                        </div>`;
                    sidebarElement.append(itemHTML);
                });
            }
        }
        const profileListElement = $('#danh-sach-yeu-thich');
        if (profileListElement.length) {
            profileListElement.empty();
            if (data.length === 0) { profileListElement.html('<div class="col-12"><div class="alert alert-info">Bạn chưa yêu thích truyện nào.</div></div>'); }
            else {
                data.forEach(item => {
                    const itemHTML = `
                        <div class="col-lg-3 col-md-4 col-6 mb-4 d-flex align-items-stretch">
                            <div class="story-card">
                                <div class="card-img-wrapper"><a href="${item.url}"><img class="card-img-top" src="${item.img}" alt="${item.title}"></a></div>
                                <div class="card-body"><h5 class="card-title"><a href="${item.url}" title="${item.title}">${item.title}</a></h5></div>
                                <div class="card-footer"><small class="text-muted">Đã lưu</small><button class="btn-delete-wishlist" data-id="${item.id}">Xóa</button></div>
                            </div>
                        </div>`;
                    profileListElement.append(itemHTML);
                });
            }
        }
    }

    // === Document Ready ===
    $(document).ready(function() {

        // --- OWL CAROUSEL ---
        if ($('.owl-carousel').length) {
             var totalItems = $('.owl-carousel .item').length;
             $('.owl-carousel').owlCarousel({ margin: 20, nav: true, navText: ["<i class='fa fa-chevron-left'></i>","<i class='fa fa-chevron-right'></i>"], dots: false, loop: totalItems > 5, responsive:{ 0:{ items: 2 }, 600:{ items: 3 }, 1000:{ items: 5 } } });
        }

        // --- POPUP BANNER ---
        var popupOverlay = $('#popup-overlay');
        if (popupOverlay.length) {
            var closeButton = $('#close-popup');
            function showPopup() { if (!sessionStorage.getItem('popupShown')) { popupOverlay.css('display', 'flex').hide().fadeIn(400); sessionStorage.setItem('popupShown', 'true'); } }
            function hidePopup() { popupOverlay.fadeOut(300); }
            setTimeout(showPopup, 1000);
            closeButton.on('click', hidePopup);
            popupOverlay.on('click', function(event) { if (event.target === this) { hidePopup(); } });
        }

        // --- YÊU THÍCH ---
        show_wishlist();
        $(document).on('click', '.btn-thich_truyen', function() {
            $('.fa-heart', this).css('color', '#e74a3b'); const id = $('.wishlist_id').val(); const title = $('.wishlist_title').val(); const img = $('.wishlist_img').val(); const url = $('.wishlist_url').val();
            if (!id || !title || !img || !url) { console.error("Missing wishlist data."); return; }
            const item = { 'id': id, 'title': title, 'img': img, 'url': url }; let old_data = localStorage.getItem('wishlist_truyen') ? JSON.parse(localStorage.getItem('wishlist_truyen')) : [];
            if (old_data.some(obj => obj.id == id)) { alert('Truyện đã có trong danh sách yêu thích'); }
            else { old_data.push(item); alert('Đã lưu vào danh sách truyện yêu thích.'); localStorage.setItem("wishlist_truyen", JSON.stringify(old_data)); show_wishlist(); }
        });
        $(document).on('click', '.btn-delete-wishlist', function() {
            if (confirm('Bạn có chắc muốn xóa truyện này khỏi danh sách yêu thích?')) {
                const idToDelete = $(this).data('id'); let data = JSON.parse(localStorage.getItem('wishlist_truyen')) || [];
                const newData = data.filter(item => item.id != idToDelete); localStorage.setItem('wishlist_truyen', JSON.stringify(newData)); show_wishlist();
            }
        });

        // --- TÌM KIẾM AJAX ---
        $('#keywords').keyup(function(){
            var query = $(this).val(); var searchAjaxDiv = $('#search_ajax');
            if(query.length >= 2){
                var _token = $('input[name="_token"]').val();
                $.ajax({
                    url: "{{ url('/timkiem-ajax') }}", method: "POST", data: { query: query, _token: _token },
                    success: function(data){ if (data && data.trim().length > 0 && data.includes('li_search_ajax')) { searchAjaxDiv.html(data); if (!searchAjaxDiv.is(':visible')) { searchAjaxDiv.fadeIn(); } } else { searchAjaxDiv.fadeOut(); } },
                    error: function() { searchAjaxDiv.fadeOut(); }
                });
            } else { searchAjaxDiv.fadeOut(); }
        });
        $(document).on('click', '.li_search_ajax a', function(e){ e.preventDefault(); $('#keywords').val($(this).text()); $('#search_ajax').fadeOut(); });
        $(document).on('click', function(e) { if (!$(e.target).closest('.search-form').length) { $('#search_ajax').fadeOut(); } });

        // --- DARK MODE ---
        var toggleBtn = $('.dark-mode-icon'); var icon = toggleBtn.find('i'); var htmlTag = $('html');
        if (htmlTag.hasClass('dark-mode-active')) { icon.removeClass('fa-moon').addClass('fa-sun'); } else { icon.removeClass('fa-sun').addClass('fa-moon'); }
        toggleBtn.on('click', function(e) { e.preventDefault(); htmlTag.toggleClass('dark-mode-active'); if (htmlTag.hasClass('dark-mode-active')) { icon.removeClass('fa-moon').addClass('fa-sun'); localStorage.setItem('theme', 'dark'); } else { icon.removeClass('fa-sun').addClass('fa-moon'); localStorage.setItem('theme', 'light'); } });

        // --- THÔNG BÁO ---
        const notificationCountBadge = $('#notification-count'); const notificationDropdownList = $('#notification-dropdown-list'); const notificationLoading = $('#notification-loading'); const markAllReadBtn = $('#mark-all-read-btn'); const csrfToken = "{{ csrf_token() }}";
        function fetchNotifications() {
            if (!notificationCountBadge.length) return; // Chỉ chạy nếu đăng nhập
            $.ajax({
                url: "{{ route('notifications.unread') }}", type: 'GET', dataType: 'json',
                success: function(data) {
                    if (data.unreadCount > 0) { notificationCountBadge.text(data.unreadCount).show(); } else { notificationCountBadge.hide(); }
                    notificationLoading.hide(); notificationDropdownList.find('li:not(:nth-last-child(-n+2))').remove();
                    if (data.notifications.length > 0) {
                        data.notifications.forEach(function(notification) {
                            // Cải thiện hiển thị thời gian (cần sửa lại cho đúng múi giờ nếu cần)
                            const notificationDate = new Date(notification.created_at);
                            const timeAgo = timeSince(notificationDate); // Hàm timeSince tự định nghĩa

                            const notificationHtml = `
                                <li class="notification-item" data-id="${notification.id}" data-url="${notification.data.chapter_url || '#'}">
                                    <a class="dropdown-item" href="${notification.data.chapter_url || '#'}">
                                        <div class="fw-bold small text-truncate">${notification.data.truyen_ten || 'Thông báo'}</div>
                                        <div class="small text-muted text-truncate">${notification.data.message || 'Bạn có thông báo mới.'}</div>
                                        <div class="small text-muted fst-italic">${timeAgo}</div>
                                    </a>
                                </li>`;
                            notificationDropdownList.find('li:nth-last-child(2)').before(notificationHtml);
                        });
                    } else { const noNotificationHtml = `<li class="px-3 py-2 text-center text-muted small">Không có thông báo mới.</li>`; notificationDropdownList.find('li:nth-last-child(2)').before(noNotificationHtml); }
                },
                error: function(xhr) { console.error("Lỗi tải thông báo:", xhr.responseText); notificationLoading.text('Lỗi tải thông báo').show(); notificationCountBadge.hide(); }
            });
        }
        fetchNotifications(); // Gọi lần đầu
        // setInterval(fetchNotifications, 60000); // Tùy chọn: Tải lại sau mỗi phút
        notificationDropdownList.on('click', '.notification-item a', function(e) {
            e.preventDefault(); var item = $(this).closest('.notification-item'); var notificationId = item.data('id'); var redirectUrl = item.data('url');
            $.ajax({ url: `/notifications/${notificationId}/read`, type: 'POST', data: { _token: csrfToken }, success: function(response) { fetchNotifications(); }, error: function(xhr) { console.error('Lỗi đánh dấu đã đọc:', xhr.responseText); }, complete: function() { if (redirectUrl && redirectUrl !== '#') { window.location.href = redirectUrl; } } });
        });
        markAllReadBtn.on('click', function(e) {
            e.preventDefault(); $(this).text('Đang xử lý...');
            $.ajax({ url: "{{ route('notifications.markAllRead') }}", type: 'POST', data: { _token: csrfToken }, success: function(response) { fetchNotifications(); }, error: function(xhr) { alert('Đã xảy ra lỗi.'); console.error('Lỗi mark all read:', xhr.responseText); }, complete: function() { markAllReadBtn.text('Đánh dấu đã đọc'); } });
        });

        // Hàm tính thời gian tương đối (thay thế moment.js)
        function timeSince(date) {
            const seconds = Math.floor((new Date() - date) / 1000);
            let interval = seconds / 31536000;
            if (interval > 1) { return Math.floor(interval) + " năm trước"; }
            interval = seconds / 2592000;
            if (interval > 1) { return Math.floor(interval) + " tháng trước"; }
            interval = seconds / 86400;
            if (interval > 1) { return Math.floor(interval) + " ngày trước"; }
            interval = seconds / 3600;
            if (interval > 1) { return Math.floor(interval) + " giờ trước"; }
            interval = seconds / 60;
            if (interval > 1) { return Math.floor(interval) + " phút trước"; }
            return Math.floor(seconds) + " giây trước";
        }

    }); // <-- KẾT THÚC $(document).ready()
</script>
@stack('scripts_custom')
</body>
</html>