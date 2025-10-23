<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TruyenModels extends Model
{
    use HasFactory;
    protected $date = ['created_at', 'updated_at'];
    // public $timestamps = false; //set time to false
    protected $fillable = ['tentruyen', 'loaitruyen', 'slugtruyen', 'tomtattruyen', 'id_danhmuc', 'hinhanhtruyen', 'kichhoat', 'id_theloai', 'luotxem', 'tacgia', 'tukhoa', 'created_at', 'updated_at', 'truyen_noibat']; //Cot muon cho phep nhap
    protected $primaryKey = 'id'; //Khoa chinh
    protected $table = 'tbl_truyen'; //Ten bang
    public function danhmuctruyen()
    {
        return $this->belongsTo('App\Models\DanhmucTruyenModels', 'id_danhmuc', 'id'); //belongsTo lấy dữ liệu từ bảng khác
    }
    public function chapter()
    {
        return $this->hasMany('App\Models\ChapterModels', 'id_truyen', 'id'); //hasMany lấy dữ liệu từ bảng khác 
    }
    /*************  ✨ Windsurf Command ⭐  *************/
    /**
     * Get the associated The Loai
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    /*******  3dd7a5dd-9981-4140-8572-fa39c891401a  *******/
    public function theloai()
    {
        return $this->belongsTo('App\Models\TheloaiModels', 'id_theloai', 'id'); //belongsTo lấy dữ liệu từ bảng khác
    }
    public function thuocnhieudanhmuctruyen()
    {
        return $this->belongsToMany(DanhmucTruyenModels::class, 'tbl_thuocdanh', 'id_truyen', 'id_danhmuc');
    }
    public function thuocnhieutheloaitruyen()
    {
        return $this->belongsToMany(TheloaiModels::class, 'tbl_thuocloai', 'id_truyen', 'id_theloai');
    }
    public function comments()
    {
        return $this->hasMany(Comment::class, 'truyen_id')->where('trangthai', 1)->orderBy('created_at', 'DESC');
    }
    // ... (bên trong class Truyen)
    public function ratings()
    {
        return $this->hasMany(Rating::class, 'truyen_id');
    }
    // ... (bên trong class TruyenModels)

    /**
     * Những người đang theo dõi truyện này.
     */
    // ... (bên trong class TruyenModels)

    /**
     * Những người đang theo dõi truyện này.
     */
    public function followers()
    {
        return $this->belongsToMany(NguoiDangTruyen::class, 'truyen_follows', 'truyen_id', 'user_id');
    }
    public function readingProgress()
    {
        return $this->hasMany(ReadingProgress::class, 'truyen_id');
    }
}
