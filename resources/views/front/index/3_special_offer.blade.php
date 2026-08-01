  <!--============ start special offer ==============-->
     @if(count($special_offers))
        <section class="special-offers">
        <div class="container-fluid position-relative">
            <div class="special-offer-bg-parent">
            <div class="d-flex special-offer-bg justify-content-center">
                <div class="section-title mb-3">
                <div class="section-title-title">
                    <h2 class="fw-900 h4">
                    پیشنهادات ویژه
                    <span class="with-highlight ms-1">{{ $titel ?? $title  }}</span>
                    </h2>
                </div>
                </div>
            </div>
            </div>
            <div class="special-offers-swiper">
            <div class="swiper pro-slider">
                <div class="swiper-wrapper">

                    @foreach ($special_offers as $special_offer)
                        @include('front.include.cart_variant',['item'=>$special_offer])
                    @endforeach
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
            </div>
        </div>
        </section>
    @endif
    <!--============ end special offer ==============-->
