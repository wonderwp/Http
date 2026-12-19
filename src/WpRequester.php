<?php

namespace WonderWp\Component\Http;

class WpRequester extends AbstractRequester
{
    /** Redirects followed when the arguments do not say otherwise (WordPress default). */
    public const DEFAULT_REDIRECTS = 5;

    /**
     * @param array $defaultArgs WP_Http::request() arguments applied to every request made by this requester
     *                           (timeout, sslverify, reject_unsafe_urls, limit_response_size, redirection…).
     *                           Method, headers and body always come from the Request, never from here.
     */
    public function __construct(protected array $defaultArgs = [])
    {
    }

    /**
     * @param Request $request
     *
     * @return Response
     */
    public function doRequest(Request $request)
    {
        $invalid = self::findInvalidRequestPart($request);
        if (null !== $invalid) {
            $error = new \WP_Error('http_request_invalid', sprintf('Invalid HTTP %s: CR, LF, NUL or illegal characters.', $invalid));

            return new Response(500, $error->get_error_message(), [], null, $error);
        }

        return $this->followRedirects(
            strtoupper((string) $request->getMethod()),
            (string) $request->getUri(),
            $request->getHeaders(),
            $request->getBody(),
            array_merge($this->defaultArgs, $request->getOptions())
        );
    }

    /**
     * Follows redirects itself: WP_Http is called with redirection => 0 on every hop. A same-origin redirect
     * (same scheme, host and port) keeps the caller's headers and body; a cross-origin one never gets them, so
     * secrets (Authorization, API keys, cookies) never reach another host.
     */
    protected function followRedirects(string $method, string $url, array $headers, $body, array $args): Response
    {
        $maxRedirects        = (int) ($args['redirection'] ?? self::DEFAULT_REDIRECTS);
        $args['redirection'] = 0;
        $http                = new \WP_Http();
        $redirectedTo        = null;

        for ($redirects = 0; ; $redirects++) {
            $response = $http->request($url, ['method' => $method, 'headers' => $headers, 'body' => $body] + $args);
            if ($response instanceof \WP_Error) {
                return new Response(500, $response->get_error_message(), [], null, $response, $redirectedTo);
            }

            $code       = (int) $response['response']['code'];
            $headersOut = self::headersToArray($response['headers']);
            $location   = $headersOut['location'] ?? null;
            $isRedirect = $code >= 300 && $code < 400 && 304 !== $code && is_string($location) && '' !== $location;
            if (!$isRedirect || 'HEAD' === $method || 0 === $maxRedirects) {
                return new Response($code, $response['response']['message'], $headersOut, $response['body'], null, $redirectedTo);
            }
            if ($redirects >= $maxRedirects) {
                $error = new \WP_Error('http_request_failed', 'Too many redirects');

                return new Response(500, $error->get_error_message(), [], null, $error, $redirectedTo);
            }

            $next = \WP_Http::make_absolute_url($location, $url);
            if (!self::isSameOrigin($url, $next)) {
                // Another origin never receives the caller's headers (Authorization, API keys, cookies) nor its body.
                $headers      = [];
                $body         = null;
                $method       = 'GET';
                $redirectedTo = $next;
            } elseif (in_array($code, [302, 303], true)) {
                $method = 'GET';
                $body   = null;
            }
            $url = $next;
        }
    }

    /** WP_Http gives a CaseInsensitiveDictionary; a pre_http_request short-circuit may give a plain array. */
    protected static function headersToArray($headers): array
    {
        $all = is_array($headers) ? $headers : (is_object($headers) && method_exists($headers, 'getAll') ? $headers->getAll() : []);

        return array_change_key_case($all, CASE_LOWER);
    }

    protected static function isSameOrigin(string $from, string $to): bool
    {
        $origin = self::origin($from);

        return null !== $origin && $origin === self::origin($to);
    }

    protected static function origin(string $url): ?string
    {
        $parts = parse_url($url);
        if (!is_array($parts)) {
            return null;
        }
        $scheme = strtolower($parts['scheme'] ?? '');
        $host   = strtolower($parts['host'] ?? '');
        $port   = (int) ($parts['port'] ?? ('https' === $scheme ? 443 : 80));

        return sprintf('%s://%s:%d', $scheme, $host, $port);
    }

    /** RFC 9110 token for the method and header names; no CR, LF or NUL allowed in a header value. */
    protected static function findInvalidRequestPart(Request $request): ?string
    {
        $token = "/^[!#$%&'*+.^_`|~0-9A-Za-z-]+$/";
        if (1 !== preg_match($token, (string) $request->getMethod())) {
            return 'method';
        }
        foreach ($request->getHeaders() as $name => $value) {
            if (1 !== preg_match($token, (string) $name) || !is_scalar($value) || 1 === preg_match("/[\r\n\0]/", (string) $value)) {
                return 'header "' . preg_replace('/[^\x21-\x7e]/', '?', (string) $name) . '"';
            }
        }

        return null;
    }
}
