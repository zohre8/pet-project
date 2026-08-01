@extends('admin.layouts.app',['req'=>true,'editor'=>true,'file_upload'=>true])

@section('content')
<style>
.value-box{
    display:none;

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
                    <form action="{{route('admin.product.service.store',$product->id)}}" id="frm-req" method="post" >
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
                                                   {{Form::label('attribute_id', 'سرویس ها ')}}
                                                    <select name="service_product_id"id="service_id"
                                                            class="form-control service_id" required>
                                                        <option value="">یکی از سرویس های زیر را انتخاب کنید</option>
                                                        @foreach($services as $item)
                                                            <option  data-input-type="{{ $item->type }}" value="{{$item->id}}" {{old('service_id')==$item->id?'selected':''}}> {{ read_lang($item, 'title', lang_admin()) }}</option>
                                                        @endforeach
                                                    </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="value-box">
                                         <div class="container-fluid">
                                            <div class="row">
                                                 <div class="col-md-6">
                                                        <div class="month-box" style="display:none">
                                                            <div class="form-group">
                                                                <label>مدت</label>
                                                                <select name="service_product_items" class="form-control month-select">
                                                                    <option value="">در حال بارگذاری...</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            {{Form::label('value','مقدار')}}
                                                            {{ Form::text('value', null, array('class' => 'form-control text-right value-input')) }}
                                                            <input type="hidden" value="{{ $product->id  }}" name="prouduct_id">
                                                        </div>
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
                          <table class="table table-vcenter text-wrap table-bordered border-bottom">
                            <thead>
                                <tr>
                                    <th width="50">#</th>
                                    <th>سرویس محصول</th>
                                    <th width="80">عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($service_items as $key => $item)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>
                                            @if($item->service->type == 'none')
                                                <div class="box-sh p-3">
                                                    {{ read_lang($item->service,'title',lang_admin()) }}

                                                    <span class="badge badge-success mr-2">
                                                       بدون مقدار
                                                    </span>
                                                </div>
                                            @else
                                            <div class="container-fluid box-sh">
                                                <form action="{{ route('admin.product.service.update',$item->id) }}" method="post">
                                                    @csrf
                                                    <div class="tab-content">
                                                        <div class="tab-pane fade show active" >
                                                            <div class="row mt-3">
                                                                <div class="col-md-3">
                                                                    <div class="form-group">

                                                                        {{Form::label('status', 'وضعیت')}}
                                                                        {{ Form::select('status', ['pending'=>'عدم انتشار','active'=>'انتشار'], $item->status, array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید',)) }}


                                                                    </div>
                                                                </div>

                                                                <div class="col-md-5">
                                                                     {{ read_lang($item->service,'title',lang_admin()) }}

                                                                    <input type="hidden" name="service_product_id" value="{{ $item->service_product_id  }}">
                                                                    <input type="hidden" name="prouduct_id" value="{{ $item->prouduct_id  }}">

                                                                    @if($item->service->type == 'month')
                                                                        <select class="form-control" name="service_product_item_id">
                                                                            @foreach($item->service->serviceItems as $month)
                                                                                <option
                                                                                    value="{{ $month->id }}"
                                                                                    {{ $item->service_product_item_id == $month->id ? 'selected' : '' }}>
                                                                                    {{ read_lang($month,'value',lang_admin()) }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    @elseif($item->service->type == 'text')
                                                                        <textarea class="form-control" name="value" rows="4">{{ $item->value }}</textarea>
                                                                    @else
                                                                        <input type="text" class="form-control"
                                                                            name="value" value="{{ $item->value }}">
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-3 text-left">
                                                                    <button type="submit"
                                                                            class="action-btns1"
                                                                            onclick="return confirm('برای ویرایش مطمئن هستید؟')">

                                                                        <i class="feather feather-edit-2 text-success"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </form>
                                            </div>
                                            @endif
                                        </td>
                                        <td>

                                            <a href="{{ route('admin.product.service.remove',['id'=>$item->id]) }}"
                                            class="action-btns1"
                                            onclick="return confirm('برای حذف مطمئن هستید؟')">

                                                <i class="feather feather-trash-2 text-danger"></i>

                                            </a>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('in_tag_script')
<script>
$(document).on('change', '.service_id', function () {

    let serviceId = $(this).val();
    let inputType = $(this).find(':selected').data('input-type');

    let tab = $(this).closest('.tab-pane');

    let valueBox = tab.find('.value-box');
    let monthBox = tab.find('.month-box');
    let monthSelect = tab.find('.month-select');
    let valueInput = tab.find('.value-input');

    // ابتدا همه را مخفی کن
    valueBox.hide();
    monthBox.hide();
    valueInput.closest('.form-group').hide();

    if (inputType === 'none') {
        return;
    }

    valueBox.show();

    if (inputType === 'month') {

        monthBox.show();

        monthSelect.html('<option>در حال بارگذاری...</option>');

        $.ajax({
            url: "{{ route('admin.product.service.months', ':id') }}".replace(':id', serviceId),
            type: "GET",
            success: function (res) {

                monthSelect.empty();
                monthSelect.append('<option value="">انتخاب کنید</option>');

                $.each(res, function (i, item) {

                    monthSelect.append(
                        '<option value="' + item.id + '">' + item.value + '</option>'
                    );

                });

            }
        });

    } else {

        valueInput.closest('.form-group').show();

    }

});
</script>
@endpush
