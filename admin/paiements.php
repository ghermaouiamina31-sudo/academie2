<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../db.php';

if($_SERVER['REQUEST_METHOD']==='POST'&&$_POST['action']==='ajouter'){
    $nom=$_POST['nom_eleve'];
    if($_POST['eleve_id']){
        $e=$pdo->prepare("SELECT nom,prenom FROM eleves WHERE id=?");
        $e->execute([$_POST['eleve_id']]);
        $ev=$e->fetch();
        if($ev) $nom=$ev['nom'].' '.$ev['prenom'];
    }
    $pdo->prepare("INSERT INTO paiements (eleve_id,nom_eleve,montant,type_paiement,mois,annee,statut,remarques) VALUES (?,?,?,?,?,?,?,?)")->execute([$_POST['eleve_id']?:null,$nom,$_POST['montant'],$_POST['type_paiement'],$_POST['mois'],$_POST['annee'],$_POST['statut'],$_POST['remarques']]);
    header('Location: paiements.php?success=1'); exit;
}
if(isset($_GET['pay'])&&isset($_GET['id'])){
    $pdo->prepare("UPDATE paiements SET statut=? WHERE id=?")->execute([$_GET['pay'],$_GET['id']]);
    header('Location: paiements.php'); exit;
}
if(isset($_GET['delete'])){
    $pdo->prepare("DELETE FROM paiements WHERE id=?")->execute([$_GET['delete']]);
    header('Location: paiements.php'); exit;
}

$filtre=$_GET['filtre']??'tous';
$allowed=['tous','paye','en_attente','retard','en_verification'];
if(!in_array($filtre,$allowed)) $filtre='tous';
$where=$filtre!=='tous'?"WHERE statut='$filtre'":'';
try {
    $paiements=$pdo->query("SELECT * FROM paiements $where ORDER BY id DESC")->fetchAll();
} catch(PDOException $ex){ $paiements=[]; }
$eleves=$pdo->query("SELECT * FROM eleves WHERE statut='actif' ORDER BY nom")->fetchAll();

$total_paye=$pdo->query("SELECT COALESCE(SUM(montant),0) FROM paiements WHERE statut='paye'")->fetchColumn();
$total_att=$pdo->query("SELECT COALESCE(SUM(montant),0) FROM paiements WHERE statut='en_attente'")->fetchColumn();
$total_retard=$pdo->query("SELECT COALESCE(SUM(montant),0) FROM paiements WHERE statut='retard'")->fetchColumn();
$count_paye=$pdo->query("SELECT COUNT(*) FROM paiements WHERE statut='paye'")->fetchColumn();
$count_att=$pdo->query("SELECT COUNT(*) FROM paiements WHERE statut='en_attente'")->fetchColumn();
$count_retard=$pdo->query("SELECT COUNT(*) FROM paiements WHERE statut='retard'")->fetchColumn();
$count_verif=$pdo->query("SELECT COUNT(*) FROM paiements WHERE statut='en_verification'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Paiements — A&C Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style><?php include 'shared.css.php'; ?></style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="page-content">
  <div class="page-header">
    <div>
      <h1 class="page-title">Paiements</h1>
      <p class="page-sub"><i class="fi fi-rr-coins" style="color:var(--gold);margin-right:4px"></i>Suivi des frais de scolarité</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="document.getElementById('mAdd').classList.add('open')">
      <i class="fi fi-rr-plus"></i> Ajouter un paiement
    </button>
  </div>

  <?php if(isset($_GET['success'])): ?>
  <div class="alert-success"><i class="fi fi-rr-check-circle"></i> Paiement enregistré avec succès !</div>
  <?php endif; ?>

  <!-- STATS -->
  <div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px">
    <div class="stat-card" style="--accent:#22c55e">
      <div class="stat-icon" style="background:#f0fdf4"><i class="fi fi-rr-check-circle" style="color:#22c55e"></i></div>
      <div class="stat-body"><div class="stat-num"><?= number_format($total_paye,0,',',' ') ?> DA</div><div class="stat-label">Total payé · <?= $count_paye ?></div></div>
    </div>
    <div class="stat-card" style="--accent:#3b82f6">
      <div class="stat-icon" style="background:#eff6ff"><i class="fi fi-rr-hourglass" style="color:#3b82f6"></i></div>
      <div class="stat-body"><div class="stat-num"><?= $count_verif ?></div><div class="stat-label">À vérifier</div></div>
    </div>
    <div class="stat-card" style="--accent:#f59e0b">
      <div class="stat-icon" style="background:#fffbeb"><i class="fi fi-rr-clock" style="color:#f59e0b"></i></div>
      <div class="stat-body"><div class="stat-num"><?= number_format($total_att,0,',',' ') ?> DA</div><div class="stat-label">En attente · <?= $count_att ?></div></div>
    </div>
    <div class="stat-card" style="--accent:#ef4444">
      <div class="stat-icon" style="background:#fef2f2"><i class="fi fi-rr-exclamation" style="color:#ef4444"></i></div>
      <div class="stat-body"><div class="stat-num"><?= number_format($total_retard,0,',',' ') ?> DA</div><div class="stat-label">En retard · <?= $count_retard ?></div></div>
    </div>
  </div>

  <!-- FILTERS -->
  <div class="filters-bar">
    <a href="?filtre=tous" class="filter-btn <?= $filtre==='tous'?'active':'' ?>"><i class="fi fi-rr-apps"></i> Tous</a>
    <a href="?filtre=en_verification" class="filter-btn <?= $filtre==='en_verification'?'active':'' ?>" style="position:relative">
      <i class="fi fi-rr-hourglass"></i> À vérifier
      <?php if($count_verif>0): ?><span style="position:absolute;top:-4px;right:-4px;width:16px;height:16px;background:#ef4444;border-radius:50%;font-size:.6rem;color:white;display:flex;align-items:center;justify-content:center"><?= $count_verif ?></span><?php endif; ?>
    </a>
    <a href="?filtre=paye" class="filter-btn <?= $filtre==='paye'?'active':'' ?>"><i class="fi fi-rr-check-circle"></i> Payés</a>
    <a href="?filtre=en_attente" class="filter-btn <?= $filtre==='en_attente'?'active':'' ?>"><i class="fi fi-rr-clock"></i> En attente</a>
    <a href="?filtre=retard" class="filter-btn <?= $filtre==='retard'?'active':'' ?>"><i class="fi fi-rr-exclamation"></i> En retard</a>
  </div>

  <!-- TABLE -->
  <div class="card">
    <div class="card-body p0">
      <table class="data-table">
        <thead>
          <tr><th>#</th><th>Élève</th><th>Type</th><th>Période</th><th>Montant</th><th></th><th>Statut</th><th>Date</th></tr>
        </thead>
        <tbody>
          <?php foreach($paiements as $p): ?>
          <tr>
            <td class="td-muted td-sm"><?= $p['id'] ?></td>
            <td>
              <div style="display:flex;align-items:center;gap:8px">
                <div style="width:32px;height:32px;border-radius:50%;background:var(--bg2);display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:.85rem;font-weight:700;color:var(--gold-dark)"><?= strtoupper(substr($p['nom_eleve'],0,1)) ?></div>
                <div class="td-name"><?= htmlspecialchars($p['nom_eleve']) ?></div>
              </div>
            </td>
            <td><div style="display:flex;align-items:center;gap:6px;font-size:.82rem"><i class="fi fi-rr-tag" style="color:var(--gold)"></i><?= htmlspecialchars($p['type_paiement']) ?></div></td>
            <td class="td-muted td-sm"><i class="fi fi-rr-calendar" style="color:var(--gold);margin-right:4px"></i><?= htmlspecialchars($p['mois'].' '.$p['annee']) ?></td>
            <td><strong style="font-family:'Playfair Display',serif;font-size:1rem"><?= number_format($p['montant'],0,',',' ') ?></strong><span class="td-muted"> DA</span></td>
            <td>
              <?php if(!empty($p['preuve_paiement'])): ?>
              <a href="../uploads/preuves/<?= $p['preuve_paiement'] ?>" target="_blank" class="btn btn-outline btn-sm"><i class="fi fi-rr-eye"></i> Voir</a>
              <?php else: ?><span class="td-muted">—</span><?php endif; ?>
            </td>
            <td>
              <?php if($p['statut']==='paye'): ?><span class="badge success"><i class="fi fi-rr-check"></i> Payé</span>
              <?php elseif($p['statut']==='en_attente'): ?><span class="badge warning"><i class="fi fi-rr-clock"></i> En attente</span>
              <?php elseif($p['statut']==='en_verification'): ?><span class="badge info"><i class="fi fi-rr-hourglass"></i> En vérification</span>
              <?php else: ?><span class="badge danger"><i class="fi fi-rr-exclamation"></i> Retard</span><?php endif; ?>
            </td>
            <td class="td-muted td-sm"><?= !empty($p['date_paiement'])&&$p['date_paiement']!='0000-00-00' ? date('d/m/Y',strtotime($p['date_paiement'])) : '—' ?></td>
            <td>
              <div class="btn-group">
                <?php if($p['statut']==='en_verification'): ?>
                  <a href="?pay=paye&id=<?= $p['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Confirmer ?')"><i class="fi fi-rr-check"></i> Confirmer</a>
                  <a href="?pay=en_attente&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Rejeter ?')"><i class="fi fi-rr-cross"></i> Rejeter</a>
                <?php elseif($p['statut']!=='paye'): ?>
                  <a href="?pay=paye&id=<?= $p['id'] ?>" class="btn btn-success btn-sm"><i class="fi fi-rr-check"></i> Payé</a>
                <?php endif; ?>
                <?php if($p['statut']==='en_attente'): ?>
                  <a href="?pay=retard&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm"><i class="fi fi-rr-exclamation"></i></a>
                <?php endif; ?>
                <a href="?delete=<?= $p['id'] ?>" class="btn btn-outline btn-sm" onclick="return confirm('Supprimer ?')"><i class="fi fi-rr-trash"></i></a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($paiements)): ?>
          <tr><td colspan="11" class="td-empty"><i class="fi fi-rr-coins" style="font-size:2rem;display:block;margin-bottom:8px;color:var(--border2)"></i>Aucun paiement trouvé</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- MODAL AJOUT -->
<div class="modal" id="mAdd">
  <div class="modal-card">
    <div class="modal-header">
      <h3 class="modal-title"><i class="fi fi-rr-coins" style="color:var(--gold);margin-right:8px"></i>Ajouter un paiement</h3>
      <button type="button" class="modal-close" onclick="document.getElementById('mAdd').classList.remove('open')"><i class="fi fi-rr-cross"></i></button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="ajouter"/>
      <div class="form-field"><label><i class="fi fi-rr-graduation-cap"></i> Élève</label>
        <select name="eleve_id"><option value="">— Choisir un élève —</option>
          <?php foreach($eleves as $e): ?><option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nom'].' '.$e['prenom']) ?> — <?= htmlspecialchars($e['niveau']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-field"><label><i class="fi fi-rr-user"></i> Ou saisir le nom</label><input type="text" name="nom_eleve" placeholder="Nom de l'élève"/></div>
      <div class="form-row">
        <div class="form-field"><label><i class="fi fi-rr-tag"></i> Type <span class="req">*</span></label>
          <select name="type_paiement" required><option value="">—</option><option>Frais d'inscription</option><option>Mensualité</option><option>Frais de transport</option><option>Frais de cantine</option><option>Autre</option></select>
        </div>
        <div class="form-field"><label><i class="fi fi-rr-coins"></i> Montant (DA) <span class="req">*</span></label><input type="number" name="montant" required placeholder="5000"/></div>
      </div>
      <div class="form-row">
        <div class="form-field"><label><i class="fi fi-rr-calendar"></i> Mois</label>
          <select name="mois"><option>Septembre</option><option>Octobre</option><option>Novembre</option><option>Décembre</option><option>Janvier</option><option>Février</option><option>Mars</option><option>Avril</option><option>Mai</option><option>Juin</option></select>
        </div>
        <div class="form-field"><label><i class="fi fi-rr-calendar"></i> Année</label><input type="text" name="annee" value="<?= date('Y') ?>"/></div>
      </div>
      <div class="form-field"><label><i class="fi fi-rr-chart-histogram"></i> Statut</label>
        <select name="statut"><option value="en_attente">En attente</option><option value="paye">Payé</option><option value="retard">En retard</option></select>
      </div>
      <div class="form-field"><label><i class="fi fi-rr-comment"></i> Remarques</label><textarea name="remarques" placeholder="Notes..."></textarea></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('mAdd').classList.remove('open')"><i class="fi fi-rr-cross"></i> Annuler</button>
        <button type="submit" class="btn btn-primary"><i class="fi fi-rr-check"></i> Enregistrer</button>
      </div>
    </form>
  </div>
</div>
<script>document.querySelectorAll('.modal').forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open')}))</script>
</body>
</html>