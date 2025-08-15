<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController1;

Route::get('/', [HomeController1::class, 'home']);

Route::get('/about', [HomeController1::class, 'about']);

Route::get('/artikel/berita', [HomeController1::class, 'artikel']);

Route::get('/user', [HomeController1::class, 'user']);

Route::post('/user', function (){
    return "Halaman User | Post";
});

Route::get('/product/{id}', [HomeController1::class, 'product']);

Route::get('/product/{id}/item/{item}', function ($id, $item) {
    return "Halaman Product : " . $id . " item : " . $item;
});



Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/siswa', [App\Http\Controllers\SiswaController::class, 'index']) -> name('siswa.index');

Route::get('/siswa/create', [App\Http\Controllers\SiswaController::class, 'create']) -> name('siswa.create');

Route::post('/siswa', [App\Http\Controllers\SiswaController::class, 'store']) -> name('siswa.store');


Route::get('/siswa/{id}', [App\Http\Controllers\SiswaController::class, 'show']) -> name('siswa.show');

Route::get('/siswa/{id}/edit', [App\Http\Controllers\SiswaController::class, 'edit']) -> name('siswa.edit');

Route::put('/siswa/{id}', [App\Http\Controllers\SiswaController::class, 'update']) -> name('siswa.update');

Route::delete('/siswa/{id}', [App\Http\Controllers\SiswaController::class, 'destroy']) -> name('siswa.destroy');

Route::resource('/category', \App\Http\Controllers\CategoryController::class);

Route::delete('/category/{id}', [App\Http\Controllers\CategoryController::class, 'destroy']) -> name('category.destroy');

Route::resource('/articles', \App\Http\Controllers\ArticleController::class);

Route::delete('/articles/{id}', [App\Http\Controllers\ArticleController::class, 'destroy']) -> name('articles.destroy');

Route::resource('/mobil', \App\Http\Controllers\MobilController::class);

Route::resource('/suppliers', \App\Http\Controllers\SuppliersController::class);

Route::resource('/products', \App\Http\Controllers\ProductsController::class);

Route::resource('/customers', \App\Http\Controllers\CustomersController::class);




Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/siswa/{nama}', [HomeController1::class, 'siswa']);
