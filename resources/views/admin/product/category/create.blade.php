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
                    {{ Form::open(array('route' => 'admin.product-category.store',
                    'method' => 'POST','id'=>'form_req','files'=>true))
                    }}
                    <div class="row">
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
                                <div class="tab-pane fade {{$lang->status=='default'?'show active':''}}
                                    {{$lang->align=='ltr'?'ltr_tab':''}}"
                                     id="nav-{{$lang->lang}}" role="tabpanel" aria-labelledby="nav-{{$lang->lang}}-tab">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    {{Form::label(
                                                        $lang->status=='default'?'status':'status_'.$lang->lang, 'وضعیت  *')
                                                    }}
                                                    {{ Form::select(
                                                        $lang->status=='default'?'status':'status_'.$lang->lang,
                                                        ['pending'=>'عدم انتشار','active'=>'انتشار'],
                                                        null,
                                                        array('class' => 'form-control select2-show-search custom-select',
                                                        'data-placeholder'=>'انتخاب کنید',))
                                                    }}
                                                </div>
                                            </div>
                                              <div class="col-md-8">
                                                <div class="form-group">
                                                    {{Form::label($lang->status=='default'?'title':'title_'.$lang->lang, 'عنوان')}}
                                                    {{Form::text($lang->status=='default'?'title':'title_'.$lang->lang, null, array('class' => 'form-control'))}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                          <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('slug', '* Slug')}}
                                {{Form::text('slug', null, array('class' => 'form-control slug_input','readonly'))}}
                            </div>
                        </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {{Form::label('parent_id', 'دسته پدر  *')}}

                                    <select id="parent_id"
                                            name="parent_id"
                                            class="form-control select2-show-search custom-select">
                                        <option value="0">دسته پدر</option>
                                        @foreach($cats as $id => $title)
                                                <option value="{{ $id }}">
                                                    {{ $title }}
                                                </option>
                                            @endforeach
                                    </select>


                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="form-group">
                                    {{Form::label('show_in_menu', 'نمایش در منو  *')}}
                                    {{ Form::select('show_in_menu',
                                        ['yes'=>'بله ','no'=>'خیر'],
                                        null,
                                        array('class' => 'form-control select2-show-search custom-select',
                                        'data-placeholder'=>'انتخاب کنید',)) }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {{Form::label('show_in_footer', 'نمایش در فوتر  *')}}
                                    {{ Form::select('show_in_footer',
                                        ['no'=>'خیر','yes'=>'بله '],
                                        null,
                                        array('class' => 'form-control select2-show-search custom-select',
                                        'data-placeholder'=>'انتخاب کنید',)) }}
                                </div>
                            </div>

                            <div class="col-md-4" id="show_in_page_box">
                                <div class="form-group">
                                    {{Form::label('show_in_page', 'نمایش در صفحه  *')}}
                                    {{ Form::select('show_in_page',
                                        ['no'=>'خیر','yes'=>'بله'],
                                        null,
                                        array('class' => 'form-control select2-show-search custom-select',
                                        'data-placeholder'=>'انتخاب کنید',)) }}
                                </div>
                            </div>
                        </div>

                         {{-- <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('slug', 'کد(فقط انگلیسی حروف کوچک،عدد،-) * ')}}
                                {{Form::text('slug',
                                             null,
                                             array('class' => 'form-control text-left slug_input',
                                             'dir'=>'ltr','required'))
                                }}
                            </div>
                        </div> --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    {{Form::label('photo', 'تصویر ')}}
                                    {{Form::file('photo',
                                                  array('class' => 'dropify',
                                                  'data-height'=>'180','accept' => '.jpg,.jpeg,.png,.webp'))
                                    }}
                                </div>
                                <p class="text-danger">_
                                    <small>حداکثر حجم تصویر 2Mb می باشد</small>
                                </p>
                                <p class="text-danger">_
                                    <small>بهترین سایز تصویر عرض 600 پیکسل در ارتفاع 400 پیکسل می
                                        باشد</small>
                                    </p>
                                <p class="text-danger">_
                                    <small>فرمت تصویر فقط باید PNG,JPG,JPEG,WEBP باشد</small>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group" id="photos">
                                    {{Form::label('icon', 'آیکون(منو)')}}
                                    {{Form::file('icon',
                                    array('class' => 'dropify',
                                    'data-height'=>'180',
                                    'accept' => '.png,.webp'))
                                    }}
                                </div>
                                <p class="text-danger">_
                                    <small>حداکثر حجم تصویر 256KB می باشد</small>
                                </p>
                                <p class="text-danger">_
                                    <small>برای دسته های اصلی حتما وارد شود</small>
                                </p>
                                <p class="text-danger">_
                                    <small>بهترین سایز تصویر عرض 100 پیکسل در ارتفاع 100 پیکسل می باشد</small>
                                </p>
                                <p class="text-danger">_
                                    <small>فرمت تصویر فقط باید WEBP,PNG باشد</small>
                                </p>
                            </div>
                        </div>

                        <div class="col-md-12 text-left">
                            <hr/>
                            {{Form::submit('افزودن',array('class'=>'btn btn-primary',
                            'onclick'=>"return confirm('برای ارسال فرم مطمئن هستید؟')"))
                            }}
                        </div>

                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
@endsection
@push('in_tag_script')
<script>
    $(function(){
        function toggleShowInPage(){

            if ($('#parent_id').val() == '0') {
                $('#show_in_page_box').show();
            } else {
                $('#show_in_page_box').hide();
            }
        }

         toggleShowInPage();

        $('#parent_id').on('change', function () {
            toggleShowInPage();
        });
    })
</script>
@endpush
