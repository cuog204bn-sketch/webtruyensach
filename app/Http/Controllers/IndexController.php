<?php

namespace App\Http\Controllers;

use App\Models\ChapterModels;
use Illuminate\Http\Request;
use App\Models\DanhmucTruyenModels;
use App\Models\TruyenModels;
use App\Models\TheloaiModels;

class IndexController extends Controller
{

    public function home()
    {
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $slide_truyen = TruyenModels::orderBy('id', 'desc')->where('kichhoat', 0)->take(8)->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        $truyen = TruyenModels::orderBy('id', 'desc')->where('kichhoat', 0)->get();
        return view('pages.home')->with(compact('danhmuc', 'truyen', 'theloai', 'slide_truyen'));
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
        $tendanhmuc = $id_danhmuc->tendanhmuc;
        $truyen = TruyenModels::orderBy('id', 'desc')->where('kichhoat', 0)->where('id_danhmuc', $id_danhmuc->id)->get();
        return view('pages.danhmuc')->with(compact('danhmuc', 'truyen', 'tendanhmuc', 'theloai', 'slide_truyen'));
    }
    public function theloai($slug)
    {
        $theloai = TheloaiModels::orderBy('id', 'desc')->get();
        $danhmuc = DanhmucTruyenModels::orderBy('id', 'desc')->get();
        $slide_truyen = TruyenModels::orderBy('id', 'desc')->where('kichhoat', 0)->take(8)->get();

        $id_theloai = TheloaiModels::where('slug_theloai', $slug)->first();
        $tentheloai = $id_theloai->tentheloai;
        $truyen = TruyenModels::orderBy('id', 'desc')->where('kichhoat', 0)->where('id_theloai', $id_theloai->id)->get();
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

        $truyen = TruyenModels::with('danhmuctruyen', 'theloai')->where('kichhoat', 0)->where('slugtruyen', $slug)->first();
        $chapter = ChapterModels::with('truyen')->orderBy('id', 'asc')->where('id_truyen', $truyen->id)->get();
        $chapter_dau = ChapterModels::with('truyen')->orderBy('id', 'asc')->where('id_truyen', $truyen->id)->first();
        $chapter_moinhat = ChapterModels::with('truyen')->orderBy('id', 'desc')->where('id_truyen', $truyen->id)->first();

        $cungdanhmuc = TruyenModels::with('danhmuctruyen', 'theloai')->where('kichhoat', 0)->where('id_danhmuc', $truyen->danhmuctruyen->id)->whereNotIn('id', [$truyen->id])->get();
        return view('pages.truyen')->with(compact('danhmuc', 'truyen', 'chapter', 'cungdanhmuc', 'chapter_dau', 'theloai', 'slide_truyen', 'chapter_moinhat'));
    }
    /*************  ✨ Windsurf Command 🌟  *************/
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

        // Chương tiếp theo & trước đó
        $next_chapter = ChapterModels::where('id_truyen', $truyen->id)
            ->where('id', '>', $chapter->id)
            ->min('slug_chapter');

        $previous_chapter = ChapterModels::where('id_truyen', $truyen->id)
            ->where('id', '<', $chapter->id)
            ->max('slug_chapter');

        return view('pages.chapter')->with(compact(
            'danhmuc',
            'chapter',
            'all_chapter',
            'next_chapter',
            'previous_chapter',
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
    public function timkiem_ajax(Request $request)
    {
        $data = $request->all();
        if ($data['query']) {
            $truyen = TruyenModels::where('tentruyen', 'LIKE', '%' . $data['query'] . '%')->orWhere('tukhoa', 'LIKE', '%' . $data['query'] . '%')->where('kichhoat', 0)->get();
            $output = '<ul class="dropdown-menu" style="display: block;">';
            foreach ($truyen as $key => $tr) {
                $output .= '<li class="li_search_ajax">' . $tr->tentruyen . '</li>';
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
}
