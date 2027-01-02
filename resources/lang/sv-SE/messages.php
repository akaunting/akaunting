<?php

return [

    'success' => [
        'added'             => ':type tillagd!',
        'created'           => ':type skapad!',
        'updated'           => ':type uppdaterad!',
        'deleted'           => ':type borttagen!',
        'duplicated'        => ':type duplicerad!',
        'imported'          => ':type importerad!',
        'import_queued'     => 'Import av :type har schemalagts! Du får ett e-postmeddelande när den är klar.',
        'exported'          => ':type exporterad!',
        'export_queued'     => 'Export av :type för den aktuella sidan har schemalagts! Du får ett e-postmeddelande när den är klar för nedladdning.',
        'download_queued'   => 'Nedladdning av :type för den aktuella sidan har schemalagts! Du får ett e-postmeddelande när den är klar för nedladdning.',
        'enabled'           => ':type aktiverad!',
        'disabled'          => ':type inaktiverad!',
        'connected'         => ':type ansluten!',
        'invited'           => ':type inbjuden!',
        'ended'             => ':type avslutad!',
        'clear_all'         => 'Bra! Du har rensat alla dina :type.',
    ],

    'error' => [
        'over_payment'         => 'Fel: Betalningen lades inte till! Beloppet du angav överskrider totalsumman: :amount',
        'not_user_company'     => 'Fel: Du får inte hantera detta företag!',
        'customer'             => 'Fel: Användaren inte skapad! :name använder redan denna e-postadress.',
        'no_file'              => 'Fel: Ingen fil har valts!',
        'last_category'        => 'Fel: Det går inte att ta bort den sista kategorin av typen <b>:type</b>!',
        'transfer_category'    => 'Fel: Det går inte att ta bort överföringskategorin <b>:type</b>!',
        'transfer_transaction' => 'Fel: Du har inte tillåtelse att ändra/ta bort transaktionen eftersom den tillhör en överföring!',
        'change_type'          => 'Fel: Kan inte ändra typen eftersom den har :text relaterad!',
        'locked_type'          => 'Fel: Det går inte att ändra typen för <b>:name</b>!',
        'invalid_apikey'       => 'Fel: API-nyckeln som angetts är ogiltig!',
        'empty_apikey'         => 'Fel: Du har inte angett din API-nyckel! <a href=":url" class="font-bold underline underline-offset-4">Klicka här</a> för att ange din API-nyckel.',
        'import_column'        => 'Fel: :message Kolumnnamn: :column. Radnummer: :line.',
        'import_sheet'         => 'Fel: Bladets namn är ogiltigt. Kontrollera exempelfilen.',
        'same_amount'          => 'Fel: Den totala summan av uppdelningen måste vara exakt lika med summan för :transaction: :amount',
        'over_match'           => 'Fel: :type kopplades inte! Beloppet du angav får inte överskrida betalningens totalsumma: :amount',
        'not_found'            => 'Fel: :type hittades inte!',
    ],

    'warning' => [
        'deleted'           => 'Varning: Du får inte ta bort <b>:name</b> eftersom den har :text relaterade.',
        'disabled'          => 'Varning: Du får inte inaktivera <b>:name</b> eftersom den har :text relaterat.',
        'reconciled_tran'   => 'Varning: Du får inte ändra eller ta bort transaktionen eftersom den är avstämd!',
        'reconciled_doc'    => 'Varning: Du får inte ändra eller ta bort :type eftersom det finns avstämda transaktioner!',
        'disable_code'      => 'Varning: Du får inte inaktivera eller ändra valutan i <b>:name</b> eftersom den har :text relaterad.',
        'payment_cancel'    => 'Varning: Du har avbrutit din senaste betalning via :method!',
        'missing_transfer'  => 'Varning: Överföringen av denna transaktion saknas. Du bör överväga att ta bort denna transaktion.',
        'connect_tax'       => 'Varning: Den här :type har ett skattebelopp. Skatter som lagts till på :type kan inte kopplas, så skatten läggs till totalsumman och beräknas därefter.',
        'contact_change'    => 'Varning: Du får inte ändra kontakten på en :type som redan har skickats, tagits emot eller betalats!',
    ],

];
