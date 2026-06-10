<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['etudiant'])) { header('Location: login.php'); exit; }
require '../db.php';

$etu_nom = $_SESSION['etudiant_nom'];
$etu_niveau = $_SESSION['etudiant_niveau'];

$actualites = $pdo->query("SELECT * FROM actualites ORDER BY date_pub DESC")->fetchAll();
$badgeColors=['blue'=>['bg'=>'#eff6ff','text'=>'#1d4e89'],'green'=>['bg'=>'#f0fdf4','text'=>'#166534'],'orange'=>['bg'=>'#fffbeb','text'=>'#b45309'],'red'=>['bg'=>'#fef2f2','text'=>'#dc2626']];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Actualités — Espace Étudiant</title>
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
.page{max-width:900px;margin:0 auto;padding:28px 24px}
.page-header{margin-bottom:24px}
.page-title{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:700;color:var(--dark)}
.page-sub{font-size:.82rem;color:var(--muted);margin-top:3px}
.actu-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:16px}
.actu-card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);padding:22px;transition:.2s;box-shadow:var(--shadow-sm);position:relative;overflow:hidden}
.actu-card::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--gold)}
.actu-card:hover{transform:translateY(-2px);box-shadow:var(--shadow)}
.actu-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:50px;font-size:.72rem;font-weight:600;margin-bottom:10px}
.actu-title{font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;color:var(--dark);margin-bottom:8px;line-height:1.3}
.actu-desc{font-size:.82rem;color:var(--muted);line-height:1.6;margin-bottom:12px}
.actu-date{font-size:.73rem;color:var(--muted);display:flex;align-items:center;gap:5px}
.actu-date i{color:var(--gold)}
.empty-state{text-align:center;padding:60px;color:var(--muted);grid-column:1/-1;background:var(--white);border-radius:var(--radius);border:2px dashed var(--border)}
.empty-state i{font-size:2.5rem;display:block;margin-bottom:14px;color:var(--border)}
@media(max-width:600px){.actu-grid{grid-template-columns:1fr}}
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
      <a href="notifications.php" class="nav-link"><i class="fi fi-rr-bell"></i> Notifications</a>
      <a href="actualites.php" class="nav-link active"><i class="fi fi-rr-newspaper"></i> Actualités</a>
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
    <h1 class="page-title">Actualités</h1>
    <p class="page-sub"><i class="fi fi-rr-newspaper" style="color:var(--gold);margin-right:4px"></i><?= count($actualites) ?> actualité(s)</p>
  </div>
  <div class="actu-grid">
    <?php foreach($actualites as $a):
      $bc=$badgeColors[$a['badge_color']]??$badgeColors['blue'];
    ?>
    <div class="actu-card">
      <?php if($a['badge']): ?>
      <span class="actu-badge" style="background:<?= $bc['bg'] ?>;color:<?= $bc['text'] ?>">
        <i class="fi fi-rr-tag"></i><?= htmlspecialchars($a['badge']) ?>
      </span>
      <?php endif; ?>
      <div class="actu-title"><?= htmlspecialchars($a['titre']) ?></div>
      <div class="actu-desc"><?= htmlspecialchars($a['description']) ?></div>
      <div class="actu-date"><i class="fi fi-rr-calendar"></i><?= $a['date_pub'] ?></div>
    </div>
    <?php endforeach; ?>
    <?php if(empty($actualites)): ?>
    <div class="empty-state"><i class="fi fi-rr-newspaper"></i><p>Aucune actualité</p></div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>