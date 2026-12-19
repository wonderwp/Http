<?php

declare(strict_types=1);

namespace WonderWp\Component\Http\Tests\Unit;

use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use WonderWp\Component\Http\RequesterInterface;

final class RequesterInterfaceTypesTest extends TestCase
{
    public function testDoRequestIsNativelyTyped(): void
    {
        $method = new ReflectionMethod(RequesterInterface::class, 'doRequest');
        $params = $method->getParameters();

        $this->assertSame('WonderWp\Component\Http\Request', (string) $params[0]->getType());
        $this->assertSame('WonderWp\Component\Http\Response', (string) $method->getReturnType());
    }

    public function testGetIsNativelyTyped(): void
    {
        $method = new ReflectionMethod(RequesterInterface::class, 'get');
        $params = $method->getParameters();

        $this->assertSame('string', (string) $params[0]->getType());
        $this->assertSame('array', (string) $params[1]->getType());
        $this->assertSame('WonderWp\Component\Http\Response', (string) $method->getReturnType());
    }
}
