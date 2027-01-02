<?php

return [

    'next'                  => 'Nästa',
    'refresh'               => 'Uppdatera',

    'steps' => [
        'requirements'      => 'Be ditt webbhotell att åtgärda felen!',
        'language'          => 'Steg 1/3: Språkval',
        'database'          => 'Steg 2/3: Databasinställningar',
        'settings'          => 'Steg 3/3: Företags- och administratörsuppgifter',
    ],

    'language' => [
        'select'            => 'Välj språk',
    ],

    'requirements' => [
        'enabled'           => ':feature måste vara aktiverad!',
        'disabled'          => ':feature måste inaktiveras!',
        'extension'         => 'Tillägget :extension måste vara installerat och inläst!',
        'directory'         => 'Katalogen :directory måste vara skrivbar!',
        'executable'        => 'Den körbara PHP CLI-filen är inte angiven/fungerar inte eller har en version lägre än :php_version! Be ditt webbhotell att ställa in miljövariabeln PHP_BINARY eller PHP_PATH korrekt.',
        'npm'               => '<b>JavaScript-filer saknas!</b> <br><br><span>Du bör köra kommandona <em class="underline">npm install</em> och <em class="underline">npm run dev</em>.</span>',
    ],

    'database' => [
        'hostname'          => 'Värdnamn',
        'username'          => 'Användarnamn',
        'password'          => 'Lösenord',
        'name'              => 'Databas',
    ],

    'settings' => [
        'company_name'      => 'Företagets namn',
        'company_email'     => 'Företagets e-post',
        'admin_email'       => 'Administratörens e-postadress',
        'admin_password'    => 'Administratörens lösenord',
    ],

    'error' => [
        'php_version'       => 'Fel: Be ditt webbhotell att använda PHP :php_version eller högre för både HTTP och CLI.',
        'connection'        => 'Fel: Kunde inte ansluta till databasen! Kontrollera att uppgifterna stämmer.',
    ],

    'update' => [
        'core'              => 'En ny version av Akaunting finns tillgänglig! Uppdatera <a href=":url">din installation.</a>',
        'module'            => 'En ny version av :module finns tillgänglig! Uppdatera <a href=":url">din installation.</a>',
    ],

];
