@props(['company'])

@if (is_numeric($company->logo))
    <img src="{{ route('uploads.get', ['company_id' => $company->id, 'id' => $company->logo]) }}" alt="" {{ $attributes->merge(['class' => 'flex-none object-cover']) }} onerror="this.nextElementSibling.classList.remove('hidden'); this.classList.add('hidden');" />
@endif

<span aria-hidden="true" {{ $attributes->merge(['class' => 'flex-none bg-lilac-900 text-purple flex items-center justify-center font-bold' . (is_numeric($company->logo) ? ' hidden' : '')]) }}>{{ \App\Utilities\Str::getInitials($company->name) }}</span>
