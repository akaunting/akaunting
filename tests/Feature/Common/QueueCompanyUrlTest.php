<?php

namespace Tests\Feature\Common;

use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Queue\Jobs\SyncJob;
use Tests\Feature\FeatureTestCase;

/**
 * A queue worker runs the jobs of all companies in a single process. The addresses kept the
 * company of an earlier job, or had none at all, unless the job gave it to each of them.
 */
class QueueCompanyUrlTest extends FeatureTestCase
{
    public function testItShouldKnowTheCompanyOfTheFirstJob()
    {
        $this->processJob();

        $this->assertAddressesOf($this->company->id);
    }

    public function testItShouldNotKeepTheCompanyOfTheJobBefore()
    {
        app('url')->defaults(['company_id' => $this->company->id + 1]);

        $this->processJob();

        $this->assertAddressesOf($this->company->id);
    }

    public function testItShouldLeaveTheAddressesOfARequestAloneForAJobRunInPlace()
    {
        app('url')->defaults(['company_id' => $this->company->id + 1]);

        // A job dispatched on the sync connection runs inside the request or command around it
        $this->processJob('sync');

        $this->assertSame(url($this->company->id + 1 . '/sales/invoices'), route('invoices.index'));
    }

    private function assertAddressesOf(int $company_id): void
    {
        $this->assertSame(url($company_id . '/sales/invoices'), route('invoices.index'));
        $this->assertSame(url($company_id . '/sales/invoices/5'), route('invoices.show', 5));
        $this->assertStringStartsWith(url($company_id . '/signed/invoices/5') . '?signature=', signed_route('signed.invoices.show', [5]));
        $this->assertSame(company_url('sales/invoices'), route('invoices.index'));
    }

    private function processJob(string $connection = 'redis'): void
    {
        // Other listeners read the job's name, so a real job rather than a mock
        $job = new SyncJob(app(), json_encode([
            'uuid'          => 'queue-company-url-test',
            'displayName'   => 'QueueCompanyUrlTest',
            'job'           => 'QueueCompanyUrlTest',
            'data'          => [],
            'company_id'    => $this->company->id,
        ]), $connection, 'default');

        event(new JobProcessing($connection, $job));
    }
}
