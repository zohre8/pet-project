@extends('admin.layouts.app',['tbl'=>true])
@section('content')

    <div class="row mt-5">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header border-0">
                    <h4>{{$title}} — {{$card->code}}</h4>
                </div>
                <div class="card-body">

                    <div class="alert alert-info">
                        موجودی فعلی: <strong>{{number_format($card->balance)}} تومان</strong> از
                        <strong>{{number_format($card->initial_amount)}} تومان</strong>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-vcenter table-bordered">
                            <thead>
                            <tr>
                                <th>کد سفارش</th>
                                <th>مبلغ مصرف‌شده</th>
                                <th>تاریخ</th>
                                <th>وضعیت سفارش</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>{{$order->code}}</td>
                                    <td>{{number_format($order->gift_card_amount)}} تومان</td>
                                    <td>{{verta($order->created_at)->format('Y/m/d')}}</td>
                                    <td>{{$order->statusLabel()}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
