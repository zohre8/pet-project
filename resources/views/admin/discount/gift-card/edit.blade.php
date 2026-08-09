@extends('admin.layouts.app',['req'=>true, 'date_picker' => true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="card-title">{{$title}}</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        کد: <strong>{{$item->code}}</strong> —
                        موجودی فعلی: <strong>{{number_format($item->balance)}} تومان</strong> از
                        <strong>{{number_format($item->initial_amount)}} تومان</strong>
                    </div>
                    {{ Form::model($item, array('route' => array('admin.gift-card.update',$item->id), 'method' => 'PATCH','id'=>'form_req')) }}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('expires_at', 'تاریخ انقضا')}}
                                {{Form::text('expires_at', $item->expires_at?->format('Y-m-d'), array('class' => 'form-control persian_calendar'))}}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('status', 'وضعیت *')}}
                                {{ Form::select('status', ['active'=>'فعال','pending'=>'غیرفعال'], $item->status, array('class' => 'form-control select2-show-search custom-select')) }}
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
