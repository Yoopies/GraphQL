<?php

namespace Youshido\Tests\Library\Execution;

use PHPUnit\Framework\TestCase;
use Youshido\GraphQL\Execution\Container\Container;

class ContainerTest extends TestCase
{
    public function testValuesAreReturnedAsSet(): void
    {
        $container = new Container();
        $container->set('user', 'John');

        $this->assertTrue($container->has('user'));
        $this->assertSame('John', $container->get('user'));
    }

    public function testServicesAreBuiltFromTheirFactory(): void
    {
        $container = new class extends Container {
            public function register(string $id, callable $factory): void
            {
                $this->setAsService($id, $factory);
            }
        };
        $container->set('prefix', 'Hello ');
        $container->register('greeting', static fn (Container $container) => $container->get('prefix') . 'world');

        $this->assertTrue($container->has('greeting'));
        $this->assertSame('Hello world', $container->get('greeting'));
    }

    public function testUnknownIdentifierIsRejected(): void
    {
        $this->expectException(\RuntimeException::class);

        (new Container())->get('missing');
    }
}
