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
                    <div class="table-responsive">
                        <table class="table  table-vcenter text-nowrap table-bordered border-bottom" id="tbl_1">
                            <thead>
                            <tr>
                                <th class="border-bottom-0">ردیف</th>
                                <th class="border-bottom-0">لینک</th>
                                <th class="border-bottom-0">تصویر</th>
                                <th class="border-bottom-0">URL</th>
                                @can('media_edit_alt')
                                    <th class="border-bottom-0">alt</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $key=>$item)
                                <tr>
                                    <td>{{$key+1}}</td>
{{--                                    @if($item->blog)--}}
{{--                                        <td><a target="_blank"--}}
{{--                                               href="{{route('front.blog.show',[$item->blog->category->slug,$item->blog->slug])}}">لینک</a>--}}
{{--                                        </td>--}}
{{--                                    @elseif($item->product)--}}
{{--                                        <td><a target="_blank"--}}
{{--                                               href="{{route('front.product.show',[$item->blog->category->slug,$item->blog->slug])}}">لینک</a>--}}
{{--                                        </td>--}}
{{--                                    @else--}}
                                        <td>ثبت نشده</td>
{{--                                    @endif--}}
                                    <td>
                                        <img src="{{url($item->path)}}" height="100px" loading="lazy">
                                    </td>
                                    <td class="text-left">
                                        {{$item->path}}
                                    </td>
                                    @can('media_edit_alt')
                                        <td>
                                            {!! Form::open(['method' => 'POST', 'route' => ['admin.media.edit_alt', $item->id] ]) !!}
                                            {{Form::text('alt', $item->alt, array('class' => 'form-control'))}}
                                            {{ Form::submit('ویرایش alt', ['class' => 'btn btn-primary mt-2', 'onclick' => "return confirm('برای ارسال فرم مطمئن هستید؟')"]) }}
                                            {!! Form::close() !!}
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
