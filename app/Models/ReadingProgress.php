<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReadingProgress extends Model
{
    use HasFactory;

    protected $table = 'reading_progress'; // Khai báo tên bảng

    protected $fillable = [
        'user_id',
        'truyen_id',
        'last_read_chapter_id',
    ];

    /**
     * Lấy thông tin người dùng.
     */
    public function user()
    {
        return $this->belongsTo(NguoiDangTruyen::class, 'user_id');
    }

    /**
     * Lấy thông tin truyện.
     */
    public function truyen()
    {
        return $this->belongsTo(TruyenModels::class, 'truyen_id');
    }

    /**
     * Lấy thông tin chapter cuối cùng đã đọc.
     */
    public function lastReadChapter()
    {
        return $this->belongsTo(ChapterModels::class, 'last_read_chapter_id');
    }
}
