@extends('admin.layouts.app',['req'=>true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="card-title">{{$title}}</h4>
                </div>
                <hr>
                <div class="card-body">
                    {{ Form::open(array('route' => 'admin.payment-method.store', 'method' => 'POST','id'=>'form_req')) }}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('title', 'عنوان *')}}
                                {{Form::text('title', null, array('class' => 'form-control'))}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('key', 'کلید درگاه *')}}
                                @if($availableKeys->isNotEmpty())
                                    {{ Form::select('key', $availableKeys->combine($availableKeys), null, array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید')) }}
                                @else
                                    <p class="text-danger font-13">همه درگاه‌های پیاده‌سازی‌شده قبلا ثبت شده‌اند.</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('status', 'وضعیت *')}}
                                {{ Form::select('status', ['active'=>'فعال','pending'=>'غیرفعال'], 'active', array('class' => 'form-control select2-show-search custom-select')) }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 text-left">
                        <hr/>
                        {{Form::submit('افزودن',array('class'=>'btn btn-primary','onclick'=>"return confirm('برای ارسال فرم مطمئن هستید؟')"))}}
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
@endsection
