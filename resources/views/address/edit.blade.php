@extends('admin.layouts.app',['req'=>true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="card-title">{{$title}}</h4>
                </div>
                <div class="card-body">
                    {{ Form::model($address, array('route' => array('admin.address.update',$address->id), 'method' => 'PATCH','id'=>'form_req')) }}
                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('receiver_name', 'نام گیرنده *')}}
                                {{Form::text('receiver_name', $address->receiver_name, array('class' => 'form-control'))}}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('receiver_mobile', 'موبایل گیرنده *')}}
                                {{Form::text('receiver_mobile', $address->receiver_mobile, array('class' => 'form-control'))}}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('province_id', 'استان *')}}
                                {{ Form::select('province_id', $provinces->pluck('name','id'), $address->province_id, array('class' => 'form-control select2-show-search custom-select', 'id' => 'province_select')) }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                {{Form::label('city_id', 'شهر *')}}
                                <select name="city_id" id="city_select" class="form-control select2-show-search custom-select">
                                    @foreach($cities as $city)
                                        <option value="{{$city->id}}" {{$address->city_id == $city->id ? 'selected' : ''}}>
                                            {{$city->name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="form-group">
                                {{Form::label('address', 'آدرس کامل *')}}
                                {{Form::textarea('address', $address->address, array('class' => 'form-control', 'rows' => 3))}}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                {{Form::label('postal_code', 'کد پستی *')}}
                                {{Form::text('postal_code', $address->postal_code, array('class' => 'form-control'))}}
                            </div>
                            <div class="form-group mt-3">
                                {{Form::label('plaque', 'پلاک')}}
                                {{Form::text('plaque', $address->plaque, array('class' => 'form-control'))}}
                            </div>
                            <div class="form-group mt-3">
                                {{Form::label('unit', 'واحد')}}
                                {{Form::text('unit', $address->unit, array('class' => 'form-control'))}}
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-check">
                                {{Form::checkbox('is_default', 1, $address->is_default, ['class' => 'form-check-input', 'id' => 'is_default'])}}
                                <label class="form-check-label" for="is_default">این آدرس به‌عنوان پیش‌فرض ثبت شود</label>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-12 text-left">
                        <hr/>
                        {{Form::submit('ویرایش',array('class'=>'btn btn-primary','onclick'=>"return confirm('برای ارسال فرم مطمئن هستید؟')"))}}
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
            $('#province_select').on('change', function(){

                let provinceId = $(this).val();

                $('#city_select').empty()
                    .append('<option value="">در حال دریافت...</option>')
                    .trigger('change');

                if(!provinceId){
                    $('#city_select').empty()
                        .append('<option value="">ابتدا استان را انتخاب کنید</option>')
                        .trigger('change');
                    return;
                }

                $.ajax({
                    url: "{{ url('admin/province') }}/" + provinceId + "/cities",
                    type: "GET",
                    success: function(res){

                        $('#city_select').empty()
                            .append('<option value="">انتخاب کنید</option>');

                        $.each(res, function(index, item){
                            $('#city_select').append('<option value="'+item.id+'">'+item.name+'</option>');
                        });

                        $('#city_select').trigger('change');
                    }
                });
            });
        });
    </script>
@endpush
