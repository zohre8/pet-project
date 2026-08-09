@extends('front.layouts.front')
@section('body')

    <section class="content mb-5 pb-xl-0 pb-5 mt-4">
        <div class="container-fluid">

            <div class="content-box mb-4 py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="top-header-logo">
                        <a href="{{route('front.index')}}">
                            <img alt="{{ $titleSeo }}" src="{{ $logo }}" width="130" >
                        </a>
                    </div>
                    <h1 class="h5 mb-0 fw-900 d-none d-md-block text-muted">آدرس و روش ارسال</h1>
                    <a href="{{route('front.cart.index')}}" class="d-flex align-items-center text-dark text-decoration-none">
                        <span class="font-14 fw-bold me-1 d-none d-sm-block">بازگشت به سبد خرید</span>
                        <i class="bi bi-arrow-left-short fs-2"></i>
                    </a>
                </div>
            </div>

            {{ Form::open(['route' => 'front.checkout.shipping.store', 'method' => 'POST', 'id' => 'shipping_form']) }}

            <div class="row gy-4">
                <div class="col-lg-9">

                    <div class="content-box">
                        @if($selectedAddress)
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-geo-alt fs-3 text-secondary mt-1"></i>
                                    <div class="d-grid gap-2 ms-3">
                                        <span class="text-muted font-14">آدرس تحویل سفارش</span>
                                        <strong class="font-15 lh-lg" id="selected-address-text">
                                            {{$selectedAddress->province->name}}، {{$selectedAddress->city->name}}، {{$selectedAddress->address}}
                                        </strong>
                                        <div class="d-flex align-items-center text-muted font-13 mt-1" id="selected-address-receiver">
                                            <i class="bi bi-person me-1"></i>
                                            {{$selectedAddress->receiver_name}}
                                            <span class="mx-2">|</span>
                                            <i class="bi bi-telephone me-1"></i>
                                            {{$selectedAddress->receiver_mobile}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="text-muted mb-0">هنوز آدرسی ثبت نکرده‌اید.</p>
                        @endif

                        <input type="hidden" name="address_id" id="address_id_input" value="{{$selectedAddress->id ?? ''}}">

                        <div class="text-end border-top pt-3 mt-3">
                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#addressModal" class="main-color-two-color fw-bold text-decoration-none font-14">
                                تغییر یا ویرایش آدرس
                                <i class="bi bi-chevron-left ms-1 font-12"></i>
                            </a>
                        </div>
                    </div>

                    <div class="content-box mt-4">
                        <div class="d-flex align-items-center border-bottom pb-3">
                            <i class="bi bi-box-seam fs-2 text-primary"></i>
                            <div class="d-grid gap-1 ms-3">
                                <strong class="font-16">
                                    مرسوله شما
                                    <span class="badge text-dark bs-bg-gray-200 ms-2 fw-normal rounded-pill px-3 py-2">{{$items->sum('qty')}} کالا</span>
                                </strong>
                                <span class="text-muted font-13">ارسال از انبار مرکزی هاپو لند</span>
                            </div>
                        </div>

                        <div class="my-4">
                            <div class="row gy-3">
                                @foreach($items as $item)
                                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-4 col-6">
                                        <div class="border rounded-3 p-2 text-center h-100 position-relative">
                                            <span class="badge main-color-one-bg position-absolute top-0 start-0 m-2 rounded-circle">{{$item->qty}}</span>
                                            @if($item->product->photo && is_file($item->product->photo->path))
                                                <img src="{{url($item->product->photo->path)}}" class="img-fluid rounded-2 mb-2" alt="{{$item->product->title}}">
                                            @endif
                                            <div class="font-12 text-muted text-overflow-1">{{$item->product->title}}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-1" id="time-slot-section">
                            @include('front.checkout.partials.time-slots', ['slots' => $timeSlots])
                        </div>
                    </div>

                </div>

                <div class="col-lg-3">
                    <div class="position-sticky top-0">

                        <div class="content-box mb-4">
                            <h6 class="fw-900 font-16 mb-4 title-line-bottom">انتخاب روش ارسال</h6>
                            <div class="d-grid gap-3">
                                @foreach($shippingMethods as $method)
                                    <label class="border border-ui p-3 rounded-3 d-flex align-items-center pointer shipping-method-option" data-id="{{$method->id}}" data-cost="{{$method->cost}}">
                                        <input type="radio" name="shipping_method_id" class="form-check-input me-3 mt-0 wh-20"
                                               value="{{$method->id}}" {{$loop->first ? 'checked' : ''}} required>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold font-14">{{$method->title}}</span>
                                            @if($method->delivery_days_min || $method->delivery_days_max)
                                                <span class="text-muted font-12 mt-1">تحویل {{$method->delivery_days_min}} تا {{$method->delivery_days_max}} روز کاری</span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="content-box">
                            <div class="factor">
                                <div class="d-flex factor-item mb-3 align-items-center justify-content-between">
                                    <span class="fw-normal text-muted mb-0 font-14">مبلغ کالاها ({{$items->sum('qty')}} کالا)</span>
                                    <span class="mb-0 font-15 fw-bold">{{number_format($subtotal)}} تومان</span>
                                </div>

                                <div class="d-flex factor-item mb-3 align-items-center justify-content-between">
                                    <span class="fw-normal text-muted mb-0 font-14">هزینه ارسال</span>
                                    <span class="mb-0 font-15 fw-bold text-dark" id="shipping-cost-text">
                                        {{number_format(($selectedShippingMethod->cost ?? 0))}} تومان
                                    </span>
                                </div>

                                <div class="d-flex factor-item mb-3 mt-4 pt-3 border-top align-items-center justify-content-between">
                                    <strong class="fw-900 mb-0 font-15">مبلغ قابل پرداخت</strong>
                                    <strong class="mb-0 font-18 fw-900 main-color-one-color" id="final-total-text">
                                        {{number_format($subtotal + ($selectedShippingMethod->cost ?? 0))}} تومان
                                    </strong>
                                </div>

                                <div class="action mt-4">
                                    <button type="submit" class="btn main-color-two-bg text-white py-3 rounded-3 d-block w-100 fw-bold font-15 shadow-sm border-0">
                                        تایید و انتخاب روش پرداخت
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            {{ Form::close() }}

        </div>
    </section>

    <div class="modal fade" id="addressModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">انتخاب آدرس تحویل</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @forelse($addresses as $address)
                        <label class="border rounded-3 p-3 d-flex align-items-center pointer mb-2">
                            <input type="radio" name="address_modal_radio" class="form-check-input me-3 mt-0"
                                   value="{{$address->id}}"
                                   data-text="{{$address->province->name}}، {{$address->city->name}}، {{$address->address}}"
                                   data-name="{{$address->receiver_name}}"
                                   data-mobile="{{$address->receiver_mobile}}"
                                {{ (isset($selectedAddress) && $selectedAddress->id == $address->id) ? 'checked' : '' }}>
                            <span>
                    <strong class="d-block font-14">{{$address->receiver_name}} — {{$address->receiver_mobile}}</strong>
                    <small class="text-muted">{{$address->province->name}}، {{$address->city->name}}، {{$address->address}}</small>
                </span>
                        </label>
                    @empty
                        <p class="text-muted mb-0">آدرسی ثبت نشده.</p>
                    @endforelse

                    <a href="{{route('admin.address.create')}}" class="btn btn-outline-primary btn-sm mt-3">
                        <i class="bi bi-plus"></i> افزودن آدرس جدید
                    </a>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn main-color-one-bg text-white" id="confirm-address-btn" data-bs-dismiss="modal">تایید</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $('#confirm-address-btn').on('click', function(){

            let selected = $('input[name="address_modal_radio"]:checked');

            if(selected.length === 0) return;

            $('#address_id_input').val(selected.val());
            $('#selected-address-text').text(selected.data('text'));
            $('#selected-address-receiver').html(
                '<i class="bi bi-person me-1"></i> ' + selected.data('name') +
                ' <span class="mx-2">|</span> <i class="bi bi-telephone me-1"></i> ' + selected.data('mobile')
            );
        });

        $(document).on('change', 'input[name="shipping_method_id"]', function(){

            let methodId = $(this).val();
            let cost = $(this).closest('.shipping-method-option').data('cost');
            let subtotal = {{ $subtotal }};

            $('#shipping-cost-text').text(cost.toLocaleString('fa-IR') + ' تومان');
            $('#final-total-text').text((subtotal + cost).toLocaleString('fa-IR') + ' تومان');

            $.ajax({
                url: "{{ url('checkout/time-slots') }}/" + methodId,
                type: "GET",
                success: function(res){
                    $('#time-slot-section').html(res);
                }
            });
        });

        $('#shipping_form').on('submit', function(e){
            if(!$('#address_id_input').val()){
                e.preventDefault();
                Toast.fire({ icon: 'error', title: 'لطفا آدرس تحویل را انتخاب کنید' });
            }
        });

    </script>
@endpush
