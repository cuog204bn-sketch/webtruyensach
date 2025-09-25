<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChapterModels extends Model
{
    public $timestamps = false; //set time to false
    protected $fillable = ['id_truyen', 'tieude_chapter', 'tomtat_chapter', 'noidung_chapter', 'kichhoat_chapter', 'slug_chapter']; //Cot muon cho phep nhap
    protected $primaryKey = 'id'; //Khoa chinh
    protected $table = 'tbl_chapter'; //Ten bang

    public function truyen()
    {
        return $this->belongsTo('App\Models\TruyenModels', 'id_truyen', 'id'); //belongsTo lấy dữ liệu từ bảng khác
    }
}
