<!DOCTYPE html>
<html dir="{{ language()->direction() }}" lang="{{ app()->getLocale() }}">
    <x-layouts.auth.head>
        <x-slot name="title">
            {!! !empty($title->attributes->has('title')) ? $title->attributes->get('title') : $title !!}
        </x-slot>
    </x-layouts.auth.head>

    <body class="bg-body">
        @stack('body_start')

        <div id="app" class="min-h-screen bg-no-repeat bg-cover bg-center" style="background-image: url({{ asset('public/img/auth/login-bg.png') }});">
            <div class="flex items-center justify-between gap-4 px-6 py-5">
                <div class="min-w-0">
                    {!! $back ?? '' !!}
                </div>

                <div class="flex items-center gap-4 text-sm min-w-0">
                    <span class="hidden sm:block truncate text-silver-600">{{ user()->email }}</span>

                    <x-link href="{{ route('auth.logout') }}" class="flex items-center gap-1 min-h-11 font-medium text-purple" override="class">
                        <span class="material-icons-outlined text-xl" aria-hidden="true">power_settings_new</span>
                        {{ trans('auth.logout') }}
                    </x-link>
                </div>
            </div>

            <div class="w-full max-w-5xl mx-auto px-6 pb-24 pt-4">
                <img src="{{ asset('public/img/akaunting-logo-green.svg') }}" class="w-12" alt="Akaunting" />

                {!! $content !!}
            </div>
        </div>

        @stack('body_end')

        <x-layouts.auth.scripts />
    </body>
</html>
