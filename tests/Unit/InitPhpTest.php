<?php

declare(strict_types=1);

namespace WonderWp\Component\Http\Tests\Unit;

use PHPUnit\Framework\TestCase;

final class InitPhpTest extends TestCase
{
    private function source(): string
    {
        return file_get_contents(dirname(__DIR__, 2) . '/init.php');
    }

    public function testDefaultRequesterIsRegisteredSafeByDefault(): void
    {
        $this->assertStringContainsString("'reject_unsafe_urls' => true", $this->source());
    }
}
