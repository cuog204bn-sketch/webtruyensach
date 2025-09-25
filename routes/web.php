<?php

use App\Http\Controllers\ChapterController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DanhmucTruyenController;
use App\Http\Controllers\TheloaiController;
use App\Http\Controllers\TruyenController;
use App\Http\Controllers\IndexController;



Route::get('/', [IndexController::class, 'home']);
Route::get('/danh-muc/{slug}', [IndexController::class, 'danhmuc']);
Route::get('/xem-truyen/{slug}', [IndexController::class, 'xemtruyen']);
Route::get('/xem-chapter/{slugtruyen}/{slug}', [IndexController::class, 'xemchapter']);
Route::get('/the-loai/{slug}', [IndexController::class, 'theloai']);






Route::get('/tag/{tag}', [IndexController::class, 'tag']);

Route::post('/tim-kiem', [IndexController::class, 'timkiem']);
Route::post('/timkiem-ajax', [IndexController::class, 'timkiem_ajax']);


Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::resource('/danhmuc', DanhmucTruyenController::class); // lấy tất cả danh mục
Route::resource('/truyen', TruyenController::class); // lấy tất cả truyện
// Route::delete('/danhmuc/{id}', [DanhmucTruyenController::class, 'destroy'])->name('danhmuc.destroy');
Route::resource('/chapter', ChapterController::class); // lấy tất cả truyện
Route::resource('/theloai', TheloaiController::class); // lấy tất cả truyện