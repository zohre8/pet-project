@extends('front.layouts.front')
@section('body')

       <section class="card-categories site-slider">
      <div class="container-fluid">
        <div class="section-title mt-xl-4 mt-5 pt-xl-0 pt-5 mb-5">
          <div class="section-title-title">
            <h1 class="fw-900 h4">
              جستجو
              <span class="with-highlight ms-1">محصولات</span>
            </h1>
            <div class="Dottedsquare"></div>
          </div>
        </div>
        <div class="d-flex align-items-center mt-4 alert alert-light shadow-box rounded-3">
          <span class="h3 main-color-one-color me-3 fw-900 result-count">{{count($products)}}</span>
          <h1 class="h5">نتیجه برای "{{$searchTitle }}"</h1>
        </div>
        <div class="row gy-4 mt-2">
            @include('front.product.partials.filter_sidebar')

          <!-- Products Grid -->
          <div class="col-lg-9">
                @include('front.product.partials.sort')

                <div class="row gy-4" id="products-list">
                    @include('front.product.partials.products')
                </div>

                <!-- Pagination -->
                <div id="pagination">
                    @if($products->hasPages())
                        {{ $products->links('vendor.pagination.front') }}
                    @endif
                </div>
          </div>

          <!-- SEO Description -->
          <div class="col-12">
            <div class="content-box">
              <div class="container-fluid">
                <div class="product-desc-content">
                  <input class="read-more-state" id="readMore3" type="checkbox" />

                  <!-- Read more/less wrapper -->

                   <div class="product-desc-content">
                        <input class="read-more-state" id="readMore2" type="checkbox" />
                        <div class="read-more-wrap">
                            {!! $shop_setting->text !!}
                        </div>
                        <label class="read-more-trigger" for="readMore2"></label>
                    </div>


                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

@endsection
@push('scripts')
<script>

        let priceTimer;
        let search_Timer;
        let currentPage = 1;
        let currentSort = 'price_desc';
        let currentCategory = "{{ request('category') }}";
        let defaultMinPrice = null;
        let defaultMaxPrice = null;

        let currentFilterMinPrice = null;
        let currentFilterMaxPrice = null;
        let isUpdatingSlider = false;

        let minPrice = persianToEnglishNumber($('.min-price-filter').first().val());
        let maxPrice = persianToEnglishNumber($('.max-price-filter').first().val());

        document.querySelectorAll(".filter-price").forEach((filterPrice) => {
            let slider = filterPrice.querySelector(".price-slider");
            if(!slider){
                return;
            }

            let lowerInput = filterPrice.querySelector(".min-price-filter");
            let upperInput = filterPrice.querySelector(".max-price-filter");
            let minPrice = Number(slider.dataset.min);
            let maxPrice = Number(slider.dataset.max);

            if(defaultMinPrice === null){
                defaultMinPrice = minPrice;
                defaultMaxPrice = maxPrice;
            }

            noUiSlider.create(slider, {

                start:[
                    minPrice,
                    maxPrice
                ],

                connect:true,

                range:{
                    min:minPrice,
                    max:maxPrice
                },

                step:300,

                format:{
                    to:function(value){
                        return Math.round(value);
                    },

                    from:function(value){
                        return Number(value);
                    }
                }

            });

            slider.noUiSlider.on("update",function(values,handle){

            if(isUpdatingSlider){
                return;
            }
                let min = Math.round(values[0]);
                let max = Math.round(values[1]);
                if(handle === 0){
                    lowerInput.value = Math.round(values[0]);
                }

                if(handle === 1){
                    upperInput.value = Math.round(values[1]);
                }

                if(slider.id === 'price-slider-desktop'){
                    document.getElementById('min-price-mobile').value = new Intl.NumberFormat('fa-IR').format(min);
                    document.getElementById('max-price-mobile').value = new Intl.NumberFormat('fa-IR').format(max);
                }

                if(slider.id === 'price-slider-mobile'){
                    document.getElementById('min-price-desktop').value = new Intl.NumberFormat('fa-IR').format(min);
                    document.getElementById('max-price-desktop').value = new Intl.NumberFormat('fa-IR').format(max);
                }

                if(handle === 1){

                    clearTimeout(priceTimer);

                    priceTimer = setTimeout(function(){

                        let search = $('.product-filter-search').first().val();

                        loadProducts(search);

                    },500);

                }
            });
        });

        $('.filter-category').on('change', function(){

            let value = $(this).val();
            let checked = $(this).prop('checked');

            $('.filter-category').each(function(){

                if($(this).val() == value){
                    $(this).prop('checked', checked);
                }

            });


            let search = $('.product-filter-search').first().val();

            loadProducts(search);

        });


        $('.filter-brand').on('change', function(){

            let value = $(this).val();
            let checked = $(this).prop('checked');

            $('.filter-brand').each(function(){

                if($(this).val() == value){
                    $(this).prop('checked', checked);
                }

            });


            let search = $('.product-filter-search').first().val();

            loadProducts(search);

        });


        $('.filter-discount, .filter-stock').on('change',function(){

            let search = $('.product-filter-search').first().val();

            loadProducts(search);

        });

        $('.sort-products').on('change',function(){

            currentSort = $(this).val();

            let search = $('.product-filter-search').first().val();

            loadProducts(search);

        });

        $('.sort-link').on('click',function(e){

            e.preventDefault();

            $('.sort-link').removeClass('active_custom');

            $(this).addClass('active_custom');

            currentSort = $(this).data('sort');

            let search = $('.product-filter-search').first().val();

            loadProducts(search);

        });

        $('.product-filter-search').on('keyup',function(){
            let value = $(this).val();
            $('.product-filter-search').val(value);
            updateActiveFilters();
            clearTimeout(search_Timer);

            search_Timer = setTimeout(function(){
                loadProducts(value);
            },500);
        });

        $(document).on('click', '#pagination a', function(e){

            e.preventDefault();

            let url = new URL($(this).attr('href'));

            let search = $('.product-filter-search').first().val();

            url.searchParams.set('q', search);
            if(
            Number(min) !== defaultMinPrice ||
            Number(max) !== defaultMaxPrice
            ){
                url.searchParams.set('min_price', min);
                url.searchParams.set('max_price', max);
            }else{
                url.searchParams.delete('min_price');
                url.searchParams.delete('max_price');
            }

            loadProducts(search, url.toString());
        });

        function updateUrl() {
            let params = new URLSearchParams();
            let filters = getFilters();
            let search = $('.product-filter-search').first().val();

            if (filters.categories.length) {
                params.set('category', filters.categories.join(','));
            }

            if (filters.brands.length) {
                params.set('brand', filters.brands.join(','));
            }

            if (search.trim() !== '') {
                params.set('q', search);
            }

            let minPrice = persianToEnglishNumber($('.min-price-filter').first().val());
            let maxPrice = persianToEnglishNumber($('.max-price-filter').first().val());

            minPrice = Number(minPrice);
            maxPrice = Number(maxPrice);

        if (
            !Number.isNaN(minPrice) &&
            !Number.isNaN(maxPrice) &&
            (
                minPrice !== defaultMinPrice ||
                maxPrice !== defaultMaxPrice
            )
        ) {
            params.set('min_price', minPrice);
            params.set('max_price', maxPrice);
        }

            let url = window.location.pathname;
            if (params.toString()) {
                url += '?' + params.toString();
            }

            window.history.pushState({}, '', url);
        }

        function loadProducts(search = '', url = "{{ route('front.search.filter') }}"){
            if(url === "{{ route('front.search.filter') }}"){
                updateUrl();
            }
            let minPrice = persianToEnglishNumber($('.min-price-filter').first().val());
            let maxPrice = persianToEnglishNumber($('.max-price-filter').first().val());

            if(Number(minPrice) === 0 && Number(maxPrice) === 0){
                minPrice = '';
                maxPrice = '';
            }


            let filters = getFilters();

            $.ajax({
                url: url,
                type:"GET",
                data:{
                    q:search,
                    min_price:minPrice,
                    max_price:maxPrice,
                    brands:filters.brands,
                    categories:filters.categories,
                    category: currentCategory,
                    discount:$('.filter-discount:checked').length ? 1 : 0,
                    stock:$('.filter-stock:checked').length ? 1 : 0,
                    sort: currentSort,
                },
                success: function(response){
            $('#products-list').html(response.html);
            $('#pagination').html(response.pagination);
            $('.result-count').text(response.count);

            isUpdatingSlider = true;


            let rangeMin = Number(response.minPrice ?? defaultMinPrice);
            let rangeMax = Number(response.maxPrice ?? defaultMaxPrice);

            let selectedMin = Number(minPrice);
            let selectedMax = Number(maxPrice);

            if (!selectedMin) selectedMin = rangeMin;
            if (!selectedMax) selectedMax = rangeMax;

            selectedMin = Math.max(selectedMin, rangeMin);
            selectedMax = Math.min(selectedMax, rangeMax);

            if (selectedMin > selectedMax) {
                selectedMin = rangeMin;
                selectedMax = rangeMax;
            }

            let desktop = document.getElementById('price-slider-desktop');
            let mobile = document.getElementById('price-slider-mobile');

            if (desktop && desktop.noUiSlider) {

                desktop.noUiSlider.updateOptions({
                    range: {
                        min: rangeMin,
                        max: rangeMax
                    }
                });

                desktop.noUiSlider.set([selectedMin, selectedMax]);
            }

            if (mobile && mobile.noUiSlider) {

                mobile.noUiSlider.updateOptions({
                    range: {
                        min: rangeMin,
                        max: rangeMax
                    }
                });

                mobile.noUiSlider.set([selectedMin, selectedMax]);
            }

            $('#min-price-desktop').val(new Intl.NumberFormat('fa-IR').format(selectedMin));
            $('#max-price-desktop').val(new Intl.NumberFormat('fa-IR').format(selectedMax));
            $('#min-price-mobile').val(new Intl.NumberFormat('fa-IR').format(selectedMin));
            $('#max-price-mobile').val(new Intl.NumberFormat('fa-IR').format(selectedMax));

            updateActiveFilters();

            setTimeout(function(){
                isUpdatingSlider = false;
            },100);
        }


            });
        }

        function persianToEnglishNumber(str){

            if(!str) return '';

            return str
                .replace(/[۰-۹]/g, function(d){
                    return String.fromCharCode(d.charCodeAt(0) - 1728);
                })
                .replace(/,/g,'')
                .replace(/٬/g,'');
        }

        function getFilters(){
            let brands = [];

            $('.d-lg-block  .filter-brand:checked').each(function(){
                brands.push($(this).val());
            });


            let categories = [];

            $('.d-lg-block .filter-category:checked').each(function(){
                categories.push($(this).val());
            });

            return {
                brands:[...new Set(brands)],
                categories:[...new Set(categories)]
            };
        }

        function updateActiveFilters(){



            let html = '';
            let search = '';

            $('.product-filter-search').each(function(){

                if($(this).val().trim() !== ''){
                    search = $(this).val();
                }

            });


            if(search !== ''){
                html += `
                    <a href="#" class="btn m-1 ms-0 btn-outline-dark btn-sm remove-filter"
                    data-type="search">
                        <i class="bi bi-x"></i>
                        جستجو: ${search}
                    </a>
                    `;
            }

            $('.d-lg-block .filter-category:checked').each(function(){

                let title = $(this)
                    .closest('.form-check')
                    .find('label')
                    .text()
                    .trim();


                html += `
                    <a href="#" class="btn m-1 ms-0 btn-outline-dark btn-sm remove-filter"
                    data-type="category"
                    data-value="${$(this).val()}">
                        <i class="bi bi-x"></i>
                        دسته: ${title}
                    </a>
                    `;

            });

        let shownBrands = [];

            $('.filter-brand:checked').each(function(){

                let id = $(this).val();

                if(shownBrands.includes(id)){
                    return;
                }

                shownBrands.push(id);

                let title = $(this)
                    .closest('.form-check')
                    .find('label')
                    .text()
                    .trim();


                html += `
                    <a href="#" class="btn m-1 ms-0 btn-outline-dark btn-sm remove-filter"
                    data-type="brand"
                    data-value="${id}">
                        <i class="bi bi-x"></i>
                        برند: ${title}
                    </a>
                `;

            });


            if($('.d-lg-block .filter-stock:checked').length){

                html += `
                    <a href="#" class="btn m-1 ms-0 btn-outline-dark btn-sm remove-filter"
                    data-type="stock">
                        <i class="bi bi-x"></i>
                        موجود در انبار
                    </a>
                    `;

            }

            if($('.d-lg-block .filter-discount:checked').length){

            html += `
                <a href="#" class="btn m-1 ms-0 btn-outline-dark btn-sm remove-filter"
                data-type="discount">
                    <i class="bi bi-x"></i>
                    تخفیف دار
                </a>
                `;

            }



            currentFilterMinPrice = persianToEnglishNumber($('.min-price-filter').first().val());
            currentFilterMaxPrice = persianToEnglishNumber($('.max-price-filter').first().val());
            if(
                    currentFilterMinPrice &&
                    currentFilterMaxPrice &&
                    (
                        Number(currentFilterMinPrice) !== defaultMinPrice ||
                        Number(currentFilterMaxPrice) !== defaultMaxPrice
                    )
                ){

                html += `
                    <a href="#"
                    class="btn m-1 ms-0 btn-outline-dark btn-sm remove-filter"
                    data-type="price">

                        <i class="bi bi-x"></i>
                        قیمت:
                        ${Number(currentFilterMinPrice).toLocaleString()}
                    تا
                    ${Number(currentFilterMaxPrice).toLocaleString()}

                    </a>
                `;

            }



            if(html !== ''){

                $('#active-filters, #active-filters-mobile').show();

                $('#active-filters-list, #active-filters-list-mobile')
                .html(html);

            }else{

                $('#active-filters, #active-filters-mobile').hide();

                $('#active-filters-list, #active-filters-list-mobile')
                .html('');

            }

        }

        $(document).on('click','.remove-filter',function(e){

            e.preventDefault();


            let type = $(this).data('type');
            let value = $(this).data('value');


            if(type === 'search'){

                $('.product-filter-search').val('');

                let desktop = document.getElementById('price-slider-desktop');
            let mobile = document.getElementById('price-slider-mobile');

            if(desktop && desktop.noUiSlider){
                isUpdatingSlider = true;

                desktop.noUiSlider.set([
                    defaultMinPrice,
                    defaultMaxPrice
                ]);
            }

            if(mobile && mobile.noUiSlider){
                isUpdatingSlider = true;

                mobile.noUiSlider.set([
                    defaultMinPrice,
                    defaultMaxPrice
                ]);
            }

            setTimeout(function(){
                isUpdatingSlider = false;
            },100);

            }


            if(type === 'category'){

                $('.filter-category[value="'+value+'"]')
                .prop('checked',false);

            }


            if(type === 'brand'){

                $('.filter-brand[value="'+value+'"]')
                .prop('checked',false);

            }


            if(type === 'stock'){

                $('.filter-stock')
                .prop('checked',false);

            }


            if(type === 'discount'){

                $('.filter-discount')
                .prop('checked',false);

            }

            if(type === 'price'){

            let desktop = document.getElementById('price-slider-desktop');
            let mobile = document.getElementById('price-slider-mobile');


            if(desktop && desktop.noUiSlider){

                desktop.noUiSlider.set([
                    desktop.dataset.min,
                    desktop.dataset.max
                ]);

            }


            if(mobile && mobile.noUiSlider){

                mobile.noUiSlider.set([
                    mobile.dataset.min,
                    mobile.dataset.max
                ]);

            }

        }


            let search = $('.product-filter-search')
                .first()
                .val();


            loadProducts(search);


        });

        $(document).ready(function(){
            updateActiveFilters();
        });

        $(document).on('click','.favorite-btn',function(e){

    e.preventDefault();

    let button = $(this);
    let icon = button.find('i');

    let productId = button.data('product-id');
    let variantId = button.data('variant-id');


    $.ajax({
        url: "{{ route('front.wishlist') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            product_id: productId,
            variant_id: variantId
        },

        success:function(response){

            if(response.status === 'added'){

                icon.removeClass('bi-heart text-dark')
                    .addClass('bi-heart-fill text-danger');

            }else{

                icon.removeClass('bi-heart-fill text-danger')
                    .addClass('bi-heart text-dark');

            }

        },

        error:function(xhr){

            if(xhr.status === 401){
                  Toast.fire({
                    icon: 'warning',
                    title: 'ابتدا وارد حساب کاربری شوید'
                });
            }

        }
    });


});
</script>


@endpush
