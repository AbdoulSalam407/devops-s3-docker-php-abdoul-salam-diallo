<?php
$version = getenv("APP_VERSION") ?: "1.0.0";
$hostname = gethostname();
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>TP Docker PHP</title>
<style>body{font-family:Arial;margin:3rem;line-height:1.5}
code{background:#eee;padding:.2rem}</style>
</head>
<body>
<h1>Mon application PHP conteneurisée avec Apache — v1.1.0</h1>
<p>Version applicative : <strong><?= htmlspecialchars($version) ?></strong></p>
<p>Conteneur : <code><?= htmlspecialchars($hostname) ?></code></p>
<p>Date du serveur : <?= date("Y-m-d H:i:s") ?></p>
<p>Version PHP : <?= phpversion() ?></p>
</body>
</html>
