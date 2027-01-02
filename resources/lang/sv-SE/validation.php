<?php

return [

    'accepted'              => ':attribute måste accepteras.',
    'accepted_if'           => ':attribute måste accepteras när :other är :value.',
    'active_url'            => ':attribute är inte en giltig webbadress.',
    'after'                 => ':attribute måste vara ett datum efter :date.',
    'after_or_equal'        => ':attribute måste vara ett datum senare eller samma dag som :date.',
    'alpha'                 => ':attribute får endast innehålla bokstäver.',
    'alpha_dash'            => ':attribute får endast innehålla bokstäver, siffror, bindestreck och understreck.',
    'alpha_num'             => ':attribute får endast innehålla bokstäver och siffror.',
    'array'                 => ':attribute måste vara en array.',
    'before'                => ':attribute måste vara ett datum före :date.',
    'before_or_equal'       => ':attribute måste vara ett datum före eller samma dag som :date.',

    'between' => [
        'array'             => ':attribute måste innehålla mellan :min och :max objekt.',
        'file'              => ':attribute måste vara mellan :min och :max kilobyte.',
        'numeric'           => ':attribute måste vara ett tal mellan :min och :max.',
        'string'            => ':attribute måste innehålla mellan :min och :max tecken.',
    ],

    'boolean'               => ':attribute måste vara sant eller falskt.',
    'confirmed'             => 'Bekräftelsen av :attribute stämmer inte överens.',
    'current_password'      => 'Felaktigt lösenord.',
    'date'                  => ':attribute är inte ett giltigt datum.',
    'date_equals'           => ':attribute måste vara ett datum som motsvarar :date.',
    'date_format'           => ':attribute matchar inte formatet :format.',
    'declined'              => ':attribute måste avvisas.',
    'declined_if'           => ':attribute måste avvisas när :other är :value.',
    'different'             => ':attribute och :other måste vara olika.',
    'digits'                => ':attribute måste bestå av :digits siffror.',
    'digits_between'        => ':attribute måste bestå av mellan :min och :max siffror.',
    'dimensions'            => ':attribute har felaktiga bilddimensioner.',
    'distinct'              => ':attribute innehåller fler än en repetition av samma element.',
    'doesnt_start_with'     => ':attribute får inte börja med något av följande: :values.',
    'double'                => ':attribute måste vara ett giltigt decimaltal.',
    'email'                 => ':attribute måste vara en giltig e-postadress.',
    'ends_with'             => ':attribute måste avslutas med något av följande: :values.',
    'enum'                  => 'Det valda :attribute är ogiltigt.',
    'exists'                => ':attribute är ogiltigt.',
    'file'                  => ':attribute måste vara en fil.',
    'filled'                => 'Fältet :attribute måste ha ett värde.',

    'gt' => [
        'array'             => ':attribute måste ha mer än :value objekt.',
        'file'              => ':attribute måste vara större än :value kilobyte.',
        'numeric'           => ':attribute måste vara större än :value.',
        'string'            => ':attribute måste vara större än :value tecken.',
    ],

    'gte' => [
        'array'             => ':attribute måste ha :value objekt eller mer.',
        'file'              => ':attribute måste vara större än eller lika med :value kilobyte.',
        'numeric'           => ':attribute måste vara större än eller lika med :value.',
        'string'            => ':attribute måste vara större än eller lika med :value tecken.',
    ],

    'image'                 => ':attribute måste vara en bild.',
    'in'                    => ':attribute är ogiltigt.',
    'in_array'              => ':attribute finns inte i :other.',
    'in_detailed'           => 'Värdet ”:value” för :attribute är ogiltigt. Förväntade något av: :values',
    'integer'               => ':attribute måste vara ett heltal.',
    'ip'                    => ':attribute måste vara en giltig IP-adress.',
    'ipv4'                  => ':attribute måste vara en giltig IPv4-adress.',
    'ipv6'                  => ':attribute måste vara en giltig IPv6-adress.',
    'json'                  => ':attribute måste vara en giltig JSON-sträng.',

    'lt' => [
        'array'             => ':attribute måste ha mindre än :value objekt.',
        'file'              => ':attribute måste vara mindre än :value kilobyte.',
        'numeric'           => ':attribute måste vara mindre än :value.',
        'string'            => ':attribute måste vara mindre än :value tecken.',
    ],

    'lte' => [
        'array'             => ':attribute får inte ha mer än :value objekt.',
        'file'              => ':attribute måste vara mindre än eller lika med :value kilobyte.',
        'numeric'           => ':attribute måste vara mindre än eller lika med :value.',
        'string'            => ':attribute måste vara mindre än eller lika med :value tecken.',
    ],

    'mac_address'           => ':attribute måste vara en giltig MAC-adress.',

    'max' => [
        'array'             => ':attribute får inte innehålla mer än :max objekt.',
        'file'              => ':attribute får max vara :max kilobyte stor.',
        'numeric'           => ':attribute får inte vara större än :max.',
        'string'            => ':attribute får max innehålla :max tecken.',
    ],

    'mimes'                 => ':attribute måste vara en fil av typen: :values.',
    'mimetypes'             => ':attribute måste vara en fil av typen: :values.',

    'min' => [
        'array'             => ':attribute måste innehålla minst :min objekt.',
        'file'              => ':attribute måste vara minst :min kilobyte stor.',
        'numeric'           => ':attribute måste vara minst :min.',
        'string'            => ':attribute måste innehålla minst :min tecken.',
    ],

    'multiple_of'           => ':attribute måste vara en multipel av :value.',
    'not_in'                => ':attribute är ogiltigt.',
    'not_regex'             => ':attribute format är ogiltigt.',
    'numeric'               => ':attribute måste vara ett tal.',

    'password' => [
        'letters'           => ':attribute måste innehålla minst en bokstav.',
        'mixed'             => ':attribute måste innehålla minst en stor och en liten bokstav.',
        'numbers'           => ':attribute måste innehålla minst en siffra.',
        'symbols'           => ':attribute måste innehålla minst en symbol.',
        'uncompromised'     => 'Det angivna :attribute har förekommit i en dataläcka. Välj ett annat :attribute.',
    ],

    'present'               => 'Fältet :attribute måste finnas med.',
    'prohibited'            => 'Fältet :attribute är förbjudet.',
    'prohibited_if'         => 'Fältet :attribute är förbjudet när :other är :value.',
    'prohibited_unless'     => 'Fältet :attribute är förbjudet om inte :other finns i :values.',
    'prohibits'             => 'Fältet :attribute förbjuder :other från att vara närvarande.',
    'regex'                 => 'Formatet för :attribute är ogiltigt.',
    'required'              => 'Fältet :attribute är obligatoriskt.',
    'required_array_keys'   => 'Fältet :attribute måste innehålla poster för: :values.',
    'required_if'           => ':attribute är obligatoriskt när :other är :value.',
    'required_unless'       => ':attribute är obligatoriskt när inte :other finns bland :values.',
    'required_with'         => ':attribute är obligatoriskt när :values är ifyllt.',
    'required_with_all'     => ':attribute är obligatoriskt när :values är ifyllt.',
    'required_without'      => ':attribute är obligatoriskt när :values ej är ifyllt.',
    'required_without_all'  => ':attribute är obligatoriskt när ingen av :values är ifyllt.',
    'same'                  => ':attribute och :other måste vara lika.',

    'size' => [
        'array'             => ':attribute måste innehålla :size objekt.',
        'file'              => ':attribute får endast vara :size kilobyte stor.',
        'numeric'           => ':attribute måste vara :size.',
        'string'            => ':attribute måste vara :size tecken.',
    ],

    'starts_with'           => ':attribute måste börja med något av följande: :values.',
    'string'                => ':attribute måste vara en sträng.',
    'timezone'              => ':attribute måste vara en giltig tidszon.',
    'unique'                => ':attribute används redan.',
    'uploaded'              => 'Det gick inte att ladda upp :attribute.',
    'url'                   => ':attribute måste vara en giltig webbadress.',
    'uuid'                  => ':attribute måste vara ett giltigt UUID.',

    'custom' => [
        'attribute-name' => [
            'rule-name'         => 'anpassat-meddelande',
        ],

        'invalid_currency'       => 'Valutakoden för :attribute är ogiltig.',
        'invalid_amount'         => 'Beloppet :attribute är ogiltigt.',
        'invalid_quantity'       => ':attribute är inte ett giltigt matematiskt uttryck.',
        'invalid_extension'      => 'Filändelsen är ogiltig.',
        'invalid_dimension'      => ':attribute dimensioner får max vara :width x :height px.',
        'invalid_colour'         => 'Färgen för :attribute är ogiltig.',
        'invalid_payment_method' => 'Betalningsmetoden är ogiltig.',
    ],

    'attributes' => [],

];
