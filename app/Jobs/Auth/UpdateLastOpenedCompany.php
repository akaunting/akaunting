<?php

namespace App\Jobs\Auth;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use App\Utilities\Date;

class UpdateLastOpenedCompany extends Job implements ShouldUpdate
{
    public function handle()
    {
        // In UTC, as each company has its own timezone and they are compared with each other
        $this->model->companies()->updateExistingPivot($this->request->get('company_id'), [
            'last_opened_at' => Date::now('UTC')->toDateTimeString(),
        ]);

        return $this->model;
    }
}
