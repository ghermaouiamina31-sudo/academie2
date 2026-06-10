<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../db.php';

if($_SERVER['REQUEST_METHOD']==='POST' && $_POST['action']==='ajouter'){
    $hash = password_hash($_POST['password_login'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO eleves (nom,prenom,ddn,sexe,tel,email,adresse,profil,niveau,annee,nom_parent,tel_parent,email_login,password_login) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([$_POST['nom'],$_POST['prenom'],$_POST['ddn'],$_POST['sexe'],$_POST['tel'],$_POST['email'],$_POST['adresse'],$_POST['profil'],$_POST['niveau'],$_POST['annee'],$_POST['nom_parent'],$_POST['tel_parent'],$_POST['email_login'],$hash]);
    header('Location: eleves.php?success=1'); exit;
}
if($_SERVER['REQUEST_METHOD']==='POST'&&$_POST['action']==='modifier_pwd'){
    $hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE eleves SET password_login=? WHERE id=?")->execute([$hash,$_POST['eleve_id']]);
    header('Location: eleves.php?pwd_success=1'); exit;
}
if(isset($_GET['statut'])&&isset($_GET['id'])){
    $pdo->prepare("UPDATE eleves SET statut=? WHERE id=?")->execute([$_GET['statut'],$_GET['id']]);
    header('Location: eleves.php'); exit;
}
if(isset($_GET['delete'])){
    $pdo->prepare("DELETE FROM eleves WHERE id=?")->execute([$_GET['delete']]);
    header('Location: eleves.php'); exit;
}

$search = $_GET['search'] ?? '';
$filtre = $_GET['filtre'] ?? 'tous';
$where=[]; $params=[];
if($filtre!=='tous'){$where[]="profil=?";$params[]=$filtre;}
if($search){$where[]="(nom LIKE ? OR prenom LIKE ? OR tel LIKE ?)";$params=array_merge($params,["%$search%","%$search%","%$search%"]);}
$sql="SELECT * FROM eleves".($where?" WHERE ".implode(" AND ",$where):"")." ORDER BY date_inscription DESC";
$stmt=$pdo->prepare($sql);$stmt->execute($params);
$eleves=$stmt->fetchAll();

$total=$pdo->query("SELECT COUNT(*) FROM eleves")->fetchColumn();
$actifs=$pdo->query("SELECT COUNT(*) FROM eleves WHERE statut='actif'")->fetchColumn();
$avec_compte=$pdo->query("SELECT COUNT(*) FROM eleves WHERE email_login IS NOT NULL AND email_login != ''")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Élèves — A&C Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style><?php include 'shared.css.php'; ?>
.login-badge{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:50px;font-size:.68rem;font-weight:600}
.login-badge.has{background:#f0fdf4;color:#166534}
.login-badge.no{background:#fef2f2;color:#dc2626}
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="page-content">
  <div class="page-header">
    <div>
      <h1 class="page-title">Élèves</h1>
      <p class="page-sub">
        <i class="fi fi-rr-graduation-cap" style="color:var(--gold);margin-right:4px"></i>
        <?= $actifs ?> actifs · <?= $total ?> total · <?= $avec_compte ?> avec compte
      </p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('mAdd').classList.add('open')">
      <i class="fi fi-rr-user-add"></i> Ajouter un élève
    </button>
  </div>

  <?php if(isset($_GET['success'])): ?>
  <div class="alert-success"><i class="fi fi-rr-check-circle"></i> Élève ajouté avec succès !</div>
  <?php endif; ?>
  <?php if(isset($_GET['pwd_success'])): ?>
  <div class="alert-success"><i class="fi fi-rr-check-circle"></i> Mot de passe modifié avec succès !</div>
  <?php endif; ?>

  <!-- STATS -->
  <div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px">
    <div class="stat-card" style="--accent:#c8a96e">
      <div class="stat-icon" style="background:#fdf6e9"><i class="fi fi-rr-users" style="color:#c8a96e"></i></div>
      <div class="stat-body"><div class="stat-num"><?= $total ?></div><div class="stat-label">Total élèves</div></div>
    </div>
    <div class="stat-card" style="--accent:#22c55e">
      <div class="stat-icon" style="background:#f0fdf4"><i class="fi fi-rr-check-circle" style="color:#22c55e"></i></div>
      <div class="stat-body"><div class="stat-num"><?= $actifs ?></div><div class="stat-label">Actifs</div></div>
    </div>
    <div class="stat-card" style="--accent:#3b82f6">
      <div class="stat-icon" style="background:#eff6ff"><i class="fi fi-rr-lock" style="color:#3b82f6"></i></div>
      <div class="stat-body"><div class="stat-num"><?= $avec_compte ?></div><div class="stat-label">Avec compte</div></div>
    </div>
  </div>

  <!-- FILTERS -->
  <div class="filters-bar">
    <a href="?filtre=tous" class="filter-btn <?= $filtre==='tous'?'active':'' ?>"><i class="fi fi-rr-apps"></i> Tous</a>
    <a href="?filtre=Élève Primaire" class="filter-btn <?= $filtre==='Élève Primaire'?'active':'' ?>"><i class="fi fi-rr-backpack"></i> Primaire</a>
    <a href="?filtre=Élève CEM" class="filter-btn <?= $filtre==='Élève CEM'?'active':'' ?>"><i class="fi fi-rr-book-open-cover"></i> CEM</a>
    <a href="?filtre=Lycéen(ne)" class="filter-btn <?= $filtre==='Lycéen(ne)'?'active':'' ?>"><i class="fi fi-rr-graduation-cap"></i> Lycée</a>
    <a href="?filtre=Cours de Langues" class="filter-btn <?= $filtre==='Cours de Langues'?'active':'' ?>"><i class="fi fi-rr-language"></i> Langues</a>
    <a href="?filtre=Formation Professionnelle" class="filter-btn <?= $filtre==='Formation Professionnelle'?'active':'' ?>"><i class="fi fi-rr-briefcase"></i> Formation</a>
    <form class="search-wrap" method="GET">
      <input type="hidden" name="filtre" value="<?= $filtre ?>"/>
      <i class="fi fi-rr-search"></i>
      <input type="text" name="search" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>"/>
    </form>
  </div>

  <!-- TABLE -->
  <div class="card">
    <div class="card-body p0">
      <table class="data-table">
        <thead>
          <tr>
            <th>#</th><th>Élève</th><th>Profil / Niveau</th>
            <th>Contact</th><th>Parent</th><th>Compte</th>
            <th>Statut</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($eleves as $e): ?>
          <tr>
            <td class="td-muted td-sm"><?= $e['id'] ?></td>
            <td>
              <div style="display:flex;align-items:center;gap:10px">
                <div style="width:34px;height:34px;border-radius:50%;background:var(--bg2);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-family:'Playfair Display',serif;font-size:.9rem;font-weight:700;color:var(--gold-dark)">
                  <?= strtoupper(substr($e['nom'],0,1)) ?>
                </div>
                <div>
                  <div class="td-name"><?= htmlspecialchars($e['nom'].' '.$e['prenom']) ?></div>
                  <div class="td-sub"><?= $e['ddn'] ?> · <?= $e['sexe'] ?></div>
                </div>
              </div>
            </td>
            <td>
              <div style="font-size:.82rem;font-weight:600;color:var(--dark)"><?= htmlspecialchars($e['profil']) ?></div>
              <div class="td-sub"><?= htmlspecialchars($e['niveau']) ?></div>
            </td>
            <td>
              <div class="td-sub"><i class="fi fi-rr-phone-call" style="color:var(--gold);margin-right:4px"></i><?= htmlspecialchars($e['tel']) ?></div>
              <?php if($e['email']): ?><div class="td-sub"><i class="fi fi-rr-envelope" style="color:var(--gold);margin-right:4px"></i><?= htmlspecialchars($e['email']) ?></div><?php endif; ?>
            </td>
            <td>
              <?php if($e['nom_parent']): ?>
              <div class="td-sub"><?= htmlspecialchars($e['nom_parent']) ?></div>
              <?php if($e['tel_parent']): ?><div class="td-sub"><?= htmlspecialchars($e['tel_parent']) ?></div><?php endif; ?>
              <?php else: ?><span class="td-muted">—</span><?php endif; ?>
            </td>
            <td>
              <?php if($e['email_login']): ?>
              <div>
                <span class="login-badge has"><i class="fi fi-rr-check"></i> Actif</span>
                <div class="td-sub" style="margin-top:3px"><?= htmlspecialchars($e['email_login']) ?></div>
              </div>
              <?php else: ?>
              <span class="login-badge no"><i class="fi fi-rr-cross"></i> Sans compte</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if($e['statut']==='actif'): ?>
                <span class="badge success"><i class="fi fi-rr-check"></i> Actif</span>
              <?php else: ?>
                <span class="badge danger"><i class="fi fi-rr-cross"></i> Inactif</span>
              <?php endif; ?>
            </td>
            <td>
              <div class="btn-group">
                <button class="btn btn-outline btn-sm" onclick="openPwd(<?= $e['id'] ?>, '<?= htmlspecialchars($e['nom'].' '.$e['prenom']) ?>')" title="Modifier mot de passe">
                  <i class="fi fi-rr-key"></i>
                </button>
                <?php if($e['statut']==='actif'): ?>
                  <a href="?statut=inactif&id=<?= $e['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Désactiver ?')"><i class="fi fi-rr-user-delete"></i> Désactiver</a>                
                  <?php else: ?>
                  <a href="?statut=actif&id=<?= $e['id'] ?>" class="btn btn-success btn-sm"><i class="fi fi-rr-user-add"></i> Activer</a>                
                  <?php endif; ?>
                <a href="?delete=<?= $e['id'] ?>" class="btn btn-outline btn-sm" onclick="return confirm('Supprimer ?')"><i class="fi fi-rr-trash"></i></a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($eleves)): ?>
          <tr><td colspan="8" class="td-empty">
            <i class="fi fi-rr-graduation-cap" style="font-size:2rem;display:block;margin-bottom:8px;color:var(--border2)"></i>
            Aucun élève trouvé
          </td></tr>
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
      <h3 class="modal-title"><i class="fi fi-rr-user-add" style="color:var(--gold);margin-right:8px"></i>Ajouter un élève</h3>
      <button class="modal-close" onclick="document.getElementById('mAdd').classList.remove('open')"><i class="fi fi-rr-cross"></i></button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="ajouter"/>
      <div class="form-row">
        <div class="form-field"><label><i class="fi fi-rr-user"></i> Nom *</label><input type="text" name="nom" required placeholder="Nom"/></div>
        <div class="form-field"><label><i class="fi fi-rr-user"></i> Prénom *</label><input type="text" name="prenom" required placeholder="Prénom"/></div>
      </div>
      <div class="form-row">
        <div class="form-field"><label><i class="fi fi-rr-calendar"></i> Date de naissance</label><input type="date" name="ddn"/></div>
        <div class="form-field"><label><i class="fi fi-rr-venus-mars"></i> Sexe</label>
          <select name="sexe"><option value="">—</option><option>Masculin</option><option>Féminin</option></select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-field"><label><i class="fi fi-rr-phone-call"></i> Téléphone *</label><input type="tel" name="tel" required placeholder="05 XX XX XX XX"/></div>
        <div class="form-field"><label><i class="fi fi-rr-envelope"></i> Email</label><input type="email" name="email" placeholder="email@..."/></div>
      </div>
      <div class="form-row">
        <div class="form-field"><label><i class="fi fi-rr-graduation-cap"></i> Profil</label>
          <select name="profil">
            <option value="">—</option>
            <option>Élève Primaire</option><option>Élève CEM</option>
            <option>Lycéen(ne)</option><option>Cours de Langues</option>
            <option>Formation Professionnelle</option>
          </select>
        </div>
        <div class="form-field"><label><i class="fi fi-rr-book-open-cover"></i> Niveau</label>
          <select name="niveau">
            <optgroup label="Primaire"><option>1ère Année Primaire</option><option>2ème Année Primaire</option><option>3ème Année Primaire</option><option>4ème Année Primaire</option><option>5ème Année Primaire</option></optgroup>
            <optgroup label="Moyen"><option>1ère AM</option><option>2ème AM</option><option>3ème AM</option><option>4ème AM</option></optgroup>
            <optgroup label="Lycée"><option>1ère AS</option><option>2ème AS</option><option>Terminale</option></optgroup>
            <optgroup label="Anglais"><option>Anglais A1</option><option>Anglais A2</option><option>Anglais B1</option><option>Anglais B2</option><option>Anglais C1</option></optgroup>
            <optgroup label="Français"><option>Français A1</option><option>Français A2</option><option>Français B1</option><option>Français B2</option></optgroup>
            <optgroup label="Espagnol"><option>Espagnol A1</option><option>Espagnol A2</option><option>Espagnol B1</option></optgroup>
            <optgroup label="Allemand"><option>Allemand A1</option><option>Allemand A2</option><option>Allemand B1</option></optgroup>
            <optgroup label="Italien"><option>Italien A1</option><option>Italien A2</option><option>Italien B1</option></optgroup>
            <optgroup label="Formation"><option>Formation Informatique</option><option>Formation Comptabilité</option><option>Formation Marketing</option><option>Formation Anglais Professionnel</option><option>Formation Communication</option><option>Formation Gestion</option></optgroup>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-field"><label><i class="fi fi-rr-calendar"></i> Année scolaire</label><input type="text" name="annee" placeholder="2025/2026"/></div>
        <div class="form-field"><label><i class="fi fi-rr-marker"></i> Adresse</label><input type="text" name="adresse" placeholder="Adresse"/></div>
      </div>
      <div class="form-row">
        <div class="form-field"><label><i class="fi fi-rr-user"></i> Nom du parent</label><input type="text" name="nom_parent" placeholder="Nom complet"/></div>
        <div class="form-field"><label><i class="fi fi-rr-phone-call"></i> Tél. parent</label><input type="tel" name="tel_parent" placeholder="05 XX XX XX XX"/></div>
      </div>

      <!-- COMPTE ETUDIANT -->
      <div style="background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-sm);padding:14px;margin-bottom:14px">
        <p style="font-size:.78rem;font-weight:600;color:var(--dark);margin-bottom:12px;display:flex;align-items:center;gap:6px">
          <i class="fi fi-rr-lock" style="color:var(--gold)"></i>
          Identifiants de connexion espace étudiant
        </p>
        <div class="form-field" style="margin-bottom:10px">
          <label><i class="fi fi-rr-envelope"></i> Email de connexion *</label>
          <input type="email" name="email_login" required placeholder="etudiant@academy.dz"/>
        </div>
        <div class="form-field" style="margin-bottom:0">
          <label><i class="fi fi-rr-key"></i> Mot de passe *</label>
          <input type="password" name="password_login" required placeholder="Mot de passe..."/>
        </div>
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
      <input type="hidden" name="eleve_id" id="pwdEleveId"/>
      <div class="form-field">
        <label><i class="fi fi-rr-user"></i> Élève</label>
        <input type="text" id="pwdEleveNom" readonly style="background:var(--bg);color:var(--muted)"/>
      </div>
      <div class="form-field">
        <label><i class="fi fi-rr-key"></i> Nouveau mot de passe *</label>
        <input type="password" name="new_password" required placeholder="Nouveau mot de passe..."/>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('mPwd').classList.remove('open')"><i class="fi fi-rr-cross"></i> Annuler</button>
        <button type="submit" class="btn btn-primary"><i class="fi fi-rr-check"></i> Enregistrer</button>
      </div>
    </form>
  </div>
</div>

<script>
document.querySelectorAll('.modal').forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open')}))
function openPwd(id, nom) {
  document.getElementById('pwdEleveId').value = id;
  document.getElementById('pwdEleveNom').value = nom;
  document.getElementById('mPwd').classList.add('open');
}
</script>
</body>
</html>