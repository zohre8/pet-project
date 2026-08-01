
@extends('front.layouts.front')
@section('body')

<section class="content mt-xl-0 mt-5 pt-5">
      <div class="container-fluid">
        <!-- blog title -->
        <div class="blog-header mt-xl-0 mt-3">
          <div class="row gy-3">
            <div class="col-md-8">
              <div class="blog-header-title slider-title-desc">
                <div class="section-title">
                  <div class="section-title-title">
                    <h2 class="fw-900 h4">
                      مجله آموزشی
                      <span class="with-highlight ms-1">هاپو لند</span>
                    </h2>
                    <div class="Dottedsquare"></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="search-bar">
                <form id="blog-search-form" action="{{ route('front.blog.search') }}">
                    <div class="search-filed w-100 position-relative">
                        <label class="d-block w-100 position-relative flex-grow-1">
                        <input type="text"  id="blog-search" class="form-control py-3 rounded-3 w-100 bg-white" placeholder="جستجوی مقالات آموزشی، نژادها و ..." />
                        <span class="position-absolute me-3 end-0 top-50 translate-middle-y"><i class="bi bi-search"></i></span>
                        </label>
                        <div id="search-result"
                            class="position-absolute bg-white w-100 shadow rounded-3 mt-2"
                            style="z-index:999">
                        </div>

                    </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- blog menu in desktop -->
        <div class="blog-menu mt-4 d-lg-block d-none">
          <div class="content-box py-2">
            <div class="container-fluid">
              <div class="row align-items-center">
                <div class="col-lg-8">
                  <div class="blog-menu-items">
                    <nav class="navbar navbar-expand">
                      <ul class="navbar-nav">
                        <li class="nav-item">
                            <a href="{{ route('front.blog') }}"
                               class="nav-link border-animate fromRight">
                                همه مقالات
                            </a>
                        </li>

                        @foreach ($category_blogs as $cat_blog )

                            <li class="nav-item">
                                <a href="{{ route('front.blog',['category'=>$cat_blog->id]) }}"
                                   class="nav-link border-animate fromRight">{{ $cat_blog->title }}</a>
                            </li>
                        @endforeach
                      </ul>
                    </nav>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="blog-menu-social">
                    <nav class="navbar navbar-expand justify-content-end">
                      <ul class="navbar-nav">
                         @if (!blank($contact_info->telegram))
                                 <li class="nav-item">
                                    <a href="{{ $contact_info->telegram }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-telegram"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!blank($contact_info->instagram))
                                <li class="nav-item">
                                    <a href="{{ $contact_info->instagram }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-instagram"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!blank($contact_info->facebook))
                                 <li class="nav-item">
                                    <a href="{{ $contact_info->facebook }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-facebook-f"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!blank($contact_info->twitter))
                                <li class="nav-item">
                                    <a href="{{ $contact_info->twitter }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-twitter"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!blank($contact_info->linkedin))
                                <li class="nav-item">
                                    <a href="{{ $contact_info->linkedin }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-linkedin"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!blank($contact_info->youtube))
                                <li class="nav-item">
                                    <a href="{{ $contact_info->youtube }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-youtube"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!blank($contact_info->whatsapp_group))
                                <li class="nav-item">
                                    <a href="{{ $contact_info->whatsapp_group }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                </li>
                            @endif
                      </ul>
                    </nav>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- blog menu in mobile -->
        <div class="blog-menu-responsive d-lg-none d-block my-4">
          <div class="content-box">
            <div class="container-fluid">
              <div class="blog-menu-responsive-menu responsive-menu">
                <ul class="rm-item-menu navbar-nav">
                  <li class="nav-item bg-ul-f7">
                        <a href="{{ route('front.blog') }}"
                            class="nav-link">
                            همه مقالات
                        </a>
                    </li>
                    @foreach ($category_blogs as $cat_blog )
                        <li class="nav-item bg-ul-f7">
                            <a href="{{ route('front.blog',['category'=>$cat_blog->id]) }}"
                                class="nav-link">{{ $cat_blog->title }}</a>
                        </li>
                    @endforeach

                </ul>
              </div>
            </div>
          </div>
        </div>
        <!-- blog post -->
        <div class="row gy-4 mt-4">
          <div class="col-lg-9">
            <div class="blog-title">
              <div class="content-box">
                <div class="container-fluid">
                  <div class="blog-title-title">
                    <h2>{{ $item->title }}</h2>
                  </div>
                  <div class="blog-content-meta-detail">
                    <div class="row gy-4 justify-content-center">
                      <div class="col-lg-3 col-sm-6">
                        <div class="blog-content-meta-detail-item">
                          <i class="bi bi-stack"></i>
                          <h6>دسته بندی:</h6>
                          <a href="" class="badge bg-danger font-14">{{ $item->blogCategory->title }}</a>
                        </div>
                      </div>
                      <div class="col-lg-3 col-sm-6">
                        <div class="blog-content-meta-detail-item">
                          <i class="bi bi-clock"></i>
                          <h6>زمان مطالعه:</h6>
                          <span>{{ $item->reading_time }} دقیقه </span>
                        </div>
                      </div>
                      <div class="col-lg-3 col-sm-6">
                        <div class="blog-content-meta-detail-item">
                          <i class="bi bi-calendar-check"></i>
                          <h6>آخرین بروزرسانی:</h6>
                          <span>{{ my_jdate($item->updated_at,'d F Y') }} </span>
                        </div>
                      </div>
                      <div class="col-lg-3 col-sm-6">
                        <div class="blog-content-meta-detail-item">
                          <i class="bi bi-send"></i>
                          <h6>نظرات:</h6>
                          <a href="">{{count($comments)}} دیدگاه</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="blog-content mt-3">
              <div class="content-box">
                <div class="container-fluid">
                  <div class="blog-single-content">
                    <div class="text-center mb-4">
                      <img src="{{$item->photo->path ? url($item->photo->path) : url('assets/front/image/blog/blog.webp') }}" class="img-thumbnail" alt=" {{ $item->title }} " />
                    </div>
                    <div class="product-desc-content">
                      <input class="read-more-state" id="readMore2" type="checkbox" />
                      <!-- والد بیشتر ، کمتر ، تمام متن توضیحات باید داخل این تگ قرار بگیرند -->
                      <div class="read-more-wrap">
                        <div>
                            {!! $item->short_text !!}
                        </div>
                        <!-- متن بیشتر -->
                        @if($item->long_text)
                            <div class="read-more-target">
                                {!! $item->long_text !!}
                            </div>
                        @endif
                        <!-- پایان متن بیشتر -->
                      </div>
                      <!-- پایان والد بیشتر کمتر -->
                      <label class="read-more-trigger" for="readMore2"></label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="position-sticky top-0">
              <div class="blog-side-author mb-4 blog-side text-center bg-white shadow-box p-3 rounded-2">
                <div class="blog-side-author-img">
                  <img src="{{$item->user->photo && is_file($item->user->photo->path)?url($item->user->photo->path): URL::asset('assets/admin/images/admin.jpg')}}"
                        class="rounded-circle border-4 border-primary p-2 border"
                        width="180" height="180" alt="{{ $item->user->name }}" />
                </div>
                <div class="blog-side-author-name my-3"><h5>{{ $item->user->name }}</h5></div>
                {{-- <div class="blog-side-created-at pb-4 border-bottom"><p class="badge bg-secondary-subtle text-dark font-18">تیم پزشکی هاپو لند</p></div> --}}
                <div class="blog-side-share mt-3">
                  <p class="text-muted">ارسال این مقاله برای دوستانِ پت‌دار</p>
                  <nav class="navbar navbar-expand justify-content-center">
                    <ul class="navbar-nav">
                          @if (!blank($contact_info->telegram))
                                 <li class="nav-item">
                                    <a href="{{ $contact_info->telegram }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-telegram"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!blank($contact_info->instagram))
                                <li class="nav-item">
                                    <a href="{{ $contact_info->instagram }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-instagram"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!blank($contact_info->facebook))
                                 <li class="nav-item">
                                    <a href="{{ $contact_info->facebook }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-facebook-f"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!blank($contact_info->twitter))
                                <li class="nav-item">
                                    <a href="{{ $contact_info->twitter }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-twitter"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!blank($contact_info->linkedin))
                                <li class="nav-item">
                                    <a href="{{ $contact_info->linkedin }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-linkedin"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!blank($contact_info->youtube))
                                <li class="nav-item">
                                    <a href="{{ $contact_info->youtube }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-youtube"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!blank($contact_info->whatsapp_group))
                                <li class="nav-item">
                                    <a href="{{ $contact_info->whatsapp_group }}" rel="nofollow noopener noreferrer" target="_blank" class="nav-link text-muted-two" >
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                </li>
                            @endif


                    </ul>
                  </nav>
                </div>
              </div>
              <div class="card blog-card mb-4 shadow-box mb-4">
                <div class="card-header bg-transparent border-0">
                  <h5 class="title-line-bottom">آخرین خواندنی‌های {{ $titel ?? $title }}</h5>
                </div>
                <div class="card-body pb-0">
                  <nav class="navbar">
                    <ul class="navbar-nav">
                        @foreach ($blogs as $blog)
                            <li class="nav-item">
                                <a href="{{route('front.blog.show', $blog->slug)}}" class="nav-link">
                                <div class="mini-blog-item">
                                    <div class="image">
                                    <img src="{{$blog->photo->thumbnail ? url($blog->photo->thumbnail) : url('assets/front/image/blog/blog.webp') }}" class="img-thumbnail" alt="{{ $blog->title }}" />
                                    </div>
                                    <div class="d-flex align-items-start desc flex-wrap flex-column justify-content-between">
                                    <h6 class="title mct-hover"> {{ $blog->title }} </h6>
                                    <div class="d-flex align-items-center">
                                        <p class="text-muted mb-0">{{ my_jdate($blog->created_at,'d F Y') }}</p>
                                        <div class="text-end ms-2"><i class="bi bi-arrow-left main-color-one-color"></i></div>
                                    </div>
                                    </div>
                                </div>
                                </a>
                            </li>
                        @endforeach

                    </ul>
                  </nav>
                </div>
              </div>
              {{-- <div class="card blog-card shadow-box d-lg-block d-none">
                <div class="card-header bg-transparent border-0">
                  <h5 class="title-line-bottom">پیشنهاد ویژه  {{ $titel ?? $title }}</h5>
                </div>
                <div class="card-body p-3">
                  <div class="blog-card-items">
                    <a href="">
                        <img src="{{$special_offer->product->photo->thumbnail ? url($special_offer->product->photo->thumbnail) : url('assets/front/image/slider-1.webp') }}"  loading="lazy" class="w-100 rounded-3" alt="{{ $special_offer->product->title }}" />
                    </a>
                  </div>
                </div>
              </div> --}}
            </div>
          </div>
        </div>
        <!-- blog comment -->
        {{-- @if(session('success'))
                <div id="confirmationMessage"
                    class="mt-3 mb-3 bg-success text-white border border-success p-4 rounded text-center font-semibold">
                    {{ session('success') }}
                </div>
        @endif

        @if(session('error'))
            <div id="confirmationMessage"
                class="mt-3 mb-3 bg-danger text-white border border-danger p-4 rounded text-center font-semibold">
                {{ session('error') }}
            </div>
        @endif --}}
        @include('components.alert')

        <div class="blog-comments mt-4">
          <div class="content-box">
            <div class="container-fluid">
              <div class="blog-comment">
                <div class="row">
                  <div class="col-12">
                    <div class="title-panel">
                      <h6 class="f-800 text-start">
                        <span>{{count($comments)}}</span>
                        <span>دیدگاه برای</span>
                        <span>{{ $item->title }} </span>
                      </h6>
                    </div>
                    @if($comments->count())
                        @foreach($comments as $comment)
                            @include('front.blog.partials.comment',[ 'comment'=>$comment])
                        @endforeach
                    @endif

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>


        <!-- blog form -->

            <div class="mt-4">
            <div class="content-box">
                <div class="container-fluid">
                <div class="comment-form">
                    <div class="title-panel mb-3">
                    <h6 class="font-18">{{ $titel ?? $title }} منتظر دیدگاه و سوالات شماست 🐾</h6>
                    </div>
                    @guest
                        <div class="flex items-center gap-3 secondaryTitle mb-4 mt-3">
                            <i class="fa-solid fa-user"></i>

                            <span >برای ارسال نظر باید وارد سایت شوید یا ثبت نام کنید.</span>

                            <a href="{{ route('front.user.login') }}"
                            class="flex items-center gap-1 text-blue-600 hover:text-blue-700 ms-3">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>ورود</span>
                            </a>
                        </div>
                    @endguest
                    @auth
                        <form action="{{ route('front.send.comment', $item->id) }}" method="POST" >
                        @csrf
                        <div class="form-group mb-2">
                            <label for="commentbody" class="form-label my-3">
                            دیدگاه یا پرسش شما
                            <span class="text-danger ms-1">*</span>
                            </label>
                            <textarea id="commentbody" name="comment" rows="7" class="form-control" placeholder="برامون از تجربه پت زیباتون بنویسید..." required=""></textarea>
                            <input type="hidden" name="blog_id" value="{{$item->id}}">
                        </div>
                        <div class="form-group mb-2">
                            <div class="row">
                            <div class="col-md-6">
                                <div class="form-inline w-100">
                                <label for="commentName" class="form-label my-3">
                                    نام شما
                                    <span class="text-danger ms-1">*</span>
                                </label>
                                <input type="text"  value="{{ auth()->user()->name ?? '' }}"  id="commentName" class="form-control py-3" placeholder="مثلا: مامانِ فندق" required="" />
                                <input type="hidden" name="user_id" value="{{ auth()->user()->id ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-inline w-100 mb-2">
                                <label for="commentEmail" class="form-label my-3">
                                    ایمیل شما
                                    <span class="text-danger ms-1">*</span>
                                </label>
                                <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}" id="commentEmail" class="form-control text-end py-3" placeholder="ایمیل شما (محرمانه می‌ماند)" required="" />
                                </div>
                            </div>
                            </div>
                        </div>
                        <div class="form-check mb-2">
                            <input type="checkbox" id="commentCheckBox" class="form-check-input" required="" />
                            <label for="commentCheckBox" class="form-check-label text-muted">ذخیره نام و ایمیل من در مرورگر برای زمان‌هایی که دوباره می‌خوام واق‌واق کنم (نظر بدم)!</label>
                        </div>
                        <input type="submit" value="ثبت پنجه (ارسال)" class="btn main-color-three-bg text-white px-5 rounded-2 mt-3" style="padding: 10px 100px !important" />
                        </form>
                    @endauth
                </div>
                </div>
            </div>
            </div>

      </div>
    </section>

    @endsection
@push('scripts')
<script>


    document.querySelectorAll('.reply-btn').forEach(function(btn){

        btn.addEventListener('click', function(){

            // همه فرم‌ها بسته شوند
            document.querySelectorAll('.reply-form').forEach(function(form){
                form.style.display = 'none';
            });

            // فرم مربوط به این کامنت باز شود
            document
                .getElementById('reply-form-' + this.dataset.id)
                .style.display = 'block';

        });

    });
</script>

<script>
    let searchInput = document.getElementById('blog-search');
    let resultBox = document.getElementById('search-result');

    searchInput.addEventListener('keyup', function(e){

        let value = this.value.trim();
        if(value.length < 2){
            resultBox.innerHTML = '';
            return;
        }

        fetch("{{ route('front.blog.search') }}?q=" + value)
        .then(res => res.json())
        .then(data => {
            resultBox.innerHTML = '';
            data.forEach(blog => {
                resultBox.innerHTML += `
                    <a href="/blog/${blog.slug}"
                    class="d-block p-3 text-dark border-bottom">
                        ${blog.title}
                    </a>`;
            });
        });
    });

    searchInput.addEventListener('keydown', function(e){
        if(e.key === 'Enter'){
            let first = resultBox.querySelector('a');
            if(first){
                e.preventDefault();
                window.location.href = first.href;
            }
        }
    });
</script>


@endpush
