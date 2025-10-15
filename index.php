<?php

session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Memory PHP</title>
</head>
<body>
<h1>Memory PHP</h1>
<form action="game.php" method="post">
    <label>Nom du joueur :</label>
    <input type="text" name="username" required>
    <label>Nombre de paires :</label>
    <input type="number" name="pairs" min="3" max="12" value="3" required>
    <button type="submit">Jouer</button>
</form>
</body>
</html>