@extends('front.layouts.front')
@section('body')

    <section class="content mt-5 pt-4">
        <div class="container-fluid">

            <h1 class="h5 fw-900 mb-4">کدهای تخفیف فعال</h1>

            @if($coupons->isEmpty())
                <p class="text-muted text-center py-5">در حال حاضر کد تخفیف فعالی وجود ندارد.</p>
            @else
                <div class="row gy-4">
                    @foreach($coupons as $coupon)
                        <div class="col-md-4">
                            <div class="content-box border-ui h-100 text-center">
                                <h4 class="fw-900 text-danger">
                                    {{$coupon->type == 'percent' ? $coupon->value.'٪ تخفیف' : number_format($coupon->value).' تومان تخفیف'}}
                                </h4>

                                <div class="border rounded-3 py-2 my-3 bg-light">
                                    <strong class="font-18 letter-spacing-2">{{$coupon->code}}</strong>
                                </div>

                                @if($coupon->min_order_amount)
                                    <p class="text-muted font-13 mb-1">حداقل خرید: {{number_format($coupon->min_order_amount)}} تومان</p>
                                @endif

                                @if($coupon->type == 'percent' && $coupon->max_discount_amount)
                                    <p class="text-muted font-13 mb-1">سقف تخفیف: {{number_format($coupon->max_discount_amount)}} تومان</p>
                                @endif

                                @if($coupon->categories->isNotEmpty())
                                    <p class="text-muted font-13 mb-1">
                                        مخصوص: {{$coupon->categories->pluck('title')->implode('، ')}}
                                    </p>
                                @else
                                    <p class="text-muted font-13 mb-1">قابل استفاده برای همه محصولات</p>
                                @endif

                                @if($coupon->expires_at)
                                    <p class="text-muted font-12 mt-2">
                                        اعتبار تا {{verta($coupon->expires_at)->format('Y/m/d')}}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>
@endsection
