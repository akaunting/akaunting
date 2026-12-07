<?php

namespace App\Jobs\Banking;

use App\Abstracts\Job;
use App\Events\Banking\TransactionCreated;
use App\Events\Banking\TransactionCreating;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Interfaces\Utility\TransactionNumber;
use App\Jobs\Banking\CreateTransactionTaxes;
use App\Models\Banking\Transaction;
use App\Utilities\Numbers;
use Illuminate\Support\Str;

class CreateTransaction extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): Transaction
    {
        event(new TransactionCreating($this->request));

        if (! array_key_exists($this->request->get('type'), config('type.transaction'))) {
            $isExpense = str_contains((string) $this->request->get('type', ''), 'expense');
            $isRecurring = ! empty($this->request->get('recurring_frequency')) && $this->request->get('recurring_frequency') !== 'no';

            $type = $isExpense
                ? ($isRecurring ? Transaction::EXPENSE_RECURRING_TYPE : Transaction::EXPENSE_TYPE)
                : ($isRecurring ? Transaction::INCOME_RECURRING_TYPE : Transaction::INCOME_TYPE);

            $this->request->merge(['type' => $type]);
        }

        // The number is checked, used and the next one set in one go, not by two transactions of the company at once
        Numbers::transaction('transactions', function () {
            $this->checkNumber();

            \DB::transaction(function () {
                $this->model = Transaction::create($this->request->all());

                // Upload attachment
                if ($this->request->file('attachment')) {
                    foreach ($this->request->file('attachment') as $attachment) {
                        $media = $this->getMedia($attachment, 'transactions');

                        $this->model->attachMedia($media, 'attachment');
                    }
                }

                $this->dispatch(new CreateTransactionTaxes($this->model, $this->request));

                // Recurring
                $this->model->createRecurring($this->request->all());
            });

            event(new TransactionCreated($this->model, $this->request));
        });

        return $this->model;
    }

    /**
     * A transaction of the company that took the number while this one was on its way leaves it the
     * next one, as the number was free when it was given.
     */
    protected function checkNumber(): void
    {
        $number = $this->request->get('number');
        $type = (string) $this->request->get('type');

        if (empty($number) || ! $this->numberExists($type, $number)) {
            return;
        }

        $suffix = Str::endsWith($type, '-recurring') ? '-recurring' : '';

        $utility = app(TransactionNumber::class);

        $tried = [];

        // A numbering of a module may not skip the numbers in use, so the next one is set until a free one
        while (true) {
            $number = (string) $utility->getNextNumber($type, $suffix, null);

            // A numbering that gives no number or one it gave before keeps the number as it was
            if (($number === '') || isset($tried[$number])) {
                return;
            }

            if (! $this->numberExists($type, $number)) {
                $this->request->merge(['number' => $number]);

                return;
            }

            $tried[$number] = true;

            $utility->increaseNextNumber($type, $suffix, null);
        }
    }

    protected function numberExists(string $type, string $number): bool
    {
        $query = Transaction::where('number', $number);

        if (Str::endsWith($type, '-recurring')) {
            $query->isRecurring();
        }

        if (Str::endsWith($type, '-split')) {
            $query->isSplit();
        }

        return $query->exists();
    }
}
