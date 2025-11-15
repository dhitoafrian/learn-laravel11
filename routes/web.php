<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('posts/create', [PostController::class, 'create'])->name('posts.create');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
Route::get('posts/{id}/show', [PostController::class, 'show'])->name('posts.show');
Route::get('posts/{id}/edit', [PostController::class, 'edit']);
Route::patch('posts/{id}/update', [PostController::class, 'update']);
Route::delete('posts/{id}/delete', [PostController::class, 'destroy']);


//register
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');



Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [AuthController::class, 'userShow'])->name('dashbaord');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/session', function () {
    return session('nama');
});


//belajar session / scema latihan before real task
Route::get('/', [ProductController::class, 'index'])->name('product.index');
Route::post('/add-product', [ProductController::class, 'store'])->name('product.store');

// cart
// Route::get('/add', function(){
//     $cart = session()->get('cart', []);
//     $cart[] = ['id' => rand(1, 10), 'name' => 'produk tes'];
//     session(['cart' => $cart]);
//     return session('cart');
// });

// Route::get('/show', function() {
//     return session('cart');
// });

// Route::get('clear', function() {
//     session()->forget('cart');

//     return 'cart cleared';
// });


Route::get('/add', [CartController::class, 'index'])->name('cart.index');
Route::post('/add-product', [CartController::class, 'store'])->name('cart.store');
Route::get('/edit{id}', [CartController::class, 'edit'])->name('cart.edit');
Route::patch('/remove',[CartController::class, 'delete'])->name('cart.remove');
Route::get('/clear',[CartController::class, 'clear'])->name('cart.clear');
