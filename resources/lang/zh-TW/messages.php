<?php

return [

    'success' => [
        'added'             => '已新增:type ！',
        'created'           => ':type 已建立！',
        'updated'           => '已更新:type ！',
        'deleted'           => '已刪除:type ！',
        'duplicated'        => ':type 重複！',
        'imported'          => ':type 已匯入！',
        'import_queued'     => ':type 匯入已排程！完成後您將收到電子郵件。',
        'exported'          => ':type 已匯出！',
        'export_queued'     => ':type 目前頁面的匯出已排程！可供下載時您將收到電子郵件。',
        'download_queued'   => ':type 目前頁面的下載已排程！可供下載時您將收到電子郵件。',
        'enabled'           => '已啟用 :type ！',
        'disabled'          => '已停用 :type ！',
        'connected'         => ':type 已連結！',
        'invited'           => ':type 已受邀！',
        'ended'             => ':type 已結束！',

        'clear_all'         => '太好了！您已清除所有 :type。',
    ],

    'error' => [
        'over_payment'      => '錯誤：付款未添加! 你輸入的金額超過總金額: :amount',
        'not_user_company'  => '錯誤：您不允許管理此公司！',
        'customer'          => '錯誤：未建立使用者！:name已經使用此電子郵件。',
        'no_file'           => '錯誤：沒有選擇檔案！',
        'last_category'     => '錯誤：無法刪除最後一個 <b>:type</b> 分類！',
        'transfer_category' => '錯誤：無法刪除轉帳 <b>:type</b> 分類！',
        'transfer_transaction' => '錯誤：您無權修改或刪除交易，因為它屬於轉帳。',
        'change_type'       => '錯誤：無法更改類型，因為它和 :text 相關！',
        'locked_type'       => '錯誤：無法更改 <b>:name</b> 的類型！',
        'invalid_apikey'    => '錯誤：輸入的 API 金鑰無效！',
        'empty_apikey'      => '錯誤：您尚未輸入 API 金鑰！<a href=":url" class="font-bold underline underline-offset-4">點按這裡</a>輸入您的 API 金鑰。',
        'import_column'     => '錯誤：:message 欄位名稱：:column。行號：:line。',
        'import_sheet'      => '錯誤：工作表名稱不正確，請檢查範例檔案。',
        'same_amount'       => '錯誤：拆分總金額必須與 :transaction 總金額完全相同：:amount',
        'over_match'        => '錯誤：:type 未連結！您輸入的金額不得超過付款總金額：:amount',
        'not_found'         => '錯誤：找不到 :type！',
    ],

    'warning' => [
        'deleted'           => '警告：由於和 :text 相關，你不能刪除<b>:name</b>。',
        'disabled'          => '警告：由於和 :text 相關，你不能停用<b>:name</b>。',
        'reconciled_tran'   => '警告：您無權修改或刪除交易，因為它已經對帳。',
        'reconciled_doc'    => '警告：您無權修改或刪除 :type，因為它已有已核對的交易！',
        'disable_code'      => '警告：您無權停用或更改此貨幣 <b>:name</b> ，因為它和 :text有 關聯。',
        'payment_cancel'    => '警告：您已取消最近的 :method 付款！',
        'missing_transfer'  => '警告：與此交易相關的轉帳遺失。您應考慮刪除此交易。',
        'connect_tax'       => '警告：此 :type 含有稅額。加入 :type 的稅金無法連結，因此稅金將加入總金額並據此計算。',
        'contact_change'    => '警告：您不得更改已寄送、已收到或已付款之 :type 的聯絡人！',
    ],

];
