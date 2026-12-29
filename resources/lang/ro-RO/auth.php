<?php

return [

    'auth'                  => 'Autentificare',
    'profile'               => 'Profil',
    'logout'                => 'Deconectare',
    'login'                 => 'Conectare',
    'forgot'                => 'Uitat',
    'login_to'              => 'Conectează-te pentru a începe sesiunea',
    'remember_me'           => 'Ţine-mă minte',
    'forgot_password'       => 'Am uitat parola',
    'reset_password'        => 'Resetează parola',
    'change_password'       => 'Schimbă parola',
    'enter_email'           => 'Introduceți adresa dvs. de Email',
    'current_email'         => 'Adresa de Email actuală',
    'reset'                 => 'Resetare',
    'never'                 => 'niciodată',
    'landing_page'          => 'Pagina de destinație',
    'personal_information'  => 'Informații personale',
    'register_user'         => 'Înregistrare utilizator',
    'register'              => 'Înregistrare',

    'form_description' => [
        'personal'          => 'Linkul de invitație va fi trimis noului utilizator, așadar asigură-te că adresa de e-mail este corectă. Ei vor putea să-și introducă parola.',
        'assign'            => 'Utilizatorul va avea acces la companiile selectate. Poți restricționa permisiunile din pagina <a href=":url" class="border-b border-black">roluri</a>.',
        'preferences'       => 'Selectează limba implicită a utilizatorului. De asemenea, poți seta pagina de destinație după autentificarea utilizatorului.',
    ],

    'password' => [
        'pass'              => 'Parolă',
        'pass_confirm'      => 'Confirmarea parolei',
        'current'           => 'Parola',
        'current_confirm'   => 'Confirmă parola',
        'new'               => 'Parola nouă',
        'new_confirm'       => 'Confirmă parola nouă',
    ],

    'error' => [
        'self_delete'       => 'Eroare: Nu îți poți șterge singur contul!',
        'self_disable'      => 'Eroare: Nu îți poți șterge singur contul!',
        'unassigned'        => 'Eroare: Nu se poate anula atribuirea companiei! :companiei trebuie să i se aloce cel puțin un utilizator.',
        'no_company'        => 'Eroare: Nici o companie nu este atribuită contului. Contactează administratorul de sistem.',
    ],

    'companies' => [
        'title'               => 'Cu ce companie dorești să continui?',
        'continue_title'      => 'Continuă de unde ai rămas',
        'last_opened'         => 'Ultima deschidere: :time',
        'continue'            => 'Continuă',
        'others'              => 'Celelalte companii ale tale',
        'search'              => 'Numele companiei sau codul fiscal',
        'current'             => 'Curentă',
        'wizard'              => 'Configurarea nu este finalizată',
        'wizard_unfinished'   => 'Configurarea companiei :company nu este finalizată. Te rugăm să ceri administratorului să o finalizeze.',
        'no_contact'          => 'Nu ești încă client al companiei :company. Te rugăm să contactezi compania.',
        'back'                => 'Înapoi la :company',
        'switch'              => 'Alege altă companie',
        'default'             => 'Implicită',
        'make_default'        => 'Setează ca implicită',
        'default_label'       => 'Deschide :company direct la conectare',
        'default_company'     => 'Compania implicită',
        'ask'                 => 'Întreabă-mă de fiecare dată',
        'default_description' => 'Compania implicită se deschide direct la conectare, fără această pagină.',
        'default_updated'     => ':company se va deschide direct la următoarea conectare.',
        'default_removed'     => 'La următoarea conectare vei fi întrebat ce companie dorești să deschizi.',
        'default_lost'        => 'Compania ta implicită nu mai este disponibilă. Te rugăm să alegi alta.',
    ],

    'login_redirect'        => 'Verificare finalizată! Ești redirecționat...',
    'failed'                => 'Datele de identificare nu pot fi confirmate.',
    'throttle'              => 'Prea multe încercări de intrare în cont. Poți încerca din nou peste :seconds secunde.',
    'disabled'              => 'Acest cont este dezactivat. Vă rugăm contactați administratorul de sistem.',

    'notification' => [
        'message_1'         => 'Primești acest Email pentru că a fost făcută o cerere de resetare a parolei pentru contul tău.',
        'message_2'         => 'Dacă nu ai cerut resetarea parolei, nu este necesară o acțiune suplimentară.',
        'button'            => 'Resetare Parolă',
    ],

    'email_changed' => [
        'subject'           => 'Adresa de e-mail a contului dvs. a fost schimbată',
        'message_1'         => 'Adresa de e-mail a contului dvs. a fost schimbată, deci nu vă mai puteți autentifica cu aceasta.',
        'message_2'         => 'Dacă nu ați făcut dvs. această modificare, contactați imediat administratorul.',
    ],

    'invitation' => [
        'message_1'         => 'Primești acest email deoarece ești invitat să te alături în Akaunting.',
        'message_2'         => 'Dacă nu dorești să te alături, nu este necesară nicio acțiune suplimentară.',
        'button'            => 'Să începem',
    ],

    'information' => [
        'invoice'           => 'Creează facturi ușor',
        'reports'           => 'Obține rapoarte detaliate',
        'expense'           => 'Urmărește orice cheltuială',
        'customize'         => 'Personalizează-ți Akaunting',
    ],

    'roles' => [
        'admin' => [
            'name'          => 'Administrator',
            'description'   => 'Aceștia au acces deplin la Akaunting-ul tău, inclusiv la clienți, facturi, rapoarte, setări și aplicații.',
        ],
        'manager' => [
            'name'          => 'Manager',
            'description'   => 'Obțin acces deplin la Akauntingul tău, dar nu pot gestiona utilizatorii și aplicațiile.',
        ],
        'customer' => [
            'name'          => 'Client',
            'description'   => 'Ei pot accesa Portalul Clientului și își pot plăti facturile online prin metodele de plată pe care le-ai configurat.',
        ],
        'accountant' => [
            'name'          => 'Contabil',
            'description'   => 'Aceștia pot accesa facturi, tranzacții, rapoarte și pot crea înregistrări în jurnal.',
        ],
        'employee' => [
            'name'          => 'Angajat',
            'description'   => 'Aceștia pot crea declarații de cheltuieli și pot urmări timpul pentru proiectele alocate, dar își pot vedea doar propriile informații.',
        ],
    ],

];
