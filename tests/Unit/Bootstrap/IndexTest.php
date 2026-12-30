<?php

namespace Tests\Unit\Bootstrap;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Process\Process;

class IndexTest extends TestCase
{
    /** @var string */
    protected $root;

    protected function setUp(): void
    {
        $core = dirname(__DIR__, 3);
        $files = new Filesystem;

        $this->root = sys_get_temp_dir() . '/akaunting-index-' . uniqid();

        $files->copy($core . '/public/index.php', $this->root . '/public/index.php');
        $files->copy($core . '/bootstrap/assets.php', $this->root . '/bootstrap/assets.php');
        $files->dumpFile($this->root . '/vendor/autoload.php', '<?php require ' . var_export($core . '/vendor/autoload.php', true) . ';');

        // Only reads the .env file and answers with the address of the assets
        $files->dumpFile($this->root . '/bootstrap/app.php', <<<'PHP'
            <?php

            $app = new Illuminate\Foundation\Application(dirname(__DIR__));

            $app->instance(Illuminate\Contracts\Http\Kernel::class, new class ($app) {
                public function __construct(protected $app) {}

                public function handle($request)
                {
                    $this->app->bootstrapWith([Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables::class]);

                    return new Illuminate\Http\Response(var_export(env('ASSET_URL'), true));
                }

                public function terminate() {}
            });

            return $app;
            PHP);
    }

    protected function tearDown(): void
    {
        (new Filesystem)->remove($this->root);
    }

    /**
     * @dataProvider addresses
     */
    public function testItShouldUseTheAddressOfTheAssetsInTheEnvironment(string $file, string|false $variable, string $expected): void
    {
        file_put_contents($this->root . '/.env', $file);

        $process = new Process([PHP_BINARY, $this->root . '/public/index.php'], null, ['ASSET_URL' => $variable]);

        $this->assertSame(var_export($expected, true), $process->mustRun()->getOutput());
    }

    public static function addresses(): array
    {
        return [
            'nowhere'           => ['APP_NAME=Akaunting', false, './'],
            'empty in the file' => ['ASSET_URL=', false, './'],
            'in the file'       => ['ASSET_URL=https://example.com', false, 'https://example.com'],
            'in the process'    => ['APP_NAME=Akaunting', 'https://example.com', 'https://example.com'],
        ];
    }
}
