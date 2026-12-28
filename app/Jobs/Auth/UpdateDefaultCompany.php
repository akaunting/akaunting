<?php

namespace App\Jobs\Auth;

use App\Abstracts\Job;
use App\Exceptions\Job\NotAllowed;
use App\Interfaces\Job\ShouldUpdate;
use App\Traits\Users;

class UpdateDefaultCompany extends Job implements ShouldUpdate
{
    use Users;

    public function handle()
    {
        $this->authorize();

        // Not fillable, so the user forms and the API can not set it for another user
        $this->model->forceFill([
            'default_company_id' => $this->getDefaultCompanyId(),
        ])->save();

        return $this->model;
    }

    /**
     * Determine if this action is applicable.
     */
    public function authorize(): void
    {
        // The default company is chosen only by the user themself
        if ($this->model->id !== user()?->id) {
            throw new NotAllowed(trans('companies.error.not_user_company'));
        }

        $company_id = $this->getDefaultCompanyId();

        if ($company_id && ! $this->isEnabledUserCompany($company_id)) {
            throw new NotAllowed(trans('companies.error.not_user_company'));
        }
    }

    protected function getDefaultCompanyId(): ?int
    {
        return ((int) $this->request->get('default_company_id')) ?: null;
    }
}
