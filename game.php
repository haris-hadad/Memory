<?php

require_once  __DIR__ . '/classes/Card.php';
require_once  __DIR__ . '/classes/Player.php';
require_once __DIR__ . '/classes/Score.php';


session_start();


if (isset($_SESSION['card'])) {
    $card = unserialize($_SESSION['card']);
    $card->doSomething();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cards'])) {
    $username = trim($_POST['username'] ?? '');
    $pairs = (int)($_POST['pairs'] ?? 0);
    $pairs = max(3, min(12, $pairs));


    if ($username === '') {
        header('Location: index.php');
        exit;
    }

    $_SESSION['username'] = $username;
    $_SESSION['pairs'] = $pairs;
    $_SESSION['cards'] = Card::generateAllCards($pairs);
    $_SESSION['found'] = [];
    $_SESSION['revealed'] = [];
    $_SESSION['clicks'] = 0;
}

$cards = $_SESSION['cards'] ?? [];
$found = $_SESSION['found'] ?? [];
$revealed = $_SESSION['revealed'] ?? [];
$clicks = $_SESSION['clicks'] ?? 0;
$pairs = $_SESSION['pairs'] ?? 3;

if (isset($_GET['card'])) {
    $index = (int) $_GET['card'];

    if (!array_key_exists($index, $cards)) {

    } else {
  
        if (!in_array($index, $found, true) && !in_array($index, $revealed, true)) {
            $revealed[] = $index;
            $clicks++;
        }

    
        if (count($revealed) === 2) {
            $c1 = $cards[$revealed[0]];
            $c2 = $cards[$revealed[1]];

            if ($c1->getId() === $c2->getId()) {
             
                $found = array_merge($found, $revealed);
            }
        
            $revealed = [];
        }
    }

 
    $_SESSION['revealed'] = $revealed;
    $_SESSION['found'] = $found;
    $_SESSION['clicks'] = $clicks;

    header('Location: game.php');
    exit;
}

$gameOver = (count($found) === count($cards) && count($cards) > 0);
// var_dump($cards);

if ($gameOver) {

    try {
        $player = Player::findOrCreate($_SESSION['username']);
        Score::save($player->getId(), $pairs, $clicks);
    } catch (Exception $e) {

        error_log("Erreur sauvegarde score : " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Memory PHP</title>
<style>
body { font-family: Arial, sans-serif; text-align: center; background:#f7f7f7; }
.board { display: grid; gap:10px; justify-content:center; margin:20px auto; }
.card img { width:100px; height:100px; display:block; border-radius:6px; box-shadow:0 2px 6px rgba(0,0,0,0.15); }
.info { margin:10px 0; }
.controls a { margin:0 8px; display:inline-block; }
</style>
</head>
<body>
<h1>Memory PHP</h1>
<p class="info">Joueur : <strong><?= htmlspecialchars($_SESSION['username'] ?? '—') ?></strong> — Clics : <strong><?= (int)$clicks ?></strong></p>

<?php if ($gameOver): ?>
    <h2>Bravo ! Tu as gagné en <?= (int)$clicks ?> essais</h2>
    <p class="controls">
        <a href="index.php">Rejouer</a> |
        <a href="leaderboard.php">Voir le classement</a> |
        <a href="player.php">Voir profil</a>
    </p>
<?php else: ?>
    <?php
    $total = count($cards);
    $cols = ceil(sqrt($total));
    if ($cols <= 0) $cols = 3;
    ?>
    <div class="board" style="grid-template-columns: repeat(<?= $cols ?>, 100px); width: <?= $cols*110 ?>px;">
        <?php foreach ($cards as $i => $card): 
            $isVisible = in_array($i, $found, true) || in_array($i, $revealed, true);
            $imgSrc = $isVisible ? $card->getImage() : 'assets/img/back.jpg';
        ?>
            <div class="card">
                <a href="?card=<?= $i ?>">
                    <img src="<?= htmlspecialchars($imgSrc) ?>" alt="Carte <?= $i ?>">
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <p class="controls">
        <a href="index.php">Abandonner / Recommencer</a>
        <a href="leaderboard.php">Voir le classement</a>
    </p>
<?php endif; ?>
</body>
</html>