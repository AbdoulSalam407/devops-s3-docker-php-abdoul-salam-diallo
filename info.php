<?php
header("Content-Type: text/html; charset=utf-8");
$version = getenv("APP_VERSION") ?: "1.0.0";
?>
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><title>Info</title></head>
<body>
<h1>Informations sur l application</h1>
<p>Version : <?= htmlspecialchars($version) ?></p>
<p>PHP : <?= phpversion() ?></p>
<p>Serveur : <?= $_SERVER['SERVER_SOFTWARE'] ?></p>
</body>
</html>
