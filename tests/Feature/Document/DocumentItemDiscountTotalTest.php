<?php

namespace Tests\Feature\Document;

use App\Jobs\Document\CreateDocument;
use App\Models\Common\Report;
use App\Models\Document\Document;
use App\Models\Setting\Tax;
use App\Reports\DiscountSummary;
use App\Utilities\Date;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Facade;
use Tests\Feature\FeatureTestCase;

/**
 * The item discount total of a document is what the discounts on its lines take off, as the form shows it: a line
 * of 100 with 10% off has 10 taken off. The line total and the sub total are after that discount already, so the
 * item discount total is for display and the totals of the document do not change with it.
 */
class DocumentItemDiscountTotalTest extends FeatureTestCase
{
    public function testThePercentageDiscountOfALineShouldBeTakenFromItsPrice()
    {
        $document = $this->createDocument([
            ['price' => 100, 'quantity' => 1, 'discount' => 10, 'discount_type' => 'percentage'],
        ]);

        $this->assertSame(
            ['sub_total' => 90.0, 'item_discount' => 10.0, 'total' => 90.0],
            $this->getTotals($document)
        );
    }

    public function testTheDiscountsOfSeveralLinesShouldBeAddedUp()
    {
        $document = $this->createDocument([
            ['price' => 50, 'quantity' => 2, 'discount' => 10, 'discount_type' => 'percentage'],
            ['price' => 40, 'quantity' => 1, 'discount' => 5, 'discount_type' => 'fixed'],
            ['price' => 30, 'quantity' => 1, 'discount' => 0, 'discount_type' => 'percentage'],
        ]);

        // 10% of 2 x 50 and 5 off 40
        $this->assertSame(
            ['sub_total' => 155.0, 'item_discount' => 15.0, 'total' => 155.0],
            $this->getTotals($document)
        );
    }

    public function testThePercentageDiscountOfALineWithAnInclusiveTaxShouldBeTakenFromItsPrice()
    {
        $tax = Tax::factory()->enabled()->create(['type' => 'inclusive', 'rate' => 10]);

        $document = $this->createDocument([
            ['price' => 110, 'quantity' => 1, 'discount' => 10, 'discount_type' => 'percentage', 'tax_ids' => [$tax->id]],
        ]);

        // 10% of 110 is 11, the line comes to 99 of which 9 is the tax
        $this->assertSame(
            ['sub_total' => 90.0, 'item_discount' => 11.0, 'tax' => 9.0, 'total' => 99.0],
            $this->getTotals($document)
        );
    }

    public function testTheDiscountOnTheTotalShouldStayAsItWas()
    {
        $document = $this->createDocument([
            ['price' => 100, 'quantity' => 1, 'discount' => 10, 'discount_type' => 'percentage'],
        ], ['percentage', 10]);

        // 10% of the 90 the line comes to
        $this->assertSame(
            ['sub_total' => 90.0, 'item_discount' => 10.0, 'discount' => 9.0, 'total' => 81.0],
            $this->getTotals($document)
        );
    }

    /**
     * The discount summary works the line discount out from the lines, so it shows 10 for a document saved now, and
     * for one saved before with 9 as its item discount total.
     */
    public function testTheDiscountSummaryShouldShowTheDiscountOfTheLines()
    {
        $document = $this->createDocument([
            ['price' => 100, 'quantity' => 1, 'discount' => 10, 'discount_type' => 'percentage'],
        ]);

        $this->assertSame(10.0, $this->getDiscountSummaryTotal());

        $document->totals()->where('code', 'item_discount')->update(['amount' => 9]);

        $this->assertSame(10.0, $this->getDiscountSummaryTotal());
    }

    protected function createDocument(array $items, ?array $total_discount = null): Document
    {
        $this->loginAs();
        $this->travelTo(Date::parse('2026-06-15 12:00:00'));

        foreach ($items as $index => $item) {
            $items[$index] = array_merge(['name' => 'Line ' . ($index + 1), 'tax_ids' => []], $item);
        }

        $request = array_merge(Document::factory()->invoice()->raw(), [
            'status' => 'sent',
            'issued_at' => '2026-06-10 10:00:00',
            'due_at' => '2026-07-10 10:00:00',
            'items' => $items,
        ]);

        unset($request['discount'], $request['discount_type']);

        if ($total_discount) {
            [$request['discount_type'], $request['discount']] = $total_discount;
        }

        return $this->dispatch(new CreateDocument($request));
    }

    protected function getTotals(Document $document): array
    {
        return $document->totals()->orderBy('sort_order')->get()
            ->mapWithKeys(fn ($total) => [$total->code => round((float) $total->amount, 2)])
            ->all();
    }

    protected function getDiscountSummaryTotal(): float
    {
        $request = Request::create('/' . company_id() . '/common/reports', 'GET', [
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
        ]);

        app()->instance('request', $request);

        Facade::clearResolvedInstance('request');

        $report = new DiscountSummary(new Report([
            'class' => DiscountSummary::class,
            'name' => 'Discount Summary',
            'settings' => ['group' => 'category', 'period' => 'monthly', 'basis' => 'accrual'],
        ]));

        return round((float) array_sum($report->footer_totals['income'] ?? []), 2);
    }
}
