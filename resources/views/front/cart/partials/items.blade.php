@foreach($items as $item)
    <div class="border-bottom end-item-no-border border-1 my-3 py-3 cart-item-row" data-id="{{$item->id}}">
        <div class="row">
            <div class="col-xl-2">
                <div class="card-img">
                    @if($item->product->photo && is_file($item->product->photo->path))
                        <img src="{{url($item->product->photo->path)}}" class="img-thumbnail h-150-px w-150-px object-fit-cover" alt="{{$item->product->title}}">
                    @else
                        <img src="{{asset('assets/image/product/product-image.jpg')}}" class="img-thumbnail h-150-px w-150-px object-fit-cover" alt="{{$item->product->title}}">
                    @endif
                </div>
                <form class="w-100 d-flex justify-content-start mt-3 align-items-center" onsubmit="return false;">
                    <div class="counter">
                        <label>
                            <input type="text"
                                   name="count"
                                   value="{{$item->qty}}"
                                   class="counter cart-item-qty"
                                   data-id="{{$item->id}}"
                                   data-old-value="{{$item->qty}}">
                        </label>
                    </div>
                </form>
            </div>
            <div class="col-xl-10">
                <h3 class="mb-3 font-16">
                    {{$item->product->title}}
                </h3>

                <div class="cart-item-feature d-flex flex-column align-items-start flex-wrap">
                    <div class="item d-flex align-items-center">
                        <div class="icon"><i class="bi bi-shop"></i></div>
                        <div class="seller-name mx-2">فروشنده:</div>
                        <div class="seller-name text-muted">هاپو لند</div>
                    </div>
                    <div class="item d-flex align-items-center mt-2">
                        <div class="icon"><i class="bi bi-shield-check"></i></div>
                        <div class="seller-name mx-2">گارانتی:</div>
                        <div class="seller-name text-muted">تضمین اصالت و سلامت کالا</div>
                    </div>
                    <div class="item d-flex align-items-center mt-2">
                        <div class="icon"><i class="bi bi-shop-window"></i></div>
                        <div class="seller-name mx-2">موجودی:</div>
                        <div class="seller-name text-muted">موجود در انبار هاپو لند</div>
                    </div>
                    @if($item->variant && $item->variant->value)
                        <div class="item d-flex align-items-center mt-2">
                            <div class="icon">
                                @if(!empty($item->variant->color) || !empty($item->variant->hex))
                                    <div class="color-box rounded-circle wh-20 ms-0 position-relative"
                                         style="background-color: {{ $item->variant->hex ?? $item->variant->color ?? '#15b979' }}"></div>
                                @else
                                    <i class="bi bi-tag"></i>
                                @endif
                            </div>
                            <div class="seller-name mx-2">{{ $item->variant->name ?? 'ویژگی' }}: {{ $item->variant->value }}</div>
                        </div>
                    @endif
                </div>

                <div class="d-flex align-items-end justify-content-between flex-wrap gap-2">
                    <div class="product-box-suggest-price my-2 d-flex align-items-start flex-column justify-content-start">
                        @if(!empty($item->old_price) && $item->old_price > $item->price)
                            <del class="font-16 my-2">{{ number_format($item->old_price) }}</del>
                        @endif
                        <ins class="font-25 ms-0">
                            {{ number_format($item->price) }}
                            <span>تومان</span>
                        </ins>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <a href="javascript:void(0)" class="btn main-color-three-outline cart-item-delete" data-id="{{$item->id}}">
                            <i class="bi bi-trash me-1"></i>
                            حذف
                        </a>
                        <a href="javascript:void(0)" class="save-for-later-btn main-color-two-color" data-id="{{$item->id}}">
                            انتقال به لیست خرید بعدی پت
                            <i class="bi bi-chevron-left fs-6"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
