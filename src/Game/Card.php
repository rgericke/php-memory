<?php

namespace Game;

class Card
{
    private int $xPos;
    private string $value;
    private bool $isOpen = false;
    private bool $isMatched = false;

    /**
     * @param int $xPos
     * @param string $value
     */
    public function __construct(int $xPos, string $value)
    {
        $this->xPos = $xPos;
        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function getXPos(): int
    {
        return $this->xPos;
    }

    public function isOpen(): bool
    {
        return $this->isOpen;
    }

    public function setIsOpen(bool $isOpen): void
    {
        $this->isOpen = $isOpen;
    }

    public function isMatched(): bool
    {
        return $this->isMatched;
    }

    public function setIsMatched(bool $isMatched): void
    {
        $this->isMatched = $isMatched;
    }
}