<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin — SuperCar</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
<style>
.modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.85); z-index:999; align-items:center; justify-content:center; }
.modal-overlay.open { display:flex; }
.modal-box { background:#161616; border-top:3px solid var(--a-gold); width:100%; max-width:700px; max-height:90vh; overflow-y:auto; padding:40px; position:relative; margin:20px; }
.modal-close { position:absolute; top:16px; right:20px; background:none; border:none; color:var(--a-silver); font-size:24px; cursor:pointer; }
.modal-close:hover { color:var(--a-white); }
.modal-title { font-family:'Barlow Condensed',sans-serif; font-size:24px; font-weight:800; text-transform:uppercase; letter-spacing:2px; margin-bottom:24px; padding-bottom:16px; border-bottom:1px solid rgba(255,255,255,0.08); }
.msg-meta { display:grid; grid-template-columns:130px 1fr; gap:0; margin-bottom:20px; }
.msg-meta-key { font-size:11px; letter-spacing:2px; color:var(--a-gold); text-transform:uppercase; padding:8px 0; border-bottom:1px solid rgba(255,255,255,0.05); }
.msg-meta-val { font-size:13px; color:var(--a-light); padding:8px 0; border-bottom:1px solid rgba(255,255,255,0.05); }
.msg-full-box { background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.08); padding:20px; font-size:14px; color:var(--a-light); line-height:1.8; white-space:pre-wrap; margin-top:12px; }
.admin-btn-edit-sm { background:transparent; border:1px solid rgba(201,168,76,0.4); color:var(--a-gold); padding:6px 12px; font-size:11px; letter-spacing:1px; text-transform:uppercase; cursor:pointer; font-family:'Barlow Condensed',sans-serif; font-weight:600; transition:all 0.2s; text-decoration:none; display:inline-block; margin-right:4px; }
.admin-btn-edit-sm:hover { background:rgba(201,168,76,0.1); }
.admin-btn-cancel { background:transparent; border:1px solid rgba(255,255,255,0.15); color:var(--a-silver); padding:12px 20px; font-size:12px; letter-spacing:2px; text-transform:uppercase; cursor:pointer; font-family:'Barlow Condensed',sans-serif; font-weight:600; transition:all 0.2s; text-decoration:none; display:inline-block; }
.admin-btn-cancel:hover { border-color:rgba(255,255,255,0.4); color:var(--a-white); }
</style>
</head>
<body class="admin-body">
<?php
session_name('supercar_admin');
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once '../config/db.php';
$pdo = getDB();

// ===== ACTIONS POST =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_essai_statut') {
        $pdo->prepare("UPDATE demandes_essai SET statut=? WHERE id=?")->execute([$_POST['statut'],(int)$_POST['essai_id']]);
        header('Location: dashboard.php?tab=essais&ok=Statut+mis+à+jour'); exit;
    }
    if ($action === 'add_voiture') {
        $pdo->prepare("INSERT INTO voitures (marque_id,modele,annee,categorie,prix,chevaux,carburant,couleur,description,badge) VALUES (?,?,?,?,?,?,?,?,?,?)")->execute([(int)$_POST['marque_id'],$_POST['modele'],(int)$_POST['annee'],$_POST['categorie'],floatval($_POST['prix']),(int)$_POST['chevaux'],$_POST['carburant'],$_POST['couleur'],$_POST['description'],$_POST['badge']]);
        header('Location: dashboard.php?tab=voitures&ok=Voiture+ajoutée'); exit;
    }
    if ($action === 'edit_voiture') {
        $pdo->prepare("UPDATE voitures SET marque_id=?,modele=?,annee=?,categorie=?,prix=?,chevaux=?,carburant=?,couleur=?,description=?,badge=? WHERE id=?")->execute([(int)$_POST['marque_id'],$_POST['modele'],(int)$_POST['annee'],$_POST['categorie'],floatval($_POST['prix']),(int)$_POST['chevaux'],$_POST['carburant'],$_POST['couleur'],$_POST['description'],$_POST['badge'],(int)$_POST['voiture_id']]);
        header('Location: dashboard.php?tab=voitures&ok=Voiture+modifiée'); exit;
    }
    if ($action === 'delete_voiture') {
        $pdo->prepare("UPDATE voitures SET actif=0 WHERE id=?")->execute([(int)$_POST['voiture_id']]);
        header('Location: dashboard.php?tab=voitures&ok=Voiture+supprimée'); exit;
    }
    if ($action === 'add_marque') {
        $pdo->prepare("INSERT INTO marques (nom,pays_origine,description) VALUES (?,?,?)")->execute([$_POST['nom'],$_POST['pays'],$_POST['description']]);
        header('Location: dashboard.php?tab=marques&ok=Marque+ajoutée'); exit;
    }
    if ($action === 'delete_marque') {
        $pdo->prepare("UPDATE marques SET actif=0 WHERE id=?")->execute([(int)$_POST['marque_id']]);
        header('Location: dashboard.php?tab=marques&ok=Marque+désactivée'); exit;
    }
    if ($action === 'update_contact') {
        $pdo->prepare("UPDATE contacts SET statut=? WHERE id=?")->execute([$_POST['statut'],(int)$_POST['contact_id']]);
        header('Location: dashboard.php?tab=messages&ok=Statut+mis+à+jour'); exit;
    }
    if ($action === 'add_service') {
        $pdo->prepare("INSERT INTO services (titre,description,icone) VALUES (?,?,?)")->execute([$_POST['titre'],$_POST['description'],$_POST['icone']]);
        header('Location: dashboard.php?tab=services&ok=Service+ajouté'); exit;
    }
    if ($action === 'edit_service') {
        $pdo->prepare("UPDATE services SET titre=?,description=?,icone=?,actif=? WHERE id=?")->execute([$_POST['titre'],$_POST['description'],$_POST['icone'],(int)$_POST['actif'],(int)$_POST['service_id']]);
        header('Location: dashboard.php?tab=services&ok=Service+modifié'); exit;
    }
    if ($action === 'delete_service') {
        $pdo->prepare("DELETE FROM services WHERE id=?")->execute([(int)$_POST['service_id']]);
        header('Location: dashboard.php?tab=services&ok=Service+supprimé'); exit;
    }
}

// ===== DONNÉES =====
// Appel procédure stockée — closeCursor() obligatoire après CALL avec PDO
$stmt  = $pdo->query("CALL GetStatsDashboard()");
$stats = $stmt->fetch();
$stmt->closeCursor();
unset($stmt);
$essais   = $pdo->query("SELECT de.*,c.prenom,c.nom,c.email,c.telephone,v.modele,m.nom as marque FROM demandes_essai de JOIN clients c ON de.client_id=c.id JOIN voitures v ON de.voiture_id=v.id JOIN marques m ON v.marque_id=m.id ORDER BY de.created_at DESC")->fetchAll();
$voitures = $pdo->query("SELECT v.*,m.nom as marque_nom FROM voitures v JOIN marques m ON v.marque_id=m.id WHERE v.actif=1 ORDER BY m.nom,v.modele")->fetchAll();
$messages = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
$marques  = $pdo->query("SELECT m.*,COUNT(v.id) as nb_voitures FROM marques m LEFT JOIN voitures v ON m.id=v.marque_id AND v.actif=1 GROUP BY m.id ORDER BY m.nom")->fetchAll();
$clients  = $pdo->query("SELECT c.*,COUNT(de.id) as nb_essais FROM clients c LEFT JOIN demandes_essai de ON c.id=de.client_id GROUP BY c.id ORDER BY c.created_at DESC")->fetchAll();
$services = $pdo->query("SELECT * FROM services ORDER BY id ASC")->fetchAll();

$activeTab = $_GET['tab'] ?? 'dashboard';
$okMsg     = $_GET['ok']  ?? '';

// Voiture à éditer
$editVoiture = null;
if ($activeTab==='voitures' && isset($_GET['edit'])) {
    $s=$pdo->prepare("SELECT * FROM voitures WHERE id=?"); $s->execute([(int)$_GET['edit']]); $editVoiture=$s->fetch();
}
// Service à éditer
$editService = null;
if ($activeTab==='services' && isset($_GET['edit'])) {
    $s=$pdo->prepare("SELECT * FROM services WHERE id=?"); $s->execute([(int)$_GET['edit']]); $editService=$s->fetch();
}
// Message à voir
$viewMessage = null;
if (isset($_GET['msg'])) {
    $s=$pdo->prepare("SELECT * FROM contacts WHERE id=?"); $s->execute([(int)$_GET['msg']]); $viewMessage=$s->fetch();
    if ($viewMessage && $viewMessage['statut']==='Non lu') {
        $pdo->prepare("UPDATE contacts SET statut='Lu' WHERE id=?")->execute([$viewMessage['id']]);
        $viewMessage['statut']='Lu';
    }
}
?>

<!-- SIDEBAR -->
<aside class="admin-sidebar">
  <div class="sidebar-logo">SUPER<span>CAR</span></div>
  <div class="sidebar-admin-name"><?= htmlspecialchars($_SESSION['admin_nom']) ?></div>
  <div class="sidebar-role"><?= htmlspecialchars($_SESSION['admin_role']) ?></div>
  <nav class="sidebar-nav">
    <a href="?tab=dashboard" class="<?= $activeTab==='dashboard'?'active':'' ?>">📊 Dashboard</a>
    <a href="?tab=voitures"  class="<?= $activeTab==='voitures' ?'active':'' ?>">🚗 Voitures</a>
    <a href="?tab=marques"   class="<?= $activeTab==='marques'  ?'active':'' ?>">🏷️ Marques</a>
    <a href="?tab=services"  class="<?= $activeTab==='services' ?'active':'' ?>">⚙️ Services</a>
    <a href="?tab=essais"    class="<?= $activeTab==='essais'   ?'active':'' ?>">📅 Demandes d'Essai
      <?php if($stats && $stats['essais_en_attente']>0): ?><span class="badge-count"><?= $stats['essais_en_attente'] ?></span><?php endif; ?>
    </a>
    <a href="?tab=messages"  class="<?= $activeTab==='messages' ?'active':'' ?>">💬 Messages
      <?php if($stats && $stats['messages_non_lus']>0): ?><span class="badge-count"><?= $stats['messages_non_lus'] ?></span><?php endif; ?>
    </a>
    <a href="?tab=clients"   class="<?= $activeTab==='clients'  ?'active':'' ?>">👥 Clients</a>
  </nav>
  <a href="logout.php" class="sidebar-logout">⏻ Déconnecter</a>
</aside>

<!-- MAIN -->
<main class="admin-main">
  <div class="admin-topbar">
    <div class="admin-topbar-title">
      <?php $titles=['dashboard'=>'Dashboard','voitures'=>'Gestion Voitures','marques'=>'Gestion Marques','services'=>'Gestion Services','essais'=>"Demandes d'Essai",'messages'=>'Messages','clients'=>'Clients']; echo $titles[$activeTab]??'Dashboard'; ?>
    </div>
    <div class="admin-topbar-date"><?= date('d/m/Y H:i') ?></div>
  </div>

  <?php if($okMsg): ?><div class="admin-success-banner">✓ <?= htmlspecialchars(urldecode($okMsg)) ?></div><?php endif; ?>

  <!-- DASHBOARD -->
  <?php if($activeTab==='dashboard'): ?>
  <div class="dash-stats">
    <div class="dash-stat gold">  <div class="ds-num"><?= $stats['total_voitures'] ?></div>  <div class="ds-label">Voitures</div></div>
    <div class="dash-stat yellow"><div class="ds-num"><?= $stats['essais_en_attente'] ?></div><div class="ds-label">Essais en attente</div></div>
    <div class="dash-stat green"> <div class="ds-num"><?= $stats['essais_confirmes'] ?></div> <div class="ds-label">Essais confirmés</div></div>
    <div class="dash-stat red">   <div class="ds-num"><?= $stats['messages_non_lus'] ?></div> <div class="ds-label">Messages non lus</div></div>
    <div class="dash-stat blue">  <div class="ds-num"><?= $stats['total_clients'] ?></div>    <div class="ds-label">Clients inscrits</div></div>
    <div class="dash-stat gray">  <div class="ds-num"><?= $stats['total_marques'] ?></div>    <div class="ds-label">Marques actives</div></div>
  </div>
  <div class="dash-recent">
    <div class="dash-recent-title">Dernières Demandes d'Essai</div>
    <table class="admin-table">
      <thead><tr><th>Client</th><th>Véhicule</th><th>Date</th><th>Heure</th><th>Statut</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach(array_slice($essais,0,5) as $e): ?>
        <tr>
          <td><?= htmlspecialchars($e['prenom'].' '.$e['nom']) ?></td>
          <td><?= htmlspecialchars($e['marque'].' '.$e['modele']) ?></td>
          <td><?= date('d/m/Y',strtotime($e['date_essai'])) ?></td>
          <td><?= substr($e['heure_essai'],0,5) ?></td>
          <td><span class="status-tag status-<?= strtolower(str_replace([' ','é','è'],'-',$e['statut'])) ?>"><?= $e['statut'] ?></span></td>
          <td><a href="?tab=essais" class="admin-link">Gérer →</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if(!$essais): ?><tr><td colspan="6" style="text-align:center;color:var(--a-silver);padding:30px;">Aucune demande.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

  <!-- VOITURES -->
  <?php if($activeTab==='voitures'): ?>
  <div class="admin-section-form">
    <?php if($editVoiture): ?>
    <div class="asf-title">✏️ Modifier — <?= htmlspecialchars($editVoiture['modele']) ?></div>
    <form method="POST">
      <input type="hidden" name="action" value="edit_voiture">
      <input type="hidden" name="voiture_id" value="<?= $editVoiture['id'] ?>">
    <?php else: ?>
    <div class="asf-title">➕ Ajouter un Véhicule</div>
    <form method="POST">
      <input type="hidden" name="action" value="add_voiture">
    <?php endif; ?>
      <div class="aif-grid">
        <div class="form-group"><label class="admin-label">Marque *</label>
          <select name="marque_id" class="admin-select" required>
            <?php foreach($marques as $m): ?><option value="<?= $m['id'] ?>" <?= isset($editVoiture)&&$editVoiture['marque_id']==$m['id']?'selected':'' ?>><?= htmlspecialchars($m['nom']) ?></option><?php endforeach; ?>
          </select></div>
        <div class="form-group"><label class="admin-label">Modèle *</label><input type="text" name="modele" class="admin-input" value="<?= htmlspecialchars($editVoiture['modele']??'') ?>" placeholder="Ex: Série 5" required></div>
        <div class="form-group"><label class="admin-label">Année *</label><input type="number" name="annee" class="admin-input" value="<?= $editVoiture['annee']??'' ?>" placeholder="2025" required></div>
        <div class="form-group"><label class="admin-label">Catégorie *</label>
          <select name="categorie" class="admin-select" required>
            <?php foreach(['Berline','SUV','Sport','Électrique'] as $cat): ?><option <?= isset($editVoiture)&&$editVoiture['categorie']===$cat?'selected':'' ?>><?= $cat ?></option><?php endforeach; ?>
          </select></div>
        <div class="form-group"><label class="admin-label">Prix (Rs) *</label><input type="number" name="prix" class="admin-input" value="<?= $editVoiture['prix']??'' ?>" placeholder="2500000" required></div>
        <div class="form-group"><label class="admin-label">Chevaux</label><input type="number" name="chevaux" class="admin-input" value="<?= $editVoiture['chevaux']??'' ?>" placeholder="245"></div>
        <div class="form-group"><label class="admin-label">Carburant</label><input type="text" name="carburant" class="admin-input" value="<?= htmlspecialchars($editVoiture['carburant']??'') ?>" placeholder="Essence"></div>
        <div class="form-group"><label class="admin-label">Couleur</label><input type="text" name="couleur" class="admin-input" value="<?= htmlspecialchars($editVoiture['couleur']??'') ?>" placeholder="Blanc Alpin"></div>
        <div class="form-group"><label class="admin-label">Badge</label><input type="text" name="badge" class="admin-input" value="<?= htmlspecialchars($editVoiture['badge']??'') ?>" placeholder="NOUVEAU"></div>
      </div>
      <div class="form-group" style="margin-top:12px;"><label class="admin-label">Description</label>
        <textarea name="description" class="admin-textarea" rows="2"><?= htmlspecialchars($editVoiture['description']??'') ?></textarea></div>
      <div style="display:flex;gap:12px;margin-top:16px;">
        <button type="submit" class="admin-btn-primary"><?= $editVoiture ? '💾 Enregistrer les Modifications' : '➕ Ajouter au Catalogue' ?></button>
        <?php if($editVoiture): ?><a href="?tab=voitures" class="admin-btn-cancel">✕ Annuler</a><?php endif; ?>
      </div>
    </form>
  </div>
  <table class="admin-table" style="margin:0 40px 40px;width:calc(100% - 80px);">
    <thead><tr><th>#</th><th>Marque</th><th>Modèle</th><th>Année</th><th>Catégorie</th><th>Prix (Rs)</th><th>Ch.</th><th>Badge</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach($voitures as $v): ?>
      <tr>
        <td><?= $v['id'] ?></td><td><?= htmlspecialchars($v['marque_nom']) ?></td>
        <td><strong><?= htmlspecialchars($v['modele']) ?></strong></td>
        <td><?= $v['annee'] ?></td><td><?= $v['categorie'] ?></td>
        <td><?= number_format($v['prix'],0,',',' ') ?></td><td><?= $v['chevaux'] ?></td>
        <td><?= $v['badge']?'<span class="car-badge-small">'.$v['badge'].'</span>':'—' ?></td>
        <td style="white-space:nowrap;">
          <a href="?tab=voitures&edit=<?= $v['id'] ?>" class="admin-btn-edit-sm">✏️ Modifier</a>
          <form method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cette voiture ?')">
            <input type="hidden" name="action" value="delete_voiture"><input type="hidden" name="voiture_id" value="<?= $v['id'] ?>">
            <button type="submit" class="admin-btn-danger-sm">🗑 Suppr.</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>

  <!-- MARQUES -->
  <?php if($activeTab==='marques'): ?>
  <div class="admin-section-form">
    <div class="asf-title">➕ Ajouter une Marque</div>
    <form method="POST"><input type="hidden" name="action" value="add_marque">
      <div class="aif-grid" style="grid-template-columns:repeat(3,1fr);">
        <div class="form-group"><label class="admin-label">Nom *</label><input type="text" name="nom" class="admin-input" placeholder="Ex: Audi" required></div>
        <div class="form-group"><label class="admin-label">Pays d'Origine *</label><input type="text" name="pays" class="admin-input" placeholder="Allemagne" required></div>
        <div class="form-group"><label class="admin-label">Description</label><input type="text" name="description" class="admin-input" placeholder="Description courte"></div>
      </div>
      <button type="submit" class="admin-btn-primary" style="margin-top:16px;">➕ Ajouter</button>
    </form>
  </div>
  <table class="admin-table" style="margin:0 40px 40px;width:calc(100% - 80px);">
    <thead><tr><th>#</th><th>Marque</th><th>Pays</th><th>Nb Voitures</th><th>Statut</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach($marques as $m): ?>
      <tr><td><?= $m['id'] ?></td><td><strong><?= htmlspecialchars($m['nom']) ?></strong></td><td><?= htmlspecialchars($m['pays_origine']) ?></td><td><?= $m['nb_voitures'] ?></td>
        <td><span class="status-tag status-confirme"><?= $m['actif']?'Actif':'Inactif' ?></span></td>
        <td><form method="POST" style="display:inline;" onsubmit="return confirm('Désactiver ?')"><input type="hidden" name="action" value="delete_marque"><input type="hidden" name="marque_id" value="<?= $m['id'] ?>"><button type="submit" class="admin-btn-danger-sm">Désactiver</button></form></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>

  <!-- SERVICES -->
  <?php if($activeTab==='services'): ?>
  <div class="admin-section-form">
    <?php if($editService): ?>
    <div class="asf-title">✏️ Modifier — <?= htmlspecialchars($editService['titre']) ?></div>
    <form method="POST"><input type="hidden" name="action" value="edit_service"><input type="hidden" name="service_id" value="<?= $editService['id'] ?>">
    <?php else: ?>
    <div class="asf-title">➕ Ajouter un Service</div>
    <form method="POST"><input type="hidden" name="action" value="add_service">
    <?php endif; ?>
      <div class="aif-grid" style="grid-template-columns:80px 1fr <?= $editService?'120px':'' ?>;">
        <div class="form-group"><label class="admin-label">Icône</label><input type="text" name="icone" class="admin-input" value="<?= htmlspecialchars($editService['icone']??'') ?>" placeholder="🔧"></div>
        <div class="form-group"><label class="admin-label">Titre *</label><input type="text" name="titre" class="admin-input" value="<?= htmlspecialchars($editService['titre']??'') ?>" placeholder="Ex: Maintenance" required></div>
        <?php if($editService): ?>
        <div class="form-group"><label class="admin-label">Visible</label>
          <select name="actif" class="admin-select"><option value="1" <?= $editService['actif']?'selected':'' ?>>Oui</option><option value="0" <?= !$editService['actif']?'selected':'' ?>>Non</option></select>
        </div><?php endif; ?>
      </div>
      <div class="form-group" style="margin-top:8px;"><label class="admin-label">Description</label>
        <textarea name="description" class="admin-textarea" rows="2" placeholder="Description du service..."><?= htmlspecialchars($editService['description']??'') ?></textarea></div>
      <div style="display:flex;gap:12px;margin-top:16px;">
        <button type="submit" class="admin-btn-primary"><?= $editService?'💾 Enregistrer':'➕ Ajouter le Service' ?></button>
        <?php if($editService): ?><a href="?tab=services" class="admin-btn-cancel">✕ Annuler</a><?php endif; ?>
      </div>
    </form>
  </div>
  <table class="admin-table" style="margin:0 40px 40px;width:calc(100% - 80px);">
    <thead><tr><th>#</th><th>Icône</th><th>Titre</th><th>Description</th><th>Visible</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach($services as $s): ?>
      <tr><td><?= $s['id'] ?></td><td style="font-size:22px;text-align:center;"><?= $s['icone'] ?></td>
        <td><strong><?= htmlspecialchars($s['titre']) ?></strong></td>
        <td style="font-size:12px;color:var(--a-silver);max-width:280px;"><?= htmlspecialchars(substr($s['description'],0,65)) ?>...</td>
        <td><span class="status-tag <?= $s['actif']?'status-confirme':'status-annule' ?>"><?= $s['actif']?'Oui':'Non' ?></span></td>
        <td style="white-space:nowrap;">
          <a href="?tab=services&edit=<?= $s['id'] ?>" class="admin-btn-edit-sm">✏️ Modifier</a>
          <form method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce service ?')"><input type="hidden" name="action" value="delete_service"><input type="hidden" name="service_id" value="<?= $s['id'] ?>"><button type="submit" class="admin-btn-danger-sm">🗑 Suppr.</button></form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if(!$services): ?><tr><td colspan="6" style="text-align:center;color:var(--a-silver);padding:30px;">Aucun service.</td></tr><?php endif; ?>
    </tbody>
  </table>
  <?php endif; ?>

  <!-- ESSAIS -->
  <?php if($activeTab==='essais'): ?>
  <table class="admin-table" style="margin:40px;width:calc(100% - 80px);">
    <thead><tr><th>#</th><th>Client</th><th>Email</th><th>Tél.</th><th>Véhicule</th><th>Date</th><th>Heure</th><th>Statut</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach($essais as $e): ?>
      <tr>
        <td>E<?= str_pad($e['id'],3,'0',STR_PAD_LEFT) ?></td>
        <td><strong><?= htmlspecialchars($e['prenom'].' '.$e['nom']) ?></strong></td>
        <td><?= htmlspecialchars($e['email']) ?></td><td><?= htmlspecialchars($e['telephone']) ?></td>
        <td><?= htmlspecialchars($e['marque'].' '.$e['modele']) ?></td>
        <td><?= date('d/m/Y',strtotime($e['date_essai'])) ?></td><td><?= substr($e['heure_essai'],0,5) ?></td>
        <td><span class="status-tag status-<?= strtolower(str_replace([' ','é','è','î'],['-','e','e','i'],$e['statut'])) ?>"><?= $e['statut'] ?></span></td>
        <td><form method="POST" style="display:flex;gap:6px;align-items:center;">
          <input type="hidden" name="action" value="update_essai_statut"><input type="hidden" name="essai_id" value="<?= $e['id'] ?>">
          <select name="statut" class="admin-select-sm"><?php foreach(['En attente','Confirmé','Annulé','Terminé'] as $st): ?><option <?= $e['statut']===$st?'selected':'' ?>><?= $st ?></option><?php endforeach; ?></select>
          <button type="submit" class="admin-btn-sm">OK</button>
        </form></td>
      </tr>
      <?php endforeach; ?>
      <?php if(!$essais): ?><tr><td colspan="9" style="text-align:center;color:var(--a-silver);padding:30px;">Aucune demande d'essai.</td></tr><?php endif; ?>
    </tbody>
  </table>
  <?php endif; ?>

  <!-- MESSAGES -->
  <?php if($activeTab==='messages'): ?>
  <table class="admin-table" style="margin:40px;width:calc(100% - 80px);">
    <thead><tr><th>#</th><th>Nom</th><th>Email</th><th>Sujet</th><th>Date</th><th>Statut</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach($messages as $c): ?>
      <tr class="<?= $c['statut']==='Non lu'?'row-unread':'' ?>">
        <td>M<?= str_pad($c['id'],3,'0',STR_PAD_LEFT) ?></td>
        <td><strong><?= htmlspecialchars($c['prenom'].' '.$c['nom']) ?></strong></td>
        <td><?= htmlspecialchars($c['email']) ?></td>
        <td><?= htmlspecialchars(substr($c['sujet'],0,36)) ?><?= strlen($c['sujet'])>36?'…':'' ?></td>
        <td><?= date('d/m/Y',strtotime($c['created_at'])) ?></td>
        <td><span class="status-tag status-<?= strtolower(str_replace([' ','-'],'-',$c['statut'])) ?>"><?= $c['statut'] ?></span></td>
        <td style="white-space:nowrap;">
          <a href="?tab=messages&msg=<?= $c['id'] ?>" class="admin-btn-edit-sm">👁 Voir</a>
          <form method="POST" style="display:inline;">
            <input type="hidden" name="action" value="update_contact"><input type="hidden" name="contact_id" value="<?= $c['id'] ?>">
            <select name="statut" class="admin-select-sm"><?php foreach(['Non lu','Lu','Traité'] as $st): ?><option <?= $c['statut']===$st?'selected':'' ?>><?= $st ?></option><?php endforeach; ?></select>
            <button type="submit" class="admin-btn-sm">OK</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if(!$messages): ?><tr><td colspan="7" style="text-align:center;color:var(--a-silver);padding:30px;">Aucun message.</td></tr><?php endif; ?>
    </tbody>
  </table>
  <?php endif; ?>

  <!-- CLIENTS -->
  <?php if($activeTab==='clients'): ?>
  <table class="admin-table" style="margin:40px;width:calc(100% - 80px);">
    <thead><tr><th>#</th><th>Nom</th><th>Email</th><th>Téléphone</th><th>Essais</th><th>Inscrit le</th></tr></thead>
    <tbody>
      <?php foreach($clients as $cl): ?>
      <tr>
        <td><?= $cl['id'] ?></td><td><strong><?= htmlspecialchars($cl['prenom'].' '.$cl['nom']) ?></strong></td>
        <td><?= htmlspecialchars($cl['email']) ?></td><td><?= htmlspecialchars($cl['telephone']?:'—') ?></td>
        <td><?= $cl['nb_essais'] ?></td><td><?= date('d/m/Y',strtotime($cl['created_at'])) ?></td>
      </tr>
      <?php endforeach; ?>
      <?php if(!$clients): ?><tr><td colspan="6" style="text-align:center;color:var(--a-silver);padding:30px;">Aucun client.</td></tr><?php endif; ?>
    </tbody>
  </table>
  <?php endif; ?>

</main>

<!-- MODAL MESSAGE COMPLET -->
<?php if($viewMessage): ?>
<div class="modal-overlay open" onclick="if(event.target===this)closeModal()">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal()">×</button>
    <div class="modal-title">💬 Message de <?= htmlspecialchars($viewMessage['prenom'].' '.$viewMessage['nom']) ?></div>
    <div class="msg-meta">
      <div class="msg-meta-key">Nom</div><div class="msg-meta-val"><?= htmlspecialchars($viewMessage['prenom'].' '.$viewMessage['nom']) ?></div>
      <div class="msg-meta-key">Email</div><div class="msg-meta-val"><a href="mailto:<?= htmlspecialchars($viewMessage['email']) ?>" style="color:var(--a-gold);"><?= htmlspecialchars($viewMessage['email']) ?></a></div>
      <div class="msg-meta-key">Téléphone</div><div class="msg-meta-val"><?= htmlspecialchars($viewMessage['telephone']?:'—') ?></div>
      <div class="msg-meta-key">Sujet</div><div class="msg-meta-val"><?= htmlspecialchars($viewMessage['sujet']) ?></div>
      <div class="msg-meta-key">Date</div><div class="msg-meta-val"><?= date('d/m/Y à H:i',strtotime($viewMessage['created_at'])) ?></div>
      <div class="msg-meta-key">Statut</div><div class="msg-meta-val"><span class="status-tag status-lu"><?= $viewMessage['statut'] ?></span></div>
    </div>
    <div class="admin-label" style="margin-bottom:8px;">Message :</div>
    <div class="msg-full-box"><?= htmlspecialchars($viewMessage['message']) ?></div>
    <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap;">
      <a href="mailto:<?= htmlspecialchars($viewMessage['email']) ?>?subject=Re:+<?= urlencode($viewMessage['sujet']) ?>" class="admin-btn-primary">✉️ Répondre par Email</a>
      <form method="POST" style="display:inline;">
        <input type="hidden" name="action" value="update_contact"><input type="hidden" name="contact_id" value="<?= $viewMessage['id'] ?>"><input type="hidden" name="statut" value="Traité">
        <button type="submit" class="admin-btn-sm" style="padding:12px 20px;">✓ Marquer Traité</button>
      </form>
      <a href="?tab=messages" class="admin-btn-cancel">← Retour</a>
    </div>
  </div>
</div>
<script>
function closeModal(){window.location.href='?tab=messages';}
document.addEventListener('keydown',function(e){if(e.key==='Escape')closeModal();});
</script>
<?php endif; ?>

</body>
</html>