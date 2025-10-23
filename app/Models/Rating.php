<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use HasFactory;
    protected $fillable = ['truyen_id', 'user_id', 'rating'];

    // Một đánh giá thuộc về 1 truyện
    public function truyen()
    {
        return $this->belongsTo(TruyenModels::class, 'truyen_id');
    }

    // Một đánh giá thuộc về 1 người dùng
    public function user()
    {
        return $this->belongsTo(NguoiDangTruyen::class, 'user_id');
    }
}
