<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DanhmucTruyenModels;
use App\Models\TruyenModels;
use App\Models\ChapterModels; // <-- Thêm
use App\Models\NguoiDangTruyen; // <-- Thêm
use App\Models\Comment;        // <-- Thêm
// use App\Models\Feedback; // <-- Thêm nếu bạn có Model Feedback

class HomeController extends Controller
{
    public function __construct()
    {
        // Giữ nguyên middleware auth cho admin (nếu bạn dùng guard admin riêng, hãy đổi 'auth' thành guard đó)
        $this->middleware('auth');
    }

    public function index()
    {
        // --- THỐNG KÊ TỔNG QUAN ---
        $totalTruyen = TruyenModels::where('kichhoat', 0)->count();
        $totalChapter = ChapterModels::count();
        $totalUsers = NguoiDangTruyen::count();
        $totalComments = Comment::count();
        // $totalFeedback = class_exists(Feedback::class) ? Feedback::count() : 0; // Đếm feedback nếu có Model

        // --- HOẠT ĐỘNG GẦN ĐÂY ---
        $latestTruyen = TruyenModels::orderBy('created_at', 'DESC')->take(5)->get();
        $latestUsers = NguoiDangTruyen::orderBy('date_created', 'DESC')->take(5)->get(); // Sắp xếp theo ngày tạo
        $latestComments = Comment::with('user', 'truyen')->orderBy('created_at', 'DESC')->take(5)->get(); // Lấy cả user và truyện
        // $latestFeedback = class_exists(Feedback::class) ? Feedback::orderBy('created_at', 'DESC')->take(5)->get() : collect(); // Lấy feedback nếu có Model

        // --- TOP LISTS (Giữ nguyên) ---
        $top_danhmuc = DanhmucTruyenModels::orderBy('views', 'DESC')->take(5)->get();
        $top_truyen = TruyenModels::orderBy('views', 'DESC')->take(5)->get();

        // --- TRUYỀN DỮ LIỆU RA VIEW ---
        return view('home')->with(compact(
            'totalTruyen',
            'totalChapter',
            'totalUsers',
            'totalComments',
            // 'totalFeedback',
            'latestTruyen',
            'latestUsers',
            'latestComments',
            // 'latestFeedback',
            'top_danhmuc',
            'top_truyen'
        ));
    }
}
