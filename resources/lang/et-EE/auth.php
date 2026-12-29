<?php

return [

    'profile'               => 'Profiil',
    'logout'                => 'Logi välja',
    'login'                 => 'Logi sisse',
    'login_to'              => 'Sessiooni alustamiseks logi sisse',
    'remember_me'           => 'Jäta mind meelde',
    'forgot_password'       => 'Ma unustasin oma parooli',
    'reset_password'        => 'Lähtesta parool',
    'enter_email'           => 'Sisesta oma e-posti aadress',
    'current_email'         => 'Praegune e-kiri',
    'reset'                 => 'Lähesta',
    'never'                 => 'mitte kunagi',
    'landing_page'          => 'Sihtleht',

    'password' => [
        'current'           => 'Parool',
        'current_confirm'   => 'Salasõna kinnitus',
        'new'               => 'Uus salasõna',
        'new_confirm'       => 'Uue salasõna kinnitus',
    ],

    'error' => [
        'self_delete'       => 'Viga: ennast ei saa kustutada!',
        'self_disable'      => 'Viga: ennast ei saa ära keelata!',
        'no_company'        => 'Viga: teie kontole pole määratud ühtegi ettevõtet. Palun pöörduge süsteemiadministraatori poole.',
    ],

    'companies' => [
        'title'               => 'Millise ettevõttega soovite jätkata?',
        'continue_title'      => 'Jätkake sealt, kus pooleli jäi',
        'last_opened'         => 'Viimati avatud: :time',
        'continue'            => 'Jätka',
        'others'              => 'Teie teised ettevõtted',
        'search'              => 'Ettevõtte nimi või maksunumber',
        'current'             => 'Praegune',
        'wizard'              => 'Seadistamine on lõpetamata',
        'wizard_unfinished'   => 'Ettevõtte :company seadistamine on lõpetamata. Palun paluge administraatoril see lõpetada.',
        'no_contact'          => 'Te ei ole veel ettevõtte :company klient. Palun võtke ettevõttega ühendust.',
        'back'                => 'Tagasi: :company',
        'switch'              => 'Vali teine ettevõte',
        'default'             => 'Vaikimisi',
        'make_default'        => 'Määra vaikimisi',
        'default_label'       => 'Ava sisselogimisel kohe :company',
        'default_company'     => 'Vaikeettevõte',
        'ask'                 => 'Küsi iga kord',
        'default_description' => 'Vaikeettevõte avaneb sisselogimisel kohe, ilma selle leheta.',
        'default_updated'     => ':company avaneb järgmisel sisselogimisel kohe.',
        'default_removed'     => 'Järgmisel sisselogimisel küsitakse, milline ettevõte avada.',
        'default_lost'        => 'Teie vaikeettevõte ei ole enam saadaval. Palun valige mõni teine.',
    ],

    'failed'                => 'Andmed ei kattu.',
    'throttle'              => 'Liiga palju sisselogimise katseid. Palun proovi uuesti :seconds sekundi pärast.',
    'disabled'              => 'See konto on keelatud. Palun pöörduge süsteemiadministraatori poole.',

    'notification' => [
        'message_1'     => 'Saite selle meili, kuna meile saadeti teie konto parooli lähtestamise taotlus.',
        'message_2'     => 'Kui te ei taotlenud parooli lähtestamist, pole vaja midagi teha.',
        'button'        => 'Lähtesta parool',
    ],

    'email_changed' => [
        'subject'           => 'Teie konto e-posti aadress on muudetud',
        'message_1'         => 'Teie konto e-posti aadress on muudetud, seega ei saa te selle aadressiga enam sisse logida.',
        'message_2'         => 'Kui te seda muudatust ei teinud, võtke kohe ühendust oma administraatoriga.',
    ],

];
