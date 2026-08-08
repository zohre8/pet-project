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
          {{ Form::open(array('route' => 'admin.product.store', 'method' => 'POST','id'=>'form_req','files'=>true)) }}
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
                                {{Form::label($lang->status=='default'?'title':'title_'.$lang->lang, 'عنوان')}}
                                {{Form::text($lang->status=='default'?'title':'title_'.$lang->lang, null, array('class' => 'form-control'))}}
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                                {{Form::label($lang->status=='default'?'title_en':'title_en_'.$lang->lang, 'عنوان انگلیسی')}}
                                {{Form::text($lang->status=='default'?'title_en':'title_en_'.$lang->lang, null, array('class' => 'form-control'))}}
                          </div>
                        </div>
                        <div class="col-md-12">
                          {{Form::label($lang->status=='default'?'text':'text_'.$lang->lang, 'توضیحات')}}
                          <div class="form-group form-group-post">
                            {{Form::textarea($lang->status=='default'?'text':'text_'.$lang->lang, null, array('class' => 'form-control textarea_'.$lang->align))}}
                          </div>
                        </div>
                        <div class="col-md-12">
                          {{Form::label($lang->status=='default'?'review':'review_'.$lang->lang, 'نقد و بررسی')}}
                          <div class="form-group form-group-post">
                            {{Form::textarea($lang->status=='default'?'review':'review_'.$lang->lang, null, array('class' => 'form-control textarea_'.$lang->align))}}
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            {{Form::label($lang->status=='default'?'title_page':'title_page_'.$lang->lang, ' عنوان صفحه(سئو)')}}
                            {{Form::text($lang->status=='default'?'title_page':'title_page_'.$lang->lang, null, array('class' => 'form-control'))}}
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
                            {{Form::label($lang->status=='default'?'description':'description_'.$lang->lang, ' توضیحات(سئو)')}}
                            {{Form::text($lang->status=='default'?'description':'description_'.$lang->lang, null, array('class' => 'form-control'))}}
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    {{Form::label('slug', '* Slug')}}
                    {{Form::text('slug', null, array('class' => 'form-control slug_input','readonly'))}}
                </div>
             </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="parent_category">دسته اصلی</label>

                        <select id="parent_category"
                                class="form-control select2-show-search"
                                multiple>

                            @foreach($cats as $cat)

                                @if($cat->parent_id == null)

                                    <option value="{{ $cat->id }}">
                                        {{ $cat->title }}
                                    </option>

                                @endif

                            @endforeach

                        </select>
                    </div>
                </div>
                <div class="col-md-4" id="child_box" style="display:none;">
                    <div class="form-group">

                        <label for="child_category">زیر دسته</label>

                        <select id="child_category"
                                class="form-control select2-show-search"
                                multiple>
                        </select>

                    </div>
                </div>
                <div class="col-md-4" id="last_box" style="display:none;">
                    <div class="form-group">

                        <label for="last_category">زیر دسته دوم</label>

                        <select id="last_category"
                                class="form-control select2-show-search"
                                multiple>
                        </select>

                    </div>
                </div>
            </div>
            <input type="hidden" name="category_ids" id="category_ids">


            <div class="row">

              @if(count($brands))
                  <div class="col-md-6">
                      <div class="form-group">

                          {{ Form::label('tags',' برند') }}

                          {{ Form::select(
                              'brand',
                              $brands->pluck('title','id'),
                              null,
                              [
                                  'class'=>'form-control select2-show-search',
                              ]
                          ) }}

                      </div>
                  </div>
              @endif
              @if(count($tags))
                  <div class="col-md-6">
                      <div class="form-group">

                          {{ Form::label('tags','تگ ها') }}

                          {{ Form::select(
                              'tags[]',
                              $tags->pluck('title','id'),
                              null,
                              [
                                  'class'=>'form-control select2-show-search',
                                  'multiple',
                                  'id'=>'tags'
                              ]
                          ) }}

                      </div>
                  </div>
              @endif

                         <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('discount', ' امکان دسترسی سریع ؟')}}
                               {{ Form::select('fast_shipping', ['yes'=>'بله','no'=>'خیر'], null, array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید',)) }}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('available', 'موجود در انبار *')}}
                                {{Form::number('stock', 0, array('class' => 'form-control','id'=>'totalStock',
                                    'readonly'=>true))}}

                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('min_stock', 'نقطه سفارش *')}}
                                {{Form::number('min_stock', 0, array('class' => 'form-control','id'=>'totalminStock',
                                    'readonly'=>true))}}

                            </div>
                        </div>

                        <hr>

                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4>تنوع‌های محصول</h4>

                                <button type="button" class="btn btn-success" id="addVariant">
                                    <i class="fa fa-plus"></i>
                                    افزودن تنوع
                                </button>
                            </div>

                            <div id="variantBox"></div>
                        </div>

            </div>
            <div class="col-md-6">
              <div class="form-group">
                {{Form::label('photo', 'تصویر * ')}}
                {{Form::file('photo', array('class' => 'dropify','data-height'=>'180','accept' => '.jpg,.jpeg,.png,.webp','required'))}}
              </div>
              <p class="text-danger">_<small>حداکثر حجم تصویر 2Mb می باشد</small></p>
              <p class="text-danger">_<small>بهترین سایز تصویر عرض 600 پیکسل در ارتفاع 400 پیکسل می باشد</small></p>
              <p class="text-danger">_<small>فرمت تصویر فقط باید PNG,JPG,JPEG,WEBP باشد</small></p>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <div class="form-group">
                  {{Form::label('photos','تصاویر')}}
                  <div class="input-group mb-5 file-browser">
                    <input type="text" class="form-control browse-file" placeholder="تصاویر خود را جهت آپلود انتخاب نمایید" readonly>
                    <label class="input-group-append">
                        <span class="btn btn-primary">
                            انتخاب
                            {{Form::file('photos[]', array('class' => 'file-browserinput d-none','accept' => '.jpg,.png,.jpeg,.webp','multiple'))}}
                        </span>
                    </label>
                  </div>
                </div>
              </div>
              <p class="text-danger">_<small>حداکثر حجم هر تصویر 4Mb می باشد</small></p>
              <p class="text-danger">_<small>بهترین سایز تصویر ارتفاع و عرض کوچکتر از 1400 پیکسل باشد</small></p>
              <p class="text-danger">_<small>فرمت تصویر فقط باید PNG,JPG,JPEG,WEBP باشد</small></p>
            </div>
            <div class="col-md-12 text-left">
              <hr/>
              {{Form::submit('افزودن',array('class'=>'btn btn-primary','onclick'=>"return confirm('برای ارسال فرم مطمئن هستید؟')"))}}
            </div>

          {{ Form::close() }}
        </div>
      </div>
    </div>
  </div>
@endsection
@push('in_tag_script')
<script>
// $(document).ready(function () {

//     $('#parent_category').on('change', function () {

//         let id = $(this).val();

//         $('#category_id').val(id);

//         $('#child_category').html('<option value="">انتخاب کنید</option>');
//         $('#last_category').html('<option value="">انتخاب کنید</option>');

//         $('#child_box').hide();
//         $('#last_box').hide();

//         if (id == '') {
//             return;
//         }

//         $.ajax({
//             url: "{{ route('admin.category.children') }}",
//             type: "GET",
//             data: {
//                 id: id
//             },
//             success: function (res) {

//                 if (res.length > 0) {

//                     $('#child_box').show();

//                     $.each(res, function (index, item) {
//                         $('#child_category').append(
//                             '<option value="' + item.id + '">' + item.title + '</option>'
//                         );
//                     });

//                 }

//             }
//         });

//     });


//     $('#child_category').on('change', function () {

//         let id = $(this).val();

//         if (id != '') {
//             $('#category_id').val(id);
//         }

//         $('#last_category').html('<option value="">انتخاب کنید</option>');
//         $('#last_box').hide();

//         if (id == '') {
//             return;
//         }

//         $.ajax({
//             url: "{{ route('admin.category.children') }}",
//             type: "GET",
//             data: {
//                 id: id
//             },
//             success: function (res) {

//                 if (res.length > 0) {

//                     $('#last_box').show();

//                     $.each(res, function (index, item) {
//                         $('#last_category').append(
//                             '<option value="' + item.id + '">' + item.title + '</option>'
//                         );
//                     });

//                 }

//             }
//         });

//     });


//     $('#last_category').on('change', function () {

//         let id = $(this).val();

//         if (id != '') {
//             $('#category_id').val(id);
//         }

//     });

// });

$(document).ready(function () {

    $('#parent_category').on('change', function () {

        let ids = $(this).val() || [];

        $('#child_category')
            .empty()
            .trigger('change');

        $('#last_category')
            .empty()
            .trigger('change');

        $('#child_box').hide();
        $('#last_box').hide();

        if (ids.length === 0) {
            updateCategoryIds();
            return;
        }

        loadChildren(
            ids,
            '#child_category',
            '#child_box'
        );

        updateCategoryIds();
    });


    $('#child_category').on('change', function () {

        let ids = $(this).val() || [];

        $('#last_category')
            .empty()
            .trigger('change');

        $('#last_box').hide();

        if (ids.length === 0) {
            updateCategoryIds();
            return;
        }

        loadChildren(
            ids,
            '#last_category',
            '#last_box'
        );

        updateCategoryIds();
    });


    $('#last_category').on('change', function () {

        updateCategoryIds();

    });


 function loadChildren(ids, selectId, boxId) {

    $.ajax({

        url: "{{ route('admin.category.children') }}",

        type: "GET",

        data: {
            'ids[]': ids
        },

        success: function (res) {

            if (res.length > 0) {

                $(boxId).show();

                $.each(res, function (index, item) {

                    $(selectId).append(
                        $('<option>', {
                            value: item.id,
                            text: item.title
                        })
                    );

                });

                $(selectId).trigger('change.select2');
            }

        }

    });

}

    function updateCategoryIds() {

        let level1 = $('#parent_category').val() || [];
        let level2 = $('#child_category').val() || [];
        let level3 = $('#last_category').val() || [];

        let ids = [
            ...level1,
            ...level2,
            ...level3
        ];

        // حذف موارد تکراری
        ids = [...new Set(ids)];

        $('#category_ids').val(JSON.stringify(ids));

    }

});

   //#addVariant


    function calculateTotalStock() {

        let total = 0;
        let mintotal=0;

        $('.variant-stock').each(function(){

            total += parseInt($(this).val()) || 0;

        });

        $('.variant-minstock').each(function(){

            mintotal += parseInt($(this).val()) || 0;

        });

        $('#totalStock').val(total);

        $('#totalminStock').val(mintotal);
    }

    document.addEventListener('input', function(e){

        if(
            e.target.classList.contains('variant-stock') ||
            e.target.classList.contains('variant-minstock')
        ){
            calculateTotalStock();
        }
    });


    calculateTotalStock();
  let variantIndex = 0;

  $('#addVariant').click(function () {

      let html = `
      <div class="card mb-3 variant-item">
          <div class="card-body">

              <div class="d-flex justify-content-between mb-3">
                  <h5>تنوع ${variantIndex + 1}</h5>

                  <button type="button" class="btn btn-danger btn-sm removeVariant">
                      حذف
                  </button>
              </div>

              <div class="row">

                  <div class="col-md-2">
                      <div class="form-group">
                          <label>ویژگی</label>
                          <input
                              type="text"
                              name="variants[${variantIndex}][title]"
                              placeholder="مثال: سایز،..."
                              class="form-control">
                      </div>
                  </div>

                  <div class="col-md-2">
                    <div class="form-group">
                        <label>مقدار</label>
                         <input
                              type="text"
                              name="variants[${variantIndex}][value]"
                              placeholder="مثال: اسمال(s) مناسب برای سگ و گربه..."
                              class="form-control">
                    </div>
                </div>

                  <div class="col-md-2">
                      <div class="form-group">
                          <label>قیمت</label>
                          <input
                              type="number"
                              name="variants[${variantIndex}][price]"
                              value="0"
                              class="form-control">
                      </div>
                  </div>

                  <div class="col-md-2">
                      <div class="form-group">
                          <label>قیمت ویژه</label>
                          <input
                              type="number"
                              name="variants[${variantIndex}][price_vip]"
                               value="0"
                              class="form-control">
                      </div>
                  </div>

                  <div class="col-md-2">
                      <div class="form-group">
                          <label>موجودی</label>
                          <input
                              type="number"
                              value="0"
                              name="variants[${variantIndex}][stock]"
                              class="form-control variant-stock">
                      </div>
                  </div>

                  <div class="col-md-2">
                      <div class="form-group">
                          <label>نقطه سفارش</label>
                          <input
                              type="number"
                              value="5"
                              name="variants[${variantIndex}][low_stock_limit]"
                              class="form-control variant-minstock">
                      </div>
                  </div>


              </div>

          </div>
      </div>`;

      $('#variantBox').append(html);

      variantIndex++;
       calculateTotalStock();
  });


  $(document).on('click','.removeVariant',function(){

      $(this).closest('.variant-item').remove();
         calculateTotalStock();
  });
//change variant
  $(document).on('change','.variant-attribute',function(){

    let attribute_id = $(this).val();

    let valueSelect = $(this)
        .closest('.variant-item')
        .find('.variant-value');


    valueSelect.html(
        '<option value="">در حال دریافت...</option>'
    );


    if(attribute_id == ''){
        valueSelect.html(
            '<option value="">انتخاب کنید</option>'
        );
        return;
    }


    $.ajax({

        url: "{{ route('admin.attribute.items') }}",

        type:"GET",

        data:{
            attribute_id: attribute_id
        },

        success:function(res){

            valueSelect.html(
                '<option value="">انتخاب کنید</option>'
            );


            $.each(res,function(index,item){

                valueSelect.append(
                    `
                    <option value="${item.id}">
                        ${item.title}
                    </option>
                    `
                );

            });

        }

    });

});
</script>
@endpush

