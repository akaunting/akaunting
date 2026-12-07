<?php

namespace App\Jobs\Banking;

use App\Abstracts\Job;
use App\Events\Banking\AccountUpdating;
use App\Events\Banking\AccountUpdated;
use App\Exceptions\Job\NotAllowed;
use App\Interfaces\Job\ShouldUpdate;
use App\Models\Banking\Account;

class UpdateAccount extends Job implements ShouldUpdate
{
    public function handle(): Account
    {
        $this->authorize();

        event(new AccountUpdating($this->model, $this->request));

        \DB::transaction(function () {
            $this->model->update($this->request->all());

            // Set default account
            if ($this->request['default_account']) {
                setting()->set('default.account', $this->model->id);
                setting()->save();
            }
        });

        event(new AccountUpdated($this->model, $this->request));

        return $this->model;
    }

    /**
     * Determine if this action is applicable.
     */
    public function authorize(): void
    {
        $relationships = $this->getRelationships();

        if (($this->request->has('enabled') && ! $this->request->get('enabled')) && ($this->model->id == setting('default.account'))) {
            $relationships[] = strtolower(trans_choice('general.companies', 1));

            $message = trans('messages.warning.disabled', ['name' => escape_html($this->model->name), 'text' => implode(', ', $relationships)]);

            throw new NotAllowed($message);
        }

        if (! $relationships) {
            return;
        }

        // An account in use stays enabled, as its transactions are paid from or into it; one already disabled can
        // still be updated and enabled again
        if ($this->request->has('enabled') && ! $this->request->get('enabled') && $this->model->enabled) {
            $message = trans('messages.warning.disabled', ['name' => escape_html($this->model->name), 'text' => implode(', ', $relationships)]);

            throw new NotAllowed($message);
        }

        if ($this->request->has('currency_code') && ($this->request->get('currency_code') != $this->model->currency_code)) {
            $message = trans('messages.warning.disable_code', ['name' => escape_html($this->model->name), 'text' => implode(', ', $relationships)]);

            throw new NotAllowed($message);
        }
    }

    public function getRelationships(): array
    {
        $rels = [
            'transactions' => 'transactions',
            'transaction_recurring' => 'recurring_transactions',
        ];

        return $this->countRelationships($this->model, $rels);
    }
}
