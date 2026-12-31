<?php

namespace App\Jobs\Setting;

use Akaunting\Money\Currency as MoneyCurrency;
use App\Abstracts\Job;
use App\Exceptions\Job\NotAllowed;
use App\Jobs\Banking\UpdateAccount;
use App\Models\Banking\Account;
use App\Models\Banking\Transaction;
use App\Models\Document\Document;
use App\Models\Setting\Currency;

class UpdateDefaultCurrency extends Job
{
    protected $code;

    public function booted(...$arguments): void
    {
        $this->code = $arguments[0];
    }

    public function handle(): Currency
    {
        $this->authorize();

        \DB::transaction(function () {
            $old_code = default_currency();

            $currency = Currency::where('code', $this->code)->first();

            if ($currency) {
                $this->model = $this->dispatch(new UpdateCurrency($currency, [
                    'code' => $this->code,
                    'enabled' => 1,
                    'default_currency' => 1,
                ]));
            } else {
                $data = (new MoneyCurrency($this->code))->toArray()[$this->code];

                $this->model = $this->dispatch(new CreateCurrency(array_merge($data, [
                    'company_id' => company_id(),
                    'code' => $this->code,
                    'enabled' => 1,
                    'default_currency' => 1,
                ])));
            }

            $account = Account::find(setting('default.account'));

            if ($account && ($account->currency_code == $old_code)) {
                $this->dispatch(new UpdateAccount($account, ['currency_code' => $this->code]));
            }
        });

        return $this->model;
    }

    /**
     * Determine if this action is applicable.
     */
    public function authorize(): void
    {
        // The rates of the existing records are based on the current default currency
        if (Transaction::withoutGlobalScope('App\Scopes\Transaction')->exists()) {
            $relationship = 'transactions';
        } elseif (Document::withoutGlobalScope('App\Scopes\Document')->exists()) {
            $relationship = 'documents';
        } else {
            return;
        }

        $message = trans('messages.warning.disable_code', [
            'name' => default_currency(),
            'text' => strtolower(trans_choice('general.' . $relationship, 2)),
        ]);

        throw new NotAllowed($message);
    }
}
