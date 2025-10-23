<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->text('noidung'); // Nội dung bình luận
            $table->unsignedBigInteger('user_id'); // ID của người dùng bình luận
            $table->unsignedBigInteger('truyen_id'); // ID của truyện được bình luận
            $table->tinyInteger('trangthai')->default(1); // 1 = Hiển thị, 0 = Ẩn
            $table->timestamps();

            // Tạo khóa ngoại
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('truyen_id')->references('id')->on('truyens')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
