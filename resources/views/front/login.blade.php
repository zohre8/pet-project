@extends('front.layouts.front')
 @section('body')

<section class="content vh-100">
    <div class="container-fluid h-100">
        <div class="auth h-100 d-flex align-items-center">
            <div class="container-fluid">
                <div class="auth-items">
                    <div class="row justify-content-center">
                        <div class="col-lg-4">
                            <div class="auth-form shadow-xl rounded-2  mt-5 bg-white">
                                <div class="auth-form-title header-logo d-flex align-items-center justify-content-between title-panel mb-4 slider-title-desc-center">
                                    <h2 class="text-center h4 text-muted title-font">ورود</h2>
                                    <a href="">
                                           <img src="{{$logo}}" class="auth-logo" alt="{{$titleSeo}}">
                                    </a>
                                </div>
                                <form action="{{ route('front.login') }}" method="POST" class="py-3">
                                    @csrf
                                    <div class="comment-item mb-4">
                                        <input type="text"
                                               name="username"
                                               id="username"
                                               class="form-control"
                                               value="{{ old('username') }}">
                                        <label for="username" class="form-label label-float">شماره تلفن یا ایمیل خود را
                                            وارد
                                            کنید</label>


                                    </div>
                                       @error('username')
                                                <div class="invalid-feedback d-block mb-3">
                                                    {{ $message }}
                                                </div>
                                        @enderror
                                    <div class="comment-item mb-4 position-relative step-passwd" style="">
                                         <input type="password"
                                                name="password"
                                                id="password"
                                                class="form-control">
                                        <label for="passwd" class="form-label label-float">رمز عبور خود را
                                            وارد
                                            کنید</label>
                                        <div class="inline-btn-text">
                                            <a href="sending-code.html" class="btn border-0 main-color-two-bg text-white">ورود با
                                                پیامک</a>
                                        </div>


                                    </div>
                                     @error('password')
                                            <div class="invalid-feedback d-block mb-3">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    <div class="text-center">
                                        <button class="btn main-color-two-bg text-white w-100 py-3">ورود</button>
                                    </div>
                                </form>
                                <a href="{{ route('front.user.register') }}" class="btn btn-outline-main w-100 py-2">ثبت نام</a>

                            </div>
                            <p class="loginTermsDesc lh-lg mt-3">با ورود و یا ثبت نام در آبتین شما <a
                                    class="underlined fw-bold" href="/rules/">شرایط و
                                قوانین</a> استفاده از سرویس‌های سایت آبتین و <a
                                    class="underlined fw-bold" href="/privacy-polices/">قوانین حریم
                                خصوصی</a> آن را می‌پذیرید.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

 @endsection
