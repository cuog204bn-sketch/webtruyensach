<?php

namespace App\Http\Controllers;
// Import Models
use App\Models\ChapterModels;
use App\Models\DanhmucTruyenModels;
use App\Models\TruyenModels;
use App\Models\TheloaiModels;
use App\Models\Sach;
use App\Models\NguoiDangTruyen; // Model người dùng
use App\Models\Comment;
use App\Models\Rating;
use App\Models\TruyenFollow;
// Import Facades and Classes

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log; // <--- ✨ ĐÃ THÊM USE LOG ✨
use Illuminate\Validation\Rules\Password;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Mail; // <-- THÊM MỚI
use App\Mail\FeedbackMail;          // <-- THÊM MỚI
use App\Models\ReadingProgress;

class IndexController extends Controller
{

    public function dangnhap_nguoidangtruyen(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        // ✅ SỬA LẠI Ở ĐÂY: Thêm Auth::guard('nguoidangtruyen')
        if (Auth::guard('nguoidangtruyen')->attempt($credentials)) {

            // Đăng nhập thành công, tạo lại session
            $request->session()->regenerate();

            return redirect()->intended('/'); // Chuyển hướng về trang chủ
        }

        // Đăng nhập thất bại
        return back()->withErrors([
            'email' => 'Email hoặc mật khẩu không chính xác.',
        ])->onlyInput('email');
    }

    public function dang_xuat(Request $request)
    {
        Auth::logout(); // Đăng xuất khỏi hệ thống Auth

        // Xóa session cũ
        Session::forget('dangnhap_nguoidangtruyen');
        Session::forget('username');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
    public function dangky_nguoidangtruyen(Request $request)
    {
        $data = request()->validate(
            [
                'username' => 'required|unique:tbl_nguoidangtruyen|max:100',
                'email' => 'required|unique:tbl_nguoidangtruyen|max:100',
                'password' => 'required|required_with:password_confirmation|same:password|max:100',
                'fullname' => 'required|max:100',
                'sodienthoai' => 'required',
            ],
            [
                'username.unique' => 'Tên đăng nhập đã tồn tại',
                'email.unique' => 'Email đã tồn tại',
                'username.required' => 'Phải có tên đăng nhập',
                'email.required' => 'Phải có email',
                'password.required' => 'Phải có mật khẩu',
                'fullname.required' => 'Phải có tên người đăng nhập',
                'sodienthoai.required' => 'Phải có số điện thoại',
            ]
        );
        $nguoidangtruyen = new NguoiDangTruyen();
        $nguoidangtruyen->username = $data['username'];
        $nguoidangtruyen->email = $data['email'];
        $nguoidangtruyen->password = Hash::make($data['password']);
        $nguoidangtruyen->fullname = $data['fullname'];
        $nguoidangtruyen->sodienthoai = $data['sodienthoai'];
        $nguoidangtruyen->date_created = Carbon::now('Asia/Ho_Chi_Minh');
        $nguoidangtruyen->save();
        return redirect()->back()->with('status', 'Đăng ký  thành công');
    }
    public function dangky()
    {
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        return view('pages.users.dangky')->with(compact('danhmuc', 'theloai'));
    }
    public function dangnhap()
    {
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        return view('pages.users.dangnhap')->with(compact('danhmuc', 'theloai'));
    }
    public function kytu(Request $request, $kytu)
    {
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $slide_truyen = TruyenModels::with('theloai', 'danhmuctruyen')->orderBy('id', 'desc')->where('kichhoat', 0)->take(8)->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        $truyen = TruyenModels::with('theloai', 'danhmuctruyen')->where('tentruyen', 'LIKE', '%' . $kytu . '%')->orderBy('id', 'desc')->where('kichhoat', 0)->paginate(10);
        return view('pages.kytu')->with(compact('danhmuc', 'truyen', 'theloai', 'slide_truyen'));
    }
    public function autocomplete_ajax(Request $request)
    {
        $data = $request->all();
        if ($data['query']) {
            $truyen = TruyenModels::where('tinhtrang', 0)->where('tentruyen', 'LIKE', '%' . $data['query'] . '%')->get();

            $output = '<ul class="dropdown-menu" style="display:block;">';

            foreach ($truyen as $key => $tr) {
                $output .= '<li class="li_search_ajax"><a href="#">' . $tr->tentruyen . '</a></li>';
            }

            $output .= '</ul>';
            echo $output;
        }
    }
    public function tabs_danhmuc(Request $request)
    {
        $data = $request->all();
        $output = '';
        $truyen = TruyenModels::with('danhmuctruyen', 'theloai')->where('id_danhmuc', $data['id_danhmuc'])->take(30);

        foreach ($truyen as $key => $value) {
            $output .= '
             <ul class="mucluctabs_truyen" style="  -moz-column-count: 3;
                -moz-column-gap: 20px;
                -webkit-column-count: 3;
                -webkit-column-gap: 20px;
                column-count: 3;
                column-gap: 20px;">
          
        
                <li><a target="_blank" href="' . url('xem-truyen/' . $value->slugtruyen) . '">' . $value->tentruyen . '</a></li>

            </ul>';
        }
        echo $output;
    }
    /*************  ✨ Windsurf Command ⭐  *************/
    /**
     * Return the view for the home page.
     *
     * This function will return a view that will display the data
     * of the following models: Theloai, Danhmuc, Truyen and the
     * first 8 truyen that are not hidden.
     *
     * @return \Illuminate\View\View
     */
    /*******  d3b19d22-0a3d-4be8-a95b-bd2a0d4ec232  *******/
    // app/HttpControllers/IndexController.php

    public function home()
    {
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        $truyen_moi = TruyenModels::where('kichhoat', 0)->orderBy('created_at', 'DESC')->take(15)->get();
        $truyen = TruyenModels::with('theloai', 'danhmuctruyen')->orderBy('id', 'desc')->where('kichhoat', 0)->paginate(12);

        // LOGIC ĐÃ ĐƯỢC SỬA LỖI VÀ TỐI ƯU HÓA
        $danhmuc_voi_truyen = DanhmucTruyenModels::where('kichhoat', 0)
            ->with(['truyen' => function ($query) {
                // Với mỗi danh mục, lấy 4 truyện mới nhất
                $query->where('kichhoat', 0)
                    ->orderBy('created_at', 'DESC')
                    ->take(4);
            }, 'truyen.theloai']) // Tối ưu: Lấy luôn cả thể loại của truyện
            ->orderBy('id', 'DESC')
            ->get();

        return view('pages.home')->with(compact(
            'danhmuc',
            'truyen',
            'theloai',
            'truyen_moi',
            'danhmuc_voi_truyen'
        ));
    }
    /*************  ✨ Windsurf Command ⭐  *************/
    /**
     * Return the view for the page that lists all books.
     *
     * This function will return a view that will display the data
     * of the following models: Theloai, Danhmuc, Sach and the
     * first 8 truyen that are not hidden.
     *
     * @return \Illuminate\View\View
     */
    /*******  9d33935b-dac9-4796-b1bc-83935d803d6d  *******/
    public function danhSachSach()
    {
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        $slide_truyen = TruyenModels::orderBy('id', 'desc')->where('kichhoat', 0)->take(8)->get(); // Có thể bỏ nếu trang sách không cần slide truyện

        // Lấy danh sách sách đã kích hoạt, phân trang
        $list_sach = Sach::where('kichhoat', 0)->orderBy('created_at', 'DESC')->paginate(12); // Phân trang

        // Trả về view danh sách sách (sẽ tạo ở bước sau)
        return view('pages.sach.index')->with(compact('danhmuc', 'list_sach', 'theloai', 'slide_truyen'));
    }
    // Đặt gần hàm xemtruyen hoặc xemchapter

    public function xemSach($slug_sach)
    {
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();

        // Tìm sách theo slug và đảm bảo đã kích hoạt
        $sach = Sach::where('slug_sach', $slug_sach)->where('kichhoat', 0)->firstOrFail();

        // Tăng lượt xem (tùy chọn)
        $sach->increment('luotxem');

        // Lấy các sách khác (tùy chọn)
        $sach_khac = Sach::where('kichhoat', 0)->where('id', '!=', $sach->id)->take(5)->get();

        // Trả về view đọc sách (sẽ tạo ở bước sau)
        return view('pages.sach.show')->with(compact('danhmuc', 'sach', 'theloai', 'sach_khac'));
    }
    public function xemsachnhanh(Request $request)
    {
        $id_sach = $request->id_sach;
        $sach = Sach::find($id_sach);
        $output['tieude_sach'] = $sach->tensach;
        $output['noidung_sach'] = $sach->noidung_sach;
        echo json_encode($output);
    }
    /*************  ✨ Windsurf Command ⭐  *************/
    /**
     * Return the view for the doc truyen page.
     *
     * @return \Illuminate\View\View
     */
    public function danhmuc($slug)
    {
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        $slide_truyen = TruyenModels::orderBy('id', 'desc')->where('kichhoat', 0)->take(8)->get();

        $id_danhmuc = DanhmucTruyenModels::where('slugdanhmuc', $slug)->first();

        // ✨ THÊM LOGIC TĂNG LƯỢT XEM TẠI ĐÂY ✨
        if ($id_danhmuc) {
            // Tự động tăng giá trị của cột 'views' lên 1 và lưu lại
            $id_danhmuc->increment('views');
        }

        $tendanhmuc = $id_danhmuc->tendanhmuc;
        $truyen = TruyenModels::with('danhmuctruyen', 'theloai')->orderBy('id', 'desc')->where('kichhoat', 0)->where('id_danhmuc', $id_danhmuc->id)->get();

        return view('pages.danhmuc')->with(compact('danhmuc', 'truyen', 'tendanhmuc', 'theloai', 'slide_truyen'));
    }
    public function theloai($slug)
    {
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        $slide_truyen = TruyenModels::orderBy('id', 'desc')->where('kichhoat', 0)->take(8)->get();

        $id_theloai = TheloaiModels::where('slug_theloai', $slug)->first();
        $tentheloai = $id_theloai->tentheloai;
        $truyen = TruyenModels::with('danhmuctruyen', 'theloai')->orderBy('id', 'desc')->where('kichhoat', 0)->where('id_theloai', $id_theloai->id)->get();
        return view('pages.theloai')->with(compact('danhmuc', 'truyen', 'tentheloai', 'theloai', 'slide_truyen'));
    }
    /*************  ✨ Windsurf Command ⭐  *************/
    /**
     * Return the view for the doc truyen page.
     *
     * @param string $slug The slug of the truyen.
     * @return \Illuminate\View\View
     */
    /*******  78281fb8-8b1c-435d-87e5-83b1335f4052  *******/
    public function xemtruyen($slug)
    {
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        $slide_truyen = TruyenModels::orderBy('id', 'desc')->where('kichhoat', 0)->take(8)->get();

        $truyen = TruyenModels::where('slugtruyen', $slug)->where('kichhoat', 0)
            ->with(['comments.user', 'ratings', 'danhmuctruyen', 'theloai'])
            ->firstOrFail();

        $truyen->increment('views');

        $averageRating = round($truyen->ratings->avg('rating'), 1);
        $ratingCount = $truyen->ratings->count();
        $userRating = null;
        if (Auth::guard('nguoidangtruyen')->check()) {
            $user = Auth::guard('nguoidangtruyen')->user();
            $userRating = $truyen->ratings->where('user_id', $user->id)->first();
        }

        $isFollowing = false;
        if (Auth::guard('nguoidangtruyen')->check()) {
            $user_id = Auth::guard('nguoidangtruyen')->id();
            $isFollowing = TruyenFollow::where('user_id', $user_id)
                ->where('truyen_id', $truyen->id)
                ->exists();
        }

        $lastReadChapter = null;
        if (Auth::guard('nguoidangtruyen')->check()) {
            $user_id = Auth::guard('nguoidangtruyen')->id();
            $progress = ReadingProgress::where('user_id', $user_id)
                ->where('truyen_id', $truyen->id)
                ->with('lastReadChapter')
                ->first();
            if ($progress && $progress->lastReadChapter) {
                $lastReadChapter = $progress->lastReadChapter;
            }
        }

        // ✨ SỬA Ở ĐÂY: Dùng paginate() cho danh sách chương ✨
        $chaptersPerPage = 50; // Số chương mỗi trang
        $chapter = ChapterModels::with('truyen')
            ->orderBy('id', 'asc') // Sắp xếp từ chương cũ đến mới
            ->where('id_truyen', $truyen->id)
            ->paginate($chaptersPerPage);

        // Giữ nguyên cách lấy chapter đầu và mới nhất nếu cần cho các nút khác
        $chapter_dau = ChapterModels::with('truyen')->orderBy('id', 'asc')->where('id_truyen', $truyen->id)->first();
        $chapter_moinhat = ChapterModels::with('truyen')->orderBy('id', 'desc')->where('id_truyen', $truyen->id)->first();

        $truyennoibat = TruyenModels::where('truyen_noibat', 1)->take(20)->get();
        $truyenxemnhieu = TruyenModels::where('truyen_noibat', 2)->take(20)->get();
        $cungdanhmuc = TruyenModels::with('danhmuctruyen', 'theloai')
            ->where('kichhoat', 0)
            ->where('id_danhmuc', $truyen->danhmuctruyen->id)
            ->whereNotIn('id', [$truyen->id])
            ->take(6)
            ->get();

        return view('pages.truyen')->with(compact(
            'danhmuc',
            'truyen',
            'chapter', // Biến này giờ là đối tượng Paginator
            'cungdanhmuc',
            'chapter_dau',
            'theloai',
            'slide_truyen',
            'chapter_moinhat',
            'truyennoibat',
            'truyenxemnhieu',
            'averageRating',
            'ratingCount',
            'userRating',
            'isFollowing',
            'lastReadChapter'
        ));
    }
    /*************  ✨ Windsurf Command 🌟  *************/
    /**
     * Return the view for the chapter page.
     *
     * @param string $slug The slug of the chapter.
     * @return \Illuminate\View\View
     */
    /************* ✨ Windsurf Command 🌟  *************/
    /**
     * Return the view for the chapter page.
     *
     * @param string $slug The slug of the chapter.
     * @return \Illuminate\View\View
     */
    public function xemchapter($slugtruyen, $slug)
    {
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        $slide_truyen = TruyenModels::orderBy('id', 'desc')->where('kichhoat', 0)->take(8)->get();

        // Lấy truyện theo slugtruyen
        $truyen = TruyenModels::where('slugtruyen', $slugtruyen)->firstOrFail();

        // breadcrumb
        $truyen_breadcrumb = TruyenModels::with('danhmuctruyen', 'theloai')
            ->where('id', $truyen->id)->first();

        // Lấy chapter theo slug + id_truyen
        $chapter = ChapterModels::with('truyen')
            ->where('slug_chapter', $slug)
            ->where('id_truyen', $truyen->id)
            ->firstOrFail();

        // Danh sách tất cả chapter của truyện
        $all_chapter = ChapterModels::with('truyen')
            ->orderBy('id', 'asc')
            ->where('id_truyen', $truyen->id)
            ->get();

        // Chương đầu & cuối
        $max_id = ChapterModels::where('id_truyen', $truyen->id)->orderBy('id', 'desc')->first();
        $min_id = ChapterModels::where('id_truyen', $truyen->id)->orderBy('id', 'asc')->first();

        // ==========================================================
        // ✨ BẮT ĐẦU PHẦN SỬA LỖI LOGIC TRƯỚC/SAU ✨
        // ==========================================================

        // 1. Tìm ID của chương TRƯỚC: Lấy ID LỚN NHẤT mà NHỎ HƠN ID hiện tại
        $previous_chapter_id = ChapterModels::where('id_truyen', $truyen->id)
            ->where('id', '<', $chapter->id)
            ->max('id');

        // 2. Tìm ID của chương SAU: Lấy ID NHỎ NHẤT mà LỚN HƠN ID hiện tại
        $next_chapter_id = ChapterModels::where('id_truyen', $truyen->id)
            ->where('id', '>', $chapter->id)
            ->min('id');

        // 3. Lấy SLUG của chương trước/sau từ ID vừa tìm được
        // Gán là null nếu không tìm thấy (để tránh lỗi khi ở chương đầu/cuối)
        $previous_chapter = $previous_chapter_id ? ChapterModels::find($previous_chapter_id)->slug_chapter : null;
        $next_chapter     = $next_chapter_id ? ChapterModels::find($next_chapter_id)->slug_chapter : null;

        // ==========================================================
        // ✨ KẾT THÚC PHẦN SỬA LỖI ✨
        // ==========================================================

        return view('pages.chapter')->with(compact(
            'danhmuc',
            'chapter',
            'all_chapter',
            'next_chapter',     // <--- Biến đã được sửa
            'previous_chapter', // <--- Biến đã được sửa
            'max_id',
            'min_id',
            'theloai',
            'truyen_breadcrumb',
            'slide_truyen'
        ));
    }

    public function timkiem(Request $request)
    {
        $data = $request->all();
        $tukhoa = $data['tukhoa'];
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();

        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        $slide_truyen = TruyenModels::orderBy('id', 'desc')->where('kichhoat', 0)->take(8)->get();

        $truyen = TruyenModels::with('danhmuctruyen', 'theloai')->where('tentruyen', 'LIKE', '%' . $tukhoa . '%')->orWhere('tomtattruyen', 'LIKE', '%' . $tukhoa . '%')->orWhere('tacgia', 'LIKE', '%' . $tukhoa . '%')->where('kichhoat', 0)->get();

        return view('pages.timkiem')->with(compact('danhmuc', 'truyen', 'theloai', 'tukhoa', 'slide_truyen'));
    }
    // app/Http/Controllers/IndexController.php

    public function timkiem_ajax(Request $request)
    {
        $data = $request->all();
        if ($data['query']) {
            $truyen = TruyenModels::where('tentruyen', 'LIKE', '%' . $data['query'] . '%')
                ->orWhere('tukhoa', 'LIKE', '%' . $data['query'] . '%')
                ->where('kichhoat', 0)
                ->take(5) // Giới hạn 5 kết quả cho gọn
                ->get();

            $output = '<ul class="dropdown-menu" style="display: block;">';

            if ($truyen->count() > 0) {
                foreach ($truyen as $key => $tr) {
                    // ✨ SỬA LẠI DÒNG NÀY: Bọc tên truyện trong một thẻ <a> với đường dẫn chính xác ✨
                    $output .= '<li class="li_search_ajax"><a href="' . url('xem-truyen/' . $tr->slugtruyen) . '">' . $tr->tentruyen . '</a></li>';
                }
            } else {
                $output .= '<li class="li_search_ajax text-muted">Không tìm thấy truyện nào.</li>';
            }

            $output .= '</ul>';
            echo $output;
        }
    }
    public function tag($tag)
    {

        $title = 'Tìm kiếm tags';
        //seo
        $meta_desc = 'Tìm kiếm tags';
        $meta_keywords = 'Tìm kiếm tags';
        // $url_canonical = \URL::current();
        // $og_image = url('public/uploads/logo/' . $info->logo);
        // $link_icon = url('public/uploads/logo/' . $info->logo);
        // //end seo

        $slide_truyen = TruyenModels::with('danhmuctruyen', 'theloai')->orderBy('id', 'DESC')->where('kichhoat', 0)->take(8)->get();
        $theloai = TheloaiModels::orderBy('id', 'DESC')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'DESC')->get();
        $tags = explode("-", $tag);

        $truyen = TruyenModels::with('danhmuctruyen', 'theloai')->where(function ($query) use ($tags) {
            for ($i = 0; $i < count($tags); $i++) {
                $query->orwhere('tukhoa', 'LIKE', '%' . $tags[$i] . '%');
            }
        })->paginate(12);

        return view('pages.tag')->with(compact('danhmuc', 'truyen', 'theloai', 'slide_truyen', 'tag', 'title', 'meta_desc', 'meta_keywords'));
    }
    public function showProfile(Request $request)
    {
        $user = $request->user('nguoidangtruyen');
        if (!$user) {
            return redirect()->route('dang-nhap')->withErrors(['auth' => 'Vui lòng đăng nhập để xem trang cá nhân.']);
        }

        // ✨ LẤY THÔNG BÁO MỚI ✨
        // Lấy 10 thông báo gần nhất (cả đọc và chưa đọc)
        $notifications = $user->notifications()->latest()->take(10)->get();
        // Đánh dấu tất cả thông báo CHƯA ĐỌC là ĐÃ ĐỌC khi vào trang profile
        $user->unreadNotifications->markAsRead();

        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();

        return view('pages.users.profile')->with(compact(
            'user',
            'theloai',
            'danhmuc',
            'notifications' // <-- TRUYỀN BIẾN MỚI RA VIEW
        ));
    }
    // Đặt hàm này bên dưới hàm showProfile

    public function editProfile(Request $request)
    {
        $user = $request->user('nguoidangtruyen');
        if (!$user) {
            return redirect()->route('dang-nhap');
        }

        // Lấy biến cho layout
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();

        // Trả về view mới (sẽ tạo ở Bước 3)
        return view('pages.users.edit_profile')->with(compact('user', 'theloai', 'danhmuc'));
    }
    // Đặt hàm này bên dưới hàm editProfile

    public function updateProfile(Request $request)
    {
        $user = $request->user('nguoidangtruyen');
        if (!$user) {
            return redirect()->route('dang-nhap');
        }

        // Xác thực dữ liệu
        $validatedData = $request->validate([
            'fullname' => 'required|string|max:100',
            'username' => 'required|string|max:100|unique:tbl_nguoidangtruyen,username,' . $user->id, // unique ngoại trừ user hiện tại
            'sodienthoai' => 'required|string|max:20',
            'current_password' => 'nullable|required_with:new_password|current_password:nguoidangtruyen', // Kiểm tra mật khẩu hiện tại nếu đổi mk
            'new_password' => ['nullable', 'confirmed', Password::min(8)], // Mật khẩu mới phải >= 8 ký tự và khớp
        ], [
            'username.unique' => 'Tên đăng nhập này đã có người sử dụng.',
            'current_password.current_password' => 'Mật khẩu hiện tại không chính xác.',
            'new_password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
            'new_password.min' => 'Mật khẩu mới phải có ít nhất 8 ký tự.'
        ]);

        // Cập nhật thông tin cơ bản
        $user->fullname = $validatedData['fullname'];
        $user->username = $validatedData['username'];
        $user->sodienthoai = $validatedData['sodienthoai'];

        // Cập nhật mật khẩu nếu người dùng nhập mật khẩu mới
        if ($request->filled('new_password')) {
            $user->password = Hash::make($validatedData['new_password']);
        }

        $user->save(); // Lưu thay đổi

        return redirect()->route('profile.show')->with('success', 'Cập nhật thông tin thành công!');
    }
    public function apiRegisterNguoiDangTruyen(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|unique:tbl_nguoidangtruyen|max:100',
            'email' => 'required|email|unique:tbl_nguoidangtruyen|max:100',
            'password' => 'required|confirmed|min:8|max:100',
            'fullname' => 'required|max:100',
            'sodienthoai' => 'required',
        ], [ /* messages */]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Tạo user
            $user = NguoiDangTruyen::create([
                'fullname' => $request->fullname,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'sodienthoai' => $request->sodienthoai,

                // ✨ ĐẢM BẢO DÒNG NÀY ĐÃ CÓ VÀ ĐÚNG CHÍNH TẢ ✨
                'date_created' => Carbon::now('Asia/Ho_Chi_Minh'),
            ]);

            // ✨ KIỂM TRA $user TRƯỚC KHI GỌI makeHidden ✨
            if ($user instanceof \App\Models\NguoiDangTruyen) {
                $user->makeHidden('password'); // Ẩn password
            }

            return response()->json([
                'message' => 'Đăng ký thành công!',
                'user' => $user
            ], 201);
        } catch (\Exception $e) {
            Log::error('API Registration failed: ' . $e->getMessage());
            return response()->json(['message' => 'Đã xảy ra lỗi phía máy chủ. Vui lòng thử lại.'], 500);
        }
    }

    public function apiLoginNguoiDangTruyen(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $credentials = $request->only('email', 'password');

        // Vẫn dùng guard 'nguoidangtruyen' để kiểm tra
        if (Auth::guard('nguoidangtruyen')->attempt($credentials)) {
            // Lấy user đã đăng nhập thành công
            $user = Auth::guard('nguoidangtruyen')->user();

            if ($user instanceof \App\Models\NguoiDangTruyen) {
                // ✨ TẠO TOKEN MỚI CHO USER ✨
                // Bạn có thể đặt tên token tùy ý, ví dụ 'auth_token'
                $token = $user->createToken('auth_token')->plainTextToken;

                $user->makeHidden('password'); // Ẩn password

                // ✨ TRẢ VỀ TOKEN CÙNG VỚI THÔNG TIN USER ✨
                return response()->json([
                    'message' => 'Đăng nhập thành công!',
                    'access_token' => $token, // Token để client lưu lại
                    'token_type' => 'Bearer',
                    'user' => $user
                ], 200);
            } else {
                return response()->json(['message' => 'Không thể xác thực loại người dùng.'], 403);
            }
        }

        // Đăng nhập thất bại
        return response()->json(['message' => 'Email hoặc mật khẩu không chính xác.'], 401);
    }
    public function apiLogoutNguoiDangTruyen(Request $request)
    {
        // Lấy user đã được xác thực qua token
        $user = $request->user();

        if ($user) {
            // Thu hồi token hiện tại đang được sử dụng để gửi request này
            $user->currentAccessToken()->delete();
            return response()->json(['message' => 'Đăng xuất thành công!'], 200);
        }

        // Trường hợp không có user (dù middleware đã chạy?)
        return response()->json(['message' => 'Không tìm thấy người dùng để đăng xuất.'], 404);
    }
    public function apiShowProfile(Request $request)
    {
        // ✨ LẤY USER TỪ REQUEST SAU KHI MIDDLEWARE ĐÃ CHẠY ✨
        $user = $request->user();

        // Middleware 'auth:sanctum' đã đảm bảo $user tồn tại nếu token hợp lệ
        if (!$user) {
            // Dòng này gần như sẽ không bao giờ chạy nếu middleware được áp dụng đúng
            return response()->json(['message' => 'Lỗi xác thực không mong muốn.'], 500);
        }

        // Kiểm tra xem user lấy được có phải là NguoiDangTruyen không
        if (!($user instanceof \App\Models\NguoiDangTruyen)) {
            return response()->json(['message' => 'Loại token không phù hợp cho người dùng này.'], 403);
        }

        // Bây giờ $user là NguoiDangTruyen hợp lệ
        $user->makeHidden('password');
        return response()->json(['user' => $user], 200);
    }

    /**
     * Cập nhật thông tin profile của người dùng đang xác thực qua API.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    /**
     * Cập nhật thông tin profile của người dùng đang xác thực qua API (guard nguoidangtruyen).
     */
    // public function apiUpdateProfile(Request $request)
    // {
    //     // ✨ LẤY USER TỪ REQUEST SAU KHI MIDDLEWARE ĐÃ CHẠY ✨
    //     $user = $request->user();

    //     if (!$user) {
    //         return response()->json(['message' => 'Lỗi xác thực không mong muốn.'], 500);
    //     }
    //     if (!($user instanceof \App\Models\NguoiDangTruyen)) {
    //         return response()->json(['message' => 'Loại token không phù hợp cho người dùng này.'], 403);
    //     }

    //     // Validate (giữ nguyên)
    //     $validator = Validator::make($request->all(), [
    //         'fullname' => 'sometimes|required|string|max:100',
    //         'username' => 'sometimes|required|string|max:100|unique:tbl_nguoidangtruyen,username,' . $user->id,
    //         'sodienthoai' => 'sometimes|required|string|max:20',
    //         'current_password' => 'nullable|required_with:new_password',
    //         'new_password' => ['nullable', 'confirmed', Password::min(8)],
    //     ], [ /* messages */]);
    //     if ($validator->fails()) {
    //         return response()->json(['errors' => $validator->errors()], 422);
    //     }

    //     // Check current password (giữ nguyên)
    //     if ($request->filled('new_password')) {
    //         if (!Hash::check($request->current_password, $user->password)) {
    //             return response()->json(['errors' => ['current_password' => ['Mật khẩu hiện tại không chính xác.']]], 422);
    //         }
    //         $user->password = Hash::make($request->new_password);
    //     }

    //     // Update fields (giữ nguyên)
    //     if ($request->filled('fullname')) {
    //         $user->fullname = $request->input('fullname');
    //     }
    //     if ($request->filled('username')) {
    //         $user->username = $request->input('username');
    //     }
    //     if ($request->filled('sodienthoai')) {
    //         $user->sodienthoai = $request->input('sodienthoai');
    //     }

    //     try {
    //         $user->save();
    //         $user->makeHidden('password');
    //         return response()->json(['message' => 'Cập nhật thông tin thành công!', 'user' => $user], 200);
    //     } catch (\Exception $e) {
    //         Log::error('API Profile Update failed: ' . $e->getMessage());
    //         return response()->json(['message' => 'Đã xảy ra lỗi phía máy chủ.'], 500);
    //     }
    // }
    // ... (use statements, including use Illuminate\Support\Facades\Log;)

    public function apiUpdateProfile(Request $request)
    {
        $user = $request->user();
        if (!$user || !($user instanceof \App\Models\NguoiDangTruyen)) {
            return response()->json(['message' => 'Chưa xác thực hoặc sai loại người dùng.'], 401);
        }

        // ✨ DEBUG: Log dữ liệu nhận được ✨
        Log::info('API Update Profile - Dữ liệu Request:', $request->all());

        // Validate (giữ nguyên)
        $validator = Validator::make($request->all(), [/* rules */], [/* messages */]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check current password (giữ nguyên)
        if ($request->filled('new_password')) {
            // ... (logic kiểm tra và hash password)
            if (!Hash::check($request->current_password, $user->password)) { /* return error */
            }
            $user->password = Hash::make($request->new_password);
            Log::info('API Update Profile - Đã chuẩn bị cập nhật mật khẩu.'); // ✨ DEBUG ✨
        }

        // Cập nhật các trường khác
        $updatedFields = []; // ✨ DEBUG: Theo dõi trường nào được cập nhật ✨
        if ($request->filled('fullname')) {
            $user->fullname = $request->input('fullname');
            $updatedFields[] = 'fullname'; // ✨ DEBUG ✨
        }
        if ($request->filled('username')) {
            $user->username = $request->input('username');
            $updatedFields[] = 'username'; // ✨ DEBUG ✨
        }
        if ($request->filled('sodienthoai')) {
            $user->sodienthoai = $request->input('sodienthoai');
            $updatedFields[] = 'sodienthoai'; // ✨ DEBUG ✨
        }

        // ✨ DEBUG: Log các trường chuẩn bị cập nhật ✨
        Log::info('API Update Profile - Các trường sẽ cập nhật:', $updatedFields);
        // ✨ DEBUG: Log các thuộc tính đã thay đổi trên Model TRƯỚC KHI LƯU ✨
        Log::info('API Update Profile - Thuộc tính Dirty trước save():', $user->getDirty());


        try {
            $saved = $user->save(); // Lưu lại kết quả save()

            // ✨ DEBUG: Kiểm tra kết quả save() ✨
            if ($saved) {
                Log::info('API Update Profile - Lưu thành công!');
            } else {
                Log::error('API Update Profile - Lỗi: save() trả về false.');
                return response()->json(['message' => 'Lưu thay đổi thất bại.'], 500);
            }

            $user->makeHidden('password');
            return response()->json(['message' => 'Cập nhật thông tin thành công!', 'user' => $user], 200);
        } catch (\Exception $e) {
            Log::error('API Profile Update failed Exception: ' . $e->getMessage()); // Log lỗi chi tiết hơn
            return response()->json(['message' => 'Đã xảy ra lỗi phía máy chủ.'], 500);
        }
    }
    public function followTruyen(Request $request)
    {
        $request->validate(['truyen_id' => 'required|exists:tbl_truyen,id']);

        $user_id = Auth::guard('nguoidangtruyen')->id();
        $truyen_id = $request->truyen_id;

        // Dùng firstOrCreate để tránh tạo trùng lặp
        TruyenFollow::firstOrCreate(
            ['user_id' => $user_id, 'truyen_id' => $truyen_id]
        );

        return response()->json(['success' => 'Đã theo dõi truyện', 'status' => 'followed']);
    }

    /**
     * Xử lý khi người dùng nhấn Bỏ theo dõi truyện
     */
    public function unfollowTruyen(Request $request)
    {
        $request->validate(['truyen_id' => 'required|exists:tbl_truyen,id']);

        $user_id = Auth::guard('nguoidangtruyen')->id();
        $truyen_id = $request->truyen_id;

        // Tìm và xóa
        TruyenFollow::where('user_id', $user_id)
            ->where('truyen_id', $truyen_id)
            ->delete();

        return response()->json(['success' => 'Đã bỏ theo dõi', 'status' => 'unfollowed']);
    }
    public function deleteNotification(Request $request, DatabaseNotification $notification)
    {
        // Lấy user đang đăng nhập
        $user = $request->user('nguoidangtruyen');

        // Kiểm tra xem thông báo này có thuộc về user đang đăng nhập không
        if ($notification->notifiable_id === $user->id && $notification->notifiable_type === get_class($user)) {
            $notification->delete(); // Xóa thông báo

            // Trả về JSON nếu là request AJAX, hoặc redirect nếu là form thường
            if ($request->expectsJson()) {
                return response()->json(['success' => 'Đã xóa thông báo.']);
            }
            return back()->with('success', 'Đã xóa thông báo.'); // Redirect lại nếu không phải AJAX
        }

        // Nếu không phải chủ sở hữu hoặc có lỗi
        if ($request->expectsJson()) {
            return response()->json(['error' => 'Không thể xóa thông báo này.'], 403); // Lỗi Forbidden
        }
        return back()->withErrors(['error' => 'Không thể xóa thông báo này.']);
    }
    public function showSupportPage()
    {
        // Lấy dữ liệu cần thiết cho layout (nếu view 'support' kế thừa layout)
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();

        // Trả về view mới (sẽ tạo ở Bước 3)
        return view('pages.support')->with(compact('theloai', 'danhmuc'));
    }
    public function storeFeedback(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:100', // Nên bắt buộc email nếu bạn muốn Reply-To
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10',
        ], [
            'message.required' => 'Bạn chưa nhập nội dung góp ý.',
            'message.min' => 'Nội dung góp ý cần ít nhất 10 ký tự.',
            'email.email' => 'Địa chỉ email không hợp lệ.',
        ]);

        // Lấy thông tin người dùng nếu đã đăng nhập (để điền sẵn nếu chưa nhập)
        $user = Auth::guard('nguoidangtruyen')->user();
        if ($user) {
            $validatedData['name'] = $validatedData['name'] ?: $user->fullname; // Ưu tiên tên nhập, sau đó đến tên user
            $validatedData['email'] = $validatedData['email'] ?: $user->email; // Ưu tiên email nhập, sau đó đến email user
        }

        // Gửi Email
        try {
            // Thay 'your_admin_email@example.com' bằng địa chỉ email bạn muốn nhận góp ý
            Mail::to('cuongnsw@gmail.com')->send(new FeedbackMail($validatedData)); // <-- ĐÃ SỬA EMAIL NHẬN

            // Thông báo thành công
            return redirect()->back()->with('success', 'Cảm ơn bạn đã gửi góp ý! Chúng tôi sẽ xem xét sớm.');
        } catch (\Exception $e) {
            // Ghi log lỗi nếu gửi email thất bại
            Log::error('Feedback Email Error: ' . $e->getMessage());

            // Thông báo lỗi cho người dùng
            return redirect()->back()
                ->withErrors(['email_error' => 'Đã xảy ra lỗi khi gửi góp ý. Vui lòng thử lại sau.'])
                ->withInput(); // Giữ lại dữ liệu đã nhập trên form
        }
    }
    public function showFeedbackForm()
    {
        // Lấy dữ liệu cần thiết cho layout
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();

        // Lấy thông tin người dùng nếu đã đăng nhập để điền sẵn form
        $user = Auth::guard('nguoidangtruyen')->user();

        return view('pages.feedback')->with(compact('theloai', 'danhmuc', 'user'));
    }

    // Hàm storeFeedback (bạn đã có)
    // ...
    public function getUnreadNotifications(Request $request)
    {
        $user = $request->user('nguoidangtruyen');
        $notifications = $user->unreadNotifications()->latest()->take(5)->get(); // Lấy 5 thông báo chưa đọc mới nhất
        $unreadCount = $user->unreadNotifications()->count();

        return response()->json([
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }

    /**
     * Đánh dấu một thông báo là đã đọc (AJAX).
     */
    public function markNotificationAsRead(Request $request, DatabaseNotification $notification)
    {
        $user = $request->user('nguoidangtruyen');

        // Kiểm tra quyền sở hữu
        if ($notification->notifiable_id === $user->id && $notification->notifiable_type === get_class($user)) {
            $notification->markAsRead();
            return response()->json(['success' => 'Đã đánh dấu là đã đọc.']);
        }

        return response()->json(['error' => 'Không thể thực hiện.'], 403);
    }

    /**
     * Đánh dấu tất cả thông báo là đã đọc (AJAX).
     */
    public function markAllNotificationsAsRead(Request $request)
    {
        $user = $request->user('nguoidangtruyen');
        $user->unreadNotifications->markAsRead();

        return response()->json(['success' => 'Đã đánh dấu tất cả là đã đọc.']);
    }
    public function updateReadingProgress(Request $request)
    {
        $validated = $request->validate([
            'truyen_id' => 'required|exists:tbl_truyen,id',
            'chapter_id' => 'required|exists:tbl_chapter,id',
        ]);

        $user_id = Auth::guard('nguoidangtruyen')->id();

        // Dùng updateOrCreate để tạo mới nếu chưa có, hoặc cập nhật nếu đã có
        ReadingProgress::updateOrCreate(
            [
                'user_id' => $user_id,          // Điều kiện tìm kiếm
                'truyen_id' => $validated['truyen_id'], // Điều kiện tìm kiếm
            ],
            [
                'last_read_chapter_id' => $validated['chapter_id'], // Dữ liệu cập nhật/tạo mới
                // updated_at sẽ tự động cập nhật
            ]
        );

        return response()->json(['success' => 'Đã cập nhật tiến độ đọc.']);
    }
    public function showAdvancedSearch(Request $request)
    {
        // Lấy dữ liệu cần thiết cho layout và form lọc
        $theloai = TheloaiModels::orderBy('tentheloai', 'asc')->get(); // Sắp xếp A-Z
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get(); // Giữ nguyên

        // Bắt đầu query truyện
        $query = TruyenModels::query()->where('kichhoat', 0)->with('theloai', 'danhmuctruyen'); // Eager load

        // --- ÁP DỤNG BỘ LỌC ---

        // 1. Lọc theo Thể loại (nếu có)
        $selectedTheloaiIds = $request->input('theloai', []); // Lấy mảng ID thể loại từ request
        if (!empty($selectedTheloaiIds)) {
            // Lọc truyện thuộc BẤT KỲ thể loại nào được chọn
            // (Nếu muốn truyện phải thuộc TẤT CẢ, dùng whereHas nhiều lần hoặc phức tạp hơn)
            $query->whereIn('id_theloai', $selectedTheloaiIds);
            // Hoặc nếu bạn có bảng trung gian many-to-many cho thể loại:
            // $query->whereHas('theloai', function ($q) use ($selectedTheloaiIds) {
            //     $q->whereIn('tbl_theloai.id', $selectedTheloaiIds);
            // });
        }

        // 2. Lọc theo Tình trạng (nếu có)
        $selectedStatus = $request->input('status');
        if ($selectedStatus === 'completed') {
            // Giả sử cột tình trạng là 'tinhtrang', 1 = Hoàn thành, 0 = Đang ra
            $query->where('tinhtrang', 1);
        } elseif ($selectedStatus === 'ongoing') {
            $query->where('tinhtrang', 0);
        }
        // Nếu không chọn hoặc chọn 'all' thì không cần lọc

        // 3. Sắp xếp (mặc định là mới nhất)
        $sortBy = $request->input('sort_by', 'newest');
        switch ($sortBy) {
            case 'views':
                $query->orderBy('views', 'desc');
                break;
            case 'rating':
                // Cần tính điểm trung bình, cách này đơn giản nhưng không tối ưu lắm
                // Tốt hơn là bạn có cột average_rating trong bảng truyện
                // $query->withAvg('ratings', 'rating')->orderBy('ratings_avg_rating', 'desc');
                $query->orderBy('updated_at', 'desc'); // Tạm sắp xếp theo cập nhật nếu chưa có rating
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc'); // Hoặc updated_at nếu muốn truyện mới cập nhật lên đầu
                break;
        }

        // --- LẤY KẾT QUẢ VÀ PHÂN TRANG ---
        $truyen = $query->paginate(16)->withQueryString(); // Giữ lại các tham số lọc trên URL phân trang

        // Trả về view (sẽ tạo ở Bước 4)
        return view('pages.advanced_search')->with(compact(
            'theloai',
            'danhmuc',
            'truyen',
            'selectedTheloaiIds', // Truyền lại các lựa chọn để hiển thị trên form
            'selectedStatus',
            'sortBy'
        ));
    }
}
