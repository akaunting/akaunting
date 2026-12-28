@props(['company', 'current' => false])

@if ($current)
    <span class="px-2.5 py-1 text-xs font-medium rounded-xl bg-purple-100 text-purple-700">{{ trans('auth.companies.current') }}</span>
@endif

@if (! $company->wizard_completed)
    <span class="px-2.5 py-1 text-xs font-medium rounded-xl bg-orange-100 text-orange-900">{{ trans('auth.companies.wizard') }}</span>
@endif
