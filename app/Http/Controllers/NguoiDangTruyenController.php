<?php

namespace App\Http\Controllers;

use App\Models\NguoiDangTruyen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class NguoiDangTruyenController extends Controller
{
    public function index()
    {
        $list_user = NguoiDangTruyen::orderBy('id', 'DESC')->get();
        return view('admincp.nguoidangtruyen.index')->with(compact('list_user'));
    }

    public function edit($id)
    {
        $user = NguoiDangTruyen::find($id);
        return view('admincp.nguoidangtruyen.edit')->with(compact('user'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'fullname' => 'required|max:255',
            'sodienthoai' => 'required|max:20',
            'email' => 'required|email|max:255',
            // Mật khẩu không bắt buộc, chỉ cập nhật nếu người dùng nhập
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user = NguoiDangTruyen::find($id);
        $user->fullname = $data['fullname'];
        $user->sodienthoai = $data['sodienthoai'];
        $user->email = $data['email'];

        // Chỉ cập nhật mật khẩu nếu nó được nhập
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->back()->with('success', 'Cập nhật thông tin khách hàng thành công!');
    }

    public function destroy($id)
    {
        NguoiDangTruyen::find($id)->delete();
        return redirect()->back()->with('status', 'Xoá khách hàng thành công!');
    }
}
