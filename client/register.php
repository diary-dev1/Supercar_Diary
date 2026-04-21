<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscription — SuperCar</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php
// ============================================================
// register.php — Inscription Client
// Protections : CSRF, XSS, Validation stricte, SQL préparé
// ============================================================

session_start();
require_once '../config/security.php';
require_once '../config/db.php';

if (isset($_SESSION['client_id'])) { header('Location: index.php'); exit; }

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. VÉRIFICATION CSRF
    csrfVerify();

    // 2. VALIDATION STRICTE de chaque champ
    $prenom = validateText($_POST['prenom'] ?? '', 2, 100);
    $nom    = validateText($_POST['nom']    ?? '', 2, 100);
    $email  = validateEmail($_POST['email'] ?? '');
    $tel    = $_POST['telephone'] ? validateTelephone($_POST['telephone']) : '';
    $pass   = $_POST['password']  ?? '';
    $pass2  = $_POST['password2'] ?? '';

    // 3. Collecter les erreurs de validation
    if (!$prenom) {
        $error = 'Prénom invalide (2-100 caractères, sans balises HTML).';
    } elseif (!$nom) {
        $error = 'Nom invalide (2-100 caractères, sans balises HTML).';
    } elseif (!$email) {
        $error = 'Adresse email invalide.';
    } elseif (!validatePassword($pass, 6)) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères.';
    } elseif ($pass !== $pass2) {
        $error = 'Les mots de passe ne correspondent pas.';
    } else {
        $pdo = getDB();

        // 4. REQUÊTE PRÉPARÉE — vérifier unicité email
        $check = $pdo->prepare("SELECT id FROM clients WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = 'Cet email est déjà utilisé.';
        } else {
            // 5. Hasher le mot de passe (jamais stocker en clair)
            $hash = hash('sha256', $pass);

            // 6. INSERTION avec requête préparée
            $stmt = $pdo->prepare(
                "INSERT INTO clients (prenom, nom, email, telephone, mot_de_passe) VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([$prenom, $nom, $email, $tel ?: null, $hash]);

            // 7. Connexion automatique après inscription
            session_regenerate_id(true); // renouveler l'ID de session
            $_SESSION['client_id']     = (int)$pdo->lastInsertId();
            $_SESSION['client_prenom'] = $prenom;
            $_SESSION['client_nom']    = $nom;
            $_SESSION['client_email']  = $email;

            // Redirection (nettoyer le nom de page pour éviter path traversal)
            $redirect = isset($_GET['redirect']) ? preg_replace('/[^a-z0-9_-]/i', '', $_GET['redirect']) : 'index';
            $voiture  = isset($_GET['voiture'])  ? '?voiture=' . (int)$_GET['voiture'] : '';
            header('Location: ' . $redirect . '.php' . $voiture);
            exit;
        }
    }
}
?>

<nav class="navbar">
  <a class="nav-logo" href="index.php">SUPER<span>CAR</span></a>
  <ul class="nav-links">
    <li><a href="index.php">Accueil</a></li>
    <li><a href="voitures.php">Voitures</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
  <div class="nav-right">
    <a href="login.php" class="nav-btn-ghost">Connexion</a>
    <a href="register.php" class="nav-cta">S'inscrire</a>
  </div>
</nav>

<div class="auth-layout">
  <div class="auth-visual">
    <div class="auth-visual-bg"></div>
    <div class="auth-visual-content">
      <div class="auth-brand">SUPER<span>CAR</span></div>
      <div class="auth-tagline">Rejoignez la communauté SuperCar.</div>
      <div class="auth-features">
        <div class="auth-feat"><span>✓</span> Inscription gratuite</div>
        <div class="auth-feat"><span>✓</span> Réserver des essais en ligne</div>
        <div class="auth-feat"><span>✓</span> Offres exclusives</div>
      </div>
    </div>
    <div class="auth-visual-car">🚙</div>
  </div>

  <div class="auth-form-wrap">
    <div class="auth-form-inner">
      <div class="auth-form-eyebrow">Nouveau Client</div>
      <h1 class="auth-form-title">Créer un Compte</h1>
      <p class="auth-form-sub">Déjà inscrit ? <a href="login.php">Se connecter →</a></p>

      <?php if ($error): ?>
        <?= alertError($error) ?>
      <?php endif; ?>

      <!-- CSRF token inclus dans le formulaire -->
      <form method="POST" class="auth-form" novalidate>
        <?= csrfField() ?>

        <div class="form-row-2">
          <div class="form-group">
            <label class="form-label">Prénom *</label>
            <!-- e() : protection XSS sur la valeur affichée -->
            <input type="text" name="prenom" class="form-input" placeholder="Prénom"
                   value="<?= e($_POST['prenom'] ?? '') ?>"
                   maxlength="100" required>
          </div>
          <div class="form-group">
            <label class="form-label">Nom *</label>
            <input type="text" name="nom" class="form-input" placeholder="Nom"
                   value="<?= e($_POST['nom'] ?? '') ?>"
                   maxlength="100" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-input" placeholder="votre@email.mu"
                 value="<?= e($_POST['email'] ?? '') ?>"
                 maxlength="150" required autocomplete="email">
        </div>

        <div class="form-group">
          <label class="form-label">Téléphone</label>
          <input type="tel" name="telephone" class="form-input" placeholder="+230 XXXX XXXX"
                 value="<?= e($_POST['telephone'] ?? '') ?>"
                 maxlength="20">
        </div>

        <div class="form-row-2">
          <div class="form-group">
            <label class="form-label">Mot de Passe * (min. 6 car.)</label>
            <input type="password" name="password" class="form-input"
                   placeholder="Min. 6 caractères" maxlength="255" required autocomplete="new-password">
          </div>
          <div class="form-group">
            <label class="form-label">Confirmer *</label>
            <input type="password" name="password2" class="form-input"
                   placeholder="Répéter" maxlength="255" required>
          </div>
        </div>

        <button type="submit" class="btn-submit">Créer mon Compte →</button>
      </form>
    </div>
  </div>
</div>

<script>
// Validation côté client (en complément de PHP)
document.querySelector('.auth-form').addEventListener('submit', function(e) {
    var prenom = this.querySelector('[name="prenom"]').value.trim();
    var nom    = this.querySelector('[name="nom"]').value.trim();
    var email  = this.querySelector('[name="email"]').value.trim();
    var pass   = this.querySelector('[name="password"]').value;
    var pass2  = this.querySelector('[name="password2"]').value;

    if (!prenom || !nom || !email || !pass) {
        e.preventDefault();
        alert('Veuillez remplir tous les champs obligatoires.');
        return;
    }
    if (pass.length < 6) {
        e.preventDefault();
        alert('Le mot de passe doit contenir au moins 6 caractères.');
        return;
    }
    if (pass !== pass2) {
        e.preventDefault();
        alert('Les mots de passe ne correspondent pas.');
    }
});
</script>
</body>
</html>
