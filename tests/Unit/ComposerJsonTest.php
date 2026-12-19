<?php

declare(strict_types=1);

namespace WonderWp\Component\Http\Tests\Unit;

use PHPUnit\Framework\TestCase;

final class ComposerJsonTest extends TestCase
{
    public function testPreferStableIsEnabled(): void
    {
        $composer = json_decode(file_get_contents(dirname(__DIR__, 2) . '/composer.json'), true);

        $this->assertTrue($composer['prefer-stable'] ?? false);
    }

    public function testDependencyInjectionIsDeclared(): void
    {
        $composer = json_decode(file_get_contents(dirname(__DIR__, 2) . '/composer.json'), true);

        $this->assertArrayHasKey('wonderwp/dependency-injection', $composer['require']);
    }
}
