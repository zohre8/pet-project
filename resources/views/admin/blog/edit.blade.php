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

                <div class="card-body">
                    {{ Form::model($item,array('route' => array('admin.blog.update',$item->id),'id'=>'form_req', 'method' => 'PATCH','files'=>true)) }}
                    {{Form::hidden('id', $item->id)}}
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
                                <div class="tab-pane fade {{$lang->status=='default'?'show active':''}}  {{$lang->align=='ltr'?'ltr_tab':''}}" id="nav-{{$lang->lang}}" role="tabpanel" aria-labelledby="nav-{{$lang->lang}}-tab">
                                    <div class="container-fluid">
                                        <div class="row">

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    {{Form::label($lang->status=='default'?'status':'status_'.$lang->lang, 'وضعیت  *')}}
                                                    {{ Form::select($lang->status=='default'?'status':'status_'.$lang->lang, ['pending'=>'عدم انتشار','active'=>'انتشار'], read_lang($item,'status',$lang->lang), array('class' => 'form-control select2-show-search custom-select','required')) }}
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    {{Form::label($lang->status=='default'?'title':'title_'.$lang->lang, ' عنوان')}}
                                                    {{Form::text($lang->status=='default'?'title':'title_'.$lang->lang, read_lang($item,'title',$lang->lang), array('class' => 'form-control'))}}
                                                </div>
                                            </div>


                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    {{Form::label($lang->status=='default'?'author':'author_'.$lang->lang, ' نویسنده')}}
                                                    {{Form::text($lang->status=='default'?'author':'author_'.$lang->lang, read_lang($item,'author',$lang->lang), array('class' => 'form-control',))}}
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                {{Form::label(
                                                    $lang->status=='default'?'excerpt':'excerpt_'.$lang->lang,
                                                     'خلاصه مقاله')
                                                     }}
                                                <div class="form-group form-group-post">
                                                    {{Form::textarea(
                                                        $lang->status=='default'?'excerpt':'excerpt_'.$lang->lang,
                                                         read_lang($item,'excerpt',$lang->lang),
                                                        array('class' => 'form-control textarea_'.$lang->align))
                                                        }}
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                {{Form::label($lang->status=='default'?'text':'text_'.$lang->lang, 'متن مقاله')}}
                                                <div class="form-group form-group-post">
                                                    {{Form::textarea($lang->status=='default'?'text':'text_'.$lang->lang, read_lang($item,'text',$lang->lang), array('class' => 'form-control textarea_'.$lang->align))}}
                                                </div>
                                            </div>
                                            <div class="col-md-4 ">
                                                <div class="form-group">
                                                    {{Form::label($lang->status=='default'?'seo_title':'seo_title_'.$lang->lang, ' عنوان صفحه(سئو)')}}
                                                    {{Form::text($lang->status=='default'?'seo_title':'seo_title_'.$lang->lang,
                                                     read_lang($item,'seo_title',$lang->lang),
                                                    array('class' => 'form-control'))}}
                                                </div>
                                            </div>
                                            <div class="col-md-12 ">
                                                <div class="form-group">
                                                    {{Form::label($lang->status=='default'?'seo_key_word':'seo_key_word_'.$lang->lang, ' کلمات کلیدی(کلمات را وارد کنید و اینتر بزنید تا ثبت شود)')}}
                                                    {{Form::text($lang->status=='default'?'seo_key_word':'seo_key_word_'.$lang->lang,
                                                     read_lang($item,'seo_key_word',$lang->lang),
                                                     array('class' => 'form-control key_word'))}}
                                                </div>
                                            </div>
                                            <div class="col-md-12 ">
                                                <div class="form-group">
                                                    {{Form::label($lang->status=='default'?'seo_description':'seo_description_'.$lang->lang, ' توضیحات(سئو)')}}
                                                    {{Form::text($lang->status=='default'?'seo_description':'seo_description_'.$lang->lang,
                                                     read_lang($item,'seo_description',$lang->lang),
                                                    array('class' => 'form-control'))}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('category_id', 'دسته')}}
                                {{ Form::select(
                                     'category_id' ,
                                    $categories->pluck('title', 'id')->toArray(),
                                    $item->category_id,
                                    ['class' => 'form-control select2-show-search custom-select', 'placeholder' => 'انتخاب کنید', 'required']
                                ) }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group" id="photos">
                                {{Form::label('photo', 'تصویر * ')}}
                                {{Form::file('photo', array('class' => 'dropify','data-height'=>'180','accept' => '.jpg,.jpeg,.webp','id' => $item->photo ? $item->photo->id : 0,'data-default-file'=>$item->photo && is_file($item->photo->path)?url($item->photo->path):null))}}
                            </div>
                            <p class="text-danger">_<small>حداکثر حجم تصویر 4MG می باشد</small></p>
                            <p class="text-danger">_<small>بهترین سایز تصویر معادل عرض 300 پیکسل در ارتفاع 280 پیکسل می باشد</small></p>
                            <p class="text-danger">_<small>فرمت تصویر فقط باید JPG,JPEG,WEBP باشد</small></p>
                        </div>

                        <div class="col-md-12 text-left">
                            <hr/>
                            {{Form::submit('ویرایش',array('class'=>'btn btn-primary','onclick'=>"return confirm('برای ارسال فرم مطمئن هستید؟')"))}}
                        </div>
                    </div>
                    {{Form::close()}}
                </div>
            </div>
        </div>
    </div>


@endsection
