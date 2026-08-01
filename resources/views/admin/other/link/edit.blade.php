@extends('admin.layouts.app',['req'=>true,'editor'=>true])

@section('content')
<style>
    .ltr-input {
    direction: ltr;
    text-align: left;
}
</style>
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
                    {{ Form::model($item,array('route' => array('admin.land.update',$item->id),'id'=>'form_req', 'method' => 'PATCH')) }}
                    {{Form::hidden('id', $item->id)}}
                    <div class="row">
                        <nav class="w-100">
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                @foreach(tab_langs() as $lang)
                                    <button class="nav-link {{$lang->status=='default'?'active':''}}" id="nav-{{$lang->lang}}-tab" data-toggle="tab"
                                            data-target="#nav-{{$lang->lang}}" type="button" role="tab"
                                            aria-controls="nav-{{$lang->lang}}"
                                            aria-selected="false">{{$lang->lang}}</button>
                                @endforeach
                            </div>
                        </nav>
                        <div class="tab-content w-100" id="nav-tabContent">
                            @foreach(tab_langs() as $lang)
                                <div class="tab-pane fade {{$lang->status=='default'?'show active':''}} {{$lang->align=='ltr'?'ltr_tab':''}}"
                                     id="nav-{{$lang->lang}}" role="tabpanel"
                                     aria-labelledby="nav-{{$lang->lang}}-tab">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    {{Form::label($lang->status=='default'?'status':'status_'.$lang->lang, 'وضعیت')}}
                                                    {{ Form::select($lang->status=='default'?'status':'status_'.$lang->lang, ['pending'=>'عدم انتشار','active'=>'انتشار'], read_lang($item,'status',$lang->lang), array('class' => 'form-control select2-show-search','required')) }}
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    {{Form::label($lang->status=='default'?'title':'title_'.$lang->lang, 'عنوان')}}
                                                    {{Form::text($lang->status=='default'?'title':'title_'.$lang->lang, read_lang($item,'title',$lang->lang), array('class' => 'form-control'))}}
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    {{Form::label($lang->status=='default'?'title_footer':'title_footer_'.$lang->lang, 'عنوان در منو')}}
                                                    {{Form::text($lang->status=='default'?'title_footer':'title_footer_'.$lang->lang,  read_lang($item,'title_footer',$lang->lang), array('class' => 'form-control'))}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                           <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('link', '* link')}}
                                {{Form::text('link', $item->link, array('class' => 'form-control text-left ltr-input','required'))}}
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
                                {{Form::label('footer','نمایش در منو')}}
                                     {{Form::text('footer_show', 'خدمات مشتریان', array('class' => 'form-control ','readonly'))}}
                                 <input type="hidden" value="customer_service" name="footer">
                                {{-- {{ Form::select('footer', ['customer_service'=>'خدمات مشتریان','quick_links'=>'لینک سریع'], $item->footer, array('class' => 'form-control select2-show-search','required')) }} --}}
                            </div>
                        </div>

                        {{-- <div class="col-md-4">
                            <div class="form-group">

                                <div class="form-check d-flex align-items-center gap-2">
                                    {{ Form::checkbox(
                                        'faq',
                                        1,
                                        old('faq', $item->faq) == 1,
                                        [
                                            'class' => 'form-check-input mt-0',
                                            'id' => 'flexCheckDefault'
                                        ]
                                    ) }}

                                    <label class="form-check-label mb-0 mr-4" for="flexCheckDefault">
                                        پرسش و پاسخ متداول
                                    </label>
                                </div>

                            </div>
                        </div> --}}
                        <div class="col-md-12 text-left">
                            <hr/>
                            {{Form::submit('ویرایش',array('class'=>'btn btn-primary news_submit'))}}
                        </div>
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
@endsection
@push('in_tag_script')
<script>
    $(document).ready(function () {

    function toggleFooterType() {

        let location = $('.menu-location').first().val();

        if (location === 'footer') {
            $('#footer-type-box').show();
        } else {
            $('#footer-type-box').hide();
            $('.footer-location-type').val('').trigger('change');
        }

    }

    toggleFooterType();

    $(document).on('change', '.menu-location', function () {
        toggleFooterType();
    });

});
</script>
@endpush
