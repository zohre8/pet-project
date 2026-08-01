 @extends('front.layouts.front')
 @section('body')

      <section class="about">
      <div class="container-fluid">
        <div class="section-title mt-xl-0 mt-5 pt-xl-0 pt-5 mb-4">
          <div class="section-title-title">
            <h2 class="fw-900 h4">
              سوالان متداول
              <span class="with-highlight ms-1">پت‌شاپ  {{ $titel ?? $title }}</span>
            </h2>
            <div class="Dottedsquare"></div>
          </div>
        </div>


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
