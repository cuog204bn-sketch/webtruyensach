<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRatingsTable extends Migration
{
    public function up()
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('truyen_id');
            $table->unsignedBigInteger('user_id'); // ID từ bảng tbl_nguoidangtruyen
            $table->tinyInteger('rating'); // Lưu giá trị (1, 2, 3, 4, 5)
            $table->timestamps();

            // Khóa ngoại trỏ đến truyện
            $table->foreign('truyen_id')->references('id')->on('tbl_truyen')->onDelete('cascade');

            // Khóa ngoại trỏ đến người dùng
            $table->foreign('user_id')->references('id')->on('tbl_nguoidangtruyen')->onDelete('cascade');

            // Quan trọng: Mỗi người dùng chỉ được đánh giá 1 lần cho 1 truyện
            $table->unique(['truyen_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('ratings');
    }
}
