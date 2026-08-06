<section aria-labelledby="offcanvasCartLabel" class="offcanvas offcanvas-end py-2" id="offcanvasCart" tabindex="-1">
    <div class="offcanvas-header shadow-md">
        <h5 class="offcanvas-title fw-bold" id="offcanvasCartLabel">
            سبد خرید هاپو
            <small class="text-muted fw-bold font-14 ms-1" id="cart-drawer-count">
                ({{ $cartCount ?? 0 }} هاپو‌کالا)
            </small>
        </h5>
        <button aria-label="Close" class="btn-close" data-bs-dismiss="offcanvas" type="button"></button>
    </div>
    <div class="offcanvas-body">
        <div id="cart-drawer-body">
            @include('front.layouts.includes_front.partials.cart-drawer-items')
        </div>
    </div>
</section>
