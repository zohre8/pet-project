@extends('admin.layouts.app', ['tbl' => true,'file_upload'=>true])

@section('content')
    <style>
        .w-100 {
            width: 100%;
        }
    </style>
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table  table-vcenter text-nowrap table-bordered border-bottom" id="tbl_1">
                            <thead>
                            <tr>
                                <th class="border-bottom-0">ردیف</th>
                                <th class="border-bottom-0">فایل فعلی</th>
                                @canany(['upload_robot_edit'])
                                    <th class="border-bottom-0">آپدیت فایل</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>1</td>
                                <td><a href="{{url($item->file)}}" target="_blank">دانلود روبوتس</a></td>
                                @can('upload_robot_edit')
                                    <td>
                                        {!! Form::open(['method' => 'PATCH', 'route' => ['admin.upload-robots.update', $item->id],'id' => 'form_req', 'files' => true]) !!}
                                        <input type="file" name="file" class="file-browserinput p-3" accept=".txt"
                                               onchange="return this.form.submit()">
                                        {!! Form::close() !!}
                                    </td>
                                @endcan
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')

@endsection
