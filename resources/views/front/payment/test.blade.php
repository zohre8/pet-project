@extends('front.layouts.front')
@section('body')

    <section class="content mb-5 pb-xl-0 pb-5 mt-5 pt-5">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-4">
                    <div class="content-box text-center">
                        <h5 class="fw-900 mb-4">شبیه‌ساز درگاه پرداخت تستی</h5>
                        <p class="text-muted mb-4">مبلغ قابل پرداخت: {{number_format($order->total)}} تومان</p>

                        <form action="{{route('front.payment.callback', $order->id)}}" method="POST" class="d-grid gap-2">
                            @csrf
                            <input type="hidden" name="authority" value="{{$authority}}">
                            <button type="submit" name="result" value="success" class="btn btn-success py-3">پرداخت موفق (تست)</button>
                            <button type="submit" name="result" value="fail" class="btn btn-outline-danger py-3">پرداخت ناموفق (تست)</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
