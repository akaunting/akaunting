@stack('scripts_start')

<script src="{{ asset_url('js/install.min.js?v=' . version('short')) }}"></script>

@stack('body_css')

@stack('body_stylesheet')

@stack('body_js')

@stack('body_scripts')

@stack('scripts_end')
