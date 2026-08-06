   <!--============ start product slider ==============-->
    @if(count($categories))
        @foreach ($categories as $category)
            <section class="product-slider">
                <div class="container-fluid">
                    <div class="section-title mb-3">
                    <div class="section-title-title">
                        <h2 class="fw-900 h4">
                    جدیدترین محصولات
                        <span class="with-highlight ms-1"> {{ $category->title }}</span>
                        </h2>
                        <div class="Dottedsquare"></div>
                    </div>
                    </div>
                    <div class="row gy-3 mt-4">
                    <div class="col-md-3">
                        <a href="{{ route('front.shop', ['category' => $category->slug]) }}" class="banner-image-parent">
                        <div class="banner-image-main">
                            <img alt="{{ $category->title }}" class="rounded-3" src="{{$category->photo->thumbnail ? url($category->photo->thumbnail) : url('assets/front/image/product/product_cover_1.webp') }}" />
                        </div>
                        <div class="banner-image-blur">
                            <img alt="{{ $category->title }}" src="{{$category->photo->thumbnail ? url($category->photo->thumbnail) : url('assets/front/image/product/product_cover_1.webp') }}" />
                        </div>
                        </a>
                    </div>
                    <div class="col-md-9">
                        <div class="swiper pro-slider-with-cover">
                        <div class="swiper-wrapper">
                            @foreach($category->homepageProducts() as $product)

                                @include('front.include.cart',['item'=>$product])
                            @endforeach

                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        </div>
                    </div>
                    </div>
                </div>
            </section>
        @endforeach
    @endif

    <!--============ end product slider ==============-->
