<?php

namespace Tests\Unit\Bootstrap;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Process\Process;

class AssetsTest extends TestCase
{
    /** @var string */
    protected static $root;

    /** @var string */
    protected static $address;

    /** @var Process */
    protected static $server;

    public static function setUpBeforeClass(): void
    {
        $core = dirname(__DIR__, 3);
        $files = new Filesystem;

        static::$root = sys_get_temp_dir() . '/akaunting-assets-' . uniqid();

        // The real entry file, with a small answer in the place of Laravel
        $files->copy($core . '/public/index.php', static::$root . '/public/index.php');
        $files->copy($core . '/bootstrap/assets.php', static::$root . '/bootstrap/assets.php');
        $files->dumpFile(static::$root . '/vendor/autoload.php', '<?php echo "Laravel"; exit;');

        $files->dumpFile(static::$root . '/.env', 'APP_KEY=secret');
        $files->dumpFile(static::$root . '/public/css/app.css', 'body {}');
        $files->dumpFile(static::$root . '/public/.htaccess', 'secret');
        $files->dumpFile(static::$root . '/modules/Sales/module.json', '{}');
        $files->dumpFile(static::$root . '/modules/Sales/Resources/assets/js/orders.min.js', 'let orders;');
        $files->dumpFile(static::$root . '/modules/Sales/Resources/assets/img/my image.png', 'image');
        $files->dumpFile(static::$root . '/modules/Sales/Resources/assets/js/orders.php', '<?php echo "secret";');
        $files->dumpFile(static::$root . '/modules/Sales/Resources/assets-old/js/orders.min.js', 'secret');

        static::startServer();
    }

    public static function tearDownAfterClass(): void
    {
        static::$server->stop();

        (new Filesystem)->remove(static::$root);
    }

    /**
     * @dataProvider assets
     */
    public function testItShouldGiveTheFileBeforeLaravelStarts(string $address, string $type, string $body): void
    {
        $response = $this->request($address);

        $this->assertSame(200, $response['status']);
        $this->assertSame($body, $response['body']);
        $this->assertStringStartsWith($type, $response['headers']['content-type']);
        $this->assertSame((string) strlen($body), $response['headers']['content-length']);
        $this->assertSame('public, max-age=86400', $response['headers']['cache-control']);
        $this->assertArrayNotHasKey('set-cookie', $response['headers']);
    }

    public static function assets(): array
    {
        return [
            'module'            => ['/modules/Sales/Resources/assets/js/orders.min.js', 'text/javascript', 'let orders;'],
            'module version'    => ['/modules/Sales/Resources/assets/js/orders.min.js?v=1.0.0', 'text/javascript', 'let orders;'],
            'module space'      => ['/modules/Sales/Resources/assets/img/my%20image.png', 'image/png', 'image'],
            'core'              => ['/public/css/app.css?v=3.0.0', 'text/css', 'body {}'],
        ];
    }

    /**
     * @dataProvider others
     */
    public function testItShouldLeaveAnythingElseToLaravel(string $address, string $method = 'GET'): void
    {
        $this->assertSame('Laravel', $this->request($address, $method)['body']);
    }

    public static function others(): array
    {
        return [
            'page'                  => ['/1/sales/invoices'],
            'page under public'     => ['/public/auth/login'],
            'livewire under public' => ['/public/vendor/livewire/livewire/dist/livewire.min.js'],
            'missing file'          => ['/modules/Sales/Resources/assets/js/missing.min.js'],
            'missing module'        => ['/modules/Missing/Resources/assets/js/orders.min.js'],
            'post'                  => ['/public/css/app.css', 'POST'],
            'php file'              => ['/modules/Sales/Resources/assets/js/orders.php'],
            'entry file'            => ['/public/index.php'],
            'hidden file'           => ['/public/.htaccess'],
            'module file'           => ['/modules/Sales/module.json'],
            'folder'                => ['/modules/Sales/Resources/assets/js'],
            'parent'                => ['/public/../.env'],
            'encoded parent'        => ['/modules/Sales/Resources/assets/%2e%2e/%2e%2e/module.json'],
            'encoded slash'         => ['/modules/Sales/Resources/assets/..%2f..%2fmodule.json'],
            'encoded backslash'     => ['/modules/Sales/Resources/assets/..%5c..%5cmodule.json'],
            'similar folder'        => ['/modules/Sales/Resources/assets/../assets-old/js/orders.min.js'],
            'null byte'             => ['/public/css/app.css%00.png'],
        ];
    }

    public function testItShouldNotSendTheFileAgainIfTheBrowserHasIt(): void
    {
        $address = '/modules/Sales/Resources/assets/js/orders.min.js';

        $etag = $this->request($address)['headers']['etag'];

        $response = $this->request($address, 'GET', 'W/' . $etag);

        $this->assertSame(304, $response['status']);
        $this->assertSame('', $response['body']);

        $this->assertSame(200, $this->request($address, 'GET', '"another"')['status']);
    }

    public function testItShouldGiveOnlyTheHeadersForHead(): void
    {
        $response = $this->request('/public/css/app.css', 'HEAD');

        $this->assertSame(200, $response['status']);
        $this->assertSame('', $response['body']);
        $this->assertSame('7', $response['headers']['content-length']);
    }

    protected static function startServer(): void
    {
        // Port 0 gives a free one
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        static::$address = stream_socket_get_name($socket, false);
        fclose($socket);

        $public = static::$root . '/public';

        static::$server = new Process([PHP_BINARY, '-S', static::$address, '-t', $public, $public . '/index.php']);
        static::$server->start();

        for ($i = 0; $i < 100; $i++) {
            if ($connection = @stream_socket_client('tcp://' . static::$address, $code, $message, 1)) {
                fclose($connection);

                return;
            }

            usleep(100000);
        }

        static::fail('The server did not start: ' . static::$server->getErrorOutput());
    }

    protected function request(string $address, string $method = 'GET', string $etag = ''): array
    {
        $connection = stream_socket_client('tcp://' . static::$address, $code, $message, 5);

        // Written by hand, because a client could resolve ../ before it sends the address
        fwrite($connection, "$method $address HTTP/1.0\r\nHost: localhost\r\nIf-None-Match: $etag\r\n\r\n");

        [$head, $body] = explode("\r\n\r\n", stream_get_contents($connection), 2);

        fclose($connection);

        $lines = explode("\r\n", $head);
        $headers = [];

        foreach (array_slice($lines, 1) as $line) {
            [$name, $value] = explode(':', $line, 2);

            $headers[strtolower($name)] = trim($value);
        }

        return [
            'status'    => (int) explode(' ', $lines[0])[1],
            'headers'   => $headers,
            'body'      => $body,
        ];
    }
}
