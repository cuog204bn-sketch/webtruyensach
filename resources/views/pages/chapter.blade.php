    @extends('../layout')
    {{-- @section('slide')
    @include('pages.slide')
    @endsection --}}
    @section('content')
    
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="{{ url('the-loai/'.$truyen_breadcrumb->theloai->slug_theloai) }}">{{ $truyen_breadcrumb->theloai->tentheloai }}</a></li>
    <li class="breadcrumb-item"><a href="{{ url('danh-muc/'.$truyen_breadcrumb->danhmuctruyen->slugdanhmuc) }}">{{ $truyen_breadcrumb->danhmuctruyen->tendanhmuc }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $truyen_breadcrumb->tentruyen }}</li>
  </ol>
</nav>
<div class="row">
    <div class="col-md-12">
            <h3>{{ $chapter->truyen->tentruyen }}</h3>
            <h5>Chương hiện tại : {{ $chapter->tieude_chapter }}</h5>
            <div class="col-md-5">
                <style type="text/css">
                  .isDisabled{
                    color: currentColor;
                    pointer-events: none;
                    opacity: 0.5;
                    text-decoration: none;
                  }
                </style>
              <div class="form-group">
<label for="exampleInputEmail1">Chọn chương</label>
             <p> <a  class="btn btn-primary {{ $chapter->id==$min_id->id ? 'isDisabled' : '' }}" href="{{ url('xem-chapter/'.$previous_chapter) }}">Tập Trước</a></p>

<select  name="select-chapter" id="" class="custom-select select-chapter">
  @foreach ($all_chapter as $key => $chap )
  
  <option value="{{ url('xem-chapter/'.$chap->slug_chapter) }}">{{ $chap->tieude_chapter }}</option>
    @endforeach

</select>
                         <p class="mt-4"> <a class="btn btn-primary {{ $chapter->id==$max_id->id ? 'isDisabled' : '' }}"  href="{{ url('xem-chapter/'.$next_chapter) }}">Tập Sau</a></p>

              </div>
              

</div>

</div name='noidungchuong'>
          {!! $chapter->noidung_chapter !!}
           
          </div>
          <div class="form-group">
<label for="exampleInputEmail1">Chọn chương</label>
<select  name="kichhoat" id="" class="form-select select-chapter">
  @foreach ($all_chapter as $key => $chap )
  
  <option value="{{ url('xem-chapter/'.$chap->slug_chapter) }}">{{ $chap->tieude_chapter }}</option>
    @endforeach
</select>
              </div>
              <h3>Lưu và chia sẻ chuyện :</h3>
           <a href=""><i class="fab fa-facebook"></i></a>
           <a href=""><i class="fab fa-twitter"></i></a>
           <a href=""><i class="fab fa-google"></i></a>
           <a href=""><i class="fab fa-youtube"></i></a>
           <a href=""><i class="fab fa-instagram"></i></a>
              
           <div class="row">
            <div class="col-md-12">
               <div class="fb-comments" data-href="{{ \URL::current() }}" data-width="100%" data-numposts="10"></div>

            </div>
           </div>
        </div>
</div>

      @endsection
