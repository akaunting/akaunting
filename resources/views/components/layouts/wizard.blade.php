<!DOCTYPE html>
<html dir="{{ language()->direction() }}" lang="{{ app()->getLocale() }}">
    <x-layouts.wizard.head>
        <x-slot name="title">
            {!! !empty($title->attributes->has('title')) ? $title->attributes->get('title') : $title !!}
        </x-slot>
    </x-layouts.wizard.head>

    <body class="min-h-screen flex justify-center items-center">
        @stack('body_start')

        <x-layouts.wizard.background />

        <div class="container">
            @if ($hasCompanies)
                {{-- Above the wizard on a phone, else on the corner of the page --}}
                <div class="relative sm:absolute top-0 ltr:right-0 rtl:left-0 z-20 flex justify-end px-5">
                    <x-link href="{{ route('auth.companies.index', ['from' => company_id()]) }}" id="wizard-company-switch" class="flex items-center gap-1.5 text-sm font-medium text-purple" style="min-height: 44px" override="class">
                        <span class="material-icons-outlined text-xl" aria-hidden="true">swap_horiz</span>
                        {{ trans('auth.companies.switch') }}
                    </x-link>
                </div>
            @endif

            <x-layouts.wizard.content>
                {!! $content !!}
            </x-layouts.wizard.content>
        </div>

        @stack('body_end')

        <x-layouts.wizard.scripts />
    </body>
</html>
