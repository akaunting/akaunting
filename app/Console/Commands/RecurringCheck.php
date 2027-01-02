<?php

namespace App\Console\Commands;

use App\Events\Banking\TransactionCreated;
use App\Events\Banking\TransactionRecurring;
use App\Events\Document\DocumentCreated;
use App\Events\Document\DocumentRecurring;
use App\Models\Banking\Transaction;
use App\Models\Common\Company;
use App\Models\Common\Recurring;
use App\Models\Document\Document;
use App\Utilities\Date;
use App\Utilities\Numbers;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Recurr\RecurrenceCollection;

class RecurringCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'recurring:check {--prune : Soft delete the schedules of dormant, disabled or orphaned companies}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for recurring';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $this->info('Checking for recurring...');

        // Bind to container
        app()->instance(static::class, $this);

        // Disable model cache
        config(['laravel-model-caching.enabled' => false]);

        // Get all recurring
        $recurring = Recurring::with('company')
                                /*->whereHas('recurable', function (Builder $query) {
                                    $query->allCompanies();
                                })*/
                                ->active()
                                ->allCompanies()
                                ->cursor();

        //$this->info('Total recurring: ' . $recurring->count());

        foreach ($recurring as $recur) {
            if (empty($recur->company)) {
                $this->info('Missing company.');

                $this->prune($recur);

                continue;
            }

            $this->info('Recurring ID: ' . $recur->id);

            $company_name = !empty($recur->company->name) ? $recur->company->name : 'Missing Company Name : ' . $recur->company->id;

            $template = $recur->recurable()->where('company_id', $recur->company_id)->first();

            // Check if company is disabled
            if (! $recur->company->enabled) {
                $this->info($company_name . ' company is disabled. Skipping...');

                // Untouched for 3 months; the comparison used to be reversed, pruning the active ones
                if (Date::parse($recur->company->updated_at)->format('Y-m-d') < Date::now()->subMonth(3)->format('Y-m-d')) {
                    $this->prune($recur);
                }

                continue;
            }

            // Check if company has any active user
            $has_active_users = false;

            foreach ($recur->company->users as $company_user) {
                if (Date::parse($company_user->last_logged_in_at)->format('Y-m-d') > Date::now()->subMonth(3)->format('Y-m-d')) {
                    $has_active_users = true;

                    break;
                }
            }

            if (! $has_active_users) {
                $this->info('No active users for ' . $company_name . ' company. Skipping...');

                $this->prune($recur);

                continue;
            }

            company($recur->company_id)->makeCurrent();

            if (! $template) {
                $this->info('Missing model.');

                $this->prune($recur);

                continue;
            }

            $this->info('Template ID: ' . $template->id);

            // A schedule that fails, such as one with an invalid frequency, must not stop the ones after it
            try {
                // Get the remaining schedules, including the previously failed ones
                $schedules = $this->getRemainingSchedules($template, $recur);

                // Check if all schedules created
                if ($schedules->count() == 0) {
                    $this->info('All schedules created.');

                    $recur->update(['status' => Recurring::COMPLETE_STATUS]);

                    continue;
                }

                // Don't create schedules for the future
                $schedules = $schedules->endsBefore($recur->getRecurringRuleTomorrowDate());

                if ($schedules->count() == 0) {
                    $this->info('No schedules for today.');

                    continue;
                }

                foreach ($schedules as $schedule) {
                    $schedule_date = Date::parse($schedule->getStart()->format('Y-m-d'));

                    $this->info('Schedule date: ' . $schedule_date->format('Y-m-d'));

                    $this->recur($template, $schedule_date);
                }
            } catch (\Throwable $e) {
                $this->error('Recurring ID: ' . $recur->id . ' - ' . $e->getMessage());

                report($e);
            }
        }

        Company::forgetCurrent();

        // Remove from container
        app()->forgetInstance(static::class);

        $this->info('Recurring check done!');
    }

    /**
     * Soft delete a schedule whose company is dormant, disabled or missing, never the template itself.
     */
    protected function prune(Recurring $recur): void
    {
        if (! $this->option('prune')) {
            return;
        }

        $this->info('Pruning recurring ID: ' . $recur->id);

        $recur->delete();
    }

    protected function recur(Document|Transaction $template, Date $schedule_date): void
    {
        $name = ($template instanceof Transaction) ? 'transactions' : 'documents';

        // The new record takes the next number and sets the one after it in one go, like one made by hand
        Numbers::transaction($name, function () use ($template, $schedule_date) {
            $this->recurInTransaction($template, $schedule_date);
        });
    }

    protected function recurInTransaction(Document|Transaction $template, Date $schedule_date): void
    {
        DB::transaction(function () use ($template, $schedule_date) {
            if (! $model = $this->getModel($template, $schedule_date)) {
                return;
            }

            $this->info('Model created: ' . $model->id);

            switch ($template::class) {
                case Document::class:
                    event(new DocumentCreated($model, request()));

                    event(new DocumentRecurring($model));

                    break;
                case Transaction::class:
                    event(new TransactionCreated($model, request()));

                    event(new TransactionRecurring($model));

                    break;
            }
        });
    }

    protected function getModel(Document|Transaction $template, Date $schedule_date): Document|Transaction
    {
        $function = ($template instanceof Transaction) ? 'getTransactionModel' : 'getDocumentModel';

        try {
            return $this->$function($template, $schedule_date);
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            report($e);

            return false;
        }
    }

    protected function getDocumentModel(Document $template, Date $schedule_date): Document
    {
        $template->cloneable_relations = ['items', 'totals'];

        $model = $template->duplicate();

        // Days between issued and due date
        $diff_days = Date::parse($template->due_at)->diffInDays(Date::parse($template->issued_at));

        $model->type = $this->getRealType($template->type);
        $model->parent_id = $template->id;
        $model->issued_at = $schedule_date->format('Y-m-d');
        $model->due_at = $schedule_date->copy()->addDays($diff_days)->format('Y-m-d');
        $model->created_from = 'core::recurring';
        $model->save();

        // Item taxes are cloned through the items, so they aren't in cloneable_relations
        $this->updateRelationTypes($model, ['items', 'item_taxes', 'totals']);

        return $model;
    }

    protected function getTransactionModel(Transaction $template, Date $schedule_date): Transaction
    {
        $template->cloneable_relations = ['taxes'];

        $model = $template->duplicate();

        $model->type = $this->getRealType($template->type);
        $model->parent_id = $template->id;
        $model->paid_at = $schedule_date->format('Y-m-d');
        $model->created_from = 'core::recurring';
        $model->save();

        $this->updateRelationTypes($model, $template->cloneable_relations);

        return $model;
    }

    protected function getRemainingSchedules(Document|Transaction $template, Recurring $recur): RecurrenceCollection
    {
        $date_field = $this->getDateField($template);

        $created = DB::table($template->getTable())
                        ->where('type', $this->getRealType($template->type))
                        ->where('parent_id', $template->id)
                        ->get([$date_field, 'created_at']);

        $created_schedules = $created->map(function ($item) use ($date_field) {
                                    return Date::parse($item->$date_field)->format('Y-m-d');
                                })
                                ->toArray();

        $all_schedules = $recur->getRecurringSchedule();

        // Skip already created schedules
        $schedules = $all_schedules->filter(function ($recurrence) use ($created_schedules) {
            return ! in_array($recurrence->getStart()->format('Y-m-d'), $created_schedules);
        });

        $schedule_dates = $all_schedules->map(fn ($recurrence) => $recurrence->getStart()->format('Y-m-d'))->toArray();

        $tomorrow = $recur->getRecurringRuleTomorrowDate()->format('Y-m-d');

        $due_dates = $schedules
            ->map(fn ($recurrence) => $recurrence->getStart()->format('Y-m-d'))
            ->filter(fn ($date) => $date < $tomorrow)
            ->toArray();

        $taken_dates = [];

        // A record whose date was changed after it was created is off the schedule, but it was still made for one
        // of its dates: the nearest one left that was due when the record was created, or it is created a second time
        foreach ($created as $item) {
            $date = Date::parse($item->$date_field)->format('Y-m-d');

            if (in_array($date, $schedule_dates) || empty($item->created_at)) {
                continue;
            }

            $created_date = Date::parse($item->created_at)->format('Y-m-d');

            $nearest = null;

            foreach ($due_dates as $key => $due_date) {
                if ($due_date > $created_date) {
                    continue;
                }

                $days = Date::parse($due_date)->diffInDays(Date::parse($date));

                if (($nearest === null) || ($days < $nearest['days'])) {
                    $nearest = ['key' => $key, 'days' => $days];
                }
            }

            if ($nearest === null) {
                continue;
            }

            $taken_dates[] = $due_dates[$nearest['key']];

            unset($due_dates[$nearest['key']]);
        }

        if (empty($taken_dates)) {
            return $schedules;
        }

        return $schedules->filter(function ($recurrence) use ($taken_dates) {
            return ! in_array($recurrence->getStart()->format('Y-m-d'), $taken_dates);
        });
    }

    protected function getDateField(Document|Transaction $template): string
    {
        return ($template instanceof Transaction) ? 'paid_at' : 'issued_at';
    }

    public function getRealType(string $recurring_type): string
    {
        return Str::replace('-recurring', '', $recurring_type);
    }

    public function updateRelationTypes($model, $relations)
    {
        foreach ($relations as $relation) {
            if (! method_exists($model, $relation)) {
                continue;
            }

            $model->$relation()->update(['type' => $model->type]);
        }
    }
}
