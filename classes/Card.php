<?php
class Card {
    private int $id;
    private string $image;

    public function __construct(int $id) {
        $this->id = $id;
        $this->image = "assets/img/card{$id}.jpg";
    }

    public function getId(): int {
        return $this->id;
    }

    public function getImage(): string {
        return $this->image;
    }

    public static function generateAllCards(int $pairs): array {
        $pairs = max(2, min(6, $pairs));
        $cards = [];
        for ($i = 1; $i <= $pairs; $i++) {
            $cards[] = new Card($i);
            $cards[] = new Card($i);
        }
        shuffle($cards);
        return $cards;
    }
}