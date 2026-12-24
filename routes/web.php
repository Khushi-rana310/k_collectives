<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\userController;
use App\Http\Controllers\adminController;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return view('user.home');
});
// Route::view('/chat', 'chat')->name('chat');
Route::get('/chat', [ChatController::class, 'index']);
Route::post('/chat', [ChatController::class, 'send'])->middleware('throttle:10,1')->name('chat.send');

// login &register routes
Route::get('/login', [userController::class, 'login_view'])->name('login');
Route::post('/login', [userController::class, 'login'])->name('login.submit');
//verify email
Route::get('/verify-email/{token}', [userController::class, 'verify_email'])->name('verify.email');
Route::post('/verify-email', [userController::class, 'verify_email'])->name('verify.email');
//pages routes

Route::get('/about', function(){
   return view('user.about');
})->name('about');

Route::get('/home', function(){
   return view('user.home');
})->name('home');

Route::get('/shop', function(){
   return view('user.shop');
})->name('shop');

Route::get('/product-view', function(){
   return view('user.product_view');
})->name('product_view');

Route::get('/cart', function(){
   return view('user.cart');
})->name('cart');

Route::get('/blog', function(){
   return view('user.blog');
})->name('blog');

Route::get('/contact', function(){
   return view('user.contact');
})->name('contact');

Route::get('/checkout', function(){
   return view('user.checkout');
})->name('checkout');

Route::get('/faq', function(){
   return view('user.faq');
})->name('faq');


//ADMIN ROUTES
Route::get('/dashboard', [adminController::class, 'dashboard'])->name('dashboard');