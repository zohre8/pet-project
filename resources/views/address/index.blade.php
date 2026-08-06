@extends('admin.layouts.app',['tbl'=>true])
@section('content')

    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}
                        <a href="{{route('admin.address.create')}}" class="btn btn-primary float-left">افزودن آدرس</a>
                    </h4>
                </div>

                <div class="card-body">

                    @if($addresses->isEmpty())
                        <p class="text-muted text-center py-5">هنوز آدرسی ثبت نکرده‌اید.</p>
                    @else
                        <div class="row gy-3">
                            @foreach($addresses as $address)
                                <div class="col-md-6">
                                    <div class="border border-ui rounded-3 p-3 h-100 position-relative">

                                        @if($address->is_default)
                                            <span class="badge bg-success position-absolute top-0 m-2" style="left: 0">پیش‌فرض</span>
                                        @endif

                                        <strong class="font-15 d-block mb-1">{{$address->receiver_name}} — {{$address->receiver_mobile}}</strong>
                                        <p class="text-muted font-13 mb-1">
                                            {{$address->province->name}}، {{$address->city->name}}
                                        </p>
                                        <p class="font-13 mb-3">{{$address->address}} — پلاک {{$address->plaque}}</p>

                                        <div class="d-flex gap-2">
                                            <a href="{{route('admin.address.edit',$address->id)}}" class="btn btn-sm btn-outline-primary">
                                                <i class="feather feather-edit-2"></i> ویرایش
                                            </a>
                                            {!! Form::open(['method' => 'DELETE', 'route' => ['admin.address.destroy', $address->id]]) !!}
                                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('برای حذف مطمئن هستید؟')">
                                                <i class="feather feather-trash-2"></i> حذف
                                            </button>
                                            {!! Form::close() !!}
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection
