<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion — SuperCar</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php
// ============================================================
// login.php — Connexion Client
// Protections : CSRF, Brute Force, XSS, Validation
// ============================================================

session_start();

// Charger les fonctions de sécurité et la BDD
require_once '../config/security.php';
require_once '../config/db.php';

// Rediriger si déjà connecté
if (isset($_SESSION['client_id'])) {
    $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index';
    $voiture  = isset($_GET['voiture'])  ? '?voiture=' . (int)$_GET['voiture'] : '';
    header('Location: ' . e($redirect) . '.php' . $voiture);
    exit;
}

$error   = '';
$warning = '';

// ── Récupérer l'IP de l'utilisateur ──────────────────────
// Utilisée pour le système anti brute-force
$ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$ip = trim(explode(',', $ip)[0]); // prendre la première IP si plusieurs

// ── Vérifier si l'IP est bloquée (brute force) ───────────
if (isLockedOut($ip)) {
    $minutesRestantes = ceil(getLockoutRemaining($ip) / 60);
    $error = "Trop de tentatives échouées. Réessayez dans {$minutesRestantes} minute(s).";
}

// ── Traitement du formulaire POST ────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {

    // 1. VÉRIFICATION CSRF
    // Protège contre les requêtes forgées depuis d'autres sites
    csrfVerify();

    $emailBrut = $_POST['email']    ?? '';
    $pass      = $_POST['password'] ?? '';

    // 2. VALIDATION des entrées
    $email = validateEmail($emailBrut);

    if (!$email) {
        $error = 'Adresse email invalide.';
    } elseif (empty($pass)) {
        $error = 'Mot de passe requis.';
    } else {
        $pdo  = getDB();

        // 3. REQUÊTE PRÉPARÉE — protection injection SQL
        // On ne concatène JAMAIS une variable dans le SQL
        $stmt = $pdo->prepare("SELECT * FROM clients WHERE email = ? AND actif = 1");
        $stmt->execute([$email]);
        $client = $stmt->fetch();

        // 4. Vérification du mot de passe hashé
        if ($client && hash('sha256', $pass) === $client['mot_de_passe']) {

            // ✅ CONNEXION RÉUSSIE
            // Réinitialiser le compteur brute force pour cette IP
            resetAttempts($ip);

            // Régénérer l'ID de session (protection fixation de session)
            session_regenerate_id(true);

            // Stocker les infos en session (jamais le mot de passe !)
            $_SESSION['client_id']     = (int)$client['id'];
            $_SESSION['client_prenom'] = sanitize($client['prenom']);
            $_SESSION['client_nom']    = sanitize($client['nom']);
            $_SESSION['client_email']  = sanitize($client['email']);

            // Redirection après connexion
            $redirect = isset($_GET['redirect']) ? preg_replace('/[^a-z0-9_-]/i', '', $_GET['redirect']) : 'index';
            $voiture  = isset($_GET['voiture'])  ? '?voiture=' . (int)$_GET['voiture'] : '';
            header('Location: ' . $redirect . '.php' . $voiture);
            exit;

        } else {
            // ❌ CONNEXION ÉCHOUÉE
            // Enregistrer la tentative pour le brute force
            recordFailedAttempt($ip);
            $remaining = getRemainingAttempts($ip);

            if ($remaining <= 0) {
                $error = 'Compte temporairement bloqué après trop de tentatives. Réessayez dans 15 minutes.';
            } elseif ($remaining <= 2) {
                $error = "Email ou mot de passe incorrect. Il vous reste {$remaining} tentative(s) avant blocage.";
            } else {
                $error = 'Email ou mot de passe incorrect.';
            }
        }
    }
}
?>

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
    <a href="login.php" class="nav-btn-ghost active">Connexion</a>
    <a href="register.php" class="nav-cta">S'inscrire</a>
  </div>
</nav>

<div class="auth-layout">

  <!-- Visuel gauche -->
  <div class="auth-visual">
    <div class="auth-visual-bg"></div>
    <div class="auth-visual-content">
      <div class="auth-brand">SUPER<span>CAR</span></div>
      <div class="auth-tagline">Votre espace personnel pour gérer vos demandes d'essai.</div>
      <div class="auth-features">
        <div class="auth-feat"><span>✓</span> Réserver un essai en ligne</div>
        <div class="auth-feat"><span>✓</span> Suivre vos demandes</div>
        <div class="auth-feat"><span>✓</span> Accès aux offres exclusives</div>
      </div>
    </div>
    <div class="auth-visual-car">🏎️</div>
  </div>

  <!-- Formulaire droite -->
  <div class="auth-form-wrap">
    <div class="auth-form-inner">
      <div class="auth-form-eyebrow">Espace Client</div>
      <h1 class="auth-form-title">Connexion</h1>
      <p class="auth-form-sub">
        Pas encore inscrit ?
        <a href="register.php<?= isset($_GET['redirect']) ? '?redirect='.e($_GET['redirect']) : '' ?><?= isset($_GET['voiture']) ? '&voiture='.(int)$_GET['voiture'] : '' ?>">
          Créer un compte →
        </a>
      </p>

      <?php if ($error): ?>
        <!-- XSS : la fonction e() échappe toutes les variables affichées -->
        <?= alertError($error) ?>
      <?php endif; ?>

      <?php if (isset($_GET['redirect']) && $_GET['redirect'] === 'essai'): ?>
        <div class="alert alert-info">🔑 Connectez-vous pour réserver votre essai gratuit.</div>
      <?php endif; ?>

      <!-- CSRF : csrfField() génère le token caché dans le formulaire -->
      <form method="POST" class="auth-form" novalidate>
        <?= csrfField() ?>

        <div class="form-group">
          <label class="form-label">Adresse Email</label>
          <!-- e() empêche l'affichage de code HTML injecté dans le champ -->
          <input type="email" name="email" class="form-input"
                 placeholder="votre@email.mu"
                 value="<?= e($_POST['email'] ?? '') ?>"
                 maxlength="150" required autocomplete="email">
        </div>

        <div class="form-group">
          <label class="form-label">Mot de Passe</label>
          <div class="input-password-wrap">
            <input type="password" name="password" id="password" class="form-input"
                   placeholder="••••••••" required maxlength="255" autocomplete="current-password">
            <button type="button" class="toggle-pass" onclick="togglePass()">👁</button>
          </div>
        </div>

        <button type="submit" class="btn-submit">Se Connecter →</button>
      </form>

      <div class="auth-divider"><span>ou</span></div>
      <p class="auth-switch">Nouveau client ? <a href="register.php">Créer un compte gratuitement</a></p>
    </div>
  </div>
</div>

<script>
// Afficher/masquer le mot de passe
function togglePass() {
    var p = document.getElementById('password');
    p.type = p.type === 'password' ? 'text' : 'password';
}

// Validation côté client (complément de la validation PHP)
document.querySelector('.auth-form').addEventListener('submit', function(e) {
    var email = this.querySelector('[name="email"]').value.trim();
    var pass  = this.querySelector('[name="password"]').value;
    // Vérification basique avant envoi
    if (!email || !pass) {
        e.preventDefault();
        alert('Veuillez remplir tous les champs.');
        return;
    }
    // Vérification format email (double sécurité client)
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        e.preventDefault();
        alert('Adresse email invalide.');
    }
});
</script>
</body>
</html>
