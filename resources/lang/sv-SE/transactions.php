<?php

return [

    'payment_received'      => 'Betalning mottagen',
    'payment_made'          => 'Betalning utförd',
    'paid_by'               => 'Betald av',
    'paid_to'               => 'Betald till',
    'related_invoice'       => 'Relaterad faktura',
    'related_bill'          => 'Relaterad leverantörsfaktura',
    'recurring_income'      => 'Återkommande inkomst',
    'recurring_expense'     => 'Återkommande utgift',
    'included_tax'          => 'Inkluderat skattebelopp',
    'connected'             => 'Kopplad',
    'connect_message'       => 'Skatter för den här :type beräknades inte under kopplingen. Skatter kan inte kopplas.',

    'form_description' => [
        'general'           => 'Här kan du ange allmän information om transaktionen såsom datum, belopp, konto, beskrivning etc.',
        'assign_income'     => 'Välj en kategori och kund för att göra dina rapporter mer detaljerade.',
        'assign_expense'    => 'Välj en kategori och leverantör för att göra dina rapporter mer detaljerade.',
        'other'             => 'Ange ett nummer och referens för att behålla transaktionen kopplad till dina poster.',
    ],

    'slider' => [
        'create'            => ':user skapade denna transaktion :date',
        'attachments'       => 'Ladda ner filerna bifogade till denna transaktion',
        'create_recurring'  => ':user skapade den här återkommande mallen :date',
        'schedule'          => 'Upprepa varje :interval :frequency sedan :date',
        'children'          => ':count transaktioner skapades automatiskt',
        'connect'           => 'Den här transaktionen är kopplad till :count transaktioner',
        'transfer_headline' => '<div> <span class="font-bold"> Från: </span> :from_account </div> <div> <span class="font-bold"> till: </span> :to_account </div>',
        'transfer_desc'     => 'Överföring skapad :date.',
    ],

    'share' => [
        'income' => [
            'show_link'         => 'Din kund kan se transaktionen på denna länk',
            'copy_link'         => 'Kopiera länken och dela den med din kund.',
        ],

        'expense' => [
            'show_link'         => 'Din leverantör kan se transaktionen på denna länk',
            'copy_link'         => 'Kopiera länken och dela den med din leverantör.',
        ],
    ],

    'sticky' => [
        'description'       => 'Du förhandsgranskar hur din kund kommer att se webbversionen av din betalning.',
    ],

    'messages' => [
        'update_document_transaction'       => 'Du kan uppdatera den här transaktionen. Gå till dokumentet och redigera den där.',
        'create_document_transaction_error' => 'Den här slutpunkten kan inte läggas till på ett dokument. Använd {{akaunting_url}}/documents/{{akaunting_document_id}}/transactions',
        'update_document_transaction_error' => 'Den här slutpunkten kan inte uppdateras för ett dokument. Använd {{akaunting_url}}/documents/{{akaunting_document_id}}/transactions/{akaunting_transaction_id}',
        'delete_document_transaction_error' => 'Den här slutpunkten kan inte tas bort från ett dokument. Använd {{akaunting_url}}/documents/{{akaunting_document_id}}/transactions/{akaunting_transaction_id}',
    ],

];
