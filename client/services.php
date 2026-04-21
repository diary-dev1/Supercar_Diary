<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Services — SuperCar</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php
session_start();
require_once '../config/db.php';
$pdo = getDB();
$services = $pdo->query("SELECT * FROM services WHERE actif = 1 ORDER BY id ASC")->fetchAll();
?>

<nav class="navbar">
  <a class="nav-logo" href="index.php">SUPER<span>CAR</span></a>
  <ul class="nav-links">
    <li><a href="index.php">Accueil</a></li>
    <li><a href="voitures.php">Voitures</a></li>
    <li><a href="services.php" class="active">Services</a></li>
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
    <div class="section-eyebrow">Ce que nous offrons</div>
    <h1 class="section-title">NOS <em>SERVICES</em></h1>
  </div>
  <div class="page-header-sub">Des solutions pensées pour vous<br>accompagner avant et après l'achat</div>
</div>

<!-- Service phare -->
<div class="services-grid-wrap">
  <div class="services-featured">
    <div class="sf-tag">Service Phare</div>
    <div class="sf-icon">💳</div>
    <h2 class="sf-title">Financement & Crédit Auto</h2>
    <p class="sf-desc">SuperCar vous accompagne dans le financement de votre véhicule. Solutions personnalisées avec nos partenaires bancaires agréés à l'Île Maurice.</p>
    <ul class="sf-list">
      <li>Crédit auto dès 2.5% / an</li>
      <li>Remboursement sur 12 à 60 mois</li>
      <li>Apport initial flexible</li>
      <li>Réponse sous 48h</li>
      <li>Assurance auto incluse disponible</li>
    </ul>
    <a href="contact.php" class="btn-primary" style="margin-top:32px; display:inline-flex; gap:10px; align-items:center;">Demander un Devis →</a>
  </div>

  <div class="services-cards">
    <?php if ($services): ?>
      <?php foreach ($services as $s): ?>
      <div class="service-mini-card">
        <div class="service-mini-icon"><?= htmlspecialchars($s['icone']) ?></div>
        <div class="service-mini-title"><?= htmlspecialchars($s['titre']) ?></div>
        <div class="service-mini-desc"><?= htmlspecialchars($s['description']) ?></div>
      </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="service-mini-card">
        <div class="service-mini-icon">🔧</div>
        <div class="service-mini-title">Maintenance & SAV</div>
        <div class="service-mini-desc">Service après-vente complet par techniciens certifiés.</div>
      </div>
      <div class="service-mini-card">
        <div class="service-mini-icon">🛡️</div>
        <div class="service-mini-title">Garantie Étendue</div>
        <div class="service-mini-desc">Protection jusqu'à 3 ans sur toutes nos voitures neuves.</div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Pourquoi nous choisir -->
<section style="padding: 80px 56px; background: var(--charcoal); border-top: 1px solid rgba(255,255,255,0.05);">
  <div style="max-width:860px; margin:0 auto; text-align:center;">
    <div class="section-eyebrow" style="justify-content:center;">Nos engagements</div>
    <h2 class="section-title" style="margin-bottom:48px;">POURQUOI <em>NOUS CHOISIR</em></h2>
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:2px;">
      <div style="background:var(--dark); padding:40px 32px;">
        <div style="font-size:36px; margin-bottom:16px;">🏆</div>
        <div style="font-family:'Barlow Condensed',sans-serif; font-size:18px; font-weight:800; text-transform:uppercase; margin-bottom:10px;">15+ Ans d'Expérience</div>
        <div style="font-size:13px; color:var(--silver); line-height:1.7;">Depuis 2009, nous importons les meilleures voitures pour nos clients mauriciens.</div>
      </div>
      <div style="background:var(--mid); padding:40px 32px; border-top:2px solid var(--gold);">
        <div style="font-size:36px; margin-bottom:16px;">🌍</div>
        <div style="font-family:'Barlow Condensed',sans-serif; font-size:18px; font-weight:800; text-transform:uppercase; margin-bottom:10px;">8 Pays Partenaires</div>
        <div style="font-size:13px; color:var(--silver); line-height:1.7;">Japon, Allemagne, USA, France, Chine, Singapore, Afrique du Sud et plus.</div>
      </div>
      <div style="background:var(--dark); padding:40px 32px;">
        <div style="font-size:36px; margin-bottom:16px;">📦</div>
        <div style="font-family:'Barlow Condensed',sans-serif; font-size:18px; font-weight:800; text-transform:uppercase; margin-bottom:10px;">4 Entrepôts</div>
        <div style="font-size:13px; color:var(--silver); line-height:1.7;">Nord, Est, Sud, Ouest — pour une livraison rapide partout à l'Île Maurice.</div>
      </div>
    </div>
    <div style="margin-top:40px;">
      <a href="contact.php" class="btn-primary">Nous Contacter →</a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
