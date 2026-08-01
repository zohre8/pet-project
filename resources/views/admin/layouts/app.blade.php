<!DOCTYPE html>
Ò
<html lang="en" dir="rtl">

@include('admin.layouts.head')

<body class="app sidebar-mini" id="index1">

<div id="global-loader">
    <img src="{{URL::asset('assets/admin/images/svgs/loader.svg')}}" alt="loader">
</div>

<div id="global-loader-form" style="display: none">
    <img src="{{URL::asset('assets/admin/images/svgs/loader.svg')}}" alt="loader">
    <p class="text-center">در حال بارگذاری اطلاعات ...</p>
</div>

<div class="page">
    <div class="page-main">
        @if(Auth::check())
            @include('admin.layouts.includes.sidebar')
        @endif

        <div class="app-content main-content">
            <div class="side-app">
                @if(Auth::check())
                    @include('admin.layouts.includes.header')
                @endif
                @yield('content')
                @if(isset($url_back))
                    <a href="{{$url_back}}" class="btn btn-danger back_btn_all ml-1"
                       onclick="return confirm('برای بازگشت مطمئن هستید؟')" data-toggle="tooltip"
                       data-placement="top" title="بازگشت"><span class="feather feather-chevrons-right"></span> </a>
                @endif
            </div>
        </div>
    </div>

    @include('admin.layouts.includes.footer')
</div>

<a href="#top" id="back-to-top"><span class="feather feather-chevrons-up"></span></a>

@include('admin.layouts.scripts')

</body>
</html>
