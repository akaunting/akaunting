<?php

use Illuminate\Support\Facades\Facade;

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application. This value is used when the
    | framework needs to place the application's name in a notification or
    | any other location as required by the application or its packages.
    */

    'name' => env('APP_NAME', 'Akaunting'),

    'installed' => (bool) env('APP_INSTALLED', false),

    'schedule_time' => env('APP_SCHEDULE_TIME', '09:00'),

    'eager_load' => (bool) env('APP_EAGER_LOAD', true),

    'signed_links' => [
        // Days the shared links of documents and payments are valid for, empty or 0 for never expire
        'expire' => env('APP_SIGNED_LINKS_EXPIRE', 0),
    ],

    'invitations' => [
        // Days an invitation link to set the password is valid for, 0 for never expire
        'expire' => env('APP_INVITATIONS_EXPIRE', 7),
    ],

    'numbers' => [
        // Whether the transactions and documents of a company take their numbers one after another, for
        // installs whose servers share a cache store that locks, like Redis
        'lock' => (bool) env('APP_NUMBERS_LOCK', false),

        // Seconds a new transaction or document waits for another one of the company to take its number
        'lock_wait' => env('APP_NUMBERS_LOCK_WAIT', 10),
    ],

    'throttles' => [
        'api' => env('APP_THROTTLES_API', '60'),
        'oauth' => env('APP_THROTTLES_OAUTH', '60'),
        'import' => env('APP_THROTTLES_IMPORT', '1'),
        'dcr' => env('APP_THROTTLES_DCR', '60'),
        // Failed logins per minute for an email from an IP address
        'login' => env('APP_THROTTLES_LOGIN', '5'),
        // Password reset requests per minute from an IP address
        'forgot' => env('APP_THROTTLES_FORGOT', '5'),
        'email' => [
            'minute' => env('APP_THROTTLES_EMAIL_MINUTE', '5'),
            'month' => env('APP_THROTTLES_EMAIL_MONTH', '500'),
        ],
    ],

    'error_tracker' => env('APP_ERROR_TRACKER', ''),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | This value determines the "environment" your application is currently
    | running in. This may determine how you prefer to configure various
    | services your application utilizes. Set this in your ".env" file.
    |
    */

    'env' => env('APP_ENV', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When your application is in debug mode, detailed error messages with
    | stack traces will be shown on every error that occurs within your
    | application. If disabled, a simple generic error page is shown.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | This URL is used by the console to properly generate URLs when using
    | the Artisan command line tool. You should set this to the root of
    | your application so that it is used when running Artisan tasks.
    |
    */

    'url' => env('APP_URL', ''),

    'asset_url' => env('ASSET_URL'),

    /*
    |--------------------------------------------------------------------------
    | Asset Prefix
    |--------------------------------------------------------------------------
    |
    | The folder asset_url() puts before the files of the core. Keep "public"
    | when the web root is the folder of the application, as on shared hosts.
    | Leave it empty when it is the public folder, as on Laravel Cloud.
    |
    */

    'asset_prefix' => env('ASSET_PREFIX', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default timezone for your application, which
    | will be used by the PHP date and date-time functions. We have gone
    | ahead and set this to a sensible default for you out of the box.
    |
    */

    'timezone' => env('APP_TIMEZONE', 'UTC'),

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | The application locale determines the default locale that will be used
    | by the translation service provider. You are free to set this value
    | to any of the locales which will be supported by the application.
    |
    */

    'locale' => env('APP_LOCALE', 'en-GB'),

    /*
    |--------------------------------------------------------------------------
    | Application Fallback Locale
    |--------------------------------------------------------------------------
    |
    | The fallback locale determines the locale to use when the current one
    | is not available. You may change the value to correspond to any of
    | the language folders that are provided through your application.
    |
    */

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en-GB'),

    /*
    |--------------------------------------------------------------------------
    | Faker Locale
    |--------------------------------------------------------------------------
    |
    | This locale will be used by the Faker PHP library when generating fake
    | data for your database seeds. For example, this will be used to get
    | localized telephone numbers, street address information and more.
    |
    */
    'faker_locale' => env('APP_FAKER_LOCALE', 'en_GB'),

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | This key is used by the Illuminate encrypter service and should be set
    | to a random, 32 character string, otherwise these encrypted strings
    | will not be safe. Please do this before deploying an application!
    |
    */

    'key' => env('APP_KEY', 'JustAKeyForAkauntingInstallation'),

    'cipher' => env('APP_CIPHER', 'AES-256-CBC'),

    /*
    |--------------------------------------------------------------------------
    | Autoloaded Service Providers
    |--------------------------------------------------------------------------
    |
    | The service providers listed here will be automatically loaded on the
    | request to your application. Feel free to add your own services to
    | this array to grant expanded functionality to your applications.
    |
    */

    'providers' => [

        /*
         * Laravel Framework Service Providers...
         */
        Illuminate\Auth\AuthServiceProvider::class,
        Illuminate\Broadcasting\BroadcastServiceProvider::class,
        Illuminate\Bus\BusServiceProvider::class,
        Illuminate\Cache\CacheServiceProvider::class,
        Illuminate\Foundation\Providers\ConsoleSupportServiceProvider::class,
        Illuminate\Cookie\CookieServiceProvider::class,
        Illuminate\Database\DatabaseServiceProvider::class,
        Illuminate\Encryption\EncryptionServiceProvider::class,
        Illuminate\Filesystem\FilesystemServiceProvider::class,
        Illuminate\Foundation\Providers\FoundationServiceProvider::class,
        Illuminate\Hashing\HashServiceProvider::class,
        Illuminate\Mail\MailServiceProvider::class,
        Illuminate\Notifications\NotificationServiceProvider::class,
        Illuminate\Pagination\PaginationServiceProvider::class,
        Illuminate\Pipeline\PipelineServiceProvider::class,
        Illuminate\Queue\QueueServiceProvider::class,
        Illuminate\Redis\RedisServiceProvider::class,
        Illuminate\Auth\Passwords\PasswordResetServiceProvider::class,
        Illuminate\Session\SessionServiceProvider::class,
        Illuminate\Translation\TranslationServiceProvider::class,
        Illuminate\Validation\ValidationServiceProvider::class,
        Illuminate\View\ViewServiceProvider::class,

        /*
         * Package Service Providers...
         */
        Bugsnag\BugsnagLaravel\BugsnagServiceProvider::class,
        Laravel\Tinker\TinkerServiceProvider::class,

        /*
         * Application Service Providers...
         */
        App\Providers\App::class,
        App\Providers\Auth::class,
        App\Providers\Binding::class,
        App\Providers\Blade::class,
        // App\Providers\Broadcast::class,
        App\Providers\Event::class,
        App\Providers\Macro::class,
        App\Providers\Observer::class,
        App\Providers\Queue::class,
        App\Providers\Route::class,
        App\Providers\Validation::class,
        App\Providers\ViewComposer::class,

    ],

    /*
    |--------------------------------------------------------------------------
    | Class Aliases
    |--------------------------------------------------------------------------
    |
    | This array of class aliases will be registered when this application
    | is started. However, feel free to register as many as you wish as
    | the aliases are "lazy" loaded so they don't hinder performance.
    |
    */

    'aliases' => Facade::defaultAliases()->merge([
        'Date' => App\Utilities\Date::class,
    ])->toArray(),

];
