<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    /**
     * Các trường được phép gán hàng loạt.
     */
    protected $fillable = [
        'noidung',
        'user_id',
        'truyen_id',
        'trangthai'
    ];

    /**
     * Lấy thông tin người dùng (từ bảng tbl_nguoidangtruyen)
     * đã viết bình luận này.
     */
    public function user()
    {
        return $this->belongsTo(NguoiDangTruyen::class, 'user_id', 'id');
    }

    /**
     * Lấy thông tin truyện mà bình luận này thuộc về.
     */
    public function truyen()
    {
        // Giả sử model truyện của bạn tên là TruyenModels
        return $this->belongsTo(TruyenModels::class, 'truyen_id');
    }
} // DẤU } THỪA ĐÃ ĐƯỢC XÓA BỎ