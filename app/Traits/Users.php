<?php

namespace App\Traits;

use App\Models\Auth\UserInvitation;
use App\Utilities\Date;
use Illuminate\Support\Facades\Route;

trait Users
{
    /**
     * Get user logged in
     *
     * @return object
     */
    public function getCurrentUser()
    {
        return user();
    }

    /**
     * Check user company assignment
     *
     * @param  $id
     *
     * @return boolean
     */
    public function isUserCompany($id)
    {
        $user = user();

        if (empty($user)) {
            return app()->runningInConsole() ? true : false;
        }

        $company = $user->withoutEvents(function () use ($user, $id) {
            return $user->companies()->where('id', $id)->first();
        });

        return !empty($company);
    }

    public function isNotUserCompany($id)
    {
        return !$this->isUserCompany($id);
    }

    /**
     * Check if the logged in user can open the company
     *
     * @param  $id
     *
     * @return boolean
     */
    public function isEnabledUserCompany($id)
    {
        $user = user();

        if (empty($user)) {
            return false;
        }

        return $user->withoutEvents(function () use ($user, $id) {
            return $user->companies()->enabled()->where('companies.id', $id)->exists();
        });
    }

    /**
     * Check if the logged in user can manage the given user
     *
     * @param  $target
     *
     * @return boolean
     * @see \App\Models\Auth\User::scopeManageable()
     */
    public function isUserManageable($target)
    {
        if (empty($target)) {
            return false;
        }

        return user_model_class()::query()->manageable()->whereKey($target->id)->exists();
    }

    public function isNotUserManageable($target)
    {
        return !$this->isUserManageable($target);
    }

    /**
     * Check user dashboard assignment
     *
     * @param  $id
     *
     * @return boolean
     */
    public function isUserDashboard($id)
    {
        $user = user();

        if (empty($user)) {
            return app()->runningInConsole() ? true : false;
        }

        $dashboard = $user->withoutEvents(function () use ($user, $id) {
            return $user->dashboards()->where('id', $id)->first();
        });

        return !empty($dashboard);
    }

    public function isNotUserDashboard($id)
    {
        return !$this->isUserDashboard($id);
    }

    /**
     * Get the fist company of active user
     *
     * @return null|\App\Models\Common\Company
     */
    public function getFirstCompanyOfUser()
    {
        $user = user();

        if (empty($user)) {
            return null;
        }

        $company = $user->withoutEvents(function () use ($user) {
            return $user->companies()->enabled()->first();
        });

        if (empty($company)) {
            return null;
        }

        return $company;
    }

    /**
     * Get the companies the active user can open, with only the settings shown to choose one of them
     *
     * @param  string $search
     * @param  int    $limit
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getCompaniesOfUser($search = '', $limit = 100)
    {
        $user = user();

        return $user->withoutEvents(function () use ($user, $search, $limit) {
            return $this->getCompanyQueryOfUser()
                ->when($search !== '', fn ($query) => $query->searchSettings(['company.name', 'company.tax_number'], $search))
                ->lastOpened($user->default_company_id)
                ->paginate($limit)
                ->through(fn ($company) => $this->setCompanyAttributesOfUser($company));
        });
    }

    /**
     * Get one of the companies the active user can open, as in the list of them
     *
     * @param  int $id
     *
     * @return null|\App\Models\Common\Company
     */
    public function getCompanyOfUser($id)
    {
        if (empty($id)) {
            return null;
        }

        return user()->withoutEvents(function () use ($id) {
            $company = $this->getCompanyQueryOfUser()->where('companies.id', $id)->first();

            return $company ? $this->setCompanyAttributesOfUser($company) : null;
        });
    }

    protected function getCompanyQueryOfUser()
    {
        // The company is not opened yet, so nothing about its records is here
        return user()->companies()->withPivot('last_opened_at')->enabled()->withSettings([
            'company.name',
            'company.logo',
            'company.country',
            'company.tax_number',
            'default.currency',
            'wizard.completed',
        ]);
    }

    protected function setCompanyAttributesOfUser($company)
    {
        $company->setCommonSettingsAsAttributes();

        $last_opened_at = $company->pivot->last_opened_at;

        $company->setAttribute('last_opened_at', $last_opened_at ? Date::parse($last_opened_at, 'UTC') : null);
        $company->setAttribute('wizard_completed', (bool) $company->settings->firstWhere('key', 'wizard.completed')?->value);

        return $company;
    }

    /**
     * Get the company to open without asking: the only one of the active user or the default one
     *
     * @return null|\App\Models\Common\Company
     */
    public function getDefaultCompanyOfUser()
    {
        $user = user();

        if (empty($user)) {
            return null;
        }

        return $user->withoutEvents(function () use ($user) {
            $companies = $user->companies()->enabled()->limit(2)->get();

            if ($companies->count() < 2) {
                return $companies->first();
            }

            if (empty($user->default_company_id)) {
                return null;
            }

            return $user->companies()->enabled()->where('companies.id', $user->default_company_id)->first();
        });
    }

    /**
     * Get the companies the user can open on login, which only they choose.
     *
     * @param  $user
     *
     * @return array
     */
    public function getDefaultCompanies($user)
    {
        if ($user->id != user()->id) {
            return [];
        }

        $companies = $user->companies()->enabled()->take(setting('default.select_limit'))->get();

        if ($companies->count() < 2) {
            return [];
        }

        if ($user->default_company_id && ! $companies->contains('id', $user->default_company_id)) {
            $default_company = $user->companies()->enabled()->where('companies.id', $user->default_company_id)->first();

            // Over the limit of the list, or not available to the user anymore
            if ($default_company) {
                $companies->push($default_company);
            } else {
                $user->default_company_id = null;
            }
        }

        return $companies->sortBy('name')->pluck('name', 'id')->toArray();
    }

    /**
     * Get the page that opens a company for the active user, or asks which one to open
     *
     * @return string
     */
    public function getCompanyPageOfUser()
    {
        $company = $this->getDefaultCompanyOfUser();

        if (empty($company)) {
            return route('auth.companies.index');
        }

        return route('companies.open', ['company_id' => $company->id]);
    }

    public function getLandingPageOfUser()
    {
        $user = user();

        if (empty($user)) {
            return route('login');
        }

        // The role and the landing page can be of the company, so it is opened first
        if (empty(company_id())) {
            return $this->getCompanyPageOfUser();
        }

        $route_name = $user->isCustomer()
                    ? 'portal.dashboard'
                    : (Route::has($user->landing_page) ? $user->landing_page : 'dashboard');

        return route($route_name, ['company_id' => company_id()]);
    }

    /**
     * Checks if the given user has a pending invitation.
     *
     * @return bool
     */
    public function hasPendingInvitation()
    {
        return $this->getPendingInvitation() ? true : false;
    }

    /**
     * Returns if the given user has a pending invitation.
     *
     * @return null|UserInvitation
     */
    public function getPendingInvitation()
    {
        return UserInvitation::where('user_id', $this->id)->first();
    }
}
