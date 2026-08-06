<head>

    <!-- Meta data -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>

    <!-- Title -->
    <title>{{ $setting->title }}</title>
    <meta name="base_url" content="{{ url('') }}">

    <!--Favicon -->
    <link rel="icon" href="{{$setting->icon && $setting->icon->path ? url($setting->icon->path) : ''}}"
          type="image/x-icon"/>

    <!-- Bootstrap css -->
    <link href="{{URL::asset('assets/admin/plugins/bootstrap/css/bootstrap.css')}}" rel="stylesheet"/>

    <!-- Style css -->
    <link href="{{URL::asset('assets/admin/css-rtl/style.css')}}" rel="stylesheet"/>
    <link href="{{URL::asset('assets/admin/css-rtl/dark.css')}}" rel="stylesheet"/>
    <link href="{{URL::asset('assets/admin/css-rtl/skin-modes.css')}}" rel="stylesheet"/>
    <link href="{{URL::asset('assets/admin/plugins/animated/animated.css')}}" rel="stylesheet"/>
    <link href="{{URL::asset('assets/admin/css-rtl/sidemenu.css')}}" rel="stylesheet">
    <link href="{{URL::asset('assets/admin/plugins/icons/icons.css')}}" rel="stylesheet"/>
    <link href="{{URL::asset('assets/admin/plugins/sidebar/sidebar.css')}}" rel="stylesheet"/>
    <link href="{{URL::asset('assets/admin/plugins/select2/select2.min.css')}}" rel="stylesheet"/>
    <link href="{{URL::asset('assets/admin/plugins/selectize/css.css')}}" rel="stylesheet">

    @if(isset($tbl))
        <link href="{{URL::asset('assets/admin/plugins/datatable/css/dataTables.bootstrap4.min-rtl.css')}}" rel="stylesheet"/>
        <link href="{{URL::asset('assets/admin/plugins/datatable/css/buttons.bootstrap4.min.css')}}" rel="stylesheet">
        <link href="{{URL::asset('assets/admin/plugins/datatable/responsive.bootstrap4.min.css')}}" rel="stylesheet"/>
    @endif
    @if(isset($file_upload))
        <link href="{{URL::asset('assets/admin/plugins/fileupload/css/fileupload.css')}}" rel="stylesheet" type="text/css"/>
    @endif
    @if(isset($date_picker))
        <link href="{{URL::asset('assets/admin/plugins/date-picker/persian-datepicker.css')}}" rel="stylesheet"/>
    @endif
    @if(isset($progress))
        <link href="{{URL::asset('assets/admin/plugins/progress/normalize.css')}}" rel="stylesheet"/>
        <link href="{{URL::asset('assets/admin/plugins/progress/asPieProgress.css')}}" rel="stylesheet"/>
    @endif
    @yield('styles')
</head>
