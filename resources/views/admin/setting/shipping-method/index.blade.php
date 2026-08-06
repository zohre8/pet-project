@extends('admin.layouts.app',['tbl'=>true])
@section('content')

    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}
                        @can('shipping_method_create')
                            <a href="{{route('admin.shipping-method.create')}}" class="btn btn-primary float-left">افزودن</a>
                        @endcan
                    </h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-vcenter table-bordered border-bottom table-responsive-custom" id="tbl_1">
                            <thead>
                            <tr>
                                <th>ردیف</th>
                                <th>عنوان</th>
                                <th>کلید</th>
                                <th>هزینه پایه</th>
                                <th>زمان تحویل (روز)</th>
                                <th>وضعیت</th>
                                @canany(['shipping_method_edit','shipping_method_delete'])
                                    <th>عملیات</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $key=>$item)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>{{$item->title}}</td>
                                    <td>{{$item->key}}</td>
                                    <td>{{number_format($item->cost)}} تومان</td>
                                    <td>
                                        @if($item->delivery_days_min || $item->delivery_days_max)
                                            {{$item->delivery_days_min}} تا {{$item->delivery_days_max}} روز
                                        @else
                                            __
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->status=='active')
                                            <span class="text-success ml-1">فعال</span>
                                            <a href="{{route('admin.shipping-method.status',[$item->id,'status','pending'])}}">
                                                <i class="fa fa-close text-danger"></i>
                                            </a>
                                        @else
                                            <span class="text-danger ml-1">مسدود</span>
                                            <a href="{{route('admin.shipping-method.status',[$item->id,'status','active'])}}">
                                                <i class="fa fa-check text-success"></i>
                                            </a>
                                        @endif
                                    </td>
                                    @canany(['shipping_method_edit','shipping_method_delete'])
                                        <td>
                                            <a href="{{route('admin.shipping-method.time-slot.index',$item->id)}}" class="action-btns1">
                                                <i class="feather feather-clock text-info" data-toggle="tooltip" title="بازه‌های زمانی"></i>
                                            </a>
                                            @can('shipping_method_edit')
                                                <a href="{{route('admin.shipping-method.edit',$item->id)}}" class="action-btns1">
                                                    <i class="feather feather-edit-2 text-success" data-toggle="tooltip" title="ویرایش"></i>
                                                </a>
                                            @endcan
                                            @can('shipping_method_delete')
                                                {!! Form::open(['method' => 'DELETE', 'route' => ['admin.shipping-method.destroy', $item->id] ]) !!}
                                                <button class="action-btns1" onclick="return confirm('برای حذف مطمئن هستید؟')">
                                                    <i class="feather feather-trash-2 text-danger"></i>
                                                </button>
                                                {!! Form::close() !!}
                                            @endcan
                                        </td>
                                    @endcan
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
