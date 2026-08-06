@extends('admin.layouts.app',['tbl'=>true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}

                    </h4>
                </div>

                <div class="card-body">
                    {{-- <div class="col-12 text-center alert alert-info">
                        تعداد نمایش در صفحه اصلی 6 مورد می باشد که برای صفحه اصلی فعال شده اند(بر اساس ستون سورت 6 مورد اول)
                    </div> --}}
                    <div class="table-responsive">
                        <table class="table  table-vcenter text-nowrap table-bordered border-bottom" id="tbl_1">
                            <thead>
                            <tr>
                                <th class="border-bottom-0">ردیف</th>
                                <th class="border-bottom-0">نام محصول</th>
                                <th class="border-bottom-0">تنوع محصول</th>
                                @canany(['favorite_delete'])
                                <th class="border-bottom-0">عملیات</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $key=>$item)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>
                                       @if($item->product->photo && is_file($item->product->photo->thumbnail))
                                            <img src="{{url($item->product->photo->thumbnail)}}" height="100px">
                                        @else

                                        @endif
                                        {{ $item->product->title ??'-----' }}

                                    </td>
                                    <td>
                                        {{$item->variant->title.' - '. $item->variant->value ??'-----' }}
                                    </td>


                                     @canany(['favorite_delete'])
                                    <td>
                                        <div class="d-flex">

                                                @can('favorite_delete')
                                            {!! Form::open(['method' => 'DELETE', 'route' => ['admin.favorite.destroy', $item->id] ]) !!}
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
