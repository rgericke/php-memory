<?php

namespace Request;

class Session implements RequestInterface
{
    /** @var array<string, mixed> */
    private array $vars;

    public function __construct()
    {
        $this->vars = $_SESSION;
    }

    public function set(string $key, mixed $value): void
    {
        $this->vars[$key] = $value;
        $_SESSION[$key] = $value;
    }

    public function unset(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function get(string $key): mixed
    {
        return $this->vars[$key] ?? null;
    }

    public function has(string $key): bool
    {
        return isset($this->vars[$key]);
    }
}