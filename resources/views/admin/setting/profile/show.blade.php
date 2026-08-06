@extends('admin.layouts.app',['file_upload'=>true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-12 col-md-12 col-lg-12">
                        <div class="tab-menu-heading hremp-tabs p-0 ">
                            <div class="tabs-menu1">
                                <!-- Tabs -->
                                <ul class="nav panel-tabs">
                                    <li class="mr-4"><a href="#tab1" class="active" data-toggle="tab">پروفایل </a>
                                    </li>
                                    @can('profile_edit')
                                    <li class="mr-4"><a href="#tab2" data-toggle="tab">ویرایش پروفایل </a>
                                    </li>
                                    @endcan
                                </ul>
                            </div>
                        </div>
                        <div class="panel-body tabs-menu-body hremp-tabs1 p-0">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">
                                    <div class="card-body">
                                        <div class="form-group ">
                                            <div class="row">
                                                @if($item->employee && $item->employee->pic)
                                                    <div class="col-md-12 text-center mb-5">
                                                        <img src="{{url($item->employee->pic)}}" style="height: 150px;object-fit: contain"
                                                             alt="{{$item->name}}">
                                                    </div>
                                                @endif
                                                <div class="col-md-12">
                                                    <p>
                                                        <strong>نام  : </strong>
                                                        <span>{{$item->name?$item->name:'ثبت نشده'}}</span>
                                                    </p>
                                                    <hr/>
                                                </div>
                                                <div class="col-md-12">
                                                    <p>
                                                        <strong>نام کاربری : </strong>
                                                        <span>{{$item->username?$item->username:'ثبت نشده'}}</span>
                                                    </p>
                                                    <hr/>
                                                </div>
                                                <div class="col-md-12">
                                                    <p>
                                                        <strong>آدرس : </strong>
                                                        <a class="btn btn-primary" href="{{route('admin.address.index')}}">افزودن</a>
                                                    </p>
                                                    <hr/>
                                                </div>
                                                <div class="col-md-12">
                                                    <p>
                                                        <strong>وضعیت پنل : </strong>
                                                        <span>{!! status($item->status) !!}
                                                            @if($item->status=='blocked' && $item->info_blocked)
                                                                ({{$item->info_blocked}})
                                                            @endif
                                                        </span>
                                                    </p>
                                                    <hr/>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                @can('profile_edit')
                                <div class="tab-pane" id="tab2">
                                    <div class="card-body">
                                        {{ Form::model($item,array('route' => array('admin.profile.update',$item->id), 'method' => 'PATCH','id'=>'form_req','files'=>true)) }}
                                        {{Form::hidden('id', $item->id)}}
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {{Form::label('name', 'نام و نام خانوادگی *')}}
                                                    {{Form::text('name', null, array('class' => 'form-control d-ltr text-right','required'))}}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {{ Form::label('username', 'نام کاربری *') }}

                                                    {{ Form::text('username', null, [
                                                        'class' => 'form-control d-ltr text-left',
                                                        'required',
                                                        empty($item->username) ? '' : 'readonly'
                                                    ]) }}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {{ Form::label('email', 'پست الکترونیکی  *') }}

                                                    {{ Form::text('email', null, [
                                                        'class' => 'form-control d-ltr text-left',
                                                        'required',
                                                        empty($item->email) ? '' : 'readonly'
                                                    ]) }}
                                                </div>
                                            </div>
                                             <div class="col-md-6">
                                                <div class="form-group">
                                                    {{Form::label('mobile', ' شماره همراه')}}
                                                    {{Form::text('mobile', null, array('class' => 'form-control d-ltr text-left'))}}
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {{ Form::label('province_id', 'استان *') }}

                                                    <select id="province_id" name="province_id" class="form-control select2-show-search">
                                                        <option value="">انتخاب کنید</option>

                                                            @foreach($provinces as $province)
                                                                <option value="{{ $province->id }}"
                                                                    {{ old('province_id', $item->province_id) == $province->id ? 'selected' : '' }}>
                                                                    {{ $province->name }}
                                                                </option>
                                                            @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {{ Form::label('city_id', 'شهرستان *') }}

                                                    <select name="city_id" id="city_id" class="form-control select2-show-search">
                                                        <option value="">انتخاب کنید</option>

                                                        @foreach($cities as $city)
                                                            <option value="{{ $city->id }}"
                                                                {{ old('city_id', $item->city_id) == $city->id ? 'selected' : '' }}>
                                                                {{ $city->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>



                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {{Form::label('password', 'رمز عبور')}}
                                                    {{Form::password('password', array('class' => 'form-control d-ltr text-left'))}}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {{Form::label('password_confirmation', 'تکرار رمز عبور')}}
                                                    {{Form::password('password_confirmation', array('class' => 'form-control d-ltr text-left  '))}}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group" id="photos">
                                                    {{Form::label('photo', 'تصویر ')}}
                                                    {{Form::file('photo', array('class' => 'dropify','data-height'=>'180','accept' => '.jpg,.jpeg,.png,.webp','id' => $item->photo ? $item->photo->id : 0,'data-default-file'=>$item->photo && is_file($item->photo->path)?url($item->photo->path):null))}}
                                                </div>
                                                <p class="text-danger">_<small>حداکثر حجم تصویر 2Mb می باشد</small></p>
                                                <p class="text-danger">_<small>بهترین سایز تصویر عرض 120 پیکسل در ارتفاع 150 پیکسل می باشد</small></p>
                                                <p class="text-danger">_<small>فرمت تصویر فقط باید PNG,JPG,JPEG,WEBP باشد</small></p>
                                            </div>
                                            <div class="col-md-12 text-left">
                                                <hr/>
                                                {{Form::submit('ویرایش',array('class'=>'btn btn-primary','onclick'=>"return confirm('برای ارسال فرم مطمئن هستید؟')"))}}
                                            </div>
                                        </div>
                                        {!! Form::close() !!}
                                    </div>
                                </div>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Row-->
            </div>
        </div>
    </div>
@endsection
@push('in_tag_script')
<script>
    $('#province_id').on('change', function () {

    let provinceId = $(this).val();

    $('#city_id').html('<option>در حال بارگذاری...</option>');

    if (provinceId == '') {
        $('#city_id').html('<option value="">ابتدا استان را انتخاب کنید</option>');
        return;
    }

    $.ajax({
        url: "{{ route('admin.get.cities', '') }}/" + provinceId,
        type: "GET",

        success: function (response) {

            let options = '<option value="">انتخاب شهرستان</option>';

            $.each(response, function (index, city) {
                options += '<option value="' + city.id + '">' + city.name + '</option>';
            });

            $('#city_id').html(options);
        }
    });

});
</script>
@endpush


