 <script src="{{asset('assets/front/js/modernizr-3.11.2.min.js')}}"></script>
    <script src="{{asset('assets/front/js/jquery-3.7.1.min.js')}}"></script>
    <script src="{{asset('assets/front/js/bootstrap.bundle-5.3.2.min.js')}}"></script>
    <script src="{{asset('assets/front/plugin/swiper/swiper-bundle.min.js')}}"></script>
    <script src="{{asset('assets/front/plugin/timer/timer.js')}}"></script>
    <script src="{{asset('assets/front/plugin/go-to-top/script.js')}}"></script>
    <script src="{{asset('assets/front/plugin/rasta-contact/script.js')}}"></script>
    <script src="{{asset('assets/front/js/swiperInit.js')}}"></script>
    <script src="{{asset('assets/front/js/megaMenu.js')}}"></script>
    <script src="{{asset('assets/front/js/app.js')}}"></script>
    <script src="{{asset('assets/front/js/sweetalert.js')}}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    @stack('scripts')
    <!-- initial config contact button  -->
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        @if(session('success_newsletter'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success_newsletter') }}"
            });
        @endif


        @if(session('error_newsletter'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error_newsletter') }}"
            });
        @endif


          @if(session('success_contact'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success_contact') }}"
            });
        @endif


        @if(session('error_contact'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error_contact') }}"
            });
        @endif


        document.addEventListener('DOMContentLoaded', function () {
            const msg = document.getElementById('confirmationMessage');

            if (msg) {
                msg.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

                setTimeout(() => {
                    msg.style.transition = 'opacity 0.5s ease';
                    msg.style.opacity = '0';

                    setTimeout(() => {
                        msg.remove();
                    }, 500);

                }, 8000);
            }
        });
        $("#btncollapzion").Collapzion({
        _child_attribute: [
          {
            label: "پشتیبانی تلفنی",

            url: "tel:0930555555555",

            icon: "bi bi-telephone",
          },

          {
            label: "پشتیبانی تلگرام",

            url: "https://tlgrm.me",

            icon: "bi bi-telegram",
          },

          {
            label: "پشتیبانی واتس آپ",

            url: "https://wa.me/444444444",

            icon: "bi-whatsapp",
          },
        ],
      });

      stories();

        function refreshCartDrawer(res) {
            if (res.drawer_html) {
                $('#cart-drawer-body').html(res.drawer_html);
            }
            if (typeof res.count !== 'undefined') {
                $('#cart-drawer-count').text('(' + res.count + ' هاپو‌کالا)');
                $('#cart-count-badge').text(res.count);
            }
        }

        $(document).on('click', '.btn-add-to-cart', function () {

            let variantId = $('#variantSelect').val();
            let qty = $('input[name="count"]').val() || 1;

            let extraServices = [];
            $('.extra-service:checked').each(function () {
                extraServices.push({
                    id: $(this).attr('id'),
                    title: $(this).closest('label').text().trim(),
                    price: $(this).data('price')
                });
            });

            $.ajax({
                url: "{{ route('front.cart.add') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    variant_id: variantId,
                    qty: qty,
                    extra_services: extraServices
                },
                success: function (res) {

                    if (res.status) {
                        refreshCartDrawer(res);

                        Toast.fire({ icon: 'success', title: res.message });

                        let offcanvas = new bootstrap.Offcanvas('#offcanvasCart');
                        offcanvas.show();
                    }
                },
                error: function (xhr) {
                    Toast.fire({ icon: 'error', title: xhr.responseJSON?.message || 'خطا در افزودن به سبد' });
                }
            });
        });

        $(document).on('click', '.cart-drawer-delete', function () {

            let itemId = $(this).data('id');

            $.ajax({
                url: "{{ url('cart/remove') }}/" + itemId,
                type: "DELETE",
                data: { _token: "{{ csrf_token() }}" },
                success: function (res) {
                    refreshCartDrawer(res);
                }
            });
        });
    </script>
