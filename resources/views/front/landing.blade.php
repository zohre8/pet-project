 @extends('front.layouts.front')
 @section('body')

     <section class="about">
        <div class="container-fluid">
            <div class="section-title mt-xl-0 mt-5 pt-xl-0 pt-5 mb-4">
                <div class="section-title-title">
                    <h2 class="fw-900 h4">
                    {{ $landing->title }}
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
                        <img src="{{ $landing->photo && is_file($landing->photo->path)?url($landing->photo->path):url('assets/front/image/about/rtl-theme.jpg') }}" alt="{{ $landing->title }}" class="img-fluid rounded-5 h-100 w-100 vd-style">
                    </div>
                </div>
                </div>
            </div>
            <div class="col-xl-6">
                <h3 class="fw-900 fs-1"> {{ $landing->titre }}</h3>
                <div class="my-3 text-muted text-justify">
                    {!! $landing->text !!}
                </div>
            </div>
            </div>

     </div>
        </section>
  @endsection
