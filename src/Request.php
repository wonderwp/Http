<?php

namespace WonderWp\Component\Http;

class Request
{
    protected string $method;
    protected string $uri;
    /** @var string[] */
    protected array $headers;
    protected string|array|null $body;
    /**
     * Transport options for this request only (WP_Http::request() arguments for WpRequester),
     * e.g. ['timeout' => 15, 'reject_unsafe_urls' => true, 'limit_response_size' => 1048576].
     * Method, headers and body are never read from here.
     */
    protected array $options = [];

    /**
     * Request constructor.
     *
     * @param string[] $headers
     */
    public function __construct(string $method, string $uri, array $headers = array(), string|array|null $body = null)
    {
        $this->method  = $method;
        $this->uri     = $uri;
        $this->headers = $headers;
        $this->body    = $body;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function setMethod(string $method): static
    {
        $this->method = $method;

        return $this;
    }

    public function getUri(): string
    {
        return $this->uri;
    }

    public function setUri(string $uri): static
    {
        $this->uri = $uri;

        return $this;
    }

    /**
     * @return string[]
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * @param string[] $headers
     */
    public function setHeaders(array $headers): static
    {
        $this->headers = $headers;

        return $this;
    }

    /**
     * @param string $header
     * @param mixed  $value
     */
    public function setHeader($header, $value): static
    {
        $this->headers[$header] = $value;

        return $this;
    }

    public function getBody(): string|array|null
    {
        return $this->body;
    }

    public function setBody(string|array|null $body): static
    {
        $this->body = $body;

        return $this;
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    public function setOptions(array $options): static
    {
        $this->options = $options;

        return $this;
    }
}
