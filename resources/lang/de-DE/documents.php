<?php

return [

    'edit_columns'              => 'Spalten bearbeiten',
    'empty_items'               => 'Sie haben keine Artikel hinzugefügt.',
    'grand_total'               => 'Gesamtbetrag',
    'accept_payment_online'     => 'Onlinezahlungen akzeptieren',
    'transaction'               => 'Eine Zahlung über :amount wurde mit :account getätigt.',
    'portal_transaction'        => 'Eine Zahlung über :amount wurde mit :payment_method getätigt.',
    'billing'                   => 'Abrechnung',
    'advanced'                  => 'Erweitert',

    'item_price_hidden'         => 'Diese Spalte ist auf Ihrem :type ausgeblendet.',

    'actions' => [
        'cancel'                => 'Stornieren',
    ],

    'invoice_detail' => [
        'marked'                => '<b>Sie</b> markierten diese Rechnung als',
        'services'              => 'Dienste',
        'another_item'          => 'Weiteres Element',
        'another_description'   => 'und eine weitere Beschreibung',
        'more_item'             => '+:count mehr Elemente',
    ],

    'statuses' => [
        'draft'                 => 'Entwurf',
        'sent'                  => 'Versandt',
        'expired'               => 'Abgelaufen',
        'viewed'                => 'Gelesen',
        'approved'              => 'Bestätigt',
        'received'              => 'Erhalten',
        'refused'               => 'Abgelehnt',
        'restored'              => 'Wiederhergestellt',
        'reversed'              => 'Rückgängig gemacht',
        'partial'               => 'Teilweise',
        'paid'                  => 'Bezahlt',
        'pending'               => 'Ausstehend',
        'invoiced'              => 'In Rechnung gestellt',
        'overdue'               => 'Überfällig',
        'unpaid'                => 'Unbezahlt',
        'cancelled'             => 'Storniert',
        'voided'                => 'Ungültig',
        'completed'             => 'Abgeschlossen',
        'shipped'               => 'Versandt',
        'refunded'              => 'Rückerstattung',
        'failed'                => 'Fehgeschlagen',
        'denied'                => 'Verweigert',
        'processed'             => 'Verarbeitet',
        'open'                  => 'Offen',
        'closed'                => 'Geschlossen',
        'billed'                => 'Abgerechnet',
        'delivered'             => 'Ausgestellt',
        'returned'              => 'Rücksendungen',
        'drawn'                 => 'Gezeichnet',
        'not_billed'            => 'Nicht abgerechnet',
        'issued'                => 'Ausgestellt',
        'not_invoiced'          => 'Nicht in Rechnung gestellt',
        'confirmed'             => 'Bestätigt',
        'not_confirmed'         => 'Nicht bestätigt',
        'active'                => 'Aktiv',
        'ended'                 => 'Beendet',
    ],

    'form_description' => [
        'companies'             => 'Ändern Sie die Adresse, das Logo und andere Informationen für Ihr Unternehmen.',
        'billing'               => 'Rechnungsdetails erscheinen in Ihrem Dokument.',
        'advanced'              => 'Wählen Sie die Kategorie, fügen Sie den Footer hinzu oder bearbeiten und fügen Sie Anhänge zu Ihrem :type hinzu.',
        'attachment'            => 'Laden Sie die an :type angehängten Dateien herunter',
    ],

    'slider' => [
        'create'            => ':user hat diese :type am :date erstellt',
        'create_recurring'  => ':user hat diese wiederkehrende Vorlage am :date erstellt',
        'send'              => ':user hat :type am :date gesendet',
        'schedule'          => 'Wiederhole alle :interval :frequency seit :date',
        'children'          => ':count :type wurden automatisch erstellt',
        'cancel'            => ':user hat :type am :date storniert',
    ],

    'messages' => [
        'email_sent'            => ':type wurde per E-Mail versendet!',
        'restored'              => ':type wurde wiederhergestellt!',
        'marked_as'             => ':type markiert als :status!',
        'marked_sent'           => ':type als gesendet markiert!',
        'marked_paid'           => ':type als bezahlt markiert!',
        'marked_viewed'         => ':type als gelesen markiert!',
        'marked_cancelled'      => ':type als storniert markiert!',
        'marked_received'       => ':type als empfangen markiert!',
        'paid_by_payments'      => 'Ein Dokument wird nur durch Hinzufügen einer Zahlung bezahlt.',
    ],

    'recurring' => [
        'auto_generated'        => 'Automatisch generiert',

        'tooltip' => [
            'document_date'     => 'Das :type Datum wird automatisch basierend auf dem :type Zeitplan und der Frequenz zugewiesen.',
            'document_number'   => 'Die :type Nummer wird automatisch zugewiesen, wenn :type generiert wird.',
        ],
    ],

    'empty_attachments'         => 'Es gibt an dieser :type keine angehängten Dateien.',
];
