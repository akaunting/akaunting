<?php

return [

    'whoops'              => '唉呦！',
    'hello'               => '哈囉！',
    'salutation'          => '你好，<br>:company_name',
    'subcopy'             => '如果你在點選「:text」按鈕時遇到問題，複製並在瀏覽器中貼上以下網址：[:url](:url)',
    'mark_read'           => '標記為已讀',
    'mark_read_all'       => '全部標記為已讀',
    'empty'               => '太好了，沒有任何通知！',
    'new_apps'            => ':app 已推出。<a href=":url">立即查看</a>！',

    'update' => [

        'mail' => [

            'title'         => '⚠️ 在 :domain 更新失敗',
            'description'   => ':alias 更新自 :current_version 至 :new_version 失敗於 <strong>:step</strong> 步驟，錯誤訊息為： :error_message',

        ],

        'slack' => [

            'description'   => '在 :domain 更新失敗',

        ],

    ],

    'download' => [

        'completed' => [

            'title'         => '下載已準備就緒',
            'description'   => '檔案已可從以下連結下載：',

        ],

        'failed' => [

            'title'         => '下載失敗',
            'description'   => '由於以下問題，無法建立檔案：',

        ],

    ],

    'import' => [

        'completed' => [

            'title'         => '匯入完成',
            'description'   => '匯入已完成，記錄已可在您的面板中使用。',

        ],

        'failed' => [

            'title'         => '匯入失敗',
            'description'   => '由於以下問題，無法匯入檔案：',

        ],
    ],

    'export' => [

        'completed' => [

            'title'         => '匯出已準備就緒',
            'description'   => '匯出檔案已可從以下連結下載：',

        ],

        'failed' => [

            'title'         => '匯出失敗',
            'description'   => '由於以下問題，無法建立匯出檔案：',

        ],

    ],

    'email' => [

        'invalid' => [

            'title'         => '無效的 :type 電子郵件',
            'description'   => ':email 電子郵件地址已被回報為無效，該人員已被停用。請查看以下錯誤訊息並修正電子郵件地址：',

        ],

    ],

    'menu' => [

        'download_completed' => [

            'title'         => '下載已準備就緒',
            'description'   => '您的 <strong>:type</strong> 檔案已可<a href=":url" target="_blank"><strong>下載</strong></a>。',

        ],

        'download_failed' => [

            'title'         => '下載失敗',
            'description'   => '由於多個問題，無法建立檔案。詳情請查看您的電子郵件。',

        ],

        'export_completed' => [

            'title'         => '匯出已準備就緒',
            'description'   => '您的 <strong>:type</strong> 匯出檔案已可<a href=":url" target="_blank"><strong>下載</strong></a>。',

        ],

        'export_failed' => [

            'title'         => '匯出失敗',
            'description'   => '由於多個問題，無法建立匯出檔案。詳情請查看您的電子郵件。',

        ],

        'import_completed' => [

            'title'         => '匯入完成',
            'description'   => '您的 <strong>:type</strong>（共 <strong>:count</strong> 筆資料）已成功匯入。',

        ],

        'import_failed' => [

            'title'         => '匯入失敗',
            'description'   => '由於多個問題，無法匯入檔案。詳情請查看您的電子郵件。',

        ],

        'new_apps' => [

            'title'         => '新應用程式',
            'description'   => '<strong>:name</strong> 應用程式已推出。您可以<a href=":url">點選這裡</a>查看詳情。',

        ],

        'invoice_new_customer' => [

            'title'         => '新發票',
            'description'   => '已建立 <strong>:invoice_number</strong> 發票。您可以<a href=":invoice_portal_link">點選這裡</a>查看詳情並進行付款。',

        ],

        'invoice_remind_customer' => [

            'title'         => '發票已逾期',
            'description'   => '<strong>:invoice_number</strong> 發票已於 <strong>:invoice_due_date</strong> 到期。您可以<a href=":invoice_portal_link">點選這裡</a>查看詳情並進行付款。',

        ],

        'invoice_remind_admin' => [

            'title'         => '發票已逾期',
            'description'   => '<strong>:invoice_number</strong> 發票已於 <strong>:invoice_due_date</strong> 到期。您可以<a href=":invoice_admin_link">點選這裡</a>查看詳情。',

        ],

        'invoice_recur_customer' => [

            'title'         => '新的週期性發票',
            'description'   => '已根據您的週期建立 <strong>:invoice_number</strong> 發票。您可以<a href=":invoice_portal_link">點選這裡</a>查看詳情並進行付款。',

        ],

        'invoice_recur_admin' => [

            'title'         => '新的週期性發票',
            'description'   => '已根據 <strong>:customer_name</strong> 的週期建立 <strong>:invoice_number</strong> 發票。您可以<a href=":invoice_admin_link">點選這裡</a>查看詳情。',

        ],

        'invoice_view_admin' => [

            'title'         => '發票已檢視',
            'description'   => '<strong>:customer_name</strong> 已檢視 <strong>:invoice_number</strong> 發票。您可以<a href=":invoice_admin_link">點選這裡</a>查看詳情。',

        ],

        'revenue_new_customer' => [

            'title'         => '已收到付款',
            'description'   => '感謝您支付 <strong>:invoice_number</strong> 發票。您可以<a href=":invoice_portal_link">點選這裡</a>查看詳情。',

        ],

        'invoice_payment_customer' => [

            'title'         => '已收到付款',
            'description'   => '感謝您支付 <strong>:invoice_number</strong> 發票。您可以<a href=":invoice_portal_link">點選這裡</a>查看詳情。',

        ],

        'invoice_payment_admin' => [

            'title'         => '已收到付款',
            'description'   => ':customer_name 已記錄 <strong>:invoice_number</strong> 發票的付款。您可以<a href=":invoice_admin_link">點選這裡</a>查看詳情。',

        ],

        'bill_remind_admin' => [

            'title'         => '帳單已逾期',
            'description'   => '<strong>:bill_number</strong> 帳單已於 <strong>:bill_due_date</strong> 到期。您可以<a href=":bill_admin_link">點選這裡</a>查看詳情。',

        ],

        'bill_recur_admin' => [

            'title'         => '新的週期性帳單',
            'description'   => '已根據 <strong>:vendor_name</strong> 的週期建立 <strong>:bill_number</strong> 帳單。您可以<a href=":bill_admin_link">點選這裡</a>查看詳情。',

        ],

        'invalid_email' => [

            'title'         => '無效的 :type 電子郵件',
            'description'   => '<strong>:email</strong> 電子郵件地址已被回報為無效，該人員已被停用。請檢查並修正電子郵件地址。',

        ],

    ],

    'messages' => [

        'mark_read'             => ':type 已讀取此通知！',
        'mark_read_all'         => ':type 已讀取所有通知！',

    ],

    'browser' => [

        'firefox' => [

            'title' => 'Firefox 圖示設定',
            'description'  => '<span class="font-medium">如果您的圖示未顯示，請：</span> <br /> <span class="font-medium">允許頁面選擇自己的字型，而不是使用您上方選擇的字型</span> <br /><br /> <span class="font-bold"> 設定（偏好設定）> 字型 > 進階 </span>',

        ],

    ],

];
