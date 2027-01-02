<?php

return [

    'edit_columns'          => 'Redigera kolumner',
    'empty_items'           => 'Du har inte lagt till några objekt.',
    'grand_total'           => 'Totalsumma',
    'accept_payment_online' => 'Acceptera betalningar online',
    'transaction'           => 'En betalning på :amount gjordes med :account.',
    'portal_transaction'    => 'En betalning på :amount gjordes med :payment_method.',
    'billing'               => 'Fakturering',
    'advanced'              => 'Avancerade inställningar',
    'item_price_hidden'     => 'Den här kolumnen är dold på din :type.',

    'actions' => [
        'cancel'            => 'Avbryt',
    ],

    'invoice_detail' => [
        'marked'              => '<b>Du</b> markerade denna faktura som',
        'services'            => 'Tjänster',
        'another_item'        => 'En annan artikel',
        'another_description' => 'och en annan beskrivning',
        'more_item'           => '+:count fler artiklar',
    ],

    'statuses' => [
        'draft'             => 'Utkast',
        'sent'              => 'Skickad',
        'expired'           => 'Förfallen',
        'viewed'            => 'Visad',
        'approved'          => 'Godkänd',
        'received'          => 'Mottagen',
        'refused'           => 'Avvisad',
        'restored'          => 'Återställd',
        'reversed'          => 'Omvänd',
        'partial'           => 'Delvis',
        'paid'              => 'Betald',
        'pending'           => 'Väntande',
        'invoiced'          => 'Fakturerad',
        'overdue'           => 'Förfallen',
        'unpaid'            => 'Obetald',
        'cancelled'         => 'Avbruten',
        'voided'            => 'Ogiltig',
        'completed'         => 'Slutförd',
        'shipped'           => 'Skickad',
        'refunded'          => 'Återbetald',
        'failed'            => 'Misslyckades',
        'denied'            => 'Nekad',
        'processed'         => 'Bearbetad',
        'open'              => 'Öppen',
        'closed'            => 'Stängd',
        'billed'            => 'Fakturerad',
        'delivered'         => 'Levererad',
        'returned'          => 'Returnerad',
        'drawn'             => 'Väntande',
        'not_billed'        => 'Ej fakturerad',
        'issued'            => 'Utfärdad',
        'not_invoiced'      => 'Ej fakturerad',
        'confirmed'         => 'Bekräftad',
        'not_confirmed'     => 'Ej bekräftad',
        'active'            => 'Aktiv',
        'ended'             => 'Avslutad',
    ],

    'form_description' => [
        'companies'         => 'Ändra adress, logotyp och annan information för ditt företag.',
        'billing'           => 'Faktureringsuppgifter visas i ditt dokument.',
        'advanced'          => 'Välj kategori, lägg till eller redigera sidfoten och lägg till bilagor till din :type.',
        'attachment'        => 'Ladda ner filerna bifogade till denna :type',
    ],

    'slider' => [
        'create'            => ':user skapade :type :date',
        'create_recurring'  => ':user skapade den här återkommande mallen :date',
        'send'              => ':user skickade :type :date',
        'schedule'          => 'Upprepa varje :interval :frequency sedan :date',
        'children'          => ':count :type skapades automatiskt',
        'cancel'            => ':user avbröt :type :date',
    ],

    'messages' => [
        'email_sent'        => ':type e-post har skickats!',
        'restored'          => ':type har återställts!',
        'marked_as'         => ':type markerad som :status!',
        'marked_sent'       => ':type markerad som skickad!',
        'marked_paid'       => ':type markerad som betald!',
        'marked_viewed'     => ':type markerad som visad!',
        'marked_cancelled'  => ':type markerad som avbruten!',
        'marked_received'   => ':type markerad som mottagen!',
        'paid_by_payments'  => 'Ett dokument betalas endast genom att lägga till en betalning på det.',
    ],

    'recurring' => [
        'auto_generated'    => 'Autogenererad',

        'tooltip' => [
            'document_date'     => 'Datum för :type tilldelas automatiskt baserat på schema och frekvens för :type.',
            'document_number'   => 'Nummer för :type tilldelas automatiskt när varje återkommande :type genereras.',
        ],
    ],

    'empty_attachments'     => 'Det finns inga filer bifogade till den här :type.',

    'tax_rate' => [
        'changed_title'       => 'Skattesatserna har ändrats sedan den här posten skapades',
        'changed_description' => 'Beloppen nedan använder de skattesatser som gällde vid tillfället. Om du sparar förblir de oförändrade.',
        'recalculate'         => 'Räkna om skatter med aktuella skattesatser',
        'charged_at'          => 'Det här beloppet använder skattesatsen som gällde när posten skapades (:rate). Markera alternativet för omräkning ovan om du vill uppdatera det.',
    ],

];
