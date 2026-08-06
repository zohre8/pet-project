 <!-- Mobile Filter Sidebar -->
          <div class="col-lg-3 d-lg-none d-block">
            <div class="custom-filter d-lg-none d-block">
              <button
                class="btn btn-filter-float border-0 main-color-two-bg shadow-box px-4 py-2 rounded-2 position-fixed"
                style="z-index: 9; bottom: 80px"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasRight"
                aria-controls="offcanvasRight"
              >
                <i class="bi bi-funnel font-20 fw-bold text-white"></i>
                <span class="d-block font-14 text-white">فیلتر</span>
              </button>

              <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header">
                  <h5 class="offcanvas-title">فیلتر های هاپویی</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                  <aside class="">
                    <section class="mb-4 border-ui shadow-xl filter-container">
                      <!-- Adding a heading for SEO purposes, but hiding it visually -->
                      <h4 class="section-title visually-hidden">جستجوی محصولات</h4>
                      <label for="search-products-filter" class="filter-title">جستجوی کالا</label>
                      <div class="position-relative">
                        <input
                            id="search-products-filter"
                            value="{{ request('q') }}"
                            type="text"
                            class="form-control py-3 rounded-3 w-100 bs-bg-gray-100 product-filter-search"
                            placeholder="جستجوی برند، غذا و ...">



                        <span class="position-absolute me-3 end-0 top-50 translate-middle-y"><i class="bi bi-search"></i></span>
                      </div>
                    </section>
                    <section class="mb-4 border-ui shadow-xl filter-container" id="active-filters-mobile" style="display:none">
                      <h2 class="filter-title">فیلترهای فعال</h2>
                      <div class="d-flex align-items-center flex-wrap"  id="active-filters-list-mobile">

                      </div>
                    </section>
                    <section class="mb-4 border-ui shadow-xl filter-container">
                      <h2 class="filter-title">محدوده قیمت</h2>
                      <div class="filter-price">
                        <div class="filter-slider">
                          <div class="price-slider" id="price-slider-mobile" data-min="{{ $minPrice ?? 0 }}" data-max="{{ $maxPrice ?? 0 }}"></div>
                        </div>
                        <ul class="filter-range mb-4">
                          <li>
                            <input
                                type="text"
                                data-value="{{ $minPrice }}"
                                value="{{ $minPrice }}"
                                name="min_price"
                                data-range="{{ $minPrice }}"
                                class="js-slider-range-from min-price-filter"
                                id="min-price-mobile"
                                readonly />

                            <span>تومان</span>
                          </li>
                          <li class="label fw-bold">تا</li>
                          <li>
                            <input type="text"
                                   data-value="{{ $maxPrice }}"
                                   value="{{ $maxPrice }}"
                                   name="max_price"
                                   data-range="{{ $maxPrice }}"
                                   class="js-slider-range-to max-price-filter"
                                   id="max-price-mobile"
                                   readonly />
                            <span>تومان</span>
                          </li>
                        </ul>
                      </div>

                    </section>
                    <section class="mb-4 border-ui shadow-xl filter-container">
                       <h2 class="filter-title">دسته‌بندی</h2>

                        @foreach($categories as $category)
                          <div class="form-check mb-2">
                            <input  class="form-check-input filter-category"
                                    type="checkbox"
                                    value="{{ $category->id }}"
                                    id="mobile-category{{ $category->id }}"
                                    {{ in_array($category->id, $selectedCategories ?? []) ? 'checked' : '' }} />
                            <label class="form-check-label font-16"  for="category{{ $category->id }}" >{{ $category->title }} </label>
                        </div>

                        @endforeach

                    </section>
                    <section class="mb-4 border-ui shadow-xl filter-container">
                      <h2 class="filter-title">برند محصولات</h2>

                       @foreach ($brands as $brand )
                        <div class="form-check mb-2">
                            <input  class="form-check-input filter-brand"
                                    value="{{$brand->id}}"
                                    type="checkbox"
                                    id="mobile-brand{{ $brand->id }}"
                                    {{ in_array($brand->id, $selectedBrands ?? []) ? 'checked' : '' }}/>
                            <label class="form-check-label font-16" for="brand-royal-filter"> {{$brand->title}}</label>
                        </div>

                        @endforeach

                    </section>
                    <section class="mb-4 border-ui shadow-xl filter-container">
                      <h2 class="filter-title">وضعیت موجودی</h2>
                      <div class="form-check mt-2">
                        <input class="form-check-input filter-stock" type="checkbox" id="mobile-available" />
                        <label class="form-check-label mt-1" for="mobile-available">محصولات موجود در انبار</label>
                      </div>
                      <div class="form-check mt-2">
                        <input class="form-check-input filter-discount" type="checkbox" id="mobile-discount" />
                        <label class="form-check-label mt-1" for="mobile-discount">فقط تخفیف خورده‌ها</label>
                      </div>
                    </section>
                  </aside>
                </div>
              </div>
            </div>
          </div>

          <!-- Desktop Filter Sidebar -->
          <div class="col-lg-3 d-lg-block d-none">
            <aside class="">
              <section class="mb-4 border-ui shadow-xl filter-container">
                <!-- Adding a heading for SEO purposes, but hiding it visually -->
                <h4 class="section-title visually-hidden">جستجوی محصولات</h4>
                <label for="search-products" class="filter-title">جستجوی کالا</label>
                <div class="position-relative">
                  <input
                        id="search-products"
                        value="{{ request('q') }}"
                        type="text"
                        class="form-control py-3 rounded-3 w-100 bs-bg-gray-100 product-filter-search"
                        placeholder="جستجوی برند، غذا و ...">
                  <span class="position-absolute me-3 end-0 top-50 translate-middle-y"><i class="bi bi-search"></i></span>
                </div>
              </section>
              <section class="mb-4 border-ui shadow-xl filter-container" id="active-filters" style="display:none">
                <h2 class="filter-title">فیلترهای فعال</h2>
                <div class="d-flex align-items-center flex-wrap"  id="active-filters-list">

                </div>
              </section>


                 <section class="mb-4 border-ui shadow-xl filter-container">
                <h2 class="filter-title">محدوده قیمت</h2>
                <div class="filter-price">
                  <div class="filter-slider">
                    <div class="price-slider"  id="price-slider-desktop" data-min="{{ $minPrice ?? 0 }}" data-max="{{ $maxPrice ?? 0 }}"></div>
                  </div>
                  <ul class="filter-range mb-4">
                    <li>
                      <input type="text"
                      data-value="{{ $minPrice }}"
                      value="{{ $minPrice }}"
                      name="min_price"
                      data-range="{{ $minPrice }}"
                      class="js-slider-range-from min-price-filter"
                      id="min-price-desktop"
                      readonly />
                      <span>تومان</span>
                    </li>
                    <li class="label fw-bold">تا</li>
                    <li>
                      <input type="text"
                      data-value="{{ $maxPrice }}"
                      value="{{ $maxPrice }}"
                      name="max_price"
                      data-range="{{ $maxPrice }}"
                      class="js-slider-range-to max-price-filter"
                       id="max-price-desktop"
                      readonly />
                      <span>تومان</span>
                    </li>
                  </ul>
                </div>

              </section>

              <section class="mb-4 border-ui shadow-xl filter-container">
                <h2 class="filter-title">دسته‌بندی</h2>
                @foreach($categories as $category)

                    <div class="form-check mb-2">

                        <input
                            class="form-check-input filter-category"
                            value="{{ $category->id }}"
                            type="checkbox"
                            id="category{{ $category->id }}"
                             {{ in_array($category->id, $selectedCategories ?? []) ? 'checked' : '' }}
                            >

                        <label
                            class="form-check-label"
                            for="category{{ $category->id }}">

                            {{ $category->title }}

                        </label>

                    </div>

                @endforeach

            </section>

              <section class="mb-4 border-ui shadow-xl filter-container">
                <h2 class="filter-title">برند محصولات</h2>
                @foreach ($brands as $brand )
                    <div class="form-check mb-2">
                        <input  class="form-check-input filter-brand"
                                value="{{$brand->id}}"
                                type="checkbox"
                                id="brand{{ $brand->id }}"
                                {{ in_array($brand->id, $selectedBrands ?? []) ? 'checked' : '' }}/>
                        <label class="form-check-label font-16" for="brand-royal">{{$brand->title}}</label>
                    </div>
                @endforeach


              </section>
              <section class="mb-4 border-ui shadow-xl filter-container">
                <h2 class="filter-title">وضعیت موجودی</h2>
                    <div class="form-check mt-2">
                        <input class="form-check-input filter-stock" type="checkbox" id="desktop-available" />
                        <label class="form-check-label mt-1" for="desktop-available">محصولات موجود در انبار</label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input filter-discount" type="checkbox" id="desktop-discount" />
                        <label class="form-check-label mt-1" for="desktop-discount">فقط تخفیف خورده‌ها</label>
                    </div>
              </section>
            </aside>
          </div>
