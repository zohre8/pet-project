<!--============ start section category ==============-->

    @if(count($categories))
        <section class="card-categories site-slider">
        <div class="container-fluid">
            <div class="row align-items-center gy-4">
            <div class="d-flex align-items-center justify-content-center flex-wrap">
                <div class="section-title mt-xl-4 mt-2 pt-xl-0 pt-2 mb-2">
                <div class="section-title-title">
                    <h1 class="fw-900 h4">
                    دسته‌بندی
                    <span class="with-highlight ms-1">محصولات</span>
                    </h1>
                </div>
                </div>
            </div>
            <div class="swiper cat-slider py-4 mt-0">
                <div class="swiper-wrapper free-swiper justify-content-center">

                    @foreach($categories as $cat)
                        <div class="swiper-slide">
                            <a href="{{ route('front.shop', ['category' => $cat->slug]) }}">
                            <div class="cat-item demo-2 border-0 bg-transparent shadow-none d-flex flex-column align-items-center">
                                <div class="cat-item-image">
                                <img alt="" src="{{ $cat->icon?->thumbnail ? url($cat->icon->thumbnail) : asset('assets/front/image/category.webp') }}" />
                                </div>
                                <div class="cat-item-desc">
                                <h6> {{ $cat->title }} </h6>
                                </div>
                            </div>
                            </a>
                        </div>

                    @endforeach
                </div>
                <!-- <div class="swiper-nav">
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                </div> -->
            </div>
            </div>
        </div>
        </section>
     @endif
    <!--============ end section category ==============-->
