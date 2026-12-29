<?php

return [

    'auth'                  => 'Uwierzytelnianie',
    'profile'               => 'Profil',
    'logout'                => 'Wyloguj',
    'login'                 => 'Zaloguj',
    'forgot'                => 'Nie pamiętam',
    'login_to'              => 'Zaloguj się, aby rozpocząć sesję',
    'remember_me'           => 'Zapamiętaj mnie',
    'forgot_password'       => 'Nie pamiętam hasła',
    'reset_password'        => 'Resetuj hasło',
    'change_password'       => 'Zmień hasło',
    'enter_email'           => 'Wpisz swój adres e-mail',
    'current_email'         => 'Bieżący e-mail',
    'reset'                 => 'Resetuj',
    'never'                 => 'nigdy',
    'landing_page'          => 'Strona startowa',
    'personal_information'  => 'Dane osobowe',
    'register_user'         => 'Zarejestruj użytkownika',
    'register'              => 'Zarejestruj',

    'form_description' => [
        'personal'          => 'Link zaproszenia zostanie wysłany do nowego użytkownika, upewnij się, że adres e-mail jest poprawny. Użytkownik będzie mógł wprowadzić swoje hasło.',
        'assign'            => 'Użytkownik będzie miał dostęp do wybranych firm. Możesz ograniczyć uprawnienia na stronie <a href=":url" class="border-b border-black">ról</a>.',
        'preferences'       => 'Wybierz domyślny język użytkownika. Możesz również ustawić stronę startową po zalogowaniu użytkownika.',
    ],

    'password' => [
        'pass'              => 'Hasło',
        'pass_confirm'      => 'Potwierdzenie hasła',
        'current'           => 'Bieżące hasło',
        'current_confirm'   => 'Potwierdzenie bieżącego hasła',
        'new'               => 'Nowe hasło',
        'new_confirm'       => 'Potwierdzenie nowego hasła',
    ],

    'error' => [
        'self_delete'       => 'Błąd: Nie możesz usunąć samego siebie!',
        'self_disable'      => 'Błąd: Nie możesz wyłączyć samego siebie!',
        'unassigned'        => 'Błąd: Nie można cofnąć przypisania firmy! Firma :company musi mieć przypisanego co najmniej jednego użytkownika.',
        'no_company'        => 'Błąd: Brak firmy przypisanej do Twojego konta. Skontaktuj się z administratorem systemu.',
    ],

    'companies' => [
        'title'               => 'Z którą firmą chcesz kontynuować?',
        'continue_title'      => 'Kontynuuj od miejsca, w którym skończyłeś',
        'last_opened'         => 'Ostatnio otwarta: :time',
        'continue'            => 'Kontynuuj',
        'others'              => 'Twoje pozostałe firmy',
        'search'              => 'Nazwa firmy lub numer NIP',
        'current'             => 'Bieżąca',
        'wizard'              => 'Konfiguracja nieukończona',
        'wizard_unfinished'   => 'Konfiguracja firmy :company nie została ukończona. Poproś administratora o jej ukończenie.',
        'no_contact'          => 'Nie jesteś jeszcze klientem firmy :company. Skontaktuj się z firmą.',
        'back'                => 'Wróć do: :company',
        'switch'              => 'Wybierz inną firmę',
        'default'             => 'Domyślna',
        'make_default'        => 'Ustaw jako domyślną',
        'default_label'       => 'Otwieraj :company bezpośrednio po zalogowaniu',
        'default_company'     => 'Domyślna firma',
        'ask'                 => 'Pytaj za każdym razem',
        'default_description' => 'Domyślna firma otwiera się bezpośrednio po zalogowaniu, bez tej strony.',
        'default_updated'     => 'Przy następnym logowaniu :company otworzy się bezpośrednio.',
        'default_removed'     => 'Przy następnym logowaniu zapytamy, którą firmę otworzyć.',
        'default_lost'        => 'Twoja domyślna firma nie jest już dostępna. Wybierz inną.',
    ],

    'login_redirect'        => 'Weryfikacja zakończona! Następuje przekierowanie...',
    'failed'                => 'Te dane uwierzytelniające nie pasują do naszych rekordów.',
    'throttle'              => 'Zbyt wiele prób logowania. Spróbuj ponownie za :seconds sekund.',
    'disabled'              => 'To konto jest wyłączone. Skontaktuj się z administratorem systemu.',

    'notification' => [
        'message_1'         => 'Otrzymujesz tę wiadomość, ponieważ otrzymaliśmy prośbę o zresetowanie hasła do Twojego konta.',
        'message_2'         => 'Jeśli nie prosiłeś o reset hasła, nie są wymagane żadne dalsze działania.',
        'button'            => 'Resetuj hasło',
    ],

    'email_changed' => [
        'subject'           => 'Adres e-mail Twojego konta został zmieniony',
        'message_1'         => 'Adres e-mail Twojego konta został zmieniony, więc nie możesz już logować się tym adresem.',
        'message_2'         => 'Jeśli to nie Ty dokonałeś tej zmiany, natychmiast skontaktuj się z administratorem.',
    ],

    'invitation' => [
        'message_1'         => 'Otrzymujesz tę wiadomość, ponieważ zostałeś zaproszony do dołączenia do Akaunting.',
        'message_2'         => 'Jeśli nie chcesz dołączyć, nie są wymagane żadne dalsze działania.',
        'button'            => 'Rozpocznij',
    ],

    'information' => [
        'invoice'           => 'Twórz faktury łatwo',
        'reports'           => 'Uzyskaj szczegółowe raporty',
        'expense'           => 'Śledź wszelkie wydatki',
        'customize'         => 'Dostosuj swój Akaunting',
    ],

    'roles' => [
        'admin' => [
            'name'          => 'Administrator',
            'description'   => 'Ma pełny dostęp do Twojego Akaunting, w tym klientów, faktur, raportów, ustawień i aplikacji.',
        ],
        'manager' => [
            'name'          => 'Menedżer',
            'description'   => 'Ma pełny dostęp do Twojego Akaunting, ale nie może zarządzać użytkownikami i aplikacjami.',
        ],
        'customer' => [
            'name'          => 'Klient',
            'description'   => 'Ma dostęp do Portalu Klienta i może opłacać faktury online za pomocą metod płatności, które ustawiłeś.',
        ],
        'accountant' => [
            'name'          => 'Księgowy',
            'description'   => 'Ma dostęp do faktur, transakcji, raportów i może tworzyć zapisy dziennika.',
        ],
        'employee' => [
            'name'          => 'Pracownik',
            'description'   => 'Może tworzyć wnioski o zwrot wydatków i śledzić czas przypisanych projektów, ale widzi tylko swoje informacje.',
        ],
    ],

];
