
@extends('admin.layouts.app',['tbl'=>true,'req'=>true,'editor'=>true,'file_upload'=>true])

@section('content')
    <style>
        .box-sh {
            box-shadow: 0 0 2px 0 #666;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 20px;
        }
    </style>
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="w-100">
                        {{$title}}
                    </h4>
                </div>
                <div class="card-body">
                    <div class="container-fluid box-sh">
                         {{ Form::open(array('route' => 'admin.tag.store', 'method' => 'POST','id'=>'form_req','files'=>true)) }}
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
                                                    {{Form::label($lang->status=='default'?'word':'word_'.$lang->lang, 'عنوان ')}}
                                                    {{Form::text($lang->status=='default'?'word':'word_'.$lang->lang,null, array('class' => 'form-control'))}}
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        {{Form::label('slug', 'کد(فقط انگلیسی حروف کوچک،عدد،-) * ')}}
                                                        {{Form::text('slug',null, array('class' => 'form-control text-left slug_input','dir'=>'ltr','required'))}}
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
                    </div>
                    <div class="table-responsive">
                        <table class="table  table-vcenter text-nowrap table-bordered border-bottom" id="tbl_1">
                            <thead>
                            <tr>
                                <th class="border-bottom-0">ردیف</th>
                                <th class="border-bottom-0">عنوان</th>
                                @can('tag_sort')
                                    <th class="border-bottom-0">ترتیب</th>
                                @endcan

                                @canany(['product_feature_categories_item_list','product_feature_delete'])
                                <th class="border-bottom-0">عملیات</th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $key=>$item)

                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>
                                       {{ Form::model($item,array('route' => array('admin.tag.update',$item->id),'id'=>'form_req', 'method' => 'PATCH','files'=>true)) }}
                                            <div class="row">
                                                    <div class="col-md-8">
                                                        <div class="form-group">
                                                        {{Form::label('title', 'عنوان ')}}
                                                        {{Form::text('title',$item->title, array('class' => 'form-control'))}}
                                                        </div>
                                                    </div>
                                                        {{-- <div class="col-md-12">
                                                        <div class="form-group">
                                                        {{Form::label($lang->status=='default'?'description':'description_'.$lang->lang, 'توضیحات ')}}
                                                            {{Form::textarea($lang->status=='default'?'description':'description_'.$lang->lang, null, array('class' => 'form-control textarea_'.$lang->align))}}

                                                        </div>
                                                    </div> --}}

                                                    <div class="col-md-12 text-left">
                                                        <button type="submit"
                                                            class="action-btns1 border-0 bg-transparent"
                                                            data-toggle="tooltip"
                                                            data-placement="top"
                                                            title="ویرایش"
                                                            onclick="return confirm('برای ارسال فرم مطمئن هستید؟')">
                                                             <i class="feather feather-edit-2 text-success"></i>
                                                        </button>
                                                        {{-- {{Form::submit('ویرایش',array('class'=>'btn btn-success','onclick'=>"return confirm('برای ارسال فرم مطمئن هستید؟')"))}} --}}
                                                    </div>
                                                </div>
                                        {{ Form::close() }}

                                    </td>
                                    @can('tag_sort')
                                         <td>
                                            {!! Form::open(['method' => 'POST', 'route' => ['admin.tag.sort', $item->id] ]) !!}
                                            <input type="number" name="sort" class="form-control w-60px" value="{{$item->sort}}" onchange="return this.form.submit()">
                                            {!! Form::close() !!}
                                        </td>
                                    @endcan

                                    @canany(['product_feature_delete'])
                                        <td>
                                            <div class="d-flex">
                                                @can('tag_status')

                                                        @if($item->status=='active')
                                                            <span class="text-success ml-1">فعال</span>
                                                            <a href="{{route('admin.tag.status',[$item->id,'status','pending'])}}">
                                                                <i class="fa fa-close text-danger"></i>
                                                            </a>
                                                        @else
                                                            <span class="text-danger ml-1">مسدود</span>
                                                            <a href="{{route('admin.tag.status',[$item->id,'status','active'])}}">
                                                                <i class="fa fa-check text-success"></i>
                                                            </a>
                                                        @endif

                                                @endcan
                                                @can('product_feature_delete')
                                                {!! Form::open(['method' => 'DELETE', 'route' => ['admin.tag.destroy', $item->id] ]) !!}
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
