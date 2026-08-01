@extends('admin.layouts.app',['req'=>true,'file_upload'=>true])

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
          {{ Form::open(array('route' => 'admin.lang-set.store', 'method' => 'POST','id'=>'form_req','files'=>true)) }}
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                {{Form::label('title', 'عنوان * ')}}
                {{Form::text('title',null, array('class' => 'form-control','required'))}}
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                {{Form::label('lang', 'اختصار 2 حرفی * ')}}
                {{Form::text('lang',null, array('class' => 'form-control en_input','required'))}}
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                {{Form::label('faker', 'Faker Locale * ')}}
                {{Form::text('faker',null, array('class' => 'form-control en_input','required'))}}
                <p class="text-danger">_<small>مثل نمونه: fa_IR</small></p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                {{Form::label('farsi_font', 'فونت *')}}
                {{ Form::select('farsi_font', ['no'=>'انگلیسی','yes'=>'فارسی'], null, array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید',)) }}
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                {{Form::label('align', 'چیدمان  *')}}
                {{ Form::select('align', ['ltr'=>'چپ چین','rtl'=>'راست چین'], null, array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید',)) }}
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                {{Form::label('status', 'وضعیت  *')}}
                {{ Form::select('status', ['active'=>'انتشار','pending'=>'عدم انتشار'], null, array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید',)) }}
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                {{Form::label('sort', 'ترتیب ')}}
                {{Form::number('sort',$sort, array('class' => 'form-control'))}}
              </div>
            </div>

            <div class="col-md-12"></div>
            <div class="col-md-6">
              <div class="form-group">
                {{Form::label('photo', 'تصویر * ')}}
                {{Form::file('photo', array('class' => 'dropify','data-height'=>'180','accept' => '.jpg,.jpeg,.png,.webp','required'))}}
              </div>
              <p class="text-danger">_<small>حداکثر حجم تصویر 1Mb می باشد</small></p>
              <p class="text-danger">_<small>فرمت تصویر فقط باید PNG,JPG,JPEG,WEBP باشد</small></p>
            </div>
            <div class="col-md-12 text-left">
              <hr/>
              {{Form::submit('افزودن',array('class'=>'btn btn-primary','onclick'=>"return confirm('برای ارسال فرم مطمئن هستید؟')"))}}
            </div>
          </div>
          {{ Form::close() }}
        </div>
      </div>
    </div>
  </div>
@endsection
@push('in_tag_script')

@endpush
