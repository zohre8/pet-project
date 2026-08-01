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
</style>
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}
                        @can('product_create')
                        <a href="{{route('admin.attribut.create')}}" class="btn btn-primary float-left">افزودن</a>
                        @endcan
                    </h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table  table-vcenter text-nowrap table-bordered border-bottom" id="tbl_1">
                            <thead>
                            <tr>
                                <th class="border-bottom-0">ردیف</th>
                                <th class="border-bottom-0">نام ویژگی</th>

                                <th class="border-bottom-0">وضعیت</th>
                                {{-- <th class="border-bottom-0">تنوع محصول</th> --}}
                                <th class="border-bottom-0">نمایش در فیلتر</th>
                                @can('product_feature_sort')
                                <th class="border-bottom-0">ترتیب</th>
                                 @endcan
                                @canany(['product_feature_categories_item_list','product_feature_delete'])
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
                                          @if($item->status=='active')
                                                <span class="text-success ml-1">{{'فعال'}}</span>
                                                <a href="{{route('admin.attribut.status',[$item->id,'status','pending'])}}">
                                                    <i class="fa fa-close text-danger"></i>
                                                </a>
                                            @else
                                                <span class="text-danger ml-1">{{'مسدود'}}</span>
                                                <a href="{{route('admin.attribut.status',[$item->id,'status','active'])}}">
                                                    <i class="fa fa-check text-success"></i>
                                                </a>
                                            @endif
                                    </td>
                                    {{-- <td>
                                         @if($item->use_in_variant=='yes')
                                                <span class="text-success ml-1">بله</span>
                                                <a href="{{route('admin.attribut.variant.status',[$item->id,'use_in_variant','no'])}}">
                                                    <i class="fa fa-close text-danger"></i>
                                                </a>
                                            @else
                                                <span class="text-danger ml-1">خبر</span>
                                                <a href="{{route('admin.attribut.variant.status',[$item->id,'use_in_variant','yes'])}}">
                                                    <i class="fa fa-check text-success"></i>
                                                </a>
                                            @endif
                                    </td> --}}
                                    <td>
                                         @if($item->show_in_filter=='yes')
                                                <span class="text-success ml-1">بله</span>
                                                <a href="
                                                {{route('admin.attribut.filter.status',
                                                [$item->id, 'show_in_filter','no'])}}"
                                                >
                                                    <i class="fa fa-close text-danger"></i>
                                                </a>
                                            @else
                                                <span class="text-danger ml-1">خیر</span>
                                                <a href="
                                                {{route('admin.attribut.filter.status',
                                                [$item->id, 'show_in_filter','yes'])}}"
                                                >
                                                    <i class="fa fa-check text-success"></i>
                                                </a>
                                            @endif
                                    </td>
                                       @can('product_feature_sort')
                                      <td>
                                            {!! Form::open(['method' => 'POST', 'route' => ['admin.attribut.sort', $item->id] ]) !!}
                                            <input type="number" name="sort" class="form-control w-60px" value="{{$item->sort}}" onchange="return this.form.submit()">
                                            {!! Form::close() !!}
                                        </td>
                                    @endcan
                                   @canany(['product_feature_categories_item_list','product_feature_delete','product_feature_edit'])
                                        <td>
                                            <div class="d-flex">
                                                @can('product_feature_categories_item_list')
                                                    <a href="{{route('admin.attribut.item.index',$item->id)}}"
                                                       class="action-btns1 position-relative">
                                                        <i class="feather feather-share-2  text-info"
                                                           data-toggle="tooltip" data-placement="top"
                                                           title="{{'آبتم ویژگی ها'}}"></i>
                                                        <span class="badge badge-danger count_badge">{{$item->features_count}}</span>
                                                    </a>
                                                @endcan
                                                @can('product_feature_edit')
                                                    <a href="{{route('admin.attribut.edit',$item->id)}}"
                                                       class="action-btns1">
                                                        <i class="feather feather-edit-2  text-success"
                                                           data-toggle="tooltip" data-placement="top"
                                                           title="ویرایش"></i>
                                                    </a>
                                                @endcan
                                                    @can('product_feature_delete')
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['admin.attribut.destroy', $item->id] ]) !!}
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
