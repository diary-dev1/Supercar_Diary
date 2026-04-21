<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Politique de Confidentialité — SuperCar</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.legal-wrap { max-width: 860px; margin: 0 auto; padding: 130px 56px 100px; }
.legal-eyebrow { font-family: 'Barlow Condensed', sans-serif; font-size: 11px; letter-spacing: 6px; font-weight: 600; color: var(--gold); text-transform: uppercase; display: flex; align-items: center; gap: 14px; margin-bottom: 20px; }
.legal-eyebrow::before { content: ''; width: 30px; height: 1px; background: var(--gold); }
.legal-main-title { font-family: 'Barlow Condensed', sans-serif; font-size: clamp(40px, 5.5vw, 72px); font-weight: 900; text-transform: uppercase; line-height: 0.95; letter-spacing: -1px; margin-bottom: 16px; }
.legal-main-title em { font-style: normal; color: transparent; -webkit-text-stroke: 1px rgba(255,255,255,0.2); }
.legal-date { font-size: 12px; letter-spacing: 3px; color: var(--silver); text-transform: uppercase; margin-bottom: 60px; padding-bottom: 40px; border-bottom: 1px solid rgba(255,255,255,0.07); }
.legal-section { margin-bottom: 52px; padding-bottom: 52px; border-bottom: 1px solid rgba(255,255,255,0.06); }
.legal-section:last-child { border: none; margin-bottom: 0; padding-bottom: 0; }
.legal-section-num { font-family: 'Barlow Condensed', sans-serif; font-size: 11px; letter-spacing: 4px; color: var(--gold); text-transform: uppercase; margin-bottom: 12px; font-weight: 600; }
.legal-section-title { font-family: 'Barlow Condensed', sans-serif; font-size: 26px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; }
.legal-text { font-size: 14px; color: var(--light); line-height: 1.85; margin-bottom: 14px; }
.legal-text strong { color: var(--white); font-weight: 600; }
.legal-info-box { background: var(--charcoal); border-left: 3px solid var(--gold); padding: 24px 28px; margin: 20px 0; }
.legal-info-row { display: grid; grid-template-columns: 200px 1fr; gap: 8px; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 14px; }
.legal-info-row:last-child { border: none; padding-bottom: 0; }
.legal-info-key { color: var(--silver); font-size: 12px; letter-spacing: 1px; }
.legal-info-val { color: var(--white); font-weight: 500; }
.legal-list { list-style: none; margin: 14px 0; }
.legal-list li { padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 14px; color: var(--light); display: flex; gap: 12px; align-items: flex-start; line-height: 1.6; }
.legal-list li::before { content: '—'; color: var(--gold); flex-shrink: 0; margin-top: 2px; }
.legal-link { color: var(--gold); text-decoration: none; }
.legal-link:hover { text-decoration: underline; }
.legal-breadcrumb { padding: 90px 56px 0; font-size: 12px; color: var(--silver); letter-spacing: 1px; display: flex; gap: 10px; align-items: center; }
.legal-breadcrumb a { color: var(--silver); text-decoration: none; transition: color 0.2s; }
.legal-breadcrumb a:hover { color: var(--gold); }
.legal-breadcrumb span { color: var(--steel); }
.highlight-box { background: rgba(201,168,76,0.07); border: 1px solid rgba(201,168,76,0.25); padding: 20px 24px; margin: 20px 0; font-size: 14px; color: var(--light); line-height: 1.7; }
@media (max-width: 768px) { .legal-wrap { padding: 100px 24px 60px; } .legal-breadcrumb { padding: 90px 24px 0; } .legal-info-row { grid-template-columns: 1fr; gap: 2px; } }
</style>
</head>
<body>
<?php session_start(); ?>

<nav class="navbar">
  <a class="nav-logo" href="index.php">SUPER<span>CAR</span></a>
  <ul class="nav-links">
    <li><a href="index.php">Accueil</a></li>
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

<div class="legal-breadcrumb">
  <a href="index.php">Accueil</a>
  <span>›</span>
  <a href="mentions-legales.php">Mentions Légales</a>
  <span>›</span>
  <span style="color:var(--light);">Politique de Confidentialité</span>
</div>

<div class="legal-wrap">

  <div class="legal-eyebrow">Données personnelles</div>
  <h1 class="legal-main-title">POLITIQUE DE<br><em>CONFIDENTIALITÉ</em></h1>
  <div class="legal-date">Dernière mise à jour : <?= date('d/m/Y') ?> · Applicable à compter du 01/01/2024</div>

  <!-- Intro -->
  <div class="legal-section">
    <div class="highlight-box">
      SuperCar Ltd s'engage à protéger la confidentialité de vos données personnelles. Cette politique explique quelles données nous collectons, comment nous les utilisons et quels sont vos droits conformément à la <strong>Data Protection Act 2017</strong> de la République de Maurice.
    </div>
  </div>

  <!-- 1. Responsable -->
  <div class="legal-section">
    <div class="legal-section-num">Article 01</div>
    <h2 class="legal-section-title">Responsable du Traitement</h2>
    <div class="legal-info-box">
      <div class="legal-info-row"><div class="legal-info-key">Responsable</div><div class="legal-info-val">SuperCar Ltd</div></div>
      <div class="legal-info-row"><div class="legal-info-key">Siège social</div><div class="legal-info-val">Centre-Ville, Île Maurice</div></div>
      <div class="legal-info-row"><div class="legal-info-key">Email données</div><div class="legal-info-val"><a href="mailto:privacy@supercar.mu" class="legal-link">privacy@supercar.mu</a></div></div>
    </div>
  </div>

  <!-- 2. Données collectées -->
  <div class="legal-section">
    <div class="legal-section-num">Article 02</div>
    <h2 class="legal-section-title">Données Collectées</h2>
    <p class="legal-text">Nous collectons uniquement les données nécessaires aux services proposés :</p>
    <ul class="legal-list">
      <li><strong>Compte client :</strong> prénom, nom, adresse email, numéro de téléphone, mot de passe (hashé, jamais en clair).</li>
      <li><strong>Demande d'essai :</strong> véhicule choisi, date et heure souhaitées, message éventuel.</li>
      <li><strong>Formulaire de contact :</strong> prénom, nom, email, téléphone, sujet, message.</li>
      <li><strong>Données techniques :</strong> cookies de session (aucune donnée personnelle stockée dans les cookies).</li>
    </ul>
  </div>

  <!-- 3. Finalités -->
  <div class="legal-section">
    <div class="legal-section-num">Article 03</div>
    <h2 class="legal-section-title">Finalités du Traitement</h2>
    <p class="legal-text">Vos données sont traitées pour les finalités suivantes :</p>
    <ul class="legal-list">
      <li>Gestion de votre compte client et authentification sécurisée.</li>
      <li>Traitement et suivi de vos demandes d'essai de véhicule.</li>
      <li>Réponse à vos messages et demandes de contact.</li>
      <li>Amélioration de la qualité de nos services.</li>
      <li>Respect de nos obligations légales et réglementaires.</li>
    </ul>
  </div>

  <!-- 4. Conservation -->
  <div class="legal-section">
    <div class="legal-section-num">Article 04</div>
    <h2 class="legal-section-title">Durée de Conservation</h2>
    <div class="legal-info-box">
      <div class="legal-info-row"><div class="legal-info-key">Données compte client</div><div class="legal-info-val">3 ans après la dernière activité, ou sur demande de suppression</div></div>
      <div class="legal-info-row"><div class="legal-info-key">Demandes d'essai</div><div class="legal-info-val">2 ans à compter de la date de l'essai</div></div>
      <div class="legal-info-row"><div class="legal-info-key">Messages de contact</div><div class="legal-info-val">1 an après traitement de la demande</div></div>
      <div class="legal-info-row"><div class="legal-info-key">Logs techniques</div><div class="legal-info-val">6 mois maximum</div></div>
    </div>
  </div>

  <!-- 5. Sécurité -->
  <div class="legal-section">
    <div class="legal-section-num">Article 05</div>
    <h2 class="legal-section-title">Sécurité des Données</h2>
    <p class="legal-text">Nous mettons en œuvre des mesures techniques et organisationnelles pour protéger vos données :</p>
    <ul class="legal-list">
      <li>Mots de passe hachés via l'algorithme <strong>SHA-256</strong> — jamais stockés en clair.</li>
      <li>Sessions sécurisées avec identifiants distincts pour clients et administrateurs.</li>
      <li>Requêtes SQL paramétrées (PDO) pour prévenir les injections SQL.</li>
      <li>Accès à l'administration restreint par authentification distincte.</li>
      <li>Données administrateurs stockées dans une table séparée, non accessible côté client.</li>
    </ul>
  </div>

  <!-- 6. Vos droits -->
  <div class="legal-section">
    <div class="legal-section-num">Article 06</div>
    <h2 class="legal-section-title">Vos Droits</h2>
    <p class="legal-text">Conformément à la <strong>Data Protection Act 2017</strong>, vous disposez des droits suivants :</p>
    <ul class="legal-list">
      <li><strong>Droit d'accès :</strong> obtenir une copie de vos données personnelles que nous détenons.</li>
      <li><strong>Droit de rectification :</strong> corriger des données inexactes ou incomplètes.</li>
      <li><strong>Droit à l'effacement :</strong> demander la suppression de vos données.</li>
      <li><strong>Droit d'opposition :</strong> vous opposer au traitement de vos données.</li>
      <li><strong>Droit à la portabilité :</strong> recevoir vos données dans un format structuré.</li>
    </ul>
    <p class="legal-text" style="margin-top:16px;">
      Pour exercer ces droits, contactez-nous à <a href="mailto:privacy@supercar.mu" class="legal-link">privacy@supercar.mu</a>. Nous répondrons dans un délai de <strong>30 jours</strong>.
    </p>
  </div>

  <!-- 7. Modifications -->
  <div class="legal-section">
    <div class="legal-section-num">Article 07</div>
    <h2 class="legal-section-title">Modifications de Cette Politique</h2>
    <p class="legal-text">
      SuperCar Ltd se réserve le droit de modifier cette politique de confidentialité à tout moment. Les utilisateurs seront informés de tout changement significatif par email ou via une notification sur le site. La date de la dernière mise à jour est indiquée en haut de cette page.
    </p>
    <p class="legal-text">
      En continuant à utiliser le site après modification, vous acceptez la politique mise à jour.
    </p>
  </div>

  <!-- Navigation légale -->
  <div style="display:flex; gap:16px; flex-wrap:wrap; margin-top:40px; padding-top:40px; border-top:1px solid rgba(255,255,255,0.07);">
    <a href="mentions-legales.php" class="btn-outline" style="font-size:12px; padding:12px 24px;">← Mentions Légales</a>
    <a href="contact.php" class="btn-primary" style="font-size:12px; padding:12px 24px;">Exercer mes droits →</a>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
