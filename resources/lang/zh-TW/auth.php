<?php

return [

    'profile'               => '個人檔案',
    'logout'                => '登出',
    'login'                 => '登入',
    'login_to'              => '登入以開始您的工作',
    'remember_me'           => '記住登入資訊',
    'forgot_password'       => '忘記密碼',
    'reset_password'        => '重設密碼',
    'enter_email'           => '輸入您的電子郵件',
    'current_email'         => '目前的電子郵件',
    'reset'                 => '重設',
    'never'                 => '永遠不要',
    'landing_page'          => '登陸頁面',

    'password' => [
        'current'           => '密碼',
        'current_confirm'   => '確認密碼',
        'new'               => '新的密碼',
        'new_confirm'       => '確認新的密碼',
    ],

    'error' => [
        'self_delete'       => '錯誤：無法刪除自己！',
        'self_disable'      => '錯誤：無法停用自己！',
        'no_company'        => '錯誤：您的帳戶沒有分配公司，請聯繫系統管理員。',
    ],

    'companies' => [
        'title'               => '您想使用哪間公司繼續？',
        'continue_title'      => '從上次離開的地方繼續',
        'last_opened'         => '上次開啟：:time',
        'continue'            => '繼續',
        'others'              => '您的其他公司',
        'search'              => '公司名稱或稅號',
        'current'             => '目前',
        'wizard'              => '設定未完成',
        'wizard_unfinished'   => ':company 的設定未完成，請聯絡您的管理員完成設定。',
        'no_contact'          => '您還不是 :company 的客戶，請聯絡該公司。',
        'back'                => '返回 :company',
        'switch'              => '選擇其他公司',
        'default'             => '預設',
        'make_default'        => '設為預設',
        'default_label'       => '登入時直接開啟 :company',
        'default_company'     => '預設公司',
        'ask'                 => '每次詢問',
        'default_description' => '登入時將直接開啟預設公司，不顯示此頁面。',
        'default_updated'     => '下次登入時將直接開啟 :company。',
        'default_removed'     => '下次登入時將詢問您要開啟哪間公司。',
        'default_lost'        => '您的預設公司已無法使用，請選擇其他公司。',
    ],

    'failed'                => '使用者名稱或密碼錯誤',
    'throttle'              => '嘗試登入太多次，請在 :seconds 秒後再試。',
    'disabled'              => '此帳號已被停用，請聯繫系統管理員。',

    'notification' => [
        'message_1'     => '您會收到此郵件表示我們收到重設您帳戶密碼的要求。',
        'message_2'     => '如果你沒有要求重設密碼，則不需要進一步操作。',
        'button'        => '重設密碼',
    ],

    'email_changed' => [
        'subject'           => '您帳戶的電子郵件地址已變更',
        'message_1'         => '您帳戶的電子郵件地址已變更，您無法再使用此地址登入。',
        'message_2'         => '如果這項變更不是您本人所為，請立即聯絡您的管理員。',
    ],

];
