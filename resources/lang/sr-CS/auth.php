<?php

return [

    'profile'               => 'Profil',
    'logout'                => 'Odjava',
    'login'                 => 'Prijava',
    'login_to'              => 'Prijavite se kako biste započeli sesiju',
    'remember_me'           => 'Zapamti me',
    'forgot_password'       => 'Zabooravljena lozinka',
    'reset_password'        => 'Resetovanje Lozinke',
    'enter_email'           => 'Unesi svoju e-mail adresu',
    'current_email'         => 'Tekući e-mail',
    'reset'                 => 'Resetuj',
    'never'                 => 'nikad',
    'landing_page'          => 'Strana',

    'password' => [
        'current'           => 'Lozinka',
        'current_confirm'   => 'Potvrda lozinke',
        'new'               => 'Nova lozinka',
        'new_confirm'       => 'Potvrda lozinke',
    ],

    'error' => [
        'self_delete'       => 'Greška: Ne možete izbrisati sebe!',
        'self_disable'      => 'Greška: Ne možete deaktivirati sebe!',
        'no_company'        => 'Greška: Nema dodeljeno preduzeće na vaš nalog. Molim vas, obratite se administratoru sistema.',
    ],

    'companies' => [
        'title'               => 'Sa kojim preduzećem želite da nastavite?',
        'continue_title'      => 'Nastavite tamo gde ste stali',
        'last_opened'         => 'Poslednje otvaranje: :time',
        'continue'            => 'Nastavi',
        'others'              => 'Vaša ostala preduzeća',
        'search'              => 'Naziv preduzeća ili poreski broj',
        'current'             => 'Trenutno',
        'wizard'              => 'Podešavanje nije završeno',
        'wizard_unfinished'   => 'Podešavanje preduzeća :company nije završeno. Molim vas, zamolite administratora da ga završi.',
        'no_contact'          => 'Još niste kupac preduzeća :company. Molim vas, obratite se preduzeću.',
        'back'                => 'Nazad na :company',
        'switch'              => 'Izaberi drugo preduzeće',
        'default'             => 'Podrazumevano',
        'make_default'        => 'Postavi kao podrazumevano',
        'default_label'       => 'Otvori :company direktno pri prijavi',
        'default_company'     => 'Podrazumevano preduzeće',
        'ask'                 => 'Pitaj me svaki put',
        'default_description' => 'Podrazumevano preduzeće se otvara direktno pri prijavi, bez ove stranice.',
        'default_updated'     => ':company će se otvoriti direktno pri sledećoj prijavi.',
        'default_removed'     => 'Pri sledećoj prijavi bićete upitani koje preduzeće želite da otvorite.',
        'default_lost'        => 'Vaše podrazumevano preduzeće više nije dostupno. Molim vas, izaberite drugo.',
    ],

    'failed'                => 'Podaci ne odgovaraju ni jednom nalogu.',
    'throttle'              => 'Previše neuspelih pokušaja. Pokušajte ponovo za :seconds sekundi.',
    'disabled'              => 'Ovaj nalog je onemogućen. Molim vas, obratite se administratoru sistema.',

    'notification' => [
        'message_1'     => 'Dobili ste ovu e-poruku jer smo primili poziv za poništavanje lozinke za vaš nalog.',
        'message_2'     => 'Ako vi niste zahtevali poništavanje lozinke, nije potrebna nikakva dodatna radnja.',
        'button'        => 'Resetovanje Lozinke',
    ],

    'email_changed' => [
        'subject'           => 'Adresa e-pošte vašeg naloga je promenjena',
        'message_1'         => 'Adresa e-pošte vašeg naloga je promenjena, pa se ovom adresom više ne možete prijaviti.',
        'message_2'         => 'Ako niste vi napravili ovu promenu, odmah se obratite administratoru.',
    ],

];
