<?php

return [

    'profile'               => 'Perfil',
    'logout'                => 'Cerrar sesión',
    'login'                 => 'Ingresar',
    'login_to'              => 'Inicia sesión para empezar',
    'remember_me'           => 'Recordarme',
    'forgot_password'       => 'Olvidé mi contraseña',
    'reset_password'        => 'Restablecer contraseña',
    'enter_email'           => 'Introduce tu dirección de correo',
    'current_email'         => 'Correo electrónico actual',
    'reset'                 => 'Restablecer',
    'never'                 => 'nunca',
    'landing_page'          => 'Página de destino',

    'password' => [
        'current'           => 'Contraseña',
        'current_confirm'   => 'Confirmar contraseña',
        'new'               => 'Nueva contraseña',
        'new_confirm'       => 'Confirmar contraseña',
    ],

    'error' => [
        'self_delete'       => 'Error: No puede eliminarse usted mismo!',
        'self_disable'      => 'Error: ¡No puedes desactivarte a ti mismo!',
        'no_company'        => 'Error: Ninguna empresa asignada a su cuenta. Por favor, póngase en contacto con el administrador del sistema.',
    ],

    'companies' => [
        'title'               => '¿Con qué empresa desea continuar?',
        'continue_title'      => 'Continúe donde lo dejó',
        'last_opened'         => 'Última apertura: :time',
        'continue'            => 'Continuar',
        'others'              => 'Sus otras empresas',
        'search'              => 'Nombre de la empresa o número de impuesto',
        'current'             => 'Actual',
        'wizard'              => 'Configuración sin terminar',
        'wizard_unfinished'   => 'La configuración de :company no está terminada. Por favor, pida a su administrador que la complete.',
        'no_contact'          => 'Usted todavía no es cliente de :company. Por favor, póngase en contacto con la empresa.',
        'back'                => 'Volver a :company',
        'switch'              => 'Elegir otra empresa',
        'default'             => 'Por defecto',
        'make_default'        => 'Usar por defecto',
        'default_label'       => 'Abrir :company directamente al iniciar sesión',
        'default_company'     => 'Empresa por defecto',
        'ask'                 => 'Preguntar siempre',
        'default_description' => 'La empresa por defecto se abre directamente al iniciar sesión, sin esta página.',
        'default_updated'     => ':company se abrirá directamente la próxima vez que inicie sesión.',
        'default_removed'     => 'La próxima vez que inicie sesión se le preguntará qué empresa desea abrir.',
        'default_lost'        => 'Su empresa por defecto ya no está disponible. Por favor, elija otra.',
    ],

    'failed'                => 'Estas credenciales no coinciden con nuestros registros.',
    'throttle'              => 'Demasiados intentos fallidos de inicio de sesión. Por favor vuelva a intentarlo después de %s segundos.',
    'disabled'              => 'Esta cuenta está inhabilitada. Por favor, póngase en contacto con el administrador del sistema.',

    'notification' => [
        'message_1'     => 'Ha recibido este correo porque hemos recibido una solicitud de recuperación de contraseña para su cuenta.',
        'message_2'     => 'Si no solicitó un restablecimiento de contraseña, no es necesaria ninguna acción de su parte.',
        'button'        => 'Restablecer contraseña',
    ],

    'email_changed' => [
        'subject'           => 'Se cambió la dirección de correo de su cuenta',
        'message_1'         => 'Se cambió la dirección de correo de su cuenta, por lo que ya no puede iniciar sesión con esta.',
        'message_2'         => 'Si usted no hizo este cambio, comuníquese con su administrador de inmediato.',
    ],

];
