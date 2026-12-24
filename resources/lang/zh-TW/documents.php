<?php

return [

    'edit_columns'              => '編輯欄位',
    'empty_items'               => '您尚未新增任何項目。',
    'grand_total'               => '總計',
    'accept_payment_online'     => '接受線上付款',
    'transaction'               => '已使用 :account 支付 :amount。',
    'portal_transaction'        => '已使用 :payment_method 支付 :amount。',
    'billing'                   => '帳單資訊',
    'advanced'                  => '進階',

    'item_price_hidden'         => '此欄位在您的 :type 中已隱藏。',

    'actions' => [
        'cancel'                => '取消',
    ],

    'invoice_detail' => [
        'marked'                => '<b>您</b> 將此發票標記為',
        'services'              => '服務',
        'another_item'          => '另一個項目',
        'another_description'   => '以及另一段說明',
        'more_item'             => '+:count 個其他項目',
    ],

    'statuses' => [
        'draft'                 => '草稿',
        'sent'                  => '已傳送',
        'expired'               => '已過期',
        'viewed'                => '已檢視',
        'approved'              => '已核准',
        'received'              => '已收到',
        'refused'               => '已拒絕',
        'restored'              => '已還原',
        'reversed'              => '已沖銷',
        'partial'               => '部分已付',
        'paid'                  => '已付款',
        'pending'               => '待處理',
        'invoiced'              => '已開立發票',
        'overdue'               => '已逾期',
        'unpaid'                => '未付款',
        'cancelled'             => '已取消',
        'voided'                => '已作廢',
        'completed'             => '已完成',
        'shipped'               => '已出貨',
        'refunded'              => '已退款',
        'failed'                => '失敗',
        'denied'                => '已駁回',
        'processed'             => '已處理',
        'open'                  => '未結案',
        'closed'                => '已結案',
        'billed'                => '已請款',
        'delivered'             => '已交付',
        'returned'              => '已退回',
        'drawn'                 => '已提領',
        'not_billed'            => '未請款',
        'issued'                => '已開立',
        'not_invoiced'          => '未開立發票',
        'confirmed'             => '已確認',
        'not_confirmed'         => '未確認',
        'active'                => '啟用中',
        'ended'                 => '已結束',
    ],

    'form_description' => [
        'companies'             => '變更您公司的地址、標誌和其他資訊。',
        'billing'               => '帳單詳細資訊會顯示在您的文件中。',
        'advanced'              => '選擇分類、新增或編輯頁尾，並為您的 :type 新增附件。',
        'attachment'            => '下載附加在此 :type 的檔案',
    ],

    'slider' => [
        'create'            => ':user 於 :date 建立了此 :type',
        'create_recurring'  => ':user 於 :date 建立了此週期性範本',
        'send'              => ':user 於 :date 傳送了此 :type',
        'schedule'          => '自 :date 起，每 :interval :frequency 重複一次',
        'children'          => '已自動建立 :count 個 :type',
        'cancel'            => ':user 於 :date 取消了此 :type',
    ],

    'messages' => [
        'email_sent'            => ':type 電子郵件已傳送！',
        'restored'              => ':type 已還原！',
        'marked_as'             => ':type 已標記為 :status！',
        'marked_sent'           => ':type 已標記為已傳送！',
        'marked_paid'           => ':type 已標記為已付款！',
        'marked_viewed'         => ':type 已標記為已檢視！',
        'marked_cancelled'      => ':type 已標記為已取消！',
        'marked_received'       => ':type 已標記為已收到！',
        'paid_by_payments'      => '只有為文件新增付款，才能將其標記為已付款。',
    ],

    'recurring' => [
        'auto_generated'        => '自動產生',

        'tooltip' => [
            'document_date'     => ':type 日期會根據 :type 的排程與頻率自動指定。',
            'document_number'   => '每當產生週期性 :type 時，:type 編號會自動指定。',
        ],
    ],

    'empty_attachments'         => '此 :type 沒有附加任何檔案。',

    'tax_rate' => [
        'changed_title'         => '自建立此記錄以來，稅率已變更',
        'changed_description'   => '下方金額使用當時收取的稅率。儲存時將保持不變。',
        'recalculate'           => '使用目前稅率重新計算稅額',
        'charged_at'            => '此金額使用建立記錄時收取的稅率（:rate）。勾選上方重新計算選項即可更新。',
    ],
];
