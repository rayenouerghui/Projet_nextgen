<?php
session_start();

if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id'])) {
    header('Location: connexion.php');
    exit;
}

require_once '../../controller/HistoriqueController.php';
$histCtrl = new HistoriqueController();
$history = $histCtrl->getUserFullHistory($_SESSION['user']['id']);
usort($history, fn($a, $b) => strtotime($b->getDateAction()) <=> strtotime($a->getDateAction()));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Historique d'activité - NextGen</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Exo+2:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../css/nextgen-design-system.css">
  <link rel="stylesheet" href="styles.css">
  <style>
    body {
      background: url('../../resources/gamer-ezgif.com-added-text.gif') center/cover no-repeat fixed;
      background-size: cover;
      margin: 0;
      min-height: 100vh;
      color: #e0e7ff;
      font-family: 'Exo 2', sans-serif;
    }
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(8px);
      z-index: 1;
    }
    .content { position: relative; z-index: 2; }
    .history-container {
      max-width: 800px;
      margin: 120px auto 60px;
      padding: 0 20px;
    }
    .history-box {
      background: rgba(15, 12, 41, 0.92);
      backdrop-filter: blur(16px);
      border-radius: 32px;
      padding: 50px;
      border: 1px solid rgba(139, 92, 246, 0.4);
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
    }
    .neon-text { text-shadow: 0 0 40px #8b5cf6; }
    .history-item {
      display: flex;
      align-items: center;
      gap: 18px;
      padding: 16px 0;
      border-bottom: 1px solid rgba(139, 92, 246, 0.2);
    }
    .history-icon {
      width: 54px;
      height: 54px;
      border-radius: 16px;
      display: grid;
      place-items: center;
      font-size: 1.6rem;
      flex-shrink: 0;
    }
    .icon-purchase { background: rgba(16, 185, 129, 0.2); color: #10b981; }
    .icon-login { background: rgba(99, 102, 241, 0.2); color: #6366f1; }
    .icon-signup { background: rgba(236, 72, 153, 0.2); color: #ec4899; }
    .back-btn {
      position: fixed;
      top: 30px;
      left: 30px;
      z-index: 1000;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(139, 92, 246, 0.6);
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.8rem;
      transition: all 0.4s;
      text-decoration: none;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
    }
    .back-btn:hover {
      background: rgba(139, 92, 246, 0.4);
      transform: scale(1.2);
    }
  </style>
</head>
<body>
  <div class="content">
    <a href="index.php" class="back-btn" title="Retour à l'accueil">
      <i class="bi bi-arrow-left"></i>
    </a>

    <div class="history-container">
      <div class="history-box">
        <h1 class="text-center mb-4" style="font-family: 'Orbitron', sans-serif; font-size: 2.5rem; background: linear-gradient(90deg, #8b5cf6, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; neon-text;">
          Historique d'activité
        </h1>

        <?php if (empty($history)): ?>
          <p style="text-align: center; color: #94a3b8; font-style: italic; padding: 50px 20px;">
            <i class="bi bi-inbox" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>
            Aucune activité enregistrée pour le moment.
          </p>
        <?php else: ?>
          <?php foreach ($history as $item): ?>
            <div class="history-item">
              <div class="history-icon <?= $item->getTypeAction() === 'purchase' ? 'icon-purchase' : ($item->getTypeAction() === 'login' ? 'icon-login' : 'icon-signup') ?>">
                <?= $item->getTypeAction() === 'purchase' ? '<i class="bi bi-bag-check-fill"></i>' : ($item->getTypeAction() === 'login' ? '<i class="bi bi-box-arrow-in-right"></i>' : '<i class="bi bi-person-plus-fill"></i>') ?>
              </div>
              <div>
                <strong>
                  <?= $item->getTypeAction() === 'purchase' ? htmlspecialchars($item->getDescription()) : ($item->getTypeAction() === 'login' ? 'Dernière connexion' : 'Inscription sur NextGen') ?>
                </strong><br>
                <small style="color: #94a3b8;"><?= date('d/m/Y à H\hi', strtotime($item->getDateAction())) ?></small>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>
