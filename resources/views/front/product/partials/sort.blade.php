 <div class="category-sort mb-3">
              <div class="content-box">
                <div class="container-fluid">
                  <div class="d-flex align-items-center justify-content-between">
                    <div class="box_filter d-lg-block d-none">
                      <ul class="list-inline text-start mb-0">
                        <li class="list-inline-item title-font ms-0">مرتب سازی بر اساس :</li>
                        <li class="list-inline-item">
                            <a class="active_custom sort-link" data-sort="price_desc" href="#">گران ترین</a>
                        </li>
                        <li class="list-inline-item">
                            <a class="sort-link" data-sort="price_asc" href="#">ارزان ترین</a>
                        </li>
                        <li class="list-inline-item">
                            <a class="sort-link" data-sort="sales" href="#">پروفروش ترین</a>
                        </li>
                        <li class="list-inline-item">
                            <a class="sort-link" data-sort="discount" href="#"> داغ ترین پیشنهادات </a>
                        </li>
                        <li class="list-inline-item">
                            <a class="sort-link" data-sort="popular" href="#">محبوب ترین ها</a>
                        </li>
                      </ul>
                    </div>
                    <div class="box_filter_counter fs-6">
                      <i class="bi bi-card-list me-2 "></i>
                     <span class="result-count"> {{ $products->total()}} کالا </span>
                    </div>
                  </div>
                  <div class="d-lg-none d-block">
                    <form>
                      <h5 class="mb-3">مرتب سازی بر اساس</h5>
                      <select class="form-select sort-products">
                        <option value="price_desc">گران ترین</option>
                        <option value="price_asc">ارزان ترین</option>
                        <option value="sales">پرفروش ترین</option>
                         <option value="discount"> داغ ترین پیشنهادات</option>
                        <option value="popular">محبوب ترین ها</option>
                      </select>
                    </form>
                  </div>
                </div>
              </div>
            </div>
