<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| USER ROUTES (Frontend)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('User.pages.home');
})->name('home');
Route::get('/blog', function () {
    return view('User.pages.blog');
})->name('blog'); // ⚠️ هذا مهم — لأنكِ استخدمتي route('blog')
Route::get('/product{id}', function ($id) {
    return view('User.pages.single-product');
})->name('product.single'); 

Route::get('/cart', function () {
    return view('User.pages.cart');
})->name('cart'); 




Route::get('/checkout', function () {
    return view('User.pages.cart');
})->name('checkout'); 


Route::get('/post.single', function () {
    return view('User.pages.cart');
})->name('post.single'); 


Route::get('/product', function () {
    return view('User.pages.checkout');
})->name('product.checkout'); 

Route::get('/shop', function () {
    return view('User.pages.shop');
})->name('shop');



Route::get('/about', function () {
    return view('User.pages.about');
})->name('about');

Route::get('/contact', function () {
    return view('User.pages.contact');
})->name('contact');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Backend) - بدون prefix عشان ما نخرب اللي شغال
|--------------------------------------------------------------------------
*/

// Dashboard
Route::get('/dashboard', function () {
    return view('Admin.dashboard');
});

// Books Management
Route::get('/Booktable', [BookController::class, 'index'])->name('books.index');
Route::get('/Addbook', function () {
    return view('Admin.Addbook');
});
Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
Route::post('/books/store', [BookController::class, 'store'])->name('books.store');
Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');

// Users Management
Route::get('/Users', function () {
    return view('Admin.Users');
});

// Orders Management
Route::get('/Orders', function () {
    return view('Admin.Orders');
});