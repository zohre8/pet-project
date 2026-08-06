 <div class="swiper-slide">
    <!-- Start Minimal Product Card Two -->
    <div class="product-box-two bg-white border-ui rounded-3 position-relative h-100 d-flex flex-column">
      @if($item->discount_percent > 0)
            <span class="badge bg-danger position-absolute top-0 start-0 m-3 z-3 font-13 px-2 py-1 rounded-pill shadow-sm">
                {{ $item->discount_percent }}%
            </span>
        @endif

        <a href="{{ route('front.product.show',$item->product->slug)}}" class="d-block p-3 pb-0 position-relative text-center">
        <div class="product-image-two">
            <img alt="{{ $item->product->title }}" class="img-fluid one-image rounded-3" loading="lazy"
            src="{{$item->product->photo->thumbnail ? url($item->product->photo->thumbnail) : url('assets/front/image/slider-1.webp') }}" />
            <img alt="{{ $item->title }}" class="img-fluid two-image rounded-3" loading="lazy" src="{{$item->product->photo->thumbnail ? url($item->product->photo->thumbnail) : url('assets/front/image/slider-1.webp') }}" />
        </div>
        </a>

        <div class="p-3 d-flex flex-column flex-grow-1 text-start">
        <a href="{{ route('front.product.show',$item->product->slug)}}" class="text-decoration-none mb-auto">
            <h3 class="font-13 fw-bold text-dark text-overflow-2 lh-lg mb-2">{{ limitText($item->product->title) }}</h3>

            <div class="font-13 text-muted mt-2">
                {{ $item->title }} :
                {{ $item->value }}
            </div>
        </a>





        <div class="price-section d-flex flex-column align-items-start mb-3">

            @if($item->vip_price > 0)

                <div class="old-price-wrapper d-flex align-items-center mb-1" style="min-height: 20px">
                    <del class="text-muted font-13">
                        {{ number_format($item->price) }}
                    </del>
                </div>

                <div class="new-price-wrapper text-dark fw-900 font-18 d-flex align-items-center">
                    {{ number_format($item->vip_price) }}
                    <span class="font-12 fw-normal text-muted ms-1">
                        تومان
                    </span>
                </div>

            @else

                <div class="new-price-wrapper text-dark fw-900 font-18 d-flex align-items-center">
                    {{ number_format($item->price) }}
                    <span class="font-12 fw-normal text-muted ms-1">
                        تومان
                    </span>
                </div>

            @endif

        </div>

        <a href="{{ route('front.product.show',$item->product->slug)}}" class="btn w-100 main-color-one-bg text-white py-2 font-14 rounded-3 d-flex align-items-center justify-content-center btn-add-cart-two">
           <i class="bi bi-eye  me-2 fs-5"></i>
            نمایش محصول
        </a>
        </div>
    </div>
    <!-- End Minimal Product Card Two -->
</div>
