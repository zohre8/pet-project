@extends('admin.layouts.app',['tbl'=>true])

@section('content')
   <style>
    .count_badge {
    position: absolute;
    top: -8px;
    right: -8px;
    font-size: 11px;
    min-width: 18px;
    height: 18px;
    line-height: 18px;
    padding: 0;
    border-radius: 50%;
}
.category-list {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    max-width: 180px;
}

.category-list div {
    white-space: nowrap;
}
.action-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    max-width: 220px;
}

.action-list a,
.action-list form {
    flex: 0 0 auto;
}
</style>
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}
                        @can('service_product_create')
                            <a href="{{route('admin.product-service.create')}}" class="btn btn-primary float-left">افزودن</a>
                        @endcan
                    </h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table  table-vcenter text-wrap table-bordered border-bottom" id="tbl_1">
                            <thead>
                            <tr>
                                <th class="border-bottom-0">#</th>
                                <th class="border-bottom-0">عنوان</th>
                                <th class="border-bottom-0">وضعیت</th>
                                @canany(['service_product_edit','service_product_delete'])
                                    <th class="border-bottom-0">عملیات</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $key=>$item)
                                <tr>
                                    <td dir="ltr">{{$key+1 < 10 ? "0".$key+1 : $key+1}}</td>

                                    <td>
                                           {{ read_lang($item, 'title', lang_admin()) }}

                                        @if($item->type != 'none')
                                            <br/>
                                            <span class="badge badge-info">{{$item->type()}}</span>
                                        @endif
                                    </td>
                                    <td>

                                          @if($item->status=='active')
                                                <span class="text-success ml-1">فعال</span>
                                                <a href="{{route('admin.product.service.status',[$item->id,'status','pending'])}}">
                                                    <i class="fa fa-close text-danger"></i>
                                                </a>
                                            @else
                                                <span class="text-danger ml-1">مسدود</span>
                                                <a href="{{route('admin.product.service.status',[$item->id,'status','active'])}}">
                                                    <i class="fa fa-check text-success"></i>
                                                </a>
                                            @endif

                                    </td>


                                    @canany(['service_product_edit','service_product_delete'])
                                        <td>
                                            <div class="d-flex">
                                                @if($item->type == 'month')

                                                    <a href="{{route('admin.service.item',$item->id)}}"
                                                    class="action-btns1 position-relative">

                                                        <i class="feather feather-share-2 text-info"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="ویژگی ها"></i>

                                                        <span class="badge badge-danger position-absolute count_badge" >
                                                            {{$item->service_items_count }}
                                                        </span>

                                                    </a>

                                                @endif

                                                @can('service_product_edit')
                                                    <a href="{{route('admin.product-service.edit',$item->id)}}"
                                                       class="action-btns1">
                                                        <i class="feather feather-edit-2  text-success"
                                                           data-toggle="tooltip" data-placement="top"
                                                           title="ویرایش"></i>
                                                    </a>
                                                @endcan
                                                @can('service_product_delete')
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['admin.product-service.destroy', $item->id] ]) !!}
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
