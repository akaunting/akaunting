<?php

namespace App\Widgets;

use App\Abstracts\Widget;
use App\Utilities\Recurring;
use App\Models\Document\Document;
use App\Models\Banking\Transaction;
use Akaunting\Apexcharts\Chart;
use App\Traits\Currencies;
use App\Traits\DateTime;
use App\Utilities\Date;
use Illuminate\Database\Eloquent\Builder;

class ProfitLoss extends Widget
{
    use Currencies, DateTime;

    public $default_name = 'widgets.profit_loss';

    public $description = 'widgets.description.profit_loss';

    public $report_class = 'App\Reports\ProfitLoss';

    public $start_date;

    public $end_date;

    public $period;

    public function show()
    {
        $this->setData();

        return $this->view('widgets.bar_chart', $this->data);
    }

    public function setData(): void
    {
        $this->setFilter();

        $chart = new Chart();

        $chart->setType('bar')
            ->setDefaultLocale($this->getDefaultLocaleOfChart())
            ->setLocales($this->getLocaleTranslationOfChart())
            ->setLegendPosition('top')
            ->setLegendMarkers(['radius' => '12'])
            ->setYaxisLabels(['formatter' => $this->getChartLabelFormatter()])
            ->setLabels(array_values($this->getLabels()))
            ->setColors($this->getColors())
            ->setDataset(trans_choice('general.incomes', 1), 'column', array_values($this->getIncome()))
            ->setDataset(trans_choice('general.expenses', 1), 'column', array_values($this->getExpense()));

        $this->data = [
            'chart' => $chart,
        ];
    }

    public function setFilter(): void
    {
        $financial_year = $this->getFinancialYear();

        $this->start_date = Date::parse(request('start_date', $financial_year->copy()->getStartDate()->toDateString()))->startOfDay();
        $this->end_date = Date::parse(request('end_date', $financial_year->copy()->getEndDate()->toDateString()))->endOfDay();
        $this->period = request('period', 'month');
    }

    public function getLabels(): array
    {
        $labels = [];

        $start_date = $this->start_date->copy();

        $counter = $this->end_date->diffInMonths($this->start_date);

        for ($j = 0; $j <= $counter; $j++) {
            $labels[$j] = $start_date->format($this->getMonthlyDateFormat());

            if ($this->period == 'month') {
                $start_date->addMonth();
            } else {
                $start_date->addMonths(3);
                $j += 2;
            }
        }

        return $labels;
    }

    public function getIncome(): array
    {
        // Invoices
        $totals = $this->sumByPeriod(Document::invoice()->accrued(), 'issued_at');

        // Transactions
        $totals = $this->sumByPeriod(Transaction::income()->isNotDocument()->isNotTransfer(), 'paid_at', $totals);

        return $totals;
    }

    public function getExpense(): array
    {
        // Bills
        $totals = $this->sumByPeriod(Document::bill()->accrued(), 'issued_at');

        // Transactions
        $totals = $this->sumByPeriod(Transaction::expense()->isNotDocument()->isNotTransfer(), 'paid_at', $totals);

        return $totals;
    }

    /**
     * Adds the amounts of the query to the period totals without loading every record as a model.
     *
     * The database sums the amounts per day and currency rate, so the widget gets at most one row
     * per day and rate instead of one model per document or transaction. Only the records with a
     * recurring schedule are still loaded, because Recurring::reflect() needs them as models.
     */
    public function sumByPeriod(Builder $query, string $date_field, array $totals = []): array
    {
        $query = $this->applyFilters($query, ['date_field' => $date_field]);

        // Set up the period keys, as calculateTotals() does
        $totals = $this->calculateTotals(collect(), $date_field, $totals);

        $column = $query->getQuery()->getGrammar()->wrap($query->getModel()->qualifyColumn($date_field));

        $rows = (clone $query)->doesntHave('recurring')
            ->toBase()
            ->selectRaw('DATE(' . $column . ') as day, currency_code, currency_rate, SUM(amount) as amount')
            ->groupByRaw('DATE(' . $column . '), currency_code, currency_rate')
            ->get();

        foreach ($rows as $row) {
            $date = Date::parse($row->day);
            $i = ($this->period == 'month') ? $date->format('Y-m') : $date->quarter;

            if (! isset($totals[$i])) {
                continue;
            }

            $totals[$i] += $this->convertToDefault((double) $row->amount, $row->currency_code, $row->currency_rate);
        }

        // Records with a recurring schedule, reflected into the months they repeat in
        $recurring = (clone $query)->has('recurring')->with('recurring')->get();
        Recurring::reflect($recurring, $date_field);

        return $this->calculateTotals($recurring, $date_field, $totals);
    }

    public function getColors(): array
    {
        return [
            '#8bb475',
            '#fb7185',
        ];
    }

    public function calculateTotals($items, $date_field, $totals = []): array
    {
        $date_format = 'Y-m';

        if ($this->period == 'month') {
            $n = 1;
            $start_date = $this->start_date->format($date_format);
            $end_date = $this->end_date->format($date_format);
            $next_date = $start_date;
        } else {
            $n = 3;
            $start_date = $this->start_date->quarter;
            $end_date = $this->end_date->quarter;
            $next_date = $start_date;
        }

        $s = clone $this->start_date;

        //$totals[$start_date] = 0;
        while ($next_date <= $end_date) {
            if (! isset($totals[$next_date])) {
                $totals[$next_date] = 0;
            }

            if ($this->period == 'month') {
                $next_date = $s->addMonths($n)->format($date_format);
            } else {
                if (isset($totals[4])) {
                    break;
                }

                $next_date = $s->addMonths($n)->quarter;
            }
        }

        $this->setTotals($totals, $items, $date_field, $date_format);

        return $totals;
    }

    public function setTotals(&$totals, $items, $date_field, $date_format): void
    {
        foreach ($items as $item) {
            if ($this->period == 'month') {
                $i = Date::parse($item->$date_field)->format($date_format);
            } else {
                $i = Date::parse($item->$date_field)->quarter;
            }

            if (! isset($totals[$i])) {
                continue;
            }

            $totals[$i] += $item->getAmountConvertedToDefault();
        }

        $precision = currency()->getPrecision();

        foreach ($totals as $key => $value) {
            $totals[$key] = round($value, $precision);
        }
    }
}
