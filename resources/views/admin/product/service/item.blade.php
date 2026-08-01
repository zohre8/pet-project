@extends('admin.layouts.app',['req'=>true,'editor'=>true,'file_upload'=>true])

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
                    <form action="{{route('admin.service.item.store',$Service->id)}}" id="frm-req" method="post" >
                            @csrf
                      <div class="row">
                            <nav class="w-100">
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                @foreach(tab_langs() as $lang)
                                <button class="nav-link {{$lang->status=='default'?'active':''}}" id="nav-{{$lang->lang}}-tab" data-toggle="tab" data-target="#nav-{{$lang->lang}}" type="button" role="tab" aria-controls="nav-{{$lang->lang}}" aria-selected="false">{{$lang->lang}}</button>
                                @endforeach
                            </div>
                            </nav>
                            <div class="tab-content w-100" id="nav-tabContent">
                            @foreach(tab_langs() as $lang)
                                <div class="tab-pane fade {{$lang->status=='default'?'show active':''}} {{$lang->align=='ltr'?'ltr_tab':''}}" id="nav-{{$lang->lang}}" role="tabpanel" aria-labelledby="nav-{{$lang->lang}}-tab">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                {{Form::label($lang->status=='default'?'status':'status_'.$lang->lang, 'وضعیت  *')}}
                                                {{ Form::select($lang->status=='default'?'status':'status_'.$lang->lang, ['pending'=>'عدم انتشار','active'=>'انتشار'], null, array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید',)) }}
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                {{Form::label('attribute_id', 'سرویس  ')}}
                                                {{ Form::text('Service', read_lang($Service,'title',$lang->lang), array('class' => 'form-control text-right','readonly')) }}
                                                <input type="hidden" value="{{ $Service->id  }}" name="service_product_id">
                                            </div>
                                        </div>
                                    </div>

                                    <div >
                                         <div class="container-fluid">
                                            <div class="row">

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            {{Form::label('value','مقدار')}}
                                                            {{ Form::text('value', null, array('class' => 'form-control text-right')) }}

                                                        </div>
                                                    </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            </div>



                            <div class="col-md-12 text-left">
                            <hr/>
                            {{Form::submit('افزودن',array('class'=>'btn btn-primary','onclick'=>"return confirm('برای ارسال فرم مطمئن هستید؟')"))}}
                            </div>
                      </div>
                    </form>
                     <div class="table-responsive">
                          <table class="table table-vcenter text-wrap table-bordered border-bottom">
                            <thead>
                                <tr>
                                    <th width="50">#</th>
                                    <th> مقادیر سرویس {{ $Service->title }}</th>
                                    <th width="80">عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($service_items as $key => $item)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>
                                            <div class="container-fluid box-sh">
                                                <form action="{{ route('admin.service.item.update',$item->id) }}" method="post">
                                                    @csrf
                                                    <div class="tab-content">
                                                        <div class="tab-pane fade show active" >
                                                            <div class="row mt-3">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">

                                                                        {{Form::label('status', 'وضعیت')}}
                                                                        {{ Form::select('status', ['pending'=>'عدم انتشار','active'=>'انتشار'], $item->status, array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید',)) }}
                                                                        <input type="hidden" value="{{ $Service->id  }}" name="service_product_id">

                                                                    </div>
                                                                </div>

                                                                <div class="col-md-5">
                                                                     {{Form::label('status', 'مقدار')}}
                                                                    <input type="text" class="form-control" name="value" value="{{ $item->value }}">
                                                                </div>
                                                                <div class="col-md-3 text-left">
                                                                    <button type="submit"
                                                                            class="action-btns1"
                                                                            onclick="return confirm('برای ویرایش مطمئن هستید؟')">

                                                                        <i class="feather feather-edit-2 text-success"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </form>
                                            </div>

                                        </td>
                                        <td>

                                            <a href="{{ route('admin.service.item.remove',['id'=>$item->id]) }}"
                                            class="action-btns1"
                                            onclick="return confirm('برای حذف مطمئن هستید؟')">

                                                <i class="feather feather-trash-2 text-danger"></i>

                                            </a>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('in_tag_script')
<script>
$(document).on('change', '.service_id', function () {

    let inputType = $(this).find(':selected').data('input-type');

    let box = $(this).closest('.tab-pane').find('.value-box');

    if (inputType == 'none') {
        box.hide();
    } else {
        box.show();
    }
});
</script>
@endpush
