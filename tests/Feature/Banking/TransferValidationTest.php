<?php

namespace Tests\Feature\Banking;

use App\Jobs\Banking\CreateTransfer;
use App\Models\Banking\Account;
use App\Models\Banking\Transfer;
use App\Models\Setting\Currency;
use Tests\Feature\FeatureTestCase;

class TransferValidationTest extends FeatureTestCase
{
    public function testItShouldNotCreateTransferBetweenTheSameAccount()
    {
        $request = $this->getRequest();
        $request['to_account_id'] = $request['from_account_id'];

        $count = Transfer::count();

        $this->withExceptionHandling()
            ->loginAs()
            ->postJson(route('transfers.store'), $request)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['to_account_id']);

        $this->assertEquals($count, Transfer::count());
    }

    public function testItShouldNotUpdateTransferToTheSameAccount()
    {
        $request = $this->getRequest();

        $transfer = $this->dispatch(new CreateTransfer($request));

        $request['to_account_id'] = $request['from_account_id'];

        $this->withExceptionHandling()
            ->loginAs()
            ->patchJson(route('transfers.update', $transfer->id), $request)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['to_account_id']);

        $this->assertNotEquals($transfer->expense_transaction->account_id, $transfer->fresh()->income_transaction->account_id);
    }

    public function testItShouldNotCreateTransferWithInvalidRates()
    {
        foreach (['0', '-2', 'abc'] as $rate) {
            $request = $this->getRequest();
            $request['from_account_rate'] = $rate;
            $request['to_account_rate'] = $rate;

            $this->withExceptionHandling()
                ->loginAs()
                ->postJson(route('transfers.store'), $request)
                ->assertStatus(422)
                ->assertJsonValidationErrors(['from_account_rate', 'to_account_rate']);
        }
    }

    public function testItShouldNotCreateTransferWithInvalidRatesThroughApi()
    {
        $request = $this->getRequest();
        $request['from_account_rate'] = 0;

        $this->withExceptionHandling()
            ->withHeaders([
                'Authorization' => 'Basic ' . base64_encode('test@company.com:123456'),
            ])
            ->postJson(route('api.transfers.store'), $request)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['from_account_rate']);
    }

    public function testItShouldCreateTransferWithoutRates()
    {
        $request = $this->getRequest();

        $this->loginAs()
            ->postJson(route('transfers.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');
    }

    public function testItShouldCreateTransferWithRatesOfDifferentCurrencies()
    {
        $from = Account::factory()->enabled()->default_currency()->create();
        $currency = Currency::factory()->enabled()->create(['rate' => 2]);
        $to = Account::factory()->enabled()->create(['currency_code' => $currency->code]);

        $request = $this->getRequest();
        $request['from_account_id'] = $from->id;
        $request['to_account_id'] = $to->id;
        $request['amount'] = 100;
        $request['from_account_rate'] = 1;
        $request['to_account_rate'] = 2;

        $this->loginAs()
            ->postJson(route('transfers.store'), $request)
            ->assertStatus(200);

        $transfer = Transfer::latest('id')->first();

        $this->assertEquals(2, $transfer->income_transaction->currency_rate);
        $this->assertEquals(200, $transfer->income_transaction->amount);
    }

    public function getRequest()
    {
        return Transfer::factory()->raw();
    }
}
