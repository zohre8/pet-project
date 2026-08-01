 <!--============ start product slider ==============-->
    @if(count($discounts))
        <section class="product-slider">
        <div class="container-fluid">
            <div class="section-title mb-3">
            <div class="section-title-title">
                <h2 class="fw-900 h4">
                محصولات دارای
                <span class="with-highlight ms-1">تخفیف</span>
                </h2>
                <div class="Dottedsquare"></div>
            </div>
            </div>
            <div class="swiper mt-5 pro-slider">
            <div class="swiper-wrapper">
                @foreach ($discounts as $discount)
                        @include('front.include.cart_variant',['item'=>$discount])
                @endforeach

            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            </div>
        </div>
        </section>
    @endif
    <!--============ end product slider ==============-->
