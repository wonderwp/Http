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

    public function testFileIsGuardedAgainstDirectHttpAccess(): void
    {
        $this->assertMatchesRegularExpression(
            "/^<\\?php\\s*\\n\\s*defined\\('ABSPATH'\\)\\s*\\|\\|\\s*exit;/",
            $this->source()
        );
    }

    public function testLoaderHookDeclaresOneAcceptedArgument(): void
    {
        $this->assertMatchesRegularExpression(
            "/add_action\\('wonderwp\\.loader\\.load',\\s*'wwp_register_requester_definitions_towards_container',\\s*10,\\s*1\\)/",
            $this->source()
        );
    }
}
