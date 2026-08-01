@extends('admin.layouts.app',['req'=>true,'editor'=>true,'file_upload'=>true])

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/css/persian-datepicker.min.css">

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
              {{ Form::model($item,array('route' => array('admin.discount.update',$item->id),'id'=>'form_req', 'method' => 'PATCH','files'=>true)) }}
                    {{Form::hidden('id', $item->id)}}                    <div class="row">
                        <nav class="w-100">
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                @foreach(tab_langs() as $lang)
                                    <button class="nav-link {{$lang->status=='default'?'active':''}}"
                                            id="nav-{{$lang->lang}}-tab" data-toggle="tab"
                                            data-target="#nav-{{$lang->lang}}" type="button" role="tab"
                                            aria-controls="nav-{{$lang->lang}}"
                                            aria-selected="false">{{$lang->lang}}</button>
                                @endforeach
                            </div>
                        </nav>
                        <div class="tab-content w-100" id="nav-tabContent">
                            @foreach(tab_langs() as $lang)
                                <div
                                    class="tab-pane fade {{$lang->status=='default'?'show active':''}} {{$lang->align=='ltr'?'ltr_tab':''}}"
                                    id="nav-{{$lang->lang}}" role="tabpanel" aria-labelledby="nav-{{$lang->lang}}-tab">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        {{Form::label($lang->status=='default'?'status':'status_'.$lang->lang, 'وضعیت *')}}
                                                        {{ Form::select($lang->status=='default'?'status':'status_'.$lang->lang, ['pending'=>'عدم انتشار','active'=>'انتشار'], null, array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید',)) }}
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        {{Form::label($lang->status=='default'?'title':'title_'.$lang->lang, 'عنوان ')}}
                                                        {{Form::text($lang->status=='default'?'title':'title_'.$lang->lang,null, array('class' => 'form-control'))}}
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('amount', 'درصد تخفیف *')}}
                                {{Form::text('amount',null, array('class' => 'form-control'))}}
                            </div>
                        </div>
                         <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('limit_user','تعداد *')}}
                                {{Form::text('limit_user',null, array('class' => 'form-control'))}}

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('limit_user', 'تاریخ انقضا *')}}
                                <input type="text" id="expires_at" class="form-control" name="expires_at" value="{{ to_jalali_datetime($item->expires_at) }}">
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
@push('in_tag_script')
<script src="https://cdn.jsdelivr.net/npm/persian-date@1.1.0/dist/persian-date.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/js/persian-datepicker.min.js"></script>


<script>
$(document).ready(function () {
    $("#expires_at").persianDatepicker({
        format: 'YYYY/MM/DD HH:mm',
        initialValue: true,
        autoClose: true,
        observer: true,
        timePicker: {
            enabled: true
        }
    });
});
</script>


@endpush
