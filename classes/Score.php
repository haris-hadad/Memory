<?php
require_once __DIR__ . '/Database.php';

class Score {
    public static function save(int $playerId, int $pairs, int $clicks): void {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO scores (player_id, pairs, clicks) VALUES (?, ?, ?)");
        $stmt->execute([$playerId, $pairs, $clicks]);
    }

    public static function getTop10(): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("
            SELECT p.username, s.clicks, s.pairs, s.played_at
            FROM scores s
            JOIN players p ON p.id = s.player_id
            ORDER BY s.clicks ASC, s.played_at ASC
            LIMIT 10
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getByPlayer(int $playerId): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM scores WHERE player_id = ? ORDER BY played_at DESC");
        $stmt->execute([$playerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}