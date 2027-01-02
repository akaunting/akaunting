<?php

return [

    'whoops'                => 'Hoppsan!',
    'hello'                 => 'Hej!',
    'salutation'            => 'Hälsningar,<br> :company_name',
    'subcopy'               => 'Om du har problem med att klicka på knappen ”:text” kan du kopiera och klistra in webbadressen nedan i din webbläsare: [:url](:url)',
    'mark_read'             => 'Markera som läst',
    'mark_read_all'         => 'Markera alla som lästa',
    'empty'                 => 'Inga olästa aviseringar!',
    'new_apps'              => ':app är tillgänglig. <a href=":url">Utforska den nu</a>!',

    'update' => [
        'mail' => [
            'title'             => '⚠️ Uppdatering misslyckades för :domain',
            'description'       => 'Uppdateringen av :alias från :current_version till :new_version misslyckades i steget <strong>:step</strong> med följande meddelande: :error_message',
        ],

        'slack' => [
            'description'       => 'Uppdatering misslyckades för :domain',
        ],
    ],

    'download' => [
        'completed' => [
            'title'             => 'Nedladdningen är klar',
            'description'       => 'Filen är klar att ladda ner via följande länk:',
        ],

        'failed' => [
            'title'             => 'Nedladdningen misslyckades',
            'description'       => 'Kunde inte skapa filen på grund av följande problem:',
        ],
    ],

    'import' => [
        'completed' => [
            'title'             => 'Importen slutförd',
            'description'       => 'Importen har slutförts och posterna finns i din panel.',
        ],

        'failed' => [
            'title'             => 'Importen misslyckades',
            'description'       => 'Kan inte importera filen på grund av följande problem:',
        ],
    ],

    'export' => [
        'completed' => [
            'title'             => 'Exporten är klar',
            'description'       => 'Exportfilen är klar att ladda ner från följande länk:',
        ],

        'failed' => [
            'title'             => 'Exporten misslyckades',
            'description'       => 'Kan inte skapa exportfilen på grund av följande problem:',
        ],
    ],

    'email' => [
        'invalid' => [
            'title'             => 'Ogiltig e-postadress för :type',
            'description'       => 'E-postadressen :email har rapporterats som ogiltig och personen har inaktiverats. Kontrollera följande felmeddelande och åtgärda e-postadressen:',
        ],
    ],

    'menu' => [
        'download_completed' => [
            'title'             => 'Nedladdningen är klar',
            'description'       => 'Din <strong>:type</strong>-fil är klar att <a href=":url" target="_blank"><strong>ladda ner</strong></a>.',
        ],

        'download_failed' => [
            'title'             => 'Nedladdningen misslyckades',
            'description'       => 'Kunde inte skapa filen på grund av flera problem. Kontrollera din e-post för mer information.',
        ],

        'export_completed' => [
            'title'             => 'Exporten är klar',
            'description'       => 'Din exportfil för <strong>:type</strong> är klar att <a href=":url" target="_blank"><strong>ladda ner</strong></a>.',
        ],

        'export_failed' => [
            'title'             => 'Exporten misslyckades',
            'description'       => 'Kunde inte skapa exportfilen på grund av flera problem. Kontrollera din e-post för mer information.',
        ],

        'import_completed' => [
            'title'             => 'Importen slutförd',
            'description'       => 'Importen av <strong>:type</strong> med <strong>:count</strong> poster har slutförts.',
        ],

        'import_failed' => [
            'title'             => 'Importen misslyckades',
            'description'       => 'Kunde inte importera filen på grund av flera problem. Kontrollera din e-post för mer information.',
        ],

        'new_apps' => [
            'title'             => 'Ny app',
            'description'       => 'Ny version av appen <strong>:name</strong> har släppts. Du kan <a href=":url">klicka här</a> för att se detaljerna.',
        ],

        'invoice_new_customer' => [
            'title'             => 'Ny faktura',
            'description'       => 'Faktura <strong>:invoice_number</strong> har skapats. Du kan <a href=":invoice_portal_link">klicka här</a> för att se detaljerna och fortsätta med betalningen.',
        ],

        'invoice_remind_customer' => [
            'title'             => 'Förfallen faktura',
            'description'       => 'Faktura <strong>:invoice_number</strong> förföll <strong>:invoice_due_date</strong>. Du kan <a href=":invoice_portal_link">klicka här</a> för att se detaljerna och fortsätta med betalningen.',
        ],

        'invoice_remind_admin' => [
            'title'             => 'Förfallen faktura',
            'description'       => 'Faktura <strong>:invoice_number</strong> förföll <strong>:invoice_due_date</strong>. Du kan <a href=":invoice_admin_link">klicka här</a> för att se detaljerna.',
        ],

        'invoice_recur_customer' => [
            'title'             => 'Ny återkommande faktura',
            'description'       => 'Faktura <strong>:invoice_number</strong> har upprättats baserat på ditt återkommande schema. Du kan <a href=":invoice_portal_link">klicka här</a> för att se detaljerna och fortsätta med betalningen.',
        ],

        'invoice_recur_admin' => [
            'title'             => 'Ny återkommande faktura',
            'description'       => 'Faktura <strong>:invoice_number</strong> har upprättats baserat på det återkommande schemat för <strong>:customer_name</strong>. Du kan <a href=":invoice_admin_link">klicka här</a> för att se detaljerna.',
        ],

        'invoice_view_admin' => [
            'title'             => 'Faktura visad',
            'description'       => '<strong>:customer_name</strong> har sett faktura <strong>:invoice_number</strong>. Du kan <a href=":invoice_admin_link">klicka här</a> för att se detaljerna.',
        ],

        'revenue_new_customer' => [
            'title'             => 'Betalning mottagen',
            'description'       => 'Tack så mycket, vi har mottagit betalning för faktura <strong>:invoice_number</strong>. Du kan <a href=":invoice_portal_link">klicka här</a> för att se detaljerna.',
        ],

        'invoice_payment_customer' => [
            'title'             => 'Betalning mottagen',
            'description'       => 'Tack så mycket, vi har mottagit betalning för faktura <strong>:invoice_number</strong>. Du kan <a href=":invoice_portal_link">klicka här</a> för att se detaljerna.',
        ],

        'invoice_payment_admin' => [
            'title'             => 'Betalning mottagen',
            'description'       => ':customer_name har betalat faktura <strong>:invoice_number</strong>. Du kan <a href=":invoice_admin_link">klicka här</a> för att se detaljerna.',
        ],

        'bill_remind_admin' => [
            'title'             => 'Förfallen leverantörsfaktura',
            'description'       => 'Leverantörsfaktura <strong>:bill_number</strong> förföll <strong>:bill_due_date</strong>. Du kan <a href=":bill_admin_link">klicka här</a> för att se detaljerna.',
        ],

        'bill_recur_admin' => [
            'title'             => 'Ny återkommande leverantörsfaktura',
            'description'       => 'Leverantörsfaktura <strong>:bill_number</strong> har skapats baserat på det återkommande schemat för <strong>:vendor_name</strong>. Du kan <a href=":bill_admin_link">klicka här</a> för att se detaljerna.',
        ],

        'invalid_email' => [
            'title'             => 'Ogiltig e-postadress för :type',
            'description'       => 'E-postadressen <strong>:email</strong> har rapporterats som ogiltig och personen har inaktiverats. Kontrollera och åtgärda e-postadressen.',
        ],
    ],

    'messages' => [
        'mark_read'         => ':type har läst den här aviseringen!',
        'mark_read_all'     => ':type har läst alla aviseringar!',
    ],

    'browser' => [
        'firefox' => [
            'title'             => 'Ikonkonfiguration i Firefox',
            'description'       => '<span class="font-medium">Om ikoner inte visas, aktivera:</span> <br /> <span class="font-medium">Tillåt att sidor väljer egna teckensnitt, i stället för dina val ovan</span> <br /><br /> <span class="font-bold"> Inställningar > Teckensnitt > Avancerat </span>',
        ],
    ],

];
