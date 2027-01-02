<?php

return [

    'account_name'                     => 'Kontonamn',
    'account_balance'                  => 'Kontosaldo',
    'number'                           => 'Nummer',
    'opening_balance'                  => 'Ingående balans',
    'current_balance'                  => 'Aktuellt saldo',
    'bank_name'                        => 'Bankens namn',
    'bank_phone'                       => 'Bankens telefon',
    'bank_address'                     => 'Bankens adress',
    'default_account'                  => 'Standardkonto',
    'incoming'                         => 'Inkommande',
    'outgoing'                         => 'Utgående',
    'see_performance'                  => 'Se resultat',
    'create_report'                    => 'Om du vill se kontots resultat kan du skapa rapporten Intäkter mot utgifter.',
    'banks'                            => 'Bank|Banker',
    'credit_cards'                     => 'Kreditkort|Kreditkort',
    'reconcile_items'                  => 'Stäm av :count post|Stäm av :count poster',
    'continue_reconciliation'          => 'Fortsätt avstämning',
    'earlier_unreconciled'             => ':count tidigare transaktion|:count tidigare transaktioner',
    'earlier_unreconciled_description' => 'Daterad på eller före din senaste avstämning (:date) och ännu inte avstämd, så nästa avstämning inkluderar den inte. Stäm av den perioden igen för att ta med den.',
    'statement_balance'                => 'Saldo enligt kontoutdrag',
    'import_statement'                 => 'Importera ett kontoutdrag',
    'balance_history'                  => 'Saldo · :days dagar',
    'balance_history_label'            => 'Saldo för :account under de senaste :days dagarna, från :start till :end',

    'bank_feed' => [
        'title'                   => 'Anslut ditt bankkonto',
        'description'             => 'Importera dina banktransaktioner automatiskt till Akaunting varje dag. Minska manuell inmatning, matcha betalningar mot dina fakturor och leverantörsfakturor och stäm av kontot mot kontoutdraget på kortare tid.',
        'action'                  => 'Skaffa bankflöden',
        'add_without'             => 'Lägg till konto manuellt',
        'action_description'      => 'Anslut via en säker, skrivskyddad bankkoppling och importera transaktioner automatiskt.',
        'add_without_description' => 'Skapa kontot utan bankkoppling och registrera transaktionerna manuellt. Lämpligt för kassakonton och banker som inte stöds.',

        'benefits' => [
            'sync'              => 'Banktransaktioner importeras automatiskt varje dag.',
            'match'             => 'Importerade transaktioner matchas mot dina fakturor, leverantörsfakturor och befintliga poster.',
            'reconcile'         => 'Bankavstämningen går snabbare, med färre saknade eller dubbla poster.',
        ],

        'manual' => [
            'bank_feeds'        => 'Bankflöden kan hålla det här kontot uppdaterat åt dig:',
            'reasons'           => 'Du kan vilja lägga till kontot manuellt om:',
            'import'            => 'Du kan ändå importera kontots transaktioner från en fil när som helst.',
            'continue'          => 'Fortsätt',

            'reason' => [
                'not_supported'     => 'Din bank är inte tillgänglig i bankflöden ännu.',
                'cash'              => 'Det är ett kassakonto eller handkassa.',
                'manual'            => 'Du föredrar att registrera transaktionerna själv.',
            ],
        ],
    ],

    'form_description' => [
        'general'           => 'Använd typen kreditkort för negativ ingående balans. Kontonumret är viktigt för korrekta kontoavstämningar. Transaktioner sparas på standardkontot om inget annat konto har valts.',
        'bank'              => 'Du kan ha flera bankkonton i flera banker. Genom att spara information om din bank blir det lättare att matcha transaktionerna inom din bank.',
    ],

    'no_records' => [
        'transactions'      => 'Det finns inga transaktioner på det här kontot ännu. Skapa en ny nu.',
        'transfers'         => 'Det finns inga överföringar till/från det här kontot ännu. Skapa en ny nu.',
    ],

];
