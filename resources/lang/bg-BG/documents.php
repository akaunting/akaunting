<?php

return [

    'edit_columns'              => 'Редактиране на колона',
    'empty_items'               => 'Не сте добавили продукт',
    'grand_total'               => 'Обща сума',
    'accept_payment_online'     => 'Приеми плащания онлайн',
    'transaction'               => 'Плащане за :amount е направено от :account.
',
    'portal_transaction'        => 'Направено е плащане на стойност :amount чрез :payment_method.',
    'billing'                   => 'Фактуриране',
    'advanced'                  => 'Разширени',

    'item_price_hidden'         => 'Тази колона е скрита във вашия :type.',

    'actions' => [
        'cancel'                => 'Отмени',
    ],

    'invoice_detail' => [
        'marked'                => '<b>Вие</b> отбелязохте фактурата като',
        'services'              => 'Услуги',
        'another_item'          => 'Друга услуга',
        'another_description'   => 'и друго описание',
        'more_item'             => '+:count повече продукти',
    ],

    'statuses' => [
        'draft'                 => 'Чернова',
        'sent'                  => 'Изпратен',
        'expired'               => 'Изтекъл',
        'viewed'                => 'Разгледан',
        'approved'              => 'Одобрен',
        'received'              => 'Приет',
        'refused'               => 'Отказан',
        'restored'              => 'Възстановен',
        'reversed'              => 'Върнат',
        'partial'               => 'Частичен',
        'paid'                  => 'Платен',
        'pending'               => 'Предстоящ',
        'invoiced'              => 'Фактуриран',
        'overdue'               => 'Просрочен',
        'unpaid'                => 'Неплатен',
        'cancelled'             => 'Отменен',
        'voided'                => 'Анулиран',
        'completed'             => 'Завършен',
        'shipped'               => 'Изпратен',
        'refunded'              => 'Върнати пари',
        'failed'                => 'Неуспешен',
        'denied'                => 'Отказан',
        'processed'             => 'Обработен',
        'open'                  => 'Отворен',
        'closed'                => 'Затворен',
        'billed'                => 'Фактуриран',
        'delivered'             => 'Доставен',
        'returned'              => 'Върнат',
        'drawn'                 => 'Начертан',
        'not_billed'            => 'Не фактуриран',
        'issued'                => 'Издаден',
        'not_invoiced'          => 'Не фактуриран',
        'confirmed'             => 'Потвърден',
        'not_confirmed'         => 'Не потвърден',
        'active'                => 'Активен',
        'ended'                 => 'Приключил',
    ],

    'form_description' => [
        'companies'             => 'Променете адреса, логото и друга информация за вашата компания.',
        'billing'               => 'Данните за плащане се показват във вашия документ.',
        'advanced'              => 'Изберете категорията, добавете или редактирайте долния колонтитул и добавете прикачени файлове към вашия :type.',
        'attachment'            => 'Изтеглете прикачените файлове към този :type',
    ],

    'slider' => [
        'create'            => ':user създаде тази :type на :date',
        'create_recurring'  => ':user създаде този шаблон на :date',
        'send'              => ':user изпрати тази :type на :date',
        'schedule'          => 'Повтори на всеки :interval :frequency от :date
',
        'children'          => ':count :type бяха автоматично създадени',
        'cancel'            => ':user анулира тази :type на :date',
    ],

    'messages' => [
        'email_sent'            => ':type имейлът е изпратен!',
        'restored'              => ':type е възстановен!',
        'marked_as'             => ':type е маркиран като :status!',
        'marked_sent'           => ':type е маркиран като изпратен!',
        'marked_paid'           => ':type е маркиран като платен!',
        'marked_viewed'         => ':type е маркиран като прегледан!',
        'marked_cancelled'      => ':type е маркиран като отменен!',
        'marked_received'       => ':type е маркиран като получен!',
        'paid_by_payments'      => 'Документът се плаща само чрез добавяне на плащане към него.',
    ],

    'recurring' => [
        'auto_generated'        => 'Автоматично генериране',

        'tooltip' => [
            'document_date'     => 'Датата :type ще бъде зададена автоматично въз основа на графика и честотата на :type.',
            'document_number'   => 'Номерът :type ще бъде присвоен автоматично, когато се генерира всеки повтарящ се :type.',
        ],
    ],

    'empty_attachments'         => 'Няма прикачени файлове към този :type.',

    'tax_rate' => [
        'changed_title'         => 'Данъчните ставки са променени след създаването на този запис',
        'changed_description'   => 'Сумите по-долу използват ставките, приложени към онзи момент. При запазване те остават непроменени.',
        'recalculate'           => 'Преизчисли данъците с текущите ставки',
        'charged_at'            => 'Тази сума използва ставката, приложена при създаването на записа (:rate). Отметнете опцията за преизчисляване по-горе, за да я актуализирате.',
    ],
];
