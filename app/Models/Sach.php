<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sach extends Model
{
    protected $dates = ['created_at', 'updated_at'];
    use HasFactory;
    protected $fillable = [
        'tensach',
        'slug_sach',
        'tomtatsach',
        'kichhoat',
        'luotxem',
        'tacgia', // Bạn có cột tacgia không? Nếu không thì bỏ đi
        'tukhoa',
        'created_at',
        'updated_at',
        'hinhanh_sach',
        'noidung_sach',
        'file_sach' // <-- THÊM DÒNG NÀY
    ];
    protected $primaryKey = 'id'; //Khoa chinh
    protected $table = 'tbl_sach'; //Ten bang

}
