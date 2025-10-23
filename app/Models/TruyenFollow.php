<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TruyenFollow extends Model
{
    use HasFactory;

    // Đặt tên bảng (nếu tên bảng không theo chuẩn 'truyen_follows')
    // protected $table = 'truyen_follows'; 

    // Cho phép gán hàng loạt
    protected $fillable = ['user_id', 'truyen_id'];
}
