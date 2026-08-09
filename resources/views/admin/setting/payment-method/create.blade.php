@extends('admin.layouts.app',['req'=>true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="card-title">{{$title}}</h4>
                </div>
                <hr>
                <div class="card-body">
                    {{ Form::open(array('route' => 'admin.payment-method.store', 'method' => 'POST','id'=>'form_req')) }}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('title', 'عنوان *')}}
                                {{Form::text('title', null, array('class' => 'form-control'))}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('key', 'کلید درگاه *')}}
                                @if($availableKeys->isNotEmpty())
                                    {{ Form::select('key', $availableKeys->combine($availableKeys), null, array('class' => 'form-control select2-show-search custom-select','data-placeholder'=>'انتخاب کنید')) }}
                                @else
                                    <p class="text-danger font-13">همه درگاه‌های پیاده‌سازی‌شده قبلا ثبت شده‌اند.</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('type', 'نوع روش پرداخت *')}}
                                {{ Form::select('type', ['gateway'=>'درگاه پرداخت آنلاین','wallet'=>'کیف پول','cod'=>'پرداخت درب منزل'], null, array('class' => 'form-control select2-show-search custom-select', 'id' => 'payment_type')) }}
                            </div>
                        </div>
                        <div class="col-md-4" id="key_select_box">
                            <div class="form-group">
                                {{Form::label('key', 'کلید *')}}
                                @if($availableKeys->isNotEmpty())
                                    {{ Form::select('key', $availableKeys->combine($availableKeys), null, array('class' => 'form-control select2-show-search custom-select', 'id' => 'key_gateway_select')) }}
                                @endif
                                {{Form::text('key', 'wallet', array('class' => 'form-control d-none', 'id' => 'key_text_input'))}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('status', 'وضعیت *')}}
                                {{ Form::select('status', ['active'=>'فعال','pending'=>'غیرفعال'], 'active', array('class' => 'form-control select2-show-search custom-select')) }}
                            </div>
                        </div>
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
        $(document).ready(function(){
            function toggleKeyInput(){
                let type = $('#payment_type').val();
                if(type === 'gateway'){
                    $('#key_gateway_select').removeClass('d-none').prop('disabled', false);
                    $('#key_text_input').addClass('d-none').prop('disabled', true);
                } else {
                    $('#key_gateway_select').addClass('d-none').prop('disabled', true);
                    $('#key_text_input').removeClass('d-none').prop('disabled', false).val(type);
                }
            }
            toggleKeyInput();
            $('#payment_type').on('change', toggleKeyInput);
        });
    </script>
@endpush
