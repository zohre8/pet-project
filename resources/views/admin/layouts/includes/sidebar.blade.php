<!--aside open-->
<aside class="app-sidebar">
    <div class="app-sidebar__logo">
        <a class="header-brand" href="{{route('front.index')}}" target="_blank">
            <img src="{{$setting->logo && $setting->logo->path?url($setting->logo->path):''}}"
                 class="header-brand-img desktop-lgo h-100"
                 alt="Adib">
            <img src="{{$setting->logo && $setting->logo->path?url($setting->logo->path):''}}"
                 class="header-brand-img dark-logo h-100"
                 alt="Adib">
            <img src="{{$setting->icon && $setting->icon->path?url($setting->icon->path):''}}"
                 class="header-brand-img mobile-logo h-100"
                 alt="Adib">
            <img src="{{$setting->icon && $setting->icon->path?url($setting->icon->path):''}}"
                 class="header-brand-img darkmobile-logo h-100"
                 alt="Adib">
        </a>
    </div>
    <div class="app-sidebar3">
        <div class="app-sidebar__user">
            <div class="dropdown user-pro-body text-center">
                <div class="user-pic">
                    <img
                        src="{{auth()->user()->photo && is_file(auth()->user()->photo->path)?url(auth()->user()->photo->path): URL::asset('assets/admin/images/admin.jpg')}}"
                        alt="user-img"
                        class="avatar-xxl rounded-circle mb-1 object-fit-cover">
                </div>
                <div class="user-info">
                    <h5 class=" mb-2">{{Auth::user()->name}}</h5>
                    <span
                        class="text-muted app-sidebar__user-name text-sm">{{Auth::user()->roles->first()->title}}</span>
                </div>
            </div>
        </div>

        <ul class="side-menu">
            @if(session()->has('admin_id'))
                <li class="slide">
                    <a class="btn btn-danger w-100" href="{{route('admin.user.back.login')}}">
                        <i class="fa fa-sign-out sidemenu_icon"></i>
                        برگشت به پنل خودم
                    </a>
                </li>
            @endif
            <li class="slide">
                <a class="side-menu__item" href="{{route('front.index')}}">
                    <i class="fa fa-home sidemenu_icon"></i>
                    <span class="side-menu__label">صفحه اصلی وبسایت</span>
                </a>
            </li>
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="#">
                    <i class="fa fa-dollar sidemenu_icon"></i>
                    <span class="side-menu__label">کیف پول</span><i class="angle fa fa-angle-left"></i>
                </a>
                <ul class="slide-menu">
                    @can('wallet_charge_review')
                        <li><a href="{{route('admin.wallet-charge-request.index')}}" class="slide-item">شارژ کیف پول</a></li>
                    @endcan

                    <li><a href="{{route('admin.wallet.index')}}" class="slide-item">تراکنش</a></li>
                </ul>
            </li>

            @canany(['permission_cat_list','permission_list','role_list'])
                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="fa fa-key sidemenu_icon"></i>
                        <span class="side-menu__label">مجوزها</span><i class="angle fa fa-angle-left"></i>
                    </a>
                    <ul class="slide-menu">
                        @can('permission_cat_list')
                            <li><a href="{{route('admin.permission-cat.index')}}" class="slide-item">جداول</a></li>
                        @endcan
                        @can('permission_list')
                            <li><a href="{{route('admin.permission.index')}}" class="slide-item">مجوز</a></li>
                        @endcan
                        @can('role_list')
                            <li><a href="{{route('admin.role.index')}}" class="slide-item">سطح دسترسی</a></li>
                        @endcan
                    </ul>
                </li>
            @endcan
            @canany(['user_list'])
                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="fa fa-users sidemenu_icon"></i>
                        <span class="side-menu__label">کاربران</span><i class="angle fa fa-angle-left"></i>
                    </a>
                    <ul class="slide-menu">
                        @can('user_list')
                            {{-- <li><a href="{{route('admin.user.index')}}" class="slide-item"> کاربران</a></li> --}}
                            <li><a href="{{route('admin.user.index')}}" class="slide-item">دیگر</a></li>

                            <li><a href="{{route('admin.user.index',['role'=>'user'])}}" class="slide-item">مشتریان</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan
            @canany(['gallery_list'])
                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="fa fa-image sidemenu_icon"></i>
                        <span class="side-menu__label">گالری</span><i class="angle fa fa-angle-left"></i>
                    </a>
                    <ul class="slide-menu">
                        @can('gallery_list')
                            <li><a href="{{route('admin.gallery.index')}}" class="slide-item">تصاویر/ویدئو</a></li>
                        @endcan
                    </ul>
                </li>
            @endcan
            @canany(['favorite_list'])

                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="fa fa-heart-o sidemenu_icon"></i>
                        <span class="side-menu__label">علاقمندی ها</span><i class="angle fa fa-angle-left"></i>
                    </a>
                    <ul class="slide-menu">
                        @can('favorite_list')
                            <li><a href="{{ route('admin.favorite.index') }}" class="slide-item">علاقمندی های من</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan
            @canany(['service_list','faq_list','landing_list'])
                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="fa fa-info sidemenu_icon"></i>
                        <span class="side-menu__label">دیگر اطلاعات</span><i class="angle fa fa-angle-left"></i>
                    </a>
                    <ul class="slide-menu">
                        {{-- @can('service_list')
                            <li><a href="{{route('admin.service.index')}}" class="slide-item">خدمات</a></li>
                        @endcan --}}

                        @can('landing_list')
                            <li><a href="{{route('admin.land.index')}}" class="slide-item">صفحه فرود</a></li>
                        @endcan
                        @can('faq_list')
                            <li><a href="{{route('admin.faq.index')}}" class="slide-item">سوالات متداول</a></li>
                        @endcan
                        @can('banner_list')
                            <li><a href="{{route('admin.banner.index')}}" class="slide-item">بنر </a></li>
                        @endcan
                        {{-- @can('menu_link_list')
                        <li><a href="{{route('admin.link.index')}}" class="slide-item">لینک منو </a></li>
                        @endcan --}}
                    </ul>
                </li>
            @endcan
            @canany(['product_category_list','product_list','brand_list','product_feature_list','tag_list','service_product_list' ])
                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="feather feather-share-2 sidemenu_icon"></i>
                        <span class="side-menu__label">محصولات</span><i class="angle fa fa-angle-left"></i>
                    </a>
                    <ul class="slide-menu">
                        @can('product_category_list')
                            <li><a href="{{route('admin.product-category.index')}}" class="slide-item">دسته بندی
                                    محصولات</a>
                            </li>
                        @endcan
                        @can('product_list')
                            <li><a href="{{route('admin.product.index')}}" class="slide-item"> لیست محصولات</a></li>
                        @endcan
                        @can('brand_list')
                            <li><a href="{{route('admin.product-brand.index')}}" class="slide-item">برند محصولات</a>
                            </li>
                        @endcan

                        @can('product_feature_list')
                            <li><a href="{{route('admin.attribut.index')}}" class="slide-item">ویژگی محصولات</a></li>
                        @endcan
                        @can('tag_list')
                            <li><a href="{{route('admin.tag.index')}}" class="slide-item">تگ های محصولات</a></li>
                        @endcan
                        @can('service_product_list')
                            <li><a href="{{route('admin.product-service.index')}}" class="slide-item">دسته های
                                    سرویس </a></li>
                        @endcan

                    </ul>
                </li>
            @endcan
            @canany(['coupon_list','gift_card_list'])
                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="fa fa-info sidemenu_icon"></i>
                        <span class="side-menu__label">هدیه و تخفیف</span><i class="angle fa fa-angle-left"></i>
                    </a>
                    <ul class="slide-menu">
                        @can('coupon_list')
                            <li><a href="{{route('admin.coupon.index')}}" class="slide-item">کد تخفیف</a></li>
                        @endcan
                        @can('gift_card_list')
                            <li><a href="{{route('admin.gift-card.index')}}" class="slide-item">کارت هدیه</a></li>
                        @endcan
                        <li><a href="{{route('admin.gift-card-usage.index')}}" class="slide-item">کارت هدیه استفاده
                                شده</a></li>
                    </ul>
                </li>
            @endcan
            {{-- درست شود بعد --}}

            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="#">
                    <i class="fa fa-shopping-cart sidemenu_icon"></i>
                    <span class="side-menu__label"> سفارشات</span><i class="angle fa fa-angle-left"></i>
                </a>
                <ul class="slide-menu">
                    <li><a href="{{route('admin.order.index')}}" class="slide-item">همه سفارشات</a></li>
                    @foreach($sidebarShippingMethods as $method)
                        <li>
                            <a class="slide-item"
                               href="{{ route('admin.order.index', ['shipping_method_id' => $method->id]) }}">
                                {{ $method->title }}
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <a href="{{route('admin.order.index',['view' => 'reserved'])}}" class="nav-link d-flex align-items-center justify-content-between">
                            <span>سفارشات رزرو شده</span>
                            @if($sidebarReservedOrdersCount > 0)
                                <span class="badge bg-warning text-dark">{{$sidebarReservedOrdersCount}}</span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{route('admin.order.index',['view' => 'failed'])}}" class="nav-link d-flex align-items-center justify-content-between">
                            <span>فاکتورهای ناموفق</span>
                            @if($sidebarFailedOrdersCount > 0)
                                <span class="badge bg-danger">{{$sidebarFailedOrdersCount}}</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </li>

            @canany(['blog_list','blog_categor_list'])
                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="feather feather-edit-2  sidemenu_icon"></i>
                        <span class="side-menu__label">بلاگ</span><i class="angle fa fa-angle-left"></i>
                    </a>
                    <ul class="slide-menu">
                        @can('blog_list')
                            <li><a href="{{route('admin.blog.index')}}" class="slide-item">مقالات</a></li>
                        @endcan
                        @can('blog_categor_list')
                            <li><a href="{{route('admin.blog-category.index')}}" class="slide-item">دسته بندی مقالات</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @canany(['form_contact_list'])
                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="fa fa-file-text-o sidemenu_icon"></i>
                        <span class="side-menu__label">فرم های ارتباطی</span><i class="angle fa fa-angle-left"></i>
                    </a>
                    <ul class="slide-menu">
                        @can('form_contact_list')
                            <li><a href="{{route('admin.form.contact.index')}}" class="slide-item">تماس با ما
                                    @if($contact_form)
                                        <span class="badge badge-danger mr-2">{{$contact_form}}</span>
                                    @endif
                                </a></li>
                        @endcan
                        <li>
                            <a href="{{route('admin.form.newsletter.index')}}" class="slide-item">خبرنامه
                                @if($newsletter)
                                    <span class="badge badge-danger mr-2">{{$newsletter}}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </li>
            @endcan
            @canany(['profile_list','slider_list','meta_list','about_list','contact_list','upload_list','setting_list','lang_set_list','site_word_list','redirect_list'])
                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="fa fa-cogs sidemenu_icon"></i>
                        <span class="side-menu__label">مدیریت سایت</span><i class="angle fa fa-angle-left"></i>
                    </a>
                    <ul class="slide-menu">
                        @can('media_list')
                            <li><a href="{{route('admin.media.index')}}" class="slide-item">رسانه</a></li>
                        @endcan
                        @can('shipping_method_list')
                            <li><a href="{{route('admin.shipping-method.index')}}" class="slide-item">روش ارسال</a></li>
                        @endcan
                        @can('payment_method_list')
                            <li><a href="{{route('admin.payment-method.index')}}" class="slide-item">روش پرداخت</a></li>
                        @endcan
                        @can('lang_set_list')
                            <li><a href="{{route('admin.lang-set.index')}}" class="slide-item">زبان های سایت</a></li>
                        @endcan
                        @can('profile_list')
                            <li><a href="{{route('admin.profile.show')}}" class="slide-item">پروفایل</a></li>
                        @endcan
                        @can('slider_list')
                            <li><a href="{{route('admin.slider.index')}}" class="slide-item">اسلایدر</a></li>
                        @endcan
                        @can('meta_list')
                            <li><a href="{{route('admin.meta.index')}}" class="slide-item">متا(سئو)</a></li>
                        @endcan
                        @can('about_list')
                            <li><a href="{{route('admin.about.index')}}" class="slide-item">درباره ما</a></li>
                        @endcan
                        @can('contact_list')
                            <li><a href="{{route('admin.contact.index')}}" class="slide-item">تماس با ما</a></li>
                        @endcan
                        @can('upload_list')
                            <li><a href="{{route('admin.upload.index')}}" class="slide-item">آپلود فایل</a></li>
                        @endcan
                        @can('setting_list')
                            <li><a href="{{route('admin.setting.index')}}" class="slide-item">تنظیمات سایت</a></li>
                        @endcan
                        @can('site_word_list')
                            <li><a href="{{route('admin.site-word.index')}}" class="slide-item">واژه های سایت</a></li>
                        @endcan
                        @can('redirect_list')
                            <li><a href="{{route('admin.redirect.index')}}" class="slide-item">ریدایرکت</a></li>
                        @endcan
                        @can('upload_sitemap_list')
                            <li><a href="{{route('admin.upload-sitemaps.index')}}" class="slide-item">سایت مپ</a></li>
                        @endcan
                        @can('upload_robot_list')
                            <li><a href="{{route('admin.upload-robots.index')}}" class="slide-item">روبوتس</a></li>
                        @endcan
                    </ul>
                </li>
            @endcan

        </ul>

    </div>
</aside>
<!--aside closed-->
