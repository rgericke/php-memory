<?php

namespace Game;

use Request\Globals;

class Board
{
    public const SESSION_KEY = 'board';
    public const SESSION_ROWS = 'board_rows';
    public const SESSION_TRIES = 'board_tries';
    public const SESSION_FOUND = 'board_found';

    public const REQUEST_OPEN = 'open';
    public const REQUEST_RESET = 'reset';
    public const REQUEST_CLOSE = 'close';

    /** @var string[] */
    private array $pairs = [
        'A', 'B', 'C', 'D', 'E',
        'F', 'G', 'H', 'I', 'J',
        'K', 'L', 'M', 'N', 'O',
        'P', 'Q', 'R', 'S', 'T',
        'U',
    ];

    /** @var string[] */
    private array $cards;

    /** @var Row[] */
    private array $rows;

    private int $tries = 0;

    private int $found = 0;

    private bool $isLocked;

    private ?string $error = null;

    private ?string $success = null;

    public function __construct(
        private readonly Globals $globals
    ) {
        $this->isLocked = false;
        $this->rows = [];
        $this->init();
        $this->checkRequest();
    }

    public function draw(): void
    {
        $board = $this;
        include __DIR__ . '/../../templates/game.html.php';
    }

    /** @throws RowNotFoundException */
    public function getRow(int $posY): Row
    {
        if (!isset($this->rows[$posY])) {
            throw new RowNotFoundException("Row {$posY} does not exist");
        }

        return $this->rows[$posY];
    }

    public function getRows(): array
    {
        return $this->rows;
    }

    public function getTries(): int
    {
        return $this->tries;
    }

    public function getFound(): int
    {
        return $this->found;
    }

    public function isLocked(): bool
    {
        return $this->isLocked;
    }

    public function getError(): ?string
    {
        return $this->error;
    }

    public function getSuccess(): ?string
    {
        return $this->success;
    }

    public function addRow(Row $row): void
    {
        $this->rows[$row->getYPos()] = $row;
    }

    protected function init(): void
    {
        $session = $this->globals->getSession();

        if (!$session->has(self::SESSION_KEY)) {
            $this->cards = array_merge($this->pairs, $this->pairs);
            shuffle($this->cards);

            $this->create();

            $this->updateRows();
            $this->updateTries();
            $this->updateFound();
            $session->set(self::SESSION_KEY, 1);
            return;
        }

        $this->rows = unserialize($session->get(self::SESSION_ROWS));
        $this->tries = $session->get(self::SESSION_TRIES);
        $this->found = $session->get(self::SESSION_FOUND);
    }

    protected function checkRequest(): void
    {
        $query = $this->globals->getQuery();

        if ($query->has(self::REQUEST_RESET)) {
            $this->reset();
            header("Location: /");
            exit();
        }

        if ($query->has(self::REQUEST_CLOSE)) {
            $this->closeOpenCards();
            $this->updateRows();
            return;
        }

        if (!$query->has(self::REQUEST_OPEN)) {
            return;
        }

        [$posY, $posX] = explode(',', $query->get(self::REQUEST_OPEN));
        $this->openCard($posX, $posY);
    }

    protected function openCard(int $posX, int $posY): void
    {
        try {
            $card = $this->getRow($posY)->getCard($posX);
        } catch (CardNotFoundException $e) {
            $this->error = 'Diese Karte existiert nicht!';
        } catch (RowNotFoundException $e) {
            $this->error = 'Diese Zeile existiert nicht!';
        }
        if (null !== $this->error) {
            return;
        }

        $openCard = $this->getFirstOpenCard();

        $card->setIsOpen(true);

        if ($openCard instanceof Card) {
            $this->tries++;

            if ($openCard->getValue() === $card->getValue()) {
                $openCard->setIsMatched(true);
                $card->setIsMatched(true);
                $this->found++;
                $openCard->setIsOpen(false);
                $card->setIsOpen(false);
            } else {
                $this->isLocked = true;
                $this->error = 'Leider kein Treffer! <a href="/?close=1">Neuer Versuch</a>';
            }
        }

        if ($this->found === \count($this->pairs)) {
            $this->success = "Gewonnen in {$this->tries} Zügen!";
        }

        $this->updateRows();
        $this->updateTries();
        $this->updateFound();
    }

    protected function getFirstOpenCard(): ?Card
    {
        foreach ($this->rows as $row) {
            foreach ($row->getCards() as $card) {
                if ($card->isOpen()) {
                    return $card;
                }
            }
        }

        return null;
    }

    protected function closeOpenCards(): void
    {
        $open = $this->getFirstOpenCard();
        if (null === $open) {
            return;
        }
        $open->setIsOpen(false);
        $this->closeOpenCards();
    }

    protected function create(): void
    {
        [$rows, $cols] = $this->getBoardDimensions(count($this->cards));

        $card = 0;
        for ($i = 0; $i < $rows; $i++) {
            $row = new Row($i, $cols);
            for ($c = 0; $c < $cols; $c++) {
                $field = new Card($c, $this->cards[$card++]);
                $row->addField($field);
            }

            $this->addRow($row);
        }
    }

    /** @return int[] */
    protected function getBoardDimensions(int $numCards): array
    {
        $bestRows = 1;
        $bestCols = $numCards;
        $minDiff = $numCards - 1;

        for ($rows = 1; $rows <= sqrt($numCards); $rows++) {
            if ($numCards % $rows === 0) {
                $cols = $numCards / $rows;
                $diff = abs($cols - $rows);
                if ($diff < $minDiff) {
                    $bestRows = $rows;
                    $bestCols = $cols;
                    $minDiff = $diff;
                }
            }
        }

        return [$bestRows, $bestCols];
    }

    protected function updateRows(): void
    {
        $this->globals->getSession()->set(self::SESSION_ROWS, serialize($this->rows));
    }

    protected function updateTries(): void
    {
        $this->globals->getSession()->set(self::SESSION_TRIES, $this->tries);
    }

    protected function updateFound(): void
    {
        $this->globals->getSession()->set(self::SESSION_FOUND, $this->found);
    }

    protected function reset(): void
    {
        $session = $this->globals->getSession();
        $session->unset(self::SESSION_KEY);
        $this->rows = [];
        $this->tries = 0;
        $this->found = 0;

        $this->updateRows();
        $this->updateFound();
        $this->updateTries();
    }
}