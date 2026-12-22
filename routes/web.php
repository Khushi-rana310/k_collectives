<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('user.home');
});

// login &register routes
Route::get('/login', function () {
    return view('user.login');
})->name('login');

Route::get('/register', function () {
    return view('user.register');
})->name('register');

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
