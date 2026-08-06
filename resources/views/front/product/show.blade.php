@extends('front.layouts.front')
@section('body')
<style>

.share-box{
    position:absolute;
    left: 55px;
    top: 15%;
    z-index:9999;
    background:#fff;
    padding:10px;
    border-radius:10px;
    box-shadow:0 5px 20px rgba(0,0,0,.15);
    display:flex;
    gap:8px;
    align-items:center;
}

.share-box a{
    display:inline-flex;
    width:40px;
    height:40px;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    font-size:20px;
    transition:.3s;
}

.share-box a:hover{
    background:#f1f1f1;
}
.share-box:not(.d-none){
    display:flex !important;
}
</style>

      <section class="content">
      <!-- Start Breadcrumb -->
        @include('front.include.breadcrumb')
      <!-- End Breadcrumb -->

      <div class="container-fluid">
        <div class="content-box">
          <div class="row gy-4">
            <!-- Start Product Gallery -->
            <div class="col-lg-4">
              <div class="amazing-timer" style="padding: 0 0 15px 0">
              </div>
              <div class="pro_gallery">
                <div class="position-relative">
                  <div class="swiper product-gallery">
                    <div class="swiper-wrapper" title="برای بزرگنمایی تصویر دابل کلیک کنید">
                        @foreach($product->gallery as $gallery)
                            <div class="swiper-slide">
                                <div class="swiper-zoom-container">
                                    <img class="img-fluid"
                                        src="{{ url($gallery->thumbnail ?? $gallery->path) }}"
                                        alt="{{ $product->title }}" />
                                </div>
                            </div>
                        @endforeach

                    </div>
                    <div class="swiper-button-next d-none d-lg-flex"></div>
                    <div class="swiper-button-prev d-none d-lg-flex"></div>
                  </div>

                  <!-- Product Badges -->
                  <div  class="position-absolute z-3 top-0 start-0">
                    <span id="discountBadge"
                        class="badge bg-danger w-40-px h-40-px fw-normal font-14 d-none align-items-center justify-content-center text-center rounded-circle ms-3 mt-3">
                    </span>

                    @if($product->fast_shipping == 'yes')
                        <span class="badge bg-warning text-bg-warning ms-3 fw-normal font-14 mt-3 py-2 px-3 rounded-pill">
                            ارسال سریع
                        </span>
                    @endif
                  </div>

                  <!-- Product Action Icons (Only Video and Share Kept) -->
                  <div class="icon-product-box">

                    <div class="icon-product-box-item hint--right share-product"
                            data-hint="اشتراک‌گذاری">
                            <i class="bi bi-share-fill"></i>
                        </div>
                    {{-- <div class="icon-product-box-item hint--right share-product"
                        data-bs-toggle="modal"
                        data-bs-target="#shareModal"
                        data-hint="اشتراک‌گذاری">
                        <i class="bi bi-share-fill"></i>
                    </div> --}}

                    <div class="share-box d-none">

                        <a target="_blank"
                        href="https://wa.me/?text={{ urlencode($product->title.' '.url()->current()) }}">
                            <i class="bi bi-whatsapp"></i>
                        </a>

                        <a target="_blank"
                        href="https://telegram.me/share/url?url={{ urlencode(url()->current()) }}&text={{ urlencode($product->title) }}">
                            <i class="bi bi-telegram"></i>
                        </a>

                        <a target="_blank"
                        href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}">
                            <i class="bi bi-facebook"></i>
                        </a>

                        <a target="_blank"
                        href="https://twitter.com/share?text={{ urlencode($product->title) }}&url={{ urlencode(url()->current()) }}">
                            <i class="bi bi-twitter-x"></i>
                        </a>

                    </div>
                    {{-- <div class="hover_share">
    <a class="icon-product-box-item hint--right" href="javascript:void(0);">
        <i class="bi bi-share-fill"></i>
    </a>

    <div class="box_1">
        <div class="arrow_box">

            @php
                $productUrl = url()->current();
            @endphp

            <a target="_blank" rel="noreferrer"
               href="https://wa.me/?text={{ urlencode($product->title.' '.$productUrl) }}">
                <i class="fab fa-whatsapp"></i>
            </a>

            <a target="_blank" rel="noreferrer"
               href="https://telegram.me/share/url?url={{ urlencode($productUrl) }}&text={{ urlencode($product->title) }}">
                <i class="fab fa-telegram-plane"></i>
            </a>

            <a target="_blank" rel="noreferrer"
               href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($productUrl) }}">
                <i class="fab fa-facebook-f"></i>
            </a>

            <a target="_blank" rel="noreferrer"
               href="https://twitter.com/share?text={{ urlencode($product->title) }}&url={{ urlencode($productUrl) }}">
                <i class="fab fa-twitter"></i>
            </a>

        </div>
    </div>
</div> --}}

                    <div class="icon-product-box-item hint--right"
                        id="compareProduct"
                        data-id="{{ $product->id }}"
                        data-hint="افزودن به مقایسه">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>

                    <div class="icon-product-box-item hint--right favorite-btn"
                        data-product-id="{{ $product->id }}"
                        data-hint="افزودن به علاقه‌مندی">

                        <i class="bi {{ $isFavorite ? 'bi-heart-fill text-danger' : 'bi-heart text-dark' }}"></i>

                    </div>

                    <div class="icon-product-box-item hint--right"
                        id="copyProductLink"
                        data-hint="کپی لینک">
                        <i class="bi bi-link-45deg"></i>
                    </div>
                  </div>
                </div>

                <!-- Gallery Thumbnails -->
                <div class="swiper product-gallery-thumb">
                  <div class="swiper-wrapper">

                       @foreach($product->gallery as $gallery)
                            <div class="swiper-slide">
                                <img class="img-fluid"
                                    src="{{ url($gallery->thumbnail ?? $gallery->path) }}"
                                    alt="تصویر بندانگشتی {{ $product->title }}" />
                            </div>
                        @endforeach
                  </div>
                </div>
              </div>
            </div>
            <!-- End Product Gallery -->

            <!-- Start Product Details & Features -->
            <div class="col-lg-4">
              <div class="product-meta">
                <nav aria-label="breadcrumb" class="mb-3">
                  <ol class="breadcrumb mb-0">
                    @if($product->brand)
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="#" class="main-color-one-color font-16">
                                برند {{ $product->brand->type == 'iranian' ? 'ایرانی' : 'جهانی' }}
                                /
                                 {{ $product->brand->title }}
                            </a>
                        </li>
                    @endif
                  </ol>
                </nav>
                <div class="title mt-md-0 mt-3">
                  <h1 class="font-16 mb-2"> {{ $product->title }}</h1>
                  @if($product->title_en != null)
                    <p class="font-12 text-muted font-en">{{ $product->title_en }}</p>
                  @endif
                  <div class="d-flex align-items-center pb-2">
                    <div class="star text-warning">
                       @for($i = 0; $i < $stars['full']; $i++)
                            <i class="bi bi-star-fill"></i>
                        @endfor
                        @for($i = 0; $i < $stars['empty']; $i++)
                            <i class="bi bi-star"></i>
                        @endfor
                    </div>

                    <div class="ms-3">
                      <a href="" class="main-color-one-color font-14">
                        <span>{{count($comments)}}</span>
                        <span>نظرات صاحبان پت</span>
                      </a>
                    </div>
                    <div class="ms-3">
                      <a href="" class="main-color-one-color font-14">
                        <span>{{ count($questions) }}</span>
                        <span>پرسش و پاسخ</span>
                      </a>
                    </div>
                  </div>
                </div>

                <div class="product-feature py-2">
                  <div class="product-meta-feature-items">
                    <h5 class="title font-16 mb-2 icon-circle">ویژگی‌های کالا</h5>
                    @if($product->attributes->count())
                        <ul class="navbar-nav">
                            @foreach($product->attributes as $item)
                                <li class="nav-item">
                                    <span>{{ $item->attribute->title }}:</span>
                                    <strong>{{ $item->attributeItem->title }}</strong>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                  </div>

                  @if(count($product->textServices))

                    @foreach($product->textServices as $service)

                        <div class="product-alert mt-2">
                            <i class="bi bi-info-circle-fill me-1 text-primary"></i>

                            <span class="text-justify text-muted font-13">

                                <strong>{{ read_lang($service->service,'title',lang()) }} :</strong>

                                {!! $service->value !!}

                            </span>
                        </div>

                    @endforeach

                  @endif
                </div>
              </div>
            </div>
            <!-- End Product Details & Features -->

            <!-- Start Product Add to Cart Action -->
            <div class="col-lg-4">
              <div class="alert bs-bg-gray-100 border-ui">
                @if($product->services->where('service.type','price')->isNotEmpty())

                    <div class="d-flex border-ui bg-white alert align-items-center justify-content-between">
                        @foreach($product->services->where('service.type','price') as $service)
                            <div class="form-check mt-2">
                                <input
                                    class="form-check-input extra-service"
                                    type="checkbox"
                                    id="service{{ $service->id }}"
                                    data-price="{{ $service->value }}"
                                >

                                <label class="form-check-label fw-bold font-14" for="service{{ $service->id }}">
                                    {{ read_lang($service->service,'title',lang()) }}
                                    (+ {{ number_format($service->value) }} تومان)
                                </label>
                            </div>
                        @endforeach

                    </div>
                @endif

                <div class="d-flex border-ui bg-white alert align-items-center justify-content-between">
                    <div class="product-meta-color w-100">
                        <label class="font-16 fw-bold icon-circle">انتخاب تنوع</label>

                        <div class="product-meta-color-items mt-3">
                            <select id="variantSelect" class="form-select">

                                @foreach($product->variants as $variant)
                                    <option
                                        value="{{ $variant->id }}"
                                        data-price="{{ $variant->price }}"
                                        data-vip="{{ $variant->vip_price }}"
                                    >
                                        {{ $variant->value }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                    </div>
                </div>

                <div class="text-center my-4">

                    <div id="oldPrice" class="text-muted text-decoration-line-through mb-1"></div>

                    <strong id="finalPrice" class="fs-2 fw-900 text-danger"></strong>

                    <span class="text-muted font-14">تومان</span>

                </div>

                <div class="d-flex align-items-center justify-content-between">
                  <form class="w-100 d-flex flex-column justify-content-center align-items-center">
                    <div class="counter w-100 mb-3">
                      <label class="w-100 d-flex justify-content-center">
                        <input type="text" name="count" class="counter form-control text-center w-50" value="1" />
                      </label>
                    </div>
                    <button type="button" class="btn justify-content-center main-color-two-bg w-100 text-center btn-add-to-cart text-white py-3 font-16 rounded-3">
                      <i class="bi bi-basket me-2 lh-sm fs-4"></i>
                      افزودن به سبد خرید
                    </button>
                  </form>
                </div>

                {{-- <div class="text-center mt-4 d-flex align-items-center justify-content-center border-top pt-3">
                  <a href="" class="font-14 text-muted">
                    درخواست خرید عمده برای همکاران
                    <i class="bi bi-arrow-left font-12 ms-1"></i>
                  </a>
                </div> --}}
              </div>
            </div>
            <!-- End Product Add to Cart Action -->
          </div>
        </div>
      </div>
    </section>


    <!-- Start Product Description Tabs -->
    <section class="product-desc">
      <div class="container-fluid">
        <div class="product-desc-tab">
          <ul class="nav justify-content-center" id="productTab" role="tablist">
            @if($product->description !=null)
                <li class="nav-item flex-grow-1">
                <button class="active waves-effect waves-light w-100" data-bs-target="#productDescLess-pane" data-bs-toggle="tab" id="productDescLess" type="button">معرفی محصول</button>
                </li>
            @endif
             @if($product->review !=null)
                <li class="nav-item flex-grow-1">
                <button class="waves-effect waves-light w-100" data-bs-target="#productDesc-pane" data-bs-toggle="tab" id="productDesc" type="button">نقد و بررسی</button>
                </li>
            @endif
            @if($product->attributes->count())
                <li class="nav-item flex-grow-1">
                <button class="waves-effect waves-light w-100" data-bs-target="#productTable-pane" data-bs-toggle="tab" id="productTable" type="button">مشخصات فنی</button>
                </li>
            @endif
            <li class="nav-item flex-grow-1">
              <button class="d-flex waves-effect waves-light w-100" data-bs-target="#productComment-pane" data-bs-toggle="tab" id="productComment" type="button">
                نظرات
                <span class="badge main-color-one-bg ms-2 lh-sm">{{count($comments)}}</span>
              </button>
            </li>
            <li class="nav-item flex-grow-1">
              <button class="d-flex waves-effect waves-light w-100" data-bs-target="#productAnswer-pane" data-bs-toggle="tab" id="productAnswer" type="button">
                پرسش و پاسخ
                <span class="badge main-color-one-bg ms-2 lh-sm">{{ count($questions) }}</span>
              </button>
            </li>
          </ul>
        </div>
        <div class="content-box mt-4 pt-2">
          <div class="product-descs" id="prodesc">
            <div class="product-desc">
              <div class="product-desc-tab-content">
                <div class="tab-content" id="productTabContent">
                    <!-- Tab 1: Introduction -->
                    <div class="tab-pane fade show active product-desc-less-contents" id="productDescLess-pane">
                            <p >
                                {!! $product->description !!}
                            </ح>
                    </div>

                    <div class="tab-pane fade product-desc-contents" id="productDesc-pane">
                            <div class="product-desc-content">
                                <input class="read-more-state" id="readMore2" type="checkbox" />
                                <div class="read-more-wrap">
                                    {!! $product->review !!}
                                </div>
                                <label class="read-more-trigger" for="readMore2"></label>
                            </div>
                        </div>

                    <!-- Tab 3: Specifications -->
                    <div class="tab-pane fade" id="productTable-pane">
                        <div class="tab-pane fade active show" role="tabpanel">
                        <h6 class="font-26 mb-2 title-font title-line-bottom">مشخصات  -   {{ $product->title  }}</h6>
                            <div class="box_list mt-4">
                                <p class="title">
                                    <i class="bi bi-caret-left-fill"></i>
                                ویژگی‌های محصول
                                </p>
                                <div>
                                    <ul class="param_list list-inline">
                                        @foreach($product->attributes as $attribute)
                                            <li class="list-inline-item col-md-3 pe-md-1 pe-md-3 p-0 m-0">
                                                <div class="box_params_list">
                                                    <p class="block border_right_custom1">
                                                        {{ read_lang($attribute->attribute,'title',lang()) }}
                                                    </p>
                                                </div>
                                            </li>
                                            <li class="list-inline-item col-md-8 p-0 m-0">
                                                <div class="box_params_list">
                                                    <p class="block border_right_custom2">
                                                        {{ read_lang($attribute->attributeItem,'title',lang()) }}
                                                    </p>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>


                            @if($product->typeServices->isNotEmpty())
                                <div class="box_list mt-4">
                                        <p class="title">
                                            <i class="bi bi-caret-left-fill"></i>
                                        خدمات محصول
                                        </p>
                                    <div>
                                        <ul class="param_list list-inline">
                                            @foreach($product->typeServices as $service)
                                                @if(in_array($service->service->type, ['text','month']))
                                                    <li class="list-inline-item col-md-3 pe-md-1 pe-md-3 p-0 m-0">
                                                        <div class="box_params_list">
                                                            <p class="block border_right_custom1">
                                                                {{ read_lang($service->service,'title',lang()) }}
                                                            </p>
                                                        </div>
                                                    </li>

                                                    <li class="list-inline-item col-md-8 p-0 m-0">
                                                        <div class="box_params_list">
                                                            <p class="block border_right_custom2">
                                                                @if($service->service->type == 'text')
                                                                {{ $service->value }}
                                                                @else
                                                                {{ $service->serviceProductItem->value }}
                                                                @endif
                                                            </p>
                                                        </div>
                                                    </li>

                                                @endif

                                            @endforeach

                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Tab 4: Comments -->
                    <div class="tab-pane fade product-comment-content" id="productComment-pane">

                         @guest
                        <div class="flex items-center gap-3 secondaryTitle mb-4 mt-3 text-center">
                            <i class="fa-solid fa-user"></i>

                               <span >برای ارسال نظر خود باید ابتدا وارد سایت شوید یا ثبت نام کنید.</span>

                            <a href="{{ route('front.user.login') }}"
                            class="flex items-center gap-1 text-blue-600 hover:text-blue-700 ms-3">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>ورود</span>
                            </a>
                        </div>

                        @endguest
                        @auth
                        <div class="comment-form">
                        <h6 class="font-26 mb-2 title-font title-line-bottom">نظرت در مورد این محصول چیه؟</h6>
                        <p class="font-14 text-muted mt-2">برای ثبت نظر، از طریق فرم زیر اقدام نمایید. اگر این محصول را قبلاً از هاپو لند خریده باشید، نظر شما با برچسب "خریدار" ثبت خواهد شد.</p>


                        <form action="{{ route('front.product.comment',$product->id) }}" method="post">
                            @csrf
                            <div class="row gy-4">
                            <div class="col-md-4">
                                <div class="product-rateing position-sticky top-0">
                                <div class="row gy-2 align-items-center">
                                    <div class="number">
                                    <h4 class="fw-light">متوسط امتیازها</h4>
                                    <h2>{{ $product->averageRating() }}</h2>
                                        <div class="star text-warning">
                                            @for($i = 0; $i < $stars['full']; $i++)
                                                <i class="bi bi-star-fill"></i>
                                            @endfor
                                            @for($i = 0; $i < $stars['empty']; $i++)
                                                <i class="bi bi-star"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    @if($product->ratingTotal() > 0)
                                        <div class="prog-rating mt-3">
                                            @for($i=5;$i>=1;$i--)
                                                @php
                                                    $count = $product->ratingCount($i);
                                                @endphp

                                                @if($count > 0)
                                                    <div class="item w-100 mb-2">
                                                        <div class="d-flex align-items-center flex-wrap">
                                                            <span class="font-14">{{ $i }} ستاره</span>

                                                            <div class="progress flex-grow-1 mx-2" style="height:7px">
                                                                <div class="progress-bar bg-success"
                                                                    style="width: {{ $product->ratingPercent($i) }}%">
                                                                </div>
                                                            </div>

                                                            <span class="font-14">
                                                                {{ $count }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endfor
                                        </div>
                                    @endif
                                </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-floating mb-3 form-group">
                                    <input class="form-control" id="floatingInputEmail1" name="email" value="{{ auth()->user()->email ?? '' }}" placeholder="ایمیل خود را وارد کنید" type="email" required />
                                    <label for="floatingInputEmail1">ایمیل شما</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-floating mb-3 form-group">
                                    <input class="form-control" id="floatingInputName" name="name" value="{{ auth()->user()->name ?? '' }}" placeholder="نام خود را وارد کنید" type="text" required />
                                    <label for="floatingInputName">نام شما </label>
                                    </div>
                                </div>
                                <div class="col-sm-8">
                                    <div class="form-floating mb-3 form-group">
                                        <select id="variantSelect" name="recommend" class="form-select">
                                            <option value="neutral" >
                                            نظری ندارم
                                            </option>
                                            <option value="yes" >
                                            خرید این محصول را پیشنهاد می‌کنم
                                            </option>
                                            <option value="no" >
                                            خرید این محصول را پیشنهاد نمی‌کنم
                                            </option>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-center">
                                        <label class="mb-0 me-3">امتیاز شما</label>

                                        <div class="rating-stars d-flex align-items-center">
                                            @for($i=5;$i>=1;$i--)
                                                <input type="radio" id="star{{ $i }}" name="rate" value="{{ $i }}" hidden>

                                                <label for="star{{ $i }}" class="mb-0 mx-1">
                                                    <i class="bi bi-star-fill fs-4"></i>
                                                </label>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 mt-3">
                                    <div class="form-floating mb-3 form-group">
                                    <input class="form-control" id="floatingInputName" name="title" placeholder="عنوان نظر" type="text" required />
                                    <label for="floatingInputName"> عنوان نظر </label>
                                    </div>
                                </div>
                                <div class="col-12 ">
                                    <div class="form-floating">
                                    <textarea class="form-control" name="comment" id="floatingTextarea2" placeholder="Leave a comment here" style="height: 150px" required></textarea>
                                    <label for="floatingTextarea2">برامون از تجربه استفاده پت‌تون بنویسید...</label>
                                    </div>
                                </div>
                                <div class="col-12 mt-4">
                                    <button class="btn main-color-two-bg text-white px-5 btn-lg border-0">ثبت نظر</button>
                                </div>
                                </div>
                            </div>
                            </div>
                        </form>
                        </div>
                        @endauth

                        <div class="box_filter mt-5 pb-3">
                        <div class="row align-items-end">
                            <div class="col-md-4 bf1">
                            <h4 class="title-font title-line-bottom">نظرات صاحبان پت</h4>
                            </div>
                             @if (count($comments) > 0)
                            <div class="col-md-8 bf2">
                                <ul class="list-inline text-end mb-0">
                                    <li class="list-inline-item title-font">مرتب‌سازی:</li>
                                    <li class="list-inline-item">
                                        <a href="javascript:void(0)" class="comment-sort" data-sort="useful">
                                            مفیدترین
                                        </a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a href="javascript:void(0)" class="comment-sort" data-sort="new">
                                            جدیدترین
                                        </a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a href="javascript:void(0)" class="comment-sort" data-sort="old">
                                            قدیمی‌ترین
                                        </a>
                                    </li>
                                </ul>
                            </div>
                             @endif
                        </div>
                        </div>
                            @if (count($comments) > 0)

                            <div id="comments-box">
                                @include('front.product.partials.comments')
                            </div>
                        @endif

                    </div>

                    <!-- Tab 5: Q&A -->
                    <div class="tab-pane fade" id="productAnswer-pane" role="tabpanel">
                        <h4 class="title-font title-line-bottom">پرسش و پاسخ</h4>
                          @guest
                        <div class="flex items-center gap-3 secondaryTitle mb-4 mt-3 text-center">
                            <i class="fa-solid fa-user"></i>

                            <span >برای ثبت سوال خود ابتدا باید وارد سایت شوید یا ثبت نام کنید.</span>


                            <a href="{{ route('front.user.login') }}"
                            class="flex items-center gap-1 text-blue-600 hover:text-blue-700 ms-3">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>ورود</span>
                            </a>
                        </div>

                        @endguest
                         @auth
                        <span class="fw-bold d-block mt-2 text-muted font-12">سوال خود را درباره این قلاده مطرح کنید تا دامپزشکان ما پاسخ دهند.</span>

                        <div class="box_questions mt-4">
                        <form action="{{ route('front.product.question',$product->id) }}" method="post">
                            @csrf
                            <div class="form-group">
                            <label class="d-block w-100">
                                <textarea class="form-control" name="message" placeholder="پرسش خود را بنویسید..." rows="4" required></textarea>
                            </label>
                            <button class="btn main-color-three-bg text-white px-4 mt-3" >ثبت پرسش</button>
                            </div>
                        </form>
                        @endauth



                        @if(count($questions) > 0)
                        <div class="box_questions mt-5">


                            @foreach($questions as $question)

                                <div class="row bs-qu align-items-start border rounded-3 p-3 mb-3">
                                    <div class="col-lg-2 text-center border-end">
                                        <i class="bi bi-question-circle text-primary fs-3"></i>
                                        <br>
                                        <span class="fw-bold mt-2 d-inline-block">
                                            {{ $question->user->name }}
                                        </span>
                                    </div>

                                    <div class="col-lg-10 ps-lg-4">
                                        <p class="lh-lg">{{ $question->message }}</p>

                                        <div class="text-end text-muted font-12 mt-2 border-top pt-2">
                                            {{ verta($question->created_at)->format('d F Y') }}
                                        </div>
                                    </div>
                                </div>

                                @if($question->answer)
                                    <div class="row bs-qu align-items-start border rounded-3 p-3 bg-light ms-4 mb-4">
                                        <div class="col-lg-2 text-center border-end">
                                            <i class="bi bi-headset text-success fs-3"></i>
                                            <br>
                                            <span class="fw-bold mt-2 d-inline-block">
                                                {{ $question->answer->user->name }}
                                            </span>
                                        </div>

                                        <div class="col-lg-10 ps-lg-4">
                                            <p class="lh-lg">
                                                {{ $question->answer->message }}
                                            </p>

                                            <div class="text-end text-muted font-12 mt-2 border-top pt-2">
                                                {{ verta($question->answer->created_at)->format('d F Y') }}
                                            </div>
                                        </div>
                                    </div>
                                @endif

                            @endforeach

                        </div>
                        @endif
                        </div>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- End Product Description Tabs -->

    <!-- Start Related Products Slider -->
    @if($similarProducts->count())
        <section class="product-slider mt-5">
        <div class="container-fluid">
            <div class="section-title">
            <div class="section-title-title">
                <h2 class="fw-900 h4">
                محصولات
                <span class="with-highlight ms-1">پیشنهادی هاپویی</span>
                </h2>
                <div class="Dottedsquare"></div>
            </div>
            </div>
            <div class="swiper mt-4 pro-slider">
            <div class="swiper-wrapper">

                <!-- Slide 1 -->
                @foreach($similarProducts as $item)
                    @include('front.include.cart', ['item' => $item])
                @endforeach
            </div>
            @if($similarProducts->count() > 4)
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                @endif
            </div>
        </div>
        </section>
    @endif
    <!-- End Related Products Slider -->
       <div id="compare-bar"
        class=" compare-bar {{ count($compare) ? '' : 'd-none' }}">

        <span id="compare-count">
            {{ count($compare) }}
          محصول برای مقایسه انتخاب شده
        </span>

        <a href="{{ route('front.compare.index') }}"
        class="btn main-color-one-bg text-white py-2 font-14 rounded-3 d-flex align-items-center justify-content-center btn-add-cart-two">
           مشاهده مقایسه
        </a>

    </div>
@endsection
@push('scripts')
    @if(session()->has('flash_message'))
        <script>
            $(function () {
                Toast.fire({
                    icon: 'success',
                    title: "{{ session('flash_message') }}"
                });
            });
        </script>
    @endif

    @if(session()->has('err_message'))
        <script>
            $(function () {
                Toast.fire({
                    icon: 'error',
                    title: "{{ session('err_message') }}"
                });
            });
        </script>
    @endif
    <script>
        $(document).on('click','.comment-sort',function(){

            $('.comment-sort').removeClass('active_custom');
            $(this).addClass('active_custom');

            $.ajax({

                url: "{{ route('front.product.comment.sort',$product->slug) }}",

                type: "GET",

                data:{
                    sort: $(this).data('sort')
                },

                success:function(res){

                    $('#comments-box').html(res);

                }

            });

        });

        $(document).on('click', '#copyProductLink', function () {

            navigator.clipboard.writeText(window.location.href).then(function () {

            Toast.fire({
                    icon: "success",
                    title: 'لینک با موفقیت کپی شد'
                });

            });

        });
        $(document).on('click', '#compareProduct', function () {
            // let product_id = $(this).data('id');
            //   $.ajax({
            //     url: "{{ route('front.compare.add') }}",
            //     type: "POST",
            //     data: {
            //         _token: "{{ csrf_token() }}",
            //         product_id: product_id
            //     },
            //     success: function (res) {
            //         Toast.fire({
            //             icon: res.status ? "success" : "error",
            //             title: res.message
            //         });

            //         $('#compareCount').text(res.count);
            //     }
            // });



                let product = $(this).data('id');

                $.ajax({

                    url: "{{ route('front.compare.add') }}",

                    method: "POST",

                    data: {
                        _token: "{{ csrf_token() }}",
                        product_id: product
                    },

                    success: function (res) {

                    console.log($('#compare-bar'));
                    console.log($('#compare-bar').length);

                        if (res.status) {

                            Toast.fire({
                                icon: res.status ? "success" : "error",
                                title: res.message
                            });


                            $('#compare-bar').removeClass('d-none');
                            $('#compare-count').text(
                                res.count + "{{ read_lang_word('product-selected') }}"
                            );

                        } else {

                            Swal.fire({
                                icon: 'warning',
                                title: res.message
                            });

                        }

                    }

                });


        });

        $(document).on('click','.share-product',function(e){
            e.stopPropagation();
            $('.share-box').toggleClass('d-none');
        });

        $(document).on('click',function(){

            $('.share-box').addClass('d-none');

        });


        $('.share-box').on('click',function(e){

            e.stopPropagation();

        });

        // $(document).on('click','.share-product',function(){
        //      $('.share-box').toggleClass('d-none');
        //     // if(navigator.share){

        //     //     navigator.share({
        //     //         title: "{{ $product->title }}",
        //     //         text: "این محصول را ببینید",
        //     //         url: window.location.href
        //     //     });

        //     // }else{

        //     //     navigator.clipboard.writeText(window.location.href);

        //     //     Toast.fire({
        //     //         icon:'success',
        //     //         title:'لینک محصول کپی شد'
        //     //     });

        //     // }

        // });


        function updatePrice() {

        let option = $('#variantSelect option:selected');

        let price = parseInt(option.data('price'));
        let vip   = parseInt(option.data('vip'));
        let percent = 0;

        let total = vip > 0 ? vip : price;

        $('.extra-service:checked').each(function () {
            total += parseInt($(this).data('price'));
        });

        if (vip > 0 && price > 0) {
            percent = Math.round(((price - vip) / price) * 100);
        }

        if (percent > 0) {
        $('#discountBadge')
            .text(percent + '%')
            .removeClass('d-none')
            .addClass('d-flex');
        } else {
            $('#discountBadge')
                .removeClass('d-flex')
                .addClass('d-none');
        }

        if (vip > 0) {
            $('#oldPrice').text(price.toLocaleString('fa-IR') + ' تومان').show();
        } else {
            $('#oldPrice').hide();
        }

        $('#finalPrice').text(total.toLocaleString('fa-IR'));
    }

        updatePrice();

        $('#variantSelect').on('change', updatePrice);

        $(document).on('change', '.extra-service', updatePrice);


        $(document).on('click','.favorite-btn',function(e){

    e.preventDefault();

    let button = $(this);
    let icon = button.find('i');

    let productId = button.data('product-id');


    $.ajax({
        url: "{{ route('front.wishlist') }}",
        type: "POST",
        data:{
            _token:"{{ csrf_token() }}",
            product_id:productId,
            variant_id:null
        },

        success:function(response){

            if(response.status === 'added'){

                icon.removeClass('bi-heart text-dark')
                    .addClass('bi-heart-fill text-danger');

            }else{

                icon.removeClass('bi-heart-fill text-danger')
                    .addClass('bi-heart text-dark');

            }

        },

        error:function(xhr){

            if(xhr.status === 401){
                  Toast.fire({
                    icon: 'warning',
                    title: 'ابتدا وارد حساب کاربری شوید'
                });
            }

        }
    });

});
    </script>

@endpush
