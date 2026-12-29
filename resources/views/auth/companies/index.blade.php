@php
    $is_rtl = language()->direction() === 'rtl';
    $is_paginated = $companies->hasPages() || $search !== '';
    $has_search = $is_paginated || $companies->count() > 6;

    // The head of the layout removes them from the session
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

<x-layouts.user>
    <x-slot name="title">
        {{ trans_choice('general.companies', 2) }}
    </x-slot>

    <x-slot name="back">
        @if ($current)
            <x-link href="{{ $back_url }}" class="flex items-center gap-2 min-h-11 text-sm font-medium text-purple" override="class">
                <span class="material-icons-outlined text-xl" aria-hidden="true">{{ $is_rtl ? 'arrow_forward' : 'arrow_back' }}</span>
                <span class="truncate">{{ trans('auth.companies.back', ['company' => $current->name]) }}</span>
            </x-link>
        @endif
    </x-slot>

    <x-slot name="content">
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

        @if ($not_opened)
            <div role="status" class="w-full bg-orange-100 text-orange-900 p-3 mt-4 rounded-lg font-semibold text-sm">
                {{ $not_opened }}
            </div>
        @endif

        @if ($last)
            <div id="company-last" v-show="! search" @class(['relative flex flex-wrap items-center gap-6 mt-6 p-6 bg-white rounded-2xl border shadow-lg transition-colors hover:border-purple', user()->default_company_id == $last->id ? 'border-green' : 'border-gray-200']) data-card="{{ $last->id }}">
                <x-auth.companies.logo :company="$last" class="w-24 h-24 rounded-2xl text-3xl" />

                <div class="flex-1 basis-64 min-w-0">
                    <span class="block text-sm font-medium text-purple">{{ trans('auth.companies.last_opened', ['time' => $last->last_opened_at->diffForHumans()]) }}</span>

                    <span class="flex items-center gap-2 flex-wrap mt-1">
                        <span dir="auto" class="text-2xl font-bold text-black">{{ $last->name }}</span>

                        <x-auth.companies.badges :company="$last" />
                    </span>

                    <span class="block text-sm text-silver-600 mt-1">{{ $getInfo($last) }}</span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <x-auth.companies.default :company="$last" text />

                    <x-link href="{{ $getOpenUrl($last) }}" id="company-continue" class="flex items-center gap-2 px-6 py-3 text-base font-bold text-white bg-green-700 hover:bg-green-800 rounded-lg after:absolute after:inset-0" override="class">
                        {{ trans('auth.companies.continue') }}
                        <span class="material-icons-outlined text-xl" aria-hidden="true">{{ $is_rtl ? 'arrow_back' : 'arrow_forward' }}</span>
                    </x-link>
                </div>
            </div>
        @endif

        @if ($last || $has_search)
            <div class="flex flex-wrap items-center justify-between gap-3 mt-8">
                @if ($last)
                    <h3 v-show="! search" class="text-lg font-semibold text-black">{{ trans('auth.companies.others') }}</h3>
                @endif

                @if ($has_search)
                    {{-- All the companies are on the page unless they are paginated, so they are filtered on it --}}
                    <form method="GET" action="{{ route('auth.companies.index') }}" id="company-search-form" class="w-full sm:max-w-xs" @if (! $is_paginated) v-on:submit.prevent @endif>
                        @if ($current)
                            <input type="hidden" name="from" value="{{ $current->id }}" />
                        @endif

                        <label for="company-search" class="sr-only">{{ trans('auth.companies.search') }}</label>

                        <input type="search" name="search" id="company-search" value="{{ $search }}" placeholder="{{ trans('auth.companies.search') }}" autocomplete="off" @if (! $is_paginated) v-on:input="onSearch" @endif class="w-full text-sm px-3 py-2.5 rounded-lg border border-light-gray text-black placeholder-silver-500 bg-white focus:outline-none focus:ring-transparent focus:border-purple" />
                    </form>
                @endif
            </div>
        @endif

        <ul id="company-list" @class(['grid grid-cols-[repeat(auto-fit,minmax(min(100%,400px),1fr))] gap-3', ($last || $has_search) ? 'mt-4' : 'mt-6'])>
            @foreach ($companies as $company)
                {{-- The one on top is here too, but only for the search --}}
                <li v-show="isListed({{ (int) $company->id }})" @class(['relative flex items-center min-w-0 bg-white rounded-xl border transition-colors hover:border-purple [&[v-cloak]]:hidden', user()->default_company_id == $company->id ? 'border-green' : 'border-gray-200']) @if ($last?->id === $company->id) v-cloak @endif data-company data-card="{{ $company->id }}">
                    <x-link href="{{ $getOpenUrl($company) }}" id="company-{{ $company->id }}" class="flex items-center flex-1 min-w-0 gap-4 p-3 after:absolute after:inset-0" override="class">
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

            <li id="company-no-match" v-show="! found_companies.length" class="col-span-full px-4 py-8 text-center text-sm text-silver-600 [&[v-cloak]]:hidden" @if ($companies->isNotEmpty()) v-cloak @endif>
                {{ ($search === '' && $companies->isEmpty()) ? trans('auth.error.no_company') : trans('general.no_matching_data') }}
            </li>
        </ul>

        @if ($companies->hasPages())
            <div class="flex items-center justify-between gap-4 mt-2 text-sm font-medium text-purple">
                <span>
                    @if (! $companies->onFirstPage())
                        <x-link href="{{ $companies->previousPageUrl() }}" class="flex items-center min-h-11" override="class">{{ trans('pagination.previous') }}</x-link>
                    @endif
                </span>

                <span>
                    @if ($companies->hasMorePages())
                        <x-link href="{{ $companies->nextPageUrl() }}" class="flex items-center min-h-11" override="class">{{ trans('pagination.next') }}</x-link>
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
                    <x-link href="{{ route('companies.create', ['company_id' => $current->id]) }}" class="flex items-center gap-1.5 min-h-11" override="class">
                        <span class="material-icons-outlined text-xl" aria-hidden="true">add_circle_outline</span>
                        {{ trans('general.title.new', ['type' => trans_choice('general.companies', 1)]) }}
                    </x-link>
                @endcan

                @can('read-common-companies')
                    <x-link href="{{ route('companies.index', ['company_id' => $current->id]) }}" class="flex items-center gap-1.5 min-h-11" override="class">
                        <span class="material-icons-outlined text-xl" aria-hidden="true">settings</span>
                        {{ trans('general.title.manage', ['type' => trans_choice('general.companies', 2)]) }}
                    </x-link>
                @endcan
            </div>
        @endif

        <div role="status" class="fixed bottom-6 inset-x-6 z-50 flex justify-center pointer-events-none">
            <span id="company-message" v-show="message" v-text="message" class="px-5 py-3.5 bg-purple-900 rounded-xl shadow-lg text-sm font-semibold text-white [&[v-cloak]]:hidden" v-cloak></span>
        </div>
    </x-slot>

    <x-script.declaration :value="[
        'companies' => $companies->map(fn ($company) => ['id' => $company->id, 'search' => $company->name . ' ' . $company->tax_number])->values()->all(),
        'last_company_id' => $last?->id,
        'default_company_url' => route('auth.companies.default'),
        'error_message' => trans('errors.title.500'),
    ]" />

    <x-script folder="auth" file="companies" />
</x-layouts.user>
