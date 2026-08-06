 <div class="swiper-slide">
    <!-- Start Minimal Product Card Two -->
    <div class="product-box-two bg-white border-ui rounded-3 position-relative h-100 d-flex flex-column">

        <a href="{{ route('front.product.show',$item->slug)}}" class="d-block p-3 pb-0 position-relative text-center">
        <div class="product-image-two">
            <img alt="{{ $item->title }}" class="img-fluid one-image rounded-3" loading="lazy"
            src="{{$item->photo->thumbnail ? url($item->photo->thumbnail) : url('assets/front/image/slider-1.webp') }}" />
            <img alt="{{ $item->title }}" class="img-fluid two-image rounded-3" loading="lazy" src="{{$item->photo->thumbnail ? url($item->photo->thumbnail) : url('assets/front/image/slider-1.webp') }}" />
        </div>
        </a>

        <div class="p-3 d-flex flex-column flex-grow-1 text-start">
        <a href="{{ route('front.product.show',$item->slug)}}" class="text-decoration-none mb-auto">
            <h3 class="font-13 fw-bold text-dark text-overflow-2 lh-lg mb-2 ">{{ limitText($item->title) }}</h3>
        </a>

        <div class="price-section d-flex flex-column align-items-start mb-3">
            @if($item->firstVariant)
                @if($item->firstVariant->vip_price > 0)

                    <div class="new-price-wrapper text-dark fw-900 font-18 d-flex align-items-center">
                        {{ number_format($item->firstVariant->vip_price) }}
                        <span class="font-12 fw-normal text-muted ms-1">
                            تومان
                        </span>
                    </div>
                @else
                    <div class="new-price-wrapper text-dark fw-900 font-18 d-flex align-items-center">
                        {{ number_format($item->firstVariant->price) }}
                        <span class="font-12 fw-normal text-muted ms-1">
                            تومان
                        </span>
                    </div>
                @endif

            @endif
        </div>

        <a href="{{ route('front.product.show',$item->slug)}}" class="btn w-100 main-color-one-bg text-white py-2 font-14 rounded-3 d-flex align-items-center justify-content-center btn-add-cart-two">
           <i class="bi bi-eye  me-2 fs-5"></i>
           نمایش محصول
        </a>
        </div>
    </div>
    <!-- End Minimal Product Card Two -->
</div>
