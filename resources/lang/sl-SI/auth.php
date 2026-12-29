<?php

return [

    'auth'                  => 'Avtentikacija',
    'profile'               => 'Moj profil',
    'logout'                => 'Odjava',
    'login'                 => 'Prijava',
    'forgot'                => 'Pozabljeno',
    'login_to'              => 'Prijavite se',
    'remember_me'           => 'Zapomni si me',
    'forgot_password'       => 'Pozabil sem svoje geslo',
    'reset_password'        => 'Ponastavi geslo',
    'change_password'       => 'Spremeni geslo',
    'enter_email'           => 'Vnesite svoj e-poštni naslov',
    'current_email'         => 'Trenutni elektronski naslov',
    'reset'                 => 'Ponastavi',
    'never'                 => 'nikoli',
    'landing_page'          => 'Ciljna stran',
    'personal_information'  => 'Zasebni podatki',
    'register_user'         => 'Registracija uporabnika',
    'register'              => 'Registracija',

    'form_description' => [
        'personal'          => 'Povezava s povabilom bo poslana novemu uporabniku, zato se prepričajte, da je e-poštni naslov pravilen. Lahko bodo vnesli svoje geslo.',
        'assign'            => 'Uporabnik bo imel dostop do izbranih podjetij. Dovoljenja lahko omejite na strani <a href=":url" class="border-b border-black">roles</a> .',
        'preferences'       => 'Izberite privzeti jezik uporabnika. Ciljno stran lahko nastavite tudi po prijavi uporabnika.',
    ],

    'password' => [
        'pass'              => 'Geslo',
        'pass_confirm'      => 'Potrditev gesla',
        'current'           => 'Geslo',
        'current_confirm'   => 'Potrditev gesla',
        'new'               => 'Novo geslo',
        'new_confirm'       => 'Potrditev novega gesla',
    ],

    'error' => [
        'self_delete'       => 'Napaka: Ni morete izbrisati samega sebe!',
        'self_disable'      => 'Napaka: Ni morete onemogočiti samega sebe!',
        'unassigned'        => '
Napaka: ni mogoče preklicati podjetja! Podjetju :company mora biti dodeljen vsaj en uporabnik.',
        'no_company'        => 'Napaka: Vašemu računu ni bilo dodeljeno nobeno podjetje. Prosimo, obrnite na skrbnika sistema.',
    ],

    'companies' => [
        'title'               => 'S katerim podjetjem želite nadaljevati?',
        'continue_title'      => 'Nadaljujte, kjer ste končali',
        'last_opened'         => 'Zadnje odpiranje: :time',
        'continue'            => 'Nadaljuj',
        'others'              => 'Vaša druga podjetja',
        'search'              => 'Naziv podjetja ali davčna številka',
        'current'             => 'Trenutno',
        'wizard'              => 'Nastavitev ni dokončana',
        'wizard_unfinished'   => 'Nastavitev podjetja :company ni dokončana. Prosimo, prosite skrbnika, naj jo dokonča.',
        'no_contact'          => 'Niste še stranka podjetja :company. Prosimo, obrnite se na podjetje.',
        'back'                => 'Nazaj na :company',
        'switch'              => 'Izberi drugo podjetje',
        'default'             => 'Privzeto',
        'make_default'        => 'Nastavi kot privzeto',
        'default_label'       => 'Ob prijavi neposredno odpri :company',
        'default_company'     => 'Privzeto podjetje',
        'ask'                 => 'Vsakič me vprašaj',
        'default_description' => 'Privzeto podjetje se ob prijavi odpre neposredno, brez te strani.',
        'default_updated'     => ':company se bo ob naslednji prijavi odprlo neposredno.',
        'default_removed'     => 'Ob naslednji prijavi boste vprašani, katero podjetje želite odpreti.',
        'default_lost'        => 'Vaše privzeto podjetje ni več na voljo. Prosimo, izberite drugo.',
    ],

    'login_redirect'        => 'Preverjanje opravljeno! Preusmerjamo...',
    'failed'                => 'Podatki ne ustrezajo.',
    'throttle'              => 'Preveč poskusov prijave. Poskusite znova čez: sekund sekund.',
    'disabled'              => 'Ta račun je bil onemogočen. Kontaktirajte administratorja.',

    'notification' => [
        'message_1'         => 'To sporočilo ste prejeli, ker ste poslali zahtevo za ponastavitev gesla.',
        'message_2'         => 'Če zahteva ni bila poslana z vaše strani tega sporočila ne upoštevajte.',
        'button'            => 'Ponastavitev gesla',
    ],

    'email_changed' => [
        'subject'           => 'E-poštni naslov vašega računa je bil spremenjen',
        'message_1'         => 'E-poštni naslov vašega računa je bil spremenjen, zato se s tem naslovom ne morete več prijaviti.',
        'message_2'         => 'Če te spremembe niste naredili vi, se takoj obrnite na skrbnika.',
    ],

    'invitation' => [
        'message_1'         => '
To e-pošto ste prejeli, ker ste vabljeni, da se pridružite Programu Akaunting.',
        'message_2'         => 'Če se ne želite pridružiti, vam ni treba storiti ničesar več.',
        'button'            => 'Začnite',
    ],

    'information' => [
        'invoice'           => 'Enostavno ustvarite račune',
        'reports'           => 'Pridobite podrobna poročila',
        'expense'           => '
Spremljajte kakršne koli stroške',
        'customize'         => '
Prilagodite svoj Akaunting',
    ],

    'roles' => [
        'admin' => [
            'name'          => 'Skrbnik',
            'description'   => 'Dobijo popoln dostop do vašega računa, vključno s strankami, računi, poročili, nastavitvami in aplikacijami.',
        ],
        'manager' => [
            'name'          => 'Upravitelj',
            'description'   => 'Dobijo popoln dostop do vašega Akauntinga, vendar ne morejo upravljati uporabnikov in aplikacij.',
        ],
        'customer' => [
            'name'          => 'Stranka',
            'description'   => 'Lahko dostopajo do portala za stranke in plačujejo svoje račune prek spleta s plačilnimi metodami, ki jih nastavite.',
        ],
        'accountant' => [
            'name'          => 'Računovodstvo',
            'description'   => 'Dostopajo lahko do računov, transakcij, poročil in ustvarjajo temeljnice.',
        ],
        'employee' => [
            'name'          => 'Zaposleni',
            'description'   => 'Ustvarijo lahko zahtevke za stroške in spremljajo čas za dodeljene projekte, vendar lahko vidijo samo svoje podatke.',
        ],
    ],

];
