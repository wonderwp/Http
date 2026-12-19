<?php

namespace WonderWp\Component\Http;

abstract class AbstractRequester implements RequesterInterface
{
    /** @inheritdoc */
    public function createRequest(string $method, string $uri, array $headers = array(), string|array|null $body = null): Request
    {
        return new Request($method, $uri, $headers, $body);
    }

    /** @inheritdoc */
    public function options(string $uri, array $headers = array(), string|array|null $body = null): Response
    {
        return $this->doRequest($this->createRequest(RequesterInterface::METHOD_OPTIONS, $uri, $headers, $body));
    }

    /** @inheritdoc */
    public function head(string $uri, array $headers = array(), string|array|null $body = null): Response
    {
        return $this->doRequest($this->createRequest(RequesterInterface::METHOD_HEAD, $uri, $headers, $body));
    }

    /** @inheritdoc */
    public function get(string $uri, array $headers = array(), string|array|null $body = null): Response
    {
        return $this->doRequest($this->createRequest(RequesterInterface::METHOD_GET, $uri, $headers, $body));
    }

    /** @inheritdoc */
    public function post(string $uri, array $headers = array(), string|array|null $body = null): Response
    {
        return $this->doRequest($this->createRequest(RequesterInterface::METHOD_POST, $uri, $headers, $body));
    }

    /** @inheritdoc */
    public function put(string $uri, array $headers = array(), string|array|null $body = null): Response
    {
        return $this->doRequest($this->createRequest(RequesterInterface::METHOD_PUT, $uri, $headers, $body));
    }

    /** @inheritdoc */
    public function delete(string $uri, array $headers = array(), string|array|null $body = null): Response
    {
        return $this->doRequest($this->createRequest(RequesterInterface::METHOD_DELETE, $uri, $headers, $body));
    }
}
