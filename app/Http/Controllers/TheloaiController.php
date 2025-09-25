<?php

namespace App\Http\Controllers;

use App\Models\TheloaiModels;
use Illuminate\Http\Request;

class TheloaiController extends Controller
{

    public function index()
    {
        $theloaitruyen = TheloaiModels::orderBy('id', 'desc')->get(); // Lấy tất cả danh mục
        return view('admincp.theloai.index')->with(compact('theloaitruyen'));
    }
    public function create()
    {
        return view('admincp.theloai.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([ // Kiểm tra dữ liệu đầu vào
            'tentheloai' => 'required|unique:tbl_theloai|max:255', // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'slug_theloai' => 'required|unique:tbl_theloai|max:255', // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'mota_theloai' => 'required|max:255', // Kiểm tra trường 'motadanhmuc' là bắt buộc
            'kichhoat' => 'required',
        ], [
            'tentheloai.unique' => 'Tên Thể Loại Này Đã Tồn Tại',
            'slug_theloai.unique' => 'Slug Thể Loại Này Đã Tồn Tại',
            'tentheloai.required' => "Phải có tên Thể Loại", // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'mota_theloai.required' => 'Phải có mô tả Thể Loại', // Kiểm tra trường 'motadanhmuc' là bắt buộc
        ]);


        $theloaitruyen = new TheloaiModels();
        $theloaitruyen->tentheloai = $data['tentheloai']; // Gán giá trị từ dữ liệu đầu vào cho trường 'tendanhmuc'
        $theloaitruyen->slug_theloai = $data['slug_theloai'];
        $theloaitruyen->mota_theloai = $data['mota_theloai']; // Gán giá trị từ dữ liệu đầu vào cho trường 'motadanhmuc'
        $theloaitruyen->kichhoat = $data['kichhoat']; // Gán giá trị từ dữ liệu đầu vào cho trường 'kichhoat'
        $theloaitruyen->save(); // Lưu dữ liệu vào cơ sở dữ liệu
        return redirect()->back()->with('success', 'Thêm Thể Loại truyện thành công'); // Chuyển hướng về trang trước và hiển thị thông báo
    }
    public function edit(string $id)
    {
        $theloai = TheloaiModels::find($id);
        return view('admincp.theloai.edit')->with(compact('theloai'));
    }
    public function update(Request $request, $id)
    {
        $data = $request->validate(
            [ // Kiểm tra dữ liệu đầu vào
                'tentheloai' => 'required|max:255',
                'slug_theloai' => 'required|max:255',
                'mota_theloai' => 'required',
                'kichhoat' => 'required',
            ],
            [
                'tentheloai.required' => "Phải có tên Theloai", // Kiểm tra trường 'tendanhmuc' là bắt buộc
                'mota_theloai.required' => 'Phải có mô tố Theloai', // Kiểm tra trường 'motadanhmuc' là bắt buộc

            ],
        );
        $theloai = TheloaiModels::find($id);
        $theloai->tentheloai = $data['tentheloai']; // Gán giá trị từ dữ liệu đầu vào cho trường 'tendanhmuc'
        $theloai->slug_theloai = $data['slug_theloai'];
        $theloai->mota_theloai = $data['mota_theloai']; // Gán giá trị từ dữ liệu đầu vào cho trường 'motadanhmuc'
        $theloai->kichhoat = $data['kichhoat']; // Gán giá trị từ dữ liệu đầu vào cho trường 'kichhoat'
        $theloai->save();
        return redirect()->back()->with('status', 'Cập nhật Thể Loại Truyện thành công');
    }

    public function destroy($id)
    {
        TheloaiModels::find($id)->delete();
        return redirect()->back()->with('status', 'Xóa Thể Loại Truyện thành công');
    }
}
