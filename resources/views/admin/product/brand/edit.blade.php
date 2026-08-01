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
                    {{ Form::model($item,array('route' => array('admin.product-brand.update',$item->id),'id'=>'form_req', 'method' => 'PATCH','files'=>true)) }}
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
                                <div class="tab-pane fade {{$lang->status=='default'?'show active':''}} {{$lang->align=='ltr'?'ltr_tab':''}}" id="nav-{{$lang->lang}}" role="tabpanel" aria-labelledby="nav-{{$lang->lang}}-tab">
                                <div class="container-fluid">
                                    <div class="row">
                                    <div class="col-md-4">
                                          <div class="form-group">
                                                {{Form::label($lang->status=='default'?'status':'status_'.$lang->lang, 'وضعیت  *')}}
                                                {{ Form::select($lang->status=='default'?'status':'status_'.$lang->lang, ['pending'=>'عدم انتشار','active'=>'انتشار'], read_lang($item,'status',$lang->lang), array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید',)) }}
                                            </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {{Form::label($lang->status=='default'?'title':'title_'.$lang->lang, 'عنوان')}}
                                            {{Form::text($lang->status=='default'?'title':'title_'.$lang->lang, read_lang($item,'title',$lang->lang), array('class' => 'form-control'))}}
                                        </div>
                                    </div>


                                    <div class="col-md-12">
                                        {{Form::label($lang->status=='default'?'description':'description_'.$lang->lang, 'توضیحات')}}
                                        <div class="form-group form-group-post">
                                        {{Form::textarea($lang->status=='default'?'description':'description_'.$lang->lang, null, array('class' => 'form-control textarea_'.$lang->align))}}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                        {{Form::label($lang->status=='default'?'meta_title':'meta_title_'.$lang->lang, ' عنوان صفحه(سئو)')}}
                                        {{Form::text($lang->status=='default'?'meta_title':'meta_title_'.$lang->lang, null, array('class' => 'form-control'))}}
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                        {{Form::label($lang->status=='default'?'key_word':'key_word_'.$lang->lang, ' کلمات کلیدی(کلمات را وارد کنید و اینتر بزنید تا ثبت شود)')}}
                                        {{Form::text($lang->status=='default'?'key_word':'key_word_'.$lang->lang, null, array('class' => 'form-control key_word'))}}
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                        {{Form::label($lang->status=='default'?'meta_description':'meta_description_'.$lang->lang, ' توضیحات(سئو)')}}
                                        {{Form::text($lang->status=='default'?'meta_description':'meta_description_'.$lang->lang, null, array('class' => 'form-control'))}}
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                </div>
                            @endforeach
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                {{Form::label('type', 'نوع ')}}
                                {{ Form::select('type', ['global'=>'جهانی','iranian'=>'ایرانی'], null, array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید',)) }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {{Form::label('slug', '* Slug')}}
                                    {{Form::text('slug', $item->slug, array('class' => 'form-control slug_input','readonly'))}}
                                </div>
                            </div>

                            <div class="col-md-4">
                                        <div class="form-group">
                                        {{Form::label('is_featured', 'برند برتر  *')}}
                                        {{ Form::select('is_featured', ['yes'=>'بله','no'=>'خیر'], null, array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید',)) }}
                                        </div>
                            </div>
                            <div class="col-md-6">
                           <div class="form-group" id="photos">
                                {{Form::label('photo', 'تصویر ')}}
                                {{Form::file('photo', array('class' => 'dropify','data-height'=>'180','accept' => '.jpg,.jpeg,.png,.webp','id' => $item->photo ? $item->photo->id : 0,'data-default-file'=>$item->photo && is_file($item->photo->path)?url($item->photo->path):null))}}
                            </div>
                            <p class="text-danger">_<small>حداکثر حجم تصویر 2Mb می باشد</small></p>
                            <p class="text-danger">_<small>بهترین سایز تصویر عرض 600 پیکسل در ارتفاع 400 پیکسل می باشد</small></p>
                            <p class="text-danger">_<small>فرمت تصویر فقط باید PNG,JPG,JPEG,WEBP باشد</small></p>
                            </div>

                            <div class="col-md-12 text-left">
                            <hr/>
                            {{Form::submit('ویرایش',array('class'=>'btn btn-primary','onclick'=>"return confirm('برای ارسال فرم مطمئن هستید؟')"))}}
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
