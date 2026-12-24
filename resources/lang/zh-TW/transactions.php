<?php

return [

    'payment_received'      => '已收到付款',
    'payment_made'          => '已付款',
    'paid_by'               => '付款人',
    'paid_to'               => '收款人',
    'related_invoice'       => '相關發票',
    'related_bill'          => '相關帳單',
    'recurring_income'      => '循環收入',
    'recurring_expense'     => '循環支出',
    'included_tax'          => '包含的稅額',
    'connected'             => '已連結',
    'connect_message'       => '連結過程中未計算此 :type 的稅金。稅金無法連結。',

    'form_description' => [
        'general'           => '您可在此輸入交易的一般資訊，例如日期、金額、帳戶、說明等。',
        'assign_income'     => '選擇分類與客戶，可讓您的報表更詳細。',
        'assign_expense'    => '選擇分類與供應商，可讓您的報表更詳細。',
        'other'             => '輸入編號與參考資料，讓交易與您的記錄保持連結。',
    ],

    'slider' => [
        'create'            => ':user 已於 :date 建立此交易',
        'attachments'       => '下載附加於此交易的檔案',
        'create_recurring'  => ':user 已於 :date 建立此循環範本',
        'schedule'          => '自 :date 起每 :interval :frequency 重複一次',
        'children'          => '已自動建立 :count 筆交易',
        'connect'           => '此交易已連結至 :count 筆交易',
        'transfer_headline' => '<div> <span class="font-bold"> 來源： </span> :from_account </div> <div> <span class="font-bold"> 目標： </span> :to_account </div>',
        'transfer_desc'     => '轉帳建立於 :date。',
    ],

    'share' => [
        'income' => [
            'show_link'     => '您的客戶可透過此連結檢視交易',
            'copy_link'     => '複製連結並分享給您的客戶。',
        ],

        'expense' => [
            'show_link'     => '您的供應商可透過此連結檢視交易',
            'copy_link'     => '複製連結並分享給您的供應商。',
        ],
    ],

    'sticky' => [
        'description'       => '您正在預覽客戶將看到的付款網頁版。',
    ],

    'messages' => [
        'update_document_transaction' => '您可以更新此交易。您應前往文件並在該處編輯。',
        'create_document_transaction_error' => '此端點無法加入文件。請使用 {{akaunting_url}}/documents/{{akaunting_document_id}}/transactions',
        'update_document_transaction_error' => '此端點無法更新至文件。請使用 {{akaunting_url}}/documents/{{akaunting_document_id}}/transactions/{akaunting_transaction_id}',
        'delete_document_transaction_error' => '此端點無法從文件刪除。請使用 {{akaunting_url}}/documents/{{akaunting_document_id}}/transactions/{akaunting_transaction_id}',
    ]

];
