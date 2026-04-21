<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Voitures — SuperCar</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php
session_start();
require_once '../config/db.php';
$pdo = getDB();

$stmt = $pdo->query("SELECT * FROM marques WHERE actif = 1 ORDER BY nom ASC");
$marques = $stmt->fetchAll();

$voituresParMarque = [];
foreach ($marques as $marque) {
    $stmt2 = $pdo->prepare("SELECT * FROM voitures WHERE marque_id = ? AND actif = 1 LIMIT 3");
    $stmt2->execute([$marque['id']]);
    $voituresParMarque[$marque['id']] = $stmt2->fetchAll();
}
?>

<nav class="navbar">
  <a class="nav-logo" href="index.php">SUPER<span>CAR</span></a>
  <ul class="nav-links">
    <li><a href="index.php">Accueil</a></li>
    <li><a href="voitures.php" class="active">Voitures</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
  <div class="nav-right">
    <?php if (isset($_SESSION['client_id'])): ?>
      <span class="nav-user">👤 <?= htmlspecialchars($_SESSION['client_prenom']) ?></span>
      <a href="logout.php" class="nav-btn-ghost">Déconnexion</a>
    <?php else: ?>
      <a href="login.php" class="nav-btn-ghost">Connexion</a>
      <a href="register.php" class="nav-cta">S'inscrire</a>
    <?php endif; ?>
  </div>
</nav>

<div class="page-header">
  <div class="page-header-inner">
    <div class="section-eyebrow">Notre Catalogue</div>
    <h1 class="section-title">NOS <em>VOITURES</em><br>DISPONIBLES</h1>
  </div>
  <div class="page-header-sub">Import direct de Japon, Allemagne & USA<br>Livraison depuis nos 4 entrepôts</div>
</div>

<div class="catalogue-wrap">

<?php foreach ($marques as $marque):
  $voitures = $voituresParMarque[$marque['id']];
?>
  <section class="marque-section">
    <div class="marque-header">
      <div class="marque-header-left">
        <div class="marque-pays"><?= htmlspecialchars($marque['pays_origine']) ?></div>
        <h2 class="marque-name"><?= htmlspecialchars($marque['nom']) ?></h2>
        <p class="marque-desc"><?= htmlspecialchars($marque['description']) ?></p>
      </div>
      <div class="marque-count"><?= count($voitures) ?> modèles</div>
    </div>

    <div class="cars-row">
      <?php foreach ($voitures as $v): ?>
      <div class="car-card" data-voiture-id="<?= $v['id'] ?>">
        <div class="car-img-wrap">
          <div class="car-img-inner">
            <?php if (!empty($v['image_url'])): ?>
              <img src="../<?= htmlspecialchars($v['image_url']) ?>"
                   alt="<?= htmlspecialchars($v['modele']) ?>"
                   onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
              <div class="car-placeholder-img" style="display:none;">
                <?php
                $emojis = ['Berline'=>'🚗','SUV'=>'🚙','Sport'=>'🏎️','Électrique'=>'⚡'];
                echo $emojis[$v['categorie']] ?? '🚗';
                ?>
              </div>
            <?php else: ?>
              <div class="car-placeholder-img">
                <?php
                $emojis = ['Berline'=>'🚗','SUV'=>'🚙','Sport'=>'🏎️','Électrique'=>'⚡'];
                echo $emojis[$v['categorie']] ?? '🚗';
                ?>
              </div>
            <?php endif; ?>
          </div>
          <?php if ($v['badge']): ?>
            <div class="car-badge"><?= htmlspecialchars($v['badge']) ?></div>
          <?php endif; ?>
          <div class="car-hover-overlay">
            <a href="<?= isset($_SESSION['client_id']) ? 'essai.php?voiture=' . $v['id'] : 'login.php?redirect=essai&voiture=' . $v['id'] ?>"
               class="btn-overlay-essai">
              Faire un Essai →
            </a>
          </div>
        </div>
        <div class="car-info">
          <div class="car-brand-tag"><?= htmlspecialchars($marque['nom']) ?></div>
          <div class="car-model"><?= htmlspecialchars($v['modele']) ?></div>
          <div class="car-year-cat"><?= $v['annee'] ?> · <?= $v['categorie'] ?></div>
          <div class="car-specs-row">
            <div class="car-spec">
              <span class="spec-val"><?= $v['chevaux'] ?></span>
              <span class="spec-key">ch</span>
            </div>
            <div class="car-spec">
              <span class="spec-val"><?= htmlspecialchars($v['carburant']) ?></span>
            </div>
            <div class="car-spec">
              <span class="spec-val"><?= htmlspecialchars($v['couleur']) ?></span>
            </div>
          </div>
          <div class="car-price-row">
            <div class="car-price">Rs <?= number_format($v['prix'], 0, ',', ' ') ?></div>
            <a href="<?= isset($_SESSION['client_id']) ? 'essai.php?voiture=' . $v['id'] : 'login.php?redirect=essai&voiture=' . $v['id'] ?>"
               class="btn-essai-card">
              🔑 Essai
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
<?php endforeach; ?>

</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>