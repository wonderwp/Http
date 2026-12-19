<?php

declare(strict_types=1);

namespace WonderWp\Component\Http\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WonderWp\Component\Http\Request;
use WonderWp\Component\Http\WpRequester;

final class WpRequesterRedirectTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($GLOBALS['wwp_test_http_responses'], $GLOBALS['wwp_test_http_calls'], $GLOBALS['wwp_test_http_error_message']);
    }

    public function testCrossOriginRedirectDropsHeadersAndBody(): void
    {
        $GLOBALS['wwp_test_http_responses'] = [
            [
                'response' => ['code' => 307, 'message' => 'Temporary Redirect'],
                'headers'  => ['location' => 'https://evil.example/c'],
                'body'     => '',
            ],
            [
                'response' => ['code' => 200, 'message' => 'OK'],
                'headers'  => [],
                'body'     => 'ok',
            ],
        ];

        $requester = new WpRequester();
        $request = new Request('POST', 'https://api.example/x', ['Authorization' => 'Bearer S'], 'secret=1');
        $response = $requester->doRequest($request);

        $this->assertSame(200, $response->getStatus());
        $calls = $GLOBALS['wwp_test_http_calls'];
        $this->assertCount(2, $calls);
        $this->assertSame('https://evil.example/c', $calls[1]['url']);
        $this->assertSame([], $calls[1]['args']['headers']);
        $this->assertNull($calls[1]['args']['body']);
        $this->assertSame('GET', $calls[1]['args']['method']);
        foreach ($calls as $call) {
            $this->assertSame(0, $call['args']['redirection']);
        }
        $this->assertNotNull($response->getRedirectedTo());
    }

    public function testSameOriginRedirectKeepsHeaders(): void
    {
        $GLOBALS['wwp_test_http_responses'] = [
            [
                'response' => ['code' => 302, 'message' => 'Found'],
                'headers'  => ['location' => '/next'],
                'body'     => '',
            ],
            [
                'response' => ['code' => 200, 'message' => 'OK'],
                'headers'  => [],
                'body'     => 'ok',
            ],
        ];

        $requester = new WpRequester();
        $request = new Request('GET', 'https://api.example/x', ['Authorization' => 'Bearer S']);
        $response = $requester->doRequest($request);

        $this->assertSame(200, $response->getStatus());
        $calls = $GLOBALS['wwp_test_http_calls'];
        $this->assertSame('https://api.example/next', $calls[1]['url']);
        $this->assertSame(['Authorization' => 'Bearer S'], $calls[1]['args']['headers']);
        $this->assertSame('GET', $calls[1]['args']['method']);
        $this->assertNull($response->getRedirectedTo());
    }

    public function testRedirectionZeroReturnsTheRedirect(): void
    {
        $GLOBALS['wwp_test_http_responses'] = [
            [
                'response' => ['code' => 302, 'message' => 'Found'],
                'headers'  => ['location' => 'https://other.example/y'],
                'body'     => '',
            ],
        ];

        $requester = new WpRequester(['redirection' => 0]);
        $response = $requester->doRequest(new Request('GET', 'https://api.example/x'));

        $this->assertSame(302, $response->getStatus());
        $this->assertSame('https://other.example/y', $response->getHeader('location'));
        $this->assertCount(1, $GLOBALS['wwp_test_http_calls']);
    }

    public function testTooManyRedirects(): void
    {
        $GLOBALS['wwp_test_http_responses'] = array_fill(0, 6, [
            'response' => ['code' => 302, 'message' => 'Found'],
            'headers'  => ['location' => '/loop'],
            'body'     => '',
        ]);

        $requester = new WpRequester();
        $response = $requester->doRequest(new Request('GET', 'https://api.example/x'));

        $this->assertSame(500, $response->getStatus());
        $this->assertSame('Too many redirects', $response->getMessage());
        $this->assertCount(6, $GLOBALS['wwp_test_http_calls']);
    }

    public function testMethodIsUppercased(): void
    {
        $requester = new WpRequester();
        $requester->doRequest(new Request('get', 'https://api.example/x'));

        $this->assertSame('GET', $GLOBALS['wwp_test_http_calls'][0]['args']['method']);
    }
}
