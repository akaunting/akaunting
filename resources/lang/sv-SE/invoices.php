<?php

return [

    'invoice_number'        => 'Fakturanummer',
    'invoice_date'          => 'Fakturadatum',
    'invoice_amount'        => 'Fakturabelopp',
    'total_price'           => 'Summa pris',
    'due_date'              => 'Förfallodatum',
    'order_number'          => 'Ordernummer',
    'bill_to'               => 'Fakturera till',
    'cancel_date'           => 'Annulleringsdatum',
    'quantity'              => 'Antal',
    'price'                 => 'Pris',
    'sub_total'             => 'Delsumma',
    'discount'              => 'Rabatt',
    'item_discount'         => 'Radrabatt',
    'tax_total'             => 'Summa skatt',
    'total'                 => 'Totalt',
    'item_name'             => 'Artikelnamn|Artikelnamn',
    'recurring_invoices'    => 'Återkommande faktura|Återkommande fakturor',
    'show_discount'         => ':discount % rabatt',
    'add_discount'          => 'Lägg till rabatt',
    'discount_desc'         => 'av delsumman',
    'payment_due'           => 'Betalning',
    'paid'                  => 'Betald',
    'histories'             => 'Historik',
    'payments'              => 'Betalningar',
    'add_payment'           => 'Lägg till betalning',
    'mark_paid'             => 'Markera som betald',
    'mark_sent'             => 'Markera som skickad',
    'mark_viewed'           => 'Markera som visad',
    'mark_cancelled'        => 'Markera som avbruten',
    'download_pdf'          => 'Ladda ner PDF',
    'send_mail'             => 'Skicka e-post',
    'all_invoices'          => 'Logga in för att visa alla fakturor',
    'create_invoice'        => 'Skapa faktura',
    'send_invoice'          => 'Skicka faktura',
    'get_paid'              => 'Få betalt',
    'accept_payments'       => 'Acceptera onlinebetalningar',
    'payments_received'     => 'Mottagna betalningar',
    'over_payment'          => 'Beloppet du angav överskrider totalsumman: :amount',

    'form_description' => [
        'billing'           => 'Faktureringsuppgifter visas i din faktura. Faktureringsdatum används i instrumentpanelen och rapporter. Välj det datum du förväntar dig att få betalt som förfallodatum.',
    ],

    'messages' => [
        'email_required'               => 'Ingen e-postadress för den här kunden!',
        'totals_required'              => 'Fakturasummor krävs. Redigera :type och spara igen.',
        'draft'                        => 'Detta är ett <b>UTKAST</b> till faktura och syns i diagrammen först när den har skickats.',

        'status' => [
            'created'           => 'Skapad :date',
            'viewed'            => 'Visad',

            'send' => [
                'draft'             => 'Ej skickad',
                'sent'              => 'Skickad :date',
            ],

            'paid' => [
                'await'             => 'Väntar på betalning',
            ],
        ],

        'name_or_description_required' => 'Din faktura måste visa minst ett av fälten <b>:name</b> eller <b>:description</b>.',
    ],

    'share' => [
        'show_link'         => 'Din kund kan se fakturan på denna länk',
        'copy_link'         => 'Kopiera länken och dela den med din kund.',
        'success_message'   => 'Kopierade delningslänk till urklipp!',
    ],

    'sticky' => [
        'description'       => 'Du förhandsgranskar hur din kund ser webbversionen av din faktura.',
    ],

];
