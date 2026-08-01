@extends('admin.layouts.app',['tbl'=>true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}
                        @can('product_category_create')
                        <a href="{{route('admin.product-category.create')}}" class="btn btn-primary float-left">افزودن</a>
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
                                <th class="border-bottom-0">منو</th>
                                <th class="border-bottom-0">صفحه اصلی</th>
                                <th class="border-bottom-0">تصویر</th>
                                @can('product_category_sort')
                                    <th class="border-bottom-0">ترتیب</th>
                                @endcan
                                  <th class="border-bottom-0">وضعیت</th>
                                @canany(['product_category_edit','product_category_delete'])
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
                                        {{ $item->statusmenu() }}
                                    </td>
                                    <td>
                                         @if($item->show_in_page=='yes')
                                                <span class="text-success ml-1">بله</span>
                                                <a href="{{route('admin.product-category.filter',
                                                [$item->id,'show_in_page','no'])}}">
                                                    <i class="fa fa-close text-danger"></i>
                                                </a>
                                            @else
                                                <span class="text-danger ml-1">خیر</span>
                                                <a href="{{route('admin.product-category.filter',
                                                [$item->id,'show_in_page','yes'])}}">
                                                    <i class="fa fa-check text-success"></i>
                                                </a>
                                            @endif
                                        {{-- {{ $item->statuspage() }} --}}
                                    </td>
                                    <td>
                                        @if($item->photo && is_file($item->photo->path))
                                            <img src="{{url($item->photo->path)}}" height="100px">
                                        @else
                                            ثبت نشده
                                        @endif
                                    </td>
                                    @can('product_category_sort')
                                        <td>
                                            {!! Form::open(['method' => 'POST',
                                            'route' => ['admin.product-category.sort', $item->id] ]) !!}

                                                <input type="number"
                                                name="sort"
                                                class="form-control w-60px"
                                                value="{{$item->sort}}" onchange="return this.form.submit()">

                                            {!! Form::close() !!}
                                        </td>
                                    @endcan
                                    <td>
                                        @if($item->status=='active')
                                                <span class="text-success ml-1">فعال</span>
                                                <a href="{{route('admin.product-category.status',
                                                [$item->id,'status','pending'])}}">
                                                    <i class="fa fa-close text-danger"></i>
                                                </a>
                                            @else
                                                <span class="text-danger ml-1">مسدود</span>
                                                <a href="{{route('admin.product-category.status',
                                                [$item->id,'status','active'])}}">
                                                    <i class="fa fa-check text-success"></i>
                                                </a>
                                            @endif
                                    </td>
                                    @canany(['product_category_edit','product_category_delete'])
                                        <td>
                                            <div class="d-flex">

                                                @if($item->children->count() > 0)
                                                    {{-- <div class="d-flex align-items-center bg-light rounded p-1 small ml-2"
                                                        data-toggle="collapse"
                                                        data-target="#children-{{ $item->id }}"
                                                        style="cursor:pointer">

                                                        <i class="fa fa-plus text-dark ml-2"></i>
                                                        <span>زیر دسته ها</span>

                                                    </div> --}}

                                                    <div
                                                    class="d-flex align-items-center bg-light rounded p-1 small ml-2 tree-toggle"
                                                    data-id="{{ $item->id }}"
                                                    style="cursor:pointer">

                                                        <i class="fa fa-plus text-dark ml-2"></i>

                                                        <span>زیر دسته ها</span>

                                                    </div>
                                                @endif
                                                @can('product_category_edit')
                                                    <a href="{{route('admin.product-category.edit',$item->id)}}"
                                                       class="action-btns1">
                                                        <i class="feather feather-edit-2  text-success"
                                                           data-toggle="tooltip" data-placement="top"
                                                           title="ویرایش"></i>
                                                    </a>
                                                @endcan
                                                    @can('product_category_delete')
                                                    {!! Form::open(['method' => 'DELETE',
                                                    'route' => ['admin.product-category.destroy', $item->id] ]) !!}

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

                               @if($item->children->count())
                                  @include('admin.product.category.each',[
                                    'items'=>$item->children,
                                    'parent'=>$item->id,
                                    'prefix'=>($key+1).'-',
                                    'start'=>0
                                ])

                                @endif
                            </tbody>
                            @endforeach

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
@push('in_tag_script')
<script>

function hideChildren(parent){

    $('tr[data-parent="'+parent+'"]').each(function(){

        let id=$(this).data('id');

        $(this).hide();

        $(this).find('.tree-toggle i')
               .removeClass('fa-minus')
               .addClass('fa-plus');

        hideChildren(id);

    });

}

$('.tree-toggle').click(function(){

    let id=$(this).data('id');

    let icon=$(this).find('i');

    let rows=$('tr[data-parent="'+id+'"]');

    if(rows.first().is(':visible')){

        hideChildren(id);

        icon.removeClass('fa-minus')
            .addClass('fa-plus');

    }else{

        rows.show();

        icon.removeClass('fa-plus')
            .addClass('fa-minus');

    }

});

</script>
@endpush
