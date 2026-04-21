<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Demande d'Essai — SuperCar</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php
// ============================================================
// essai.php — Demande d'Essai (accès réservé aux clients connectés)
// Protections : Auth, CSRF, XSS, Validation, SQL préparé
// ============================================================

session_start();
require_once '../config/security.php';

// PROTECTION AUTHENTIFICATION : rediriger si non connecté
if (!isset($_SESSION['client_id'])) {
    $voiture = isset($_GET['voiture']) ? '?redirect=essai&voiture='.(int)$_GET['voiture'] : '?redirect=essai';
    header('Location: login.php' . $voiture);
    exit;
}

require_once '../config/db.php';
$pdo = getDB();

// Récupérer les voitures disponibles pour le select
$stmtV = $pdo->query(
    "SELECT v.*, m.nom as marque_nom FROM voitures v
     JOIN marques m ON v.marque_id = m.id
     WHERE v.actif = 1 ORDER BY m.nom, v.modele"
);
$voitures = $stmtV->fetchAll();

// Voiture présélectionnée depuis l'URL (sécurisée avec (int))
$preselect = isset($_GET['voiture']) ? (int)$_GET['voiture'] : 0;

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. VÉRIFICATION CSRF
    csrfVerify();

    // 2. VALIDATION STRICTE
    $voiture_id  = validateInt($_POST['voiture_id'] ?? 0, 1);
    $date_essai  = validateDate($_POST['date_essai'] ?? '', true); // doit être future
    // Heure : whitelist des créneaux autorisés
    $heuresAutorisees = ['09:00:00','10:00:00','11:00:00','14:00:00','15:00:00','16:00:00'];
    $heure_essai = validateEnum($_POST['heure_essai'] ?? '', $heuresAutorisees);
    $message     = sanitize($_POST['message'] ?? '', 1000);

    if (!$voiture_id)  { $error = 'Veuillez sélectionner un véhicule valide.'; }
    elseif (!$date_essai) { $error = 'Date invalide ou passée. Choisissez une date future.'; }
    elseif (!$heure_essai) { $error = 'Créneau horaire invalide.'; }
    else {
        // 3. Vérifier que la voiture existe réellement en BDD (éviter falsification ID)
        $checkV = $pdo->prepare("SELECT id FROM voitures WHERE id = ? AND actif = 1");
        $checkV->execute([$voiture_id]);
        if (!$checkV->fetch()) {
            $error = 'Véhicule introuvable.';
        } else {
            // 4. Vérifier doublon (même client + même voiture + même date)
            $check = $pdo->prepare(
                "SELECT id FROM demandes_essai WHERE client_id = ? AND voiture_id = ? AND date_essai = ?"
            );
            $check->execute([$_SESSION['client_id'], $voiture_id, $date_essai]);

            if ($check->fetch()) {
                $error = 'Vous avez déjà une demande pour ce véhicule à cette date.';
            } else {
                // 5. INSERTION avec requête préparée
                $stmt = $pdo->prepare(
                    "INSERT INTO demandes_essai (client_id, voiture_id, date_essai, heure_essai, message) VALUES (?, ?, ?, ?, ?)"
                );
                $stmt->execute([
                    (int)$_SESSION['client_id'],
                    $voiture_id,
                    $date_essai,
                    $heure_essai,
                    $message ?: null
                ]);
                $success = 'Votre demande a été enregistrée ! Notre équipe vous contactera sous 24h pour confirmer.';
            }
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
    <!-- e() : XSS sur le prénom affiché -->
    <span class="nav-user">👤 <?= e($_SESSION['client_prenom'] . ' ' . $_SESSION['client_nom']) ?></span>
    <a href="logout.php" class="nav-btn-ghost">Déconnexion</a>
  </div>
</nav>

<div class="page-header">
  <div class="page-header-inner">
    <div class="section-eyebrow">Réservation</div>
    <h1 class="section-title">DEMANDE<br><em>D'ESSAI</em></h1>
  </div>
  <div class="page-header-sub">Connecté : <strong style="color:var(--gold)"><?= e($_SESSION['client_prenom']) ?></strong></div>
</div>

<div class="essai-layout">

  <div class="essai-info-panel">
    <div class="info-block">
      <div class="info-icon">📅</div>
      <div><div class="info-title">Réservez en Ligne</div>
      <div class="info-desc">Confirmation par email sous 24h.</div></div>
    </div>
    <div class="info-block">
      <div class="info-icon">🚗</div>
      <div><div class="info-title">Essai au Siège Social</div>
      <div class="info-desc">Une voiture d'essai par modèle disponible.</div></div>
    </div>
    <div class="info-block">
      <div class="info-icon">🏠</div>
      <div><div class="info-title">Livraison à Domicile</div>
      <div class="info-desc">Depuis nos 4 entrepôts après achat.</div></div>
    </div>
    <div class="info-block">
      <div class="info-icon">💬</div>
      <div><div class="info-title">Conseil Personnalisé</div>
      <div class="info-desc">Notre équipe vous accompagne.</div></div>
    </div>

    <?php
    // Afficher les demandes récentes du client connecté
    $mesEssais = $pdo->prepare(
        "SELECT de.*, v.modele, m.nom as marque
         FROM demandes_essai de
         JOIN voitures v ON de.voiture_id = v.id
         JOIN marques m ON v.marque_id = m.id
         WHERE de.client_id = ?
         ORDER BY de.created_at DESC LIMIT 3"
    );
    $mesEssais->execute([(int)$_SESSION['client_id']]);
    $essaisList = $mesEssais->fetchAll();
    ?>
    <?php if ($essaisList): ?>
    <div class="mes-essais">
      <div class="mes-essais-title">Mes Demandes Récentes</div>
      <?php foreach ($essaisList as $essai): ?>
        <div class="essai-item">
          <!-- e() : XSS sur les données venant de la BDD -->
          <div class="essai-item-car"><?= e($essai['marque'] . ' ' . $essai['modele']) ?></div>
          <div class="essai-item-date"><?= date('d/m/Y', strtotime($essai['date_essai'])) ?> à <?= substr($essai['heure_essai'], 0, 5) ?></div>
          <div class="essai-item-status status-<?= e(strtolower(str_replace([' ','é','è'],['-','e','e'], $essai['statut']))) ?>">
            <?= e($essai['statut']) ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <div class="essai-form-panel">
    <div class="essai-form-title">Réserver Votre Essai</div>
    <div class="essai-form-sub">Champs * obligatoires.</div>

    <?php if ($error):   echo alertError($error);   endif; ?>
    <?php if ($success): echo alertSuccess($success); endif; ?>

    <!-- CSRF token -->
    <form method="POST" class="essai-form" novalidate>
      <?= csrfField() ?>

      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label">Prénom</label>
          <!-- Champs readonly : XSS protégé par e() -->
          <input type="text" class="form-input"
                 value="<?= e($_SESSION['client_prenom']) ?>"
                 readonly style="opacity:0.6;cursor:not-allowed;">
        </div>
        <div class="form-group">
          <label class="form-label">Nom</label>
          <input type="text" class="form-input"
                 value="<?= e($_SESSION['client_nom']) ?>"
                 readonly style="opacity:0.6;cursor:not-allowed;">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Véhicule Souhaité *</label>
        <select name="voiture_id" class="form-select" required>
          <option value="">— Sélectionnez un modèle —</option>
          <?php
          $currentMarque = '';
          foreach ($voitures as $v):
            if ($v['marque_nom'] !== $currentMarque) {
                if ($currentMarque !== '') echo '</optgroup>';
                // e() : XSS sur le nom de marque
                echo '<optgroup label="' . e($v['marque_nom']) . '">';
                $currentMarque = $v['marque_nom'];
            }
          ?>
            <option value="<?= (int)$v['id'] ?>"
              <?= ($preselect === (int)$v['id'] || (isset($_POST['voiture_id']) && (int)$_POST['voiture_id'] === (int)$v['id'])) ? 'selected' : '' ?>>
              <?= e($v['modele']) ?> (<?= (int)$v['annee'] ?>) — Rs <?= number_format($v['prix'],0,',',' ') ?>
            </option>
          <?php endforeach; if ($currentMarque) echo '</optgroup>'; ?>
        </select>
      </div>

      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label">Date Souhaitée * (à partir de demain)</label>
          <input type="date" name="date_essai" class="form-input"
                 min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                 value="<?= e($_POST['date_essai'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Heure *</label>
          <!-- Whitelist côté client aussi (double sécurité) -->
          <select name="heure_essai" class="form-select" required>
            <option value="">— Choisir —</option>
            <?php foreach (['09:00:00'=>'09:00 – 10:00','10:00:00'=>'10:00 – 11:00','11:00:00'=>'11:00 – 12:00','14:00:00'=>'14:00 – 15:00','15:00:00'=>'15:00 – 16:00','16:00:00'=>'16:00 – 17:00'] as $val=>$label): ?>
              <option value="<?= $val ?>" <?= (isset($_POST['heure_essai'])&&$_POST['heure_essai']===$val)?'selected':'' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Message (optionnel, max 1000 car.)</label>
        <textarea name="message" class="form-textarea" rows="4"
                  placeholder="Précisez vos besoins..." maxlength="1000"><?= e($_POST['message'] ?? '') ?></textarea>
      </div>

      <button type="submit" class="btn-submit">Confirmer la Demande d'Essai →</button>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
