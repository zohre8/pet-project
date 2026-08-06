  <!--============ start banner section ==============-->
     @if(count($banner2))
        <section class="banner pb-md-3 pb-0">
        <div class="container-fluid">
            <!-- Adding a heading for SEO purposes, but hiding it visually -->
            <h2 class="section-title visually-hidden">پیشنهادهای ویژه هاپو</h2>
            <!-- Hidden from view but present for SEO -->
            <div class="row">
                @foreach ($banner2 as $bann )
                    <div class="col-md-6">
                        <a href="{{$bann->link ?? ''  }}">
                        <div class="banner-image-parent">
                            <div class="banner-image-main">
                            <img alt="{{$bann->title  }}" class="rounded-3 h-auto" src="{{$bann->photo->path ? url($bann->photo->path) : url('assets/front/image/slider-1.webp') }}" />
                            </div>
                            <div class="banner-image-blur">
                            <img alt="{{$bann->title  }}" src="{{$bann->photo->path ? url($bann->photo->path) : url('assets/front/image/slider-1.webp') }}" />
                            </div>
                        </div>
                        </a>
                    </div>
                @endforeach

            </div>
        </div>
        </section>
     @endif
    <!--============ end banner section ==============-->
