<!DOCTYPE html>
{{-- The browser keeps this page to show it without a connection, see serviceworker.js. So all it needs is in it, and nothing of the user. --}}
<html dir="{{ language()->direction() }}" lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ trans('errors.title.offline') }} - {{ config('app.name') }}</title>

    <style>
        body {
            align-items: center;
            box-sizing: border-box;
            color: #424242;
            display: flex;
            flex-direction: column;
            font-family: Quicksand, system-ui, sans-serif;
            justify-content: center;
            margin: 0;
            min-height: 100vh;
            padding: 24px;
            text-align: center;
        }

        img {
            height: 64px;
            width: 64px;
        }

        h1 {
            font-size: 32px;
            font-weight: 500;
            margin: 24px 0 8px;
        }

        p {
            font-size: 18px;
            margin: 0 0 24px;
        }

        button {
            background-color: #6ea152;
            border: 0;
            border-radius: 8px;
            color: #ffffff;
            cursor: pointer;
            font: inherit;
            padding: 8px 24px;
        }

        button:hover {
            background-color: #63914a;
        }
    </style>
</head>
<body>
    <img src="data:image/svg+xml;base64,{{ base64_encode(file_get_contents(public_path('img/akaunting-logo-green.svg'))) }}" alt="{{ config('app.name') }}" />

    <h1>{{ trans('errors.title.offline') }}</h1>

    <p>{{ trans('errors.message.offline') }}</p>

    <button type="button" onclick="window.location.reload()">{{ trans('install.refresh') }}</button>

    <script type="text/javascript">
        // The address is still the one of the page that could not be opened
        window.addEventListener('online', function () {
            window.location.reload();
        });
    </script>
</body>
</html>
