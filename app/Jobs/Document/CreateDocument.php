<?php

namespace App\Jobs\Document;

use App\Abstracts\Job;
use App\Events\Document\DocumentCreated;
use App\Events\Document\DocumentCreating;
use App\Exceptions\Job\NotAllowed;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Interfaces\Utility\DocumentNumber;
use App\Jobs\Document\CreateDocumentItemsAndTotals;
use App\Models\Common\Contact;
use App\Models\Document\Document;
use App\Traits\Plans;
use App\Utilities\Numbers;
use Illuminate\Support\Str;

class CreateDocument extends Job implements HasOwner, HasSource, ShouldCreate
{
    use Plans;

    public function handle(): Document
    {
        $this->authorize();

        // Derived from the lines by CreateDocumentItemsAndTotals, never taken from the caller
        $this->request['amount'] = 0;

        // Disable this lines for global discount issue fixed ( https://github.com/akaunting/akaunting/issues/2797 )
        if (! empty($this->request['discount'])) {
            $this->request['discount_rate'] = $this->request['discount'];

            // A discount without a type is worked out as an amount, so it is stored as one
            if (empty($this->request['discount_type'])) {
                $this->request['discount_type'] = 'fixed';
            }
        }

        event(new DocumentCreating($this->request));

        // The number is checked, used and the next one set in one go, not by two documents of the company at once
        Numbers::transaction('documents', function () {
            $this->checkNumber();

            \DB::transaction(function () {
                $this->model = Document::create($this->request->all());

                // Upload attachment
                if ($this->request->file('attachment')) {
                    foreach ($this->request->file('attachment') as $attachment) {
                        $media = $this->getMedia($attachment, Str::plural($this->model->type));

                        $this->model->attachMedia($media, 'attachment');
                    }
                }

                $this->dispatch(new CreateDocumentItemsAndTotals($this->model, $this->request));

                $this->model->update($this->request->all());

                $this->model->createRecurring($this->request->all());
            });

            event(new DocumentCreated($this->model, $this->request));
        });

        return $this->model;
    }

    /**
     * Determine if this action is applicable.
     */
    public function authorize(): void
    {
        $limit = $this->getAnyActionLimitOfPlan();
        if (! $limit->action_status && ! empty($this->request['type']) && ($this->request['type'] == 'invoice')) {
            throw new NotAllowed($limit->message);
        }
    }

    /**
     * A document of the company that took the number while this one was on its way leaves it the next
     * one, as the number was free when it was given.
     */
    protected function checkNumber(): void
    {
        $number = $this->request->get('document_number');
        $type = (string) $this->request->get('type');

        if (empty($number) || empty($type) || ! $this->numberExists($type, $number)) {
            return;
        }

        $contact = Contact::find($this->request->get('contact_id'));

        $utility = app(DocumentNumber::class);

        $tried = [];

        // The numbering does not skip the numbers in use, so the next one is set until a free one
        while (true) {
            $number = (string) $utility->getNextNumber($type, $contact);

            // A numbering that gives no number or one it gave before keeps the number as it was
            if (($number === '') || isset($tried[$number])) {
                return;
            }

            if (! $this->numberExists($type, $number)) {
                $this->request->merge(['document_number' => $number]);

                return;
            }

            $tried[$number] = true;

            $utility->increaseNextNumber($type, $contact);
        }
    }

    protected function numberExists(string $type, string $number): bool
    {
        return Document::where('type', $type)->where('document_number', $number)->exists();
    }
}
