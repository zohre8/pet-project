@if(isset($product))
  <div class="bread-crumb py-0 mb-3">
        <div class="container-fluid">
          <div class="content-box">
            <div class="container-fluid">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                  <li class="breadcrumb-item"><a href="{{route('front.index')}}" class="font-14 text-muted">خانه</a></li>
                  <li class="breadcrumb-item"><a href="#" class="font-14 text-muted">فروشگاه</a></li>
                  @foreach($product->category->breadcrumb as $category)

                        <li class="breadcrumb-item">
                            <a href="" class="font-14 text-muted">
                                {{$category['title']}}
                            </a>
                        </li>

                    @endforeach


                    <li class="breadcrumb-item active main-color-one-color">
                        {{$product->title}}
                    </li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
      </div>

@endif
