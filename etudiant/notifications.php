<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['etudiant'])) { header('Location: login.php'); exit; }
require '../db.php';

$etu_nom = $_SESSION['etudiant_nom'];
$etu_niveau = $_SESSION['etudiant_niveau'];
$etu_profil = $_SESSION['etudiant_profil'];

// Mapper profil vers cible
$cible_map = [
    'Élève Primaire' => 'primaire',
    'Élève CEM' => 'cem',
    'Lycéen(ne)' => 'lycee',
    'Cours de Langues' => 'langues',
    'Formation Professionnelle' => 'formation',
];
$cible = $cible_map[$etu_profil] ?? 'tous';

$notifications = $pdo->prepare("SELECT * FROM notifications WHERE cible='tous' OR cible=? ORDER BY date_creation DESC");
$notifications->execute([$cible]);
$notifications = $notifications->fetchAll();

$typeIcons=['info'=>'fi-rr-info','success'=>'fi-rr-check-circle','warning'=>'fi-rr-exclamation','danger'=>'fi-rr-bell-ring'];
$typeColors=['info'=>['bg'=>'#eff6ff','border'=>'#3b82f6','ico_bg'=>'#dbeafe','ico_color'=>'#1d4e89'],'success'=>['bg'=>'#f0fdf4','border'=>'#22c55e','ico_bg'=>'#dcfce7','ico_color'=>'#166534'],'warning'=>['bg'=>'#fffbeb','border'=>'#f59e0b','ico_bg'=>'#fef3c7','ico_color'=>'#b45309'],'danger'=>['bg'=>'#fef2f2','border'=>'#ef4444','ico_bg'=>'#fee2e2','ico_color'=>'#dc2626']];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Notifications — Espace Étudiant</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#f5efe6;--bg2:#ede4d3;--gold:#c8a96e;--gold-dark:#a07840;--dark:#1a1208;--dark2:#2d2010;--text:#1a1208;--muted:#7a6a50;--border:#ddd0b8;--white:#fff;--radius:14px;--radius-sm:10px;--shadow-sm:0 2px 8px rgba(26,18,8,.06)}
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
.page{max-width:800px;margin:0 auto;padding:28px 24px}
.page-header{margin-bottom:24px}
.page-title{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:700;color:var(--dark)}
.page-sub{font-size:.82rem;color:var(--muted);margin-top:3px}
.notif-item{border-radius:var(--radius);padding:18px;margin-bottom:12px;border:1px solid;transition:.2s;display:flex;align-items:flex-start;gap:14px}
.notif-item:hover{transform:translateY(-1px)}
.notif-ico{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.notif-ico i{font-size:.95rem}
.notif-content{flex:1}
.notif-title{font-weight:700;color:var(--dark);font-size:.9rem;margin-bottom:6px}
.notif-msg{font-size:.82rem;color:var(--text);line-height:1.6;margin-bottom:8px}
.notif-meta{display:flex;align-items:center;gap:12px;font-size:.72rem;color:var(--muted)}
.notif-meta span{display:flex;align-items:center;gap:4px}
.notif-meta i{font-size:.75rem;color:var(--gold)}
.empty-state{text-align:center;padding:60px;color:var(--muted);background:var(--white);border-radius:var(--radius);border:2px dashed var(--border)}
.empty-state i{font-size:2.5rem;display:block;margin-bottom:14px;color:var(--border)}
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
      <a href="mes_cours.php" class="nav-link"><i class="fi fi-rr-book-open-cover"></i> Mes cours</a>
      <a href="paiements.php" class="nav-link"><i class="fi fi-rr-coins"></i> Paiements</a>
      <a href="notifications.php" class="nav-link active"><i class="fi fi-rr-bell"></i> Notifications</a>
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
    <h1 class="page-title">Notifications</h1>
    <p class="page-sub"><i class="fi fi-rr-bell" style="color:var(--gold);margin-right:4px"></i><?= count($notifications) ?> notification(s)</p>
  </div>
  <?php if(empty($notifications)): ?>
  <div class="empty-state"><i class="fi fi-rr-bell"></i><p>Aucune notification pour le moment</p></div>
  <?php else: ?>
  <?php foreach($notifications as $n):
    $tc=$typeColors[$n['type']]??$typeColors['info'];
    $ico=$typeIcons[$n['type']]??'fi-rr-bell';
  ?>
  <div class="notif-item" style="background:<?= $tc['bg'] ?>;border-color:<?= $tc['border'] ?>">
    <div class="notif-ico" style="background:<?= $tc['ico_bg'] ?>">
      <i class="fi <?= $ico ?>" style="color:<?= $tc['ico_color'] ?>"></i>
    </div>
    <div class="notif-content">
      <div class="notif-title"><?= htmlspecialchars($n['titre']) ?></div>
      <div class="notif-msg"><?= htmlspecialchars($n['message']) ?></div>
      <div class="notif-meta">
        <span><i class="fi fi-rr-users"></i><?= ucfirst($n['cible']) ?></span>
        <span><i class="fi fi-rr-calendar"></i><?= date('d/m/Y H:i',strtotime($n['date_creation'])) ?></span>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>
</div>
</body>
</html>