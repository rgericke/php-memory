<?php

namespace Request;

interface RequestInterface
{
    public function get(string $key): mixed;

    public function set(string $key, mixed $value): void;

    public function has(string $key): bool;
}