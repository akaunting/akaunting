<?php

namespace App\View\Components\Reconciliations;

use App\Abstracts\View\Component;

/**
 * The header of the Clear column on the reconciliation pages, with a checkbox that clears or opens every listed
 * transaction at once. Without transactions there is nothing to check, so it is the column's title only.
 */
class SelectAll extends Component
{
    /** @var bool */
    public $hasTransactions;

    /**
     * Create a new component instance.
     *
     * @param  \Illuminate\Support\Collection|array  $transactions
     */
    public function __construct($transactions = [])
    {
        $this->hasTransactions = count($transactions) > 0;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|string
     */
    public function render()
    {
        return view('components.reconciliations.select-all');
    }
}
