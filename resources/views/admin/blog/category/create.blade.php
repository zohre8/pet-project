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
                    {{ Form::open(array('route' => 'admin.blog-category.store',
                    'method' => 'POST',
                    'id'=>'form_req',
                    'files'=>true))
                    }}
                    <div class="row">
                        <nav class="w-100">
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                @foreach(tab_langs() as $lang)
                                    <button class="nav-link {{$lang->status=='default'?'active':''}}"
                                        id="nav-{{$lang->lang}}-tab"
                                        data-toggle="tab"
                                        data-target="#nav-{{$lang->lang}}"
                                        type="button"
                                        role="tab"
                                        aria-controls="nav-{{$lang->lang}}"
                                        aria-selected="false">{{$lang->lang}}
                                    </button>
                                @endforeach
                            </div>
                        </nav>
                        <div class="tab-content w-100" id="nav-tabContent">
                            @foreach(tab_langs() as $lang)
                                <div class="tab-pane fade {{$lang->status=='default'?'show active':''}}
                                    {{$lang->align=='ltr'?'ltr_tab':''}}"
                                    id="nav-{{$lang->lang}}"
                                    role="tabpanel"
                                    aria-labelledby="nav-{{$lang->lang}}-tab">

                                    <div class="container-fluid">
                                        <div class="row">

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    {{Form::label(
                                                        $lang->status=='default'?'status':'status_'.$lang->lang,
                                                        'وضعیت  *')
                                                    }}
                                                    {{ Form::select(
                                                        $lang->status=='default'?'status':'status_'.$lang->lang,
                                                        ['pending'=>'عدم انتشار','active'=>'انتشار'],
                                                        null,
                                                        array('class' =>
                                                        'form-control select2-show-search custom-select','required'))
                                                    }}
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                 <div class="form-group">
                                                    {{Form::label(
                                                        $lang->status=='default'?'word':'word_'.$lang->lang,
                                                         'عنوان ')
                                                        }}
                                                    {{Form::text(
                                                        $lang->status=='default'?'title':'title_'.$lang->lang,
                                                        null,
                                                        array('class' => 'form-control'))
                                                    }}
                                                </div>



                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <div class="col-md-6">
                                <div class="form-group">
                                    {{Form::label('slug', 'کد(فقط انگلیسی حروف کوچک،عدد،-) * ')}}
                                    {{Form::text('slug',
                                                null,
                                                array('class' => 'form-control text-left slug_input',
                                                'dir'=>'ltr','required'))
                                    }}
                                </div>
                            </div>
                        </div>


                        {{-- <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('photo', 'تصویر * ')}}
                                {{Form::file('photo', array('class' => 'dropify','data-height'=>'180','accept' => '.jpg,.jpeg,.webp','required'))}}
                            </div>
                            <p class="text-danger">_<small>حداکثر حجم تصویر 4MG می باشد</small></p>
                            <p class="text-danger">_<small>بهترین سایز تصویر معادل عرض 300 پیکسل در ارتفاع 280 پیکسل می باشد</small></p>
                            <p class="text-danger">_<small>فرمت تصویر فقط باید JPG,JPEG,WEBP باشد</small></p>
                        </div> --}}

                        <div class="col-md-12 text-left">
                            <hr/>
                            {{Form::submit('افزودن',array('class'=>'btn btn-primary'))}}
                        </div>
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
@endsection
