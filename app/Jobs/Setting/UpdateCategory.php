<?php

namespace App\Jobs\Setting;

use App\Abstracts\Job;
use App\Events\Setting\CategoryUpdated;
use App\Events\Setting\CategoryUpdating;
use App\Exceptions\Job\NotAllowed;
use App\Interfaces\Job\ShouldUpdate;
use App\Models\Setting\Category;

class UpdateCategory extends Job implements ShouldUpdate
{
    public function handle(): Category
    {
        $this->authorize();

        event(new CategoryUpdating($this->model, $this->request));

        \DB::transaction(function () {
            $this->model->update($this->request->all());
        });

        event(new CategoryUpdated($this->model, $this->request));

        return $this->model;
    }

    /**
     * Determine if this action is applicable.
     */
    public function authorize(): void
    {
        $type_changed = $this->request->has('type') && ($this->request->get('type') != $this->model->type);

        if ($type_changed && $this->model->isTypeLocked()) {
            $message = trans('messages.error.locked_type', ['name' => escape_html($this->model->name)]);

            throw new NotAllowed($message);
        }

        if (! $relationships = $this->getRelationships()) {
            return;
        }

        if ($type_changed) {
            $message = trans('messages.error.change_type', ['text' => implode(', ', $relationships)]);

            throw new NotAllowed($message);
        }

        if ($this->request->has('enabled') && ! $this->request->get('enabled')) {
            $message = trans('messages.warning.disabled', ['name' => escape_html($this->model->name), 'text' => implode(', ', $relationships)]);

            throw new NotAllowed($message);
        }
    }

    public function getRelationships(): array
    {
        $rels = [
            'items' => 'items',
            'invoices' => 'invoices',
            'invoice_recurring' => 'recurring_invoices',
            'invoice_items' => 'invoices',
            'invoice_recurring_items' => 'recurring_invoices',
            'bills' => 'bills',
            'bill_recurring' => 'recurring_bills',
            'bill_items' => 'bills',
            'bill_recurring_items' => 'recurring_bills',
            'transactions' => 'transactions',
            'transaction_recurring' => 'recurring_transactions',
        ];

        return $this->countRelationships($this->model, $rels);
    }
}
