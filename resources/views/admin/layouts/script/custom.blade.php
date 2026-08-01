<script>
    $(".key_word").selectize({
        delimiter: ",,",
        plugins: {
            remove_button: {
                label: "×"
            }
        },
        persist: false,
        createOnBlur: true,
        create: true
    });
    $(".contact_multi").selectize({
        delimiter: ",",
        plugins: {
            remove_button: {
                label: "×"
            }
        },
        persist: false,
        createOnBlur: true,
        create: true,
        copyClassesToDropdown: false
    });
    @if(isset($req))
    $("#form_req").validate({
        submitHandler: function (form) {
            if ($('.textarea_rtl')[0] || $('.textarea_ltr')[0]) {
                for (var i in CKEDITOR.instances) {
                    CKEDITOR.instances[i].updateElement();
                }
            }

            $('#global-loader-form').css('display', 'block');
            form.submit();
        }
    });
    @endif
    @if(session()->has('err_message'))
    $(document).ready(function () {
        Swal.fire({
            title: "ناموفق",
            text: "{{ session('err_message') }}",
            icon: "warning",
            timer: 6000,
            timerProgressBar: true,
        })
    });
    @endif
    @if(session()->has('flash_message'))
    $(document).ready(function () {
        Swal.fire({
            title: "موفق",
            text: "{{ session('flash_message') }}",
            icon: "success",
            timer: 6000,
            timerProgressBar: true,
        })
    })
    ;@endif
    @if (count($errors) > 0)
    $(document).ready(function () {
        Swal.fire({
            title: "ناموفق",
            icon: "warning",
            html:
                    @foreach ($errors->all() as $key => $error)
                        '<p class="text-right mt-2 ml-5" dir="rtl"> {{$key+1}} : ' +
                '{{ $error }}' +
                '</p>' +
                    @endforeach
                        '<p class="text-right mt-2 ml-5" dir="rtl">' +
                '</p>',
            timer: @if(count($errors)>3)parseInt('{{count($errors)}}') * 1500 @else 6000 @endif,
            timerProgressBar: true,
        })
    });
    @endif

    $(".dropify-clear").on('click', function () {

        var dropifyInput = $(this).closest('.dropify-wrapper').find('.dropify');
        var photo_id = dropifyInput.attr('id');
        
        var data = {
            photo_id: photo_id
        }
        $.ajax({
            type: "get",
            url: "{{route('admin.setting.delete.photo')}}",
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status === 'success') {
                    Swal.fire({
                        title: "موفق",
                        text: "اطلاعات با موفقیت حذف شد",
                        icon: "success",
                        timer: 6000,
                        timerProgressBar: true,
                    })
                } else {
                    Swal.fire({
                        title: "ناموفق",
                        text: "برای حذف به مشکل خوردیم، مجدد تلاش کنید",
                        icon: "warning",
                        timer: 6000,
                        timerProgressBar: true,
                    })
                }
            }
        });
    })
</script>
<script src="{{URL::asset('assets/admin/js/custom.js')}}"></script>