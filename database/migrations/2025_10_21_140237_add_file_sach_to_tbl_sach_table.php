<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFileSachToTblSachTable extends Migration
{
    public function up()
    {
        Schema::table('tbl_sach', function (Blueprint $table) {
            // Thêm cột để lưu tên file PDF, đặt sau cột hinhanh_sach cho dễ nhìn
            $table->string('file_sach')->nullable()->after('hinhanh_sach');
        });
    }

    public function down()
    {
        Schema::table('tbl_sach', function (Blueprint $table) {
            $table->dropColumn('file_sach');
        });
    }
}
