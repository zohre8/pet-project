@extends('front.layouts.front')
@section('body')

    <section class="content mb-5 pb-xl-0 pb-5 mt-4">
        <div class="container-fluid">

            <div class="content-box mb-4 py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="top-header-logo">
                        <a href="{{route('front.index')}}">
                            <img src="{{asset('assets/image/logo.svg')}}" width="130" alt="logo">
                        </a>
                    </div>
                    <h1 class="h5 mb-0 fw-900 d-none d-md-block text-muted">ارسال و پرداخت</h1>
                    <a href="{{route('front.cart.index')}}" class="d-flex align-items-center text-dark text-decoration-none">
                        <span class="font-14 fw-bold me-1 d-none d-sm-block">مرحله قبل</span>
                        <i class="bi bi-arrow-left-short fs-2"></i>
                    </a>
                </div>
            </div>

            {{ Form::open(['route' => 'front.checkout.store', 'method' => 'POST', 'id' => 'checkout_form']) }}

            <div class="row gy-4">
                <div class="col-lg-9">

                    <div class="content-box mb-4">
                        <h2 class="h6 fw-900 mb-4 title-line-bottom">انتخاب آدرس تحویل</h2>

                        @if($addresses->isEmpty())
                            <p class="text-muted">هنوز آدرسی ثبت نکرده‌اید.</p>
                        @else
                            <div class="list-group border-0 gap-3">
                                @foreach($addresses as $address)
                                    <label class="border border-ui rounded-3 p-3 d-flex justify-content-start align-items-center pointer">
                                        <input class="form-check-input me-3 wh-20 mt-0" type="radio" name="address_id"
                                               value="{{$address->id}}" {{$address->is_default ? 'checked' : ''}} required>
                                        <span class="d-grid gap-1">
                              <strong class="font-15">{{$address->receiver_name}} — {{$address->receiver_mobile}}</strong>
                              <small class="text-muted font-13">
                                  {{$address->province->name}}، {{$address->city->name}}، {{$address->address}}
                              </small>
                          </span>
                                    </label>
                                @endforeach
                            </div>
                        @endif

                        <a href="{{route('admin.address.index')}}" class="btn btn-outline-primary btn-sm mt-3">
                            <i class="bi bi-plus"></i> افزودن آدرس جدید
                        </a>
                    </div>

                    <div class="content-box mb-4">
                        <h2 class="h6 fw-900 mb-4 title-line-bottom">انتخاب روش ارسال</h2>

                        <div class="list-group border-0 gap-3">
                            @foreach($shippingMethods as $method)
                                <label class="border border-ui rounded-3 p-3 d-flex justify-content-start align-items-center pointer shipping-method-option"
                                       data-id="{{$method->id}}">
                                    <input class="form-check-input me-3 wh-20 mt-0 shipping-method-radio" type="radio" name="shipping_method_id"
                                           value="{{$method->id}}" required>
                                    <span class="d-grid gap-1 flex-grow-1">
                          <div class="d-flex align-items-center justify-content-between">
                              <strong class="font-15">{{$method->title}}</strong>
                              <span class="fw-bold">{{number_format($method->cost)}} تومان</span>
                          </div>
                          @if($method->delivery_days_min || $method->delivery_days_max)
                                            <small class="text-muted font-13">
                                  زمان تحویل: {{$method->delivery_days_min}} تا {{$method->delivery_days_max}} روز کاری
                              </small>
                                        @endif
                      </span>
                                </label>
                            @endforeach
                        </div>

                        <div id="time-slot-box" class="mt-4"></div>
                    </div>

                </div>

                <div class="col-lg-3">
                    <div class="cart-canvases position-sticky top-0">
                        <div class="content-box">
                            <h6 class="fw-900 font-16 mb-4 title-line-bottom">خلاصه سفارش</h6>

                            @foreach($items as $item)
                                <div class="d-flex justify-content-between mb-2 font-13">
                                    <span class="text-muted">{{$item->product->title}} × {{$item->qty}}</span>
                                    <span>{{number_format($item->lineTotal())}}</span>
                                </div>
                            @endforeach

                            <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                                <strong class="font-15">جمع کالاها</strong>
                                <strong id="checkout-subtotal">{{number_format($total)}}</strong>
                            </div>

                            <div class="d-flex justify-content-between mt-2">
                                <span class="text-muted font-13">هزینه ارسال</span>
                                <span id="checkout-shipping-cost">—</span>
                            </div>

                            <div class="mt-3">
                                <label class="font-14 fw-bold mb-2">درگاه پرداخت</label>
                                @foreach($paymentMethods as $payment)
                                    <label class="d-flex align-items-center border rounded-2 p-2 mb-2 pointer">
                                        <input type="radio" name="payment_method_key" value="{{$payment->key}}" class="me-2" required>
                                        {{$payment->title}}
                                    </label>
                                @endforeach
                            </div>

                            <button type="submit" class="btn main-color-one-bg text-white w-100 py-3 rounded-3 mt-3">
                                ادامه و پرداخت
                            </button>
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
        $(document).on('click', '.shipping-method-option', function(){

            let methodId = $(this).data('id');
            let cost = {{ json_encode($shippingMethods->pluck('cost','id')) }};

            $('#checkout-shipping-cost').text((cost[methodId] || 0).toLocaleString('fa-IR') + ' تومان');

            $.ajax({
                url: "{{ url('shipping-method') }}/" + methodId + "/time-slots",
                type: "GET",
                success: function(res){
                    $('#time-slot-box').html(res);
                }
            });
        });
    </script>
@endpush
