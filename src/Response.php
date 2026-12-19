<?php

namespace WonderWp\Component\Http;

class Response
{
    protected int $status;
    protected string $message;
    protected string|array|null $body;
    protected array $headers;
    protected ?\WP_Error $error;
    protected ?string $redirectedTo;

    /**
     * Response constructor.
     *
     * @param \WP_Error|null $error        Set when the call failed before any response was received (DNS, timeout,
     *                                     a rejected URL…): getStatus() still reports 500 for backward
     *                                     compatibility, but getBody() is null instead of this object.
     * @param string|null    $redirectedTo The last cross-origin redirect destination followed during this call,
     *                                     if any; null when every redirect (if there was one) stayed on the
     *                                     same origin.
     */
    public function __construct(
        int $status,
        string $message = '',
        array $headers = array(),
        string|array|null $body = null,
        ?\WP_Error $error = null,
        ?string $redirectedTo = null
    ) {
        $this->status       = $status;
        $this->message      = $message;
        $this->body         = $body;
        $this->headers      = $headers;
        $this->error        = $error;
        $this->redirectedTo = $redirectedTo;
    }

    public function isInfo(): bool
    {
        return $this->getStatus() >= 100 && $this->getStatus() < 200;
    }

    public function isOk(): bool
    {
        return $this->getStatus() >= 200 && $this->getStatus() < 300;
    }

    public function isRedirect(): bool
    {
        return $this->getStatus() >= 300 && $this->getStatus() < 400;
    }

    public function isClientError(): bool
    {
        return $this->getStatus() >= 400 && $this->getStatus() < 500;
    }

    public function isServerError(): bool
    {
        return $this->getStatus() >= 500 && $this->getStatus() < 600;
    }

    public function isError(): bool
    {
        return $this->isClientError() || $this->isServerError();
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getBody(): string|array|null
    {
        return $this->body;
    }

    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * @param string $header
     * @param mixed  $default
     *
     * @return string|string[]|null
     */
    public function getHeader($header, $default = null)
    {
        $needle = strtolower($header);
        foreach ($this->headers as $name => $value) {
            if (strtolower((string) $name) === $needle) {
                return $value;
            }
        }

        return $default;
    }

    /** True when the call failed before any response was received (network error, rejected URL…). */
    public function isNetworkError(): bool
    {
        return null !== $this->error;
    }

    public function getError(): ?\WP_Error
    {
        return $this->error;
    }

    /** The last cross-origin redirect destination followed during this call, or null if there was none. */
    public function getRedirectedTo(): ?string
    {
        return $this->redirectedTo;
    }
}
