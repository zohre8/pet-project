<footer class="footer-two mt-5">
      <!-- Newsletter Section -->

{{--
        @include('components.alert', [
            'success' => 'success_newsletter',
            'error' => 'error_newsletter'
        ]) --}}
      <div class="footer-two-newsletter main-color-one-bg py-4">
        <div class="container-fluid">
          <div class="row align-items-center gy-4">
            <div class="col-lg-6">
              <div class="d-flex align-items-center">
                <div class="newsletter-icon bg-white text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px">
                  <i class="bi bi-envelope-paper fs-3 main-color-two-color"></i>
                </div>
                <div class="text-white">
                  <h4 class="fw-bold h5 mb-2">عضویت در خبرنامه 🐾</h4>
                  <p class="mb-0 font-14 opacity-75 text-white">از تخفیف‌های ویژه، جشنواره‌ها و مقالات جدید زودتر از بقیه باخبر شوید!</p>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <form action="{{ route('front.newsletter') }}" method="POST" class="footer-two-form position-relative">
                @csrf
                <input type="email" name="email_news" dir="rtl" class="form-control text-start py-3 ps-4 pe-5 rounded-pill border-0" placeholder="ایمیل خود را وارد کنید"  />
                <button type="submit" class="btn main-color-two-bg text-white rounded-pill position-absolute top-50 translate-middle-y end-0 me-2 px-4 py-2">ثبت نام</button>
                    @error('email_news')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Footer Section -->
      <div class="footer-two-main bg-white pt-5 pb-4 border-top border-ui">
        <div class="container-fluid">
          <div class="row gy-5">
            <!-- About & Socials -->
            <div class="col-lg-4 col-md-6 pe-lg-4">
              <a href="index.html" class="d-block mb-4">
                <img src="{{$logo}}" alt="{{$titleSeo}}" width="130" />
              </a>
              <div class="text-muted font-14 lh-lg text-justify mb-4">
                {!! $about->text !!}
              </div>
              <div class="footer-two-socials">
                <h6 class="font-14 fw-bold mb-3">ردپای ما در شبکه‌های اجتماعی:</h6>
                <div class="d-flex gap-2">

                        @if (!blank($contact_footer->telegram))
                                <a href="{{ $contact_footer->telegram }}" rel="nofollow noopener noreferrer" target="_blank" class="social-icon bi bi-telegram">
                                    {{-- <i class="fab fa-telegram"></i> --}}
                                </a>
                            @endif
                            @if (!blank($contact_footer->instagram))
                                <a href="{{ $contact_footer->instagram }}" rel="nofollow noopener noreferrer" target="_blank" class="social-icon bi bi-instagram">
                                    {{-- <i class="fab fa-instagram"></i> --}}
                                </a>
                            @endif

                            @if (!blank($contact_footer->facebook))
                                <a href="{{ $contact_footer->facebook }}" rel="nofollow noopener noreferrer" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if (!blank($contact_footer->twitter))
                                <a href="{{ $contact_footer->twitter }}" rel="nofollow noopener noreferrer" target="_blank"class="social-icon bi bi-twitter">
                                  </a>
                            @endif
                            @if (!blank($contact_footer->linkedin))
                                <a href="{{ $contact_footer->linkedin }}" rel="nofollow noopener noreferrer" target="_blank" class="social-icon bi bi-linkedin"></a>
                            @endif
                            @if (!blank($contact_footer->youtube))
                                <a href="{{ $contact_footer->youtube }}" rel="nofollow noopener noreferrer" target="_blank" class="social-icon bi bi-youtube">
                                </a>
                            @endif
                            @if (!blank($contact_footer->whatsapp_group))
                                <a href="{{ $contact_footer->whatsapp_group }}" rel="nofollow noopener noreferrer" target="_blank" class="social-icon bi bi-whatsapp" >

                                </a>
                            @endif


                </div>
              </div>
            </div>

            <!-- Quick Links 1 -->
            <div class="col-lg-2 col-md-6">
              <h4 class="footer-two-title font-18 fw-900 mb-4 position-relative">خدمات مشتریان</h4>
              <ul class="list-unstyled p-0 m-0 footer-two-links">

                @foreach ($customer_services as $customer_service)
                    <li>
                        <a href="{{ $customer_service->link }}">
                            <i class="bi bi-chevron-left"></i>
                           {{ $customer_service->title_footer }}
                        </a>
                    </li>
                @endforeach
                      <li>
                        <a href="{{  route('front.faq') }}">
                            <i class="bi bi-chevron-left"></i>
                            پرسش‌های متداول
                        </a>
                </li>

              </ul>
            </div>

            <!-- Quick Links 2 -->
            <div class="col-lg-2 col-md-6">
              <h4 class="footer-two-title font-18 fw-900 mb-4 position-relative">دسترسی سریع</h4>
              <ul class="list-unstyled p-0 m-0 footer-two-links">
                @foreach ($quick_links as $quick_link)
                    <li>
                        <a href="{{ route('front.shop', ['category' => $quick_link->slug]) }}">
                            <i class="bi bi-chevron-left"></i>
                           {{ $quick_link->title }}
                        </a>
                    </li>
                @endforeach


                <li>
                  <a href="{{ route('front.blog') }}">
                    <i class="bi bi-chevron-left"></i>
                    مجله آموزشی (وبلاگ)
                  </a>
                </li>
                <li>
                  <a href="{{ route('front.contact') }}">
                    <i class="bi bi-chevron-left"></i>
                    تماس با  {{ $titel ?? $title }}
                  </a>
                </li>
              </ul>
            </div>

            <!-- Contact & Namad -->
            <div class="col-lg-4 col-md-6">
              <h4 class="footer-two-title font-18 fw-900 mb-4 position-relative">ارتباط با ما</h4>
              <ul class="list-unstyled p-0 m-0 footer-two-contact mb-4">
                 @if ($contact_footer && !blank($contact_footer->address))
                    <li class="d-flex align-items-start mb-3">
                        <i class="bi bi-geo-alt fs-5 main-color-two-color me-2"></i>
                             <span class="text-muted font-14 lh-lg">
                                {{ $contact_footer->address }}
                            </span>
                    </li>
                @endif

                @if ($contact_footer && !blank($contact_footer->phone))
                    <li class="d-flex align-items-center mb-3">
                    <i class="bi bi-telephone fs-5 main-color-two-color me-2"></i>
                    <span class="text-muted font-14">
                        تلفن پشتیبانی:


                                @php
                                    $phones = explode(',', $contact_footer->phone);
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


                        (پاسخگویی ۲۴ ساعته)
                    </span>
                    </li>
                @endif

                @if ($contact_footer && !blank($contact_footer->email))
                    <li class="d-flex align-items-center">
                        <i class="bi bi-envelope fs-5 main-color-two-color me-2"></i>
                        <a href="mailto:{{ explode(',', $contact_footer->email)[0] }}" rel="nofollow noopener noreferrer" target="_blank">
                            <i class="fas fa-envelope"></i>
                            <span class="text-muted font-14">ایمیل : {{ explode(',', $contact_footer->email)[0] }}</span>
                        </a>
                    </li>
                @endif

              </ul>

              <!-- Trust Seals -->
              <div class="d-flex flex-wrap gap-2 mt-2">
                <a href="#" class="footer-two-namad bg-white border border-ui rounded-3 p-2 d-flex align-items-center justify-content-center">
                  <img src="{{ url('assets/front/image/namad/enamad.png') }}" alt="اینماد" class="img-fluid" style="height: 65px" />
                </a>
                <a href="#" class="footer-two-namad bg-white border border-ui rounded-3 p-2 d-flex align-items-center justify-content-center">
                  <img src="{{ url('assets/front/image/namad/rezi.png') }}" alt="ساماندهی" class="img-fluid" style="height: 65px" />
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Copyright -->
      <div class="footer-two-bottom bs-bg-gray-100 py-3 border-top border-ui">
        <div class="container-fluid">
          <div class="d-flex flex-md-row flex-column align-items-center justify-content-between text-center">

            <p class="mb-md-0 mb-3 text-muted font-14">
                {{ read_lang_word('footer-company') }}
                <strong class="text-dark">{{ read_lang_word('footer-company1') }}</strong>
                {{ read_lang_word('footer-company2') }}
            </p>


            <div class="d-flex align-items-center">
              <a href="{{ read_lang_word('footer-adib-2') }}" rel="nofollow noopener noreferrer" target="_blank">
                <span class="font-13 text-muted me-3"> {{ read_lang_word('footer-adib-1') }} ❤️</span>
              </a>
              <button class="btn main-color-two-bg text-white rounded-circle shadow-sm d-flex align-items-center justify-content-center" onclick="topFunction()" style="width: 40px; height: 40px" title="بازگشت به بالا">
                <i class="bi bi-chevron-up"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </footer>
