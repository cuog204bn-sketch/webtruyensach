<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChapterModels;
use Illuminate\Support\Facades\Log;
use App\Models\TruyenModels;
use App\Notifications\NewChapterNotification; // <-- THÊM MỚI
use Illuminate\Support\Facades\Notification;


class ChapterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chapter = ChapterModels::with('truyen')->orderBy('id', 'desc')->get(); //sắp xếp theo thứ tự tăng dần
        return view(view: 'admincp.chapter.index')->with(compact('chapter'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $truyen = TruyenModels::orderBy('id', 'desc')->get();
        return view(view: 'admincp.chapter.create')->with(compact('truyen'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([ // Kiểm tra dữ liệu đầu vào
            'tieude_chapter' => 'required|unique:tbl_chapter|max:255', // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'slug_chapter' => 'required|unique:tbl_chapter|max:255', // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'tomtat_chapter' => 'required', // Kiểm tra trường 'motadanhmuc' là bắt buộc
            'noidung_chapter' => 'required',
            'kichhoat_chapter' => 'required',
            'id_truyen' => 'required',
        ], [
            'tieude_chapter.unique' => 'Tên Chapter Này Đã Tồn Tại',
            'slug_chapter.unique' => 'Slug Chapter Này Đã Tồn Tại',
            'tieude_chapter.required' => "Phải có tên Chapter", // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'tomtattruyen.required' => 'Phải có tóm tắt Chapter', // Kiểm tra trường 'motadanhmuc' là bắt buộc
            'noidung_chapter.required' => 'Phải có nội dung Chapter', // Kiểm tra trường 'motadanhmuc' là bắt buộc
            'slug_chapter.required' => "Phải có slug Chapter", // Kiểm tra trường 'tendanhmuc' là bắt buộc

        ]);


        $chapter = new ChapterModels();
        $chapter->tieude_chapter = $data['tieude_chapter']; // Gán giá trị từ dữ liệu đầu vào cho trường 'tendanhmuc'
        $chapter->slug_chapter = $data['slug_chapter'];
        $chapter->tomtat_chapter = $data['tomtat_chapter']; // Gán giá trị từ dữ liệu đầu vào cho trường 'motadanhmuc'
        $chapter->noidung_chapter = $data['noidung_chapter']; // Gán giá trị từ dữ liệu đầu vào cho trường 'motadanhmuc'
        $chapter->kichhoat_chapter = $data['kichhoat_chapter']; // Gán giá trị từ dữ liệu đầu vào cho trường 'kichhoat'
        $chapter->id_truyen = $data['id_truyen'];
        $chapter->save(); // Lưu dữ liệu vào cơ sở dữ liệu
        try {
            // Lấy thông tin truyện liên quan (cần có quan hệ 'truyen' trong ChapterModels)
            $truyen = $chapter->truyen;

            // Nếu truyện tồn tại và đã được kích hoạt
            if ($truyen && $truyen->kichhoat == 0) {
                // Lấy danh sách những người đang theo dõi truyện này
                $followers = $truyen->followers; // Sử dụng quan hệ đã tạo ở bước trước

                // Gửi notification đến tất cả followers
                if ($followers->isNotEmpty()) {
                    Notification::send($followers, new NewChapterNotification($chapter));
                }
            }
        } catch (\Exception $e) {
            // Ghi log lỗi nếu có vấn đề khi gửi thông báo, nhưng không làm dừng quá trình
            Log::error('Error sending new chapter notification: ' . $e->getMessage());
        }
        // =============================================
        // ✨ KẾT THÚC CODE GỬI THÔNG BÁO ✨
        // =============================================

        return redirect()->back()->with('success', 'Thêm Chapter thành công'); // Chuyển hướng về trang trước và hiển thị thông báo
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
    public function edit(string $id)
    {
        $chapter = ChapterModels::find($id);
        $truyen = TruyenModels::orderBy('id', 'desc')->get();
        return view(view: 'admincp.chapter.edit')->with(compact('truyen', 'chapter'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([ // Kiểm tra dữ liệu đầu vào
            'tieude_chapter' => 'required|max:255', // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'slug_chapter' => 'required|max:255', // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'tomtat_chapter' => 'required', // Kiểm tra trường 'motadanhmuc' là bắt buộc
            'noidung_chapter' => 'required',
            'kichhoat_chapter' => 'required',
            'id_truyen' => 'required',
        ], [
            'tieude_chapter.unique' => 'Tên Chapter Này Đã Tồn Tại',
            'slug_chapter.unique' => 'Slug Chapter Này Đã Tồn Tại',
            'tieude_chapter.required' => "Phải có tên Chapter", // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'tomtattruyen.required' => 'Phải có tóm tắt Chapter', // Kiểm tra trường 'motadanhmuc' là bắt buộc
            'noidung_chapter.required' => 'Phải có nội dung Chapter', // Kiểm tra trường 'motadanhmuc' là bắt buộc
            'slug_chapter.required' => "Phải có slug Chapter", // Kiểm tra trường 'tendanhmuc' là bắt buộc

        ]);


        $chapter = ChapterModels::find($id);
        $chapter->tieude_chapter = $data['tieude_chapter']; // Gán giá trị từ dữ liệu đầu vào cho trường 'tendanhmuc'
        $chapter->slug_chapter = $data['slug_chapter'];
        $chapter->tomtat_chapter = $data['tomtat_chapter']; // Gán giá trị từ dữ liệu đầu vào cho trường 'motadanhmuc'
        $chapter->noidung_chapter = $data['noidung_chapter']; // Gán giá trị từ dữ liệu đầu vào cho trường 'motadanhmuc'
        $chapter->kichhoat_chapter = $data['kichhoat_chapter']; // Gán giá trị từ dữ liệu đầu vào cho trường 'kichhoat'
        $chapter->id_truyen = $data['id_truyen'];
        $chapter->save(); // Lưu dữ liệu vào cơ sở dữ liệu
        return redirect()->back()->with('success', 'Cập nhật Chapter thành công'); // Chuyển hướng về trang trước và hiển thị thông báo
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        ChapterModels::find($id)->delete();
        return redirect()->back()->with('status', 'Xóa Chapter thành công');
    }
}
