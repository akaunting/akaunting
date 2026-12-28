<?php

return [

    'company' => [
        'description'                   => '\'更改公司名稱、電子郵件、地址、稅號等等',
        'search_keywords'               => '公司, 名稱, 電子郵件, 電話, 地址, 國家, 統一編號, 標誌, 城市, 鄉鎮, 州, 省, 郵遞區號',
        'name'                          => '名稱',
        'email'                         => '電子郵件',
        'phone'                         => '電話',
        'address'                       => '地址',
        'edit_your_business_address'    => '編輯你的營業地址',
        'logo'                          => '商標',

        'form_description' => [
            'general'                   => '此資訊會顯示在您建立的記錄中。',
            'address'                   => '此地址將用於您開立的發票、帳單及其他記錄。',
        ],
    ],

    'localisation' => [
        'description'                   => '設置財年、時區、日期格式和更多局部信息',
        'search_keywords'               => '會計, 年度, 開始, 標示, 時間, 時區, 日期, 格式, 分隔符號, 折扣, 百分比',
        'financial_start'               => '財年開始',
        'timezone'                      => '時區',
        'financial_denote' => [
            'title'                     => '會計開始年度',
            'begins'                    => '在開始的那一年',
            'ends'                      => '在結束的那一年',
        ],
        'preferred_date'                => '偏好日期',
        'date' => [
            'format'                    => '日期格式',
            'separator'                 => '日期分隔',
            'dash'                      => '破折號 (-)',
            'dot'                       => '點 (.)',
            'comma'                     => '逗號 (,)',
            'slash'                     => '斜線 (/)',
            'space'                     => '空格 ( )',
        ],
        'percent' => [
            'title'                     => '百分比 (%) 位置',
            'before'                    => '編號之前',
            'after'                     => '編號之後',
        ],
        'discount_location' => [
            'name'                      => '折扣位置',
            'item'                      => '單項',
            'total'                     => '總計',
            'both'                      => '單項及總計',
        ],

        'form_description' => [
            'fiscal'                    => '設定貴公司用於課稅與報表的會計年度期間。',
            'date'                      => '選擇您希望在介面各處看到的日期格式。',
            'other'                     => '選擇稅額百分比符號的顯示位置。您可啟用發票與帳單的明細項目折扣及總額折扣。',
        ],
    ],

    'invoice' => [
        'description'                   => '自定義發票前綴、數字、條款、註腳等。',
        'search_keywords'               => '自訂, 發票, 編號, 字首, 位數, 下一個, 標誌, 名稱, 價格, 數量, 範本, 標題, 副標題, 頁尾, 備註, 隱藏, 到期, 顏色, 付款, 條件, 欄位',
        'prefix'                        => '數字字軌',
        'digit'                         => '數字位數',
        'next'                          => '下一個號碼',
        'logo'                          => '商標',
        'custom'                        => '自訂',
        'item_name'                     => '產品名稱',
        'item'                          => '產品',
        'product'                       => '商品',
        'service'                       => '服務',
        'price_name'                    => '價格名稱',
        'price'                         => '價格',
        'rate'                          => '率',
        'quantity_name'                 => '數量名稱',
        'quantity'                      => '數量',
        'payment_terms'                 => '付款條件',
        'title'                         => '標題',
        'subheading'                    => '副標題',
        'due_receipt'                   => '收到日即行到期',
        'due_days'                      => ':days 內到期',
        'due_custom'                    => '自訂天數',
        'due_custom_day'                => '天後',
        'choose_template'               => '選擇發票範本',
        'default'                       => '默認',
        'classic'                       => '傳統',
        'modern'                        => '新式',
        'logo_size_width'               => '標誌寬度',
        'logo_size_height'              => '標誌高度',
        'hide' => [
            'item_name'                 => '隱藏項目名稱',
            'item_description'          => '隱藏項目描述',
            'quantity'                  => '隱藏數量',
            'price'                     => '隱藏定價',
            'amount'                    => '隱藏合計',
        ],
        'column'                        => '欄位|欄位',

        'form_description' => [
            'general'                   => '設定發票編號格式與付款條件的預設值。',
            'template'                  => '從下方範本中選擇一個用於您的發票。',
            'default'                   => '選擇發票預設值會預先填入標題、副標題、備註與頁尾，因此您無需每次編輯發票即可讓其看起來更專業。',
            'column'                    => '自訂發票欄位的命名方式。如果您想隱藏明細中的項目描述與金額，可在此變更。',
        ]
    ],

    'transfer' => [
        'choose_template'               => '選擇移轉範本',
        'second'                        => '第二',
        'third'                         => '第三',
    ],

    'default' => [
        'description'                   => '默認賬戶、貨幣、公司語言',
        'search_keywords'               => '帳戶, 幣別, 語言, 稅額, 付款, 方式, 分頁',
        'list_limit'                    => '每頁行數',
        'use_gravatar'                  => '使用 Gravatar',
        'income_category'               => '收入分類',
        'expense_category'              => '支出分類',
        'item_category'                 => '產品分類',
        'address_format'                => '地址格式',
        'address_tags'                  => '<strong>可用標籤：</strong> :tags',

        'form_description' => [
            'general'                   => '選擇預設帳戶、稅額與付款方式，以快速建立記錄。控制面板與報告會以預設幣別顯示。',
            'category'                  => '選擇預設分類，以加快建立記錄的速度。',
            'other'                     => '自訂公司語言的預設設定與分頁運作方式。',
        ],
    ],

    'email' => [
        'description'                   => '更改發送協議和電子郵件範本',
        'search_keywords'               => '電子郵件, 傳送, 通訊協定, smtp, 主機, 密碼',
        'protocol'                      => '協定',
        'php'                           => 'PHP Mail',
        'smtp' => [
            'name'                      => 'SMTP',
            'host'                      => 'SMTP 主機',
            'port'                      => 'SMTP 通訊埠',
            'username'                  => 'SMTP 帳號',
            'password'                  => 'SMTP 密碼',
            'encryption'                => 'SMTP 安全性',
            'none'                      => '無',
        ],
        'sendmail'                      => 'Sendmail',
        'sendmail_path'                 => 'Sendmail 路徑',
        'log'                           => '郵件日誌',
        'email_service'                 => '電子郵件服務',
        'email_templates'               => '電子郵件範本',

        'form_description' => [
            'general'                   => '傳送一般電子郵件給您的團隊與聯絡人。您可以設定通訊協定與 SMTP 設定。',
        ],

        'templates' => [
            'description'               => '變更電子郵件範本',
            'search_keywords'           => '電子郵件, 範本, 主旨, 內文, 標籤',
            'subject'                   => '主題',
            'body'                      => '正文',
            'tags'                      => '<strong>可用標簽：</strong> :tag_list',
            'invoice_new_customer'      => '新發票範本 (發送給客戶)',
            'invoice_remind_customer'   => '發票提醒範本 (發送給客戶)',
            'invoice_remind_admin'      => '發票提醒範本 (發送給管理員)\'',
            'invoice_recur_customer'    => '定期發票範本 (發送給客戶)',
            'invoice_recur_admin'       => '定期發票範本 (發送給管理員)',
            'invoice_view_admin'        => '發票檢視範本 (傳送給管理員)',
            'invoice_payment_customer'  => '接收付款範本 (發送給客戶)',
            'invoice_payment_admin'     => '收到付款範本 (發送給管理員)\'',
            'bill_remind_admin'         => '帳單提醒範本 (發送給管理員)\'',
            'bill_recur_admin'          => '定期帳單範本 (發送給管理員)',
            'payment_received_customer' => '付款收據範本 (傳送給客戶)',
            'payment_made_vendor'       => '已付款範本 (傳送給供應商)',
        ],
    ],

    'scheduling' => [
        'name'                          => '計劃任務',
        'description'                   => '定期的自動提醒和指令',
        'search_keywords'               => '自動, 提醒, 定期, cron, 指令',
        'send_invoice'                  => '傳送訂單提醒',
        'invoice_days'                  => '於到期日後傳送',
        'send_bill'                     => '傳送帳單提醒',
        'bill_days'                     => '於到期日前傳送',
        'cron_command'                  => 'Cron指令',
        'command'                       => '指令',
        'schedule_time'                 => '執行時間',

        'form_description' => [
            'invoice'                   => '啟用或停用，並為逾期發票設定提醒。',
            'bill'                      => '啟用或停用，並在帳單逾期前設定提醒。',
            'cron'                      => '複製伺服器應執行的 cron 指令，並設定觸發事件的時間。',
        ]
    ],

    'categories' => [
        'description'                   => '沒有限制 收入、支出和項目的類別 數量',
        'search_keywords'               => '分類, 收入, 支出, 項目',
    ],

    'currencies' => [
        'description'                   => '創建、管理貨幣並設定它們的兌換率',
        'search_keywords'               => '預設, 幣別, 貨幣, 代碼, 匯率, 符號, 精確度, 位置, 小數, 千分位, 標記, 分隔符號',
    ],

    'taxes' => [
        'description'                   => '固定稅率，常規稅率，其他費率以及復合稅率',
        'search_keywords'               => '稅額, 稅率, 類型, 固定, 含稅, 複合, 預扣',
    ],

];
