{{-- Without a name, the form leaves it out of what it posts --}}
<div class="inline-flex items-center">
    @if ($hasTransactions)
        <label class="ltr:mr-2 rtl:ml-2 cursor-pointer" for="reconciliation-select-all">
            {{ trans('general.clear') }}
        </label>

        <input type="checkbox"
            id="reconciliation-select-all"
            class="rounded-sm text-purple border-gray-300 cursor-pointer focus:outline-none focus:ring-transparent"
            title="{{ trans('general.select_all') }}"
            aria-label="{{ trans('general.select_all') }}"
            v-model="all_cleared"
        />

        {{-- The same empty label as the rows' checkboxes have, so that this one stands above them --}}
        <label class="ltr:ml-2 rtl:mr-2" for="reconciliation-select-all"></label>
    @else
        {{ trans('general.clear') }}
    @endif
</div>
