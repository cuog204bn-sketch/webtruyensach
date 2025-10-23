<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens; // Thêm trait này cho API

class NguoiDangTruyen extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens; // Thêm HasApiTokens

    /**
     * Chỉ định rõ tên bảng mà model này sử dụng.
     */
    protected $table = 'tbl_nguoidangtruyen';

    /**
     * Tắt tính năng timestamp (created_at và updated_at) tự động.
     */
    public $timestamps = false;

    /**
     * Các trường được phép gán hàng loạt (mass-assignable).
     */
    protected $fillable = [
        'fullname',
        'username',
        'email',
        'password',
        'sodienthoai',
        'date_created', // Thêm 'date_created' vào fillable
    ];

    /**
     * Các trường nên được ẩn khi chuyển thành mảng hoặc JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Các trường nên được chuyển kiểu dữ liệu.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function ratings()
    {
        return $this->hasMany(Rating::class, 'user_id');
    }
    // ... (bên trong class NguoiDangTruyen)

    /**
     * Những truyện mà người này đang theo dõi.
     */
    // ... (bên trong class NguoiDangTruyen)

    /**
     * Những truyện mà người này đang theo dõi.
     */
    public function following()
    {
        return $this->belongsToMany(TruyenModels::class, 'truyen_follows', 'user_id', 'truyen_id');
    }
    public function readingProgress()
    {
        return $this->hasMany(ReadingProgress::class, 'user_id');
    }
} // DẤU } THỪA ĐÃ ĐƯỢC XÓA BỎ