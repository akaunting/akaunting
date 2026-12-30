<head>
    @stack('head_start')

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8; charset=ISO-8859-1"/>
    <meta name="robots" content="noindex,nofollow">

    <title>{{ trans('maintenance.title') }}</title>

    <base href="{{ config('app.url') . '/' }}">

    <link rel="stylesheet" href="{{ asset_url('css/fonts/material-icons/style.css?v=' . version('short')) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset_url('vendor/quicksand/css/quicksand.css?v=' . version('short')) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset_url('css/app.css?v=' . version('short')) }}" type="text/css">

    @stack('css')

    @stack('stylesheet')

    <script type="text/javascript"><!--
        var url = '{{ url("/" . company_id()) }}';
        var app_url = '{{ config("app.url") }}';
        var asset_url = '{{ asset_url('') }}';
    //--></script>

    @stack('js')

    @stack('scripts')

    @stack('head_end')
</head>
