<?php

return [

    'edit_columns'              => 'Edit Columns',
    'empty_items'               => 'You have not added any items.',
    'grand_total'               => 'Grand Total',
    'accept_payment_online'     => 'Accept Payments Online',
    'transaction'               => 'A payment for :amount was made using :account.',
    'portal_transaction'        => 'A payment for :amount was made using :payment_method.',
    'billing'                   => 'Billing',
    'advanced'                  => 'Advanced',

    'item_price_hidden'         => 'This column is hidden on your :type.',

    'actions' => [
        'cancel'                => 'Cancel',
    ],

    'invoice_detail' => [
        'marked'                => '<b>You</b> marked this invoice as',
        'services'              => 'Services',
        'another_item'          => 'Another Item',
        'another_description'   => 'and another description',
        'more_item'             => '+:count more item',
    ],

    'statuses' => [
        'draft'                 => 'Draft',
        'sent'                  => 'Sent',
        'expired'               => 'Expired',
        'viewed'                => 'Viewed',
        'approved'              => 'Approved',
        'received'              => 'Received',
        'refused'               => 'Refused',
        'restored'              => 'Restored',
        'reversed'              => 'Reversed',
        'partial'               => 'Partial',
        'paid'                  => 'Paid',
        'pending'               => 'Pending',
        'invoiced'              => 'Invoiced',
        'overdue'               => 'Overdue',
        'unpaid'                => 'Unpaid',
        'cancelled'             => 'Cancelled',
        'voided'                => 'Voided',
        'completed'             => 'Completed',
        'shipped'               => 'Shipped',
        'refunded'              => 'Refunded',
        'failed'                => 'Failed',
        'denied'                => 'Denied',
        'processed'             => 'Processed',
        'open'                  => 'Open',
        'closed'                => 'Closed',
        'billed'                => 'Billed',
        'delivered'             => 'Delivered',
        'returned'              => 'Returned',
        'drawn'                 => 'Drawn',
        'not_billed'            => 'Not Billed',
        'issued'                => 'Issued',
        'not_invoiced'          => 'Not Invoiced',
        'confirmed'             => 'Confirmed',
        'not_confirmed'         => 'Not Confirmed',
        'active'                => 'Active',
        'ended'                 => 'Ended',
    ],

    'form_description' => [
        'companies'             => 'Change the address, logo, and other information for your company.',
        'billing'               => 'Billing details appear in your document.',
        'advanced'              => 'Select the category, add or edit the footer, and add attachments to your :type.',
        'attachment'            => 'Download the files attached to this :type',
    ],

    'slider' => [
        'create'            => ':user created this :type on :date',
        'create_recurring'  => ':user created this recurring template on :date',
        'send'              => ':user sent this :type on :date',
        'schedule'          => 'Repeat every :interval :frequency since :date',
        'children'          => ':count :type were created automatically',
        'cancel'            => ':user cancelled this :type on :date',
    ],

    'messages' => [
        'email_sent'            => ':type email has been sent!',
        'restored'              => ':type has been restored!',
        'marked_as'             => ':type marked as :status!',
        'marked_sent'           => ':type marked as sent!',
        'marked_paid'           => ':type marked as paid!',
        'marked_viewed'         => ':type marked as viewed!',
        'marked_cancelled'      => ':type marked as cancelled!',
        'marked_received'       => ':type marked as received!',
        'paid_by_payments'      => 'A document is paid only by adding a payment to it.',
    ],

    'recurring' => [
        'auto_generated'        => 'Auto-generated',

        'tooltip' => [
            'document_date'     => 'The :type date will be automatically assigned based on the :type schedule and frequency.',
            'document_number'   => 'The :type number will be automatically assigned when each recurring :type is generated.',
        ],
    ],

    'empty_attachments'         => 'There are no files attached to this :type.',

    'tax_rate' => [
        'changed_title'         => 'Tax rates have changed since this record was created',
        'changed_description'   => 'The amounts below use the rates that were charged at the time. Saving keeps them unchanged.',
        'recalculate'           => 'Recalculate taxes using the current rates',
        'charged_at'            => 'This amount uses the rate charged when the record was created (:rate). Tick the recalculate option above to update it.',
    ],
];
