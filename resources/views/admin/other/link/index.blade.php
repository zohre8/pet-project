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
    </style>
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}
                        @can('landing_create')
                                <a href="{{ route('admin.land.create')}}" class="btn btn-primary float-left">افزودن</a>

                        @endcan
                    </h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table  table-vcenter text-nowrap table-bordered border-bottom" id="tbl_1">
                            <thead>
                            <tr>
                                <th >#</th>
                                <th>عنوان</th>
                                <th >لینک</th>
                                <th >زمان ثبت</th>
                                <th > وضعیت</th>
                                <th >مرتب سازی </th>
                                @canany(['landing_edit','landing_delete'])
                                    <th >عملیات</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $key=>$item)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>
                                        {{$item->title}}
                                        <br/>
                                          {!! $item->type_status !!}
                                    </td>

                                    <td>
                                        <!-- {{blank($item->link) ? route('front.landing',$item->slug) : $item->link}} -->
                                        <p class="mb-0">
                                        <a href="" target="_blank">
                                           مشاهده صفحه
                                        </a>
                                        </p>
                                    </td>

                                    <td>
                                        {{$item->created_at}}
                                    </td>
                                    <td>
                                        @if($item->status=='active')
                                            <span class="text-success ml-1">{{'فعال'}}</span>
                                            <a href="{{route('admin.land.status',[$item->id,'status','pending'])}}">
                                                <i class="fa fa-close text-danger"></i>
                                            </a>
                                        @else
                                            <span class="text-danger ml-1">{{'مسدود'}}</span>
                                            <a href="{{route('admin.land.status',[$item->id,'status','active'])}}">
                                                <i class="fa fa-check text-success"></i>
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        {!! Form::open(['method' => 'POST', 'route' => ['admin.land.sort', $item->id] ]) !!}
                                        <input type="number" name="sort" class="form-control w-60px" value="{{$item->sort}}" onchange="return this.form.submit()">
                                        {!! Form::close() !!}
                                    </td>

                                    <td>
                                        <div class="d-flex">
                                                <a href="{{route('admin.land.show',[$item->id])}}"
                                                    class="action-btns1">
                                                    <i class="feather feather-eye  text-primary"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="جزئیات"></i>
                                                </a>

                                            @can('landing_edit')
                                                <a href="{{route('admin.land.edit',[$item->id])}}"
                                                    class="action-btns1">
                                                    <i class="feather feather-edit-2  text-success"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="ویرایش"></i>
                                                </a>
                                            @endcan
                                                @can('landing_delete')
                                                {!! Form::open(['method' => 'DELETE', 'route' => ['admin.land.destroy', [$item->id]] ]) !!}
                                                <button class="action-btns1" data-toggle="tooltip"
                                                        data-placement="top" title="حذف"
                                                        onclick="return confirm('برای حذف مطمئن هستید؟')">
                                                    <i class="feather feather-trash-2 text-danger"></i>
                                                </button>
                                                {!! Form::close() !!}
                                            @endcan
                                        </div>
                                    </td>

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
