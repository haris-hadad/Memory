<?php
require_once 'Card.php';

class Game {
    private array $cards;

    public function __construct(int $pairs) {
        $this->cards = Card::generateAllCards($pairs);
    }

    public function getCards(): array {
        return $this->cards;
    }
}