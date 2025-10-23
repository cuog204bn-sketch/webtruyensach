<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanhmucTruyenModels extends Model
{
    public $timestamps = false; //set time to false
    protected $fillable = ['tendanhmuc', 'slugdanhmuc', 'motadanhmuc', 'kichhoat', 'views'];
    protected $primaryKey = 'id'; //Khoa chinh
    protected $table = 'tbl_danhmuc'; //Ten bang

    /**
     * Định nghĩa mối quan hệ: Một danh mục có nhiều truyện.
     * Cần chỉ rõ khóa ngoại 'id_danhmuc' để Laravel hiểu.
     */
    public function truyen()
    {
        // Đây là dòng mã đã được sửa lỗi
        return $this->hasMany('App\Models\TruyenModels', 'id_danhmuc', 'id');
    }
}
