<?php

declare(strict_types=1);

namespace WonderWp\Component\Http\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WonderWp\Component\Http\Response;

final class ResponseTest extends TestCase
{
    public function testGetHeaderIsCaseInsensitive(): void
    {
        $response = new Response(200, 'OK', ['content-type' => 'text/html; charset=UTF-8']);

        $this->assertSame('text/html; charset=UTF-8', $response->getHeader('Content-Type'));
    }

    public function testGetHeaderReturnsDefaultWhenMissing(): void
    {
        $response = new Response(200, 'OK', []);

        $this->assertNull($response->getHeader('X-Missing'));
        $this->assertSame('fallback', $response->getHeader('X-Missing', 'fallback'));
    }
}
