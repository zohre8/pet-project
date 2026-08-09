<header class="header">
    <!-- top bar -->
    <div class="header-top-bar bs-bg-gray-900 py-2">
        <div class="container-fluid">
            <div class="d-flex justify-content-center text-center align-items-center">
                <!-- Typewriter Element -->
                <span
                    class="text-white font-13"
                    id="typewriter-text"
                    data-words='@json($headerMessages)'>
                    {{ $headerMessages[0] ?? '' }}
                </span>
                <span class="typing-cursor text-warning ms-1">|</span>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-2">
        <div class="row g-0 g-md-3 position-relative align-items-center">
            <!-- responsive menu (Mobile) -->
            <div class="col-auto d-xl-none d-block order-xl-6">
                <div class="d-flex align-items-center me-2">
                    <div class="responsive-menu d-xl-none d-block">
                        <button aria-controls="responsiveMenu" class="btn border-0 p-0 btn-responsive-menu"
                                data-bs-target="#responsiveMenu" data-bs-toggle="offcanvas" type="button"
                                aria-label="منوی موبایل">
                            <i class="bi bi-list font-30"></i>
                        </button>

                        <div aria-labelledby="responsiveMenu" class="offcanvas offcanvas-start" id="responsiveMenu"
                             tabindex="-1">
                            <div class="offcanvas-header border-bottom">
                                <h5 class="offcanvas-title font-16 fw-bold" id="offcanvasRightLabel">منوی سایت</h5>
                                <button aria-label="Close" class="btn-close" data-bs-dismiss="offcanvas"
                                        type="button"></button>
                            </div>

                            <div class="offcanvas-body">
                                <a class="text-center top-header-logo d-block mb-4 mt-2"
                                   href="{{ route('front.index') }}">
                                    <img alt="{{ $titleSeo }}" class="img-fluid" src="{{ $logo }}" width="120"/>
                                </a>

                                <div class="header-bottom-form mb-4 w-100">
                                    <label class="d-block position-relative">
                                        <input
                                            class="form-control py-3 rounded-3 w-100 bs-bg-gray-100 shadow-sm border-0"
                                            placeholder="جستجوی محصول، برند یا دسته‌بندی..." type="text"/>
                                        <span class="position-absolute me-3 end-0 top-50 translate-middle-y text-muted">
                                            <i class="bi bi-search"></i>
                                        </span>
                                    </label>
                                </div>

                                <!-- Mobile Menu Links -->
                                <ul class="rm-item-menu navbar-nav">
                                    <li class="nav-item bg-ul-f7">
                                        <a class="nav-link" href="{{ route('front.index') }}">صفحه اصلی</a>
                                    </li>

                                    @foreach($menuCategories as $category)
                                        <li class="nav-item bg-ul-f7">
                                            <a class="nav-link"
                                               href="{{ route('front.shop', ['category' => $category->slug]) }}">
                                                {{ $category->title }}
                                            </a>
                                            <span class="showSubMenu"><i class="bi bi-chevron-left"></i></span>

                                            @if($category->children->count())
                                                <ul class="navbar-nav h-0 bg-white">
                                                    @foreach($category->children as $child)
                                                        <li class="nav-item">
                                                            <a class="nav-link"
                                                               href="{{ route('front.shop', ['category' => $child->slug]) }}">
                                                                {{ $child->title }}
                                                            </a>

                                                            @if($child->children->count())
                                                                <span class="showSubMenu">
                                                                    <i class="bi bi-chevron-left"></i>
                                                                </span>
                                                                <ul class="navbar-nav h-0 bg-white">
                                                                    @foreach($child->children as $sub)
                                                                        <li class="nav-item">
                                                                            <a class="nav-link"
                                                                               href="{{ route('front.shop', ['category' => $sub->slug]) }}">
                                                                                {{ $sub->title }}
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach

                                    <li class="nav-item bg-ul-f7">
                                        <a class="nav-link" href="#">برندهای برتر</a>
                                        <span class="showSubMenu"><i class="bi bi-chevron-left"></i></span>
                                        <ul class="navbar-nav h-0 bg-white">
                                            @foreach($menuBrands as $type => $brands)
                                                @foreach($brands as $brand)
                                                    <li class="nav-item">
                                                        <a class="nav-link"
                                                           href="{{ route('front.shop', ['brand' => $brand->id]) }}">
                                                            {{ $brand->title }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            @endforeach
                                        </ul>
                                    </li>

                                    <li class="nav-item bg-ul-f7">
                                        <a class="nav-link" href="{{ route('front.coupon.index') }}">کدهای تخفیف</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- search and logo (Desktop) -->
            <div class="col-xl header-search-pos z-3 order-xl-5 col">
                <div class="d-flex justify-content-center justify-content-lg-start gap-4 align-items-center">
                    <a href="{{ route('front.index') }}" class="top-header-logo text-xl-end text-center">
                        <img alt="{{ $titleSeo }}" src="{{ $logo }}" width="140"/>
                    </a>

                    <div class="text-end d-xl-flex w-50 d-none">
                        <label class="d-block w-100 position-relative flex-grow-1">
                            <input
                                id="searchInput"
                                class="form-control py-3 ps-4 pe-5 rounded-3 w-100 bg-white shadow-sm border-ui"
                                placeholder="جستجوی محصول، برند یا دسته‌بندی..."
                                type="text"/>
                            <span class="position-absolute me-3 end-0 top-50 translate-middle-y text-muted">
                                <i class="bi bi-search fs-5"></i>
                            </span>
                            <div id="searchResult"
                                 class="position-absolute bg-white shadow rounded-3 mt-2 w-100 text-start"
                                 style="z-index:9999;">
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- cart and profile buttons -->
            <div class="col-xl-auto z-3 order-xl-5 col-auto">
                <div class="d-flex justify-content-end align-items-center">
                    <div class="text-end add-to-cart-btn-parent d-flex justify-content-end gap-2 align-items-center">
                        @auth
                            <a href="{{ route('admin.profile.show') }}"
                               class="btn btn-lg rounded-3 font-14 bg-white border-1 focus-ring focus-ring-dark border-dark-subtle shadow-sm z-3 d-flex align-items-center gap-2"
                               title="حساب کاربری">
                                <i class="bi bi-person fs-5"></i>
                                <span class="d-none d-md-inline-block fw-bold">
                                    {{
                                        filled(Auth::user()->name)
                                            ? Auth::user()->name
                                            : (filled(Auth::user()->email)
                                                ? Auth::user()->email
                                                : Auth::user()->mobile)
                                    }}
                                </span>
                            </a>
                        @endauth

                        @guest
                            <a href="{{ route('front.user.login') }}"
                               class="btn btn-lg rounded-3 font-14 bg-white border-1 focus-ring focus-ring-dark border-dark-subtle shadow-sm z-3 d-flex align-items-center gap-2"
                               title="حساب کاربری">
                                <i class="bi bi-person fs-5"></i>
                                <span class="d-none d-md-inline-block fw-bold">ورود / ثبت‌نام</span>
                            </a>
                        @endguest

                        <a
                            aria-controls="offcanvasCart"
                            class="btn btn-lg rounded-3 font-14 bg-white border-1 focus-ring focus-ring-dark border-dark-subtle shadow-sm z-3 d-flex align-items-center gap-2 position-relative"
                            data-bs-toggle="offcanvas"
                            href="#offcanvasCart"
                            role="button"
                            title="سبد خرید"
                        >
                            <i class="bi bi-cart fs-5"></i>
                            <span class="badge main-color-one-bg rounded-circle translate-middle" id="cart-count-badge">
                                {{ $cartCount ?? 0 }}
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!--============ start mega menu ==============-->
<div class="mega-menu menu d-xl-block d-none mega-menu-top border-bottom border-ui">
    <div class="container-fluid">
        <div class="row position-relative">
            <div class="col-xl header-mega-pos z-3 order-xl-4 d-xl-block d-none col-12">
                <div class="d-flex align-items-center justify-content-start">
                    <div class="top-menu-menu">
                        <ul class="navbar-nav align-items-center">
                            <li class="nav-item main-menu-head">
                                <a class="btn text-white btn-xl rounded-3 font-15 main-color-one-bg d-flex align-items-center gap-2 px-4"
                                   href="#">
                                    <i class="bi bi-grid fs-5"></i>
                                    دسته‌بندی محصولات
                                </a>

                                <!-- Mega Container -->
                                <ul class="main-menu mega-container shadow-lg rounded-bottom-3 border-0">
                                    @foreach($menuCategories as $category)
                                        <li>
                                            <a href="{{ route('front.shop', ['category' => $category->slug]) }}">
                                                <i class="bi bi-heptagon"></i>
                                                {{ $category->title }}
                                            </a>

                                            @if($category->children->count())
                                                <ul class="main-menu-sub back-menu"
                                                    style="background: #fff url('{{ $category->icon?->path ? url($category->icon->path) : asset('assets/image/menu-1.webp') }}') no-repeat bottom left; background-size: 250px">
                                                    @foreach($category->children as $child)
                                                        <li>
                                                            <a class="title my-flex-baseline"
                                                               href="{{ route('front.shop', ['category' => $child->slug]) }}">
                                                                {{ $child->title }}
                                                            </a>
                                                        </li>

                                                        @if($child->children->count())
                                                            @foreach($child->children as $sub)
                                                                <li>
                                                                    <a href="{{ route('front.shop', ['category' => $sub->slug]) }}">
                                                                        {{ $sub->title }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach

                                    <!-- Top Brands -->
                                    <li>
                                        <a href="#">
                                            <i class="bi bi-star"></i>
                                            برندهای برتر
                                        </a>
                                        <ul class="main-menu-sub back-menu"
                                            style="background: #fff url('{{ $menuBrandImage ? url($menuBrandImage) : asset('assets/image/menu-1.webp') }}') no-repeat bottom left; background-size: 250px">
                                            @foreach($menuBrands as $type => $brands)
                                                <li>
                                                    <a class="title my-flex-baseline" href="#">
                                                        {{ $type == 'global' ? 'برندهای جهانی' : 'برندهای ایرانی' }}
                                                    </a>
                                                </li>
                                                @foreach($brands as $brand)
                                                    <li>
                                                        <a href="{{ route('front.shop', ['brand' => $brand->slug]) }}">
                                                            {{ $brand->title }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            @endforeach
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            <!-- Main Links -->
                            <li class="nav-item">
                                <a class="nav-link font-14 fw-bold text-dark mco-hover px-3"
                                   href="{{ route('front.index') }}">صفحه اصلی</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-14 fw-bold text-dark mco-hover px-3"
                                   href="{{ route('front.shop') }}">فروشگاه</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-14 fw-bold text-dark mco-hover px-3"
                                   href="{{ route('front.blog') }}">وبلاگ و مقالات</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-14 fw-bold text-dark mco-hover px-3"
                                   href="{{ route('front.about') }}">درباره ما</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-14 fw-bold text-dark mco-hover px-3"
                                   href="{{ route('front.contact') }}">تماس با ما</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-14 fw-bold text-dark mco-hover px-3"
                                   href="{{ route('front.coupon.index') }}">کدهای تخفیف</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--============ start mobile menu ==============-->
<div class="mobile-footer d-xl-none d-table justify-content-center shadow-box bg-white position-fixed bottom-0 p-2 w-100"
     style="z-index: 11; table-layout: fixed">
    <ul class="d-table-row">
        <li class="d-table-cell pointer" onclick="topFunction()">
            <div class="mf-link nav-link text-center">
                <span class="d-block mf-link-icon"><i class="bi bi-chevron-up font-20"></i></span>
            </div>
        </li>
        <li class="d-table-cell">
            <a class="mf-link nav-link text-center" href="#">
                <div class="mf-link-icon position-relative d-table mx-auto">
                    <i class="bi bi-heart font-20"></i>
                    <span class="position-absolute main-color-one-bg rounded-pill font-10 text-white badge"
                          style="right: -40%; bottom: -5px">0</span>
                </div>
            </a>
        </li>
        <li class="d-table-cell">
            <a class="mf-link nav-link text-center" href="{{ route('front.index') }}">
                <span class="d-block mf-link-icon"><i class="bi bi-house font-20"></i></span>
            </a>
        </li>
        <li class="d-table-cell">
            <a class="mf-link nav-link text-center" href="#">
                <div class="position-relative mf-link-icon d-table mx-auto">
                    <span class="d-block mf-link-icon"><i class="bi bi-arrow-left-right font-20"></i></span>
                    <span class="position-absolute main-color-one-bg rounded-pill font-10 text-white badge"
                          style="right: -60%; bottom: -5px">0</span>
                </div>
            </a>
        </li>
        <li class="d-table-cell">
            <a aria-controls="offcanvasCart" class="mf-link nav-link text-center" data-bs-toggle="offcanvas"
               href="#offcanvasCart" role="button">
                <div class="position-relative mf-link-icon d-table mx-auto">
                    <span class="d-block mf-link-icon"><i class="bi bi-bag font-20"></i></span>
                    <span class="position-absolute main-color-one-bg rounded-pill font-10 text-white badge"
                          style="right: -60%; bottom: -5px">0</span>
                </div>
            </a>
        </li>
    </ul>
</div>
