<?php

namespace Request;

class Query implements RequestInterface
{
    /** @var array<string, mixed> */
    private array $vars;

    public function __construct()
    {
        $this->vars = $_GET;
    }

    public function get(string $key): mixed
    {
        return $this->vars[$key];
    }

    public function set(string $key, mixed $value): void
    {
        return;
    }

    public function has(string $key): bool
    {
        return isset($this->vars[$key]);
    }
}