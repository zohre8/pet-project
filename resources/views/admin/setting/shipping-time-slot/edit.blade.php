@extends('admin.layouts.app',['req'=>true, 'date_picker' => true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="card-title">{{$title}} — {{$shippingMethod->title}}</h4>
                </div>
                <div class="card-body">
                    {{ Form::model($item, array('route' => ['admin.shipping-method.time-slot.update',$shippingMethod->id,$item->id], 'method' => 'PATCH','id'=>'form_req')) }}
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('date', 'تاریخ *')}}
                                {{Form::text('date', $item->date->format('Y/m/d'), array('class' => 'form-control persian_calendar'))}}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('start_time', 'ساعت شروع *')}}
                                {{Form::time('start_time', substr($item->start_time,0,5), array('class' => 'form-control'))}}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('end_time', 'ساعت پایان *')}}
                                {{Form::time('end_time', substr($item->end_time,0,5), array('class' => 'form-control'))}}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('status', 'وضعیت *')}}
                                {{ Form::select('status', ['active'=>'فعال','pending'=>'غیرفعال'], $item->status, array('class' => 'form-control select2-show-search custom-select')) }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('extra_cost', 'هزینه اضافه (تومان)')}}
                                {{Form::number('extra_cost', $item->extra_cost, array('class' => 'form-control'))}}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('capacity', 'ظرفیت (خالی = نامحدود)')}}
                                {{Form::number('capacity', $item->capacity, array('class' => 'form-control'))}}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 text-left">
                        <hr/>
                        {{Form::submit('ویرایش',array('class'=>'btn btn-primary','onclick'=>"return confirm('برای ارسال فرم مطمئن هستید؟')"))}}
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
@endsection
