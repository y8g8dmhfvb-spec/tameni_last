@include('frontend.layout.head')
<div id="fixed-top-wrapper" style="position: fixed; top: 0; left: 0; right: 0; z-index: 1000;">
    @if (request()->routeIs('landing'))
        @include('frontend.layout.promo-banner')
    @endif
    @include('frontend.layout.header')
</div>
@yield('content')
@include('frontend.layout.footer')
@include('frontend.layout.foot')
