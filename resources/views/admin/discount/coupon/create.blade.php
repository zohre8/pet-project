@extends('admin.layouts.app',['req'=>true, 'date_picker' => true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="card-title">{{$title}}</h4>
                </div>
                <hr>
                <div class="card-body">
                    {{ Form::open(array('route' => 'admin.coupon.store', 'method' => 'POST','id'=>'form_req')) }}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('code', 'کد تخفیف (انگلیسی) *')}}
                                <div class="input-group">
                                    {{Form::text('code', null, array('class' => 'form-control', 'placeholder' => 'مثال: WELCOME10', 'id' => 'coupon_code'))}}
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-secondary" id="generate_code_btn" title="تولید کد رندوم">
                                            <i class="fa fa-random"></i> تولید کد
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('type', 'نوع تخفیف *')}}
                                {{ Form::select('type', ['percent'=>'درصدی','fixed'=>'مبلغ ثابت'], null, array('class' => 'form-control select2-show-search custom-select', 'id' => 'coupon_type')) }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('status', 'وضعیت *')}}
                                {{ Form::select('status', ['active'=>'فعال','pending'=>'غیرفعال'], 'active', array('class' => 'form-control select2-show-search custom-select')) }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('value', 'مقدار تخفیف *')}}
                                {{Form::number('value', null, array('class' => 'form-control', 'placeholder' => 'درصد یا مبلغ به تومان'))}}
                            </div>
                        </div>
                        <div class="col-md-4" id="max_discount_box">
                            <div class="form-group">
                                {{Form::label('max_discount_amount', 'سقف تخفیف (تومان)')}}
                                {{Form::number('max_discount_amount', null, array('class' => 'form-control'))}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('usage_limit_per_user', 'سقف استفاده هر کاربر *')}}
                                {{Form::number('usage_limit_per_user', 1, array('class' => 'form-control'))}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('expires_at', 'تاریخ انقضا')}}
                                {{Form::text('expires_at', null, array('class' => 'form-control persian_calendar'))}}
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="form-check form-switch">
                                    {{Form::checkbox('show_in_site', 1, false, ['class' => 'form-check-input', 'id' => 'show_in_site'])}}
                                    <label class="form-check-label" for="show_in_site">نمایش در صفحه کدهای تخفیف سایت</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mt-3">
                                    {{Form::label('min_order_amount', 'کف خرید (تومان) - خالی = بدون محدودیت')}}
                                    {{Form::number('min_order_amount', null, array('class' => 'form-control'))}}
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h5 class="mb-3">محدودیت دسته‌بندی (اختیاری - خالی = همه محصولات)</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    {{Form::label('categories_level1', 'دسته‌های سطح ۱')}}
                                    {{ Form::select('categories_level1[]', $level1->pluck('title','id'), null, array('class' => 'form-control select2-show-search custom-select', 'multiple')) }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {{Form::label('categories_level2', 'دسته‌های سطح ۲')}}
                                    {{ Form::select('categories_level2[]', $level2->pluck('title','id'), null, array('class' => 'form-control select2-show-search custom-select', 'multiple')) }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {{Form::label('categories_level3', 'دسته‌های سطح ۳')}}
                                    {{ Form::select('categories_level3[]', $level3->pluck('title','id'), null, array('class' => 'form-control select2-show-search custom-select', 'multiple')) }}
                                </div>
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
            function toggleMaxDiscount(){
                if($('#coupon_type').val() === 'fixed'){
                    $('#max_discount_box').hide();
                } else {
                    $('#max_discount_box').show();
                }
            }
            toggleMaxDiscount();
            $('#coupon_type').on('change', toggleMaxDiscount);

            $('#generate_code_btn').on('click', function(){
                const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                let code = '';
                for (let i = 0; i < 8; i++) {
                    code += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                $('#coupon_code').val(code);
            });
        });
    </script>
@endpush
