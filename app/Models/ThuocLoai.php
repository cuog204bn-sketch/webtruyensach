<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThuocLoai extends Model
{

    use HasFactory;
    protected $fillable = [
        'id_theloai',
        'id_truyen'
    ];
    protected $primaryKey = 'id';
    protected $table = 'tbl_thuocloai';
}
