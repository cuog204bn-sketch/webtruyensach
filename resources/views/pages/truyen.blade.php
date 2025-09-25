    @extends('../layout')
    {{-- @section('slide')
    @include('pages.slide')
    @endsection --}}
    @section('content')
    
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Trang chủ</a></li>
    <li class="breadcrumb-item"><a href="{{ url('danh-muc/'.$truyen->danhmuctruyen->slugdanhmuc) }}">{{ $truyen->danhmuctruyen->tendanhmuc }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $truyen->tentruyen }}</li>
  </ol>
</nav>
<div class="row">
    <style>
.truyen-image-container {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    transition: all 0.4s ease;
    background: linear-gradient(45deg, #f0f2f5, #e1e5eb);
    padding: 10px;
}

.truyen-image-container:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
}

.truyen-cover-image {
    width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 15px;
    display: block;
    transition: all 0.4s ease;
    border: 3px solid #fff;
}

.truyen-image-container:hover .truyen-cover-image {
    transform: scale(1.03);
    border-color: #4e73df;
}

.image-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    padding: 30px 20px 20px;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.4s ease;
}

.truyen-image-container:hover .image-overlay {
    opacity: 1;
    transform: translateY(0);
}

.overlay-text {
    color: white;
    font-size: 16px;
    font-weight: 600;
    text-align: center;
    display: block;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

/* Hiệu ứng loading */
.truyen-cover-image {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Responsive */
@media (max-width: 768px) {
    .truyen-cover-image {
        height: 300px;
    }
    
    .truyen-image-container {
        margin-bottom: 20px;
    }
}

@media (max-width: 576px) {
    .truyen-cover-image {
        height: 250px;
    }
    
    .image-overlay {
        padding: 20px 15px 15px;
    }
    
    .overlay-text {
        font-size: 14px;
    }
}

/* Hiệu ứng border animation */
.truyen-image-container::before {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #feca57, #ff9ff3, #54a0ff);
    background-size: 400% 400%;
    border-radius: 22px;
    z-index: -1;
    animation: gradient-border 3s ease infinite;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.truyen-image-container:hover::before {
    opacity: 1;
}

@keyframes gradient-border {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
</style>
    <div class="col-md-9">
        <div class="row">
          @php
          $mucluc= count($chapter);
          @endphp
      <div class="col-md-5">
    <div class="truyen-image-container">
        <img class="truyen-cover-image" src="{{ asset('public/uploads/truyen/'.$truyen->hinhanhtruyen) }}" alt="{{ $truyen->tentruyen }}" data-holder-rendered="true">
        <div class="image-overlay">
            <span class="overlay-text">📖 {{ $truyen->tentruyen }}</span>
        </div>
    </div>
</div>
        <div class="col-md-7">
            <style>
                .infortruyen{
                    list-style: none;
                    padding: 0;
                }
                ul.mucluctruyen li a{
                  color: #000
                  font-size: 16px;
                }
                .tomtat-truyen{
                  padding: 0;
                  margin: 20px 0;
                  line-height: 31px;
                  font-size: 17px;
                  box-shadow: 2px 2px 3px #ddd;
                }
                .infortruyen {
    list-style: none;
    padding: 0;
    margin: 20px 0;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    border-left: 5px solid #4e73df;
}

.infortruyen li {
    padding: 12px 0;
    border-bottom: 1px solid rgba(255,255,255,0.3);
    font-size: 16px;
    font-weight: 500;
    color: #2d3748;
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
}

.infortruyen li:last-child {
    border-bottom: none;
}

.infortruyen li:hover {
    background: rgba(255,255,255,0.2);
    padding-left: 10px;
    border-radius: 5px;
}

.infortruyen li:before {
    content: "•";
    color: #4e73df;
    font-weight: bold;
    font-size: 20px;
    margin-right: 15px;
}

.infortruyen a {
    color: #2d3748;
    text-decoration: none;
    transition: all 0.3s ease;
    padding: 5px 10px;
    border-radius: 5px;
    background: rgba(255,255,255,0.3);
}

.infortruyen a:hover {
    color: #fff;
    background: #4e73df;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(78, 115, 223, 0.3);
}

.xemmucluc {
    background: linear-gradient(45deg, #ff6b6b, #ee5a24) !important;
    color: white !important;
    padding: 8px 15px !important;
    border-radius: 25px !important;
    font-weight: 600 !important;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.xemmucluc:hover {
    transform: translateY(-3px) !important;
    box-shadow: 0 6px 15px rgba(255, 107, 107, 0.4) !important;
}

.btn {
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    border: none;
    margin: 5px;
}

.btn-primary {
    background: linear-gradient(45deg, #4e73df, #224abe);
    box-shadow: 0 4px 15px rgba(78, 115, 223, 0.3);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(78, 115, 223, 0.4);
}

.btn-success {
    background: linear-gradient(45deg, #1cc88a, #13855c);
    box-shadow: 0 4px 15px rgba(28, 200, 138, 0.3);
}

.btn-success:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(28, 200, 138, 0.4);
}

.btn-danger {
    background: linear-gradient(45deg, #e74a3b, #be2617);
    box-shadow: 0 4px 15px rgba(231, 74, 59, 0.3);
}

.text-danger {
    color: #e74a3b !important;
    font-weight: 600;
    background: rgba(231, 74, 59, 0.1);
    padding: 3px 8px;
    border-radius: 15px;
}

.text-primary {
    color: #4e73df !important;
    font-weight: 600;
    background: rgba(78, 115, 223, 0.1);
    padding: 3px 8px;
    border-radius: 15px;
}

/* Responsive */
@media (max-width: 768px) {
    .infortruyen {
        padding: 15px;
        margin: 10px 0;
    }
    
    .infortruyen li {
        font-size: 14px;
        padding: 10px 0;
    }
    
    .btn {
        padding: 8px 15px;
        font-size: 14px;
    }
}

            </style>
                          {{-- <div class="fb-share-button" data-href="{{$url_canonical}}" data-layout="button_count" data-size="large"><a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{$url_canonical}}" class="fb-xfbml-parse-ignore">Chia sẻ</a></div> --}}

            <ul class="infortruyen">
              <li>Tên Truyện:{{ $truyen->tentruyen }}</li>
              <li>Ngày Đăng :{{ $truyen->created_at->diffForHumans() }}</li>
              <li>Loại Truyện:@if($truyen->loaitruyen=='truyentranh')
    <span class="text-danger">Truyện tranh</span>
@else
    <span class="text-primary">Truyện đọc</span>
@endif
</li>
                <li>Tác Giả : {{ $truyen->tacgia }}</li>
                <li>Danh Mục Truyện: <a href="{{ url('danh-muc/'.$truyen->danhmuctruyen->slugdanhmuc) }}">{{ $truyen->danhmuctruyen->tendanhmuc }}</a> </li>
                 <li>Thể Loại Truyện: <a href="{{ url('the-loai/'.$truyen->theloai->slug_theloai) }}">{{ $truyen->theloai->tentheloai }}</a> </li>
                <li>Số Chapter:1000</li>
                <li>Số Lượt Xem:{{ $truyen->views }}</li>
                <li><a class="xemmucluc"  style="cursor: pointer;">Xem Mục Lục</a></li>
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.0/jquery.min.js"></script>
                {{-- @if($truyen->loaitruyen!='truyentranh') --}}
                @if ($chapter_dau)
                 <script>(function(s,u,z,p){s.src=u,s.setAttribute('data-zone',z),p.appendChild(s);})(document.createElement('script'),'https://iclickcdn.com/tag.min.js',4232051,document.body||document.documentElement)</script>

                <li><a class="btn btn-primary" href="{{ url('xem-chapter/'.$chapter_dau->truyen->slugtruyen.'/'.$chapter_dau->slug_chapter) }}">Đọc Truyện</a></li>
                 <li><a class="btn btn-success mt-2" href="{{ url('xem-chapter/'.$chapter_moinhat->truyen->slugtruyen.'/'.$chapter_moinhat->slug_chapter) }}">Đọc Chương Mới Nhất</a></li>

                                @else
                <li><a  class="btn btn-danger" >Hiện tại chưa có chương</a></li>

                                @endif
                                            </ul>

          {{-- @else
          @if($chapter_dau)
          <script>(function(s,u,z,p){s.src=u,s.setAttribute('data-zone',z),p.appendChild(s);})(document.createElement('script'),'https://iclickcdn.com/tag.min.js',4232051,document.body||document.documentElement)</script>
<li><a class="btn btn-primary" href="{{ url('xem-chapter/'.$chapter_dau->truyen->slugtruyen.'/'.$chapter_dau->slug_chapter) }}">Xem Truyện Tranh</a></li>
<div class="waiting"></div>
                                @else
                <li><a  class="btn btn-danger" >Hiện tại chưa có chương</a></li>

                                @endif --}}
        </div>
        <div  class="col-md-12 mt-5">
            <p>{{ $truyen->tomtattruyen }}</p>

        </div>
        <hr>
        <style type="text/css">
    .tagcloud05 ul {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .tagcloud05 ul li {
        display: inline-block;
        margin: 0 0.3em 1em;
        padding: 0;
    }

    .tagcloud05 ul li a {
        position: relative;
        display: inline-block;
        height: 30px;
        line-height: 30px;
        padding: 0 1em;
        background-color: #3498db;
        border-radius: 0 3px 3px 0;
        color: #fff;
        font-size: 13px;
        text-decoration: none;
        -webkit-transition: .2s;
        transition: .2s;
    }

    .tagcloud05 ul li a:before {
        position: absolute;
        top: 0;
        left: -15px;
        content: '';
        width: 0;
        height: 0;
        border-color: transparent #3498db transparent transparent;
        border-style: solid;
        border-width: 15px 15px 15px 0;
        -webkit-transition: .2s;
        transition: .2s;
    }
    .tagcloud05 ul li a::after {
    position: absolute;
    top: 50%;
    left: 0;
    z-index: 2;
    display: block;
    content: '';
    width: 6px;
    height: 6px;
    margin-top: -3px;
    background-color: #fff;
    border-radius: 100%;
}

.tagcloud05 ul li span {
    display: block;
    max-width: 100px;
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
}

.tagcloud05 ul li a:hover {
    background-color: #555;
    color: #fff;
}

.tagcloud05 ul li a:hover::before {
    border-right-color: #555;
}

</style>

        <p>Từ Khóa Tìm Kiếm:
          @php
          $tukhoa = explode(',',$truyen->tukhoa);
           @endphp
           <div class="tagcloud05">
            <ul>
          @foreach ($tukhoa as $key => $tu) 
            <li><a href="{{ url('tag/'.\Str::slug($tu)) }}"><span>{{ $tu }}</span></a></li>
          @endforeach
          
          </ul>
         </div>
        </p>
        <h4>Danh Sách Chương</h4>
        <ul class="mucluctruyen">
          
          @if ($mucluc>0)
          
          @foreach ($chapter as $key => $chap )

                <li><a href="{{ url('xem-chapter/'.$chap->truyen->slugtruyen.'/'.$chap->slug_chapter) }}">{{ $chap->tieude_chapter }}</a></li>
                          @endforeach
          @else
          <li>Hiện Tại Chưa Có Chương........</li>
          @endif

            </ul>
<div class="fb-share-button" data-href="{{ \URL::current() }}" data-layout="button_count" data-size="large"><a target="_blank" href="{{ \URL::current() }}&amp;src=sdkpreparse" class="fb-xfbml-parse-ignore">Chia sẻ</a></div>          
  <div class="fb-comments" data-href="{{ \URL::current() }}" data-width="100%" data-numposts="10"></div>
            <h4>Sách cùng danh mục</h4>
            <div class="row">
   
     @foreach ($cungdanhmuc as $key => $value)
            
            <div class="col-md-3">
              <div class="card mb-3 box-shadow">
                <img class="card-img-top" src="{{ asset('public/uploads/truyen/'.$value->hinhanhtruyen) }}" alt="Card image cap" data-holder-rendered="true">
                <div class="card-body">
                    <h5>{{ $value->tentruyen  }}</h5>
                  <p class="card-text">{{ $value->tomtat }}</p>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                      <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}" class="btn btn-sm btn-outline-secondary">Đọc</a>
                      <a class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye" ></i>{{ $value->views }}</a>
                    </div>
                    <small class="text-muted">9 mins ago</small>
                  </div>

                </div>
                
              </div>
            </div>
                @endforeach
     
            </div>
</div>
    </div>
     <div class="col-md-3">
        <h3>Sách Hay Xem Nhiều</h3>
        <div class="row">
            <div class="col-md-9">
              <div class="d-flex mb-3">
    <a href="">
        <img src="{{ asset('public/uploads/truyen/salt_pepper32.jpg') }}" alt="Card image cap" 
             style="width:80px; height:110px; object-fit:cover; margin-right:10px;">
    </a>
    <div>
<a href="" class="text-dark text-decoration-none">
    <p class="mb-1">hello</p>
</a>
        <span><i class="fas fa-eye"></i> 12312312</span>
    </div>
</div>
              <div class="d-flex mb-3">
    <a href="">
        <img src="{{ asset('public/uploads/truyen/salt_pepper32.jpg') }}" alt="Card image cap" 
             style="width:80px; height:110px; object-fit:cover; margin-right:10px;">
    </a>
    <div>
<a href="" class="text-dark text-decoration-none">
    <p class="mb-1">hello</p>
</a>
        <span><i class="fas fa-eye"></i> 12312312</span>
    </div>
</div>
              <div class="d-flex mb-3">
    <a href="">
        <img src="{{ asset('public/uploads/truyen/salt_pepper32.jpg') }}" alt="Card image cap" 
             style="width:80px; height:110px; object-fit:cover; margin-right:10px;">
    </a>
    <div>
<a href="" class="text-dark text-decoration-none">
    <p class="mb-1">hello</p>
</a>
        <span><i class="fas fa-eye"></i> 12312312</span>
    </div>
</div>


            </div>
        </div>
    </div>
</div>
      @endsection
