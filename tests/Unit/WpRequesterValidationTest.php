<?php

declare(strict_types=1);

namespace WonderWp\Component\Http\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WonderWp\Component\Http\Request;
use WonderWp\Component\Http\WpRequester;

final class WpRequesterValidationTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($GLOBALS['wwp_test_http_responses'], $GLOBALS['wwp_test_http_calls'], $GLOBALS['wwp_test_http_error_message']);
    }

    public function testCrLfInHeaderValueIsRejectedWithoutCallingWpHttp(): void
    {
        $requester = new WpRequester();
        $response = $requester->doRequest(new Request('GET', 'https://api.example/x', [
            'X-Forwarded-For' => "1.2.3.4\r\nX-Injected: yes",
        ]));

        $this->assertSame(500, $response->getStatus());
        $this->assertSame(0, count($GLOBALS['wwp_test_http_calls'] ?? []));
    }

    public function testInvalidMethodIsRejectedWithoutCallingWpHttp(): void
    {
        $requester = new WpRequester();
        $response = $requester->doRequest(new Request("GET\r\nX: y", 'https://api.example/x'));

        $this->assertSame(500, $response->getStatus());
        $this->assertSame(0, count($GLOBALS['wwp_test_http_calls'] ?? []));
    }

    public function testInvalidHeaderNameIsRejectedWithoutCallingWpHttp(): void
    {
        $requester = new WpRequester();
        $response = $requester->doRequest(new Request('GET', 'https://api.example/x', [
            'Bad Name' => 'value',
        ]));

        $this->assertSame(500, $response->getStatus());
        $this->assertSame(0, count($GLOBALS['wwp_test_http_calls'] ?? []));
    }

    public function testNumericHeaderKeyAndIntegerValueAreAccepted(): void
    {
        $requester = new WpRequester();
        $response = $requester->doRequest(new Request('GET', 'https://api.example/x', [
            0 => 'Accept: application/json',
            'X-Num' => 42,
        ]));

        $this->assertSame(200, $response->getStatus());
        $this->assertCount(1, $GLOBALS['wwp_test_http_calls']);
    }
}
