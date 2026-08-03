
                    <div class="col-lg-4">

                        <div class="product-box-two bg-white border-ui rounded-3 position-relative h-100 d-flex flex-column">

                            @if($item->discount_percent > 0)
                                <span class="badge bg-danger position-absolute top-0 start-0 m-3 z-3 font-13 px-2 py-1 rounded-pill shadow-sm">
                                    {{ $item->discount_percent }}%
                                </span>
                            @endif

                            <a href="#" class="d-block p-3 pb-0 position-relative text-center">

                                <div class="product-image-two">

                                    <img
                                        class="img-fluid one-image rounded-3"
                                        loading="lazy"
                                        alt="{{ $item->product->title }}"
                                        src="{{ $item->product->photo
                                            ? url($item->product->photo->thumbnail)
                                            : url('assets/front/image/slider-1.webp') }}">

                                    <img
                                        class="img-fluid two-image rounded-3"
                                        loading="lazy"
                                        alt="{{ $item->product->title }}"
                                        src="{{ $item->product->photo
                                            ? url($item->product->photo->thumbnail)
                                            : url('assets/front/image/slider-1.webp') }}">

                                </div>

                            </a>

                            <div class="p-3 d-flex flex-column flex-grow-1 text-start">

                                <h3 class="font-13 fw-bold text-dark lh-lg mb-2">

                                    {{ $item->product->title }}

                                    @if($item->attributeItem)
                                        <div class="text-muted font-12 mt-1">
                                            {{ $item->attributeItem->title }}  ( {{ $item->value }} )
                                        </div>

                                        @else
                                        <div class="text-muted font-12 mt-1">
                                            {{ $item->value }}
                                        </div>
                                    @endif

                                </h3>

                                <div class="price-section d-flex flex-column align-items-start mb-3 mt-1 ">

                                    @if($item->vip_price > 0)

                                        <div class="old-price-wrapper mb-1">
                                            <del>{{ number_format($item->price) }}</del>
                                        </div>

                                        <div class="new-price-wrapper text-dark fw-900 font-18">

                                            {{ number_format($item->vip_price) }}

                                            <span class="font-12 text-muted">
                                                تومان
                                            </span>

                                        </div>

                                    @else

                                        <div class="new-price-wrapper text-dark fw-900 font-18">

                                            {{ number_format($item->price) }}

                                            <span class="font-12 text-muted">
                                                تومان
                                            </span>

                                        </div>

                                    @endif

                                </div>

                                <button class="btn w-100 main-color-one-bg text-white">
                                    <i class="bi bi-cart-plus me-2 fs-5"></i>
                                     افزودن به سبد خرید
                                </button>

                            </div>

                        </div>

                    </div>
