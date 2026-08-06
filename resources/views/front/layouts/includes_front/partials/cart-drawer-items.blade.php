@if($items->isEmpty())

    <div class="text-center py-5">
        <p class="text-muted">سبد خرید شما خالی است</p>
    </div>

@else

    <ul class="navbar-nav cart-canvas-parent">
        @foreach($items as $item)
            <li class="nav-item">
                <div class="cart-canvas">
                    <div class="row align-items-center">
                        <div class="col-4 ps-0">
                            @if($item->product->photo && is_file($item->product->photo->path))
                                <img src="{{url($item->product->photo->path)}}" alt="{{$item->product->title}}">
                            @endif
                        </div>
                        <div class="col-8">
                            <h3 class="text-overflow-3 font-16">{{$item->product->title}}</h3>
                            <div class="product-box-suggest-price my-2 d-flex align-items-center justify-content-between">
                                <ins class="font-25 w-100 text-end">
                                    {{number_format($item->price)}}
                                    <span>تومان</span>
                                </ins>
                            </div>
                            <div class="cart-canvas-foot d-flex align-items-center justify-content-between">
                                <div class="cart-canvas-count">
                                    <span>تعداد:</span>
                                    <span class="fw-bold">{{$item->qty}}</span>
                                </div>
                                <div class="cart-canvas-delete">
                                    <a href="javascript:void(0)" class="btn cart-drawer-delete" data-id="{{$item->id}}">
                                        <i class="bi bi-x"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>

    <div class="cart-canvas-foots bg-white shadow-md">
        <div class="row align-items-center">
            <div class="col-6">
                <div class="cart-canvas-foot-sum">
                    <p class="text-muted mb-2">جمع کل خرید</p>
                    <h5>{{number_format($total)}} تومان</h5>
                </div>
            </div>
            <div class="col-6">
                <div class="cart-canvas-foot-link text-end">
                    <a class="btn border-0 main-color-green" href="{{route('front.cart.index')}}">
                        <i class="bi bi-arrow-left me-1"></i>
                        مشاهده و تکمیل خرید
                    </a>
                </div>
            </div>
        </div>
    </div>

@endif
