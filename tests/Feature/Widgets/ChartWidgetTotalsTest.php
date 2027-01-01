<?php

namespace Tests\Feature\Widgets;

use App\Models\Banking\Transaction;
use App\Models\Common\Recurring as RecurringModel;
use App\Models\Common\Widget;
use App\Models\Document\Document;
use App\Utilities\Date;
use App\Utilities\Recurring;
use App\Utilities\Widgets;
use App\Widgets\CashFlow;
use App\Widgets\ProfitLoss;
use Tests\Feature\FeatureTestCase;

/**
 * The chart widgets sum the amounts in the database; these tests compare their totals with the
 * totals of every record loaded as a model, which is how the widgets calculated them before.
 */
class ChartWidgetTotalsTest extends FeatureTestCase
{
    public function testProfitLossWidgetMatchesTotalsOfTheModels()
    {
        $this->loginAs();

        $this->createRecords();

        $widget = $this->getWidget(ProfitLoss::class);
        $widget->setData();

        $income = $this->getModelTotals(Document::invoice()->accrued()->with('recurring')->get(), 'issued_at', $widget);
        $income = $this->getModelTotals(Transaction::income()->isNotDocument()->isNotTransfer()->with('recurring')->get(), 'paid_at', $widget, $income);

        $expense = $this->getModelTotals(Document::bill()->accrued()->with('recurring')->get(), 'issued_at', $widget);
        $expense = $this->getModelTotals(Transaction::expense()->isNotDocument()->isNotTransfer()->with('recurring')->get(), 'paid_at', $widget, $expense);

        $this->assertEquals(array_values($income), $widget->data['chart']->datasets[0]->data);
        $this->assertEquals(array_values($expense), $widget->data['chart']->datasets[1]->data);
        $this->assertNotEquals(0, array_sum($income));
    }

    public function testProfitLossWidgetStillReflectsRecurringDocuments()
    {
        $this->loginAs();

        $invoice = Document::factory()->invoice()->sent()->create([
            'issued_at' => Date::now()->startOfYear()->addDays(2)->toDateTimeString(),
        ]);

        RecurringModel::create([
            'company_id' => $invoice->company_id,
            'recurable_id' => $invoice->id,
            'recurable_type' => Document::class,
            'frequency' => 'monthly',
            'interval' => 1,
            'started_at' => $invoice->issued_at,
            'limit_by' => 'count',
            'limit_count' => 3,
            'auto_send' => 0,
        ]);

        $widget = $this->getWidget(ProfitLoss::class);
        $widget->setData();

        $expected = $this->getModelTotals(Document::invoice()->accrued()->with('recurring')->get(), 'issued_at', $widget);
        $expected = $this->getModelTotals(Transaction::income()->isNotDocument()->isNotTransfer()->with('recurring')->get(), 'paid_at', $widget, $expected);

        $this->assertEquals(array_values($expected), $widget->data['chart']->datasets[0]->data);

        // The schedule repeats the invoice in later months, so the year holds more than one copy of it
        $this->assertGreaterThan($invoice->amount + 0.01, array_sum($widget->data['chart']->datasets[0]->data));
    }

    public function testCashFlowWidgetMatchesTotalsOfTheModels()
    {
        $this->loginAs();

        $this->createRecords();

        $widget = $this->getWidget(CashFlow::class);
        $widget->setData();

        $income = $expense = [];

        foreach (Transaction::isNotTransfer()->get() as $transaction) {
            $month = Date::parse($transaction->paid_at)->format('Y-m');
            $amount = $transaction->getAmountConvertedToDefault();

            if ($transaction->type == 'income') {
                $income[$month] = ($income[$month] ?? 0) + $amount;
            } else {
                $expense[$month] = ($expense[$month] ?? 0) - $amount;
            }
        }

        $data = $widget->data['chart']->datasets;

        $this->assertEquals(round(array_sum($income), 2), round(array_sum($data[0]->data), 2));
        $this->assertEquals(round(array_sum($expense), 2), round(array_sum($data[1]->data), 2));
    }

    protected function createRecords(): void
    {
        $start = Date::now()->startOfYear();

        foreach ([5, 40, 75, 120] as $days) {
            Document::factory()->invoice()->sent()->create(['issued_at' => $start->copy()->addDays($days)->toDateTimeString()]);
            Document::factory()->bill()->received()->create(['issued_at' => $start->copy()->addDays($days + 3)->toDateTimeString()]);
            Transaction::factory()->income()->create(['paid_at' => $start->copy()->addDays($days + 1)->toDateTimeString()]);
            Transaction::factory()->expense()->create(['paid_at' => $start->copy()->addDays($days + 2)->toDateTimeString()]);
        }

        // A draft is not accrued and must stay out of the totals
        Document::factory()->invoice()->draft()->create(['issued_at' => $start->copy()->addDays(10)->toDateTimeString()]);
    }

    protected function getWidget(string $class)
    {
        $model = Widget::where('class', $class)->first() ?? Widget::create([
            'company_id' => company_id(),
            'dashboard_id' => user()->dashboards()->first()->id,
            'class' => $class,
            'name' => $class,
            'sort' => 1,
            'settings' => ['width' => 'w-full'],
        ]);

        return Widgets::getClassInstance($model);
    }

    /**
     * The totals as the widgets calculated them before: every record loaded as a model.
     */
    protected function getModelTotals($items, string $date_field, ProfitLoss $widget, array $totals = []): array
    {
        Recurring::reflect($items, $date_field);

        return $widget->calculateTotals($items, $date_field, $totals);
    }
}
