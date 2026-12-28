<?php

return [

    'profile'               => '個人資料',
    'invoices'              => '發票',
    'payments'              => '付款',
    'payment_received'      => '已收到付款，謝謝！',
    'create_your_invoice'   => '立即建立您自己的發票 — 完全免費',
    'get_started'           => '免費開始使用',
    'billing_address'       => '帳單地址',
    'see_all_details'       => '查看所有帳戶詳細資料',
    'all_payments'          => '登入以查看所有付款',
    'received_date'         => '收到日期',
    'redirect_description'  => '您將被重新導向至 :name 網站進行付款。',

    'last_payment'          => [
        'title'             => '最近一次付款',
        'description'       => '您已於 :date 完成此付款',
        'not_payment'       => '您尚未進行任何付款。',
    ],

    'outstanding_balance'   => [
        'title'             => '未付餘額',
        'description'       => '您的未付餘額為：',
        'not_payment'       => '您目前沒有未付餘額。',
    ],

    'latest_invoices'       => [
        'title'             => '最新發票',
        'description'       => ':date - 已向您開立發票號碼 :invoice_number。',
        'no_data'           => '您目前沒有任何發票。',
    ],

    'invoice_history'       => [
        'title'             => '發票記錄',
        'description'       => ':date - 已向您開立發票號碼 :invoice_number。',
        'no_data'           => '您目前沒有發票記錄。',
    ],

    'payment_history'       => [
        'title'             => '付款記錄',
        'description'       => ':date - 您已付款 :amount。',
        'invoice_description'=> ':date - 您已為發票號碼 :invoice_number 付款 :amount。',

        'no_data'           => '您目前沒有付款記錄。',
    ],

    'payment_detail'        => [
        'description'       => '您已於 :date 為此發票付款 :amount。'
    ],

];
