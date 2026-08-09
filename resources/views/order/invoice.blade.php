<!doctype html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="utf-8">
    <title>فاکتور سفارش {{$order->code}}</title>
    <style>
        body { font-family: Tahoma, sans-serif; padding: 30px; color: #222; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: right; font-size: 13px; }
        th { background: #f5f5f5; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #333; padding-bottom: 15px; }
        .totals { margin-top: 20px; width: 300px; margin-right: auto; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="header">
    <h2>فاکتور فروش هاپو لند</h2>
    <div>
        <strong>شماره سفارش:</strong> {{$order->code}}<br>
        <strong>تاریخ:</strong> {{verta($order->created_at)->format('Y/m/d')}}
    </div>
</div>

<p><strong>خریدار:</strong> {{$order->address_snapshot['receiver_name'] ?? $order->user->name}} — {{$order->address_snapshot['receiver_mobile'] ?? ''}}</p>
<p><strong>آدرس تحویل:</strong> {{$order->address_snapshot['province_title'] ?? ''}}، {{$order->address_snapshot['city_title'] ?? ''}}، {{$order->address_snapshot['address'] ?? ''}}</p>

<table>
    <thead>
    <tr>
        <th>ردیف</th>
        <th>محصول</th>
        <th>تنوع</th>
        <th>تعداد</th>
        <th>قیمت واحد (تومان)</th>
        <th>جمع (تومان)</th>
    </tr>
    </thead>
    <tbody>
    @foreach($order->items as $key => $item)
        <tr>
            <td>{{$key+1}}</td>
            <td>{{$item->title_snapshot}}</td>
            <td>{{$item->variant_value_snapshot}}</td>
            <td>{{$item->qty}}</td>
            <td>{{number_format($item->price)}}</td>
            <td>{{number_format($item->lineTotal())}}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<table class="totals">
    <tr><th>جمع کالاها</th><td>{{number_format($order->subtotal)}} تومان</td></tr>
    <tr><th>هزینه ارسال ({{$order->shipping_title_snapshot}})</th><td>{{number_format($order->shipping_cost)}} تومان</td></tr>
    @if($order->discount_amount > 0)
        <tr><th>تخفیف ({{$order->coupon_code}})</th><td>- {{number_format($order->discount_amount)}} تومان</td></tr>
    @endif
    @if($order->gift_card_amount > 0)
        <tr><th>کارت هدیه ({{$order->gift_card_code}})</th><td>- {{number_format($order->gift_card_amount)}} تومان</td></tr>
    @endif
    <tr><th>مبلغ نهایی</th><td><strong>{{number_format($order->total)}} تومان</strong></td></tr>
    <tr><th>روش پرداخت</th><td>
            @php
                $sourceLabel = match($order->payment_source) {
                    'wallet' => 'کیف پول', 'cod' => 'پرداخت درب منزل', 'gateway' => 'درگاه آنلاین', default => '-',
                };
            @endphp
            {{$sourceLabel}}
        </td></tr>
</table>

<button class="no-print" onclick="window.print()" style="margin-top:20px;">چاپ فاکتور</button>

</body>
</html>
