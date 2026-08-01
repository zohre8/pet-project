 @extends('front.layouts.front')
 @section('body')

     <section class="content my-25">
      <div class="container-fluid">
        <!-- Section Title -->
        <div class="section-title mt-xl-0 mt-5 pt-xl-0 pt-5 mb-4">
          <div class="section-title-title">
            <h2 class="fw-900 h4">
              ارتباط
              <span class="with-highlight ms-1">با  {{ $titel ?? $title }}</span>
            </h2>
            <div class="Dottedsquare"></div>
          </div>
        </div>

        <div class="row gy-3">
          <div class="col-12">
            <div class="row gy-4">
              <!-- Contact Information Block -->
              <div class="col-lg-6">
                <div class="single-address-parent h-100 border-ui">
                @if ($contact_info && !blank($contact_info->address))
                    <div class="single_address">
                        <i class="bi bi-pin-map border-ui shadow-none"></i>
                        <h4>آدرس هاپو لند</h4>

                                <p> {{ $contact_info->address }}</p>

                    </div>
                @endif
                @if ($contact_info && !blank($contact_info->email))
                  <div class="single_address">
                    <i class="bi bi-envelope border-ui shadow-none"></i>
                    <h4>ایمیل پشتیبانی</h4>
                    <a href="mailto:{{ explode(',', $contact_info->email)[0] }}" rel="nofollow noopener noreferrer" target="_blank">
                            <p> {{ explode(',', $contact_info->email)[0] }}</p>
                    </a>

                  </div>
                @endif
                 @if ($contact_info && !blank($contact_info->phone))


                    <div class="single_address">
                        <i class="bi bi-telephone border-ui shadow-none"></i>
                        <h4>تلفن تماس (مشاوره رایگان)</h4>
                        <p>
                             @php
                                    $phones = explode(',', $contact_info->phone);
                                @endphp

                                @foreach ($phones as $key => $phone)
                                    @php
                                        $phoneDisplay = trim($phone);
                                        $phoneLink = str_replace([' ', '-', '_'], '', $phoneDisplay);
                                    @endphp

                                    @if (!empty($phoneDisplay))
                                        <strong class="text-dark ms-1">
                                            <a href="tel:{{ $phoneLink }}" rel="nofollow noopener noreferrer">
                                                <bdi>{{ $phoneDisplay }}</bdi>
                                            </a>
                                        </strong>

                                        @if(!$loop->last)
                                            ,
                                        @endif
                                    @endif
                                @endforeach

                        </p>
                    </div>
                @endif

                  <div class="single_address">
                    <i class="bi bi-clock-history border-ui shadow-none"></i>
                    <h4>ساعات پاسخگویی</h4>
                    <p>
                      {!! nl2br(e($contact_info->working_hours)) !!}
                    </p>
                  </div>
                </div>
              </div>

              <!-- Contact Form Block -->
              <div class="col-lg-6">
                <div class="content-box h-100">
                        {{-- @if(session('success_contact'))
                            <div id="confirmationMessage"
                                class="mt-3 mb-3 bg-success text-white border border-success p-3 rounded text-center mx-auto w-50">
                                {{ session('success_contact') }}
                            </div>
                        @endif --}}

                        {{-- @include('components.alert', [
                            'success' => 'success_contact',
                            'error' => 'error_contact'
                        ]) --}}

                    <div class="container-fluid">
                    <div class="contact-us-title">
                      <h6 class="font-20 title-font title-line-bottom">فرم تماس با ما</h6>
                    </div>
                    <form action="{{ route('front.contact.seend') }}" method="POST">
                        @csrf
                      <div class="row gy-4">
                        <div class="col-sm-6">
                          <div class="comment-item">
                            <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}"  class="form-control" id="floatingInputEmail1"  />
                            <label for="floatingInputEmail1" class="form-label label-float">ایمیل خود را وارد کنید</label>
                          </div>
                           @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                          <div class="comment-item">
                            <input type="text" name="fullname" value="{{ auth()->user()->name ?? '' }}" class="form-control" id="floatingInputName" required />
                            <label for="floatingInputName" class="form-label label-float">نام خود را وارد کنید</label>
                          </div>
                        </div>
                        <div class="col-12">
                          <div class="comment-item">
                            <textarea class="form-control" name="comment" id="floatingTextarea2" style="height: 150px;padding-top: 25px;" ></textarea>
                            <label for="floatingTextarea2" class="form-label label-float">پیام شما (سوال، پیشنهاد یا پیگیری سفارش)</label>
                          </div>
                            @error('comment')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-12">
                          <button type="submit" class="btn main-color-one-bg font-18 text-white px-5">ارسال پیام</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- App Download Section -->
          <div class="col-12 mt-5">
            <div class="footer-app">
              <div class="row align-items-center">
                <div class="col-md-4">
                  <h5 class="text-white text-sm-start text-center">دانلود اپلیکیشن هاپو لند</h5>
                </div>
                <div class="col-md-8">
                  <nav class="navbar navbar-expand justify-content-sm-end">
                    <ul class="navbar-nav flex-sm-nowrap flex-wrap justify-content-center">
                      <li class="nav-item">
                        <a href="" class="nav-link"><img src="{{ asset('assets/front/image/application/app-sibapp.svg') }}" alt="دانلود اپلیکیشن پت شاپ از سیب اپ" /></a>
                      </li>
                      <li class="nav-item">
                        <a href="" class="nav-link"><img src="{{ asset('assets/front/image/application/myket-app.png') }}" alt="دانلود اپلیکیشن پت شاپ از مایکت" /></a>
                      </li>
                      <li class="nav-item">
                        <a href="" class="nav-link"><img src="{{ asset('assets/front/image/application/bazar-app.svg') }}" alt="دانلود اپلیکیشن پت شاپ از بازار" /></a>
                      </li>
                      <li class="nav-item">
                        <a href="" class="nav-link"><img src="{{ asset('assets/front/image/application/google-play-app.svg') }}" alt="دانلود اپلیکیشن پت شاپ از گوگل پلی" /></a>
                      </li>
                    </ul>
                  </nav>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

 @endsection
