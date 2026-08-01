@extends('admin.layouts.app',['req'=>true,'editor'=>true,'file_upload'=>true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="card-title">
                        {{$title}}{{ $item->title }}
                    </h4>
                </div>
                <hr>

                <div class="card-body">
                    {{ Form::open(array('route' => 'admin.attribut-item.store', 'method' => 'POST','id'=>'form_req','files'=>true)) }}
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

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                {{Form::label($lang->status=='default'?'title':'title_'.$lang->lang, 'عنوان ')}}
                                                {{Form::text($lang->status=='default'?'title':'title_'.$lang->lang,null, array('class' => 'form-control'))}}
                                                <input type="hidden" name="attribute_item_id" value="{{ $item->id }}"/>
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
                    {{ Form::close() }}

                     <div class="table-responsive">
                        <table class="table  table-vcenter text-nowrap table-bordered border-bottom" id="tbl_1">
                            <thead>
                            <tr>
                                <th class="border-bottom-0">ردیف</th>
                                <th class="border-bottom-0">عنوان</th>

                                @canany(['brand_edit','brand_delete'])
                                <th class="border-bottom-0">عملیات</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($attribut_items as $key=>$attribut_item)

                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>
                                       {{ Form::model($attribut_item,array('route' => array('admin.attribut-item.update',$attribut_item->id),'id'=>'form_req', 'method' => 'PATCH','files'=>true)) }}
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
                                                                    <div class="row mt-3">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                            {{Form::label($lang->status=='default'?'status':'status_'.$lang->lang, 'وضعیت  *')}}
                                                                            {{ Form::select($lang->status=='default'?'status':'status_'.$lang->lang, ['pending'=>'عدم انتشار','active'=>'انتشار'], $attribut_item->status, array('class' => 'form-control ','data-placeholder'=>'انتخاب کنید',)) }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                            {{Form::label($lang->status=='default'?'title':'title_'.$lang->lang, 'عنوان ')}}
                                                                            {{Form::text($lang->status=='default'?'title':'title_'.$lang->lang,$attribut_item->title, array('class' => 'form-control'))}}
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <div class="col-md-12 text-left">
                                                        <hr/>
                                                        {{Form::submit('ویرایش',array('class'=>'btn btn-success','onclick'=>"return confirm('برای ارسال فرم مطمئن هستید؟')"))}}
                                                    </div>
                                                </div>
                                        {{ Form::close() }}

                                    </td>

                                    @canany(['product_feature_categories_item_list','product_feature_delete'])
                                        <td>
                                            <div class="d-flex">

                                                    @can('product_feature_delete')
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['admin.attribut-item.destroy', $attribut_item->id] ]) !!}
                                                    <button class="action-btns1" data-toggle="tooltip"
                                                            data-placement="top" title="حذف"
                                                            onclick="return confirm('برای حذف مطمئن هستید؟')">
                                                        <i class="feather feather-trash-2 text-danger"></i>
                                                    </button>
                                                    {!! Form::close() !!}
                                                    @endcan
                                            </div>
                                        </td>
                                    @endcan
                                </tr>

                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('in_tag_script')

@endpush
