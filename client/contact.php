<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact — SuperCar</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php
session_start();
require_once '../config/security.php';
require_once '../config/db.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfVerify();

    $prenom  = validateText($_POST['prenom']  ?? '', 2, 100);
    $nom     = validateText($_POST['nom']     ?? '', 2, 100);
    $email   = validateEmail($_POST['email']  ?? '');
    $tel     = $_POST['telephone'] ? sanitize($_POST['telephone'], 20) : '';
    $sujetsAutorises = [
        'Renseignement sur un véhicule',
        'Demande de prix',
        'Service après-vente',
        'Demande de partenariat',
        'Autre'
    ];
    $sujet   = validateEnum($_POST['sujet'] ?? '', $sujetsAutorises);
    $message = validateText($_POST['message'] ?? '', 10, 2000);

    if (!$prenom)        { $error = 'Prénom invalide (2-100 caractères).'; }
    elseif (!$nom)       { $error = 'Nom invalide (2-100 caractères).'; }
    elseif (!$email)     { $error = 'Adresse email invalide.'; }
    elseif (!$sujet)     { $error = 'Sujet invalide.'; }
    elseif (!$message)   { $error = 'Message invalide (10-2000 caractères).'; }
    else {
        $pdo  = getDB();
        $stmt = $pdo->prepare("INSERT INTO contacts (prenom, nom, email, telephone, sujet, message) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$prenom, $nom, $email, $tel ?: null, $sujet, $message]);
        $success = 'Votre message a bien été envoyé ! Notre équipe vous répond sous 24h ouvrables.';
    }
}
?>

<nav class="navbar">
  <a class="nav-logo" href="index.php">SUPER<span>CAR</span></a>
  <ul class="nav-links">
    <li><a href="index.php">Accueil</a></li>
    <li><a href="voitures.php">Voitures</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="contact.php" class="active">Contact</a></li>
  </ul>
  <div class="nav-right">
    <?php if (isset($_SESSION['client_id'])): ?>
      <span class="nav-user">👤 <?= e($_SESSION['client_prenom']) ?></span>
      <a href="logout.php" class="nav-btn-ghost">Déconnexion</a>
    <?php else: ?>
      <a href="login.php" class="nav-btn-ghost">Connexion</a>
      <a href="register.php" class="nav-cta">S'inscrire</a>
    <?php endif; ?>
  </div>
</nav>

<div class="page-header">
  <div class="page-header-inner">
    <div class="section-eyebrow">Nous Joindre</div>
    <h1 class="section-title">CONTACT<br><em>& LOCALISATION</em></h1>
  </div>
</div>

<div class="contact-layout">

  <!-- INFOS GAUCHE -->
  <div class="contact-info-panel">
    <div class="contact-detail">
      <div class="contact-label">Siège Social</div>
      <div class="contact-value">SuperCar Ltd</div>
      <div class="contact-sub">Centre-Ville, Île Maurice</div>
      <!-- Google Maps -->
      <div style="margin-top:16px; overflow:hidden; border:1px solid rgba(255,255,255,0.06);">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3743.3007243848083!2d57.486723676129984!3d-20.246359148239666!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x217c5b1ef2170f63%3A0xd1a78020fc096491!2sMCCI%20BUSINESS%20SCHOOL!5e0!3m2!1sfr!2smu!4v1774209062166!5m2!1sfr!2smu"
          width="100%" height="200"
          style="border:0; filter:grayscale(80%) invert(10%);"
          allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>

    <div class="contact-detail">
      <div class="contact-label">Horaires</div>
      <div class="contact-value">Lundi – Samedi</div>
      <div class="contact-sub">09h00 – 18h00<br>Fermé Dimanche & Jours Fériés</div>
    </div>

    <div class="contact-detail">
      <div class="contact-label">Téléphone & Email</div>
      <div class="contact-value">+230 55023361</div>
      <div class="contact-sub">info@supercar.mu<br>ventes@supercar.mu</div>
    </div>

    <div class="contact-detail" style="border:none;">
      <div class="contact-label">Nos 4 Entrepôts</div>
      <div class="contact-sub" style="line-height:2.2;">
        📦 Entrepôt Nord — Port-Louis<br>
        📦 Entrepôt Est — Flacq<br>
        📦 Entrepôt Sud — Mahébourg<br>
        📦 Entrepôt Ouest — Curepipe
      </div>
    </div>
  </div>

  <!-- FORMULAIRE DROITE -->
  <div class="contact-form-panel">
    <div class="essai-form-title">Envoyez-nous un Message</div>
    <div class="essai-form-sub">Champs * obligatoires. Réponse sous 24h ouvrables.</div>

    <?php if ($error):   echo alertError($error);   endif; ?>
    <?php if ($success): echo alertSuccess($success); endif; ?>

    <?php if (!$success): ?>
    <form method="POST" class="essai-form" novalidate>
      <?= csrfField() ?>

      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label">Prénom *</label>
          <input type="text" name="prenom" class="form-input" placeholder="Prénom"
                 value="<?= e($_POST['prenom'] ?? ($_SESSION['client_prenom'] ?? '')) ?>"
                 maxlength="100" required>
        </div>
        <div class="form-group">
          <label class="form-label">Nom *</label>
          <input type="text" name="nom" class="form-input" placeholder="Nom"
                 value="<?= e($_POST['nom'] ?? ($_SESSION['client_nom'] ?? '')) ?>"
                 maxlength="100" required>
        </div>
      </div>

      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-input" placeholder="votre@email.mu"
                 value="<?= e($_POST['email'] ?? ($_SESSION['client_email'] ?? '')) ?>"
                 maxlength="150" required>
        </div>
        <div class="form-group">
          <label class="form-label">Téléphone</label>
          <input type="tel" name="telephone" class="form-input" placeholder="+230 XXXX XXXX"
                 value="<?= e($_POST['telephone'] ?? '') ?>" maxlength="20">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Sujet</label>
        <select name="sujet" class="form-select">
          <option>Renseignement sur un véhicule</option>
          <option>Demande de prix</option>
          <option>Service après-vente</option>
          <option>Demande de partenariat</option>
          <option>Autre</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Message * (10-2000 caractères)</label>
        <textarea name="message" class="form-textarea" rows="6"
                  placeholder="Votre message..." maxlength="2000" required><?= e($_POST['message'] ?? '') ?></textarea>
      </div>

      <button type="submit" class="btn-submit">Envoyer le Message →</button>
    </form>
    <?php endif; ?>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>