@extends('admin.layouts.app',['tbl'=>true])
@section('content')

    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}
                        <a href="{{route('admin.shipping-method.time-slot.create',$shippingMethod->id)}}" class="btn btn-primary float-left">افزودن بازه</a>
                        <a href="{{route('admin.shipping-method.index')}}" class="btn btn-light float-left me-2">بازگشت</a>
                    </h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-vcenter table-bordered border-bottom table-responsive-custom" id="tbl_1">
                            <thead>
                            <tr>
                                <th>ردیف</th>
                                <th>تاریخ</th>
                                <th>بازه ساعتی</th>
                                <th>هزینه اضافه</th>
                                <th>ظرفیت</th>
                                <th>وضعیت</th>
                                <th>عملیات</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $key=>$item)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>{{verta($item->date)->format('l d F Y')}}</td>
                                    <td>{{substr($item->start_time,0,5)}} تا {{substr($item->end_time,0,5)}}</td>
                                    <td>{{number_format($item->extra_cost)}} تومان</td>
                                    <td>{{$item->capacity ?? 'نامحدود'}}</td>
                                    <td>
                                        <span class="{{$item->status=='active'?'text-success':'text-danger'}}">
                                            {{$item->status=='active'?'فعال':'غیرفعال'}}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{route('admin.shipping-method.time-slot.edit',[$shippingMethod->id,$item->id])}}" class="action-btns1">
                                            <i class="feather feather-edit-2 text-success"></i>
                                        </a>
                                        {!! Form::open(['method' => 'DELETE', 'route' => ['admin.shipping-method.time-slot.destroy', $shippingMethod->id, $item->id] ]) !!}
                                        <button class="action-btns1" onclick="return confirm('برای حذف مطمئن هستید؟')">
                                            <i class="feather feather-trash-2 text-danger"></i>
                                        </button>
                                        {!! Form::close() !!}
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
