<?php

return [

    'profile'               => 'Profil',
    'logout'                => 'Kijelentkezés',
    'login'                 => 'Bejelentkezés',
    'login_to'              => 'Bejelentkezés a munkamenet elindításához',
    'remember_me'           => 'Emlékezz rám',
    'forgot_password'       => 'Elfelejtettem a jelszavam',
    'reset_password'        => 'Jelszó visszaállítása',
    'enter_email'           => 'Írja be az email címét',
    'current_email'         => 'Jelenlegi email cím',
    'reset'                 => 'Alaphelyzetbe állítás',
    'never'                 => 'soha',
    'landing_page'          => '
Nyitóoldal',

    'password' => [
        'current'           => 'Jelszó',
        'current_confirm'   => 'Jelszó megerősítése',
        'new'               => 'Új jelszó',
        'new_confirm'       => 'Új jelszó megerősítése',
    ],

    'error' => [
        'self_delete'       => 'Hiba: Nem tudja törölni magát!',
        'self_disable'      => 'Hiba: Nem tudja törölni magát!',
        'no_company'        => 'Hiba: Nincs vállalat a fiókodhoz rendelve. Kérlek vedd fel a kapcsolatot az adminisztrátorral.',
    ],

    'companies' => [
        'title'               => 'Melyik vállalattal szeretnéd folytatni?',
        'continue_title'      => 'Folytasd ott, ahol abbahagytad',
        'last_opened'         => 'Utoljára megnyitva: :time',
        'continue'            => 'Folytatás',
        'others'              => 'A többi vállalatod',
        'search'              => 'Vállalat neve vagy adószáma',
        'current'             => 'Jelenlegi',
        'wizard'              => 'A beállítás nincs befejezve',
        'wizard_unfinished'   => 'A(z) :company beállítása nincs befejezve. Kérlek, kérd meg a rendszergazdát, hogy fejezze be.',
        'no_contact'          => 'Még nem vagy a(z) :company ügyfele. Kérlek, vedd fel a kapcsolatot a vállalattal.',
        'back'                => 'Vissza: :company',
        'switch'              => 'Másik vállalat választása',
        'default'             => 'Alapértelmezett',
        'make_default'        => 'Legyen alapértelmezett',
        'default_label'       => ':company megnyitása közvetlenül bejelentkezéskor',
        'default_company'     => 'Alapértelmezett vállalat',
        'ask'                 => 'Kérdezzen meg minden alkalommal',
        'default_description' => 'Az alapértelmezett vállalat bejelentkezéskor közvetlenül megnyílik, ezen oldal nélkül.',
        'default_updated'     => ':company a következő bejelentkezéskor közvetlenül megnyílik.',
        'default_removed'     => 'A következő bejelentkezéskor megkérdezzük, melyik vállalatot szeretnéd megnyitni.',
        'default_lost'        => 'Az alapértelmezett vállalatod már nem érhető el. Kérlek válassz másikat.',
    ],

    'failed'                => 'Rossz azonosító-jelszó páros.',
    'throttle'              => 'Túl sok próbálkozás. Kérjük próbálja újra :seconds másodperc múlva.',
    'disabled'              => 'Ez a fiók le van tiltva. Kérjük, lépjen kapcsolatba a rendszergazdával!',

    'notification' => [
        'message_1'     => 'Ezt az e-mailt azért kaptad, mert egy jelszóvisszaállítási kérelmet kaptunk a fiókodból.',
        'message_2'     => 'Ha nem kérted a jelszavad visszaállítását, akkor nem kell tenned semmit.',
        'button'        => 'Jelszó visszaállítása',
    ],

    'email_changed' => [
        'subject'           => 'Megváltozott a fiókja e-mail-címe',
        'message_1'         => 'Megváltozott a fiókja e-mail-címe, ezért ezzel a címmel már nem tud bejelentkezni.',
        'message_2'         => 'Ha nem Ön végezte ezt a módosítást, azonnal forduljon a rendszergazdához.',
    ],

];
