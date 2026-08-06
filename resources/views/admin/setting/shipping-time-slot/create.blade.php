@extends('admin.layouts.app',['req'=>true, 'date_picker' => true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="card-title">{{$title}} — {{$shippingMethod->title}}</h4>
                </div>
                <hr>
                <div class="card-body">
                    {{ Form::open(array('route' => ['admin.shipping-method.time-slot.store',$shippingMethod->id], 'method' => 'POST','id'=>'form_req')) }}
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('date', 'تاریخ *')}}
                                {{Form::text('date', null, array('class' => 'form-control persian_calendar'))}}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('start_time', 'ساعت شروع *')}}
                                {{Form::time('start_time', null, array('class' => 'form-control'))}}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('end_time', 'ساعت پایان *')}}
                                {{Form::time('end_time', null, array('class' => 'form-control'))}}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('status', 'وضعیت *')}}
                                {{ Form::select('status', ['active'=>'فعال','pending'=>'غیرفعال'], 'active', array('class' => 'form-control select2-show-search custom-select')) }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('extra_cost', 'هزینه اضافه روی هزینه پایه (تومان)')}}
                                {{Form::number('extra_cost', 0, array('class' => 'form-control'))}}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('capacity', 'ظرفیت (خالی = نامحدود)')}}
                                {{Form::number('capacity', null, array('class' => 'form-control'))}}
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
