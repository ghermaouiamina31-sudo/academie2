<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['etudiant'])) { header('Location: login.php'); exit; }
require '../db.php';

$etu_id = $_SESSION['etudiant'];
$etu_nom = $_SESSION['etudiant_nom'];
$etu_niveau = $_SESSION['etudiant_niveau'];

$filtre = $_GET['filtre'] ?? 'tous';
$where = "niveau=?";
$params = [$etu_niveau];
if($filtre !== 'tous') { $where .= " AND type_cours=?"; $params[] = $filtre; }

$cours = $pdo->prepare("SELECT cf.*, ens.nom as ens_nom, ens.prenom as ens_prenom FROM cours_fichiers cf LEFT JOIN enseignants ens ON cf.enseignant_id=ens.id WHERE $where ORDER BY cf.date_ajout DESC");
$cours->execute($params);
$cours = $cours->fetchAll();

$total = $pdo->prepare("SELECT COUNT(*) FROM cours_fichiers WHERE niveau=?");
$total->execute([$etu_niveau]);
$total = $total->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Mes Cours — Espace Étudiant</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#f5efe6;--bg2:#ede4d3;--gold:#c8a96e;--gold-dark:#a07840;--dark:#1a1208;--dark2:#2d2010;--text:#1a1208;--muted:#7a6a50;--border:#ddd0b8;--white:#fff;--radius:14px;--radius-sm:10px;--shadow-sm:0 2px 8px rgba(26,18,8,.06);--shadow:0 4px 16px rgba(26,18,8,.08)}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;padding-top:72px}
.navbar{position:fixed;top:0;left:0;right:0;height:72px;background:var(--dark);z-index:1000;box-shadow:0 2px 20px rgba(0,0,0,.3)}
.navbar-inner{max-width:1200px;margin:0 auto;height:100%;display:flex;align-items:center;padding:0 24px;gap:8px}
.navbar-brand{display:flex;align-items:center;gap:12px;text-decoration:none;margin-right:16px}
.brand-logo{height:40px;filter:brightness(0) invert(1);opacity:.9}
.brand-text{display:flex;flex-direction:column}
.brand-name{font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;color:white;line-height:1.1}
.brand-sub{font-size:.6rem;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:1.5px}
.navbar-links{display:flex;align-items:center;gap:2px;flex:1}
.nav-link{display:flex;align-items:center;gap:6px;padding:8px 14px;border-radius:8px;font-size:.82rem;font-weight:500;color:rgba(255,255,255,.6);text-decoration:none;transition:.2s;white-space:nowrap}
.nav-link:hover{background:rgba(255,255,255,.07);color:white}
.nav-link.active{background:rgba(200,169,110,.15);color:var(--gold)}
.navbar-right{display:flex;align-items:center;gap:8px;margin-left:auto;flex-shrink:0}
.etu-info{display:flex;align-items:center;gap:8px;padding:6px 12px;background:rgba(255,255,255,.04);border-radius:9px}
.etu-ava{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:.9rem;font-weight:700;color:white;flex-shrink:0}
.etu-nm{font-size:.8rem;font-weight:600;color:white;display:block}
.etu-rl{font-size:.62rem;color:rgba(255,255,255,.3);display:block;text-transform:uppercase;letter-spacing:.8px}
.btn-logout{width:38px;height:38px;background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.15);border-radius:9px;display:flex;align-items:center;justify-content:center;color:rgba(239,68,68,.7);text-decoration:none;transition:.2s}
.btn-logout:hover{background:rgba(239,68,68,.15);color:#ef4444}
.page{max-width:1200px;margin:0 auto;padding:28px 24px}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px}
.page-title{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:700;color:var(--dark)}
.page-sub{font-size:.82rem;color:var(--muted);margin-top:3px}
.filters-bar{display:flex;gap:8px;margin-bottom:18px;flex-wrap:wrap}
.filter-btn{padding:6px 14px;border-radius:50px;border:1.5px solid var(--border);background:var(--white);font-size:.78rem;font-weight:500;color:var(--muted);cursor:pointer;text-decoration:none;transition:.2s;display:flex;align-items:center;gap:5px}
.filter-btn:hover{border-color:var(--gold);color:var(--gold-dark)}
.filter-btn.active{background:var(--dark);color:white;border-color:var(--dark)}
.cours-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.cours-card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);padding:20px;transition:.2s;box-shadow:var(--shadow-sm)}
.cours-card:hover{transform:translateY(-2px);box-shadow:var(--shadow)}
.cours-card-top{display:flex;align-items:flex-start;gap:14px;margin-bottom:14px}
.cours-file-ico{width:52px;height:52px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.cours-file-ico i{font-size:1.4rem}
.cours-type-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50px;font-size:.68rem;font-weight:600;margin-bottom:6px}
.cours-title{font-family:'Playfair Display',serif;font-size:.95rem;font-weight:700;color:var(--dark);margin-bottom:4px;line-height:1.3}
.cours-desc{font-size:.78rem;color:var(--muted);line-height:1.5;margin-bottom:10px}
.cours-meta{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:12px}
.cours-meta span{display:flex;align-items:center;gap:4px;font-size:.73rem;color:var(--muted)}
.cours-meta i{color:var(--gold);font-size:.75rem}
.cours-footer{display:flex;align-items:center;gap:8px;padding-top:12px;border-top:1px solid var(--border)}
.btn-dl{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;background:var(--dark);color:white;border-radius:var(--radius-sm);text-decoration:none;font-size:.78rem;font-weight:500;transition:.2s;flex:1;justify-content:center}
.btn-dl:hover{background:var(--dark2)}
.empty-state{text-align:center;padding:60px;color:var(--muted);grid-column:1/-1;background:var(--white);border-radius:var(--radius);border:2px dashed var(--border)}
.empty-state i{font-size:2.5rem;display:block;margin-bottom:14px;color:var(--border)}
.empty-state p{font-size:.88rem}
@media(max-width:900px){.cours-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:600px){.cours-grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<nav class="navbar">
  <div class="navbar-inner">
    <a href="dashboard.php" class="navbar-brand">
      <img src="../images/logo.png" alt="" class="brand-logo"/>
      <div class="brand-text"><span class="brand-name">A&C Academy</span><span class="brand-sub">Espace Étudiant</span></div>
    </a>
    <div class="navbar-links">
      <a href="dashboard.php" class="nav-link"><i class="fi fi-rr-chart-pie-alt"></i> Dashboard</a>
      <a href="emploi_temps.php" class="nav-link"><i class="fi fi-rr-calendar"></i> Mon emploi du temps</a>
      <a href="mes_cours.php" class="nav-link active"><i class="fi fi-rr-book-open-cover"></i> Mes cours</a>
      <a href="paiements.php" class="nav-link"><i class="fi fi-rr-coins"></i> Paiements</a>
      <a href="notifications.php" class="nav-link"><i class="fi fi-rr-bell"></i> Notifications</a>
      <a href="actualites.php" class="nav-link"><i class="fi fi-rr-newspaper"></i> Actualités</a>
    </div>
    <div class="navbar-right">
      <div class="etu-info">
        <div class="etu-ava"><?= strtoupper(substr($etu_nom,0,1)) ?></div>
        <div><span class="etu-nm"><?= htmlspecialchars($etu_nom) ?></span><span class="etu-rl"><?= htmlspecialchars($etu_niveau) ?></span></div>
      </div>
      <a href="logout.php" class="btn-logout"><i class="fi fi-rr-sign-out-alt"></i></a>
    </div>
  </div>
</nav>
<div class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">Mes Cours</h1>
      <p class="page-sub"><i class="fi fi-rr-book-open-cover" style="color:var(--gold);margin-right:4px"></i><?= $total ?> document(s) disponible(s)</p>
    </div>
  </div>
  <div class="filters-bar">
    <a href="?filtre=tous" class="filter-btn <?= $filtre==='tous'?'active':'' ?>"><i class="fi fi-rr-apps"></i> Tous</a>
    <a href="?filtre=cours" class="filter-btn <?= $filtre==='cours'?'active':'' ?>"><i class="fi fi-rr-book-open-cover"></i> Cours</a>
    <a href="?filtre=td" class="filter-btn <?= $filtre==='td'?'active':'' ?>"><i class="fi fi-rr-pencil"></i> TD</a>
    <a href="?filtre=tp" class="filter-btn <?= $filtre==='tp'?'active':'' ?>"><i class="fi fi-rr-flask"></i> TP</a>
  </div>
  <div class="cours-grid">
    <?php
    $typeColors=['cours'=>['bg'=>'#eff6ff','text'=>'#1d4e89'],'td'=>['bg'=>'#f0fdf4','text'=>'#166534'],'tp'=>['bg'=>'#f5f3ff','text'=>'#5b21b6']];
    $fileIcons=['pdf'=>['ico'=>'fi-rr-file-pdf','bg'=>'#fef2f2','color'=>'#dc2626'],'doc'=>['ico'=>'fi-rr-file-word','bg'=>'#eff6ff','color'=>'#1d4e89'],'docx'=>['ico'=>'fi-rr-file-word','bg'=>'#eff6ff','color'=>'#1d4e89'],'ppt'=>['ico'=>'fi-rr-file-powerpoint','bg'=>'#fff7ed','color'=>'#ea580c'],'pptx'=>['ico'=>'fi-rr-file-powerpoint','bg'=>'#fff7ed','color'=>'#ea580c'],'jpg'=>['ico'=>'fi-rr-picture','bg'=>'#f5f3ff','color'=>'#7c3aed'],'jpeg'=>['ico'=>'fi-rr-picture','bg'=>'#f5f3ff','color'=>'#7c3aed'],'png'=>['ico'=>'fi-rr-picture','bg'=>'#f5f3ff','color'=>'#7c3aed'],'zip'=>['ico'=>'fi-rr-file-zip','bg'=>'#fef3c7','color'=>'#b45309']];
    foreach($cours as $c):
      $ext=strtolower(pathinfo($c['fichier'],PATHINFO_EXTENSION));
      $fi=$fileIcons[$ext]??['ico'=>'fi-rr-document','bg'=>'#f5f5f5','color'=>'#6b7280'];
      $tc=$typeColors[$c['type_cours']]??$typeColors['cours'];
      $ens=$c['ens_nom']?$c['ens_nom'].' '.$c['ens_prenom']:'';
    ?>
    <div class="cours-card">
      <div class="cours-card-top">
        <div class="cours-file-ico" style="background:<?= $fi['bg'] ?>">
          <i class="fi <?= $fi['ico'] ?>" style="color:<?= $fi['color'] ?>"></i>
        </div>
        <div style="flex:1;min-width:0">
          <span class="cours-type-badge" style="background:<?= $tc['bg'] ?>;color:<?= $tc['text'] ?>"><?= ucfirst($c['type_cours']) ?></span>
          <div class="cours-title"><?= htmlspecialchars($c['titre']) ?></div>
        </div>
      </div>
      <?php if($c['description']): ?>
      <div class="cours-desc"><?= htmlspecialchars(substr($c['description'],0,80)) ?>...</div>
      <?php endif; ?>
      <div class="cours-meta">
        <?php if($ens): ?><span><i class="fi fi-rr-chalkboard-user"></i><?= htmlspecialchars($ens) ?></span><?php endif; ?>
        <span><i class="fi fi-rr-calendar"></i><?= date('d/m/Y',strtotime($c['date_ajout'])) ?></span>
        <span><i class="fi fi-rr-paperclip"></i><?= strtoupper($ext) ?></span>
      </div>
      <div class="cours-footer">
        <a href="../uploads/cours/<?= $c['fichier'] ?>" download class="btn-dl">
          <i class="fi fi-rr-download"></i> Télécharger
        </a>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if(empty($cours)): ?>
    <div class="empty-state">
      <i class="fi fi-rr-book-open-cover"></i>
      <p>Aucun cours disponible pour le moment</p>
    </div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>