<!--============ start brand section ==============-->
    @if(count($brands))
        <section class="product-slider brand-box">
        <div class="container-fluid">
            <div class="section-title mb-3">
            <div class="section-title-title">
                <h2 class="fw-900 h4">
                محبوب‌ترین
                <span class="with-highlight ms-1">برندها</span>
                </h2>
                <div class="Dottedsquare"></div>
            </div>
            </div>
            <div class="swiper py-3 pro-slider">
            <div class="swiper-wrapper">
                @foreach ($brands as $brand)
                    <div class="swiper-slide">
                        <a href="{{ route('front.shop', ['brand' => $brand->slug]) }}">
                            <div class="image text-center">
                            <img alt="{{ $brand->title }}" class="img-fluid" src="{{$brand->photo->thumbnail ? url($brand->photo->thumbnail) : url('assets/front/image/brand/brand.png') }}" />
                            </div>
                        </a>
                    </div>
                @endforeach

            </div>
            @if($brands->count() > 5)
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next d-sm-flex d-none"></div>
                <div class="swiper-button-prev d-sm-flex d-none"></div>
            @endif
            </div>
        </div>
        </section>
    @endif
    <!--============ end brand section ==============-->
