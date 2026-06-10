<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['enseignant'])) { header('Location: login.php'); exit; }
require '../db.php';

$ens_id = $_SESSION['enseignant'];
$ens_nom = $_SESSION['enseignant_nom'];
$ens_spec = $_SESSION['enseignant_specialite'];

// Récupérer les niveaux de l'enseignant
$niveaux_ens = $pdo->prepare("SELECT DISTINCT niveau FROM emploi_temps WHERE enseignant_id=? AND niveau IS NOT NULL");
$niveaux_ens->execute([$ens_id]);
$niveaux_list = array_column($niveaux_ens->fetchAll(), 'niveau');

$filtre = $_GET['filtre'] ?? 'tous';
$search = $_GET['search'] ?? '';

$where = []; $params = [];
if($filtre !== 'tous' && in_array($filtre, $niveaux_list)) {
    $where[] = "niveau=?"; $params[] = $filtre;
} elseif(!empty($niveaux_list)) {
    $placeholders = implode(',', array_fill(0, count($niveaux_list), '?'));
    $where[] = "niveau IN ($placeholders)";
    $params = array_merge($params, $niveaux_list);
} else {
    $where[] = "1=0";
}
if($search) {
    $where[] = "(nom LIKE ? OR prenom LIKE ?)";
    $params = array_merge($params, ["%$search%", "%$search%"]);
}
$sql = "SELECT * FROM eleves WHERE ".implode(" AND ",$where)." ORDER BY nom";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$eleves = $stmt->fetchAll();
$total = count($eleves);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Mes Élèves — Espace Enseignant</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#f5efe6;--bg2:#ede4d3;
  --gold:#c8a96e;--gold-dark:#a07840;
  --dark:#1a1208;--dark2:#2d2010;
  --text:#1a1208;--muted:#7a6a50;
  --border:#ddd0b8;--white:#fff;
  --radius:14px;--radius-sm:10px;
  --shadow-sm:0 2px 8px rgba(26,18,8,.06);
  --shadow:0 4px 16px rgba(26,18,8,.08);
}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;padding-top:72px}
.navbar{position:fixed;top:0;left:0;right:0;height:72px;background:var(--dark);z-index:1000;box-shadow:0 2px 20px rgba(0,0,0,.3)}
.navbar-inner{max-width:1200px;margin:0 auto;height:100%;display:flex;align-items:center;padding:0 24px;gap:16px}
.navbar-brand{display:flex;align-items:center;gap:12px;text-decoration:none}
.brand-logo{height:40px;filter:brightness(0) invert(1);opacity:.9}
.brand-text{display:flex;flex-direction:column}
.brand-name{font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;color:white}
.brand-sub{font-size:.6rem;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:1.5px}
.navbar-links{display:flex;align-items:center;gap:4px;flex:1;margin-left:24px}
.nav-link{display:flex;align-items:center;gap:6px;padding:8px 14px;border-radius:8px;font-size:.82rem;font-weight:500;color:rgba(255,255,255,.6);text-decoration:none;transition:.2s}
.nav-link:hover{background:rgba(255,255,255,.07);color:white}
.nav-link.active{background:rgba(200,169,110,.15);color:var(--gold)}
.navbar-right{display:flex;align-items:center;gap:8px;margin-left:auto}
.ens-info{display:flex;align-items:center;gap:8px;padding:6px 12px;background:rgba(255,255,255,.04);border-radius:9px}
.ens-ava{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:.9rem;font-weight:700;color:white}
.ens-nm{font-size:.8rem;font-weight:600;color:white}
.ens-rl{font-size:.62rem;color:rgba(255,255,255,.3);display:block;text-transform:uppercase;letter-spacing:.8px}
.btn-logout{width:38px;height:38px;background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.15);border-radius:9px;display:flex;align-items:center;justify-content:center;color:rgba(239,68,68,.7);text-decoration:none;transition:.2s}
.btn-logout:hover{background:rgba(239,68,68,.15);color:#ef4444}
.page{max-width:1200px;margin:0 auto;padding:28px 24px}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px}
.page-title{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:700;color:var(--dark)}
.page-sub{font-size:.82rem;color:var(--muted);margin-top:3px}
.filters-bar{display:flex;align-items:center;gap:8px;margin-bottom:18px;flex-wrap:wrap}
.filter-btn{padding:6px 14px;border-radius:50px;border:1.5px solid var(--border);background:var(--white);font-size:.78rem;font-weight:500;color:var(--muted);cursor:pointer;text-decoration:none;transition:.2s;display:flex;align-items:center;gap:5px}
.filter-btn:hover{border-color:var(--gold);color:var(--gold-dark)}
.filter-btn.active{background:var(--dark);color:white;border-color:var(--dark)}
.search-wrap{margin-left:auto;display:flex;align-items:center;gap:8px;background:var(--white);border:1.5px solid var(--border);border-radius:50px;padding:7px 14px}
.search-wrap input{border:none;background:none;outline:none;font-family:'Inter',sans-serif;font-size:.83rem;color:var(--text);width:180px}
.eleves-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.eleve-card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);padding:20px;transition:.2s;box-shadow:var(--shadow-sm);position:relative;overflow:hidden}
.eleve-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--gold),var(--gold-dark))}
.eleve-card:hover{transform:translateY(-3px);box-shadow:var(--shadow)}
.eleve-top{display:flex;align-items:center;gap:12px;margin-bottom:14px}
.eleve-ava{width:46px;height:46px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:white;flex-shrink:0}
.eleve-name{font-weight:700;color:var(--dark);font-size:.92rem}
.eleve-niveau{font-size:.75rem;color:var(--gold-dark);margin-top:2px;display:flex;align-items:center;gap:4px}
.eleve-info{display:flex;flex-direction:column;gap:6px;padding:12px;background:var(--bg);border-radius:var(--radius-sm)}
.eleve-info-item{display:flex;align-items:center;gap:7px;font-size:.77rem;color:var(--muted)}
.eleve-info-item i{color:var(--gold);font-size:.8rem;width:14px;text-align:center}
.empty-state{text-align:center;padding:48px;color:var(--muted);grid-column:1/-1}
.empty-state i{font-size:2.5rem;display:block;margin-bottom:12px;color:var(--border)}
@media(max-width:900px){.eleves-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:600px){.eleves-grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<nav class="navbar">
  <div class="navbar-inner">
    <a href="dashboard.php" class="navbar-brand">
      <img src="../images/logo.png" alt="" class="brand-logo"/>
      <div class="brand-text">
        <span class="brand-name">A&C Academy</span>
        <span class="brand-sub">Espace Enseignant</span>
      </div>
    </a>
    <div class="navbar-links">
      <a href="dashboard.php" class="nav-link"><i class="fi fi-rr-chart-pie-alt"></i> Dashboard</a>
      <a href="emploi_temps.php" class="nav-link"><i class="fi fi-rr-calendar"></i> Emploi du temps</a>
      <a href="eleves.php" class="nav-link active"><i class="fi fi-rr-graduation-cap"></i> Mes élèves</a>
      <a href="ajouter_cours.php" class="nav-link"><i class="fi fi-rr-plus"></i> Ajouter cours</a>
    </div>
    <div class="navbar-right">
      <div class="ens-info">
        <div class="ens-ava"><?= strtoupper(substr($ens_nom,0,1)) ?></div>
        <div>
          <span class="ens-nm"><?= htmlspecialchars($ens_nom) ?></span>
          <span class="ens-rl"><?= htmlspecialchars($ens_spec) ?></span>
        </div>
      </div>
      <a href="logout.php" class="btn-logout"><i class="fi fi-rr-sign-out-alt"></i></a>
    </div>
  </div>
</nav>

<div class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">Mes Élèves</h1>
      <p class="page-sub">
        <i class="fi fi-rr-graduation-cap" style="color:var(--gold);margin-right:4px"></i>
        <?= $total ?> élève(s) dans mes niveaux
      </p>
    </div>
  </div>

  <div class="filters-bar">
    <a href="?filtre=tous" class="filter-btn <?= $filtre==='tous'?'active':'' ?>">
      <i class="fi fi-rr-apps"></i> Tous
    </a>
    <?php foreach($niveaux_list as $n): ?>
    <a href="?filtre=<?= urlencode($n) ?>" class="filter-btn <?= $filtre===$n?'active':'' ?>">
      <?= htmlspecialchars($n) ?>
    </a>
    <?php endforeach; ?>
    <form class="search-wrap" method="GET">
      <input type="hidden" name="filtre" value="<?= $filtre ?>"/>
      <i class="fi fi-rr-search" style="color:var(--muted)"></i>
      <input type="text" name="search" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>"/>
    </form>
  </div>

  <div class="eleves-grid">
    <?php foreach($eleves as $e): ?>
    <div class="eleve-card">
      <div class="eleve-top">
        <div class="eleve-ava"><?= strtoupper(substr($e['nom'],0,1)) ?></div>
        <div>
          <div class="eleve-name"><?= htmlspecialchars($e['nom'].' '.$e['prenom']) ?></div>
          <div class="eleve-niveau">
            <i class="fi fi-rr-book-open-cover"></i>
            <?= htmlspecialchars($e['niveau']) ?>
          </div>
        </div>
      </div>
      <div class="eleve-info">
        <?php if($e['tel']): ?>
        <div class="eleve-info-item">
          <i class="fi fi-rr-phone-call"></i><?= htmlspecialchars($e['tel']) ?>
        </div>
        <?php endif; ?>
        <?php if($e['nom_parent']): ?>
        <div class="eleve-info-item">
          <i class="fi fi-rr-user"></i><?= htmlspecialchars($e['nom_parent']) ?>
        </div>
        <?php endif; ?>
        <div class="eleve-info-item">
          <i class="fi fi-rr-calendar"></i><?= htmlspecialchars($e['annee'] ?? '2025/2026') ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if(empty($eleves)): ?>
    <div class="empty-state">
      <i class="fi fi-rr-graduation-cap"></i>
      <p>Aucun élève trouvé dans vos niveaux</p>
    </div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>