<?php

return [

    'auth'                  => '身分驗證',
    'profile'               => '個人檔案',
    'logout'                => '登出',
    'login'                 => '登入',
    'forgot'                => '忘記',
    'login_to'              => '登入以開始您的工作',
    'remember_me'           => '記住登入資訊',
    'forgot_password'       => '忘記密碼',
    'reset_password'        => '重設密碼',
    'change_password'       => '變更密碼',
    'enter_email'           => '輸入您的電子郵件',
    'current_email'         => '目前的電子郵件',
    'reset'                 => '重設',
    'never'                 => '永遠不要',
    'landing_page'          => '登陸頁面',
    'personal_information'  => '個人資訊',
    'register_user'         => '註冊使用者',
    'register'              => '註冊',

    'form_description' => [
        'personal'          => '邀請連結將寄送給新使用者，請確保電子郵件地址正確。他們將可自行設定密碼。',
        'assign'            => '該使用者將可存取所選的公司。您可以在<a href=":url" class="border-b border-black">角色</a>頁面限制其權限。',
        'preferences'       => '選擇使用者的預設語言。您也可以設定使用者登入後的登陸頁面。',
    ],

    'password' => [
        'pass'              => '密碼',
        'pass_confirm'      => '確認密碼',
        'current'           => '密碼',
        'current_confirm'   => '確認密碼',
        'new'               => '新的密碼',
        'new_confirm'       => '確認新的密碼',
    ],

    'error' => [
        'self_delete'       => '錯誤：無法刪除自己！',
        'self_disable'      => '錯誤：無法停用自己！',
        'unassigned'        => '錯誤：無法取消指派公司！:company 公司必須至少指派一名使用者。',
        'no_company'        => '錯誤：您的帳戶沒有分配公司，請聯繫系統管理員。',
    ],

    'login_redirect'        => '驗證完成！正在為您重新導向...',
    'failed'                => '使用者名稱或密碼錯誤',
    'throttle'              => '嘗試登入太多次，請在 :seconds 秒後再試。',
    'disabled'              => '此帳號已被停用，請聯繫系統管理員。',

    'notification' => [
        'message_1'         => '您會收到此郵件表示我們收到重設您帳戶密碼的要求。',
        'message_2'         => '如果你沒有要求重設密碼，則不需要進一步操作。',
        'button'            => '重設密碼',
    ],

    'invitation' => [
        'message_1'         => '您會收到這封電子郵件，是因為您受邀加入 Akaunting。',
        'message_2'         => '如果您不想加入，則無需採取任何進一步行動。',
        'button'            => '開始使用',
    ],

    'information' => [
        'invoice'           => '輕鬆建立發票',
        'reports'           => '取得詳細報表',
        'expense'           => '追蹤任何支出',
        'customize'         => '自訂您的 Akaunting',
    ],

    'roles' => [
        'admin' => [
            'name'          => '管理員',
            'description'   => '他們可完整存取您的 Akaunting，包括客戶、發票、報表、設定和應用程式。',
        ],
        'manager' => [
            'name'          => '經理',
            'description'   => '他們可完整存取您的 Akaunting，但無法管理使用者和應用程式。',
        ],
        'customer' => [
            'name'          => '客戶',
            'description'   => '他們可存取客戶入口網站，並透過您設定的付款方式在線上支付發票。',
        ],
        'accountant' => [
            'name'          => '會計師',
            'description'   => '他們可存取發票、交易和報表，並建立日記帳分錄。',
        ],
        'employee' => [
            'name'          => '員工',
            'description'   => '他們可建立費用申請並追蹤所指派專案的時間，但只能查看自己的資訊。',
        ],
    ],

];
