@extends('front.layouts.front')
@section('body')

    <section class="content mb-5 pb-xl-0 pb-5">
        <div class="container-fluid mt-5 pt-5">
            <div class="row mt-3 justify-content-center">
                <div class="col-lg-4">
                    <div class="alert-box ab-success pyemy">
                        <div class="title mt-3">
                            <h5 class="h5 fw-900 main-color-two-color">پرداخت موفق! سفارش شما ثبت شد.</h5>
                        </div>
                        <div class="desc">
                            <div class="payment-status">
                                <div class="pay-table">
                                    <div class="pay-table-title">
                                        <h5 class="font-18">مشخصات پرداختی</h5>
                                    </div>
                                    <div class="pay-table-item">
                                        <h6 class="font-16">درگاه پرداختی</h6>
                                        <p class="mb-0">{{$order->lastTransaction->gateway_key ?? '-'}}</p>
                                    </div>
                                    <div class="pay-table-item">
                                        <h6 class="font-16">تاریخ</h6>
                                        <p class="mb-0">{{verta($order->paid_at)->format('Y/m/d')}}</p>
                                    </div>
                                    <div class="pay-table-item">
                                        <h6 class="font-16">کد پیگیری</h6>
                                        <p class="mb-0">{{$order->lastTransaction->ref_id ?? '-'}}</p>
                                    </div>
                                    <div class="pay-table-item">
                                        <h6 class="font-16">مقدار پرداختی</h6>
                                        <p class="mb-0 main-color-green-color">{{number_format($order->total)}} تومان</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="action d-sm-block d-grid gap-2">
                            <a href="{{route('front.index')}}" class="btn border-0 rounded-pill text-white main-color-two-bg">بازگشت به صفحه اصلی</a>
                            <a href="{{route('front.order.show',$order->id)}}" class="btn border-0 ms-2 rounded-pill main-color-one-bg">مشاهده سفارش</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
