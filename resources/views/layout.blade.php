<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laravel</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link href="{{ asset('css/owl.carousel.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/owl.theme.default.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Styles / Scripts -->

</head>

<body>
    <div class="container">
      {{-- <style>
/* Navbar chính */
.navbar {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    padding: 12px 0;
    border-bottom: 3px solid rgba(255,255,255,0.1);
}

.navbar-brand {
    font-size: 28px !important;
    font-weight: 800;
    color: #fff !important;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    background: linear-gradient(45deg, #fff, #f0f0f0);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    transition: all 0.3s ease;
}

.navbar-brand:hover {
    transform: scale(1.05);
    text-shadow: 3px 3px 6px rgba(0,0,0,0.4);
}

/* Nav items */
.navbar-nav .nav-link {
    color: #fff !important;
    font-weight: 600;
    font-size: 16px;
    margin: 0 8px;
    padding: 10px 15px !important;
    border-radius: 25px;
    transition: all 0.3s ease;
    position: relative;
}

.navbar-nav .nav-link:hover {
    background: rgba(255,255,255,0.2);
    transform: translateY(-2px);
    color: #fff !important;
}

.navbar-nav .nav-link.active {
    background: rgba(255,255,255,0.25);
    box-shadow: 0 4px 15px rgba(255,255,255,0.2);
}

/* Dropdown menu */
.navbar-nav .dropdown-menu {
    background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    padding: 10px;
    margin-top: 10px;
    border: 1px solid rgba(255,255,255,0.2);
}

.dropdown-item {
    padding: 12px 15px;
    border-radius: 10px;
    margin: 3px 0;
    font-weight: 500;
    color: #2d3748;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
}

.dropdown-item:hover {
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: white !important;
    transform: translateX(5px);
}

.dropdown-item i {
    margin-right: 8px;
    font-size: 14px;
}

/* Dropdown toggle */
.navbar-nav .dropdown-toggle::after {
    margin-left: 8px;
    border-top: 0.3em solid rgba(255,255,255,0.8);
    transition: transform 0.3s ease;
}

.navbar-nav .dropdown-toggle:hover::after {
    transform: rotate(180deg);
}

/* Search form */
.d-flex {
    position: relative;
}

.form-control {
    border-radius: 25px;
    border: 2px solid rgba(255,255,255,0.3);
    background: rgba(255,255,255,0.1);
    color: white;
    padding: 10px 20px;
    width: 300px;
    backdrop-filter: blur(10px);
}

.form-control::placeholder {
    color: rgba(255,255,255,0.8);
}

.form-control:focus {
    background: rgba(255,255,255,0.2);
    border-color: rgba(255,255,255,0.5);
    box-shadow: 0 0 0 0.2rem rgba(255,255,255,0.25);
    color: white;
}

/* Search button */
.btn-outline-success {
    border-radius: 25px;
    border: 2px solid rgba(255,255,255,0.8);
    color: white;
    background: transparent;
    padding: 10px 25px;
    font-weight: 600;
    transition: all 0.3s ease;
    margin-left: 10px;
}

.btn-outline-success:hover {
    background: rgba(255,255,255,0.9);
    color: #667eea;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255,255,255,0.3);
}

/* Toggler icon */
.navbar-toggler {
    border: 2px solid rgba(255,255,255,0.5);
    padding: 6px 10px;
}

.navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
}

/* Search ajax results */
#search_ajax {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    z-index: 1000;
    max-height: 300px;
    overflow-y: auto;
    display: none;
}

/* Icons */
.nav-link i {
    margin-right: 6px;
    font-size: 14px;
    opacity: 0.9;
}

/* Responsive */
@media (max-width: 991px) {
    .navbar-nav {
        text-align: center;
        margin: 15px 0;
    }
    
    .navbar-nav .nav-link {
        margin: 5px 0;
        padding: 12px !important;
    }
    
    .form-control {
        width: 100%;
        margin: 10px 0;
    }
    
    .d-flex {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-outline-success {
        margin-left: 0;
        margin-top: 10px;
        width: 100%;
    }
    
    .dropdown-menu {
        text-align: center;
    }
}

@media (max-width: 768px) {
    .navbar-brand {
        font-size: 22px !important;
    }
    
    .navbar-nav .nav-link {
        font-size: 14px;
    }
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.navbar {
    animation: fadeIn 0.5s ease;
}

/* Scroll behavior */
.navbar {
    position: sticky;
    top: 0;
    z-index: 1000;
    transition: all 0.3s ease;
}
</style> --}}
      <!------------------------------------------------------------------------------------------------->
      <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ url('/') }}">Sachtruyen.com</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ url('/') }}">Trang Chủ</a>
        </li>
               <a class="nav-link active" aria-current="page" href="{{ url('/') }}"><i class="fas fa-book" aria-hidden="true"></i>Truyện Tranh</a>

        <li>

        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           <i class="fa fa-list-ul" aria-hidden="true"></i> Danh Mục Truyện
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            @foreach ($danhmuc as $key => $danh)
            <li><a class="dropdown-item" href="{{ url('danh-muc/'.$danh->slugdanhmuc) }}">{{ $danh->tendanhmuc }}</a></li>
              @endforeach
          </ul>
        </li>
         <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="fa fa-tags" aria-hidden="true"></i>  Thể Loại 
          </a>
        
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                 <script>(function(s,u,z,p){s.src=u,s.setAttribute('data-zone',z),p.appendChild(s);})(document.createElement('script'),'https://iclickcdn.com/tag.min.js',4232051,document.body||document.documentElement)</script>
              @foreach ($theloai as $key => $the)
            <li><a class="dropdown-item" href="{{ url('the-loai/'.$the->slug_theloai) }}"><i class="fa fa-tags" aria-hidden="true"></i>{{ $the->tentheloai }}</a></li>
              @endforeach
            
          </ul>
        </li>
        
      </ul>
      <form autocomplete="off" class="d-flex" method="POST" action="{{ url('tim-kiem') }}">
        @csrf
        <input id="keywords" class="form-control me-2" type="search" name="tukhoa" placeholder="Tìm Kiếm,Tác Giả,Truyện.........." aria-label="Search">
        <div id=search_ajax></div>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>
      <!------------------------------------------------------------------------------------------------->
      
      @yield('slide')

<!------------------------------------------------------------------------------------------------->
      @yield('content')
      <footer class="text-muted bg-light py-4 mt-5 border-top">
  <div class="container">
    <p class="float-end">
      <a href="#">Lên đầu trang</a>
    </p>
    <h5 class="mb-2">📖 Web Đọc Truyện Online</h5>
    <p>
      Trang web đọc truyện trực tuyến với nhiều thể loại phong phú: truyện tranh, tiểu thuyết, 
      truyện chữ... được cập nhật liên tục mỗi ngày.  
    </p>
    <p>
      Mục tiêu của chúng tôi là mang đến cho bạn những phút giây thư giãn cùng kho tàng truyện hay, 
      hấp dẫn và dễ dàng truy cập ở mọi lúc, mọi nơi.  
    </p>
    <p>
      &copy; 2025 Web Đọc Truyện. Tất cả các quyền được bảo lưu.  
    </p>
  </div>
</footer>

</div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script type="text/javascript">
      $('#keywords').keyup(function(){
        var query=$(this).val();
        if(query !=''){
          var _token=$('input[name="_token"]').val();
          $.ajax({
            url:"{{ url('/timkiem-ajax') }}",
            method:"POST",
            data:{query:query,_token:_token},
            success:function(data){
              $('#search_ajax').fadeIn();
              $('#search_ajax').html(data);
            }
          });
        }else{
          $('#search_ajax').fadeOut();
        }
      });
      $(document).on('click','.li_search_ajax',function(){
        $('#keywords').val($(this).text());
        $('#search_ajax').fadeOut();
      });
    </script>
   
    <script>$('.owl-carousel').owlCarousel({
    loop:true,
    margin:10,
    // dots=true,
    // nav:true,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:3
        },
        1000:{
            items:5
        }
    }
})</script>
<script>
  $('.select-chapter').on('change',function(){
    var url=$(this).val();
    if(url){
      window.location=url;
    }
    return false;
  });
  current_chapter();
  function current_chapter(){
    var url=window.location.href; 
$('.select-chapter]').find('option[value="'+url+'"]').attr('selected',true);
  }x
</script>
<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v23.0&appId=APP_ID"></script>
</body>

</html>