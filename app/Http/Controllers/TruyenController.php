<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\DanhmucTruyenModels;
use App\Models\TruyenModels;
use App\Models\TheloaiModels;
use Illuminate\Support\Facades\File;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use App\Models\Rating;

class TruyenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listtruyen = TruyenModels::with(['danhmuctruyen', 'theloai'])->orderBy('id', 'desc')->get();
        return view('admincp.truyen.index', compact('listtruyen'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuctruyen = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        return view('admincp.truyen.create')->with(compact('danhmuctruyen', 'theloai'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([ // Kiểm tra dữ liệu đầu vào
            'tentruyen' => 'required|unique:tbl_truyen|max:255', // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'slugtruyen' => 'required|unique:tbl_truyen|max:255', // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'tomtattruyen' => 'required', // Kiểm tra trường 'motadanhmuc' là bắt buộc]
            'tacgia' => 'required',
            'truyennoibat' => 'required',
            'loaitruyen' => 'required',
            'luotxem' => 'required',
            'tukhoa' => 'required',
            'danhmuctruyen' => 'required',
            'hinhanhtruyen' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048|dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000',
            'kichhoat' => 'required',
            'theloai' => 'required',
        ], [
            'tentruyen.unique' => 'Tên Truyện Này Đã Tồn Tại',
            'slugtruyen.unique' => 'Slug Truyện Này Đã Tồn Tại',
            'tentruyen.required' => "Phải có tên Truyện", // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'tukhoa.required' => "Phải có Từ Khóa Truyện", // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'tomtattruyen.required' => 'Phải có tóm tắt Truyện', // Kiểm tra trường 'motadanhmuc' là bắt buộc
            'tacgia.required' => 'Phải có tác giả', // Kiểm tra trường 'motadanhmuc' là bắt buộc
            'hinhanhtruyen.required' => 'Phải có hình ảnh truyện', //
            'hinhanhtruyen.image' => 'Phải có hình ảnh truyện', //
            'hinhanhtruyen.mimes' => 'Hình ảnh phải là jpeg,png,jpg,gif,svg', //
            'hinhanhtruyen.dimensions' => 'Hình ảnh phải là jpeg,png,jpg,gif,svg', //
            'slugtruyen.required' => "Phải có slug Truyện", // Kiểm tra trường 'tendanhmuc' là bắt buộc

        ]);


        $truyen = new TruyenModels();
        $truyen->tentruyen = $data['tentruyen']; // Gán giá trị từ dữ liệu đầu vào cho trường 'tendanhmuc'
        $truyen->tukhoa = $data['tukhoa'];
        $truyen->loaitruyen = $data['loaitruyen'];

        $truyen->views = $data['luotxem']; // Gán giá trị từ dữ liệu đầu vào cho trường 'tendanhmuc'

        $truyen->slugtruyen = $data['slugtruyen'];
        $truyen->id_theloai = $data['theloai'];
        $truyen->tomtattruyen = $data['tomtattruyen']; // Gán giá trị từ dữ liệu đầu vào cho trường 'motadanhmuc'
        $truyen->tacgia = $data['tacgia'];
        $truyen->kichhoat = $data['kichhoat']; // Gán giá trị từ dữ liệu đầu vào cho trường 'kichhoat'
        $truyen->truyen_noibat = $data['truyennoibat']; // Gán giá trị từ dữ liệu đầu vào cho trường 'kichhoat'
        $truyen->id_danhmuc = $data['danhmuctruyen'];
        $path = 'public/uploads/truyen/';

        $truyen->created_at = Carbon::now('Asia/Ho_Chi_Minh'); //su dung thoi gian hien tai
        //them hinh anh vao thu muc
        $get_image = $request->file('hinhanhtruyen');
        $get_name_image = $get_image->getClientOriginalName(); // Lấy tên file
        $name_image = current(explode('.', $get_name_image));
        $new_image = $name_image . rand(0, 99) . '.' . $get_image->getClientOriginalExtension();
        $get_image->move($path, $new_image);
        $truyen->hinhanhtruyen = $new_image;
        $truyen->save(); // Lưu dữ liệu vào cơ sở dữ liệu
        return redirect()->back()->with('success', 'Thêm truyện thành công'); // Chuyển hướng về trang trước và hiển thị thông báo
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id)
    {
        $truyen = TruyenModels::find($id);
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuctruyen = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        return view('admincp.truyen.edit', compact('truyen', 'danhmuctruyen', 'theloai'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([ // Kiểm tra dữ liệu đầu vào
            'tentruyen' => 'required|max:255', // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'slugtruyen' => 'required|max:255', // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'tomtattruyen' => 'required', // Kiểm tra trường 'motadanhmuc' là bắt buộc
            'tacgia' => 'required',
            'loaitruyen' => 'required',
            'luotxem' => 'required',
            'truyennoibat' => 'required',
            'tukhoa' => 'required',
            'danhmuctruyen' => 'required',
            'kichhoat' => 'required',
            'theloai' => 'required',

        ], [

            'tentruyen.required' => "Phải có tên Truyện", // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'tomtattruyen.required' => 'Phải có tóm tắt Truyện', // Kiểm tra trường 'motadanhmuc' là bắt buộc
            'tacgia.required' => "Phải có tác giả", // Kiểm tra trường 'tendanhmuc' là bắt buộc

            'slugtruyen.required' => "Phải có slug Truyện", // Kiểm tra trường 'tendanhmuc' là bắt buộc

        ]);


        $truyen = TruyenModels::find($id);
        $truyen->tentruyen = $data['tentruyen']; // Gán giá trị từ dữ liệu đầu vào cho trường 'tendanhmuc'
        $truyen->tukhoa = $data['tukhoa'];
        $truyen->loaitruyen = $data['loaitruyen'];
        $truyen->views = $data['luotxem']; // Gán giá trị từ dữ liệu đầu vào cho trường 'tendanhmuc'
        $truyen->slugtruyen = $data['slugtruyen'];
        $truyen->id_theloai = $data['theloai'];
        $truyen->tomtattruyen = $data['tomtattruyen']; // Gán giá trị từ dữ liệu đầu vào cho trường 'motadanhmuc'
        $truyen->tacgia = $data['tacgia'];
        $truyen->kichhoat = $data['kichhoat']; // Gán giá trị từ dữ liệu đầu vào cho trường 'kichhoat'
        $truyen->id_danhmuc = $data['danhmuctruyen'];
        $truyen->truyen_noibat = $data['truyennoibat']; // Gán giá trị từ dữ liệu đầu vào cho trường 'kichhoat'
        $path = 'public/uploads/truyen/';
        $truyen->updated_at = Carbon::now('Asia/Ho_Chi_Minh'); //su dung thoi gian hien tai

        //them hinh anh vao thu muc
        $get_image = $request->file('hinhanhtruyen');
        if ($get_image) {
            $path = 'public/uploads/truyen/';
            $image_path = $path . $truyen->hinhanhtruyen; // Đường dẫn đến file
            if (File::exists($image_path)) { // Kiểm tra xem file đã tồn tại hay chưa
                File::delete($image_path); // Xóa file
            }

            $get_name_image = $get_image->getClientOriginalName(); // Lấy tên file
            $name_image = current(explode('.', $get_name_image));
            $new_image = $name_image . rand(0, 99) . '.' . $get_image->getClientOriginalExtension();
            $get_image->move($path, $new_image);
            $truyen->hinhanhtruyen = $new_image;
        }
        $truyen->save(); // Lưu dữ liệu vào cơ sở dữ liệu
        return redirect()->back()->with('success', 'Cập nhật truyện thành công'); // Chuyển hướng về trang trước và hiển thị thông báo
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $truyen = TruyenModels::find($id);
        $path = 'public/uploads/truyen/';
        $image_path = $path . $truyen->hinhanhtruyen; // Đường dẫn đến file
        if (File::exists($image_path)) { // Kiểm tra xem file đã tồn tại hay chưa
            File::delete($image_path); // Xóa file
        }
        TruyenModels::find($id)->delete();
        return redirect()->back()->with('status', 'Xóa  truyện thành công');
    }
    /**
     * Lưu bình luận mới vào cơ sở dữ liệu.
     */
    public function storeComment(Request $request)
    {
        // 1. Lấy người dùng từ Request
        // Middleware 'auth:nguoidangtruyen' đã xác thực và gắn người dùng vào đây.
        $user = $request->user('nguoidangtruyen');

        // 2. Kiểm tra (chỉ để phòng trường hợp lỗi session)
        if (!$user) {
            return back()->withErrors(['comment' => 'Không thể xác định người dùng. Vui lòng đăng nhập lại.']);
        }

        // 3. Xác thực dữ liệu
        $request->validate([
            'noidung' => 'required|string|min:1|max:1000',
            'truyen_id' => 'required|exists:tbl_truyen,id',
        ]);

        // 4. Tạo bình luận mới
        Comment::create([
            'truyen_id' => $request->truyen_id,
            'user_id' => $user->id, // ✅ SỬ DỤNG ID TỪ $user
            'noidung' => $request->noidung,
            'trangthai' => 1
        ]);

        // 5. Quay lại trang
        return back()->with('success', 'Bình luận của bạn đã được gửi!');
    }
    public function updateComment(Request $request, $comment_id)
    {
        $request->validate([
            'noidung' => 'required|string|min:1|max:1000',
        ]);

        $comment = Comment::findOrFail($comment_id);
        $user_id = $request->user('nguoidangtruyen')->id;

        // Kiểm tra xem đây có đúng là chủ của bình luận không
        if ($comment->user_id !== $user_id) {
            return response()->json(['error' => 'Bạn không có quyền sửa bình luận này.'], 403);
        }

        $comment->noidung = $request->noidung;
        $comment->save();

        // Trả về nội dung mới dưới dạng JSON cho AJAX
        return response()->json([
            'success' => 'Cập nhật bình luận thành công!',
            'noidung_moi' => $comment->noidung
        ]);
    }

    //================================================
    // ✨ HÀM MỚI: XÓA BÌNH LUẬN ✨
    //================================================
    public function destroyComment(Request $request, $comment_id)
    {
        $comment = Comment::findOrFail($comment_id);
        $user_id = $request->user('nguoidangtruyen')->id;

        // Kiểm tra xem đây có đúng là chủ của bình luận không
        // (Hoặc bạn có thể thêm logic cho admin, ví dụ: || $request->user('admin')->is_admin())
        if ($comment->user_id !== $user_id) {
            return back()->with('error', 'Bạn không có quyền xóa bình luận này.');
        }

        $comment->delete();
        return back()->with('success', 'Đã xóa bình luận.');
    }
    // Đặt hàm này bên dưới hàm storeComment

    //================================================
    // ✨ HÀM MỚI: LƯU ĐÁNH GIÁ (RATING) ✨
    //================================================
    public function storeRating(Request $request)
    {
        $request->validate([
            'truyen_id' => 'required|exists:tbl_truyen,id',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $user = $request->user('nguoidangtruyen');

        // Sử dụng updateOrCreate để:
        // 1. Cập nhật nếu đã đánh giá rồi
        // 2. Tạo mới nếu chưa đánh giá
        Rating::updateOrCreate(
            [
                'truyen_id' => $request->truyen_id,
                'user_id' => $user->id
            ],
            [
                'rating' => $request->rating
            ]
        );

        // Tính lại điểm trung bình
        $truyen = TruyenModels::with('ratings')->findOrFail($request->truyen_id);
        $averageRating = round($truyen->ratings->avg('rating'), 1);
        $ratingCount = $truyen->ratings->count();

        // Trả về kết quả cho AJAX
        return response()->json([
            'success' => 'Cảm ơn bạn đã đánh giá!',
            'averageRating' => $averageRating,
            'ratingCount' => $ratingCount
        ]);
    }
}
