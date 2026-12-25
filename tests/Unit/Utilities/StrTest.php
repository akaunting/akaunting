<?php

namespace Tests\Unit\Utilities;

use App\Utilities\Str;
use Illuminate\Container\Container;
use PHPUnit\Framework\TestCase;

class StrTest extends TestCase
{
    public function testInitialsIgnoreExtraWhitespaceBetweenAndAroundWords(): void
    {
        $original = Container::getInstance();
        $container = new Container();
        $container->instance('language', new class {
            public function direction(): string
            {
                return 'ltr';
            }
        });
        Container::setInstance($container);

        try {
            $this->assertSame('AL', Str::getInitials('Ada  Lovelace'));
            $this->assertSame('AD', Str::getInitials('  Ada  '));
            $this->assertSame('ABC', Str::getInitials("A\tB\u{00A0}C", 3));
            $this->assertSame('', Str::getInitials('   '));
            // Non-ASCII initials must uppercase too (strtoupper is byte-wise).
            $this->assertSame('ÉZ', Str::getInitials('émile zola'));
            $this->assertSame('ÜB', Str::getInitials('ülrich böhm'));
            $this->assertSame('ÉM', Str::getInitials('émile'));
        } finally {
            Container::setInstance($original);
        }
    }
}
