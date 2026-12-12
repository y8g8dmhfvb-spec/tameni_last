{{-- Filament realtime: injected once at the end of <body> on every panel page (AdminPanelProvider). --}}
<script>window.REVERB_CONFIG = window.REVERB_CONFIG || @json(\App\Support\LiveBroadcast::clientConfig());</script>
@vite('resources/js/filament-live.js')
