@extends('admin.layouts.app',['tbl'=>true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}
                        @can('coupon_create')
                        <a href="{{route('admin.discount.create')}}" class="btn btn-primary float-left">افزودن</a>
                        @endcan
                    </h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table  table-vcenter text-wrap table-bordered border-bottom" id="tbl_1">
                            <thead>
                            <tr>
                                <th class="border-bottom-0">#</th>
                                <th class="border-bottom-0">کد</th>
                                <th class="border-bottom-0">عنوان</th>
                                <th class="border-bottom-0">درصد تخفیف</th>
                                <th class="border-bottom-0">محدودیت تعداد</th>
                                <th class="border-bottom-0">تعداد استفاده شده</th>
                                <th class="border-bottom-0">تاریخ انقضا</th>
                                <th class="border-bottom-0">وضعیت</th>
                                @canany(['product_discount_edit','product_discount_delete'])
                                    <th class="border-bottom-0">عملیات</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $key=>$item)
                                <tr>
                                    <td dir="ltr">{{$key+1 < 10 ? "0".$key+1 : $key+1}}</td>

                                    <td>
                                       {{$item->code }}
                                    </td>
                                    <td>
                                       {{$item->title}}
                                    </td>
                                    <td>
                                        {{$item->amount}}
                                    </td>
                                    <td>
                                        {{$item->limit_user}}
                                    </td>
                                    <td>
                                         {{$item->quantity}}
                                    </td>

                                     <td>
                                        {{ $item->expireDate() }}
                                    </td>
                                    <td>
                                          @if($item->status=='active')
                                                <span class="text-success ml-1">فعال</span>
                                                <a href="{{route('admin.discount.status',[$item->id,'status','pending'])}}">
                                                    <i class="fa fa-close text-danger"></i>
                                                </a>
                                            @else
                                                <span class="text-danger ml-1">مسدود</span>
                                                <a href="{{route('admin.discount.status',[$item->id,'status','active'])}}">
                                                    <i class="fa fa-check text-success"></i>
                                                </a>
                                            @endif
                                    </td>


                                    @canany(['coupon_edit','coupon_delete'])
                                        <td>
                                            <div class="d-flex">
                                                @can('coupon_edit')
                                                    <a href="{{route('admin.discount.edit',$item->id)}}"
                                                       class="action-btns1">
                                                        <i class="feather feather-edit-2  text-success"
                                                           data-toggle="tooltip" data-placement="top"
                                                           title="ویرایش"></i>
                                                    </a>
                                                @endcan
                                                @can('coupon_delete')
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['admin.discount.destroy', $item->id] ]) !!}
                                                    <button class="action-btns1" data-toggle="tooltip"
                                                            data-placement="top" title="حذف"
                                                            onclick="return confirm('برای حذف مطمئن هستید؟')">
                                                        <i class="feather feather-trash-2 text-danger"></i>
                                                    </button>
                                                    {!! Form::close() !!}
                                                @endcan
                                            </div>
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
