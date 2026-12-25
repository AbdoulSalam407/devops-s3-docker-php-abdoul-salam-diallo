<?php
$version = getenv("APP_VERSION") ?: "1.1.1";
$hostname = gethostname();
$uptime = date("Y-m-d H:i:s");
$php_version = phpversion();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DevOps App — v<?= htmlspecialchars($version) ?></title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
      min-height: 100vh;
      color: #fff;
      padding: 20px;
    }

    .container {
      max-width: 900px;
      margin: 0 auto;
    }

    /* HEADER */
    header {
      text-align: center;
      padding: 60px 20px 40px;
    }

    .badge {
      display: inline-block;
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 50px;
      padding: 6px 18px;
      font-size: 0.8rem;
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 20px;
      backdrop-filter: blur(10px);
    }

    h1 {
      font-size: clamp(1.8rem, 5vw, 3rem);
      font-weight: 700;
      background: linear-gradient(90deg, #a78bfa, #60a5fa, #34d399);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 15px;
      line-height: 1.2;
    }

    .subtitle {
      color: rgba(255,255,255,0.6);
      font-size: 1rem;
      margin-bottom: 10px;
    }

    .version-pill {
      display: inline-block;
      background: linear-gradient(90deg, #7c3aed, #2563eb);
      border-radius: 50px;
      padding: 8px 24px;
      font-size: 0.9rem;
      font-weight: 600;
      margin-top: 10px;
      box-shadow: 0 4px 20px rgba(124, 58, 237, 0.4);
    }

    /* CARDS GRID */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin: 40px 0;
    }

    .card {
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 16px;
      padding: 24px;
      backdrop-filter: blur(10px);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }

    .card-icon {
      font-size: 2rem;
      margin-bottom: 12px;
    }

    .card-label {
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      color: rgba(255,255,255,0.4);
      margin-bottom: 6px;
    }

    .card-value {
      font-size: 1rem;
      font-weight: 600;
      color: #fff;
      word-break: break-all;
    }

    .card-value.highlight {
      background: linear-gradient(90deg, #a78bfa, #60a5fa);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      font-size: 1.1rem;
    }

    /* STATUS */
    .status-section {
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 16px;
      padding: 24px;
      margin-bottom: 20px;
      backdrop-filter: blur(10px);
    }

    .status-title {
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      color: rgba(255,255,255,0.4);
      margin-bottom: 16px;
    }

    .status-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .status-row:last-child { border-bottom: none; }

    .status-name {
      font-size: 0.9rem;
      color: rgba(255,255,255,0.7);
    }

    .status-ok {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 0.85rem;
      color: #34d399;
      font-weight: 600;
    }

    .dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #34d399;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.5; transform: scale(1.3); }
    }

    /* LINKS */
    .links {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      margin: 20px 0;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 24px;
      border-radius: 50px;
      font-size: 0.9rem;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .btn-primary {
      background: linear-gradient(90deg, #7c3aed, #2563eb);
      color: #fff;
      box-shadow: 0 4px 20px rgba(124, 58, 237, 0.3);
    }

    .btn-primary:hover {
      box-shadow: 0 8px 30px rgba(124, 58, 237, 0.5);
      transform: translateY(-2px);
    }

    .btn-secondary {
      background: rgba(255,255,255,0.1);
      color: #fff;
      border: 1px solid rgba(255,255,255,0.2);
    }

    .btn-secondary:hover {
      background: rgba(255,255,255,0.15);
      transform: translateY(-2px);
    }

    /* FOOTER */
    footer {
      text-align: center;
      padding: 40px 20px;
      color: rgba(255,255,255,0.3);
      font-size: 0.85rem;
    }

    footer span {
      color: #a78bfa;
    }

    /* RESPONSIVE */
    @media (max-width: 480px) {
      header { padding: 40px 10px 20px; }
      .grid { grid-template-columns: 1fr 1fr; }
      .links { justify-content: center; }
    }
  </style>
</head>
<body>
  <div class="container">

    <!-- HEADER -->
    <header>
      <div class="badge">🐳 DevOps · Semaine 3</div>
      <h1>Application PHP<br>Conteneurisée</h1>
      <p class="subtitle">Apache · Docker · Fly.io</p>
      <div class="version-pill">🚀 Version <?= htmlspecialchars($version) ?></div>
    </header>

    <!-- CARDS -->
    <div class="grid">
      <div class="card">
        <div class="card-icon">📦</div>
        <div class="card-label">Version</div>
        <div class="card-value highlight"><?= htmlspecialchars($version) ?></div>
      </div>
      <div class="card">
        <div class="card-icon">🖥️</div>
        <div class="card-label">Conteneur</div>
        <div class="card-value"><?= htmlspecialchars($hostname) ?></div>
      </div>
      <div class="card">
        <div class="card-icon">🐘</div>
        <div class="card-label">PHP</div>
        <div class="card-value"><?= htmlspecialchars($php_version) ?></div>
      </div>
      <div class="card">
        <div class="card-icon">🕐</div>
        <div class="card-label">Serveur</div>
        <div class="card-value"><?= htmlspecialchars($uptime) ?></div>
      </div>
    </div>

    <!-- STATUS -->
    <div class="status-section">
      <div class="status-title">⚡ État des services</div>
      <div class="status-row">
        <span class="status-name">Apache HTTP Server</span>
        <span class="status-ok"><span class="dot"></span> Opérationnel</span>
      </div>
      <div class="status-row">
        <span class="status-name">PHP Engine</span>
        <span class="status-ok"><span class="dot"></span> Opérationnel</span>
      </div>
      <div class="status-row">
        <span class="status-name">Docker Container</span>
        <span class="status-ok"><span class="dot"></span> Running</span>
      </div>
      <div class="status-row">
        <span class="status-name">Health Check</span>
        <span class="status-ok"><span class="dot"></span> OK</span>
      </div>
    </div>

    <!-- LINKS -->
    <div class="links">
      <a href="/health.php" class="btn btn-primary">❤️ Health Check</a>
      <a href="/info.php" class="btn btn-secondary">ℹ️ Informations</a>
    </div>

    <!-- FOOTER -->
    <footer>
      Déployé par <span>Abdoul Salam DIALLO</span> ·
      DevOps S3 · D-CLIC / OIF 2026 · v1.1.1
      <span>Fly.io</span>
    </footer>

  </div>
</body>
</html>
