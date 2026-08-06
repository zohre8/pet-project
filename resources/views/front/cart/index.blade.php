@extends('front.layouts.front')
@section('styles')
    <link rel="stylesheet" href="{{url('assets/front/plugin/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css')}}" />
@endsection
@section('body')

    <section class="content">
        <div class="container-fluid">
            <ul class="nav nav-tabs mt-xl-3 mt-5 pt-xl-0 pt-5" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active bg-transparent cart-tab" data-bs-toggle="tab" data-bs-target="#cart-tab-pane" type="button" role="tab" aria-controls="cart-tab-pane" aria-selected="true">سبد خرید هاپو</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link bg-transparent cart-tab" data-bs-toggle="tab" data-bs-target="#next-tab-pane" type="button" role="tab" aria-controls="next-tab-pane" aria-selected="false">لیست خرید بعدی پت</button>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">

                <div class="tab-pane fade show active" id="cart-tab-pane" role="tabpanel">

                    @if($items->isEmpty())

                        <div class="row gy-4 my-1">
                            <div class="col-xl-9">
                                <div class="content-box text-center">
                                    <img src="{{asset('assets/image/cart/empty-cart.svg')}}" alt="">
                                    <h6>سبد خرید شما خالی است!</h6>
                                    <p class="text-muted mt-3">می‌توانید برای مشاهده محصولات بیشتر به صفحات زیر بروید.</p>
                                    <a href="{{route('front.index')}}" class="btn main-color-one-bg text-white px-4 mt-3">مشاهده محصولات</a>
                                </div>
                            </div>
                        </div>

                    @else

                        <div class="row gy-4 my-1">
                            <div class="col-xl-9">
                                <div class="content-box">

                                    <div class="row">
                                        <div class="col-10">
                                            <h2 class="h5">
                                                سبد خرید هاپو
                                                <small class="text-muted mt-3 d-inline-block font-16 ms-2" id="cart-items-count">({{$items->sum('qty')}} کالا)</small>
                                            </h2>
                                        </div>
                                        <div class="col-2">
                                            <div class="dropdown dropstart text-end">
                                                <button class="btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bi bi-three-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu flex-column">
                                                    <li><a class="dropdown-item fs-6" href="javascript:void(0)" id="transfer-all-to-saved">انتقال همه به لیست خرید بعدی پت</a></li>
                                                    <li><a class="dropdown-item fs-6" href="javascript:void(0)" id="delete-all-cart">حذف همه کالاها</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="cart-items-box">
                                        @include('front.cart.partials.items', ['items' => $items])
                                    </div>

                                </div>
                            </div>

                            <div class="col-xl-3">
                                <div class="cart-canvases position-sticky top-0">
                                    <div class="item">
                                        <div class="factor">
                                            <div class="d-flex factor-item mb-3 align-items-center justify-content-between">
                                                <h5 class="fw-bold mb-0 h6">قیمت کالاها <span id="factor-items-count">({{$items->sum('qty')}} کالا)</span></h5>
                                                <p class="mb-0 font-17" id="cart-total-price">{{number_format($total)}} تومان</p>
                                            </div>

                                            @if(!empty($discount) && $discount > 0)
                                                <div class="d-flex factor-item mb-3 align-items-center justify-content-between">
                                                    <h5 class="fw-bold mb-0 h6">تخفیف هاپویی</h5>
                                                    <p class="mb-0 font-18 text-danger fw-bold" id="cart-discount">{{number_format($discount)}} تومان</p>
                                                </div>
                                            @endif

                                            <div class="d-flex factor-item mb-3 align-items-center justify-content-between">
                                                <h5 class="fw-bold mb-0 h6">مجموع سبد هاپو</h5>
                                                <p class="mb-0 font-18" id="cart-final-total">{{number_format($total)}} تومان</p>
                                            </div>

                                            <div class="action mt-3 d-flex align-items-center justify-content-center">
                                                <a href="{{route('front.checkout.index')}}" class="btn main-color-two-bg text-white py-2 rounded-2 d-block w-100">پرداخت و تسویه حساب هاپویی</a>
                                            </div>
                                        </div>
                                    </div>
                                    <small class="text-muted d-inline-block my-2 font-13 lh-lg">به دم‌جنبان عزیز: تا زمان تکمیل خرید، این کالاها متعلق به شما نیستند و ممکن است موجودیشان تمام شود! زودتر سفارش را تکمیل کنید. 🐾</small>
                                </div>
                            </div>
                        </div>

                    @endif

                </div>

                <div class="tab-pane fade" id="next-tab-pane" role="tabpanel">

                    @if($savedItems->isEmpty())

                        <div class="row gy-4 my-1">
                            <div class="col-xl-9">
                                <div class="content-box text-center">
                                    <img src="{{asset('assets/image/cart/empty-sfl.webp')}}" class="h-150-px" alt="">
                                    <h6>لیست خرید بعدی شما خالی است!</h6>
                                </div>
                            </div>
                        </div>

                    @else

                        <div class="row gy-4 my-1">
                            <div class="col-xl-9">
                                <div class="content-box">
                                    <div class="row align-items-center">
                                        <div class="col-lg-10">
                                            <h2 class="h5">
                                                لیست خرید بعدی پت
                                                <small class="text-muted mt-3 d-inline-block font-16 ms-2" id="saved-items-count">({{$savedItems->count()}} کالا)</small>
                                            </h2>
                                        </div>
                                    </div>

                                    <div id="saved-items-box">
                                        @include('front.cart.partials.saved-items', ['items' => $savedItems])
                                    </div>

                                </div>
                            </div>
                            <div class="col-xl-3">
                                <div class="cart-canvases position-sticky top-0 d-xl-block d-none">
                                    <div class="item">
                                        <div class="text-xl-center">
                                            <div class="mt-2">
                                                <a href="javascript:void(0)" id="transfer-all-to-cart"class="btn main-color-one-outline main-color-one-color">
                                                    <i class="bi bi-cart me-2"></i>
                                                    انتقال همه به سبد خرید هاپو
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @endif

                </div>

            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script src="{{url('assets/front/plugin/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js')}}"></script>
    <script>
        function initCartTouchSpin() {
            $("input.cart-item-qty").TouchSpin({
                min: 1,
                max: 1000,
                buttondown_class: "btn-counter waves-effect waves-light",
                buttonup_class: "btn-counter waves-effect waves-light"
            });
        }

        $(document).ready(function () {
            initCartTouchSpin();
        });

        function updateCartCounters(total, count, discount) {
            if (typeof total !== 'undefined') {
                var formatted = Number(total).toLocaleString('fa-IR') + ' تومان';
                $('#cart-total-price').text(formatted);
                $('#cart-final-total').text(formatted);
            }
            if (typeof count !== 'undefined') {
                $('#cart-items-count').text('(' + count + ' کالا)');
                $('#factor-items-count').text('(' + count + ' کالا)');
                $('#cart-count-badge').text(count);
            }
            if (typeof discount !== 'undefined' && discount > 0) {
                $('#cart-discount').text(Number(discount).toLocaleString('fa-IR') + ' تومان');
            }
        }

        $(document).on('click', '.cart-item-delete', function (e) {
            e.preventDefault();
            let itemId = $(this).data('id');

            $.ajax({
                url: "{{ url('cart/remove') }}/" + itemId,
                type: 'DELETE',
                data: {_token: "{{ csrf_token() }}"},
                success: function (res) {
                    if (res.status) {
                        updateCartCounters(res.total, res.count, res.discount);
                        location.reload();
                    }
                }
            });
        });

        // تغییر تعداد با TouchSpin (change و mouseup)
        $(document).on('change', '.cart-item-qty', function () {
            let input = $(this);
            let itemId = input.data('id');
            let qty = parseInt(input.val()) || 1;

            if (qty < 1) {
                qty = 1;
                input.val(1);
            }

            $.ajax({
                url: "{{ url('cart/update') }}/" + itemId,
                type: 'POST',
                data: {_token: "{{ csrf_token() }}", qty: qty},
                success: function (res) {
                    if (res.status) {
                        updateCartCounters(res.total, res.count, res.discount);
                        input.data('old-value', qty);
                    }
                },
                error: function (xhr) {
                    let message = xhr.responseJSON?.message || 'خطایی رخ داد';
                    if (typeof Toast !== 'undefined') {
                        Toast.fire({icon: 'error', title: message});
                    } else {
                        alert(message);
                    }
                    input.val(input.data('old-value') || 1);
                }
            });
        });

        $(document).on('focus', '.cart-item-qty', function () {
            $(this).data('old-value', $(this).val());
        });

        $(document).on('click', '.save-for-later-btn', function (e) {
            e.preventDefault();
            let itemId = $(this).data('id');

            $.ajax({
                url: "{{ url('cart/save-for-later') }}/" + itemId,
                type: 'POST',
                data: {_token: "{{ csrf_token() }}"},
                success: function (res) {
                    if (res.status) {
                        location.reload();
                    }
                }
            });
        });

        $(document).on('click', '.move-to-cart-btn', function (e) {
            e.preventDefault();
            let itemId = $(this).data('id');

            $.ajax({
                url: "{{ url('cart/move-to-cart') }}/" + itemId,
                type: 'POST',
                data: {_token: "{{ csrf_token() }}"},
                success: function (res) {
                    if (res.status) {
                        location.reload();
                    }
                },
                error: function (xhr) {
                    let message = xhr.responseJSON?.message || 'خطایی رخ داد';
                    if (typeof Toast !== 'undefined') {
                        Toast.fire({icon: 'error', title: message});
                    } else {
                        alert(message);
                    }
                }
            });
        });

        $('#transfer-all-to-saved').on('click', function () {
            $.ajax({
                url: "{{ route('front.cart.transfer-all-to-saved') }}",
                type: 'POST',
                data: {_token: "{{ csrf_token() }}"},
                success: function () {
                    location.reload();
                }
            });
        });

        $('#transfer-all-to-cart').on('click', function () {
            $.ajax({
                url: "{{ route('front.cart.transfer-all-to-cart') }}",
                type: 'POST',
                data: {_token: "{{ csrf_token() }}"},
                success: function () {
                    location.reload();
                }
            });
        });

        $('#delete-all-cart').on('click', function () {
            if (!confirm('همه کالاهای سبد حذف شوند؟')) return;

            $.ajax({
                url: "{{ route('front.cart.delete-all') }}",
                type: 'DELETE',
                data: {_token: "{{ csrf_token() }}"},
                success: function () {
                    location.reload();
                }
            });
        });
    </script>
@endpush
