<?php

declare(strict_types=1);

class WP_Error
{
    public function __construct(
        private readonly string $code,
        private readonly string $message,
    ) {
    }

    public function get_error_message(): string
    {
        return $this->message;
    }
}

class WwpTestHttpHeaders
{
    public function __construct(private array $headers)
    {
    }

    public function getAll(): array
    {
        return $this->headers;
    }
}

class WP_Http
{
    public function request(string $url, array $args = [])
    {
        $GLOBALS['wwp_test_http_calls'][] = ['url' => $url, 'args' => $args];

        if (!empty($GLOBALS['wwp_test_http_error_message'])) {
            return new WP_Error('http_request_failed', (string) $GLOBALS['wwp_test_http_error_message']);
        }

        if (!empty($GLOBALS['wwp_test_http_responses'])) {
            return array_shift($GLOBALS['wwp_test_http_responses']);
        }

        return [
            'response' => ['code' => 200, 'message' => 'OK'],
            'headers' => new WwpTestHttpHeaders([]),
            'body' => 'ok',
        ];
    }

    /** Minimal stand-in for WP_Http::make_absolute_url(): resolves a Location header against the current URL. */
    public static function make_absolute_url(string $location, string $base): string
    {
        if ('' === $location) {
            return $base;
        }
        if (preg_match('#^[a-z][a-z0-9+.-]*://#i', $location)) {
            return $location;
        }

        $parts  = parse_url($base) ?: [];
        $scheme = $parts['scheme'] ?? 'http';
        $host   = $parts['host'] ?? '';
        $port   = isset($parts['port']) ? ':' . $parts['port'] : '';
        $origin = $scheme . '://' . $host . $port;

        if (str_starts_with($location, '/')) {
            return $origin . $location;
        }

        $basePath = $parts['path'] ?? '/';
        $dir      = substr($basePath, 0, strrpos($basePath, '/') + 1);

        return $origin . $dir . $location;
    }
}
