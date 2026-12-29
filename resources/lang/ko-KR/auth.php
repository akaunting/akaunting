<?php

return [

    'profile'               => '프로필',
    'logout'                => '로그아웃',
    'login'                 => '로그인',
    'login_to'              => '세션을 시작하기 위해 로그인',
    'remember_me'           => '자동 로그인',
    'forgot_password'       => '비밀번호 분실했습니다',
    'reset_password'        => '비밀번호 재설정',
    'enter_email'           => '이메일 주소를 입력하세요',
    'current_email'         => '현재 이메일',
    'reset'                 => '초기화',
    'never'                 => '아니오',
    
    'password' => [
        'current'           => '비밀번호',
        'current_confirm'   => '비밀번호 확인',
        'new'               => '새 비밀번호',
        'new_confirm'       => '새 비밀번호 확인',
    ],
    
    'error' => [
        'self_delete'       => '오류: 본인을 삭제할 수 없습니다!',
        'no_company'        => '오류: 계정에 할당된 회사가 없습니다. 시스템 관리자에게 문의하세요.',
    ],

    'companies' => [
        'title'               => '어떤 회사로 계속하시겠습니까?',
        'continue_title'      => '중단한 곳에서 계속하세요',
        'last_opened'         => '마지막으로 연 시간: :time',
        'continue'            => '계속',
        'others'              => '다른 회사',
        'search'              => '회사 이름 또는 세금 번호',
        'current'             => '현재',
        'wizard'              => '설정 미완료',
        'wizard_unfinished'   => ':company의 설정이 완료되지 않았습니다. 관리자에게 설정 완료를 요청하세요.',
        'no_contact'          => '아직 :company의 고객이 아닙니다. 회사에 문의하세요.',
        'back'                => ':company(으)로 돌아가기',
        'switch'              => '다른 회사 선택',
        'default'             => '기본값',
        'make_default'        => '기본값으로 설정',
        'default_label'       => '로그인할 때 :company 바로 열기',
        'default_company'     => '기본 회사',
        'ask'                 => '매번 묻기',
        'default_description' => '기본 회사는 로그인할 때 이 페이지 없이 바로 열립니다.',
        'default_updated'     => '다음에 로그인하면 :company이(가) 바로 열립니다.',
        'default_removed'     => '다음에 로그인할 때 어떤 회사를 열지 묻습니다.',
        'default_lost'        => '기본 회사를 더 이상 사용할 수 없습니다. 다른 회사를 선택하세요.',
    ],

    'failed'                => '제출된 인증 정보가 레코드와 일치하지 않습니다.',
    'disabled'              => '이 계정은 비활성화되었습니다. 시스템 관리자에게 문의하세요.',
    'throttle'              => '너무 많은 로그인을 시도하였습니다. :seconds 초 후에 다시 시도하십시요.',

    'notification' => [
        'message_1'     => '당신이 비밀번호 초기화를 요청했기 때문에, 이 이메일을 받고 있다',
        'message_2'     => '만약 당신이 비밀번호 초기화를 요청하지 않았다면, 아무런 조치를 하지 않아도 됩니다',
        'button'        => '비밀번호 초기화',
    ],

    'email_changed' => [
        'subject'           => '계정의 이메일 주소가 변경되었습니다',
        'message_1'         => '계정의 이메일 주소가 변경되어 더 이상 이 주소로 로그인할 수 없습니다.',
        'message_2'         => '직접 변경하지 않았다면 즉시 관리자에게 문의하세요.',
    ],

];
