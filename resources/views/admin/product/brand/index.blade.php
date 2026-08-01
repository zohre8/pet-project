@extends('admin.layouts.app',['tbl'=>true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}
                        @can('brand_create')
                        <a href="{{route('admin.product-brand.create')}}" class="btn btn-primary float-left">افزودن</a>
                        @endcan
                    </h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table  table-vcenter text-nowrap table-bordered border-bottom" id="tbl_1">
                            <thead>
                            <tr>
                                <th class="border-bottom-0">ردیف</th>
                                <th class="border-bottom-0">عنوان</th>
                                @can('brand_status')
                                    <th class="border-bottom-0"> وضعیت</th>
                                @endcan
                                @can('brand_sort')
                                    <th class="border-bottom-0">ترتیب</th>
                                @endcan
                                @canany(['brand_edit','brand_delete'])
                                <th class="border-bottom-0">عملیات</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $key=>$item)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>
                                       {{$item->title}}
                                    </td>
                                    <td>
                                        @can('brand_status')
                                          @if($item->status=='active')
                                                <span class="text-success ml-1">فعال</span>
                                                <a href="{{route('admin.brand.status',[$item->id,'status','pending'])}}">
                                                    <i class="fa fa-close text-danger"></i>
                                                </a>
                                            @else
                                                <span class="text-danger ml-1">مسدود</span>
                                                <a href="{{route('admin.brand.status',[$item->id,'status','active'])}}">
                                                    <i class="fa fa-check text-success"></i>
                                                </a>
                                            @endif
                                        @endcan
                                    </td>
                                    @can('brand_sort')
                                        <td>
                                            {!! Form::open(['method' => 'POST', 'route' => ['admin.brand.sort', $item->id] ]) !!}
                                            <input type="number" name="sort" class="form-control w-60px" value="{{$item->sort}}" onchange="return this.form.submit()">
                                            {!! Form::close() !!}
                                        </td>
                                    @endcan
                                    @canany(['brand_edit','brand_delete'])
                                        <td>
                                            <div class="d-flex">
                                                @can('brand_edit')
                                                    <a href="{{route('admin.product-brand.edit',$item->id)}}"
                                                       class="action-btns1">
                                                        <i class="feather feather-edit-2  text-success"
                                                           data-toggle="tooltip" data-placement="top"
                                                           title="ویرایش"></i>
                                                    </a>
                                                @endcan
                                                    @can('brand_delete')
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['admin.product-brand.destroy', $item->id] ]) !!}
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
