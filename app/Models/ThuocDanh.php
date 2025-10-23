<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThuocDanh extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_danhmuc',
        'id_truyen'
    ];
    protected $primaryKey = 'id';
    protected $table = 'tbl_thuocdanh';
}
