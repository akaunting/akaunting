<?php

return [

    'invoice_new_customer' => [
        'subject'           => '{invoice_number} faktura skapad',
        'body'              => 'Hej {customer_name},<br /><br />Vi har skapat följande faktura åt dig: <strong>{invoice_number}</strong>.<br /><br />Du kan se fakturauppgifterna och betala via följande länk: <a href="{invoice_guest_link}">{invoice_number}</a>.<br /><br />Hör gärna av dig om du har några frågor.<br /><br />Vänliga hälsningar,<br />{company_name}',
    ],

    'invoice_remind_customer' => [
        'subject'           => 'Påminnelse om förfallen faktura {invoice_number}',
        'body'              => 'Hej {customer_name},<br /><br />Detta är en påminnelse om den förfallna fakturan <strong>{invoice_number}</strong>.<br /><br />Fakturabeloppet är {invoice_total} och förföll <strong>{invoice_due_date}</strong>.<br /><br />Du kan se fakturauppgifterna och betala via följande länk: <a href="{invoice_guest_link}">{invoice_number}</a>.<br /><br />Vänliga hälsningar,<br />{company_name}',
    ],

    'invoice_remind_admin' => [
        'subject'           => 'Påminnelse om förfallen faktura {invoice_number}',
        'body'              => 'Hej,<br /><br />{customer_name} har fått en påminnelse om den förfallna fakturan <strong>{invoice_number}</strong>.<br /><br />Fakturabeloppet är {invoice_total} och förföll <strong>{invoice_due_date}</strong>.<br /><br />Du kan se fakturauppgifterna via följande länk: <a href="{invoice_admin_link}">{invoice_number}</a>.<br /><br />Vänliga hälsningar,<br />{company_name}',
    ],

    'invoice_recur_customer' => [
        'subject'           => '{invoice_number} återkommande faktura skapad',
        'body'              => 'Hej {customer_name},<br /><br />Utifrån ditt återkommande schema har vi skapat följande faktura åt dig: <strong>{invoice_number}</strong>.<br /><br />Du kan se fakturauppgifterna och betala via följande länk: <a href="{invoice_guest_link}">{invoice_number}</a>.<br /><br />Hör gärna av dig om du har några frågor.<br /><br />Vänliga hälsningar,<br />{company_name}',
    ],

    'invoice_recur_admin' => [
        'subject'           => '{invoice_number} återkommande faktura skapad',
        'body'              => 'Hej,<br /><br />Utifrån det återkommande schemat för {customer_name} har fakturan <strong>{invoice_number}</strong> skapats automatiskt.<br /><br />Du kan se fakturauppgifterna via följande länk: <a href="{invoice_admin_link}">{invoice_number}</a>.<br /><br />Vänliga hälsningar,<br />{company_name}',
    ],

    'invoice_view_admin' => [
        'subject'           => 'Faktura {invoice_number} visad',
        'body'              => 'Hej,<br /><br />{customer_name} har visat fakturan <strong>{invoice_number}</strong>.<br /><br />Du kan se fakturauppgifterna via följande länk: <a href="{invoice_admin_link}">{invoice_number}</a>.<br /><br />Vänliga hälsningar,<br />{company_name}',
    ],

    'invoice_payment_customer' => [
        'subject'           => 'Ditt kvitto för faktura {invoice_number}',
        'body'              => 'Hej {customer_name},<br /><br />Tack för betalningen. Nedan ser du betalningsuppgifterna:<br /><br />-------------------------------------------------<br />Belopp: <strong>{transaction_total}</strong><br />Datum: <strong>{transaction_paid_date}</strong><br />Fakturanummer: <strong>{invoice_number}</strong><br />-------------------------------------------------<br /><br />Du kan alltid se fakturauppgifterna via följande länk: <a href="{invoice_guest_link}">{invoice_number}</a>.<br /><br />Hör gärna av dig om du har några frågor.<br /><br />Vänliga hälsningar,<br />{company_name}',
    ],

    'invoice_payment_admin' => [
        'subject'           => 'Betalning mottagen för faktura {invoice_number}',
        'body'              => 'Hej,<br /><br />{customer_name} har registrerat en betalning för fakturan <strong>{invoice_number}</strong>.<br /><br />Du kan se fakturauppgifterna via följande länk: <a href="{invoice_admin_link}">{invoice_number}</a>.<br /><br />Vänliga hälsningar,<br />{company_name}',
    ],

    'bill_remind_admin' => [
        'subject'           => 'Påminnelse om leverantörsfaktura {bill_number}',
        'body'              => 'Hej,<br /><br />Detta är en påminnelse om leverantörsfakturan <strong>{bill_number}</strong> till {vendor_name}.<br /><br />Fakturabeloppet är {bill_total} och förfaller <strong>{bill_due_date}</strong>.<br /><br />Du kan se uppgifterna via följande länk: <a href="{bill_admin_link}">{bill_number}</a>.<br /><br />Vänliga hälsningar,<br />{company_name}',
    ],

    'bill_recur_admin' => [
        'subject'           => 'Återkommande leverantörsfaktura {bill_number} skapad',
        'body'              => 'Hej,<br /><br />Utifrån det återkommande schemat för {vendor_name} har leverantörsfakturan <strong>{bill_number}</strong> skapats automatiskt.<br /><br />Du kan se uppgifterna via följande länk: <a href="{bill_admin_link}">{bill_number}</a>.<br /><br />Vänliga hälsningar,<br />{company_name}',
    ],

    'payment_received_customer' => [
        'subject'           => 'Ditt kvitto från {company_name}',
        'body'              => 'Hej {contact_name},<br /><br />Tack för betalningen.<br /><br />Du kan se betalningsuppgifterna via följande länk: <a href="{payment_guest_link}">{payment_date}</a>.<br /><br />Hör gärna av dig om du har några frågor.<br /><br />Vänliga hälsningar,<br />{company_name}',
    ],

    'payment_made_vendor' => [
        'subject'           => 'Betalning gjord av {company_name}',
        'body'              => 'Hej {contact_name},<br /><br />Vi har gjort följande betalning.<br /><br />Du kan se betalningsuppgifterna via följande länk: <a href="{payment_guest_link}">{payment_date}</a>.<br /><br />Hör gärna av dig om du har några frågor.<br /><br />Vänliga hälsningar,<br />{company_name}',
    ],

];
