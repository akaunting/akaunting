<?php

return [

    'auth'                  => 'Autenticación',
    'profile'               => 'Perfil',
    'logout'                => 'Salir',
    'login'                 => 'Ingresar',
    'forgot'                => 'Olvidar',
    'login_to'              => 'Inicia sesión para empezar',
    'remember_me'           => 'Recordarme',
    'forgot_password'       => 'Olvidé mi contraseña',
    'reset_password'        => 'Restablecer contraseña',
    'change_password'       => 'Cambiar contraseña',
    'enter_email'           => 'Introduce tu dirección de correo',
    'current_email'         => 'Correo electrónico actual',
    'reset'                 => 'Restablecer',
    'never'                 => 'Nunca',
    'landing_page'          => 'página de destino',
    'personal_information'  => 'Información personal',
    'register_user'         => 'Registrar usuario',
    'register'              => 'Registrar',

    'form_description' => [
        'personal'          => 'El enlace de invitación se enviará al nuevo usuario, así que asegúrese de que la dirección de correo electrónico es correcta. Podrán introducir su contraseña.',
        'assign'            => 'El usuario tendrá acceso a las empresas seleccionadas. Puede restringir los permisos usando <a href=":url" class="border-b border-black">roles</a>.',
        'preferences'       => 'Seleccione el idioma por defecto del usuario. También puede establecer la página de destino después de que el usuario inicie sesión.',
    ],

    'password' => [
        'pass'              => 'Contraseña',
        'pass_confirm'      => 'Confirmación de contraseña',
        'current'           => 'Contraseña',
        'current_confirm'   => 'Confirmar contraseña',
        'new'               => 'Nueva contraseña',
        'new_confirm'       => 'Confirmar contraseña',
    ],

    'error' => [
        'self_delete'       => 'Error: Cuenta actual!',
        'self_disable'      => 'error: deshabilitado',
        'unassigned'        => 'Error: Can not unassigned company! The :company company must be assigned at least one user.',
        'no_company'        => 'Error: No hay compañías asignadas a su cuenta. Por favor contacte al administrador del sistema.',
    ],

    'companies' => [
        'title'               => '¿Con qué compañía desea continuar?',
        'continue_title'      => 'Continúe donde lo dejó',
        'last_opened'         => 'Última apertura: :time',
        'continue'            => 'Continuar',
        'others'              => 'Sus otras compañías',
        'search'              => 'Nombre de la compañía o número de impuesto',
        'current'             => 'Actual',
        'wizard'              => 'Configuración sin terminar',
        'wizard_unfinished'   => 'La configuración de :company no está terminada. Por favor, pida a su administrador que la complete.',
        'no_contact'          => 'Usted todavía no es cliente de :company. Por favor, póngase en contacto con la compañía.',
        'back'                => 'Volver a :company',
        'switch'              => 'Elegir otra compañía',
        'default'             => 'Predeterminada',
        'make_default'        => 'Establecer como predeterminada',
        'default_label'       => 'Abrir :company directamente al iniciar sesión',
        'default_company'     => 'Compañía predeterminada',
        'ask'                 => 'Preguntar siempre',
        'default_description' => 'La compañía predeterminada se abre directamente al iniciar sesión, sin esta página.',
        'default_updated'     => ':company se abrirá directamente la próxima vez que inicie sesión.',
        'default_removed'     => 'La próxima vez que inicie sesión se le preguntará qué compañía desea abrir.',
        'default_lost'        => 'Su compañía predeterminada ya no está disponible. Por favor, elija otra.',
    ],

    'login_redirect'        => '¡Verificación realizada! Estás siendo redirigido...',
    'failed'                => 'Las credenciales no coinciden con nuestro registro.',
    'throttle'              => 'Demasiados intentos fallidos. Por favor intente nuevamente después: segundos segundos.',
    'disabled'              => 'Esta cuenta está inhabilitada. Por favor, póngase en contacto con el administrador del sistema.',

    'notification' => [
        'message_1'         => 'Usted ha solicitado el restablecimiento de su contraseña.',
        'message_2'         => 'Si usted no ha realizado esta solicitud, puede ignorar este mensaje.',
        'button'            => 'Restablecer Contraseña',
    ],

    'email_changed' => [
        'subject'           => 'Se cambió la dirección de correo de su cuenta',
        'message_1'         => 'Se cambió la dirección de correo de su cuenta, por lo que ya no puede iniciar sesión con esta.',
        'message_2'         => 'Si usted no hizo este cambio, comuníquese con su administrador de inmediato.',
    ],

    'invitation' => [
        'message_1'         => 'Estás recibiendo este correo electrónico porque estás invitado a unirte a Akaunting.',
        'message_2'         => 'Si no desea unirse, no se requiere ninguna acción adicional.',
        'button'            => 'Comenzar',
    ],

    'information' => [
        'invoice'           => 'Crea facturas fácilmente',
        'reports'           => 'Obtén reportes detallados',
        'expense'           => 'Rastrea cualquier gasto',
        'customize'         => 'Personaliza tu Akaunting',
    ],

    'roles' => [
        'admin' => [
            'name'          => 'Administrador',
            'description'   => 'Obtendrán acceso total a Akaunting incluyendo clientes, facturas, informes, ajustes y aplicaciones.',
        ],
        'manager' => [
            'name'          => 'Gerente',
            'description'   => 'Obtendrán acceso total a tu Akaunting, pero no pueden administrar usuarios y aplicaciones.',
        ],
        'customer' => [
            'name'          => 'Cliente',
            'description'   => 'Pueden acceder al Portal del Cliente y pagar sus facturas en línea a través de los métodos de pago que usted haya establecido.',
        ],
        'accountant' => [
            'name'          => 'Contador',
            'description'   => 'Pueden acceder a facturas, transacciones, informes y crear entradas en el registro.',
        ],
        'employee' => [
            'name'          => 'Empleado',
            'description'   => 'Pueden crear reclamaciones de gastos y rastrear el tiempo para los proyectos asignados, pero sólo pueden ver su propia información.',
        ],
    ],

];
