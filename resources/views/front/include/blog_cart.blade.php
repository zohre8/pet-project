 <div class="swiper-slide">
    <div class="card blog-card border-0 position-relative">
    <div class="card-img">
        <img alt="{{ $item->title }}" class="img-fluid rounded-5" src="{{$item->photo->thumbnail ? url($item->photo->thumbnail) : url('assets/front/image/blog/blog.webp') }}" />
    </div>
    <div class="card-body blog-card-text bg-white rounded-2 shadow-box mt-3 border-ui">
        <h6 class="text-overflow-1 h5"> {{ $item->title }} </h6>
        <div class="d-flex mt-3 align-items-center justify-content-between">
        <div>
            <i class="bi bi-calendar4-week"></i>
            <span class="ms-2">{{ my_jdate($item->created_at,'d F Y') }}  </span>
        </div>
        <a class="btn btn-sm main-color-one-bg" href="{{ route('front.blog.show',$item->slug) }}">
            دیدن
            <i class="bi bi-arrow-left-short"></i>
        </a>
        </div>
    </div>
    </div>
</div>
