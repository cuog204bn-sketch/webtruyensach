<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixCommentsForeignKey extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('comments', function (Blueprint $table) {
            // 1. Gỡ bỏ khóa ngoại cũ đang trỏ đến bảng 'users'
            // Tên khóa ngoại 'comments_user_id_foreign' được lấy từ thông báo lỗi
            $table->dropForeign('comments_user_id_foreign');

            // 2. Thêm khóa ngoại mới trỏ đến bảng 'tbl_nguoidangtruyen'
            $table->foreign('user_id')
                ->references('id') // Giả sử cột khóa chính của bạn là 'id'
                ->on('tbl_nguoidangtruyen') // Đây là tên bảng đúng
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('comments', function (Blueprint $table) {
            // 1. Gỡ bỏ khóa ngoại trỏ đến 'tbl_nguoidangtruyen'
            $table->dropForeign(['user_id']); // Cú pháp đơn giản để gỡ bỏ

            // 2. Thêm lại khóa ngoại cũ trỏ đến 'users' (để có thể rollback)
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }
}
