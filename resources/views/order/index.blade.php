@extends(is_admin_panel() ? 'admin.layouts.app' : 'front.layouts.front', ['tbl' => true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header border-0">
                    <h4>{{ $title }}</h4>
                </div>

                @can('order_filter')
                    <div class="card-body border-bottom">
                        <form method="GET">
                            @if(request('view'))
                                <input type="hidden" name="view" value="{{request('view')}}">
                            @endif
                            <div class="row">
                                <div class="col-5">
                                    <select name="shipping_method_id" class="form-control  select2-show-search" style="max-width:220px" onchange="this.form.submit()">
                                        <option value="">همه روش‌های ارسال</option>
                                        @foreach($shippingMethods as $method)
                                            <option value="{{ $method->id }}" {{ request('shipping_method_id') == $method->id ? 'selected' : '' }}>
                                                {{ $method->title }} ({{ $method->orders_count }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-5">
                                    <select name="status" class="form-control col-6 select2-show-search" style="max-width:220px" onchange="this.form.submit()">
                                        <option value="">همه وضعیت‌ها</option>
                                        @foreach(['pending_payment','processing','preparing','shipped','delivered','canceled','refunded_from_bank','expired'] as $status)
                                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                                {{ (new \App\Models\Order(['status'=>$status]))->statusLabel() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-2">
                                    @if(request()->hasAny(['shipping_method_id', 'status', 'view']))
                                        <a href="{{ panel_route('order.index') }}" class="btn btn-outline-danger btn-sm">
                                            <i class="feather feather-x-circle"></i> حذف فیلترها
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                @endcan

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-vcenter table-bordered" id="tbl_1">
                            <thead>
                            <tr>
                                <th>کد سفارش</th>
                                @can('order_filter')
                                    <th>خریدار</th>
                                @endcan
                                <th>روش ارسال</th>
                                <th>روش پرداخت</th>
                                <th>مبلغ کل</th>
                                <th>وضعیت</th>
                                <th>تاریخ</th>
                                <th>عملیات</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $item)
                                <tr>
                                    <td>{{ $item->code }}</td>
                                    @can('order_filter')
                                        <td>{{ $item->user->name ?? '-' }}</td>
                                    @endcan
                                    <td>{{ $item->shipping_title_snapshot ?? '-' }}</td>
                                    <td>
                                        @php
                                            $sourceLabel = match($item->payment_source) {
                                                'wallet' => 'کیف پول',
                                                'cod' => 'پرداخت درب منزل',
                                                'gateway' => 'درگاه آنلاین',
                                                default => '-',
                                            };
                                        @endphp
                                        {{$sourceLabel}}
                                    </td>
                                    <td>{{ number_format($item->total) }} تومان</td>
                                    <td><span class="badge bg-primary">{{ $item->statusLabel() }}</span></td>
                                    <td>{{ verta($item->created_at)->format('d F Y') }}</td>
                                    <td>
                                        @if($item->status == 'pending_payment' && $item->user_id == auth()->id())
                                            <a href="{{route('front.payment.retry',$item->id)}}" class="btn btn-sm btn-success">
                                                <i class="feather feather-credit-card"></i> پرداخت
                                            </a>
                                        @endif
                                        <a href="{{ panel_route('order.show', $item->id) }}" class="action-btns1">
                                            <i class="feather feather-eye text-info"></i>
                                        </a>
                                    </td>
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
