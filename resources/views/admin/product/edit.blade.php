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
                    {{ Form::model($item,array('route' => array('admin.product.update',$item->id),'id'=>'form_req', 'method' => 'PATCH','files'=>true)) }}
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
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                        {{Form::label($lang->status=='default'?'title_en':'title_en_'.$lang->lang, 'عنوان انگلیسی')}}
                                                        {{Form::text($lang->status=='default'?'title_en':'title_en_'.$lang->lang, read_lang($item,'title_en',$lang->lang), array('class' => 'form-control'))}}
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                {{Form::label($lang->status=='default'?'text':'text_'.$lang->lang, 'توضیحات')}}
                                                <div class="form-group form-group-post">
                                                    {{Form::textarea($lang->status=='default'?'text':'text_'.$lang->lang, read_lang($item,'description',$lang->lang), array('class' => 'form-control textarea_'.$lang->align))}}
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                {{Form::label($lang->status=='default'?'review':'review_'.$lang->lang, 'نقد و بررسی')}}
                                                <div class="form-group form-group-post">
                                                    {{Form::textarea($lang->status=='default'?'review':'review_'.$lang->lang, read_lang($item,'review',$lang->lang), array('class' => 'form-control textarea_'.$lang->align))}}
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    {{Form::label($lang->status=='default'?'title_page':'title_page_'.$lang->lang, ' عنوان صفحه(سئو)')}}
                                                    {{Form::text($lang->status=='default'?'title_page':'title_page_'.$lang->lang, read_lang($item,'seo_title',$lang->lang), array('class' => 'form-control'))}}
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    {{Form::label($lang->status=='default'?'key_word':'key_word_'.$lang->lang, ' کلمات کلیدی(کلمات را وارد کنید و اینتر بزنید تا ثبت شود)')}}
                                                    {{Form::text($lang->status=='default'?'key_word':'key_word_'.$lang->lang, read_lang($item,'seo_keywords',$lang->lang), array('class' => 'form-control key_word'))}}
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    {{Form::label($lang->status=='default'?'description':'description_'.$lang->lang, ' توضیحات(سئو)')}}
                                                    {{Form::text($lang->status=='default'?'description':'description_'.$lang->lang, read_lang($item,'seo_description',$lang->lang), array('class' => 'form-control'))}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>



    {{-- دسته اصلی --}}
    <div class="col-md-4">
        <div class="form-group">
            <label for="parent_category">دسته اصلی</label>

            <select
                id="parent_category"
                name="parent_category[]"
                class="form-control select2-show-search"
                multiple
            >
                @foreach($cats as $cat)
                    @if(is_null($cat->parent_id))
                        <option
                            value="{{ $cat->id }}"
                            {{ in_array((int)$cat->id, $selectedCategoryIds ?? []) ? 'selected' : '' }}
                        >
                            {{ $cat->title }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>
    </div>

    {{-- زیر دسته --}}
    <div class="col-md-4" id="child_box" style="display:none;">
        <div class="form-group">
            <label for="child_category">زیر دسته</label>

            <select
                id="child_category"
                name="child_category[]"
                class="form-control select2-show-search"
                multiple
            ></select>
        </div>
    </div>

    {{-- زیر دسته دوم --}}
    <div class="col-md-4" id="last_box" style="display:none;">
        <div class="form-group">
            <label for="last_category">زیر دسته دوم</label>

            <select
                id="last_category"
                name="last_category[]"
                class="form-control select2-show-search"
                multiple
            ></select>
        </div>
    </div>



<input
    type="hidden"
    name="category_ids"
    id="category_ids"
    value="{{ json_encode($selectedCategoryIds ?? []) }}"
>
                        @if(count($brands))
                            <div class="col-md-6">
                                <div class="form-group">
                                    {{ Form::label('brand','برند') }}
                                    {{ Form::select(
                                        'brand',
                                        $brands->pluck('title','id'),
                                        $item->brand_id,
                                        [
                                            'class'=>'form-control select2-show-search'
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
                                    $item->tags,
                                    [
                                        'class'=>'form-control select2-show-search',
                                        'multiple'
                                    ]
                                ) }}

                            </div>
                        </div>

                        @endif

                        <div class="col-md-4">
                                <div class="form-group">
                                    {{Form::label('slug', '* Slug')}}
                                    {{Form::text('slug', $item->slug, array('class' => 'form-control slug_input','readonly'))}}
                                </div>
                            </div>
                             <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('discount', ' امکان دسترسی سریع ؟')}}
                               {{ Form::select('fast_shipping', ['yes'=>'بله','no'=>'خیر'], $item->fast_shipping, array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید',)) }}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('available', 'موجود در انبار *')}}
                                {{Form::number('stock', $item->stock, array(
                                    'class' => 'form-control',
                                    'id'=>'totalStock',
                                    'readonly'=>true
                                ))}}

                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                {{Form::label('min_stock', 'نقطه سفارش *')}}
                                {{Form::number('min_stock',$item->min_stock, array('class' => 'form-control' ,'id'=>'totalminStock',
                                    'readonly'=>true))}}

                            </div>
                        </div>
                         <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4>تنوع‌های محصول</h4>

                                <button type="button" class="btn btn-success" id="addVariant">
                                    <i class="fa fa-plus"></i>
                                    افزودن تنوع
                                </button>
                            </div>

                            <div id="variantBox">
                                @foreach($variants as $key=>$variantItem)


                                    <div class="card mb-3 variant-item">
                                        <div class="card-body">
                                            <input type="hidden" name="variants[{{$key}}][id]" value="{{$variantItem->id}}">
                                            <div class="d-flex justify-content-between mb-3">
                                                <h5>تنوع {{ $key+1 }}</h5>

                                                <button type="button" class="btn btn-danger btn-sm removeVariant">
                                                    حذف
                                                </button>
                                            </div>


                                            <div class="row">

                                                <div class="col-md-2">
                                                    <label>ویژگی</label>
                                                    {{-- <select
                                                        name="variants[{{$key}}][attribute_id]"
                                                        class="form-control variant-attribute">

                                                        <option value="">انتخاب کنید</option>

                                                        @foreach($attributes as $attr)

                                                            <option value="{{ $attr->id }}"
                                                                {{ $variantItem->attribute_id == $attr->id ? 'selected' : '' }}>
                                                                {{ $attr->title }}
                                                            </option>

                                                        @endforeach

                                                    </select> --}}
                                                    <input type="text"
                                                        name="variants[{{$key}}][title]"
                                                        value="{{$variantItem->title}}"
                                                        class="form-control">
                                                </div>
                                                <div class="col-md-2">
                                                    <label>مقدار</label>

                                                    <input
                                                        type="text"
                                                        name="variants[{{$key}}][value]"
                                                        value="{{$variantItem->value}}"
                                                        placeholder="مثال: اسمال(s) مناسب برای سگ و گربه..."
                                                        class="form-control">

                                                    {{-- <select
                                                        name="variants[{{$key}}][attribute_item_id]"
                                                        class="form-control variant-value">

                                                     <option value="">انتخاب کنید</option>

                                                        @if($variantItem->attribute)

                                                            @foreach($variantItem->attribute->items as $attributeItem)

                                                                <option value="{{ $attributeItem->id }}"
                                                                    {{ $variantItem->attribute_item_id == $attributeItem->id ? 'selected' : '' }}>

                                                                    {{ $attributeItem->title }}

                                                                </option>

                                                            @endforeach

                                                        @endif

                                                    </select> --}}
                                                </div>


                                                <div class="col-md-2">
                                                    <label>قیمت</label>
                                                    <input type="number"
                                                        name="variants[{{$key}}][price]"
                                                       value="{{$variantItem->price}}"
                                                        class="form-control">
                                                </div>

                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>قیمت ویژه</label>
                                                        <input
                                                            type="number"
                                                            name="variants[{{$key}}][price_vip]"
                                                            value="{{$variantItem->vip_price}}"
                                                            class="form-control">
                                                    </div>
                                                </div>


                                                <div class="col-md-2">
                                                    <label>موجودی</label>
                                                    <input  type="number"
                                                            name="variants[{{$key}}][stock]"
                                                            value="{{$variantItem->stock}}"
                                                            class="form-control variant-stock">
                                                </div>


                                                <div class="col-md-2">
                                                    <label>نقطه سفارش</label>
                                                    <input type="number"
                                                        name="variants[{{$key}}][low_stock_limit]"
                                                        value="{{$variantItem->low_stock_limit}}"
                                                        class="form-control variant-minstock">
                                                </div>


                                            </div>

                                        </div>
                                    </div>
                                @endforeach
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
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="form-group">
                                    {{Form::label('photos', ' تصاویر')}}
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
                        @if($item->gallery && $item->gallery->count())
                            <div class="col-md-12">
                                <div class="container-fluid">
                                    <div class="row">
                                        @foreach($item->gallery as $photo)
                                            <div class="col-md-3 col-sm-6">
                                                <div class="img_box_photos">
                                                    <img src="{{url($photo->path)}}" alt="{{$item->title}}">
                                                    <a href="{{route('admin.pic.delete',$photo->id)}}"
                                                       onclick="return confirm('برای حذف مطمئن هستید؟')"
                                                       class="photo_destroy file_delete" data-toggle="tooltip" data-placement="top"
                                                       title="حذف">×</a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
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
@push('in_tag_script')
<script>
$(document).ready(function () {

    const allCategories = @json($allCategories ?? []);
    const selectedIds = @json($selectedCategoryIds ?? []).map(Number);

    function getCategoryLevels() {

        let level1 = [];
        let level2 = [];
        let level3 = [];

        selectedIds.forEach(function (id) {

            const cat = allCategories.find(function (item) {
                return Number(item.id) === Number(id);
            });

            if (!cat) return;
            if (cat.parent_id === null) {

                level1.push(Number(cat.id));

                return;
            }

            const parent = allCategories.find(function (item) {
                return Number(item.id) === Number(cat.parent_id);
            });

            if (!parent) return;
            if (parent.parent_id === null) {

                level2.push(Number(cat.id));

                return;
            }

            level3.push(Number(cat.id));
        });

        return {
            level1: level1,
            level2: level2,
            level3: level3
        };
    }

    function loadChildren(ids, selectId, boxId, selectedIds, callback) {

        if (!ids || ids.length === 0) {

            $(selectId).empty().trigger('change');
            $(boxId).hide();

            if (callback) {
                callback([]);
            }

            return;
        }

        $.ajax({

            url: "{{ route('admin.category.children') }}",

            type: "GET",

            data: {
                'ids[]': ids
            },

            success: function (res) {

                $(selectId).empty();

                if (res && res.length > 0) {

                    $.each(res, function (index, item) {

                        const isSelected =
                            selectedIds &&
                            selectedIds.includes(Number(item.id));

                        $(selectId).append(
                            $('<option>', {
                                value: item.id,
                                text: item.title,
                                selected: isSelected
                            })
                        );

                    });

                    $(boxId).show();

                    $(selectId).trigger('change.select2');

                } else {

                    $(boxId).hide();
                }

                if (callback) {
                    callback(res || []);
                }
            },

            error: function () {

                $(boxId).hide();

                if (callback) {
                    callback([]);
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

        ids = [...new Set(ids.map(Number))];

        $('#category_ids').val(JSON.stringify(ids));
    }

    $('#parent_category').on('change', function () {

        const ids = ($(this).val() || []).map(Number);

        $('#child_category')
            .empty()
            .trigger('change');

        $('#last_category')
            .empty()
            .trigger('change');

        $('#last_box').hide();

        if (ids.length === 0) {

            $('#child_box').hide();

            updateCategoryIds();

            return;
        }

        loadChildren(
            ids,
            '#child_category',
            '#child_box',
            []
        );

        updateCategoryIds();
    });

    $('#child_category').on('change', function () {

        const ids = ($(this).val() || []).map(Number);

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
            '#last_box',
            []
        );

        updateCategoryIds();
    });

    $('#last_category').on('change', function () {

        updateCategoryIds();

    });

    const levels = getCategoryLevels();


    $('#parent_category')
        .val(levels.level1.map(String))
        .trigger('change.select2');

    if (levels.level1.length > 0) {

        loadChildren(
            levels.level1,
            '#child_category',
            '#child_box',
            levels.level2,

            function () {

                if (levels.level2.length > 0) {

                    loadChildren(
                        levels.level2,
                        '#last_category',
                        '#last_box',
                        levels.level3,

                        function () {

                            updateCategoryIds();

                        }
                    );

                } else {

                    updateCategoryIds();
                }
            }
        );

    } else {

        updateCategoryIds();
    }

    function calculateTotalStock() {

        let total = 0;
        let minTotal = 0;

        $('.variant-stock').each(function () {
            total += parseInt($(this).val()) || 0;
        });

        $('.variant-minstock').each(function () {
            minTotal += parseInt($(this).val()) || 0;
        });

        $('#totalStock').val(total);
        $('#totalminStock').val(minTotal);
    }


    $(document).on('input', '.variant-stock, .variant-minstock', function () {
        calculateTotalStock();
    });


    calculateTotalStock();


    let variantIndex = {{ count($variants) }};


    $('#addVariant').on('click', function () {

        let html = `
            <div class="card mb-3 variant-item">

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">

                        <h5>تنوع ${variantIndex + 1}</h5>

                        <button
                            type="button"
                            class="btn btn-danger btn-sm removeVariant">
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
                                    placeholder="مثال: سایز"
                                    class="form-control">

                            </div>
                        </div>


                        <div class="col-md-2">
                            <div class="form-group">

                                <label>مقدار</label>

                                <input
                                    type="text"
                                    name="variants[${variantIndex}][value]"
                                    placeholder="مثال: Small"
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
                                    name="variants[${variantIndex}][stock]"
                                    value="0"
                                    class="form-control variant-stock">

                            </div>
                        </div>


                        <div class="col-md-2">
                            <div class="form-group">

                                <label>نقطه سفارش</label>

                                <input
                                    type="number"
                                    name="variants[${variantIndex}][low_stock_limit]"
                                    value="5"
                                    class="form-control variant-minstock">

                            </div>
                        </div>

                    </div>

                </div>
            </div>
        `;

        $('#variantBox').append(html);

        variantIndex++;

        calculateTotalStock();
    });


    $(document).on('click', '.removeVariant', function () {

        $(this)
            .closest('.variant-item')
            .remove();

        calculateTotalStock();
    });

});
</script>
@endpush
