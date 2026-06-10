<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../db.php';
 
// Ajouter manuellement
if($_SERVER['REQUEST_METHOD']==='POST'&&$_POST['action']==='ajouter'){
    $hash = password_hash($_POST['password_login'], PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO enseignants (nom,prenom,specialite,tel,email,email_login,password_login,statut,date_ajout) VALUES (?,?,?,?,?,?,?,'actif',NOW())")->execute([
        $_POST['nom'],$_POST['prenom'],$_POST['specialite'],
        $_POST['tel'],$_POST['email'],
        $_POST['email_login'],$hash
    ]);
    header('Location: enseignants.php?success=1'); exit;
}
 
// Modifier mot de passe
if($_SERVER['REQUEST_METHOD']==='POST'&&$_POST['action']==='modifier_pwd'){
    $hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE enseignants SET password_login=? WHERE id=?")->execute([$hash,$_POST['ens_id']]);
    header('Location: enseignants.php?pwd_success=1'); exit;
}
 
// Changer statut
if(isset($_GET['statut'])&&isset($_GET['id'])){
    $pdo->prepare("UPDATE enseignants SET statut=? WHERE id=?")->execute([$_GET['statut'],$_GET['id']]);
    header('Location: enseignants.php'); exit;
}
 
// Supprimer enseignant
if(isset($_GET['delete'])){
    $pdo->prepare("DELETE FROM enseignants WHERE id=?")->execute([$_GET['delete']]);
    header('Location: enseignants.php'); exit;
}
 
$enseignants = $pdo->query("SELECT * FROM enseignants ORDER BY date_ajout DESC")->fetchAll();
$total       = $pdo->query("SELECT COUNT(*) FROM enseignants")->fetchColumn();
$actifs      = $pdo->query("SELECT COUNT(*) FROM enseignants WHERE statut='actif'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Enseignants — A&C Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style>
<?php include 'shared.css.php'; ?>
.ens-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.ens-card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);padding:24px;transition:.2s;box-shadow:var(--shadow-sm);position:relative;overflow:hidden}
.ens-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--gold),var(--gold-dark))}
.ens-card:hover{transform:translateY(-3px);box-shadow:var(--shadow)}
.ens-top{display:flex;align-items:center;gap:14px;margin-bottom:16px}
.ens-ava{width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:white;flex-shrink:0}
.ens-name{font-weight:700;color:var(--dark);font-size:.95rem}
.ens-spec{font-size:.78rem;color:var(--gold-dark);font-weight:500;margin-top:3px;display:flex;align-items:center;gap:4px}
.ens-info{display:flex;flex-direction:column;gap:7px;margin-bottom:16px;padding:12px;background:var(--bg);border-radius:var(--radius-sm)}
.ens-info-item{display:flex;align-items:center;gap:8px;font-size:.78rem;color:var(--muted)}
.ens-info-item i{color:var(--gold);font-size:.82rem;width:14px;text-align:center}
.ens-login-badge{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:50px;font-size:.68rem;font-weight:600}
.ens-login-badge.has{background:#f0fdf4;color:#166534}
.ens-login-badge.no{background:#fef2f2;color:#dc2626}
.ens-footer{display:flex;align-items:center;justify-content:space-between;padding-top:12px;border-top:1px solid var(--border);flex-wrap:wrap;gap:8px}
@media(max-width:900px){.ens-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:600px){.ens-grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<?php include 'navbar.php'; ?>
 
<div class="page-content">
  <div class="page-header">
    <div>
      <h1 class="page-title">Enseignants</h1>
      <p class="page-sub">
        <i class="fi fi-rr-chalkboard-user" style="color:var(--gold);margin-right:4px"></i>
        <?= $actifs ?> actifs · <?= $total ?> total
      </p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('mAdd').classList.add('open')">
      <i class="fi fi-rr-user-add"></i> Ajouter un enseignant
    </button>
  </div>
 
  <?php if(isset($_GET['success'])): ?>
  <div class="alert-success"><i class="fi fi-rr-check-circle"></i> Enseignant ajouté avec succès !</div>
  <?php endif; ?>
  <?php if(isset($_GET['pwd_success'])): ?>
  <div class="alert-success"><i class="fi fi-rr-check-circle"></i> Mot de passe modifié avec succès !</div>
  <?php endif; ?>
 
  <!-- STATS -->
  <div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px">
    <div class="stat-card" style="--accent:#c8a96e">
      <div class="stat-icon" style="background:#fdf6e9"><i class="fi fi-rr-chalkboard-user" style="color:#c8a96e"></i></div>
      <div class="stat-body"><div class="stat-num"><?= $total ?></div><div class="stat-label">Total enseignants</div></div>
    </div>
    <div class="stat-card" style="--accent:#22c55e">
      <div class="stat-icon" style="background:#f0fdf4"><i class="fi fi-rr-check-circle" style="color:#22c55e"></i></div>
      <div class="stat-body"><div class="stat-num"><?= $actifs ?></div><div class="stat-label">Actifs</div></div>
    </div>
    <div class="stat-card" style="--accent:#3b82f6">
      <div class="stat-icon" style="background:#eff6ff"><i class="fi fi-rr-lock" style="color:#3b82f6"></i></div>
      <div class="stat-body">
        <div class="stat-num"><?= $pdo->query("SELECT COUNT(*) FROM enseignants WHERE email_login IS NOT NULL AND email_login != ''")->fetchColumn() ?></div>
        <div class="stat-label">Avec compte</div>
      </div>
    </div>
  </div>
 
  <!-- GRID -->
  <div class="ens-grid">
    <?php foreach($enseignants as $e): ?>
    <div class="ens-card">
      <div class="ens-top">
        <div class="ens-ava"><?= strtoupper(substr($e['nom'],0,1)) ?></div>
        <div>
          <div class="ens-name"><?= htmlspecialchars($e['nom'].' '.$e['prenom']) ?></div>
          <div class="ens-spec"><i class="fi fi-rr-book-open-cover"></i><?= htmlspecialchars($e['specialite']) ?></div>
        </div>
      </div>
      <div class="ens-info">
        <?php if($e['tel']): ?><div class="ens-info-item"><i class="fi fi-rr-phone-call"></i><?= htmlspecialchars($e['tel']) ?></div><?php endif; ?>
        <?php if($e['email']): ?><div class="ens-info-item"><i class="fi fi-rr-envelope"></i><?= htmlspecialchars($e['email']) ?></div><?php endif; ?>
        <?php if($e['email_login']): ?><div class="ens-info-item"><i class="fi fi-rr-sign-in-alt"></i><?= htmlspecialchars($e['email_login']) ?></div><?php endif; ?>
        <div class="ens-info-item"><i class="fi fi-rr-calendar"></i>Ajouté le <?= date('d/m/Y',strtotime($e['date_ajout'])) ?></div>
      </div>
      <div class="ens-footer">
        <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
          <?php if($e['statut']==='actif'): ?>
            <span class="badge success"><i class="fi fi-rr-check"></i> Actif</span>
          <?php else: ?>
            <span class="badge danger"><i class="fi fi-rr-cross"></i> Inactif</span>
          <?php endif; ?>
          <?php if($e['email_login']): ?>
            <span class="ens-login-badge has"><i class="fi fi-rr-lock"></i> Compte actif</span>
          <?php else: ?>
            <span class="ens-login-badge no"><i class="fi fi-rr-lock"></i> Pas de compte</span>
          <?php endif; ?>
        </div>
        <div class="btn-group">
          <button class="btn btn-outline btn-sm" onclick="openPwd(<?= $e['id'] ?>, '<?= htmlspecialchars($e['nom'].' '.$e['prenom']) ?>')"><i class="fi fi-rr-key"></i></button>
          <?php if($e['statut']==='actif'): ?>
            <a href="?statut=inactif&id=<?= $e['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Désactiver ?')"><i class="fi fi-rr-user-delete"></i> Désactiver</a>
          <?php else: ?>
            <a href="?statut=actif&id=<?= $e['id'] ?>" class="btn btn-success btn-sm"><i class="fi fi-rr-user-add"></i> Activer</a>
          <?php endif; ?>
          <a href="?delete=<?= $e['id'] ?>" class="btn btn-outline btn-sm" onclick="return confirm('Supprimer ?')"><i class="fi fi-rr-trash"></i></a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if(empty($enseignants)): ?>
    <div class="empty-state" style="grid-column:1/-1"><i class="fi fi-rr-chalkboard-user"></i><p>Aucun enseignant pour le moment</p></div>
    <?php endif; ?>
  </div>
</div>
 
<!-- MODAL AJOUT -->
<div class="modal" id="mAdd">
  <div class="modal-card">
    <div class="modal-header">
      <h3 class="modal-title"><i class="fi fi-rr-user-add" style="color:var(--gold);margin-right:8px"></i>Ajouter un enseignant</h3>
      <button class="modal-close" onclick="document.getElementById('mAdd').classList.remove('open')"><i class="fi fi-rr-cross"></i></button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="ajouter"/>
      <div class="form-row">
        <div class="form-field"><label><i class="fi fi-rr-user"></i> Nom *</label><input type="text" name="nom" required placeholder="Nom"/></div>
        <div class="form-field"><label><i class="fi fi-rr-user"></i> Prénom *</label><input type="text" name="prenom" required placeholder="Prénom"/></div>
      </div>
      <div class="form-field"><label><i class="fi fi-rr-book-open-cover"></i> Spécialité *</label><input type="text" name="specialite" required placeholder="Ex: Mathématiques..."/></div>
      <div class="form-row">
        <div class="form-field"><label><i class="fi fi-rr-phone-call"></i> Téléphone</label><input type="tel" name="tel" placeholder="05 XX XX XX XX"/></div>
        <div class="form-field"><label><i class="fi fi-rr-envelope"></i> Email personnel</label><input type="email" name="email" placeholder="email@..."/></div>
      </div>
      <div style="background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-sm);padding:14px;margin-bottom:14px">
        <p style="font-size:.78rem;font-weight:600;color:var(--dark);margin-bottom:12px;display:flex;align-items:center;gap:6px"><i class="fi fi-rr-lock" style="color:var(--gold)"></i>Identifiants de connexion</p>
        <div class="form-field" style="margin-bottom:10px"><label><i class="fi fi-rr-sign-in-alt"></i> Email de connexion *</label><input type="email" name="email_login" required placeholder="login@academy.dz"/></div>
        <div class="form-field" style="margin-bottom:0"><label><i class="fi fi-rr-key"></i> Mot de passe *</label><input type="password" name="password_login" required placeholder="Mot de passe..."/></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('mAdd').classList.remove('open')"><i class="fi fi-rr-cross"></i> Annuler</button>
        <button type="submit" class="btn btn-primary"><i class="fi fi-rr-check"></i> Enregistrer</button>
      </div>
    </form>
  </div>
</div>
 
<!-- MODAL MODIFIER MDP -->
<div class="modal" id="mPwd">
  <div class="modal-card" style="max-width:400px">
    <div class="modal-header">
      <h3 class="modal-title"><i class="fi fi-rr-key" style="color:var(--gold);margin-right:8px"></i>Modifier le mot de passe</h3>
      <button class="modal-close" onclick="document.getElementById('mPwd').classList.remove('open')"><i class="fi fi-rr-cross"></i></button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="modifier_pwd"/>
      <input type="hidden" name="ens_id" id="pwdEnsId"/>
      <div class="form-field"><label><i class="fi fi-rr-user"></i> Enseignant</label><input type="text" id="pwdEnsNom" readonly style="background:var(--bg);color:var(--muted)"/></div>
      <div class="form-field"><label><i class="fi fi-rr-key"></i> Nouveau mot de passe *</label><input type="password" name="new_password" required placeholder="Nouveau mot de passe..."/></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('mPwd').classList.remove('open')"><i class="fi fi-rr-cross"></i> Annuler</button>
        <button type="submit" class="btn btn-primary"><i class="fi fi-rr-check"></i> Enregistrer</button>
      </div>
    </form>
  </div>
</div>
 
<script>
document.querySelectorAll('.modal').forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open')}));
function openPwd(id, nom) {
  document.getElementById('pwdEnsId').value = id;
  document.getElementById('pwdEnsNom').value = nom;
  document.getElementById('mPwd').classList.add('open');
}
</script>
</body>
</html>