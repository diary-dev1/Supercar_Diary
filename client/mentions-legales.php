<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mentions Légales — SuperCar</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.legal-wrap {
  max-width: 860px;
  margin: 0 auto;
  padding: 130px 56px 100px;
}
.legal-eyebrow {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 11px; letter-spacing: 6px; font-weight: 600;
  color: var(--gold); text-transform: uppercase;
  display: flex; align-items: center; gap: 14px;
  margin-bottom: 20px;
}
.legal-eyebrow::before { content: ''; width: 30px; height: 1px; background: var(--gold); }
.legal-main-title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: clamp(48px, 6vw, 80px);
  font-weight: 900; text-transform: uppercase;
  line-height: 0.95; letter-spacing: -1px;
  margin-bottom: 16px;
}
.legal-main-title em { font-style: normal; color: transparent; -webkit-text-stroke: 1px rgba(255,255,255,0.2); }
.legal-date {
  font-size: 12px; letter-spacing: 3px; color: var(--silver);
  text-transform: uppercase; margin-bottom: 60px;
  padding-bottom: 40px; border-bottom: 1px solid rgba(255,255,255,0.07);
}
.legal-section {
  margin-bottom: 52px;
  padding-bottom: 52px;
  border-bottom: 1px solid rgba(255,255,255,0.06);
}
.legal-section:last-child { border: none; margin-bottom: 0; padding-bottom: 0; }
.legal-section-num {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 11px; letter-spacing: 4px; color: var(--gold);
  text-transform: uppercase; margin-bottom: 12px; font-weight: 600;
}
.legal-section-title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 28px; font-weight: 800; text-transform: uppercase;
  letter-spacing: 1px; margin-bottom: 20px;
}
.legal-text {
  font-size: 14px; color: var(--light); line-height: 1.85;
  margin-bottom: 14px;
}
.legal-text strong { color: var(--white); font-weight: 600; }
.legal-info-box {
  background: var(--charcoal);
  border-left: 3px solid var(--gold);
  padding: 24px 28px; margin: 20px 0;
}
.legal-info-row {
  display: grid; grid-template-columns: 180px 1fr;
  gap: 8px; padding: 10px 0;
  border-bottom: 1px solid rgba(255,255,255,0.05);
  font-size: 14px;
}
.legal-info-row:last-child { border: none; padding-bottom: 0; }
.legal-info-key { color: var(--silver); font-size: 12px; letter-spacing: 1px; }
.legal-info-val { color: var(--white); font-weight: 500; }
.legal-list {
  list-style: none; margin: 14px 0;
}
.legal-list li {
  padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.04);
  font-size: 14px; color: var(--light);
  display: flex; gap: 12px; align-items: flex-start; line-height: 1.6;
}
.legal-list li::before { content: '—'; color: var(--gold); flex-shrink: 0; margin-top: 2px; }
.legal-link { color: var(--gold); text-decoration: none; }
.legal-link:hover { text-decoration: underline; }
.legal-breadcrumb {
  padding: 90px 56px 0;
  font-size: 12px; color: var(--silver); letter-spacing: 1px;
  display: flex; gap: 10px; align-items: center;
}
.legal-breadcrumb a { color: var(--silver); text-decoration: none; transition: color 0.2s; }
.legal-breadcrumb a:hover { color: var(--gold); }
.legal-breadcrumb span { color: var(--steel); }
@media (max-width: 768px) {
  .legal-wrap { padding: 100px 24px 60px; }
  .legal-breadcrumb { padding: 90px 24px 0; }
  .legal-info-row { grid-template-columns: 1fr; gap: 2px; }
}
</style>
</head>
<body>
<?php session_start(); ?>

<!-- NAV -->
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

<!-- Breadcrumb -->
<div class="legal-breadcrumb">
  <a href="index.php">Accueil</a>
  <span>›</span>
  <span style="color:var(--light);">Mentions Légales</span>
</div>

<!-- CONTENU -->
<div class="legal-wrap">

  <div class="legal-eyebrow">Informations légales</div>
  <h1 class="legal-main-title">MENTIONS<br><em>LÉGALES</em></h1>
  <div class="legal-date">Dernière mise à jour : <?= date('d/m/Y') ?></div>

  <!-- 1. Éditeur -->
  <div class="legal-section">
    <div class="legal-section-num">Article 01</div>
    <h2 class="legal-section-title">Éditeur du Site</h2>
    <p class="legal-text">
      Conformément aux dispositions de la loi sur les services de la société de l'information et du commerce électronique, le présent site web <strong>supercar.mu</strong> est édité par :
    </p>
    <div class="legal-info-box">
      <div class="legal-info-row">
        <div class="legal-info-key">Raison sociale</div>
        <div class="legal-info-val">SuperCar Ltd</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Forme juridique</div>
        <div class="legal-info-val">Société à Responsabilité Limitée (Ltd)</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Siège social</div>
        <div class="legal-info-val">Centre-Ville, Île Maurice</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Fondée en</div>
        <div class="legal-info-val">2009</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Activité principale</div>
        <div class="legal-info-val">Vente de voitures neuves importées — Concessionnaire officiel</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Email</div>
        <div class="legal-info-val"><a href="mailto:info@supercar.mu" class="legal-link">info@supercar.mu</a></div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Téléphone</div>
        <div class="legal-info-val">+230 XXX XXXX</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Horaires</div>
        <div class="legal-info-val">Lundi au Samedi, 09h00 – 18h00</div>
      </div>
    </div>
  </div>

  <!-- 2. Prestataire technique -->
  <div class="legal-section">
    <div class="legal-section-num">Article 02</div>
    <h2 class="legal-section-title">Prestataire de Développement</h2>
    <p class="legal-text">
      La conception, le développement et la maintenance du site web SuperCar ont été confiés à :
    </p>
    <div class="legal-info-box">
      <div class="legal-info-row">
        <div class="legal-info-key">Société</div>
        <div class="legal-info-val">MultiSys SSII</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Type</div>
        <div class="legal-info-val">Société de Services en Ingénierie Informatique (SSII)</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Activité depuis</div>
        <div class="legal-info-val">2005</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Spécialités</div>
        <div class="legal-info-val">PHP, HTML5, CSS3, JavaScript, jQuery, Bootstrap, MySQL</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Projet</div>
        <div class="legal-info-val">BTS SIO 2024-26 — MCCI Business School (CCI de Maurice)</div>
      </div>
    </div>
  </div>

  <!-- 3. Hébergement -->
  <div class="legal-section">
    <div class="legal-section-num">Article 03</div>
    <h2 class="legal-section-title">Hébergement</h2>
    <p class="legal-text">
      Le site <strong>supercar.mu</strong> est hébergé sur un serveur mis à disposition par le centre de formation dans le cadre du cursus BTS SIO 2024-26.
    </p>
    <div class="legal-info-box">
      <div class="legal-info-row">
        <div class="legal-info-key">Hébergeur</div>
        <div class="legal-info-val">MCCI Business School — CCI de Maurice</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Adresse</div>
        <div class="legal-info-val">Cybercité, Ébène — Île Maurice</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Numéro établissement</div>
        <div class="legal-info-val">3909998Y</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Type de serveur</div>
        <div class="legal-info-val">Apache / PHP / MySQL — Ubuntu Server LTS</div>
      </div>
    </div>
  </div>

  <!-- 4. Propriété intellectuelle -->
  <div class="legal-section">
    <div class="legal-section-num">Article 04</div>
    <h2 class="legal-section-title">Propriété Intellectuelle</h2>
    <p class="legal-text">
      L'ensemble du contenu présent sur le site <strong>supercar.mu</strong> — textes, graphiques, logos, images, icônes, et structure du site — est la propriété exclusive de <strong>SuperCar Ltd</strong> ou fait l'objet d'une autorisation d'utilisation accordée à SuperCar Ltd.
    </p>
    <p class="legal-text">
      Toute reproduction, distribution, modification, adaptation, retransmission ou publication, même partielle, de ces différents éléments est <strong>strictement interdite</strong> sans l'accord exprès par écrit de SuperCar Ltd.
    </p>
    <ul class="legal-list">
      <li>La reproduction totale ou partielle du site est interdite sans autorisation préalable.</li>
      <li>Les marques et logos des constructeurs automobiles (BMW, Mercedes-Benz, Toyota, etc.) sont la propriété de leurs détenteurs respectifs.</li>
      <li>Les images des véhicules sont utilisées à des fins d'illustration uniquement.</li>
      <li>Tout lien hypertexte vers ce site doit faire l'objet d'une autorisation préalable.</li>
    </ul>
  </div>

  <!-- 5. Protection des données -->
  <div class="legal-section">
    <div class="legal-section-num">Article 05</div>
    <h2 class="legal-section-title">Protection des Données Personnelles</h2>
    <p class="legal-text">
      SuperCar Ltd s'engage à protéger la vie privée de ses utilisateurs conformément aux lois en vigueur à l'Île Maurice, notamment la <strong>Data Protection Act 2017</strong>.
    </p>
    <p class="legal-text">
      Les données personnelles collectées sur ce site (nom, prénom, email, téléphone) sont utilisées exclusivement pour :
    </p>
    <ul class="legal-list">
      <li>Traiter les demandes d'essai et vous recontacter pour confirmation.</li>
      <li>Répondre à vos messages via le formulaire de contact.</li>
      <li>Gérer votre compte client et votre historique de demandes.</li>
      <li>Vous informer des offres et nouveautés SuperCar (avec votre consentement).</li>
    </ul>
    <p class="legal-text" style="margin-top:16px;">
      Vos données ne sont <strong>jamais vendues, louées ou transmises à des tiers</strong> sans votre consentement explicite.
    </p>
    <p class="legal-text">
      Conformément à la Data Protection Act 2017, vous disposez d'un droit d'accès, de rectification et de suppression de vos données personnelles. Pour exercer ce droit, contactez-nous à : <a href="mailto:privacy@supercar.mu" class="legal-link">privacy@supercar.mu</a>.
    </p>
    <div class="legal-info-box">
      <div class="legal-info-row">
        <div class="legal-info-key">Responsable des données</div>
        <div class="legal-info-val">SuperCar Ltd — Département Administration</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Durée de conservation</div>
        <div class="legal-info-val">3 ans à compter de la dernière activité du compte</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Sécurité</div>
        <div class="legal-info-val">Mots de passe hashés SHA-256, connexions sécurisées HTTPS</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Loi applicable</div>
        <div class="legal-info-val">Data Protection Act 2017 — République de Maurice</div>
      </div>
    </div>
  </div>

  <!-- 6. Cookies -->
  <div class="legal-section">
    <div class="legal-section-num">Article 06</div>
    <h2 class="legal-section-title">Cookies & Sessions</h2>
    <p class="legal-text">
      Le site SuperCar utilise des <strong>cookies de session</strong> strictement nécessaires au bon fonctionnement du site. Ces cookies permettent de maintenir votre connexion active lors de votre navigation.
    </p>
    <ul class="legal-list">
      <li><strong>Cookie de session client</strong> : maintient votre connexion sur l'espace client (durée : session navigateur).</li>
      <li><strong>Cookie de session admin</strong> : maintient la connexion dans le panneau d'administration (durée : session navigateur).</li>
    </ul>
    <p class="legal-text" style="margin-top:16px;">
      Aucun cookie publicitaire ou de traçage tiers n'est utilisé sur ce site. Vous pouvez désactiver les cookies dans les paramètres de votre navigateur, ce qui pourrait affecter certaines fonctionnalités du site (connexion, réservation d'essai).
    </p>
  </div>

  <!-- 7. Responsabilité -->
  <div class="legal-section">
    <div class="legal-section-num">Article 07</div>
    <h2 class="legal-section-title">Limitation de Responsabilité</h2>
    <p class="legal-text">
      SuperCar Ltd s'efforce de fournir des informations précises et à jour sur son site web. Cependant, SuperCar Ltd ne peut garantir l'exactitude, la complétude ou l'actualité des informations diffusées sur le site.
    </p>
    <ul class="legal-list">
      <li>Les prix affichés sont indicatifs et peuvent être modifiés sans préavis.</li>
      <li>Les photos de véhicules sont fournies à titre illustratif et peuvent différer des modèles disponibles.</li>
      <li>SuperCar Ltd ne saurait être tenue responsable des dommages directs ou indirects résultant de l'utilisation du site.</li>
      <li>SuperCar Ltd se réserve le droit de modifier ou d'interrompre le site à tout moment sans préavis.</li>
    </ul>
  </div>

  <!-- 8. Droit applicable -->
  <div class="legal-section">
    <div class="legal-section-num">Article 08</div>
    <h2 class="legal-section-title">Droit Applicable & Juridiction</h2>
    <p class="legal-text">
      Les présentes mentions légales sont soumises au <strong>droit mauricien</strong>. Tout litige relatif à l'utilisation du site supercar.mu sera soumis à la compétence exclusive des tribunaux de la République de Maurice.
    </p>
    <div class="legal-info-box">
      <div class="legal-info-row">
        <div class="legal-info-key">Droit applicable</div>
        <div class="legal-info-val">Droit de la République de Maurice</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Juridiction compétente</div>
        <div class="legal-info-val">Tribunaux de Port-Louis, Île Maurice</div>
      </div>
      <div class="legal-info-row">
        <div class="legal-info-key">Lois de référence</div>
        <div class="legal-info-val">Computer Misuse and Cybercrime Act 2003 · Data Protection Act 2017 · ICT Act 2001</div>
      </div>
    </div>
  </div>

  <!-- 9. Contact -->
  <div class="legal-section">
    <div class="legal-section-num">Article 09</div>
    <h2 class="legal-section-title">Contact</h2>
    <p class="legal-text">
      Pour toute question relative aux présentes mentions légales ou à l'utilisation de vos données personnelles, vous pouvez nous contacter :
    </p>
    <ul class="legal-list">
      <li><strong>Par email :</strong> <a href="mailto:legal@supercar.mu" class="legal-link">legal@supercar.mu</a></li>
      <li><strong>Par courrier :</strong> SuperCar Ltd — Service Juridique, Centre-Ville, Île Maurice</li>
      <li><strong>Via le formulaire :</strong> <a href="contact.php" class="legal-link">Formulaire de contact en ligne →</a></li>
    </ul>
  </div>

</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>
