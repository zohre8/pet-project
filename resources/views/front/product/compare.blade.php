@extends('front.layouts.front')
@section('body')

    <section class="content">
         <div class="container">
            <div class="row">
                @if($products->count() < 4)
                    <div class="compare-search-box">
                        <div class="compare-search-input">
                            <input
                                type="text"
                                id="compare-search"
                                placeholder= "جستجوی محصول ...">
                            <button id="compare-add-btn">
                                <i class="bi bi-search me-2 lh-sm fs-4"></i>
                            </button>
                        </div>
                        <div id="compare-result" class="compare-dropdown"></div>
                    </div>
                @else
                    <div class="alert alert-info">
                        حداکثر 4 محصول برای مقایسه انتخاب شده است.
                    </div>
                @endif
                @if($products->count()==0)
                    <div class="alert alert-warning">
                      محصولی برای مقایسه انتخاب نشده است.
                    </div>
                @else
                    <div class="row">
                        <div class="table-responsive mt-5">
                        <table class="table compare-table table-bordered">
                        <tbody>
                        <tr>
                            <th width="220">تصویر</th>
                            @foreach($products as $product)

                                <td class="text-center">

                                    <img src="{{$product->photo ? url($product->photo->path) : url('assets/front/cat_default.webp') }}"
                                        style="width:120px;height:120px;object-fit:contain;">

                                </td>

                            @endforeach

                        </tr>
                        <tr>
                            <th>نام محصول</th>
                            @foreach($products as $product)
                                <td>
                                    {{ $product->title }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th> دسته بندی </th>
                            @foreach($products as $product)
                                <td>
                                    {{ $product->category->title ?? '-' }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th>قیمت محصول </th>
                            @foreach($products as $product)
                                <td>
                                    {{ number_format($product->price_first?->price ?? 0) }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th>وضعیت موجودی </th>
                            @foreach($products as $product)
                                <td>
                                    @if($product->available=='instock')
                                        <span class="badge bg-success">
                                           موجود در انبار
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                             موجود نیست
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th> تعداد موجودی </th>
                            @foreach($products as $product)
                                <td>
                                    {{ $product->stock }}
                                </td>
                            @endforeach
                        </tr>
                        @if($allAttributes->count())

                            <tr>
                                <th colspan="{{ $products->count()+1 }}" class="bg-light text-right ">
                                    ویژگی‌ها


                                </th>
                            </tr>

                            @foreach($allAttributes as $attribute)

                            <tr>

                                <th>{{ $attribute->title }}</th>

                                @foreach($products as $product)

                                    @php
                                        $value = $product->attributes
                                            ->where('attribute_id', $attribute->id)
                                            ->first();
                                    @endphp

                                    <td>
                                        {{ $value?->attributeItem?->title ?? '-' }}
                                    </td>

                                @endforeach

                            </tr>

                            @endforeach

                        @endif
                        @if($allServices->count())
                            <tr>
                                <th colspan="{{ $products->count() + 1 }}" class="bg-light text-right">
                                    خدمات
                                </th>
                            </tr>
                            @foreach($allServices as $service)

                            <tr>

                                <th>{{ $service->title }}</th>

                                @foreach($products as $product)



                                <td>
                                    @php
                                        $value = $product->serviceValue($service->id);
                                    @endphp

                                    @if($value == 'دارد')
                                        <span class="badge bg-success">{{ $value }}</span>
                                    @elseif($value == '-')
                                        <span class="badge bg-danger">ندارد</span>
                                    @else
                                        {{ $value }}
                                    @endif
                                </td>

                                @endforeach

                            </tr>

                            @endforeach
                        @endif
                        <tr>
                            <th> عملیات</th>

                            @foreach($products as $product)

                                <td>

                                    <a href="{{ route('front.product.show',$product->slug) }}"
                                    class="btn main-color-one-bg text-white py-2 font-14 rounded-3 d-flex align-items-center justify-content-center btn-add-cart-two mt-2">

                                       نمایش محصول
                                    </a>

                                    <a href="{{ route('front.compare.remove',$product->id) }}"
                                    class="btn btn-outline-danger btn-sm py-2 font-14 rounded-3 d-flex align-items-center justify-content-center w-100 mt-2">
                                        حذف از مقابسه


                                    </a>

                                </td>

                            @endforeach

                        </tr>
                        </tbody>

                        </table>

                        </div>
                    </div>
                @endif

            </div>
        </div>

    </section>

@endsection
@push('scripts')
<script>
    let selectedProduct = null;
    $('#compare-search').keyup(function(e){

        let q=$(this).val();

        if(q.length<3){

            $('#compare-result').hide().html('');
            selectedProduct=null;
            return;
        }

        $.post("{{ route('front.compare.search') }}",{

            _token:"{{ csrf_token() }}",
            q:q

        },function(products){

            let html='';
            if(products.length==0){

            html=`
                <div class="text-center p-4 text-muted">

                {{ read_lang_word('no-products-found') }}

                </div>
            `;

        }else{

            products.forEach(function(product){

                html+=`
                <div class="compare-item"

                    data-id="${product.id}"
                    data-title="${product.title}">

                    <img src="${product.photo}">

                    <div>

                        <h6>${product.title}</h6>

                        <span>${product.category}</span>

                    </div>

                </div>
                `;

            });


            }
            $('#compare-result').html(html).show();

        });

    });
    $(document).on('click','.compare-item',function(){

        $('.compare-item').removeClass('active');

        $(this).addClass('active');

        selectedProduct=$(this).data('id');

        $('#compare-search').val($(this).data('title'));

        $('#compare-result').hide();

    });
    function addCompare(){

        if(!selectedProduct)
            return;

        $.post("{{ route('front.compare.add') }}",{

            _token:"{{ csrf_token() }}",
            product_id:selectedProduct

        },function(res){

            if(res.status){

                location.reload();

            }

        });

    }
    $('#compare-add-btn').click(function(){

        addCompare();

    });
    $('#compare-search').keypress(function(e){

    if(e.which==13){

        e.preventDefault();

        addCompare();

    }

});
</script>
@endpush
