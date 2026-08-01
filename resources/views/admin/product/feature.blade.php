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
                    <form action="{{route('admin.product.feature.store',$product->id)}}" id="frm-req" method="post" >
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
                                                   {{Form::label('attribute_id', 'ویژگی ')}}
                                                    <select
                                                        name="attribute_id"
                                                        class="form-control variant-attribute select2-show-search">

                                                        <option value="">انتخاب کنید</option>

                                                            @foreach($attributes as $attr)

                                                                <option value="{{ $attr->id }}">
                                                                    {{ $attr->title }}
                                                                </option>

                                                            @endforeach

                                                    </select>

                                                </div>

                                                 <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>مقدار</label>
                                                        <select
                                                            name="attribute_item_id"
                                                            class="form-control variant-value select2-show-search">

                                                            <option value="">
                                                                ابتدا ویژگی را انتخاب کنید
                                                            </option>

                                                        </select>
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
                             @foreach($attribut_items as $key=>$productAttribute)
                                <tr>
                                    <td>{{$key+1}}</td>
                                     <td>
                                       {{-- {{ Form::model($productAttribute,array('route' => array('admin.product.feature.update',$productAttribute->id),'id'=>'form_req', 'method' => 'PATCH','files'=>true)) }} --}}

                                       <form action="{{route('admin.product.feature.update',$productAttribute->id)}}"
                                                  id="frm-req" method="post">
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
                                                                <div class="row mt-3">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                        {{Form::label($lang->status=='default'?'status':'status_'.$lang->lang, 'وضعیت  *')}}
                                                                        {{ Form::select($lang->status=='default'?'status':'status_'.$lang->lang, ['pending'=>'عدم انتشار','active'=>'انتشار'], $productAttribute->status, array('class' => 'form-control ','data-placeholder'=>'انتخاب کنید',)) }}
                                                                        </div>
                                                                    </div>

                                                                      <div class="col-md-4">
                                                                        <div class="form-group">
                                                                        {{ Form::label('attribute_id', 'ویژگی') }}
                                                                         <select name="attribute_id" class="form-control variant-attribute ">

                                                                            <option value="">
                                                                                انتخاب کنید
                                                                            </option>

                                                                            @foreach($attributes as $attribute)

                                                                                <option
                                                                                    value="{{ $attribute->id }}"
                                                                                    {{ $productAttribute->attribute_id == $attribute->id ? 'selected' : '' }} >
                                                                                    {{ $attribute->title }}
                                                                                </option>

                                                                            @endforeach

                                                                        </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label>مقدار</label>
                                                                            <select
                                                                                name="attribute_item_id"
                                                                                class="form-control variant-value ">

                                                                                @foreach($productAttribute->attributeItem->attribute->items as $item)

                                                                                    <option
                                                                                        value="{{ $item->id }}"
                                                                                        {{ $productAttribute->attribute_item_id == $item->id ? 'selected' : '' }}
                                                                                    >
                                                                                        {{ $item->title }}
                                                                                    </option>

                                                                                @endforeach

                                                                            </select>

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
                                        </form>

                                    </td>
                                    <td>
                                        <div class="d-flex">

                                                <a href="{{route('admin.product.feature.remove', $productAttribute->id)}}"
                                               class="action-btns1" data-toggle="tooltip"
                                               data-placement="top" title="حذف"
                                               onclick="return confirm('برای حذف مطمئن هستید؟')">
                                                <i class="feather feather-trash-2 text-danger"></i>
                                            </a>

                                        </div>
                                    </td>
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
<script>
     $(document).on('change','.variant-attribute',function(){

    let attribute_id = $(this).val();

    let valueSelect = $('.variant-value');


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
