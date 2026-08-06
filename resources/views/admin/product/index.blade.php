@extends('admin.layouts.app',['tbl'=>true])
@section('styles')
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
@endsection
@section('content')

    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}
                        @can('product_create')
                        <a href="{{route('admin.product.create')}}" class="btn btn-primary float-left">افزودن</a>
                        @endcan
                    </h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                       <table class="table table-vcenter table-bordered border-bottom table-responsive-custom" id="tbl_1">
                            <thead>
                            <tr>
                                <th >ردیف</th>
                                <th >کد محصول</th>
                                <th >عنوان</th>

                                <th >دسته بندی</th>
                                <th >برند</th>
                                <th >تصویر</th>
                                {{-- @can('service_product_create') --}}
                                <th >وضعیت</th>
                                {{-- @endcan --}}
                                @canany(['product_edit','product_delete'])
                                <th >عملیات</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $key=>$item)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td class="product-title">
                                       {{$item->code}}
                                    </td>
                                    <td>
                                       {{$item->title}}
                                    </td>

                                    <td>
                                      @if($item->category)
                                            @if($item->category)
                                                <div class="category-list">
                                                    @foreach($item->category->parent_categories as $category)
                                                        <div class="d-inline-block bg-primary text-white px-2 py-1 rounded me-1 mb-1">
                                                            {{ $category }}
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                __
                                            @endif
                                            @endif
                                    </td>
                                    <td>
                                        {{$item->brand->title}}
                                    </td>
                                    <td>
                                        @if($item->photo && is_file($item->photo->path))
                                            <img src="{{url($item->photo->path)}}" height="100px">
                                        @else
                                            ثبت نشده
                                        @endif
                                    </td>
                                     <td>
                                          @if($item->status=='active')
                                                <span class="text-success ml-1">{{'فعال'}}</span>
                                                <a href="{{route('admin.product.status',[$item->id,'status','pending'])}}">
                                                    <i class="fa fa-close text-danger"></i>
                                                </a>
                                            @else
                                                <span class="text-danger ml-1">{{'مسدود'}}</span>
                                                <a href="{{route('admin.product.status',[$item->id,'status','active'])}}">
                                                    <i class="fa fa-check text-success"></i>
                                                </a>
                                            @endif
                                    </td>
                                    @canany(['product_edit','product_delete'])
                                        <td>
                                            <div class="action-list">

                                            @if($item->special_offers == 'active')

                                                <a href="{{route('admin.product.special.offer.status',[$item->id,'special_offers','pending'])}}"
                                                class="action-btns1 position-relative">

                                                    <i class="feather feather-star text-warning"
                                                    data-toggle="tooltip"
                                                    title="حذف از پیشنهاد ویژه"></i>

                                                </a>

                                            @else

                                                <a href="{{route('admin.product.special.offer.status',[$item->id,'special_offers','active'])}}"
                                                class="action-btns1 position-relative">

                                                    <i class="feather feather-star text-muted"
                                                    data-toggle="tooltip"
                                                    title="افزودن به پیشنهاد ویژه"></i>

                                                </a>

                                            @endif
                                           @if($item->discount_status === 'active')
                                                <a class="action-btns1 position-relative"
                                                href="{{route('admin.product.discount.status',[$item->id,'discount_status','inactive'])}}">
                                                    <i class="feather feather-percent text-danger"
                                                    data-toggle="tooltip"
                                                    title="حذف از تخفیف "></i>
                                                </a>
                                            @else
                                                <a class="action-btns1 position-relative"
                                                href="{{route('admin.product.discount.status',[$item->id,'discount_status','active'])}}">
                                                    <i class="feather feather-percent text-success"
                                                    data-toggle="tooltip"
                                                    title="تخفیف "></i>
                                                </a>
                                            @endif
                                                     <a href="{{route('admin.product.service', $item->id)}}"
                                                       class="action-btns1 position-relative">
                                                        <i class="feather feather-settings text-muted"
                                                           data-toggle="tooltip" data-placement="top"
                                                           title="سرویس ها"></i>
                                                        <span class="badge badge-danger count_badge">{{$item->services_count}}</span>
                                                    </a>


                                                    <a href="{{route('admin.product.question', $item->id)}}"
                                                       class="action-btns1 position-relative">
                                                        <i class="feather feather-help-circle text-secondary"
                                                           data-toggle="tooltip" data-placement="top"
                                                           title=" پرسش های کاربران"></i>
                                                        <span class="badge badge-danger count_badge">{{$item->questions_count}}</span>
                                                    </a>
                                                   <a href="{{route('admin.product.feature',$item->id)}}"
                                                    class="action-btns1 position-relative">

                                                        <i class="feather feather-share-2 text-info"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="ویژگی ها"></i>

                                                        <span class="badge badge-danger position-absolute count_badge" >
                                                            {{$item->attributes_count}}
                                                        </span>

                                                    </a>
                                                    <a href="{{route('admin.product.comment', $item->id)}}"
                                                       class="action-btns1 position-relative">
                                                        <i class="feather feather-message-circle text-secondary"
                                                           data-toggle="tooltip" data-placement="top"
                                                           title="{{' نظرات کاربران'}}"></i>

                                                            @if ($item->comments_count >0 )
                                                                <span class="badge badge-danger count_badge">
                                                                    {{$item->comments_count}}
                                                                </span>
                                                            @endif

                                                    </a>
                                                @can('product_edit')
                                                    <a href="{{route('admin.product.edit',$item->id)}}"
                                                       class="action-btns1">
                                                        <i class="feather feather-edit-2  text-success"
                                                           data-toggle="tooltip" data-placement="top"
                                                           title="ویرایش"></i>
                                                    </a>
                                                @endcan
                                                    @can('product_delete')
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['admin.product.destroy', $item->id] ]) !!}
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
@section('in_tag_script')
@endsection
