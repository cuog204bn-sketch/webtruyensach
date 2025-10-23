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
        Schema::create('truyen_follows', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('truyen_id');
            $table->timestamps();

            // Khóa ngoại
            $table->foreign('user_id')->references('id')->on('tbl_nguoidangtruyen')->onDelete('cascade');
            $table->foreign('truyen_id')->references('id')->on('tbl_truyen')->onDelete('cascade');

            // Đảm bảo một người không thể theo dõi một truyện 2 lần
            $table->unique(['user_id', 'truyen_id']);
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('truyen_follows');
    }
};
