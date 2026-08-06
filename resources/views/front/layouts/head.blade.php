    <meta charset="utf-8" />
    <title>@if($seo_set) {{$titleSeo}} @elseif(isset($titel) && !blank($titel)) {{$titel}} @else {{$titleSeo2}} @endif</title>

    <!--og-->
<meta property="og:title" content="@if($seo_set) {{$titleSeo}} @elseif(isset($titel) && !blank($titel)) {{$titel}} @else {{$titleSeo2}} @endif" />
<meta property="og:description" content="@if($seo_set) {{$descriptionSeo}} @elseif(isset($titel) && !blank($titel)) {{$titel}} @else {{$descriptionSeo2}} @endif"/>
<meta property="og:site_name" content="@if($seo_set) {{$titleSeo}} @elseif(isset($titel) && !blank($titel)) {{$titel}} @else {{$titleSeo2}} @endif" />
<!--twitter og-->
<meta name="twitter:title" content="@if($seo_set) {{$titleSeo}} @elseif(isset($titel) && !blank($titel)) {{$titel}} @else {{$titleSeo2}} @endif"/>
<meta name="twitter:description"  content="@if($seo_set) {{$descriptionSeo}} @elseif(isset($titel) && !blank($titel)) {{$titel}} @else {{$descriptionSeo2}} @endif"/>
<!--facebook og-->
<meta name="description" content="@if($seo_set) {{$descriptionSeo}} @elseif(isset($titel) && !blank($titel)) {{$titel}} @else {{$descriptionSeo2}} @endif"/>

<meta name="robots" content="{{$robots}}"/>
<link rel="canonical" href="{{$canonical}}" />

@if(trim($__env->yieldContent('og_img')))
    @yield('og_img')
@else
    <meta name="twitter:image" content="{{$fav_icon}}"/>
    <meta property="og:image" content="{{$fav_icon}}"/>
@endif
@yield('torob_meta')
<meta name="author" content="https://adib.com.tr/"/>
<link rel="alternate" hreflang="{{app()->getLocale()}}" href="{{asset('/')}}" />

@if(!blank($schemaSeo))
    {!! $schemaSeo !!}
@endif

<link rel="icon" href="{{$fav_icon}}" sizes="16x16"/>

<meta name="base_url" content="{{url('')}}">

    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="ie=edge" http-equiv="X-UA-Compatible" />
    <link href="{{url('assets/front/plugin/swiper/swiper-bundle.min.css')}}" rel="stylesheet" />
    <link href="{{url('assets/front/plugin/timer/timer.css')}}" rel="stylesheet" />
    <link href="{{url('assets/front/plugin/go-to-top/style.css')}}" rel="stylesheet" />
    <link href="{{url('assets/front/plugin/rasta-contact/style.css')}}" rel="stylesheet" />
    <link href="{{url('assets/front/css/style.css')}}" rel="stylesheet" />
    <link href="{{url('assets/front/css/responsive.css')}}" rel="stylesheet" />

    <link rel="stylesheet" href="{{url('assets/front/plugin/nouislider/nouislider.min.css')}}" />
    <link href="{{url('assets/front/css/sweetalert2.min.css')}}" rel="stylesheet" />

@yield ('styles')
