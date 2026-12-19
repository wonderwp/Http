<?php

declare(strict_types=1);

namespace WonderWp\Component\Http\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use WonderWp\Component\Http\WpRequester;

final class AbstractRequesterVerbsTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($GLOBALS['wwp_test_http_responses'], $GLOBALS['wwp_test_http_calls'], $GLOBALS['wwp_test_http_error_message']);
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function verbsProvider(): array
    {
        return [
            'options' => ['options', 'OPTIONS'],
            'head'    => ['head', 'HEAD'],
            'get'     => ['get', 'GET'],
            'post'    => ['post', 'POST'],
            'put'     => ['put', 'PUT'],
            'delete'  => ['delete', 'DELETE'],
        ];
    }

    #[DataProvider('verbsProvider')]
    public function testEachVerbSendsItsOwnMethodAndTheGivenHeaders(string $verb, string $expectedMethod): void
    {
        $requester = new WpRequester();
        $requester->{$verb}('https://api.example/x', ['Accept' => 'application/json']);

        $call = $GLOBALS['wwp_test_http_calls'][0];
        $this->assertSame($expectedMethod, $call['args']['method']);
        $this->assertSame(['Accept' => 'application/json'], $call['args']['headers']);
    }
}
