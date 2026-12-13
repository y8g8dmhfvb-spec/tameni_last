{{--
    The page's single jQuery: node_modules/jquery (package.json) copied by Vite into
    public/build with a content hash. Loaded as a classic, synchronous script because
    inline page scripts and legacy plugins (jquery-validation, steps.js) call $ while
    the page is parsing; Vite module bundles that need jQuery reuse this window.jQuery
    (vite.config.js aliases `jquery` to resources/js/vendor/jquery-global.js).
    Include it once per layout and never add another jQuery <script> to a page.
--}}
<script src="{{ \Illuminate\Support\Facades\Vite::asset('node_modules/jquery/dist/jquery.min.js') }}"></script>
