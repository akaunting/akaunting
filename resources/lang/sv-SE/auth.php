<?php

return [

    'auth'                  => 'Autentisering',
    'profile'               => 'Profil',
    'logout'                => 'Logga ut',
    'login'                 => 'Logga in',
    'forgot'                => 'Glömt',
    'login_to'              => 'Logga in för att starta din session',
    'remember_me'           => 'Kom ihåg mig',
    'forgot_password'       => 'Jag har glömt mitt lösenord',
    'reset_password'        => 'Återställ lösenord',
    'change_password'       => 'Byt lösenord',
    'enter_email'           => 'Ange din e-postadress',
    'current_email'         => 'Nuvarande e-postadress',
    'reset'                 => 'Återställ',
    'never'                 => 'aldrig',
    'landing_page'          => 'Landningssida',
    'personal_information'  => 'Personuppgifter',
    'register_user'         => 'Registrera användare',
    'register'              => 'Registrera',

    'form_description' => [
        'personal'          => 'Inbjudningslänken kommer att skickas till den nya användaren, så se till att e-postadressen är korrekt. De kommer att kunna välja sitt lösenord.',
        'assign'            => 'Användaren kommer att ha tillgång till de valda företagen. Du kan begränsa behörigheterna från sidan med <a href=":url" class="border-b border-black">roller</a>.',
        'preferences'       => 'Välj standardspråk för användaren. Du kan också ställa in landningssidan användaren ser efter inloggning.',
    ],

    'password' => [
        'pass'              => 'Lösenord',
        'pass_confirm'      => 'Bekräfta lösenord',
        'current'           => 'Nuvarande lösenord',
        'current_confirm'   => 'Bekräfta nuvarande lösenord',
        'new'               => 'Nytt lösenord',
        'new_confirm'       => 'Bekräfta nytt lösenord',
    ],

    'error' => [
        'self_delete'       => 'Fel: Kan inte ta bort dig själv!',
        'self_disable'      => 'Fel: Du kan inte inaktivera dig själv!',
        'unassigned'        => 'Fel: Kan inte ta bort företagstilldelningen! Företaget :company måste vara tilldelat minst en användare.',
        'no_company'        => 'Fel: Inget företag är tilldelat ditt konto. Kontakta systemadministratören.',
    ],

    'login_redirect'        => 'Verifiering klar! Du blir nu omdirigerad...',
    'failed'                => 'Dessa uppgifter stämmer inte överens med vårt register.',
    'throttle'              => 'För många inloggningsförsök. Försök igen om :seconds sekunder.',
    'disabled'              => 'Detta konto är inaktiverat. Kontakta systemadministratören.',

    'notification' => [
        'message_1'         => 'Du får det här e-postmeddelandet eftersom vi har tagit emot en begäran om att återställa lösenordet för ditt konto.',
        'message_2'         => 'Om du inte har begärt en lösenordsåterställning krävs ingen ytterligare åtgärd.',
        'button'            => 'Återställ lösenordet',
    ],

    'invitation' => [
        'message_1'         => 'Du får detta e-postmeddelande eftersom du är inbjuden att gå med i Akaunting.',
        'message_2'         => 'Om du inte vill gå med krävs inga ytterligare åtgärder.',
        'button'            => 'Kom igång',
    ],

    'information' => [
        'invoice'           => 'Skapa fakturor enkelt',
        'reports'           => 'Få detaljerade redovisningsrapporter',
        'expense'           => 'Spåra alla kostnader och utgifter',
        'customize'         => 'Anpassa Akaunting',
    ],

    'roles' => [
        'admin' => [
            'name'              => 'Administratör',
            'description'       => 'Får full åtkomst till Akaunting, inklusive kunder, fakturor, rapporter, inställningar och appar.',
        ],

        'manager' => [
            'name'              => 'Ansvarig',
            'description'       => 'Får full åtkomst till Akaunting, men kan inte hantera användare och appar.',
        ],

        'customer' => [
            'name'              => 'Kund',
            'description'       => 'Kan logga in i kundportalen och betala sina fakturor online med de betalningsmetoder du har konfigurerat.',
        ],

        'accountant' => [
            'name'              => 'Redovisningskonsult',
            'description'       => 'Kan komma åt fakturor, transaktioner och rapporter samt skapa verifikationer.',
        ],

        'employee' => [
            'name'              => 'Anställd',
            'description'       => 'De kan skapa utlägg och rapportera tid för tilldelade projekt, men kan bara se sin egen information.',
        ],
    ],

];
