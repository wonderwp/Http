<?php

namespace WonderWp\Component\Http;

interface RequesterInterface
{
    const METHOD_OPTIONS = 'OPTIONS';
    const METHOD_HEAD    = 'HEAD';
    const METHOD_GET     = 'GET';
    const METHOD_POST    = 'POST';
    const METHOD_PUT     = 'PUT';
    const METHOD_DELETE  = 'DELETE';

    public function createRequest(string $method, string $uri, array $headers = array(), string|array|null $body = null): Request;

    public function doRequest(Request $request): Response;

    public function options(string $uri, array $headers = array(), string|array|null $body = null): Response;

    public function head(string $uri, array $headers = array(), string|array|null $body = null): Response;

    public function get(string $uri, array $headers = array(), string|array|null $body = null): Response;

    public function post(string $uri, array $headers = array(), string|array|null $body = null): Response;

    public function put(string $uri, array $headers = array(), string|array|null $body = null): Response;

    public function delete(string $uri, array $headers = array(), string|array|null $body = null): Response;
}
