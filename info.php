<?php
$version = getenv("APP_VERSION") ?: "1.1.1";
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Info — DevOps App</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
      min-height: 100vh;
      color: #fff;
      padding: 40px 20px;
    }

    .container {
      max-width: 700px;
      margin: 0 auto;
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
      font-size: clamp(1.5rem, 4vw, 2.5rem);
      font-weight: 700;
      background: linear-gradient(90deg, #a78bfa, #60a5fa);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 30px;
    }

    .info-card {
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 16px;
      padding: 24px;
      margin-bottom: 16px;
      backdrop-filter: blur(10px);
    }

    .section-title {
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      color: rgba(255,255,255,0.4);
      margin-bottom: 16px;
    }

    .info-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 0;
      border-bottom: 1px solid rgba(255,255,255,0.05);
      font-size: 0.95rem;
      gap: 10px;
    }

    .info-row:last-child { border-bottom: none; }

    .info-label {
      color: rgba(255,255,255,0.5);
      flex-shrink: 0;
    }

    .info-value {
      color: #a78bfa;
      font-weight: 600;
      text-align: right;
      word-break: break-all;
    }

    .info-value.green { color: #34d399; }

    .dot {
      display: inline-block;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #34d399;
      margin-right: 6px;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.5; transform: scale(1.3); }
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-top: 24px;
      padding: 12px 24px;
      background: linear-gradient(90deg, #7c3aed, #2563eb);
      border-radius: 50px;
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      box-shadow: 0 4px 20px rgba(124, 58, 237, 0.3);
    }

    .back-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 30px rgba(124, 58, 237, 0.5);
    }

    footer {
      text-align: center;
      margin-top: 40px;
      color: rgba(255,255,255,0.2);
      font-size: 0.8rem;
    }

    footer span { color: #a78bfa; }

    @media (max-width: 480px) {
      .info-row { flex-direction: column; align-items: flex-start; }
      .info-value { text-align: left; }
    }
  </style>
</head>
<body>
  <div class="container">

    <div class="badge">ℹ️ Informations système</div>
    <h1>Détails de l'application</h1>

    <!-- APPLICATION -->
    <div class="info-card">
      <div class="section-title">📦 Application</div>
      <div class="info-row">
        <span class="info-label">Version</span>
        <span class="info-value"><?= htmlspecialchars($version) ?></span>
      </div>
      <div class="info-row">
        <span class="info-label">Statut</span>
        <span class="info-value green"><span class="dot"></span>En ligne</span>
      </div>
      <div class="info-row">
        <span class="info-label">Date serveur</span>
        <span class="info-value"><?= date("Y-m-d H:i:s") ?></span>
      </div>
    </div>

    <!-- ENVIRONNEMENT -->
    <div class="info-card">
      <div class="section-title">🛠️ Environnement</div>
      <div class="info-row">
        <span class="info-label">Version PHP</span>
        <span class="info-value"><?= phpversion() ?></span>
      </div>
      <div class="info-row">
        <span class="info-label">Serveur web</span>
        <span class="info-value"><?= htmlspecialchars($_SERVER['SERVER_SOFTWARE']) ?></span>
      </div>
      <div class="info-row">
        <span class="info-label">Système</span>
        <span class="info-value"><?= PHP_OS ?></span>
      </div>
      <div class="info-row">
        <span class="info-label">Architecture</span>
        <span class="info-value"><?= PHP_INT_SIZE === 8 ? '64-bit' : '32-bit' ?></span>
      </div>
    </div>

    <!-- DÉPLOIEMENT -->
    <div class="info-card">
      <div class="section-title">🚀 Déploiement</div>
      <div class="info-row">
        <span class="info-label">Plateforme</span>
        <span class="info-value">Fly.io</span>
      </div>
      <div class="info-row">
        <span class="info-label">Registry</span>
        <span class="info-value">Docker Hub</span>
      </div>
      <div class="info-row">
        <span class="info-label">CI/CD</span>
        <span class="info-value">GitHub Actions</span>
      </div>
    </div>

    <a href="/" class="back-btn">← Retour à l'accueil</a>

    <footer>
      <span>Abdoul Salam DIALLO</span> · DevOps S3 · D-CLIC / OIF 2026
    </footer>

  </div>
</body>
</html>
