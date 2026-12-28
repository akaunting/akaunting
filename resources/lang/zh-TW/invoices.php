<?php

return [

    'invoice_number'        => '訂單號碼',
    'invoice_date'          => '訂單日期',
    'invoice_amount'        => '發票金額',
    'total_price'           => '總價',
    'due_date'              => '到期日',
    'order_number'          => '訂單編號',
    'bill_to'               => '帳單收件人',
    'cancel_date'           => '取消日期',

    'quantity'              => '數量',
    'price'                 => '售價',
    'sub_total'             => '小計',
    'discount'              => '折扣',
    'item_discount'         => '單項折扣',
    'tax_total'             => '稅額',
    'total'                 => '總計',

    'item_name'             => '產品名稱 | 產品名稱',
    'recurring_invoices'    => '定期發票|定期發票',

    'show_discount'         => ':discount% 折扣',
    'add_discount'          => '新增折扣',
    'discount_desc'         => '小計',

    'payment_due'           => '付款到期日',
    'paid'                  => '已付款',
    'histories'             => '歷史記錄',
    'payments'              => '付款方式',
    'add_payment'           => '新增付款方式',
    'mark_paid'             => '標記為已付款',
    'mark_sent'             => '標記為已傳送',
    'mark_viewed'           => '標誌已閲',
    'mark_cancelled'        => '標記為已註銷',
    'download_pdf'          => '下載 PDF格式',
    'send_mail'             => '傳送電子郵件',
    'all_invoices'          => '登錄以查看所有發票',
    'create_invoice'        => '創建發票',
    'send_invoice'          => '發出發票',
    'get_paid'              => '獲得報酬',
    'accept_payments'       => '接受線上付款',
    'payments_received'     => '已收到的付款',
    'over_payment'          => '您輸入的金額超過總額：:amount',

    'form_description' => [
        'billing'           => '帳單明細會顯示在您的發票上。發票日期用於控制面板和報表。請選擇您預計收到付款的日期作為到期日。',
    ],

    'messages' => [
        'email_required'    => '此客戶沒有電子郵件地址！',
        'totals_required'   => '發票總額為必填。請編輯 :type 並再次儲存。',

        'draft'             => '這是 <b>草稿</b> 發票, 在簽收後將反映在圖表上。',

        'status' => [
            'created'       => '創建於 :date',
            'viewed'        => '已閲',
            'send' => [
                'draft'     => '未發送',
                'sent'      => '發送於 :date',
            ],
            'paid' => [
                'await'     => '等待付款',
            ],
        ],

        'name_or_description_required' => '您的發票必須至少顯示 <b>:name</b> 或 <b>:description</b> 其中之一。',
    ],

    'share' => [
        'show_link'         => '您的客戶可透過此連結查看發票',
        'copy_link'         => '複製連結並與您的客戶分享。',
        'success_message'   => '已將分享連結複製到剪貼簿！',
    ],

    'sticky' => [
        'description'       => '您正在預覽客戶將如何看到發票的網頁版本。',
    ],

];
