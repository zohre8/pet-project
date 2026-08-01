@extends('admin.layouts.app',['tbl'=>true])

@section('content')
    <style>
        table * {
            /*font-size: 13px;*/
        }

        table.dataTable tbody td, table.dataTable thead td {
            padding: 6px !important;
        }

        table.dataTable tbody th, table.dataTable thead th {
            padding: 10px 6px !important;
            /*font-size: 13px!important;*/
        }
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
                        @can('blog_create')
                            <a href="{{route('admin.blog.create')}}" class="btn btn-primary float-left">افزودن</a>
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
                                <th class="border-bottom-0">زمان ثبت</th>
                                @can('blog_sort')
                                    <th class="border-bottom-0">ترتیب</th>
                                @endcan
                                 @can('blog_status')
                                    <th class="border-bottom-0">وضعیت</th>
                                @endcan
                                @canany(['blog_edit','blog_delete'])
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
                                        {{$item->created_at}}
                                    </td>
                                    @can('blog_sort')
                                        <td>
                                            {!! Form::open(['method' => 'POST', 'route' => ['admin.blog.sort', $item->id] ]) !!}
                                            <input type="number" name="sort" class="form-control w-60px"
                                                   value="{{$item->sort}}" onchange="return this.form.submit()">
                                            {!! Form::close() !!}
                                        </td>
                                    @endcan
                                     @can('blog_status')
                                    <td>
                                        @if($item->status=='active')
                                                <span class="text-success ml-1">فعال</span>
                                                <a href="{{route('admin.blog.status',
                                                [$item->id,'status','pending'])}}">
                                                    <i class="fa fa-close text-danger"></i>
                                                </a>
                                            @else
                                                <span class="text-danger ml-1">مسدود</span>
                                                <a href="{{route('admin.blog.status',
                                                [$item->id,'status','active'])}}">
                                                    <i class="fa fa-check text-success"></i>
                                                </a>
                                            @endif
                                    </td>
                                     @endcan
                                    @canany(['blog_edit','blog_delete'])
                                        <td>
                                            <div class="d-flex">
                                                <a href="{{route('admin.blog.comment', $item->id)}}"
                                                    class="action-btns1 position-relative">
                                                    <i class="feather feather-message-circle text-primary"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="{{' نظرات کاربران'}}"></i>
                                                        @if ($item->comments_count >0 )
                                                            <span class="badge badge-danger count_badge">
                                                                {{$item->comments_count}}
                                                            </span>
                                                        @endif
                                                </a>
                                                @can('blog_edit')
                                                    <a href="{{route('admin.blog.edit',$item->id)}}"
                                                       class="action-btns1">
                                                        <i class="feather feather-edit-2  text-success"
                                                           data-toggle="tooltip" data-placement="top"
                                                           title="ویرایش"></i>
                                                    </a>
                                                @endcan
                                                @can('blog_delete')
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['admin.blog.destroy', $item->id] ]) !!}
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
