<?php

return [

    'bill_number'           => 'Leverantörsfakturanummer',
    'bill_date'             => 'Fakturadatum',
    'bill_amount'           => 'Fakturabelopp',
    'total_price'           => 'Summa pris',
    'due_date'              => 'Förfallodatum',
    'order_number'          => 'Ordernummer',
    'bill_from'             => 'Faktura från',
    'quantity'              => 'Antal',
    'price'                 => 'Pris',
    'sub_total'             => 'Delsumma',
    'discount'              => 'Rabatt',
    'item_discount'         => 'Radrabatt',
    'tax_total'             => 'Summa moms',
    'total'                 => 'Summa',
    'item_name'             => 'Artikelnamn|Artikelnamn',
    'recurring_bills'       => 'Återkommande leverantörsfaktura|Återkommande leverantörsfakturor',
    'show_discount'         => ':discount % rabatt',
    'add_discount'          => 'Lägg till rabatt',
    'discount_desc'         => 'av delsumman',
    'payment_made'          => 'Betalning utförd',
    'payment_due'           => 'Betalning',
    'amount_due'            => 'Belopp att betala',
    'paid'                  => 'Betald',
    'histories'             => 'Historik',
    'payments'              => 'Betalningar',
    'add_payment'           => 'Lägg till betalning',
    'mark_paid'             => 'Markera som betald',
    'mark_received'         => 'Markera som mottagen',
    'mark_cancelled'        => 'Markera som avbruten',
    'download_pdf'          => 'Ladda ner PDF',
    'send_mail'             => 'Skicka e-post',
    'create_bill'           => 'Skapa leverantörsfaktura',
    'receive_bill'          => 'Ta emot leverantörsfaktura',
    'make_payment'          => 'Gör betalning',

    'form_description' => [
        'billing'           => 'Faktureringsuppgifter visas på din leverantörsfaktura. Fakturadatum används i översikten och rapporter. Välj det datum du planerar att betala som förfallodatum.',
    ],

    'messages' => [
        'draft'             => 'Detta är ett <b>UTKAST</b> till leverantörsfaktura och syns i diagrammen först när den har markerats som mottagen.',

        'status' => [
            'created'           => 'Skapad :date',

            'receive' => [
                'draft'             => 'Ej mottagen',
                'received'          => 'Mottagen :date',
            ],

            'paid' => [
                'await'             => 'Väntar på betalning',
            ],
        ],
    ],

];
