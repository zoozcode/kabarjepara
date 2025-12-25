<?php
use App\Http\Controllers\DashboardPostController;
use App\Http\Controllers\AdminKategoriController;

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Models\Kategori;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home', [
        "title"=>"Home",
        "active"=>'home',
    ]);
});
Route::get('/about', function () {
    return view('about', [
        "title"=>"About",
        "name"=>"ibnu123",
        "email"=>"ibnu@gmail.com",
        "image"=>"jiu.jpeg",
        "active"=>'about',
    ]);
});





Route::get('/posts', [PostController::class, 'index']);

//halaman sigle post
Route::get('/posts/{post:slug}', [PostController::class, 'show']);

Route::get('/kategories', function(){
    return view('kategories', [
        "title"=>"post kategori",
        "active"=>'kategories',
        'kategories'=>Kategori::all()
    ]);
});


Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'auth']);
Route::post('/logout', [LoginController::class, 'logout']);


Route::get('/register', [RegisterController::class, 'index'])->middleware('guest');
Route::post('/register', [RegisterController::class, 'store']);




Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');
Route::resource('/dashboard/posts', DashboardPostController::class)->middleware('auth');
Route::resource('/dashboard/kategories', AdminKategoriController::class)->except('show')->middleware('admin');