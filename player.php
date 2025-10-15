<?php

require_once __DIR__ . '/classes/Player.php';

session_start();

if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

$player = Player::findOrCreate($_SESSION['username']);
?>


<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Profil de <?= htmlspecialchars($player->getUsername()) ?></title>
</head>
<body>
<h1>Profil de <?= htmlspecialchars($player->username) ?></h1>

<h2>Meilleurs scores</h2>
<table border="1">
    <tr>
        <th>Reussite</th>
        <th>Nombers de fois Rater</th>
        <th>Date</th>
    </tr>
    <?php foreach ($player->getBestScores() as $i => $score): ?>
    <tr>
        <td><?= $score['pairs'] ?></td>
        <td><?= $score['clicks'] ?></td>
        <td><?= $score['played_at'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<a href="game.php">Rejouer</a>
</body>
</html>