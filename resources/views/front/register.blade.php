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
                                 <form action="{{ route('front.register') }}" method="POST">
                                    @csrf
                                    <div class="comment-item mb-4">
                                        <input type="text"  name="username" class="form-control" id="username">
                                        <label for="username" class="form-label label-float">شماره تلفن یا ایمیل خود را
                                            وارد
                                            کنید</label>
                                    </div>
                                    <div class="comment-item mb-4">
                                        <input type="password" name="password"  class="form-control" id="password">
                                        <label for="password" class="form-label label-float">رمز عبور خود را وارد
                                            کنید</label>
                                    </div>
                                    <div class="comment-item mb-3 step-username">
                                        <input type="password" name="password_confirmation" class="form-control" id="rePassword">
                                        <label for="rePassword" class="form-label label-float">رمز عبور خود را تکرار
                                            کنید</label>
                                    </div>
                                    <div class="text-center">
                                        <button class="btn main-color-two-bg text-white w-100 py-3">ثبت نام</button>
                                    </div>
                                </form>
                                    <a href="{{ route('front.user.login') }}" class="btn btn-outline-main w-100 py-2">ورود</a>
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
