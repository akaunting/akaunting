<?php

return [

    'profile'               => 'Profil',
    'logout'                => 'Logg ut',
    'login'                 => 'Logg inn',
    'login_to'              => 'Logg inn for å starte din økt',
    'remember_me'           => 'Husk meg',
    'forgot_password'       => 'Jeg har glemt mitt passord',
    'reset_password'        => 'Tilbakestill passord',
    'enter_email'           => 'Skriv inn din e-postadresse.',
    'current_email'         => 'Gjeldende e-post',
    'reset'                 => 'Tilbakestill',
    'never'                 => 'aldri',
    'landing_page'          => 'Landingsside',

    'password' => [
        'current'           => 'Passord',
        'current_confirm'   => 'Passordbekreftelse',
        'new'               => 'Nytt passord',
        'new_confirm'       => 'Passordbekreftelse',
    ],

    'error' => [
        'self_delete'       => 'Feil: Du kan ikke slette deg selv.',
        'self_disable'      => 'Feil: Du kan ikke deaktivere deg selv!',
        'no_company'        => 'Feil: Ingen foretak knyttet til din konto. Vennligst kontakt systemadministrator.',
    ],

    'companies' => [
        'title'               => 'Hvilket foretak vil du fortsette med?',
        'continue_title'      => 'Fortsett der du slapp',
        'last_opened'         => 'Sist åpnet: :time',
        'continue'            => 'Fortsett',
        'others'              => 'Dine andre foretak',
        'search'              => 'Foretakets navn eller organisasjonsnummer',
        'current'             => 'Gjeldende',
        'wizard'              => 'Oppsett ikke fullført',
        'wizard_unfinished'   => 'Oppsettet av :company er ikke fullført. Vennligst be administratoren din om å fullføre det.',
        'no_contact'          => 'Du er ikke kunde hos :company ennå. Vennligst kontakt foretaket.',
        'back'                => 'Tilbake til :company',
        'switch'              => 'Velg et annet foretak',
        'default'             => 'Standard',
        'make_default'        => 'Gjør til standard',
        'default_label'       => 'Åpne :company direkte når jeg logger inn',
        'default_company'     => 'Standardforetak',
        'ask'                 => 'Spør meg hver gang',
        'default_description' => 'Standardforetaket åpnes direkte når du logger inn, uten denne siden.',
        'default_updated'     => ':company åpnes direkte neste gang du logger inn.',
        'default_removed'     => 'Neste gang du logger inn, blir du spurt om hvilket foretak som skal åpnes.',
        'default_lost'        => 'Standardforetaket ditt er ikke lenger tilgjengelig. Vennligst velg et annet.',
    ],

    'failed'                => 'Disse opplysningene samsvarer ikke med våre oppføringer.',
    'throttle'              => 'For mange innloggingsforsøk. Forsøk igjen om :seconds sekunder.',
    'disabled'              => 'Denne kontoen er deaktivert. Kontakt systemadministrator.',

    'notification' => [
        'message_1'     => 'Du mottar denne e-posten fordi vi mottok en forespørsel om pasordnullstilling for din konto.',
        'message_2'     => 'Hvis du ikke ba om å nullstille passord trenger du ikke foreta deg noe mer.',
        'button'        => 'Nullstill passord',
    ],

    'email_changed' => [
        'subject'           => 'E-postadressen til kontoen din er endret',
        'message_1'         => 'E-postadressen til kontoen din er endret, så du kan ikke lenger logge inn med denne adressen.',
        'message_2'         => 'Hvis du ikke har gjort denne endringen, må du kontakte administratoren din umiddelbart.',
    ],

];
