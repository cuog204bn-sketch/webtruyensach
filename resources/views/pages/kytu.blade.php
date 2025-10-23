    @extends('../layout')

    @section('content')
    

<!-- Nav pills -->

<!-- Tab panes -->
<style>
  .kytu {
    display: inline-block;
    text-decoration: none;
    color: #333;
    background-color: #f8f9fa;
    border: 2px solid var(--border-color, #FADAE5); /* <-- SỬA MÀU HỒNG */
    border-radius: 50%;
    width: 40px;
    height: 40px;
    line-height: 36px;
    text-align: center;
    margin: 5px;
    font-weight: bold;
    font-size: 16px;
    transition: all 0.3s ease;
}

.kytu:hover {
    background-color: var(--primary-color, #E75480); /* <-- SỬA MÀU HỒNG */
    color: white;
    border-color: var(--primary-color, #E75480); /* <-- SỬA MÀU HỒNG */
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(231, 84, 128, 0.3); /* <-- SỬA MÀU HỒNG */
    text-decoration: none;
}

.kytu:active {
    transform: translateY(0);
    box-shadow: 0 2px 4px rgba(231, 84, 128, 0.3); /* <-- SỬA MÀU HỒNG */
}


@media (max-width: 768px) {
    .kytu {
        width: 35px;
        height: 35px;
        line-height: 31px;
        font-size: 14px;
        margin: 3px;
    }
}

@media (max-width: 576px) {
    .kytu {
        width: 30px;
        height: 30px;
        line-height: 26px;
        font-size: 12px;
        margin: 2px;
    } 
   
.kytu.primary {
    background-color: var(--primary-color, #E75480); /* <-- SỬA MÀU HỒNG */
    color: white;
    border-color: var(--primary-color, #E75480); /* <-- SỬA MÀU HỒNG */
}

.kytu.success {
    background-color: #28a745;
    color: white;
    border-color: #28a745;
}

.kytu.dark {
    background-color: #343a40;
    color: white;
    border-color: #343a40;
}

.kytu.outline {
    background-color: transparent;
    color: var(--primary-color, #E75480); /* <-- SỬA MÀU HỒNG */
    border-color: var(--primary-color, #E75480); /* <-- SỬA MÀU HỒNG */
}

.kytu.outline:hover {
    background-color: var(--primary-color, #E75480); /* <-- SỬA MÀU HỒNG */
    color: white;
}
}
</style>
              <div id="tab_danhmuctruyen"></div>
              <h3 class="title_truyen">Lọc truyện theo ký tự từ A - Z </h3>
            <a class="kytu primary" href="{{ url('kytu/0-9') }}">0-9</a>
              @foreach (range('A', 'Z') as $char)
             <a class="kytu" href="{{ url('kytu/'.$char) }}">{{ $char }}</a>
              @endforeach

    <h3 class="title_truyen">Sách mới cập nhập</h3>
<div class="album py-5 bg-light">
        <div class="container">
            
                 <table class="table table-striped">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Tên Truyện</th>
                     <th scope="col">Hình Ảnh Truyện</th>
                    <th scope="col">Danh Mục</th>
                    <th scope="col">Thể Loại Truyện</th>
                    <th scope="col">Lượt Xem</th>
                    <th scope="col">Xem Truyện</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($truyen as $key =>$tr)
                    <tr>
                    <th scope="row">{{ $key }}</th>
                    <td><a target="_blank" href="{{ url('xem-truyen/'.$tr->slugtruyen) }}">{{ $tr->tentruyen }}</a></td>
                    <td><img src="{{ asset("public/uploads/truyen/$tr->hinhanhtruyen") }}" alt="" width="100px" height="100px"></td>
                    <td>{{ $tr->danhmuctruyen->tendanhmuc }}</td>
                    <td>{{ $tr->theloai->tentheloai }}</td>
                    <td>{{ $tr->views }}</td>
                    <td><a target="_blank" href="{{ url('xem-truyen/'.$tr->slugtruyen) }}">Xem</a></td>
                    </tr>
                 @endforeach
                </tbody>
                </table>

          </div>

       
      </div>
     


      @endsection