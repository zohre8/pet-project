<!doctype html>
<html dir="rtl" lang="fa">
  <head>
    @include('front.layouts.head')
  </head>

  <body @if (request()->routeIs(['front.user.login','front.user.register'])) class="bg-auth" @endif>
    @if (!request()->routeIs(['front.user.login','front.user.register']))
        <x-header/>
    @endif
        @yield ('body')

    @if (!request()->routeIs(['front.user.login','front.user.register']))
        <x-footer/>

        <!--============ start cart.html drawer ==============-->
            @include('front.layouts.includes_front.cart')
        <!--============ end cart.html drawer ==============-->
        <!--============ start floatings button ==============-->
        <div class="float-btn fw-light fw-bolder py-0">
        <div class="container-fluid">
            <!-- go to top -->
            <div class="progress-wrap d-lg-block d-none">
            <svg class="progress-circle svg-content" height="100%" viewbox="-1 -1 102 102" width="100%">
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"></path>
            </svg>
            </div>
            <!-- end go to top -->
            <!-- contact us floating -->
            <div class="btn_collapzion" id="btncollapzion"></div>
            <div class="" id="contactOverlay"></div>
            <!-- end contact us floating -->
        </div>
        </div>
        <!--============ end floatings button ==============-->
    @endif

        @include('front.layouts.script')
  </body>
</html>
