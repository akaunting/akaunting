<?php

namespace App\Http\Resources\Document;

use App\Http\Resources\Auth\Owner;
use App\Events\Api\ResourceShowing;
use App\Events\Document\DocumentResourceShowing;
use App\Http\Resources\Banking\Transaction;
use App\Http\Resources\Common\Contact;
use App\Http\Resources\Document\DocumentHistory;
use App\Http\Resources\Document\DocumentItem;
use App\Http\Resources\Document\DocumentItemTax;
use App\Http\Resources\Document\DocumentTotal;
use App\Http\Resources\Setting\Category;
use App\Http\Resources\Setting\Currency;
use Illuminate\Http\Resources\Json\JsonResource;

class Document extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $resources = [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'type' => $this->type,
            'title' => $this->title,
            'subheading' => $this->subheading,
            'document_number' => $this->document_number,
            'order_number' => $this->order_number,
            'status' => $this->status,
            'issued_at' => $this->issued_at ? $this->issued_at->toIso8601String() : '',
            'due_at' => $this->due_at ? $this->due_at->toIso8601String() : '',
            'amount' => $this->amount,
            'amount_formatted' => money($this->amount, $this->currency_code)->format(),
            'category_id' => $this->category_id,
            'currency_code' => $this->currency_code,
            'currency_rate' => $this->currency_rate,
            'contact_id' => $this->contact_id,
            'contact_name' => $this->contact_name,
            'contact_email' => $this->contact_email,
            'contact_tax_number' => $this->contact_tax_number,
            'contact_phone' => $this->contact_phone,
            'contact_address' => $this->contact_address,
            'contact_city' => $this->contact_city,
            'contact_zip_code' => $this->contact_zip_code,
            'contact_state' => $this->contact_state,
            'contact_country' => $this->contact_country,
            'notes' => $this->notes,
            'footer' => $this->footer,
            'attachment' => $this->attachment,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : '',
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : '',
            'created_from' => $this->created_from,
            'owner' => Owner::from($this->owner),
            'category' => new Category($this->category),
            'currency' => new Currency($this->currency),
            'contact' => new Contact($this->contact),
            'histories' => [static::$wrap => DocumentHistory::collection($this->histories)],
            'items' => [static::$wrap => DocumentItem::collection($this->items)],
            'item_taxes' => [static::$wrap => DocumentItemTax::collection($this->item_taxes)],
            'totals' => [static::$wrap => DocumentTotal::collection($this->totals)],
            'transactions' => [static::$wrap => Transaction::collection($this->transactions)],
        ];

        $event = new DocumentResourceShowing($this->resource);

        event($event);

        if (! empty($event->resources)) {
            $resources = array_merge($resources, $event->resources);
        }

        $api_event = new ResourceShowing($this->resource);
        event($api_event);

        if (! empty($api_event->resources)) {
            $resources = array_merge($resources, $api_event->resources);
        }

        return $resources;
    }
}
