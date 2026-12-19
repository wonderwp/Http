<?php

declare(strict_types=1);

namespace WonderWp\Component\Http\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WonderWp\Component\Http\Request;
use WonderWp\Component\Http\WpRequester;

final class WpRequesterOptionsTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($GLOBALS['wwp_test_http_responses'], $GLOBALS['wwp_test_http_calls'], $GLOBALS['wwp_test_http_error_message']);
    }

    public function testConstructorDefaultArgsAreTransmitted(): void
    {
        $requester = new WpRequester(['timeout' => 15]);
        $requester->doRequest(new Request('GET', 'https://api.example/x'));

        $this->assertSame(15, $GLOBALS['wwp_test_http_calls'][0]['args']['timeout']);
    }

    public function testPerRequestOptionsOverrideConstructorDefaults(): void
    {
        $requester = new WpRequester(['timeout' => 15, 'reject_unsafe_urls' => false]);
        $request = (new Request('GET', 'https://api.example/x'))
            ->setOptions(['reject_unsafe_urls' => true, 'timeout' => 3]);
        $requester->doRequest($request);

        $args = $GLOBALS['wwp_test_http_calls'][0]['args'];
        $this->assertTrue($args['reject_unsafe_urls']);
        $this->assertSame(3, $args['timeout']);
    }

    public function testMethodHeadersAndBodyOptionsAreIgnoredInFavorOfTheRequest(): void
    {
        $requester = new WpRequester();
        $request = (new Request('GET', 'https://api.example/x', ['X-Real' => '1'], 'real-body'))
            ->setOptions(['method' => 'POST', 'headers' => ['X-Fake' => '1'], 'body' => 'fake-body']);
        $requester->doRequest($request);

        $args = $GLOBALS['wwp_test_http_calls'][0]['args'];
        $this->assertSame('GET', $args['method']);
        $this->assertSame(['X-Real' => '1'], $args['headers']);
        $this->assertSame('real-body', $args['body']);
    }

    public function testEveryRedirectReceivesTheOptionsToo(): void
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

        $requester = new WpRequester(['reject_unsafe_urls' => true]);
        $requester->doRequest(new Request('GET', 'https://api.example/x'));

        foreach ($GLOBALS['wwp_test_http_calls'] as $call) {
            $this->assertTrue($call['args']['reject_unsafe_urls']);
        }
    }
}
