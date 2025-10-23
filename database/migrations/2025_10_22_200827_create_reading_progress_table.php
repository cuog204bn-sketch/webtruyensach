<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reading_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('truyen_id');
            $table->unsignedBigInteger('last_read_chapter_id'); // Lưu ID của chapter cuối cùng đã đọc
            $table->timestamps(); // updated_at sẽ cho biết lần đọc gần nhất

            // Khóa ngoại
            $table->foreign('user_id')->references('id')->on('tbl_nguoidangtruyen')->onDelete('cascade');
            $table->foreign('truyen_id')->references('id')->on('tbl_truyen')->onDelete('cascade');
            $table->foreign('last_read_chapter_id')->references('id')->on('tbl_chapter')->onDelete('cascade');

            // Đảm bảo mỗi user chỉ có 1 dòng progress cho mỗi truyện
            $table->unique(['user_id', 'truyen_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reading_progress');
    }
};
