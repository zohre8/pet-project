    @foreach ($blogs as $blog )
            <div class="col-lg-3 col-md-6 mb-5 pb-4">
                <div class="card blog-card border-0 position-relative">
                <div class="card-img">
                    <img src="{{$blog->photo->thumbnail ? url($blog->photo->thumbnail) : url('assets/front/image/blog/blog.webp') }}" class="img-fluid rounded-5" alt="{{ $blog->title }}" />
                </div>
                <div class="card-body blog-card-text bg-white rounded-2 shadow-box mt-3 border-ui">
                    <h6 class="text-overflow-1 h5">{{ $blog->title }}</h6>
                    <div class="d-flex mt-3 align-items-center justify-content-between">
                    <div>
                        <i class="bi bi-calendar4-week"></i>
                        <span class="ms-2">{{ my_jdate($blog->created_at,'d F Y') }} </span>
                    </div>
                    <a href="{{route('front.blog.show', $blog->slug)}}" class="btn btn-sm main-color-one-bg">
                        خواندن مقاله 🐾
                        <i class="bi bi-arrow-left-short"></i>
                    </a>
                    </div>
                </div>
                </div>
            </div>
          @endforeach
