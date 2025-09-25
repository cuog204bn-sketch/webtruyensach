<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TheloaiModels extends Model
{
    public $timestamps = false; //set time to false
    protected $fillable = ['tentheloai', 'slug_theloai', 'mota_theloai', 'kichhoat']; //Cot muon cho phep nhap
    protected $primaryKey = 'id'; //Khoa chinh
    protected $table = 'tbl_theloai'; //Ten bang

    public function truyen()
    {
        return $this->hasMany('App\Models\TruyenModels'); //1 danh muc co nhieu truyen
    }
}
