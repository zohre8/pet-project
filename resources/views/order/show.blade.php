@extends(is_admin_panel() ? 'admin.layouts.app' : 'front.layouts.front')

@section('content')
    <div class="row mt-5">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header border-0 d-flex align-items-center justify-content-between">
                    <h4>سفارش {{ $order->code }} — <span class="badge bg-primary">{{ $order->statusLabel() }}</span></h4>

                    @if($order->status == 'pending_payment' && $order->user_id == auth()->id())
                        <a href="{{route('front.payment.retry',$order->id)}}" class="btn btn-success">
                            <i class="feather feather-credit-card"></i> پرداخت کردن
                        </a>
                    @endif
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
            <div class="card mt-3">
                <div class="card-header border-0"><h5>اطلاعات مالی و پرداخت</h5></div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>روش پرداخت</th>
                            <td>
                                @php
                                    $sourceLabel = match($order->payment_source) {
                                        'wallet' => 'کیف پول',
                                        'cod' => 'پرداخت درب منزل',
                                        'gateway' => 'درگاه آنلاین (' . ($order->lastTransaction->gateway_key ?? '-') . ')',
                                        default => '-',
                                    };
                                @endphp
                                {{$sourceLabel}}
                            </td>
                        </tr>
                        <tr>
                            <th>مبلغ کل سفارش</th>
                            <td>{{number_format($order->subtotal + $order->shipping_cost)}} تومان</td>
                        </tr>
                        <tr>
                            <th>کد تخفیف استفاده‌شده</th>
                            <td>
                                @if($order->coupon_code)
                                    <span class="badge bg-success">{{$order->coupon_code}}</span>
                                    (- {{number_format($order->discount_amount)}} تومان)
                                @else
                                    استفاده نشده
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>کارت هدیه استفاده‌شده</th>
                            <td>
                                @if($order->gift_card_code)
                                    <span class="badge bg-warning text-dark">{{$order->gift_card_code}}</span>
                                    (- {{number_format($order->gift_card_amount)}} تومان)
                                @else
                                    استفاده نشده
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>مبلغ نهایی قابل پرداخت</th>
                            <td><strong>{{number_format($order->total)}} تومان</strong></td>
                        </tr>
                        <tr>
                            <th>مبلغ واقعی پرداخت‌شده</th>
                            <td>
                                <strong class="{{$order->paid_amount > 0 ? 'text-success' : 'text-danger'}}">
                                    {{number_format($order->paid_amount)}} تومان
                                </strong>
                                @if($order->payment_source == 'cod' && $order->status != 'delivered')
                                    <small class="text-muted d-block">(هنگام تحویل نقدی دریافت می‌شود)</small>
                                @endif
                            </td>
                        </tr>
                        @if($order->refunded_at)
                            <tr>
                                <th class="text-danger">بازگشت وجه</th>
                                <td>
                                    <span class="text-danger">در تاریخ {{verta($order->refunded_at)->format('Y/m/d H:i')}}</span>
                                    <p class="mb-0 font-13 text-muted">{{$order->refund_note}}</p>
                                </td>
                            </tr>
                        @endif
                    </table>

                    @can('order_edit')
                        @if($order->payment_source == 'gateway' && $order->status == 'canceled')
                            <form method="POST" action="{{route('admin.order.manual-refund',$order->id)}}" class="mt-3">
                                @csrf
                                <div class="form-group mb-2">
                                    <label>یادداشت بازگشت وجه دستی (بعد از واریز واقعی به کاربر ثبت کنید)</label>
                                    <textarea name="refund_note" class="form-control" required placeholder="مثلا: مبلغ 500,000 تومان به شماره کارت ... واریز شد"></textarea>
                                </div>
                                <button class="btn btn-outline-danger btn-sm">ثبت بازگشت وجه و تغییر وضعیت به «برگشت از بانک»</button>
                            </form>
                        @endif
                    @endcan

                    <a href="{{panel_route('order.invoice',$order->id)}}" target="_blank" class="btn btn-outline-secondary btn-sm mt-3">
                        <i class="feather feather-printer"></i> چاپ فاکتور
                    </a>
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
            @if(!auth()->user()->hasAnyRole(['developer','admin']) && $order->isCancelableByUser())
                <form method="POST" action="{{route('admin.order.cancel',$order->id)}}" class="mt-3">
                    @csrf
                    <button class="btn btn-outline-danger" onclick="return confirm('سفارش لغو شود؟ مبلغ پرداختی به کیف پول شما بازگردانده می‌شود.')">
                        لغو سفارش
                    </button>
                </form>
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
                                    <option value="preparing" {{ $order->status=='preparing'?'selected':'' }}>در حال آماده‌سازی</option>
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
