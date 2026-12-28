@php
    $is_rtl = language()->direction() === 'rtl';
    $is_paginated = $companies->hasPages() || $search !== '';
    $has_search = $is_paginated || $companies->count() > 6;

    // The head of the page removes them from the session
    $messages = collect(session('flash_notification'))->pluck('message');

    $getOpenUrl = fn ($company) => route('companies.open', array_filter(['company_id' => $company->id, 'from' => $current?->id]));

    $getInfo = function ($company, $with_time = false) {
        $tax_number = $company->tax_number ? trans('general.tax_number') . ' ' . $company->tax_number : null;

        return collect([
            $company->country ? trans('countries.' . $company->country) : null,
            $company->currency,
            ($with_time && $company->last_opened_at) ? $company->last_opened_at->diffForHumans() : $tax_number,
        ])->filter()->implode(' · ');
    };
@endphp

@push('stylesheet')
    <style type="text/css">
        .company-card { transition: border-color .15s; }
        .company-card:hover { border-color: #55588b; }
        .company-link::after { content: ''; position: absolute; inset: 0; border-radius: inherit; }
        .company-toast { background: #2a2b44; }
        #company-list { grid-template-columns: repeat(auto-fit, minmax(min(100%, 400px), 1fr)); }
        #company-search-form { width: 100%; }
        #company-no-match { grid-column: 1 / -1; }

        @media (min-width: 640px) {
            #company-search-form { max-width: 20rem; }
        }
    </style>
@endpush

<!DOCTYPE html>
<html dir="{{ language()->direction() }}" lang="{{ app()->getLocale() }}">
    <x-layouts.auth.head>
        <x-slot name="title">{{ trans_choice('general.companies', 2) }}</x-slot>
    </x-layouts.auth.head>

    <body class="bg-body">
        @stack('body_start')

        <div class="min-h-screen bg-no-repeat bg-cover bg-center" style="background-image: url({{ asset('public/img/auth/login-bg.png') }});">
            <div class="flex items-center justify-between gap-4 px-6 py-5">
                <div class="min-w-0">
                    @if ($current)
                        <x-link href="{{ $back_url }}" class="flex items-center gap-2 text-sm font-medium text-purple" style="min-height: 44px" override="class">
                            <span class="material-icons-outlined text-xl" aria-hidden="true">{{ $is_rtl ? 'arrow_forward' : 'arrow_back' }}</span>
                            <span class="truncate">{{ trans('auth.companies.back', ['company' => $current->name]) }}</span>
                        </x-link>
                    @endif
                </div>

                <div class="flex items-center gap-4 text-sm min-w-0">
                    <span class="hidden sm:block truncate text-silver-600">{{ user()->email }}</span>

                    <x-link href="{{ route('auth.logout') }}" class="flex items-center gap-1 font-medium text-purple" style="min-height: 44px" override="class">
                        <span class="material-icons-outlined text-xl" aria-hidden="true">power_settings_new</span>
                        {{ trans('auth.logout') }}
                    </x-link>
                </div>
            </div>

            <div id="company-page" class="w-full max-w-5xl mx-auto px-6 pb-24 pt-4">
                <img src="{{ asset('public/img/akaunting-logo-green.svg') }}" class="w-12" alt="Akaunting" />

                <h2 class="text-3xl font-light text-black mt-5">
                    {{ ($last && ! $current) ? trans('auth.companies.continue_title') : trans('auth.companies.title') }}
                </h2>

                @if ($lost_default)
                    <div role="status" class="w-full bg-orange-100 text-orange-900 p-3 mt-4 rounded-lg font-semibold text-sm">
                        {{ trans('auth.companies.default_lost') }}
                    </div>
                @endif

                @foreach ($messages as $message)
                    <div role="status" class="w-full bg-orange-100 text-orange-900 p-3 mt-4 rounded-lg font-semibold text-sm">
                        {{ $message }}
                    </div>
                @endforeach

                @if ($unfinished)
                    <div role="status" class="w-full bg-orange-100 text-orange-900 p-3 mt-4 rounded-lg font-semibold text-sm">
                        {{ trans('auth.companies.wizard_unfinished', ['company' => $unfinished->name]) }}
                    </div>
                @endif

                @if ($last)
                    <div id="company-last" @class(['company-card relative flex flex-wrap items-center gap-6 mt-6 p-6 bg-white rounded-2xl border shadow-lg', user()->default_company_id == $last->id ? 'border-green' : 'border-gray-200']) data-card="{{ $last->id }}">
                        <x-auth.companies.logo :company="$last" class="w-24 h-24 rounded-2xl text-3xl" />

                        <div class="flex-1 min-w-0" style="flex-basis: 16rem">
                            <span class="block text-sm font-medium text-purple">{{ trans('auth.companies.last_opened', ['time' => $last->last_opened_at->diffForHumans()]) }}</span>

                            <span class="flex items-center gap-2 flex-wrap mt-1">
                                <span dir="auto" class="text-2xl font-bold text-black">{{ $last->name }}</span>

                                <x-auth.companies.badges :company="$last" />
                            </span>

                            <span class="block text-sm text-silver-600 mt-1">{{ $getInfo($last) }}</span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <x-auth.companies.default :company="$last" text />

                            <x-link href="{{ $getOpenUrl($last) }}" id="company-continue" class="company-link flex items-center gap-2 px-6 py-3 text-base font-bold text-white bg-green-700 hover:bg-green-800 rounded-lg" override="class">
                                {{ trans('auth.companies.continue') }}
                                <span class="material-icons-outlined text-xl" aria-hidden="true">{{ $is_rtl ? 'arrow_back' : 'arrow_forward' }}</span>
                            </x-link>
                        </div>
                    </div>
                @endif

                @if ($last || $has_search)
                    <div class="flex flex-wrap items-center justify-between gap-3 mt-8">
                        @if ($last)
                            <h3 id="company-others" class="text-lg font-semibold text-black">{{ trans('auth.companies.others') }}</h3>
                        @endif

                        @if ($has_search)
                            <form method="GET" action="{{ route('auth.companies.index') }}" id="company-search-form" data-server="{{ $is_paginated ? 1 : 0 }}">
                                @if ($current)
                                    <input type="hidden" name="from" value="{{ $current->id }}" />
                                @endif

                                <label for="company-search" class="sr-only">{{ trans('auth.companies.search') }}</label>

                                <input type="search" name="search" id="company-search" value="{{ $search }}" placeholder="{{ trans('auth.companies.search') }}" autocomplete="off" class="w-full text-sm px-3 py-2.5 rounded-lg border border-light-gray text-black placeholder-silver-500 bg-white focus:outline-none focus:ring-transparent focus:border-purple" />
                            </form>
                        @endif
                    </div>
                @endif

                <ul id="company-list" @class(['grid gap-3', ($last || $has_search) ? 'mt-4' : 'mt-6'])>
                    @foreach ($companies as $company)
                        {{-- The one on top is here too, but only for the search --}}
                        <li @class(['company-card relative flex items-center min-w-0 bg-white rounded-xl border', user()->default_company_id == $company->id ? 'border-green' : 'border-gray-200', 'hidden' => $last?->id === $company->id]) data-company data-card="{{ $company->id }}" data-last="{{ $last?->id === $company->id ? 1 : 0 }}" data-search="{{ $company->name . ' ' . $company->tax_number }}">
                            <x-link href="{{ $getOpenUrl($company) }}" id="company-{{ $company->id }}" class="company-link flex items-center flex-1 min-w-0 gap-4 p-3" override="class">
                                <x-auth.companies.logo :company="$company" class="w-11 h-11 rounded-lg text-sm" />

                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center gap-2 flex-wrap">
                                        <span dir="auto" class="font-bold text-black truncate">{{ $company->name }}</span>

                                        <x-auth.companies.badges :company="$company" :current="$current?->id === $company->id" />
                                    </span>

                                    <span class="block text-sm text-silver-600 truncate mt-0.5">{{ $getInfo($company, true) }}</span>
                                </span>
                            </x-link>

                            <x-auth.companies.default :company="$company" />
                        </li>
                    @endforeach

                    <li id="company-no-match" @class(['px-4 py-8 text-center text-sm text-silver-600', 'hidden' => $companies->isNotEmpty()])>
                        {{ ($search === '' && $companies->isEmpty()) ? trans('auth.error.no_company') : trans('general.no_matching_data') }}
                    </li>
                </ul>

                @if ($companies->hasPages())
                    <div class="flex items-center justify-between gap-4 mt-2 text-sm font-medium text-purple">
                        <span>
                            @if (! $companies->onFirstPage())
                                <x-link href="{{ $companies->previousPageUrl() }}" class="flex items-center" style="min-height: 44px" override="class">{{ trans('pagination.previous') }}</x-link>
                            @endif
                        </span>

                        <span>
                            @if ($companies->hasMorePages())
                                <x-link href="{{ $companies->nextPageUrl() }}" class="flex items-center" style="min-height: 44px" override="class">{{ trans('pagination.next') }}</x-link>
                            @endif
                        </span>
                    </div>
                @endif

                @if ($companies->isNotEmpty())
                    <p class="flex items-center gap-1.5 mt-4 text-sm text-silver-600">
                        <span class="material-icons-outlined text-lg transform rotate-45 flex-none" aria-hidden="true">push_pin</span>
                        {{ trans('auth.companies.default_description') }}
                    </p>
                @endif

                @if ($current)
                    <div class="flex flex-wrap gap-x-6 mt-2 text-sm font-medium text-purple">
                        @can('create-common-companies')
                            <x-link href="{{ route('companies.create', ['company_id' => $current->id]) }}" class="flex items-center gap-1.5" style="min-height: 44px" override="class">
                                <span class="material-icons-outlined text-xl" aria-hidden="true">add_circle_outline</span>
                                {{ trans('general.title.new', ['type' => trans_choice('general.companies', 1)]) }}
                            </x-link>
                        @endcan

                        @can('read-common-companies')
                            <x-link href="{{ route('companies.index', ['company_id' => $current->id]) }}" class="flex items-center gap-1.5" style="min-height: 44px" override="class">
                                <span class="material-icons-outlined text-xl" aria-hidden="true">settings</span>
                                {{ trans('general.title.manage', ['type' => trans_choice('general.companies', 2)]) }}
                            </x-link>
                        @endcan
                    </div>
                @endif
            </div>
        </div>

        <div role="status" class="fixed bottom-6 inset-x-6 z-50 flex justify-center pointer-events-none">
            <span id="company-message" class="company-toast hidden px-5 py-3.5 rounded-xl shadow-lg text-sm font-semibold text-white"></span>
        </div>

        @stack('body_end')

        <script type="text/javascript">
            (function () {
                var page = document.getElementById('company-page');
                var list = document.getElementById('company-list');
                var message = document.getElementById('company-message');
                var form = document.getElementById('company-search-form');
                var timer;

                var text = {!! json_encode([
                    'default' => trans('auth.companies.default'),
                    'make_default' => trans('auth.companies.make_default'),
                    'error' => trans('errors.title.500'),
                ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};

                function showMessage(content) {
                    message.textContent = content;
                    message.classList.remove('hidden');

                    clearTimeout(timer);

                    timer = setTimeout(function () {
                        message.classList.add('hidden');
                    }, 5000);
                }

                function setDefault(button, is_default) {
                    var icon = button.querySelector('[data-default-icon]');
                    var label = button.querySelector('[data-default-text]');
                    var card = button.closest('[data-card]');

                    button.setAttribute('aria-pressed', is_default ? 'true' : 'false');

                    button.classList.toggle('font-bold', is_default);
                    button.classList.toggle('text-green-700', is_default);
                    button.classList.toggle('font-medium', ! is_default);
                    button.classList.toggle('text-purple', ! is_default);

                    icon.classList.toggle('material-icons', is_default);
                    icon.classList.toggle('material-icons-outlined', ! is_default);

                    card.classList.toggle('border-green', is_default);
                    card.classList.toggle('border-gray-200', ! is_default);

                    if (label) {
                        label.textContent = is_default ? text.default : text.make_default;
                    }
                }

                page.addEventListener('click', function (event) {
                    var button = event.target.closest('[data-default]');

                    if (! button || page.dataset.saving) {
                        return;
                    }

                    var is_default = button.getAttribute('aria-pressed') !== 'true';
                    var data = new FormData();

                    data.append('default_company_id', is_default ? button.dataset.default : '');

                    page.dataset.saving = 1;

                    fetch(@json(route('auth.companies.default')), {
                        method: 'POST',
                        body: data,
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': window.Laravel.csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    }).then(function (response) {
                        return response.json();
                    }).then(function (response) {
                        if (response.success) {
                            page.querySelectorAll('[data-default]').forEach(function (other) {
                                setDefault(other, is_default && other.dataset.default === button.dataset.default);
                            });
                        }

                        showMessage(response.message || text.error);
                    }).catch(function () {
                        showMessage(text.error);
                    }).finally(function () {
                        delete page.dataset.saving;
                    });
                });

                // All the companies are on the page unless they are paginated, so they are filtered here
                if (form && form.dataset.server !== '1') {
                    var search = document.getElementById('company-search');

                    form.addEventListener('submit', function (event) {
                        event.preventDefault();
                    });

                    search.addEventListener('input', function () {
                        var value = search.value.trim().toLocaleLowerCase();
                        var count = 0;

                        // The one on top moves into the list while searching
                        [document.getElementById('company-last'), document.getElementById('company-others')].forEach(function (element) {
                            element && element.classList.toggle('hidden', value !== '');
                        });

                        list.querySelectorAll('[data-company]').forEach(function (company) {
                            var is_match = company.dataset.search.toLocaleLowerCase().includes(value) && (value !== '' || company.dataset.last !== '1');

                            company.classList.toggle('hidden', ! is_match);

                            count += is_match ? 1 : 0;
                        });

                        document.getElementById('company-no-match').classList.toggle('hidden', count > 0);
                    });
                }
            })();
        </script>

        <x-layouts.auth.scripts />
    </body>
</html>
