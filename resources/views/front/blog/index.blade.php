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

                        {{-- <li class="nav-item">
                          <a href="" class="nav-link text-muted-two"></a>
                        </li>
                        <li class="nav-item">
                          <a href="" class="nav-link text-muted-two"><i class="bi bi-twitter"></i></a>
                        </li>
                        <li class="nav-item">
                          <a href="" class="nav-link text-muted-two"><i class="bi bi-linkedin"></i></a>
                        </li>
                        <li class="nav-item">
                          <a href="" class="nav-link text-muted-two"><i class="bi bi-telegram"></i></a>
                        </li>
                        <li class="nav-item">
                          <a href="" class="nav-link text-muted-two"><i class="bi bi-whatsapp"></i></a>
                        </li> --}}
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
        <!-- blog item -->
        <div class="row mt-5">
            @include('front.blog.partials.items')
        </div>

        <div id="loading" class="text-center my-5 d-none">
            در حال دریافت...
        </div>
      </div>
    </section>

@endsection
@push('scripts')

    <script>

        let page = 1;
        let loading = false;
        let lastPage = {{ $blogs->lastPage() }};

        window.addEventListener('scroll', function(){
            if(loading) return;
            if(window.innerHeight + window.scrollY >= document.body.offsetHeight - 500){
                if(page >= lastPage) return;
                loading = true;
                page++;
                document.getElementById('loading')
                .classList.remove('d-none');

                fetch("?page="+page)
                .then(response => response.text())
                .then(data => {

                    document
                    .getElementById('blog-list')
                    .insertAdjacentHTML('beforeend',data);

                    loading=false;

                    document.getElementById('loading')
                    .classList.add('d-none');

                });
            }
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
                </a>
            `;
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
