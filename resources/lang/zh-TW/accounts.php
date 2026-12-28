<?php

return [

    'account_name'          => '帳戶名稱',
    'account_balance'       => '帳戶餘額',
    'number'                => '編號',
    'opening_balance'       => '期初餘額',
    'current_balance'       => '目前餘額',
    'bank_name'             => '銀行名稱',
    'bank_phone'            => '銀行電話',
    'bank_address'          => '銀行地址',
    'default_account'       => '預設帳戶',
    'incoming'              => '收入',
    'outgoing'              => '支出',
    'see_performance'       => '查看績效',
    'create_report'         => '如果您想查看帳戶績效，可以建立一份「收入與支出」報表。',
    'banks'                 => '銀行|銀行',
    'credit_cards'          => '信用卡|信用卡',
    'reconcile_items'       => '對帳 :count 個項目|對帳 :count 個項目',
    'continue_reconciliation' => '繼續對帳',
    'earlier_unreconciled'  => ':count 筆較早的交易|:count 筆較早的交易',
    'earlier_unreconciled_description' => '日期為您上次對帳（:date）當天或之前，且尚未對帳，因此下一次對帳不會包含這些交易。請重新對該期間進行對帳，將其納入。',
    'statement_balance'     => '對帳單餘額',
    'import_statement'      => '匯入銀行對帳單',
    'balance_history'       => '餘額 · :days 天',
    'balance_history_label' => ':account 在過去 :days 天（:start 至 :end）的餘額',

    'bank_feed' => [
        'title'             => '連結您的銀行帳戶',
        'description'       => '每天自動將您的銀行交易匯入 Akaunting。減少手動輸入，將付款與您的發票和帳單配對，並在更短時間內將帳戶與銀行對帳單核對一致。',
        'action'            => '取得銀行資料來源',
        'add_without'       => '手動新增帳戶',

        'action_description'        => '透過安全、唯讀的銀行連線連結帳戶，並自動匯入交易。',
        'add_without_description'   => '不連結銀行，直接建立帳戶並手動記錄交易。適用於現金帳戶及不受支援的銀行。',

        'benefits' => [
            'sync'          => '銀行交易每天自動匯入。',
            'match'         => '匯入的交易會與您的發票、帳單及現有記錄配對。',
            'reconcile'     => '銀行對帳更快，遺漏或重複的項目更少。',
        ],

        'manual' => [
            'bank_feeds'    => '銀行資料來源可為您保持此帳戶資料最新：',
            'reasons'       => '在以下情況下，您可能會想手動新增帳戶：',
            'import'        => '您可以隨時從檔案匯入此帳戶的交易。',
            'continue'      => '繼續',

            'reason' => [
                'not_supported' => '您的銀行尚未支援銀行資料來源。',
                'cash'          => '這是現金或零用金帳戶。',
                'manual'        => '您偏好自行記錄交易。',
            ],
        ],
    ],

    'form_description' => [
        'general'           => '期初餘額為負數時，請使用信用卡類型。編號對於正確對帳至關重要。若未另行選擇，所有交易都會記錄在預設帳戶中。',
        'bank'              => '您可能在多家銀行擁有多個銀行帳戶。記錄您的銀行資訊，有助於配對銀行內的交易。',
    ],

    'no_records' => [
        'transactions'      => '此帳戶尚無任何交易。立即建立一筆新的交易。',
        'transfers'         => '此帳戶尚無任何轉入或轉出記錄。立即建立一筆新的轉帳。',
    ],

];
