@extends('admin.layouts.app',['tbl'=>true])
@section('content')

    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}
                        @can('gift_card_create')
                            <a href="{{route('admin.gift-card.create')}}" class="btn btn-primary float-left">افزودن</a>
                        @endcan
                    </h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-vcenter table-bordered border-bottom table-responsive-custom" id="tbl_1">
                            <thead>
                            <tr>
                                <th>ردیف</th>
                                <th>کد</th>
                                <th>مبلغ اولیه</th>
                                <th>موجودی فعلی</th>
                                <th>انقضا</th>
                                <th>وضعیت</th>
                                @canany(['gift_card_edit','gift_card_delete'])
                                    <th>عملیات</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $key=>$item)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td><span class="badge bg-secondary">{{$item->code}}</span></td>
                                    <td>{{number_format($item->initial_amount)}} تومان</td>
                                    <td>
                                        <strong class="{{$item->balance > 0 ? 'text-success' : 'text-danger'}}">
                                            {{number_format($item->balance)}} تومان
                                        </strong>
                                    </td>
                                    <td>{{$item->expires_at ? verta($item->expires_at)->format('Y/m/d') : 'نامحدود'}}</td>
                                    <td>
                                        @if($item->status=='active')
                                            <span class="text-success ml-1">فعال</span>
                                            <a href="{{route('admin.gift-card.status',[$item->id,'status','pending'])}}">
                                                <i class="fa fa-close text-danger"></i>
                                            </a>
                                        @else
                                            <span class="text-danger ml-1">غیرفعال</span>
                                            <a href="{{route('admin.gift-card.status',[$item->id,'status','active'])}}">
                                                <i class="fa fa-check text-success"></i>
                                            </a>
                                        @endif
                                    </td>
                                    @canany(['gift_card_edit','gift_card_delete'])
                                        <td>
                                            @can('gift_card_edit')
                                                <a href="{{route('admin.gift-card.edit',$item->id)}}" class="action-btns1">
                                                    <i class="feather feather-edit-2 text-success"></i>
                                                </a>
                                            @endcan
                                            @can('gift_card_delete')
                                                {!! Form::open(['method' => 'DELETE', 'route' => ['admin.gift-card.destroy', $item->id] ]) !!}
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
