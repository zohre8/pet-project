@extends('admin.layouts.app',['req'=>true])

@section('content')
  <div class="row mt-5">
    <div class="col-xl-12 col-md-12 col-lg-12">
      <div class="card">
        <div class="card-header  border-0">
          <h4 class="card-title">
            {{$title}}
          </h4>
        </div>
        <div class="card-body">
          {{ Form::model($item,array('route' => array('admin.permission-cat.update',$item->id), 'method' => 'PATCH','id'=>'form_req')) }}
          {{Form::hidden('id', $item->id)}}
          <div class="row">
            <div class="col-md-5">
              <div class="form-group">
                {{Form::label('table_name', ' نام جدول *')}}
                {{Form::text('table_name', null, array('class' => 'form-control','required'))}}
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                {{Form::label('sort_by', 'مرتب سازی')}}
                {{Form::number('sort_by', null, array('class' => 'form-control d-ltr text-left'))}}
              </div>
            </div>
            <div class="col-md-5">
              <div class="form-group">
                {{Form::label('access_code', 'ابتدای کد دسترسی *')}}
                {{Form::text('access_code', null, array('class' => 'form-control d-ltr text-left'))}}
              </div>
            </div>
            <div class="col-md-12">
              <hr/>
              {{Form::submit('ویرایش',array('class'=>'btn btn-primary float-left','onclick'=>"return confirm('برای ارسال فرم مطمئن هستید؟')"))}}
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