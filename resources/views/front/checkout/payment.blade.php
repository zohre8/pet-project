@extends('front.layouts.front')
@section('body')

    <section class="content mb-5 pb-xl-0 pb-5 mt-4">
        <div class="container-fluid">

            <div class="content-box mb-4 py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="top-header-logo">
                        <a href="{{route('front.index')}}">
                            <img alt="{{ $titleSeo }}" src="{{ $logo }}" width="130">
                        </a>
                    </div>
                    <h1 class="h5 mb-0 fw-900 d-none d-md-block text-muted">پرداخت سفارش</h1>
                    <a href="{{route('front.checkout.index')}}" class="d-flex align-items-center text-dark text-decoration-none">
                        <span class="font-14 fw-bold me-1 d-none d-sm-block">مرحله قبل</span>
                        <i class="bi bi-arrow-left-short fs-2"></i>
                    </a>
                </div>
            </div>

            {{ Form::open(['route' => 'front.checkout.store', 'method' => 'POST', 'id' => 'payment_form']) }}

            <div class="row gy-4">
                <div class="col-lg-9">

                    <div class="content-box mb-4">
                        <h2 class="h6 fw-900 mb-4 title-line-bottom">انتخاب روش پرداخت</h2>
                        <div class="list-group border-0 gap-3">
                            @forelse($paymentMethods as $method)
                                <label class="border border-ui rounded-3 p-3 d-flex justify-content-start align-items-center pointer hover-shadow transition-all">
                                    <input class="form-check-input me-3 wh-20 mt-0" type="radio" name="payment_method_key"
                                           value="{{$method->key}}" {{$loop->first ? 'checked' : ''}} required>
                                    <span class="d-grid gap-1 flex-grow-1">
                                        <strong class="font-15">{{$method->title}}</strong>
                                        @if($method->type == 'wallet')
                                            <small class="text-muted font-13">
                                                موجودی فعلی کیف پول: {{number_format(app(\App\Services\Wallet\WalletService::class)->balance(auth()->id()))}} تومان
                                            </small>
                                        @elseif($method->type == 'cod')
                                            <small class="text-muted font-13">مبلغ سفارش هنگام تحویل به‌صورت نقدی دریافت می‌شود</small>
                                        @endif
                                    </span>
                                </label>
                            @empty
                                <p class="text-danger">درگاه پرداخت فعالی وجود ندارد.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="row gy-4">
                        <div class="col-md-6">
                            <div class="content-box h-100">
                                <label class="fw-900 form-label font-15 mb-3"><i class="bi bi-percent text-danger me-1"></i> کد تخفیف</label>

                                @if($couponCode)
                                    <div class="d-flex align-items-center justify-content-between border rounded-3 p-2 bg-light">
                                          <span class="font-14">
                                              <span class="badge bg-success">{{$couponCode}}</span>
                                              تخفیف: {{number_format($discountAmount)}} تومان
                                          </span>
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-coupon-btn">حذف</button>
                                    </div>
                                @else
                                    <div class="input-group mt-2">
                                        <input type="text" class="form-control py-3 bg-light border-ui" placeholder="کد تخفیف خود را وارد کنید" id="coupon_code_input">
                                        <button type="button" class="btn main-color-one-bg text-white px-4 font-14 fw-bold shadow-sm" id="apply-coupon-btn">اعمال کد</button>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="content-box h-100">
                                <label class="fw-900 form-label font-15 mb-3"><i class="bi bi-gift text-warning me-1"></i> کارت هدیه</label>

                                @if($giftCardCode)
                                    <div class="d-flex align-items-center justify-content-between border rounded-3 p-2 bg-light">
                                          <span class="font-14">
                                              <span class="badge bg-warning text-dark">{{$giftCardCode}}</span>
                                              مصرف: {{number_format($giftCardAmount)}} تومان
                                          </span>
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-gift-card-btn">حذف</button>
                                    </div>
                                @else
                                    <div class="input-group mt-2">
                                        <input type="text" class="form-control py-3 bg-light border-ui" placeholder="کد کارت هدیه" id="gift_card_input">
                                        <button type="button" class="btn main-color-three-bg text-white px-4 font-14 fw-bold shadow-sm" id="apply-gift-btn">ثبت کارت</button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="content-box mt-4">
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                            <h5 class="fw-900 mb-0 font-16">خلاصه سفارش و ارسال</h5>
                        </div>

                        <div class="d-flex align-items-start mb-4">
                            <i class="bi bi-box-seam fs-3 text-primary"></i>
                            <div class="ms-3">
                                <span class="badge bg-light text-dark font-13 border mb-2 px-3 py-2 rounded-pill">{{$shippingMethod->title}}</span>
                                @if($timeSlot)
                                    <div class="fw-bold font-14 mt-1">بازه ارسال: {{$timeSlot->label()}}</div>
                                @endif
                                <div class="text-muted font-13 mt-2">
                                    آدرس: {{$address->province->name}}، {{$address->city->name}}، {{$address->address}}
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 overflow-auto pb-3">
                            @foreach($items as $item)
                                <div class="position-relative">
                                    <span class="badge main-color-one-bg position-absolute top-0 start-0 m-1 rounded-circle z-3">{{$item->qty}}</span>
                                    @if($item->product->photo && is_file($item->product->photo->path))
                                        <img src="{{url($item->product->photo->path)}}" class="h-80-px w-80-px rounded-3 border object-fit-cover" alt="{{$item->product->title}}">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

                <div class="col-lg-3">
                    <div class="cart-canvases position-sticky top-0">
                        <div class="content-box">
                            <div class="factor">
                                <h6 class="fw-900 font-16 mb-4 title-line-bottom">صورت‌حساب نهایی</h6>

                                <div class="d-flex factor-item mb-3 align-items-center justify-content-between">
                                    <span class="fw-normal text-muted mb-0 font-13">مبلغ کالاها ({{$items->sum('qty')}} کالا)</span>
                                    <span class="mb-0 font-14 fw-bold">{{number_format($subtotal)}} تومان</span>
                                </div>

                                <div class="d-flex factor-item mb-3 align-items-center justify-content-between">
                                    <span class="fw-normal text-muted mb-0 font-13">هزینه ارسال</span>
                                    <span class="mb-0 font-14 fw-bold">{{number_format($shippingCost)}} تومان</span>
                                </div>

                                @if($discountAmount > 0)
                                    <div class="d-flex factor-item mb-3 align-items-center justify-content-between text-success">
                                        <span class="fw-normal mb-0 font-13">تخفیف ({{$couponCode}})</span>
                                        <span class="mb-0 font-14 fw-bold">- {{number_format($discountAmount)}} تومان</span>
                                    </div>
                                @endif

                                @if($giftCardAmount > 0)
                                    <div class="d-flex factor-item mb-3 align-items-center justify-content-between text-success">
                                        <span class="fw-normal mb-0 font-13">کارت هدیه ({{$giftCardCode}})</span>
                                        <span class="mb-0 font-14 fw-bold">- {{number_format($giftCardAmount)}} تومان</span>
                                    </div>
                                @endif

                                <div class="d-flex factor-item mb-3 mt-4 pt-3 border-top align-items-center justify-content-between">
                                    <strong class="fw-900 mb-0 font-15">مبلغ قابل پرداخت</strong>
                                    <strong class="mb-0 font-18 fw-900 main-color-one-color">{{number_format($total)}} تومان</strong>
                                </div>

                                <div class="action mt-4">
                                    <button type="submit" class="btn btn-success text-white py-3 rounded-3 d-block w-100 fw-bold font-15 shadow-sm d-flex justify-content-center align-items-center gap-2 border-0">
                                        <i class="bi bi-credit-card-fill fs-5"></i>
                                        {{$total <= 0 ? 'ثبت نهایی سفارش' : 'پرداخت امن'}}
                                    </button>
                                </div>

                                <div class="text-center mt-3 text-muted font-12 d-flex justify-content-center align-items-center gap-1">
                                    <i class="bi bi-shield-lock text-success"></i> پرداخت شما کاملا امن است
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{ Form::close() }}

        </div>
    </section>

@endsection

@push('scripts')
    <script>

        function refreshOrderSummary(){
            location.reload();
        }

        $('#apply-coupon-btn').on('click', function(){

            let code = $('#coupon_code_input').val();

            if(!code){
                Toast.fire({ icon: 'warning', title: 'کد تخفیف را وارد کنید' });
                return;
            }

            $.ajax({
                url: "{{ route('front.checkout.coupon.apply') }}",
                type: "POST",
                data: { _token: "{{ csrf_token() }}", code: code },
                success: function(res){
                    if(res.status){
                        Toast.fire({ icon: 'success', title: res.message });
                        refreshOrderSummary();
                    }
                },
                error: function(xhr){
                    Toast.fire({ icon: 'error', title: xhr.responseJSON?.message || 'خطایی رخ داد' });
                }
            });
        });

        $('#apply-gift-btn').on('click', function(){

            let code = $('#gift_card_input').val();

            if(!code){
                Toast.fire({ icon: 'warning', title: 'کد کارت هدیه را وارد کنید' });
                return;
            }

            $.ajax({
                url: "{{ route('front.checkout.gift-card.apply') }}",
                type: "POST",
                data: { _token: "{{ csrf_token() }}", code: code },
                success: function(res){
                    if(res.status){
                        Toast.fire({ icon: 'success', title: res.message });
                        refreshOrderSummary();
                    }
                },
                error: function(xhr){
                    Toast.fire({ icon: 'error', title: xhr.responseJSON?.message || 'خطایی رخ داد' });
                }
            });
        });

        $(document).on('click', '.remove-coupon-btn', function(){
            $.ajax({
                url: "{{ route('front.checkout.coupon.remove') }}",
                type: "POST",
                data: { _token: "{{ csrf_token() }}" },
                success: function(){ refreshOrderSummary(); }
            });
        });

        $(document).on('click', '.remove-gift-card-btn', function(){
            $.ajax({
                url: "{{ route('front.checkout.gift-card.remove') }}",
                type: "POST",
                data: { _token: "{{ csrf_token() }}" },
                success: function(){ refreshOrderSummary(); }
            });
        });

    </script>
@endpush
