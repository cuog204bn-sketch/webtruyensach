<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DanhmucTruyenModels;

class DanhmucTruyenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $danhmuctruyen = DanhmucTruyenModels::orderBy('id', 'desc')->get(); // Lấy tất cả danh mục
        return view('admincp.danhmuctruyen.index')->with(compact('danhmuctruyen'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admincp.danhmuctruyen.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([ // Kiểm tra dữ liệu đầu vào
            'tendanhmuc' => 'required|unique:tbl_danhmuc|max:255', // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'slugdanhmuc' => 'required|unique:tbl_danhmuc|max:255', // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'motadanhmuc' => 'required|max:255', // Kiểm tra trường 'motadanhmuc' là bắt buộc
            'kichhoat' => 'required',
        ], [
            'tendanhmuc.unique' => 'Tên Danh Mục Này Đã Tồn Tại',
            'slugdanhmuc.unique' => 'Slug Danh Mục Này Đã Tồn Tại',
            'tendanhmuc.required' => "Phải có tên danh mục", // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'motadanhmuc.required' => 'Phải có mô tả danh mục', // Kiểm tra trường 'motadanhmuc' là bắt buộc
        ]);


        $danhmuctruyen = new DanhmucTruyenModels();
        $danhmuctruyen->tendanhmuc = $data['tendanhmuc']; // Gán giá trị từ dữ liệu đầu vào cho trường 'tendanhmuc'
        $danhmuctruyen->slugdanhmuc = $data['slugdanhmuc'];
        $danhmuctruyen->motadanhmuc = $data['motadanhmuc']; // Gán giá trị từ dữ liệu đầu vào cho trường 'motadanhmuc'
        $danhmuctruyen->kichhoat = $data['kichhoat']; // Gán giá trị từ dữ liệu đầu vào cho trường 'kichhoat'
        $danhmuctruyen->save(); // Lưu dữ liệu vào cơ sở dữ liệu
        return redirect()->back()->with('success', 'Thêm danh mục truyện thành công'); // Chuyển hướng về trang trước và hiển thị thông báo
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
        $danhmuc = DanhmucTruyenModels::find($id);
        return view('admincp.danhmuctruyen.edit')->with(compact('danhmuc'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([ // Kiểm tra dữ liệu đầu vào
            'tendanhmuc' => 'required|max:255', // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'slugdanhmuc' => 'required|max:255',
            'motadanhmuc' => 'required|max:255', // Kiểm tra trường 'motadanhmuc' là bắt buộc
            'kichhoat' => 'required',
        ], [
            'tendanhmuc.required' => "Phải có tên danh mục", // Kiểm tra trường 'tendanhmuc' là bắt buộc
            'slugdanhmuc.required' => "Phải có slug danh mục",
            'motadanhmuc.required' => 'Phải có mô tả danh mục', // Kiểm tra trường 'motadanhmuc' là bắt buộc
        ]);


        $danhmuctruyen = DanhmucTruyenModels::find($id);
        $danhmuctruyen->tendanhmuc = $data['tendanhmuc']; // Gán giá trị từ dữ liệu đầu vào cho trường 'tendanhmuc'
        $danhmuctruyen->slugdanhmuc = $data['slugdanhmuc'];
        $danhmuctruyen->motadanhmuc = $data['motadanhmuc']; // Gán giá trị từ dữ liệu đầu vào cho trường 'motadanhmuc'
        $danhmuctruyen->kichhoat = $data['kichhoat']; // Gán giá trị từ dữ liệu đầu vào cho trường 'kichhoat'
        $danhmuctruyen->save(); // Lưu dữ liệu vào cơ sở dữ liệu
        return redirect()->back()->with('success', 'Cập nhật danh mục truyện thành công'); // Chuyển hướng về trang trước và hiển thị thông báo
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DanhmucTruyenModels::find($id)->delete();
        return redirect()->back()->with('status', 'Xóa danh mục truyện thành công');
    }
}
