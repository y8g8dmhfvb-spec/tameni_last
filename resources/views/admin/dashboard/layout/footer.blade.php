{{-- Tabler footer — included by master.blade.php (no scripts/jQuery here) --}}
<footer class="footer footer-transparent d-print-none">
    <div class="container-xl">
        <div class="row text-center align-items-center flex-row-reverse">
            <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                <ul class="list-inline list-inline-dots mb-0">
                    <li class="list-inline-item">
                        &copy; {{ date('Y') }}
                        <a href="{{ route('dashboard') }}" class="link-secondary">{{ config('app.name', 'Tameen') }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>
