<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Front\HomeController;
use Illuminate\Support\Facades\Route;

//index
Route::get('/', [HomeController::class, 'index'])->name('index');

//blog_page
Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [HomeController::class, 'blog_show'])->name('blog.show');
Route::get('/blog-search', [HomeController::class, 'blog_search'])->name('blog.search');
Route::middleware('auth')->group(function () {
    Route::post('/blogs/{id}/comment',[HomeController::class, 'send_comment'])->name('send.comment');
});

//newsletter_subscribers
Route::post('/newsletter', [HomeController::class, 'newsletter'])->name('newsletter');

//contact
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact/send', [HomeController::class, 'countent_send'])->name('contact.seend');

//about
Route::get('/about', [HomeController::class, 'about'])->name('about');

//faq
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');

//product
Route::get('/compare', [HomeController::class, 'index_compare'])->name('compare.index');
Route::post('/wishlist', [HomeController::class, 'wishlist'])->name('wishlist');
Route::get('/product/show/{slug}', [HomeController::class, 'product_show'])->name('product.show');
Route::post('/products/comment/{id}', [HomeController::class, 'comment_product'])->name('product.comment');
Route::get('/product/{id}/comments', [HomeController::class, 'sort_comments'])->name('product.comment.sort');
Route::post('/products/{id}/question', [HomeController::class, 'question_product'])->name('product.question');
Route::post('/compare/add', [HomeController::class, 'add_compare'])->name('compare.add');
Route::get('/compare/toggle/{id}', [HomeController::class, 'remove_compare'])->name('compare.remove');
Route::post('/compare/search',[HomeController::class,'search_compare'])->name('compare.search');


//search / shop
Route::get('/shop', [HomeController::class, 'shop'])->name('shop');
Route::get('/search/suggest', [HomeController::class, 'suggest'])->name('search.suggest');
Route::get('/search/filter', [HomeController::class,'filter'])->name('search.filter');

//login / register

Route::get('/login', [HomeController::class, 'login'])->name('user.login');
Route::post('/user/login', [LoginController::class, 'login'])->name('login');
Route::get('/register', [HomeController::class, 'register'])->name('user.register');
Route::post('/user/register', [RegisterController::class, 'register'])->name('register');

//link
Route::get('/{link}', [HomeController::class, 'link'])->name('front.landing');


