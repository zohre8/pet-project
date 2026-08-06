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
                    {{ Form::open(array('route' => 'admin.shipping-method.store', 'method' => 'POST','id'=>'form_req')) }}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('title', 'عنوان *')}}
                                {{Form::text('title', null, array('class' => 'form-control'))}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('key', 'کلید یکتا (انگلیسی) *')}}
                                {{Form::text('key', null, array('class' => 'form-control','placeholder'=>'مثال: post-express'))}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('status', 'وضعیت *')}}
                                {{ Form::select('status', ['active'=>'فعال','pending'=>'غیرفعال'], 'active', array('class' => 'form-control select2-show-search custom-select')) }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('cost', 'هزینه پایه ارسال (تومان) *')}}
                                {{Form::number('cost', 0, array('class' => 'form-control'))}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('delivery_days_min', 'حداقل روز تحویل')}}
                                {{Form::number('delivery_days_min', null, array('class' => 'form-control'))}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('delivery_days_max', 'حداکثر روز تحویل')}}
                                {{Form::number('delivery_days_max', null, array('class' => 'form-control'))}}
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
