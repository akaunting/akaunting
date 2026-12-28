@props(['selector' => true])

<div class="w-8 h-8 flex items-center justify-center">
    <img src="{{ asset('public/img/akaunting-logo-green.svg') }}" class="w-6 h-6" alt="Akaunting" />
</div>

<div class="flex ltr:ml-2 rtl:mr-2">
    <span class="w-28 ltr:text-left rtl:text-right block text-base truncate">
        <x-button.hover>
            {{ Str::limit(setting('company.name'), 22) }}
        </x-button.hover>
    </span>

    @if ($selector)
        <div class="absolute top-2 ltr:-right-1 rtl:-left-1">
            <svg class="h-5 w-5 text-gray-400" x-description="Heroicon name: solid/selector" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M10 3a1 1 0 01.707.293l3 3a1 1 0 01-1.414 1.414L10 5.414 7.707 7.707a1 1 0 01-1.414-1.414l3-3A1 1 0 0110 3zm-3.707 9.293a1 1 0 011.414 0L10 14.586l2.293-2.293a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
            </svg>
        </div>
    @endif
</div>
