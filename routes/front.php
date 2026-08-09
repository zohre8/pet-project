<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\CouponController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\PaymentController;
use App\Http\Controllers\OrderController;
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

//cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{itemId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{itemId}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::get('/cart/drawer', [CartController::class, 'drawer'])->name('cart.drawer');
Route::post('/cart/save-for-later/{itemId}', [CartController::class, 'saveForLater'])->name('cart.save-for-later');
Route::post('/cart/move-to-cart/{itemId}', [CartController::class, 'moveToCart'])->name('cart.move-to-cart');
Route::post('/cart/transfer-all-to-saved', [CartController::class, 'transferAllToSaved'])->name('cart.transfer-all-to-saved');
Route::post('/cart/transfer-all-to-cart', [CartController::class, 'transferAllToCart'])->name('cart.transfer-all-to-cart');
Route::delete('/cart/delete-all', [CartController::class, 'deleteAllInCart'])->name('cart.delete-all');

Route::middleware('auth')->group(function () {
    //checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/shipping', [CheckoutController::class, 'storeShipping'])->name('checkout.shipping.store');
    Route::get('/checkout/time-slots/{shippingMethodId}', [CheckoutController::class, 'timeSlots'])->name('checkout.time-slots');

    //checkout step 2
    Route::get('/checkout/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/payment', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/coupon/apply', [CheckoutController::class, 'applyCoupon'])->name('checkout.coupon.apply');
    Route::post('/checkout/coupon/remove', [CheckoutController::class, 'removeCoupon'])->name('checkout.coupon.remove');
    Route::post('/checkout/gift-card/apply', [CheckoutController::class, 'applyGiftCard'])->name('checkout.gift-card.apply');
    Route::post('/checkout/gift-card/remove', [CheckoutController::class, 'removeGiftCard'])->name('checkout.gift-card.remove');

    //payment
    Route::get('/payment/test/{order}/{authority}', [PaymentController::class, 'testShow'])->name('payment.test.show');
    Route::post('/payment/callback/{orderId}', [PaymentController::class, 'callback'])->name('payment.callback');
    Route::get('/payment/success/{orderId}', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/fail/{orderId}', [PaymentController::class, 'fail'])->name('payment.fail');
    Route::get('/payment/retry/{orderId}', [PaymentController::class, 'retry'])->name('payment.retry');

    //order (user side)
    Route::get('/order', [OrderController::class, 'index'])->name('order.index');
    Route::get('/order/{id}', [OrderController::class, 'show'])->name('order.show');
    Route::post('order/{id}/status', [OrderController::class, 'updateStatus'])->name('order.status');
});

Route::get('/coupons', [CouponController::class, 'index'])->name('coupon.index');

//link
Route::get('/{link}', [HomeController::class, 'link'])->name('front.landing');

