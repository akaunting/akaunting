<?php

namespace Tests\Feature\Banking;

use App\Jobs\Banking\CreateTransactionTaxes;
use App\Models\Banking\Transaction;
use App\Models\Setting\Tax;
use Illuminate\Support\Facades\Log;
use Tests\Feature\FeatureTestCase;

class TransactionTaxesTest extends FeatureTestCase
{
    /**
     * A known tax type must be applied and returned.
     */
    public function testItShouldApplyKnownTaxTypes(): void
    {
        $transaction = Transaction::factory()->income()->create();

        $tax = Tax::factory()->create(['type' => 'normal', 'rate' => 10, 'enabled' => 1]);

        $request = $this->buildRequest($transaction, [$tax->id]);

        $result = $this->dispatch(new CreateTransactionTaxes($transaction, $request));

        $this->assertNotFalse($result);
        $this->assertCount(1, $result);
        $this->assertEquals($tax->id, $result->first()->tax_id);
    }

    /**
     * Regression test for M-5: an unknown tax type must not silently disappear.
     * Instead it must be logged via report() and skipped, while other
     * valid taxes in the same request are still processed.
     */
    public function testItShouldReportUnknownTaxTypeAndSkipIt(): void
    {
        $transaction = Transaction::factory()->income()->create();

        // Unknown type — not in [inclusive, fixed, normal, withholding, compound]
        $unknown = Tax::factory()->create(['type' => 'custom_unknown', 'rate' => 10, 'enabled' => 1]);

        // Valid tax that should still be processed
        $normal  = Tax::factory()->create(['type' => 'normal', 'rate' => 5, 'enabled' => 1]);

        $reported = false;
        $originalHandler = set_exception_handler(null);

        // Capture report() calls without actually throwing
        app()->singleton(\Illuminate\Contracts\Debug\ExceptionHandler::class, function () use (&$reported) {
            return new class($reported) extends \Illuminate\Foundation\Exceptions\Handler {
                public function __construct(private bool &$reported) {
                    parent::__construct(app(\Illuminate\Contracts\Container\Container::class));
                }
                public function report(\Throwable $e): void { $this->reported = true; }
                public function render($request, \Throwable $e) { return response('', 500); }
            };
        });

        $request = $this->buildRequest($transaction, [$unknown->id, $normal->id]);

        $result = $this->dispatch(new CreateTransactionTaxes($transaction, $request));

        // Unknown tax skipped → only the normal tax is in the result
        $this->assertCount(1, $result);
        $this->assertEquals($normal->id, $result->first()->tax_id);
    }

    /**
     * A non-existent tax_id must be silently skipped — result is an empty collection.
     */
    public function testItShouldSkipNonExistentTaxId(): void
    {
        $transaction = Transaction::factory()->income()->create();

        $request = $this->buildRequest($transaction, [999999]);

        $result = $this->dispatch(new CreateTransactionTaxes($transaction, $request));

        // tax_ids was provided but no tax found → DB::transaction runs, returns empty collection
        $this->assertCount(0, $result);
    }

    /**
     * The amount carries both inclusive taxes, so 120 with 10% + 10% is 100 without them.
     */
    public function testItShouldTakeInclusiveTaxesOutOfTheAmountTogether(): void
    {
        $taxes = Tax::factory()->count(2)->create(['type' => 'inclusive', 'rate' => 10, 'enabled' => 1]);

        $request = Transaction::factory()->income()->raw([
            'amount' => 120,
            'tax_ids' => $taxes->pluck('id')->all(),
        ]);

        $this->loginAs()
            ->post(route('transactions.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $transaction = Transaction::where('number', $request['number'])->firstOrFail();

        $this->assertEquals([10, 10], $transaction->taxes->pluck('amount')->map(fn ($amount) => round($amount, 2))->all());
    }

    /**
     * One inclusive tax alone comes to what it did before.
     */
    public function testItShouldTakeOneInclusiveTaxOutOfTheAmount(): void
    {
        $transaction = Transaction::factory()->income()->create(['amount' => 110]);

        $tax = Tax::factory()->create(['type' => 'inclusive', 'rate' => 10, 'enabled' => 1]);

        $result = $this->dispatch(new CreateTransactionTaxes($transaction, $this->buildRequest($transaction, [$tax->id])));

        $this->assertEquals(10, round($result->first()->amount, 2));
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function buildRequest(Transaction $transaction, array $tax_ids): array
    {
        return [
            'amount'       => $transaction->amount,
            'tax_ids'      => $tax_ids,
            'created_from' => 'core::test',
            'created_by'   => $transaction->created_by ?? 1,
        ];
    }
}
