<?php

return [

    'profile'               => 'Perfil',
    'logout'                => 'Sair',
    'login'                 => 'Entrar',
    'login_to'              => 'Entre para iniciar sessão',
    'remember_me'           => 'Lembrar-me',
    'forgot_password'       => 'Esqueci-me da palavra-passe',
    'reset_password'        => 'Redefinir palavra-passe',
    'enter_email'           => 'Insira o seu e-mail',
    'current_email'         => 'E-mail atual',
    'reset'                 => 'Redefinir',
    'never'                 => 'nunca',
    'landing_page'          => 'Página de Entrada',

    'password' => [
        'current'           => 'Palavra-passe',
        'current_confirm'   => 'Confirmação da Palavra-passe',
        'new'               => 'Nova Palavra-passe',
        'new_confirm'       => 'Confirmação da Nova Palavra-passe',
    ],

    'error' => [
        'self_delete'       => 'Erro: Não pode se excluir!',
        'self_disable'      => 'Não se pode desativar!',
        'no_company'        => 'Erro: Nenhuma empresa atribuída à sua conta. Por favor, contacte o administrador do sistema.',
    ],

    'companies' => [
        'title'               => 'Com que empresa deseja continuar?',
        'continue_title'      => 'Continue de onde parou',
        'last_opened'         => 'Última abertura: :time',
        'continue'            => 'Continuar',
        'others'              => 'As suas outras empresas',
        'search'              => 'Nome da empresa ou NIF',
        'current'             => 'Atual',
        'wizard'              => 'Configuração não concluída',
        'wizard_unfinished'   => 'A configuração de :company não está concluída. Por favor, peça ao seu administrador para a concluir.',
        'no_contact'          => 'Ainda não é cliente de :company. Por favor, contacte a empresa.',
        'back'                => 'Voltar para :company',
        'switch'              => 'Escolher outra empresa',
        'default'             => 'Padrão',
        'make_default'        => 'Definir como padrão',
        'default_label'       => 'Abrir :company diretamente ao iniciar sessão',
        'default_company'     => 'Empresa padrão',
        'ask'                 => 'Perguntar sempre',
        'default_description' => 'A empresa padrão abre diretamente ao iniciar sessão, sem esta página.',
        'default_updated'     => ':company abrirá diretamente da próxima vez que iniciar sessão.',
        'default_removed'     => 'Da próxima vez que iniciar sessão, ser-lhe-á perguntado que empresa deseja abrir.',
        'default_lost'        => 'A sua empresa padrão já não está disponível. Por favor, escolha outra.',
    ],

    'failed'                => 'As credenciais indicadas não coincidem com as registadas no sistema.',
    'throttle'              => 'O limite de tentativas para entrar na sua conta foi atingido. Por favor tente novamente dentro de :seconds segundos.',
    'disabled'              => 'Esta conta está desativada. Por favor, contacte o administrador do sistema.',

    'notification' => [
        'message_1'     => 'Recebeu este e-mail porque foi-nos feito uma solicitação de redefinição de palavra-passe para a sua conta.',
        'message_2'     => 'Se não solicitou uma redefinição de palavra-passe, nenhuma ação adicional é necessária.',
        'button'        => 'Redefinir Palavra-passe',
    ],

    'email_changed' => [
        'subject'           => 'O endereço de e-mail da sua conta foi alterado',
        'message_1'         => 'O endereço de e-mail da sua conta foi alterado, pelo que já não pode iniciar sessão com este.',
        'message_2'         => 'Se não efetuou esta alteração, contacte de imediato o seu administrador.',
    ],

];
