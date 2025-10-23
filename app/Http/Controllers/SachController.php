<?php

namespace App\Http\Controllers;

use App\Models\Sach;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class SachController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list_sach = Sach::orderBy('id', 'desc')->paginate(10); // Lấy tất cả danh mục
        return view('admincp.sach.index')->with(compact('list_sach'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admincp.sach.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tensach' => 'required|unique:tbl_sach|max:255',
            'slug_sach' => 'required|unique:tbl_sach|max:255',
            'tomtat_sach' => 'required',
            'luotxem' => 'required|integer|min:0', // Nên là integer >= 0
            'noidung_sach' => 'required',
            'tukhoa' => 'required',
            'hinhanh_sach' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048|dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000',
            'kichhoat' => 'required',
            'file_sach' => 'required|mimes:pdf|max:102400'
        ], [
            // ... messages validation giữ nguyên ...
            'hinhanh_sach.required' => 'Phải có hình ảnh Sách',
            'hinhanh_sach.image' => 'File tải lên phải là hình ảnh.',
            'hinhanh_sach.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif, svg.',
            'hinhanh_sach.dimensions' => 'Kích thước hình ảnh không hợp lệ.',
            'file_sach.required' => 'Phải có file sách PDF.',
            'file_sach.mimes' => 'File sách phải là định dạng PDF.',
            'file_sach.max' => 'File PDF không được vượt quá 100MB.',
        ]);

        $sach = new Sach();
        $sach->tensach = $data['tensach'];
        $sach->tukhoa = $data['tukhoa'];
        $sach->luotxem = $data['luotxem'];
        $sach->slug_sach = $data['slug_sach'];
        $sach->tomtat_sach = $data['tomtat_sach'];
        $sach->noidung_sach = $data['noidung_sach'];
        $sach->kichhoat = $data['kichhoat'];
        $sach->created_at = Carbon::now('Asia/Ho_Chi_Minh');

        $new_image = null; // Khởi tạo

        // ======================================================
        // ✨ BẮT ĐẦU CODE XỬ LÝ UPLOAD HÌNH ẢNH (ĐÃ THÊM LẠI) ✨
        // ======================================================
        if ($request->hasFile('hinhanh_sach')) {
            $path_img = 'public/uploads/sach/';
            $get_image = $request->file('hinhanh_sach');
            try {
                $get_name_image = $get_image->getClientOriginalName();
                $name_image = pathinfo($get_name_image, PATHINFO_FILENAME); // Lấy tên file an toàn
                $new_image = $name_image . '_' . time() . '.' . $get_image->getClientOriginalExtension(); // Tạo tên mới

                Log::info('Sach Store - Attempting to move image: ' . $path_img . $new_image);

                if ($get_image->move($path_img, $new_image)) { // Di chuyển file
                    Log::info('Sach Store - Image moved successfully.');
                    $sach->hinhanh_sach = $new_image; // GÁN TÊN FILE MỚI VÀO MODEL
                } else {
                    Log::error('Sach Store - Image move() failed.');
                    return redirect()->back()->withErrors(['hinhanh_sach' => 'Không thể lưu file ảnh.'])->withInput();
                }
            } catch (\Exception $e) {
                Log::error('Sach Store - Image Upload Exception: ' . $e->getMessage());
                return redirect()->back()->withErrors(['hinhanh_sach' => 'Lỗi khi tải lên hình ảnh: ' . $e->getMessage()])->withInput();
            }
        } else {
            // Trường hợp này không nên xảy ra do có validation 'required'
            Log::warning('Sach Store - No hinhanh_sach file found in request!');
            return redirect()->back()->withErrors(['hinhanh_sach' => 'Không tìm thấy file hình ảnh.'])->withInput();
        }
        // ======================================================
        // ✨ KẾT THÚC CODE XỬ LÝ HÌNH ẢNH ✨
        // ======================================================


        // Xử lý upload file PDF (giữ nguyên code cũ của bạn)
        if ($request->hasFile('file_sach')) {
            $path_pdf = 'public/uploads/sach_files/';
            $pdf_file = $request->file('file_sach');
            $pdf_name = time() . '_' . $pdf_file->getClientOriginalName();
            try {
                if ($pdf_file->move($path_pdf, $pdf_name)) {
                    $sach->file_sach = $pdf_name;
                } else {
                    Log::error('Sach Store - PDF move() failed.');
                    return redirect()->back()->withErrors(['file_sach' => 'Không thể lưu file PDF.'])->withInput();
                }
            } catch (\Exception $e) {
                Log::error('Sach Store - PDF Upload Exception: ' . $e->getMessage());
                return redirect()->back()->withErrors(['file_sach' => 'Lỗi khi tải lên file PDF: ' . $e->getMessage()])->withInput();
            }
        }
        // Lưu ý: Validation yêu cầu file_sach, nên trường hợp else không cần thiết nếu validation hoạt động đúng

        // Kiểm tra lần cuối trước khi lưu (để debug nếu cần)
        // Log::info('Sach Store - Data before save:', $sach->toArray());

        try {
            $sach->save();
            return redirect()->back()->with('success', 'Thêm sách thành công');
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Sach Store - DB Save QueryException: ' . $e->getMessage());
            // Kiểm tra xem có phải lỗi do thiếu cột hinhanh_sach không
            if (str_contains($e->getMessage(), "Field 'hinhanh_sach' doesn't have a default value")) {
                return redirect()->back()->withErrors(['db_error' => 'Lỗi cơ sở dữ liệu: Cột hình ảnh không được để trống. Vui lòng kiểm tra lại quá trình upload ảnh.'])->withInput();
            }
            return redirect()->back()->withErrors(['db_error' => 'Lỗi khi lưu sách vào cơ sở dữ liệu.'])->withInput();
        } catch (\Exception $e) {
            Log::error('Sach Store - DB Save General Exception: ' . $e->getMessage());
            return redirect()->back()->withErrors(['db_error' => 'Lỗi không xác định khi lưu sách.'])->withInput();
        }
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
        $sach = Sach::findOrFail($id);
        return view('admincp.sach.edit')->with(compact('sach'));
    }

    /**
     * Update the specified resource in storage.
     */

    // ... các use khác

    // ... bên trong class SachController

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'tensach' => 'required|max:255',
            // Rule unique cần bỏ qua ID hiện tại khi update
            'slug_sach' => 'required|max:255|unique:tbl_sach,slug_sach,' . $id,
            'tomtat_sach' => 'required',
            'luotxem' => 'required|integer|min:0',
            'noidung_sach' => 'required',
            'tukhoa' => 'required',
            // Ảnh không bắt buộc khi update
            'hinhanh_sach' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048|dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000',
            'kichhoat' => 'required',
            // PDF cũng không bắt buộc
            'file_sach' => 'nullable|mimes:pdf|max:102400',
        ], [
            // ... messages validation giữ nguyên ...
            'slug_sach.unique' => 'Slug Sách này đã tồn tại.',
            'hinhanh_sach.image' => 'File tải lên phải là hình ảnh.',
            'hinhanh_sach.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif, svg.',
            'file_sach.mimes' => 'File sách phải là định dạng PDF.',
            'file_sach.max' => 'File PDF không được vượt quá 100MB.',
        ]);

        $sach = Sach::findOrFail($id); // Dùng findOrFail để xử lý nếu không tìm thấy sách
        $sach->tensach = $data['tensach'];
        $sach->tukhoa = $data['tukhoa'];
        $sach->luotxem = $data['luotxem'];
        $sach->slug_sach = $data['slug_sach'];
        $sach->tomtat_sach = $data['tomtat_sach'];
        $sach->noidung_sach = $data['noidung_sach'];
        $sach->kichhoat = $data['kichhoat'];
        $sach->updated_at = Carbon::now('Asia/Ho_Chi_Minh'); // Chỉ cập nhật updated_at

        // ======================================================
        // ✨ BẮT ĐẦU CODE XỬ LÝ CẬP NHẬT HÌNH ẢNH ✨
        // ======================================================
        if ($request->hasFile('hinhanh_sach')) {
            $path_img = 'public/uploads/sach/';
            $get_image = $request->file('hinhanh_sach');
            try {
                $get_name_image = $get_image->getClientOriginalName();
                $name_image = pathinfo($get_name_image, PATHINFO_FILENAME);
                $new_image = $name_image . '_' . time() . '.' . $get_image->getClientOriginalExtension();

                Log::info('Sach Update - Attempting to move image: ' . $path_img . $new_image);

                if ($get_image->move($path_img, $new_image)) {
                    Log::info('Sach Update - Image moved successfully.');
                    // Xóa ảnh cũ CHỈ KHI đã di chuyển ảnh mới thành công
                    $old_image_path = $path_img . $sach->hinhanh_sach;
                    if ($sach->hinhanh_sach && File::exists($old_image_path)) {
                        File::delete($old_image_path);
                        Log::info('Sach Update - Deleted old image: ' . $old_image_path);
                    }
                    $sach->hinhanh_sach = $new_image; // Cập nhật tên ảnh mới
                } else {
                    Log::error('Sach Update - Image move() failed.');
                    return redirect()->back()->withErrors(['hinhanh_sach' => 'Không thể lưu file ảnh mới.'])->withInput();
                }
            } catch (\Exception $e) {
                Log::error('Sach Update - Image Upload Exception: ' . $e->getMessage());
                return redirect()->back()->withErrors(['hinhanh_sach' => 'Lỗi khi tải lên hình ảnh mới: ' . $e->getMessage()])->withInput();
            }
        }
        // Nếu không có file ảnh mới thì giữ nguyên ảnh cũ ($sach->hinhanh_sach không thay đổi)
        // ======================================================
        // ✨ KẾT THÚC CODE XỬ LÝ HÌNH ẢNH ✨
        // ======================================================


        // Xử lý cập nhật file PDF (giữ nguyên code cũ của bạn)
        if ($request->hasFile('file_sach')) {
            $path_pdf = 'public/uploads/sach_files/';
            $pdf_file = $request->file('file_sach');
            $pdf_name = time() . '_' . $pdf_file->getClientOriginalName();
            try {
                if ($pdf_file->move($path_pdf, $pdf_name)) {
                    // Xóa file PDF cũ nếu tồn tại
                    $old_pdf_path = $path_pdf . $sach->file_sach;
                    if ($sach->file_sach && File::exists($old_pdf_path)) {
                        File::delete($old_pdf_path);
                        Log::info('Sach Update - Deleted old PDF: ' . $old_pdf_path);
                    }
                    $sach->file_sach = $pdf_name; // Cập nhật tên file mới
                } else {
                    Log::error('Sach Update - PDF move() failed.');
                    return redirect()->back()->withErrors(['file_sach' => 'Không thể lưu file PDF mới.'])->withInput();
                }
            } catch (\Exception $e) {
                Log::error('Sach Update - PDF Upload Exception: ' . $e->getMessage());
                return redirect()->back()->withErrors(['file_sach' => 'Lỗi khi tải lên file PDF mới: ' . $e->getMessage()])->withInput();
            }
        }
        // Nếu không có file PDF mới thì giữ nguyên file cũ

        try {
            $sach->save();
            return redirect()->back()->with('status', 'Cập nhật sách thành công'); // Đổi thành 'status' cho nhất quán với destroy
        } catch (\Exception $e) {
            Log::error('Sach Update - DB Save Error: ' . $e->getMessage());
            return redirect()->back()->withErrors(['db_error' => 'Lỗi khi cập nhật sách vào cơ sở dữ liệu.'])->withInput();
        }
    }

    // ... (hàm destroy giữ nguyên)
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sach = Sach::find($id);
        if (!$sach) {
            return redirect()->back()->with('error', 'Không tìm thấy sách.');
        }

        // Xóa ảnh bìa (giữ nguyên)
        $path_img = 'public/uploads/sach/';
        $image_path = $path_img . $sach->hinhanh_sach;
        if (File::exists($image_path)) {
            File::delete($image_path);
        }

        // ✨ THÊM LOGIC XÓA FILE PDF ✨
        $path_pdf = 'public/uploads/sach_files/';
        $pdf_path = $path_pdf . $sach->file_sach;
        if ($sach->file_sach && File::exists($pdf_path)) {
            File::delete($pdf_path);
        }

        $sach->delete(); // Xóa bản ghi trong database
        return redirect()->back()->with('status', 'Xóa Sách thành công');
    }
}
