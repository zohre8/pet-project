@extends('admin.layouts.app',['req'=>true,'editor'=>true,'file_upload'=>true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="card-title">
                        {{$title}}
                    </h4>
                </div>
                <hr>
                <div class="card-body">
                    <table class="table  table-vcenter text-nowrap table-bordered border-bottom" id="tbl_1">
                        <thead>
                            <tr>
                                <th class="border-bottom-0">#</th>
                                <th class="border-bottom-0">نام</th>
                                <th class="border-bottom-0"> پیغام</th>
                                <th class="border-bottom-0">وضعیت</th>
                                <th class="border-bottom-0">زمان ثبت</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($items as $key=>$item)
                            <tr class="{{$item->status=='pending'?'tr_seen':''}}">
                            <td>{{$key+1}}</td>
                            <td>
                                {{$item->user->name}}
                            </td>
                            <td>
                                <a tabindex="0" data-toggle="popover" data-trigger="focus" role="button" data-content=" {{ read_lang($item,'comment',lang_admin()) }}" data-original-title="شرح پیام'" class="popover_125 btn btn-sm btn-primary">کلیک کنید
                                </a>
                            </td>
                            <td>
                                @if($item->status=='active')
                                    <span class="text-success ml-1">فعال</span>
                                    <a href="{{route('admin.product.comment.status',[$item->id,'status','pending'])}}">
                                        <i class="fa fa-close text-danger"></i>
                                    </a>
                                @else
                                    <span class="text-danger ml-1">مسدود</span>
                                    <a href="{{route('admin.product.comment.status',[$item->id,'status','active'])}}">
                                        <i class="fa fa-check text-success"></i>
                                    </a>
                                @endif
                            </td>

                            <td>
                                {{$item->created_at}}
                            </td>
                            </tr>

                        @endforeach
                        </tbody>
                        </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('in_tag_script')

@endpush
