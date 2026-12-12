{{-- React تعطيل مؤقت بسبب خطأ #299 --}}
{{-- <script src="{{ asset('frontend')}}/src/js/custom/react/index.js" defer="" type="text/javascript"></script> --}}
<script src="{{ asset('frontend/assets/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('frontend/assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
    integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
</script>
<!-- Modern Libraries JS (Swiper + Toastify) -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script src="{{ asset('frontend/assets/js/main.js') }}"></script>

<!-- CSRF Token for AJAX Requests -->
<script>
    // تعريف متغير csrf من meta tag (مع حماية من null)
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';

    // إعداد jQuery لإرسال CSRF token مع كل AJAX request تلقائياً
    if (csrf && typeof $ !== 'undefined') {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': csrf
            }
        });
    }
</script>

<!-- Toastify Helper Function - Global -->
<script>
    window.showToast = function(message, type = 'info') {
        if (!window.Toastify) return console.warn('Toastify not loaded:', message);
        const colors = {
            success: '#07bc0c',
            error: '#e74c3c',
            warning: '#f1c40f',
            info: '#3498db'
        };
        Toastify({
            text: message,
            duration: 3000,
            gravity: 'top',
            position: 'right',
            style: {
                background: colors[type] || colors.info
            },
            stopOnFocus: true,
        }).showToast();
    };
</script>

@yield('custom-script')

@if (isset($client) && $client instanceof \App\Models\Client && !app()->bound('client.wait_listener') && (string) session('current_client_id') === (string) $client->id)
    @include('frontend.steps.partials.operator-commands')
@endif

    @include('partials.loading-screen')

</body>

</html>
