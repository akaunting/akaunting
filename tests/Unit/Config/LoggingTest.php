<?php

namespace Tests\Unit\Config;

use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Log\LogManager;
use Monolog\Handler\StreamHandler;
use Tests\CreatesApplication;

class LoggingTest extends TestCase
{
    use CreatesApplication;

    /**
     * @dataProvider streamChannels
     */
    public function testItResolvesTheConfiguredStreamWithoutFallingBack(string $channel, string $stream): void
    {
        $emergencyPath = tempnam(sys_get_temp_dir(), 'akaunting-log-');

        try {
            config(['logging.channels.emergency.path' => $emergencyPath]);

            $logger = (new LogManager($this->app))->channel($channel)->getLogger();
            $handler = $logger->getHandlers()[0];

            $this->assertInstanceOf(StreamHandler::class, $handler);
            $this->assertSame($stream, $handler->getUrl());
            $this->assertSame('', file_get_contents($emergencyPath));
        } finally {
            unlink($emergencyPath);
        }
    }

    public static function streamChannels(): array
    {
        return [
            'stderr' => ['stderr', 'php://stderr'],
            'stdout' => ['stdout', 'php://stdout'],
        ];
    }
}
