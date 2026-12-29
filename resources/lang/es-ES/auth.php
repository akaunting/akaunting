<?php

return [

    'auth'                  => 'Autenticación',
    'profile'               => 'Perfil',
    'logout'                => 'Salir',
    'login'                 => 'Iniciar sesión',
    'forgot'                => 'Olvidado',
    'login_to'              => 'Inicie sesión para comenzar su sesión',
    'remember_me'           => 'Recordarme',
    'forgot_password'       => 'Olvidé mi contraseña',
    'reset_password'        => 'Restablecer contraseña',
    'change_password'       => 'Cambiar contraseña',
    'enter_email'           => 'Introduzca su dirección de correo electrónico',
    'current_email'         => 'Correo electrónico actual',
    'reset'                 => 'Restablecer',
    'never'                 => 'nunca',
    'landing_page'          => 'Página de inicio',
    'personal_information'  => 'Información personal',
    'register_user'         => 'Registrar usuario',
    'register'              => 'Registrar',

    'form_description' => [
        'personal'          => 'El enlace de invitación se enviará al nuevo usuario, así que asegúrese de que la dirección de correo electrónico es correcta. Podrán introducir su contraseña.',
        'assign'            => 'El usuario tendrá acceso a las empresas seleccionadas. Puede restringir los permisos desde la página de <a href=":url" class="border-b border-black">roles</a>.',
        'preferences'       => 'Seleccione el idioma predeterminado del usuario. También puede establecer la página de inicio que se mostrará cuando inicie sesión.',
    ],

    'password' => [
        'pass'              => 'Contraseña',
        'pass_confirm'      => 'Confirmación de contraseña',
        'current'           => 'Contraseña actual',
        'current_confirm'   => 'Confirmación de la contraseña actual',
        'new'               => 'Nueva contraseña',
        'new_confirm'       => 'Confirmación de la contraseña nueva',
    ],

    'error' => [
        'self_delete'       => 'Error: no puede eliminar su propia cuenta.',
        'self_disable'      => 'Error: no puede deshabilitar su propia cuenta.',
        'unassigned'        => 'Error: no se puede desasignar la empresa. La empresa :company debe tener al menos un usuario asignado.',
        'no_company'        => 'Error: no hay ninguna empresa asignada a su cuenta. Póngase en contacto con el administrador del sistema.',
    ],

    'companies' => [
        'title'               => '¿Con qué empresa desea continuar?',
        'continue_title'      => 'Continúe donde lo dejó',
        'last_opened'         => 'Última apertura: :time',
        'continue'            => 'Continuar',
        'others'              => 'Sus otras empresas',
        'search'              => 'Nombre de la empresa o número fiscal',
        'current'             => 'Actual',
        'wizard'              => 'Configuración sin terminar',
        'wizard_unfinished'   => 'La configuración de :company no está terminada. Pida a su administrador que la complete.',
        'no_contact'          => 'Todavía no es cliente de :company. Póngase en contacto con la empresa.',
        'back'                => 'Volver a :company',
        'switch'              => 'Elegir otra empresa',
        'default'             => 'Predeterminada',
        'make_default'        => 'Establecer como predeterminada',
        'default_label'       => 'Abrir :company directamente al iniciar sesión',
        'default_company'     => 'Empresa predeterminada',
        'ask'                 => 'Preguntar siempre',
        'default_description' => 'La empresa predeterminada se abre directamente al iniciar sesión, sin esta página.',
        'default_updated'     => ':company se abrirá directamente la próxima vez que inicie sesión.',
        'default_removed'     => 'La próxima vez que inicie sesión se le preguntará qué empresa desea abrir.',
        'default_lost'        => 'Su empresa predeterminada ya no está disponible. Elija otra.',
    ],

    'login_redirect'        => 'Verificación completada. Se le está redirigiendo...',
    'failed'                => 'Estas credenciales no coinciden con nuestros registros.',
    'throttle'              => 'Demasiados intentos de inicio de sesión. Inténtelo de nuevo dentro de :seconds segundos.',
    'disabled'              => 'Esta cuenta está deshabilitada. Póngase en contacto con el administrador del sistema.',

    'notification' => [
        'message_1'         => 'Ha recibido este correo porque hemos recibido una solicitud de restablecimiento de contraseña para su cuenta.',
        'message_2'         => 'Si no solicitó un restablecimiento de contraseña, no es necesaria ninguna acción de su parte.',
        'button'            => 'Restablecer contraseña',
    ],

    'email_changed' => [
        'subject'           => 'Se ha cambiado la dirección de correo de su cuenta',
        'message_1'         => 'Se ha cambiado la dirección de correo de su cuenta, por lo que ya no puede iniciar sesión con esta.',
        'message_2'         => 'Si no ha realizado este cambio, póngase en contacto con su administrador de inmediato.',
    ],

    'invitation' => [
        'message_1'         => 'Ha recibido este correo electrónico porque se le ha invitado a unirse a Akaunting.',
        'message_2'         => 'Si no desea unirse, no se requiere ninguna acción adicional.',
        'button'            => 'Comenzar',
    ],

    'information' => [
        'invoice'           => 'Cree facturas fácilmente',
        'reports'           => 'Obtenga informes detallados',
        'expense'           => 'Controle todos sus gastos',
        'customize'         => 'Personalice su Akaunting',
    ],

    'roles' => [
        'admin' => [
            'name'          => 'Administrador',
            'description'   => 'Tienen acceso completo a Akaunting, incluidos clientes, facturas, informes, configuración y aplicaciones.',
        ],
        'manager' => [
            'name'          => 'Gestor',
            'description'   => 'Tienen acceso completo a Akaunting, pero no pueden gestionar usuarios ni aplicaciones.',
        ],
        'customer' => [
            'name'          => 'Cliente',
            'description'   => 'Pueden acceder al portal del cliente y pagar sus facturas en línea mediante los métodos de pago configurados.',
        ],
        'accountant' => [
            'name'          => 'Contable',
            'description'   => 'Pueden acceder a facturas, transacciones e informes, y crear asientos contables.',
        ],
        'employee' => [
            'name'          => 'Empleado',
            'description'   => 'Pueden crear notas de gasto y registrar el tiempo de los proyectos asignados, pero solo pueden consultar su propia información.',
        ],
    ],

];
