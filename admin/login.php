<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Administration — SuperCar</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-login-page">
<?php
// ============================================================
// admin/login.php — Connexion Administrateur
// Protections : CSRF, Brute Force, XSS, Validation, SHA-256
// Session admin SÉPARÉE de la session client
// ============================================================

// Session admin avec nom différent pour isoler des clients
session_name('supercar_admin');
session_start();

require_once '../config/security.php';
require_once '../config/db.php';

// Rediriger si déjà connecté
if (isset($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }

$error = '';

// Récupérer l'IP pour anti brute-force
$ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$ip = 'admin_' . trim(explode(',', $ip)[0]); // préfixe "admin_" pour séparer des tentatives client

// Vérifier blocage
if (isLockedOut($ip)) {
    $minutesRestantes = ceil(getLockoutRemaining($ip) / 60);
    $error = "Compte bloqué après trop de tentatives. Réessayez dans {$minutesRestantes} minute(s).";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {

    // 1. CSRF
    csrfVerify();

    // 2. VALIDATION
    $username = validateText($_POST['username'] ?? '', 1, 100);
    $password = $_POST['password'] ?? '';

    if (!$username || empty($password)) {
        $error = 'Veuillez saisir vos identifiants.';
    } else {
        $pdo  = getDB();
        // 3. REQUÊTE PRÉPARÉE
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && hash('sha256', $password) === $admin['mot_de_passe']) {
            // ✅ SUCCÈS : réinitialiser tentatives + régénérer session
            resetAttempts($ip);
            session_regenerate_id(true);

            $_SESSION['admin_id']       = (int)$admin['id'];
            $_SESSION['admin_username'] = sanitize($admin['username']);
            $_SESSION['admin_nom']      = sanitize($admin['nom_complet']);
            $_SESSION['admin_role']     = sanitize($admin['role']);

            // MAJ dernière connexion
            $pdo->prepare("UPDATE admins SET derniere_connexion = NOW() WHERE id = ?")->execute([$admin['id']]);

            header('Location: dashboard.php'); exit;
        } else {
            // ❌ ÉCHEC : enregistrer tentative brute force
            recordFailedAttempt($ip);
            $remaining = getRemainingAttempts($ip);
            if ($remaining <= 0) {
                $error = 'Compte bloqué. Réessayez dans 15 minutes.';
            } elseif ($remaining <= 2) {
                $error = "Identifiants incorrects. {$remaining} tentative(s) restante(s).";
            } else {
                $error = 'Identifiants incorrects.';
            }
        }
    }
}
?>

<div class="admin-login-wrap">
  <div class="admin-login-left">
    <div class="al-brand">SUPER<span>CAR</span></div>
    <div class="al-module">Module Administration</div>
    <div class="al-divider"></div>
    <div class="al-info">Accès réservé au personnel autorisé de SuperCar Ltd.</div>
    <div class="al-features">
      <div>🚗 Gestion du catalogue voitures</div>
      <div>📅 Suivi des demandes d'essai</div>
      <div>⚙️ Gestion des services</div>
      <div>💬 Messages clients</div>
      <div>📊 Tableau de bord</div>
    </div>
  </div>

  <div class="admin-login-right">
    <div class="admin-login-box">
      <div class="alb-title">Connexion Administrateur</div>
      <div class="alb-sub">Espace privé — Accès restreint</div>

      <?php if ($error): ?>
        <!-- e() : protection XSS sur le message d'erreur -->
        <div class="admin-alert-error">✕ <?= e($error) ?></div>
      <?php endif; ?>

      <!-- CSRF token caché dans le formulaire -->
      <form method="POST" class="admin-login-form">
        <?= csrfField() ?>

        <div class="form-group">
          <label class="admin-label">Identifiant</label>
          <input type="text" name="username" class="admin-input"
                 placeholder="Nom d'utilisateur"
                 value="<?= e($_POST['username'] ?? '') ?>"
                 maxlength="100" autofocus required autocomplete="username">
        </div>
        <div class="form-group">
          <label class="admin-label">Mot de Passe</label>
          <input type="password" name="password" id="ap" class="admin-input"
                 placeholder="••••••••" maxlength="255" required autocomplete="current-password">
          <button type="button" class="admin-toggle-pass"
                  onclick="var f=document.getElementById('ap'); f.type=f.type==='password'?'text':'password'">👁</button>
        </div>
        <button type="submit" class="admin-login-btn">Accéder au Panneau →</button>
      </form>
      <div class="admin-login-hint">Démo : admin / admin2026</div>
    </div>
  </div>
</div>

</body>
</html>
