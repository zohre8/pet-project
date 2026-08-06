@extends('front.layouts.front')
@section('body')

    <section class="content mb-5 pb-xl-0 pb-5">
        <div class="container-fluid mt-5 pt-5">
            <div class="row mt-3 justify-content-center">
                <div class="col-lg-4">
                    <div class="alert-box ab-nsuccess">
                        <div class="title mt-3">
                            <h5 class="h5 fw-900">پرداخت ناموفق!</h5>
                        </div>
                        <div class="desc">
                            <div class="payment-status">
                                <div class="pay-table">
                                    <div class="pay-table-title">
                                        <h5 class="font-18">مشخصات تراکنش</h5>
                                    </div>
                                    <div class="pay-table-item">
                                        <h6 class="font-16">درگاه پرداختی</h6>
                                        <p class="mb-0">{{$order->lastTransaction->gateway_key ?? '-'}}</p>
                                    </div>
                                    <div class="pay-table-item">
                                        <h6 class="font-16">وضعیت</h6>
                                        <p class="mb-0 text-danger fw-bold">تراکنش ناموفق</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="action d-sm-block d-grid gap-2">
                            <a href="{{route('front.payment.retry',$order->id)}}" class="btn border-0 rounded-pill main-color-one-bg w-100 py-3 text-white">
                                پرداخت دوباره
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
