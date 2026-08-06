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
          <h1 class="h5">نتیجه برای "{{$q}}"</h1>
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
                  {{-- <div class="read-more-wrap">


                        <div>
                            {!! $shop_setting->text !!}
                        </div>

                    </div> --}}
                  <!-- End read more/less wrapper -->

                  {{-- <label class="read-more-trigger" for="readMore3"></label> --}}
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

document.querySelectorAll(".filter-price").forEach((filterPrice) => {
    let slider = filterPrice.querySelector(".price-slider");
    if(!slider){
        return;
    }

    let lowerInput = filterPrice.querySelector(".min-price-filter");
    let upperInput = filterPrice.querySelector(".max-price-filter");
    let minPrice = Number(slider.dataset.min);
    let maxPrice = Number(slider.dataset.max);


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
        let min = Math.round(values[0]);
        let max = Math.round(values[1]);
        if(handle === 0){
            // lowerInput.value =new Intl.NumberFormat('fa-IR').format(values[0]);
            lowerInput.value = Math.round(values[0]);
        }

        if(handle === 1){
            // upperInput.value = new Intl.NumberFormat('fa-IR').format(values[1]);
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


    $('.filter-brand, .filter-category').on('change',function(){
        let search = $('.product-filter-search').first().val();
        loadProducts(search);
    });

    $('.filter-discount, .filter-stock').on('change',function(){
        let search = $('.product-filter-search').first().val();
        loadProducts(search);
    });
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
    url.searchParams.set(
        'min_price',
        $('.min-price-filter').first().val()
    );

    url.searchParams.set(
        'max_price',
        $('.max-price-filter').first().val()
    );

    loadProducts(search, url.toString());
});

function loadProducts(search = '', url = "{{ route('front.search.filter') }}"){
    let minPrice = persianToEnglishNumber($('.min-price-filter').first().val());
    let maxPrice = persianToEnglishNumber($('.max-price-filter').first().val());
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
        success:function(response){
            $('#products-list').html(response.html);
            $('#pagination').html(response.pagination);
            $('.result-count').text(response.count);
            updateActiveFilters();
        }
    });
}



function persianToEnglishNumber(str){
    return str
        .replace(/[۰-۹]/g, function(d){
            return String.fromCharCode(d.charCodeAt(0) - 1728);
        })
        .replace(/,/g,'')
        .replace(/٬/g,'');
}

function getFilters(){
    let brands = [];
    $('.filter-brand:checked').each(function(){
        brands.push($(this).val());
    });
    let categories = [];
    $('.filter-category:checked').each(function(){
        categories.push($(this).val());
    });

    return {
        brands: brands,
        categories: categories
    };
}


// =======================
// Active Filters
// =======================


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
        <a href="#" class="btn m-1 ms-0 btn-outline-dark btn-sm">
            <i class="bi bi-x"></i>
            جستجو: ${search}
        </a>
        `;
    }
    if(html !== ''){
        $('#active-filters, #active-filters-mobile').show();
        $('#active-filters-list, #active-filters-list-mobile').html(html);
    }else{
        $('#active-filters, #active-filters-mobile').hide();
        $('#active-filters-list, #active-filters-list-mobile').html('');
    }
}

// =======================
// Load first time
// =======================


$(document).ready(function(){
    updateActiveFilters();
});



</script>


@endpush
