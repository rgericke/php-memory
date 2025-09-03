<?php

namespace Game;

class Row
{
    private int $maxCards;

    private int $yPos;

    /** @var Card[] */
    private array $cards;

    public function __construct(int $yPos, int $maxFields)
    {
        $this->yPos = $yPos;
        $this->maxCards = $maxFields;
        $this->cards = [];
    }

    public function getMaxCards(): int
    {
        return $this->maxCards;
    }

    public function getYPos(): int
    {
        return $this->yPos;
    }

    public function setYPos(int $yPos): void
    {
        $this->yPos = $yPos;
    }

    public function getCards(): array
    {
        return $this->cards;
    }

    /** @throws CardNotFoundException */
    public function getCard(int $xPos): Card
    {
        if (!isset($this->cards[$xPos])) {
            throw new CardNotFoundException("Field at position {$xPos}, {$this->yPos} not found");
        }

        return $this->cards[$xPos];
    }

    /** @param Card[] $cards */
    public function setCards(array $cards): void
    {
        $this->cards = [];
        foreach ($cards as $field) {
            $this->cards[$field->getXPos()] = $field;
        }
    }

    public function addField(Card $field): void
    {
        if (\count($this->cards) >= $this->getMaxCards()) {
            throw new MaxFieldsExceededException("Max fields for row {$this->yPos} exceeded");
        }

        $this->cards[$field->getXPos()] = $field;
    }
}