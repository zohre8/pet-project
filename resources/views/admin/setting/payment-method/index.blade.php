@extends('admin.layouts.app',['tbl'=>true])
@section('content')

    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}
                        @can('payment_method_create')
                            <a href="{{route('admin.payment-method.create')}}" class="btn btn-primary float-left">افزودن</a>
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
                                <th>کلید درگاه</th>
                                <th>وضعیت</th>
                                @canany(['payment_method_edit','payment_method_delete'])
                                    <th>عملیات</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $key=>$item)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>{{$item->title}}</td>
                                    <td><span class="badge bg-secondary">{{$item->key}}</span></td>
                                    <td>
                                        @if($item->status=='active')
                                            <span class="text-success ml-1">فعال</span>
                                            <a href="{{route('admin.payment-method.status',[$item->id,'status','pending'])}}">
                                                <i class="fa fa-close text-danger"></i>
                                            </a>
                                        @else
                                            <span class="text-danger ml-1">مسدود</span>
                                            <a href="{{route('admin.payment-method.status',[$item->id,'status','active'])}}">
                                                <i class="fa fa-check text-success"></i>
                                            </a>
                                        @endif
                                    </td>
                                    @canany(['payment_method_edit','payment_method_delete'])
                                        <td>
                                            @can('payment_method_edit')
                                                <a href="{{route('admin.payment-method.edit',$item->id)}}" class="action-btns1">
                                                    <i class="feather feather-edit-2 text-success" data-toggle="tooltip" title="ویرایش"></i>
                                                </a>
                                            @endcan
                                            @can('payment_method_delete')
                                                {!! Form::open(['method' => 'DELETE', 'route' => ['admin.payment-method.destroy', $item->id] ]) !!}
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
