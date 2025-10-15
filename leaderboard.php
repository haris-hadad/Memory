<?php
require_once __DIR__ . '/classes/Score.php';
$top = Score::getTop10();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Classement</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h1>Classement des 10 meilleurs joueurs</h1>
<table>
<tr><th>Joueur</th><th>Réussite</th><th>Nombre de fois raté</th><th>Date</th></tr>
<?php foreach ($top as $row): ?>
<tr>
    <td><?= htmlspecialchars($row['username']); ?></td>
    <td><?= $row['pairs']; ?></td>
    <td><?= $row['clicks']; ?></td>
    <td><?= $row['played_at']; ?></td>
</tr>
<?php endforeach; ?>
</table>
<a href="index.php">Retour</a>
</body>
</html>