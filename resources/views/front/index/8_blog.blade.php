    <!--============ start blog ==============-->
    @if(count($blogs))
        <section class="blog-slider">
        <div class="container-fluid">
            <div class="section-title mb-3">
            <div class="row gy-3 align-items-center">
                <div class="col-sm-8">
                <div class="section-title-title">
                    <h2 class="fw-900 h4">
                    جدیدترین آموزش‌های نگهداری
                    <span class="with-highlight ms-1">دانستنی‌های پت (وبلاگ)</span>
                    </h2>
                    <div class="Dottedsquare"></div>
                </div>
                </div>
                <div class="col-sm-4">
                <div class="section-title-link text-sm-end text-start">
                    <a class="btn main-color-one-bg border-0" href="">دیدن همه مقالات</a>
                </div>
                </div>
            </div>
            </div>
            <div class="swiper mt-5 blog-slider-sw">
            <div class="swiper-wrapper">
                @foreach ($blogs as $blog)
                    @include('front.include.blog_cart',['item'=>$blog])
                @endforeach
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            </div>
        </div>
        </section>
    @endif
    <!--============ end blog ==============-->
