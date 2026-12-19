<?php

declare(strict_types=1);

namespace WonderWp\Component\Http\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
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

    /** @return array<string, array{0: int, 1: bool, 2: bool}> */
    public static function statusBoundariesProvider(): array
    {
        return [
            '199 is not ok, not error'  => [199, false, false],
            '200 is ok'                 => [200, true, false],
            '299 is ok'                 => [299, true, false],
            '300 is not ok, not error'  => [300, false, false],
            '399 is not ok, not error'  => [399, false, false],
            '400 is error'              => [400, false, true],
            '599 is error'              => [599, false, true],
            '600 is not ok, not error'  => [600, false, false],
        ];
    }

    #[DataProvider('statusBoundariesProvider')]
    public function testIsOkAndIsErrorAtTheirBoundaries(int $status, bool $expectedOk, bool $expectedError): void
    {
        $response = new Response($status);

        $this->assertSame($expectedOk, $response->isOk());
        $this->assertSame($expectedError, $response->isError());
    }
}
