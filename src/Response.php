<?php

namespace WonderWp\Component\Http;

class Response
{
    /** @var int */
    protected $status;
    /** @var string */
    protected $message;
    /** @var null|string */
    protected $body;
    /** @var array */
    protected $headers;
    /** @var \WP_Error|null */
    protected $error;
    /** @var string|null */
    protected $redirectedTo;

    /**
     * Response constructor.
     *
     * @param int            $status
     * @param string         $message
     * @param array          $headers
     * @param null|string    $body
     * @param \WP_Error|null $error        Set when the call failed before any response was received (DNS, timeout,
     *                                     a rejected URL…): getStatus() still reports 500 for backward
     *                                     compatibility, but getBody() is null instead of this object.
     * @param string|null    $redirectedTo The last cross-origin redirect destination followed during this call,
     *                                     if any; null when every redirect (if there was one) stayed on the
     *                                     same origin.
     */
    public function __construct($status, $message = '', array $headers = array(), $body = null, ?\WP_Error $error = null, ?string $redirectedTo = null)
    {
        $this->status       = $status;
        $this->message      = $message;
        $this->body         = $body;
        $this->headers      = $headers;
        $this->error        = $error;
        $this->redirectedTo = $redirectedTo;
    }

    /**
     * @return bool
     */
    public function isInfo()
    {
        return $this->getStatus() >= 100 && $this->getStatus() < 200;
    }

    /**
     * @return bool
     */
    public function isOk()
    {
        return $this->getStatus() >= 200 && $this->getStatus() < 300;
    }

    /**
     * @return bool
     */
    public function isRedirect()
    {
        return $this->getStatus() >= 300 && $this->getStatus() < 400;
    }

    /**
     * @return bool
     */
    public function isClientError()
    {
        return $this->getStatus() >= 400 && $this->getStatus() < 500;
    }

    /**
     * @return bool
     */
    public function isServerError()
    {
        return $this->getStatus() >= 500 && $this->getStatus() < 600;
    }

    /**
     * @return bool
     */
    public function isError()
    {
        return $this->isClientError() || $this->isServerError();
    }

    /**
     * @return int
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * @return string
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * @return null|string
     */
    public function getBody()
    {
        return $this->body;
    }

    /**
     * @return array
     */
    public function getHeaders()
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
