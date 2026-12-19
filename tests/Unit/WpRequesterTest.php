<?php

declare(strict_types=1);

namespace WonderWp\Component\Http\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WonderWp\Component\Http\Request;
use WonderWp\Component\Http\WpRequester;

final class WpRequesterTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($GLOBALS['wwp_test_http_error_message'], $GLOBALS['wwp_test_http_responses'], $GLOBALS['wwp_test_http_calls']);
    }

    public function testDoRequestMapsWpErrorTo500Response(): void
    {
        $GLOBALS['wwp_test_http_error_message'] = 'network down';
        $requester = new WpRequester();
        $response = $requester->doRequest(new Request('GET', 'https://example.test'));

        $this->assertSame(500, $response->getStatus());
        $this->assertSame('network down', $response->getMessage());
    }

    public function testNetworkErrorIsFlaggedAndBodyIsNullInsteadOfWpError(): void
    {
        $GLOBALS['wwp_test_http_error_message'] = 'network down';
        $requester = new WpRequester();
        $response = $requester->doRequest(new Request('GET', 'https://example.test'));

        $this->assertTrue($response->isNetworkError());
        $this->assertTrue($response->isError());
        $this->assertNull($response->getBody());
        $this->assertInstanceOf(\WP_Error::class, $response->getError());
        $this->assertSame('network down', $response->getError()->get_error_message());
    }

    public function testSuccessfulResponseIsNotANetworkError(): void
    {
        $requester = new WpRequester();
        $response = $requester->doRequest(new Request('GET', 'https://example.test'));

        $this->assertFalse($response->isNetworkError());
        $this->assertNull($response->getError());
    }

    public function testDoRequestAcceptsResponseHeadersGivenAsPlainArray(): void
    {
        $GLOBALS['wwp_test_http_responses'] = [
            [
                'response' => ['code' => 200, 'message' => 'OK'],
                'headers'  => ['Content-Type' => 'application/json'],
                'body'     => '{}',
            ],
        ];

        $requester = new WpRequester();
        $response = $requester->doRequest(new Request('GET', 'https://example.test'));

        $this->assertSame(200, $response->getStatus());
        $this->assertSame('application/json', $response->getHeader('content-type'));
    }
}
