<?php

return [

    'profile'               => 'プロフィール',
    'logout'                => 'ログアウト',
    'login'                 => 'ログイン',
    'login_to'              => 'セッションを開始するにはログインしてください',
    'remember_me'           => 'この端末で覚えている',
    'forgot_password'       => 'パスワードを忘れた',
    'reset_password'        => 'パスワードを再設定する',
    'enter_email'           => 'メールアドレスを入力してください',
    'current_email'         => '現在の電子メールアドレス',
    'reset'                 => 'リセット',
    'never'                 => '決して',
    'landing_page'          => 'ランディングページ',

    'password' => [
        'current'           => 'パスワード',
        'current_confirm'   => 'パスワード確認',
        'new'               => '新しいパスワード',
        'new_confirm'       => '新しいパスワードの確認',
    ],

    'error' => [
        'self_delete'       => 'エラー：自分を削除することはできません。',
        'self_disable'      => 'エラー：自分を無効にすることはできません！',
        'no_company'        => 'エラー：あなたのアカウントに会社は割り当てられていません。 システム管理者に連絡してください。',
    ],

    'companies' => [
        'title'               => 'どの会社で続行しますか？',
        'continue_title'      => '前回の続きから始めましょう',
        'last_opened'         => '前回の利用: :time',
        'continue'            => '続行',
        'others'              => 'その他の会社',
        'search'              => '会社名または税番号',
        'current'             => '現在',
        'wizard'              => 'セットアップ未完了',
        'wizard_unfinished'   => ':company のセットアップが完了していません。管理者に完了を依頼してください。',
        'no_contact'          => ':company のお客様としてまだ登録されていません。会社にお問い合わせください。',
        'back'                => ':company に戻る',
        'switch'              => '別の会社を選択',
        'default'             => 'デフォルト',
        'make_default'        => 'デフォルトにする',
        'default_label'       => 'ログイン時に :company を直接開く',
        'default_company'     => 'デフォルトの会社',
        'ask'                 => '毎回確認する',
        'default_description' => 'デフォルトの会社は、ログイン時にこのページを表示せずに直接開きます。',
        'default_updated'     => '次回ログイン時に :company が直接開きます。',
        'default_removed'     => '次回ログイン時に、どの会社を開くか確認します。',
        'default_lost'        => 'デフォルトの会社は利用できなくなりました。別の会社を選択してください。',
    ],

    'failed'                => 'これらの資格情報は私たちの記録と一致しません',
    'throttle'              => 'ログインの試行回数が多すぎます。:seconds 秒後にお試しください。',
    'disabled'              => 'このアカウントは無効になっています。 システム管理者に連絡してください。',

    'notification' => [
        'message_1'     => 'お客様のアカウントのパスワード再設定リクエストを受信したため、このメールを受信しています。',
        'message_2'     => 'パスワードのリセットを要求しなかった場合は、これ以上の操作は不要です。',
        'button'        => 'パスワードを再設定する',
    ],

    'email_changed' => [
        'subject'           => 'アカウントのメールアドレスが変更されました',
        'message_1'         => 'アカウントのメールアドレスが変更されたため、このアドレスではログインできなくなりました。',
        'message_2'         => 'この変更に心当たりがない場合は、すぐに管理者へご連絡ください。',
    ],

];
