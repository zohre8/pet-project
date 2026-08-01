 @extends('front.layouts.front')
 @section('body')

      <section class="about">
      <div class="container-fluid">
        <div class="section-title mt-xl-0 mt-5 pt-xl-0 pt-5 mb-4">
          <div class="section-title-title">
            <h2 class="fw-900 h4">
              درباره
              <span class="with-highlight ms-1">پت‌شاپ  {{ $titel ?? $title }}</span>
            </h2>
            <div class="Dottedsquare"></div>
          </div>
        </div>
        <div class="row mb-5 gy-5 align-items-center">
          <div class="col-xl-6">
            <div class="video-player">
              <div class="special-offer-bg-parent">
                <div class="d-flex special-offer-bg main-color-two-bg no-hover" style="height: 400px">
                  @if(!empty($about->video))
                    <div class="video w-100">

                    <video id="aboutVideo" class="img-fluid rounded-5 h-100 w-100 vd-style" controls preload="none" poster="{{ $about->photo && is_file($about->photo->path)?url($about->photo->path):url('assets/front/image/about/rtl-theme.jpg') }}">
                      <source src="{{ url($about->video->path) }}" />
                    </video>


                    <div class="play-btn pointer active">
                      <div class="play">
                        <i class="bi bi-play-fill" id="play-icon"></i>
                      </div>
                    </div>
                  </div>
                  @else
                    <img src="{{ $about->photo && is_file($about->photo->path)?url($about->photo->path):url('assets/front/image/about/rtl-theme.jpg') }}" alt="{{ $about->title }}" class="img-fluid rounded-5 h-100 w-100 vd-style">
                  @endif
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-6">
            <h3 class="fw-900 fs-1"> {{ $about->title }}</h3>
            <div class="my-3 text-muted text-justify">
                {!! $about->text !!}
            </div>
          </div>
        </div>
        @if(count($services))

        <div class="shop-feature-parent shop-feature">
          <div class="row justify-content-center gy-4 gx-2 row-cols-1 row-cols-lg-5 row-cols-xl-5">
              @foreach ($services as $service)
                    <div class="col">
                        <div class="shop-feature-item shadow-top">
                            <img alt="ارسال سریع پت‌شاپ" src="{{ $service->icon?->thumbnail ? url($service->icon->thumbnail) : asset('assets/front/image/feature/box.png') }}" />
                            <h5 class="mt-2">{{ $service->title }}</h5>
                        </div>
                    </div>
                @endforeach
          </div>
        </div>

        @endif
        @if(count($faqs))
            <div class="card mt-5 card-style1 border-0">
                <div class="card-body p-4 p-md-5 p-xl-6">
                    <div class="text-center mb-2-3 mb-lg-6">
                    <h2 class="h3 mb-0 title-font">سوالات متداول صاحبان پت</h2>
                    </div>
                    <div id="accordion" class="accordion-style">
                        @foreach ($faqs as $faq)
                            <div class="card mb-3">
                                <div class="card-header" id="heading{{ $faq->id }}">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link collapsed" data-bs-toggle="collapse" data-bs-target="#collapse{{ $faq->id }}" aria-expanded="false" aria-controls="collapse{{ $faq->id }}">
                                            {{ $faq->question }}
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapse{{ $faq->id }}" class="collapse" aria-labelledby="heading{{ $faq->id }}" data-bs-parent="#accordion" style="">
                                    <div class="card-body">
                                        {!! $faq->answer !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        @endif
      </div>
    </section>
  @endsection
