@extends(is_admin_panel() ? 'admin.layouts.app' : 'front.layouts.front')

@section('content')
    <div class="row mt-5">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header border-0">
                    <h4>سفارش {{ $order->code }} — <span class="badge bg-primary">{{ $order->statusLabel() }}</span></h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>محصول</th>
                            <th>تنوع</th>
                            <th>تعداد</th>
                            <th>قیمت واحد</th>
                            <th>جمع</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->title_snapshot }}</td>
                                <td>{{ $item->variant_value_snapshot }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>{{ number_format($item->price) }}</td>
                                <td>{{ number_format($item->lineTotal()) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <div class="text-left mt-3">
                        <p>هزینه ارسال ({{ $order->shipping_title_snapshot }}): {{ number_format($order->shipping_cost) }} تومان</p>
                        <h5>مبلغ کل: {{ number_format($order->total) }} تومان</h5>
                    </div>
                </div>
            </div>

            @if($order->address_snapshot)
                <div class="card mt-3">
                    <div class="card-header border-0"><h5>آدرس تحویل</h5></div>
                    <div class="card-body">
                        <p>{{ $order->address_snapshot['receiver_name'] }} — {{ $order->address_snapshot['receiver_mobile'] }}</p>
                        <p>{{ $order->address_snapshot['province_title'] }}، {{ $order->address_snapshot['city_title'] }}</p>
                        <p>{{ $order->address_snapshot['address'] }} — پلاک {{ $order->address_snapshot['plaque'] }}</p>
                    </div>
                </div>
            @endif
        </div>

        @can('order_edit')
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-header border-0"><h5>مدیریت وضعیت (ادمین)</h5></div>
                    <div class="card-body">
                        <form method="POST" action="{{ panel_route('order.status', $order->id) }}">
                            @csrf
                            <div class="form-group mb-3">
                                <label>وضعیت</label>
                                <select name="status" class="form-control select2-show-search">
                                    <option value="processing" {{ $order->status=='processing'?'selected':'' }}>در حال پردازش</option>
                                    <option value="shipped" {{ $order->status=='shipped'?'selected':'' }}>ارسال شده</option>
                                    <option value="delivered" {{ $order->status=='delivered'?'selected':'' }}>تحویل شده</option>
                                    <option value="canceled" {{ $order->status=='canceled'?'selected':'' }}>لغو سفارش</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label>کد رهگیری مرسوله</label>
                                <input type="text" name="tracking_code" class="form-control" value="{{ $order->tracking_code }}">
                            </div>
                            <button class="btn btn-primary" onclick="return confirm('مطمئن هستید؟')">ثبت</button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
