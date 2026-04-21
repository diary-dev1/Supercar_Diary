<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SuperCar — Excellence en Mouvement</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php session_start(); ?>

<!-- NAV -->
<nav class="navbar">
  <a class="nav-logo" href="index.php">SUPER<span>CAR</span></a>
  <ul class="nav-links">
    <li><a href="index.php" class="active">Accueil</a></li>
    <li><a href="voitures.php">Voitures</a></li>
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

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="hero-stripe"></div>
  <div class="hero-content">
    <div class="hero-eyebrow">Concessionnaire Officiel depuis 2009</div>
    <h1 class="hero-title">
      <span>L'EXCEL</span>
      <span class="outline">LENCE</span>
      <span class="gold">EN MOUVEMENT</span>
    </h1>
    <p class="hero-sub">Découvrez notre sélection exclusive de voitures neuves importées du monde entier. Japon, Allemagne, États-Unis — le meilleur de l'automobile vous attend à l'Île Maurice.</p>
    <div class="hero-actions">
      <a href="voitures.php" class="btn-primary">Explorer les Modèles →</a>
      <a href="login.php" class="btn-outline">Réserver un Essai</a>
    </div>
  </div>
  <div class="hero-stats">
    <div class="stat-item"><div class="stat-num">500+</div><div class="stat-label">Voitures Vendues</div></div>
    <div class="stat-item"><div class="stat-num">3</div><div class="stat-label">Marques Premium</div></div>
    <div class="stat-item"><div class="stat-num">4</div><div class="stat-label">Entrepôts</div></div>
    <div class="stat-item"><div class="stat-num">9</div><div class="stat-label">Modèles Disponibles</div></div>
  </div>
  <div class="hero-bar"></div>
</section>

<!-- MARQUES STRIP -->
<section class="brands-strip">
  <div class="brands-label">Nos Marques Disponibles</div>
  <div class="brands-list">
    <span>BMW</span><span>MERCEDES-BENZ</span><span>TOYOTA</span>
  </div>
</section>

<!-- WHY US -->
<section class="why-us">
  <div class="why-left">
    <div class="section-eyebrow">Pourquoi SuperCar</div>
    <h2 class="section-title">UNE EXPÉRIENCE<br><em>HORS DU COMMUN</em></h2>
    <p>Depuis 2009, SuperCar est le concessionnaire de référence à l'Île Maurice. Notre réseau mondial garantit les meilleurs prix et les modèles les plus récents, livrés directement chez vous.</p>
    <a href="contact.php" class="btn-outline" style="margin-top:32px; display:inline-block;">Nous Contacter →</a>
  </div>
  <div class="why-grid">
    <div class="why-card accent-top">
      <div class="why-icon">🚗</div>
      <div class="why-title">Essai Gratuit</div>
      <div class="why-desc">Testez chaque modèle dans notre showroom central.</div>
    </div>
    <div class="why-card">
      <div class="why-icon">🌍</div>
      <div class="why-title">Import Mondial</div>
      <div class="why-desc">8 pays partenaires pour les meilleurs modèles neufs.</div>
    </div>
    <div class="why-card">
      <div class="why-icon">🏠</div>
      <div class="why-title">Livraison Domicile</div>
      <div class="why-desc">Depuis nos 4 entrepôts, directement chez vous.</div>
    </div>
    <div class="why-card accent-bot">
      <div class="why-icon">🛡️</div>
      <div class="why-title">Garantie 3 ans</div>
      <div class="why-desc">Pièces et main-d'œuvre incluses sur toutes nos voitures.</div>
    </div>
  </div>
</section>

<!-- FEATURED CARS -->
<section class="featured-section">
  <div class="featured-header">
    <div>
      <div class="section-eyebrow">Sélection</div>
      <h2 class="section-title">NOS MODÈLES <em>PHARES</em></h2>
    </div>
    <a href="voitures.php" class="btn-outline">Voir Tout le Catalogue →</a>
  </div>
  <div class="featured-grid">

    <!-- BMW M3 -->
    <div class="feat-card">
      <div class="feat-img-wrap">
        <img src="../assets/images/cars/bmw_m4.jpg" alt="BMW M4 Competition"
             style="width:100%;height:100%;object-fit:cover;"
             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
        <div class="feat-img-placeholder" style="display:none;background:linear-gradient(135deg,#1a0505,#2d0a0a)"><span>🏎️</span></div>
        <div class="feat-badge">SPORT</div>
      </div>
      <div class="feat-info">
        <div class="feat-brand">BMW</div>
        <div class="feat-model">M3 Competition</div>
        <div class="feat-price">Rs 5,200,000</div>
        <a href="voitures.php" class="btn-sm-gold">Voir Détails →</a>
      </div>
    </div>

    <!-- Mercedes EQS -->
    <div class="feat-card">
      <div class="feat-img-wrap">
        <img src="../assets/images/cars/merc_eq.jpg" alt="Mercedes EQS 450+"
             style="width:100%;height:100%;object-fit:cover;"
             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
        <div class="feat-img-placeholder" style="display:none;background:linear-gradient(135deg,#020d1a,#051a2d)"><span>⚡</span></div>
        <div class="feat-badge">ECO</div>
      </div>
      <div class="feat-info">
        <div class="feat-brand">Mercedes-Benz</div>
        <div class="feat-model">EQS 450+</div>
        <div class="feat-price">Rs 5,800,000</div>
        <a href="voitures.php" class="btn-sm-gold">Voir Détails →</a>
      </div>
    </div>

    <!-- Toyota Supra -->
    <div class="feat-card">
      <div class="feat-img-wrap">
        <img src="../assets/images/cars/toyota_supr.jpg" alt="Toyota GR Supra A91"
             style="width:100%;height:100%;object-fit:cover;"
             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
        <div class="feat-img-placeholder" style="display:none;background:linear-gradient(135deg,#1a1200,#2d2000)"><span>🏁</span></div>
        <div class="feat-badge">SPORT</div>
      </div>
      <div class="feat-info">
        <div class="feat-brand">Toyota</div>
        <div class="feat-model">GR Supra A91</div>
        <div class="feat-price">Rs 3,200,000</div>
        <a href="voitures.php" class="btn-sm-gold">Voir Détails →</a>
      </div>
    </div>

  </div>
</section>

<!-- FOOTER -->
<?php include 'includes/footer.php'; ?>

</body>
</html>