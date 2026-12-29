<?php

return [

    'profile'               => 'Profil',
    'logout'                => 'Odjava',
    'login'                 => 'Prijava',
    'login_to'              => 'Prijava za pokretanje sesije',
    'remember_me'           => 'Zapamti me',
    'forgot_password'       => 'Zaboravio sam lozinku',
    'reset_password'        => 'Resetiranje lozinke',
    'enter_email'           => 'Upišite svoju e-mail adresu',
    'current_email'         => 'Trenutni E-mail',
    'reset'                 => 'Resetiranje',
    'never'                 => 'nikad',
    'landing_page'          => 'Odredišna stranica',

    'password' => [
        'current'           => 'Lozinka',
        'current_confirm'   => 'Potvrda lozinke',
        'new'               => 'Nova lozinka',
        'new_confirm'       => 'Potvrda nove lozinke',
    ],

    'error' => [
        'self_delete'       => 'Pogreška: Nije moguće izbrisati sebe!',
        'self_disable'      => 'Pogreška: Ne možete se onemogućiti!',
        'no_company'        => 'Pogleška: Nema dodijeljene tvrtke za vaš račun. Obratite se administratoru sustava.',
    ],

    'companies' => [
        'title'               => 'S kojom tvrtkom želite nastaviti?',
        'continue_title'      => 'Nastavite gdje ste stali',
        'last_opened'         => 'Zadnje otvaranje: :time',
        'continue'            => 'Nastavi',
        'others'              => 'Vaše ostale tvrtke',
        'search'              => 'Naziv tvrtke ili porezni broj',
        'current'             => 'Trenutna',
        'wizard'              => 'Postavljanje nije dovršeno',
        'wizard_unfinished'   => 'Postavljanje tvrtke :company nije dovršeno. Molimo zamolite administratora da ga dovrši.',
        'no_contact'          => 'Još niste kupac tvrtke :company. Molimo kontaktirajte tvrtku.',
        'back'                => 'Natrag na :company',
        'switch'              => 'Odaberi drugu tvrtku',
        'default'             => 'Zadana',
        'make_default'        => 'Postavi kao zadanu',
        'default_label'       => 'Otvori :company izravno pri prijavi',
        'default_company'     => 'Zadana tvrtka',
        'ask'                 => 'Pitaj me svaki put',
        'default_description' => 'Zadana tvrtka otvara se izravno pri prijavi, bez ove stranice.',
        'default_updated'     => ':company će se otvoriti izravno pri sljedećoj prijavi.',
        'default_removed'     => 'Pri sljedećoj prijavi bit ćete upitani koju tvrtku želite otvoriti.',
        'default_lost'        => 'Vaša zadana tvrtka više nije dostupna. Molimo odaberite drugu.',
    ],

    'failed'                => 'Ove vjerodajnice ne odgovaraju našim zapisima.',
    'throttle'              => 'Previše pokušaja prijave. Molim Vas pokušajte ponovno za :seconds sekundi.',
    'disabled'              => 'Ovaj račun je onemogućen. Molimo vas da se obratite administratoru sustava.',

    'notification' => [
        'message_1'     => 'Primili ste ovaj e-mail jer smo zaprimili zahtjev za resetiranje lozinke za vaš račun.',
        'message_2'     => 'Ako nisi zatražio poništavanje lozinke, nikakve daljnje radnje nisu potrebne.',
        'button'        => 'Resetiranje lozinke',
    ],

    'email_changed' => [
        'subject'           => 'Adresa e-pošte vašeg računa je promijenjena',
        'message_1'         => 'Adresa e-pošte vašeg računa je promijenjena, pa se ovom adresom više ne možete prijaviti.',
        'message_2'         => 'Ako niste vi napravili ovu promjenu, odmah se obratite administratoru.',
    ],

];
