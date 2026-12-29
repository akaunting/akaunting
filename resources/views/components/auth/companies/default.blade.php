@props(['company', 'text' => false])

@php
    $is_default = user()->default_company_id == $company->id;
    $label = trans('auth.companies.default_label', ['company' => $company->name]);
@endphp

<button type="button" v-on:click="onChangeDefault($event, {{ (int) $company->id }})" data-default="{{ $company->id }}" aria-pressed="{{ $is_default ? 'true' : 'false' }}" aria-label="{{ $label }}" title="{{ $label }}" @class(['relative z-10 flex items-center justify-center gap-1.5 flex-none min-h-11 min-w-11 px-3 text-sm rounded-lg hover:bg-lilac-900', $is_default ? 'font-bold text-green-700' : 'font-medium text-purple'])>
    <span data-default-on @class(['material-icons text-lg transform rotate-45', 'hidden' => ! $is_default]) aria-hidden="true">push_pin</span>
    <span data-default-off @class(['material-icons-outlined text-lg transform rotate-45', 'hidden' => $is_default]) aria-hidden="true">push_pin</span>

    @if ($text)
        <span data-default-on @class(['hidden' => ! $is_default])>{{ trans('auth.companies.default') }}</span>
        <span data-default-off @class(['hidden' => $is_default])>{{ trans('auth.companies.make_default') }}</span>
    @endif
</button>
