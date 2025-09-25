    @extends('../layout')
    {{-- @section('slide')
    @include('pages.slide')
    @endsection --}}
    @section('content')
    

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Trang chủ</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tìm Kiếm</li>
  </ol>
</nav>
    <h3>Bạn đang tìm kiếm :{{ $tukhoa }}</h3>
<div class="album py-5 bg-light">
        <div class="container">
          <div class="row">
            @php
            $count = count($truyen);
            @endphp
            @if ($count == 0)
            <div class="col-md-12">
              <div class="card mb-12 box-shadow">
                <div class="card-body">
                <p>Không Tìm Thấy Truyện................</p>

                </div>
                
              </div>
            </div>            @else 

            
            @foreach ($truyen as $key => $value)
            
            <div class="col-md-3">
              <div class="card mb-3 box-shadow">
                <img class="card-img-top" src="{{ asset('public/uploads/truyen/'.$value->hinhanhtruyen) }}" alt="Card image cap" data-holder-rendered="true">
                <div class="card-body">
                    <h5>{{ $value->tentruyen  }}</h5>
                  <p class="card-text">{{ $value->tomtat }}</p>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                      <a href="{{ url('xem-truyen/'.$value->slugtruyen )}}" class="btn btn-sm btn-outline-secondary">Đọc</a>
                      <a class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye" ></i>12312312</a>
                    </div>
                    <small class="text-muted">9 mins ago</small>
                  </div>

                </div>
                
              </div>
            </div>
                @endforeach
            @endif

            </div>
                           

          </div>

       
      </div>
      {{-- <h3>Sách hay xem nhiều</h3>
<div class="album py-5 bg-light">
        <div class="container">

          <div class="row">
            <div class="col-md-3">
              <div class="card mb-3 box-shadow">
                <img class="card-img-top" src="{{ asset('public/uploads/truyen/salt_pepper32.jpg') }}" alt="Card image cap" data-holder-rendered="true">
                <div class="card-body">
                    <h3>This is a longer card with supporting text below as a natural lead-in to additional content.</h3>
                  <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                      <a href="#" class="btn btn-sm btn-outline-secondary">Đọc</a>
                      <a class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye" ></i>12312312</a>
                    </div>
                    <small class="text-muted">9 mins ago</small>
                  </div>
                </div>
              </div>
            </div>
        <div class="col-md-3">
              <div class="card mb-3 box-shadow">
                <img class="card-img-top" src="{{ asset('public/uploads/truyen/salt_pepper32.jpg') }}" alt="Card image cap" data-holder-rendered="true">
                <div class="card-body">
                    <h3>This is a longer card with supporting text below as a natural lead-in to additional content.</h3>
                  <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                      <a href="#" class="btn btn-sm btn-outline-secondary">Đọc</a>
                      <a class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye" ></i>12312312</a>
                    </div>
                    <small class="text-muted">9 mins ago</small>
                  </div>
                </div>
              </div>
            </div>        <div class="col-md-3">
              <div class="card mb-3 box-shadow">
                <img class="card-img-top" src="{{ asset('public/uploads/truyen/salt_pepper32.jpg') }}" alt="Card image cap" data-holder-rendered="true">
                <div class="card-body">
                    <h3>This is a longer card with supporting text below as a natural lead-in to additional content.</h3>
                  <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                      <a href="#" class="btn btn-sm btn-outline-secondary">Đọc</a>
                      <a class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye" ></i>12312312</a>
                    </div>
                    <small class="text-muted">9 mins ago</small>
                  </div>
                </div>
              </div>
            </div>        <div class="col-md-3">
              <div class="card mb-3 box-shadow">
                <img class="card-img-top" src="{{ asset('public/uploads/truyen/salt_pepper32.jpg') }}" alt="Card image cap" data-holder-rendered="true">
                <div class="card-body">
                    <h3>This is a longer card with supporting text below as a natural lead-in to additional content.</h3>
                  <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                      <a href="#" class="btn btn-sm btn-outline-secondary">Đọc</a>
                      <a class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye" ></i>12312312</a>
                    </div>
                    <small class="text-muted">9 mins ago</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
                                <a class="btn btn-success">Xem tất cả</a>

        </div>
      </div> --}}
      {{-- <h3>Blogs</h3>
<div class="album py-5 bg-light">
        <div class="container">

          <div class="row">
            <div class="col-md-3">
              <div class="card mb-3 box-shadow">
                <img class="card-img-top" src="{{ asset('public/uploads/truyen/salt_pepper32.jpg') }}" alt="Card image cap" data-holder-rendered="true">
                <div class="card-body">
                    <h3>This is a longer card with supporting text below as a natural lead-in to additional content.</h3>
                  <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                      <a href="#" class="btn btn-sm btn-outline-secondary">Đọc</a>
                      <a class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye" ></i>12312312</a>
                    </div>
                    <small class="text-muted">9 mins ago</small>
                  </div>
                </div>
              </div>
            </div>
        <div class="col-md-3">
              <div class="card mb-3 box-shadow">
                <img class="card-img-top" src="{{ asset('public/uploads/truyen/salt_pepper32.jpg') }}" alt="Card image cap" data-holder-rendered="true">
                <div class="card-body">
                    <h3>This is a longer card with supporting text below as a natural lead-in to additional content.</h3>
                  <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                      <a href="#" class="btn btn-sm btn-outline-secondary">Đọc</a>
                      <a class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye" ></i>12312312</a>
                    </div>
                    <small class="text-muted">9 mins ago</small>
                  </div>
                </div>
              </div>
            </div>        <div class="col-md-3">
              <div class="card mb-3 box-shadow">
                <img class="card-img-top" src="{{ asset('public/uploads/truyen/salt_pepper32.jpg') }}" alt="Card image cap" data-holder-rendered="true">
                <div class="card-body">
                    <h3>This is a longer card with supporting text below as a natural lead-in to additional content.</h3>
                  <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                      <a href="#" class="btn btn-sm btn-outline-secondary">Đọc</a>
                      <a class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye" ></i>12312312</a>
                    </div>
                    <small class="text-muted">9 mins ago</small>
                  </div>
                </div>
              </div>
            </div>        <div class="col-md-3">
              <div class="card mb-3 box-shadow">
                <img class="card-img-top" src="{{ asset('public/uploads/truyen/salt_pepper32.jpg') }}" alt="Card image cap" data-holder-rendered="true">
                <div class="card-body">
                    <h3>This is a longer card with supporting text below as a natural lead-in to additional content.</h3>
                  <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                      <a href="#" class="btn btn-sm btn-outline-secondary">Đọc</a>
                      <a class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye" ></i>12312312</a>
                    </div>
                    <small class="text-muted">9 mins ago</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
                                <a class="btn btn-success">Xem tất cả</a>

        </div>
      </div> --}}



      @endsection