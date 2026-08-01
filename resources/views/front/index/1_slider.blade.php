 <!--============ start section main slider ==============-->
    <section class="main-slider pt-xl-4">
      <div class="container-fluid position-relative">
        <!-- Adding a heading for SEO purposes, but hiding it visually -->
        <h2 class="section-title visually-hidden">بنر ویژه</h2>
        <!-- Hidden from view but present for SEO -->
        <div class="row g-xl-4">
          <div class="col-xl-8 order-xl-1">
            <div class="slider">
              <div class="swiper h-100" id="homeSlider">
                <div class="swiper-wrapper">
                    @foreach ($sliders as $slider)
                        <div class="swiper-slide">
                            <a href="">
                            <img alt="" class="img-fluid w-100" src="
                            {{$slider->photo && $slider->photo->path && is_file($slider->photo->path) ? url($slider->photo->path) : url('assets/front/image/slider-1.webp')}}
                            " />
                            </a>
                        </div>
                    @endforeach

                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
              </div>
            </div>
          </div>

          <div class="col-xl-4 d-none d-xl-block order-xl-0">
            <div class="hero-banners flex-column flex-sm-row flex-xl-column">
                @foreach ($banner1 as $banner)
                    <a href="" class="hero-banner">
                        <img src="{{$banner->photo->path ? url($banner->photo->path) : url('assets/front/image/slider-1.webp') }}" alt="" />
                    </a>
                @endforeach

            </div>
          </div>
        </div>
      </div>
    </section>
    <!--============ end section main slider ==============-->
