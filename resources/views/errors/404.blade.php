 @extends('front.layouts.front')
 @section('body')

<section class="content">
      <div class="container-fluid">
        <div class="content-box">
          <div class="text-center">
            <img src="{{ asset('assets/front/image/404.gif') }}" width="200" class="img-fluid" alt="" />
            <h2 class="fw-900 h3">صفحه ای که دنبالش بودی رو پیدا نکردیم!</h2>
            <p class="text-muted my-3">احتمالا لینکی که وارد کردید اشتباه هست!</p>
            <a href="{{ route('front.index') }}" class="btn main-color-one-outline main-color-one-color">صفحه اصلی</a>
          </div>
        </div>
      </div>
    </section>

@endsection
