<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin\Blog\BlogCategoryController;
use App\Http\Controllers\Admin\Discount\CouponController;
use App\Http\Controllers\Admin\Discount\GiftCardController;
use App\Http\Controllers\Admin\Favorite\FavoriteController;
use App\Http\Controllers\Admin\Other\BannerController;
use App\Http\Controllers\Admin\Other\LandingController;
use App\Http\Controllers\Admin\Other\MenuLinkController;
use App\Http\Controllers\Admin\Product\AttributController;
use App\Http\Controllers\Admin\Product\AttributItemController;
use App\Http\Controllers\Admin\Product\BrandController;
use App\Http\Controllers\Admin\Product\DiscountController;
use App\Http\Controllers\Admin\Product\ServiceProductController;
use App\Http\Controllers\Admin\Product\TagController;
use App\Http\Controllers\Admin\Setting\PaymentMethodController;
use App\Http\Controllers\Admin\Setting\ShippingMethodController;
use App\Http\Controllers\Admin\Setting\ShippingTimeSlotController;
use App\Http\Controllers\Admin\Wallet\WalletChargeRequestController;
use App\Http\Controllers\Admin\Wallet\WalletController;
use App\Http\Controllers\GiftCardUsageController;
use App\Http\Controllers\OrderController;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Access\PermissionCatController;
use App\Http\Controllers\Admin\Access\PermissionController;
use App\Http\Controllers\Admin\Access\RoleController;

use App\Http\Controllers\Admin\Form\AllFormController;

use App\Http\Controllers\Admin\Setting\MediaController;
use App\Http\Controllers\Admin\Setting\LangSetController;
use App\Http\Controllers\Admin\Setting\ProfileController;
use App\Http\Controllers\Admin\Setting\SliderController;
use App\Http\Controllers\Admin\Setting\MetaController;
use App\Http\Controllers\Admin\Setting\AboutController;
use App\Http\Controllers\Admin\Setting\SettingController;
use App\Http\Controllers\Admin\Setting\ContactController;
use App\Http\Controllers\Admin\Setting\UploadController;
use App\Http\Controllers\Admin\Setting\SiteWordController;
use App\Http\Controllers\Admin\Setting\UploadSitemapController;
use App\Http\Controllers\Admin\Setting\UploadRobotController;
use App\Http\Controllers\Admin\Setting\RedirectController;

use App\Http\Controllers\Admin\User\UserController;

use App\Http\Controllers\Admin\Blog\BlogController;

use App\Http\Controllers\Admin\Other\ServiceController;
use App\Http\Controllers\Admin\Other\FaqController;

use App\Http\Controllers\Admin\Product\CategoryController;
use App\Http\Controllers\Admin\Product\ProductController;

use App\Http\Controllers\Admin\Gallery\GalleryController;

//Access
Route::resource('permission-cat', PermissionCatController::class);
Route::resource('permission', PermissionController::class);
Route::resource('role', RoleController::class);

//Setting
Route::get('profile', [ProfileController::class,'show'])->name('profile.show');
Route::patch('profile/{id}/update', [ProfileController::class,'update'])->name('profile.update');
Route::get('/admin/get-cities/{province}', [ProfileController::class, 'getCities'])->name('get.cities');

Route::resource('lang-set', LangSetController::class);
Route::get('lang-set-status/{id}/{type}/{status}', [LangSetController::class,'status'])->name('lang-set.status');

Route::resource('meta', MetaController::class);
Route::get('meta-status/{id}/{type}/{status}', [MetaController::class,'status'])->name('meta.status');

Route::resource('about', AboutController::class);

Route::resource('setting', SettingController::class);
Route::get('pic-delete/{id}', [SettingController::class,'delete_pic'])->name('pic.delete');
Route::get('delete-photo/', [SettingController::class,'delete_photo'])->name('setting.delete.photo');

Route::resource('contact', ContactController::class);

Route::resource('upload', UploadController::class);
Route::resource('upload-robots', UploadRobotController::class);
Route::resource('upload-sitemaps', UploadSitemapController::class);

Route::resource('site-word', SiteWordController::class);

Route::resource('slider', SliderController::class);
Route::get('slider-status/{id}/{type}/{status}', [SliderController::class,'status'])->name('slider.status');

//User
Route::resource('user', UserController::class);
Route::get('user-status/{id}/{type}/{status}', [UserController::class,'status'])->name('user.status');
Route::get('user/fast/{id}/login', [UserController::class,'fast_login'])->name('user.fast.login');
Route::get('user/fast/login', [UserController::class,'back_login'])->name('user.back.login');

//Form
Route::get('form/contact/list', [AllFormController::class,'contact'])->name('form.contact.index');

//newsletter
Route::get('form/newsletter/list', [AllFormController::class,'newsletter'])->name('form.newsletter.index');
Route::post('/admin/newsletter/export', [AllFormController::class, 'export'])->name('newsletter.export');

//Blog
Route::resource('blog', BlogController::class);
Route::post('blog-sort/{id}', [BlogController::class,'sort'])->name('blog.sort');
Route::get('blog-status/{id}/{type}/{status}', [BlogController::class,'status'])->name('blog.status');
Route::resource('blog-category', BlogCategoryController::class);
Route::get('blog-category-status/{id}/{type}/{status}', [BlogCategoryController::class,'status'])->name('blog-category.status');
Route::post('blog-category-sort/{id}', [BlogCategoryController::class,'sort'])->name('blog-category.sort');
Route::get('blog/{id}/comment', [BlogController::class,'blog_comment'])->name('blog.comment');
Route::get('blog/comment/status/{id}/{type}/{status}', [BlogController::class,'comment_status'])->name('blog.comment.status');

//Product category
Route::get('category/childrenCat/{id}',[CategoryController::class,'show'])->name('product.category.childrenCat');
Route::resource('product-category', CategoryController::class);
Route::post('product-category-sort/{id}', [CategoryController::class,'sort'])->name('product-category.sort');
Route::get('product-category-status/{id}/{type}/{status}', [CategoryController::class,'status'])->name('product-category.status');
Route::get('product-category-filter/{id}/{type}/{status}', [CategoryController::class,'status_filter'])->name('product-category.filter');
Route::get('category/children',[CategoryController::class,'children'])->name('category.children');
Route::get('category/get-parent/{id}',[CategoryController::class,'getParent'])->name('category.getParent');

//brand-product
Route::resource('product-brand', BrandController::class);
Route::get('brand-status/{id}/{type}/{status}', [BrandController::class,'status'])->name('brand.status');
Route::post('brand-sort/{id}', [BrandController::class,'sort'])->name('brand.sort');
//attribut-product
Route::resource('attribut', AttributController::class);
Route::get('attribut-status/{id}/{type}/{status}', [AttributController::class,'status'])->name('attribut.status');
Route::post('attribut/{id}', [AttributController::class,'sort'])->name('attribut.sort');
Route::get('product-variant/{id}/{type}/{status}', [AttributController::class,'status_variant'])->name('attribut.variant.status');
Route::get('product-filter/{id}/{type}/{status}', [AttributController::class,'status_filter'])->name('attribut.filter.status');
//attribut-item-product
Route::get('attribut-item/{id}', [AttributItemController::class,'index'])->name('attribut.item.index');
Route::resource('attribut-item', AttributItemController::class);
Route::get('attribut-item-status/{id}/{type}/{status}', [AttributItemController::class,'status'])->name('attribut.item.status');
Route::post('attribut-sort/{id}', [AttributItemController::class,'sort'])->name('attribut.item.sort');

//product service
Route::resource('product-service', ServiceProductController::class);
Route::get('product-service-status/{id}/{type}/{status}', [ServiceProductController::class,'status'])->name('product.service.status');

Route::get('service/{id}', [ServiceProductController::class,'service_item'])->name('service.item');
Route::post('service/{id}/new', [ServiceProductController::class,'service_item_new'])->name('service.item.store');
Route::post('service/{id}/update', [ServiceProductController::class,'service_item_update'])->name('service.item.update');
Route::get('service/{id}/remove', [ServiceProductController::class,'service_item_remove'])->name('service.item.remove');


//discount
Route::resource('discount', DiscountController::class);
Route::get('discount-status/{id}/{type}/{status}', [DiscountController::class,'status'])->name('discount.status');

//tag
Route::resource('tag', TagController::class);
Route::get('tag-status/{id}/{type}/{status}', [TagController::class,'status'])->name('tag.status');
Route::post('tag-sort/{id}', [TagController::class,'sort'])->name('tag.sort');

//product
Route::resource('product', ProductController::class);
Route::get('product-status/{id}/{type}/{status}', [ProductController::class,'status'])->name('product.status');
Route::get('product-discount/{id}/{type}/{status}',[ProductController::class,'status_discount'])->name('product.discount.status');
Route::get('product-special-offer/{id}/{type}/{status}', [ProductController::class,'status_special_offer'])
->name('product.special.offer.status');

Route::get('product/{id}/feature', [ProductController::class,'product_feature'])->name('product.feature');
Route::post('product/{id}/feature/new', [ProductController::class,'product_feature_new'])->name('product.feature.store');
Route::post('product/{id}/feature/update', [ProductController::class,'product_feature_update'])->name('product.feature.update');
Route::get('product/{id}/feature/remove', [ProductController::class,'product_feature_remove'])->name('product.feature.remove');

Route::get('product/{id}/comment', [ProductController::class,'product_comment'])->name('product.comment');
Route::get('product/comment/status/{id}/{type}/{status}', [ProductController::class,'comment_status'])->name('product.comment.status');
Route::get('product/{id}/question', [ProductController::class,'product_question'])->name('product.question');
Route::get('product/question/status/{id}/{type}/{status}', [ProductController::class,'question_status'])->name('product.question.status');
Route::post('/products/question/store/{id}', [ProductController::class, 'question_product'])->name('product.question.store');
Route::get('/products/attribute/values', [ProductController::class, 'attributeValues'])->name('attribute.items');

Route::get('product/{id}/service', [ServiceProductController::class,'product_service'])->name('product.service');
Route::post('product/{id}/service/new', [ServiceProductController::class,'product_service_new'])->name('product.service.store');
Route::post('product/{id}/service/update', [ServiceProductController::class,'product_service_update'])->name('product.service.update');
Route::get('product/{id}/service/remove', [ServiceProductController::class,'product_service_remove'])->name('product.service.remove');
Route::get('/service/{id}/items/months', [ServiceProductController::class, 'months'])->name('product.service.months');

//other
Route::resource('service', ServiceController::class);
Route::post('service-sort/{id}', [ServiceController::class,'sort'])->name('service.sort');

//faq
Route::resource('faq', FaqController::class);
Route::post('faq-sort/{id}', [FaqController::class,'sort'])->name('faq.sort');

//banner
Route::resource('banner', BannerController::class);

//landing
Route::resource('land', MenuLinkController::class);
Route::post('land-sort/{id}', [MenuLinkController::class,'sort'])->name('land.sort');
Route::get('land/status/{id}/{type}/{status}', [MenuLinkController::class,'land_status'])->name('land.status');
Route::patch('land/{id}/update', [MenuLinkController::class, 'update_landing'])->name('land.update_landing');
//Gallery
Route::resource('gallery', GalleryController::class);
Route::get('gallery-status/{id}/{type}/{status}', [GalleryController::class,'status'])->name('gallery.status');
Route::post('gallery-sort/{id}', [GalleryController::class,'sort'])->name('gallery.sort');
Route::get('gallery-delete/{id}', [GalleryController::class,'delete'])->name('gallery.delete');

//favorite
Route::resource('favorite',FavoriteController::class);

Route::get('media', [MediaController::class, 'index'])->name('media.index');
Route::post('media/{id}', [MediaController::class, 'edit_alt'])->name('media.edit_alt');

//410
Route::resource('redirect', RedirectController::class);
Route::get('redirect-status/{id}/{status}', [RedirectController::class,'status'])->name('redirect.status');

//order
Route::get('order', [OrderController::class, 'index'])->name('order.index');
Route::get('order/{id}', [OrderController::class, 'show'])->name('order.show');
Route::post('order/{id}/status', [OrderController::class, 'updateStatus'])->name('order.status');
Route::get('order/{id}/invoice', [OrderController::class, 'invoice'])->name('order.invoice');
Route::post('order/{id}/manual-refund', [OrderController::class, 'manualRefund'])->name('order.manual-refund');
Route::post('/order/{id}/cancel', [OrderController::class, 'cancelByUser'])->name('order.cancel');

//shipping-method
Route::resource('shipping-method', ShippingMethodController::class);
Route::get('shipping-method-status/{id}/{type}/{status}', array(ShippingMethodController::class, 'status'))->name('shipping-method.status');
Route::prefix('shipping-method/{shippingMethod}/time-slot')->name('shipping-method.time-slot.')->group(function () {
    Route::get('/', [ShippingTimeSlotController::class, 'index'])->name('index');
    Route::get('/create', [ShippingTimeSlotController::class, 'create'])->name('create');
    Route::post('/', [ShippingTimeSlotController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [ShippingTimeSlotController::class, 'edit'])->name('edit');
    Route::patch('/{id}', [ShippingTimeSlotController::class, 'update'])->name('update');
    Route::delete('/{id}', [ShippingTimeSlotController::class, 'destroy'])->name('destroy');
});

//payment-method
Route::resource('payment-method', PaymentMethodController::class);
Route::get('payment-method-status/{id}/{type}/{status}', array(PaymentMethodController::class, 'status'))->name('payment-method.status');

//address
Route::get('address', [AddressController::class, 'index'])->name('address.index');
Route::get('address/create', [AddressController::class, 'create'])->name('address.create');
Route::post('address', [AddressController::class, 'store'])->name('address.store');
Route::get('address/{id}/edit', [AddressController::class, 'edit'])->name('address.edit');
Route::patch('address/{id}', [AddressController::class, 'update'])->name('address.update');
Route::delete('address/{id}', [AddressController::class, 'destroy'])->name('address.destroy');
Route::get('province/{province}/cities', [AddressController::class, 'citiesByProvince'])->name('address.cities');

//coupon
Route::resource('coupon', CouponController::class);
Route::get('coupon-status/{id}/{type}/{status}', [CouponController::class, 'status'])->name('coupon.status');

//gift-card
Route::resource('gift-card', GiftCardController::class)->except(['show']);
Route::get('gift-card-status/{id}/{type}/{status}', [GiftCardController::class, 'status'])->name('gift-card.status');
Route::get('my-gift-cards', [GiftCardUsageController::class, 'index'])->name('gift-card-usage.index');
Route::get('my-gift-cards/{code}', [GiftCardUsageController::class, 'show'])->name('gift-card-usage.show');

//wallet
Route::get('wallet-charge-request', [WalletChargeRequestController::class, 'index'])->name('wallet-charge-request.index');
Route::post('wallet-charge-request/{id}/approve', [WalletChargeRequestController::class, 'approve'])->name('wallet-charge-request.approve');
Route::post('wallet-charge-request/{id}/reject', [WalletChargeRequestController::class, 'reject'])->name('wallet-charge-request.reject');
Route::get('wallet', [WalletController::class, 'index'])->name('wallet.index');
Route::post('wallet/charge-request', [WalletController::class, 'storeChargeRequest'])->name('wallet.charge-request.store');
Route::patch('bank/{id}', [WalletChargeRequestController::class, 'bank_information'])->name('bank.update');
