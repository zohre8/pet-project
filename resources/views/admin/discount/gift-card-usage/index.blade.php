@extends('admin.layouts.app',['tbl'=>true])
@section('content')

    <div class="row mt-5">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header border-0">
                    <h4>{{$title}}</h4>
                </div>
                <div class="card-body">

                    @if($items->isEmpty())
                        <p class="text-muted text-center py-5">شما تاکنون از هیچ کارت هدیه‌ای استفاده نکرده‌اید.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-vcenter table-bordered" id="tbl_1">
                                <thead>
                                <tr>
                                    <th>کد کارت هدیه</th>
                                    <th>مجموع مصرف شما</th>
                                    <th>تعداد سفارش</th>
                                    <th>موجودی فعلی کارت</th>
                                    <th>وضعیت</th>
                                    <th>عملیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{$item->code}}</span></td>
                                        <td>{{number_format($item->user_spent)}} تومان</td>
                                        <td>{{$item->usage_count}}</td>
                                        <td>
                                            <strong class="{{$item->current_balance > 0 ? 'text-success' : 'text-danger'}}">
                                                {{number_format($item->current_balance)}} تومان
                                            </strong>
                                        </td>
                                        <td>{{$item->status == 'active' ? 'فعال' : 'غیرفعال'}}</td>
                                        <td>
                                            <a href="{{route('admin.gift-card-usage.show',$item->code)}}" class="action-btns1">
                                                <i class="feather feather-eye text-info"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection
