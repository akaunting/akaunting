<?php

namespace App\View\Components\Layouts;

use App\Abstracts\View\Component;

class Wizard extends Component
{
    /** @var bool */
    public $hasCompanies;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->hasCompanies = $this->hasCompanies();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|string
     */
    public function render()
    {
        return view('components.layouts.wizard');
    }

    /**
     * Check if the user has another company to open instead of finishing the wizard of this one.
     */
    protected function hasCompanies(): bool
    {
        if (! $user = user()) {
            return false;
        }

        return $user->withoutEvents(function () use ($user) {
            return $user->companies()->enabled()->count() > 1;
        });
    }
}
