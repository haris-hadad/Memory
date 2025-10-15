<?php
require_once __DIR__ . '/Database.php';

class Player {
    private int $id;
    public string $username;
    public function getId(): int {
    return $this->id;
}

public function getUsername(): string {
    return $this->username;
}


    public function __construct(int $id, string $username) {
        $this->id = $id;
        $this->username = $username;
    }

    public static function findOrCreate(string $username): Player {
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("SELECT * FROM players WHERE username = ?");
        $stmt->execute([$username]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Player($row['id'], $row['username']);
        }

        $stmt = $pdo->prepare("INSERT INTO players (username) VALUES (?)");
        $stmt->execute([$username]);
        return new Player((int)$pdo->lastInsertId(), $username);
    }

    public function saveScore(int $pairs, int $clicks) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO scores (player_id, pairs, clicks) VALUES (?, ?, ?)");
        $stmt->execute([$this->id, $pairs, $clicks]);
    }

    public function getBestScores(): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM scores WHERE player_id = ? ORDER BY clicks ASC LIMIT 10");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}