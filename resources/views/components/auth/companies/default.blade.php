@props(['company', 'text' => false])

@php
    $is_default = user()->default_company_id == $company->id;
    $label = trans('auth.companies.default_label', ['company' => $company->name]);
@endphp

<button type="button" data-default="{{ $company->id }}" aria-pressed="{{ $is_default ? 'true' : 'false' }}" aria-label="{{ $label }}" title="{{ $label }}" @class(['relative z-10 flex items-center justify-center gap-1.5 flex-none px-3 text-sm rounded-lg hover:bg-lilac-900', $is_default ? 'font-bold text-green-700' : 'font-medium text-purple']) style="min-height: 44px; min-width: 44px">
    <span class="{{ $is_default ? 'material-icons' : 'material-icons-outlined' }} text-lg transform rotate-45" data-default-icon aria-hidden="true">push_pin</span>

    @if ($text)
        <span data-default-text>{{ $is_default ? trans('auth.companies.default') : trans('auth.companies.make_default') }}</span>
    @endif
</button>
