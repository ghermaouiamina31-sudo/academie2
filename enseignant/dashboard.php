<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['enseignant'])) { header('Location: login.php'); exit; }
require '../db.php';

$ens_id = $_SESSION['enseignant'];
$ens_nom = $_SESSION['enseignant_nom'];
$ens_spec = $_SESSION['enseignant_specialite'];

$total_cours = $pdo->prepare("SELECT COUNT(*) FROM emploi_temps WHERE enseignant_id=?");
$total_cours->execute([$ens_id]);
$total_cours = $total_cours->fetchColumn();

$jours_actifs = $pdo->prepare("SELECT COUNT(DISTINCT jour) FROM emploi_temps WHERE enseignant_id=?");
$jours_actifs->execute([$ens_id]);
$jours_actifs = $jours_actifs->fetchColumn();

$niveaux_count = $pdo->prepare("SELECT COUNT(DISTINCT niveau) FROM emploi_temps WHERE enseignant_id=?");
$niveaux_count->execute([$ens_id]);
$niveaux_count = $niveaux_count->fetchColumn();

$today = date('l');
$days_fr = ['Monday'=>'Lundi','Tuesday'=>'Mardi','Wednesday'=>'Mercredi','Thursday'=>'Jeudi','Friday'=>'Vendredi','Saturday'=>'Samedi','Sunday'=>'Dimanche'];
$today_fr = $days_fr[$today] ?? 'Lundi';

$cours_today = $pdo->prepare("SELECT * FROM emploi_temps WHERE enseignant_id=? AND jour=? ORDER BY heure_debut");
$cours_today->execute([$ens_id, $today_fr]);
$cours_today = $cours_today->fetchAll();

$cours_all = $pdo->prepare("SELECT * FROM emploi_temps WHERE enseignant_id=? ORDER BY FIELD(jour,'Dimanche','Lundi','Mardi','Mercredi','Jeudi','Samedi'), heure_debut");
$cours_all->execute([$ens_id]);
$cours_all = $cours_all->fetchAll();

$matColors=['Arabe'=>'#9b59b6','Mathématiques'=>'#3498db','Français'=>'#e74c3c','Anglais'=>'#f39c12','Sciences'=>'#27ae60','Physique'=>'#e67e22','Histoire'=>'#1abc9c','Philosophie'=>'#8e44ad','Informatique'=>'#2980b9'];
function getC($m,$c){foreach($c as $k=>$v){if(stripos($m,$k)!==false)return $v;}$p=['#9b59b6','#3498db','#e74c3c','#f39c12','#27ae60'];return $p[abs(crc32($m))%count($p)];}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Dashboard — Espace Enseignant</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#f5efe6;--bg2:#ede4d3;
  --gold:#c8a96e;--gold-dark:#a07840;--gold-light:#f0e0c0;
  --dark:#1a1208;--dark2:#2d2010;
  --text:#1a1208;--muted:#7a6a50;
  --border:#ddd0b8;--white:#fff;
  --radius:14px;--radius-sm:10px;
  --shadow-sm:0 2px 8px rgba(26,18,8,.06);
  --shadow:0 4px 16px rgba(26,18,8,.08);
}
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
.nav-link i{font-size:.9rem}
.navbar-right{display:flex;align-items:center;gap:8px;margin-left:auto;flex-shrink:0}
.ens-info{display:flex;align-items:center;gap:8px;padding:6px 12px;background:rgba(255,255,255,.04);border-radius:9px}
.ens-ava{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:.9rem;font-weight:700;color:white;flex-shrink:0}
.ens-nm{font-size:.8rem;font-weight:600;color:white;display:block}
.ens-rl{font-size:.62rem;color:rgba(255,255,255,.3);display:block;text-transform:uppercase;letter-spacing:.8px}
.btn-icon{width:38px;height:38px;border-radius:9px;display:flex;align-items:center;justify-content:center;text-decoration:none;transition:.2s;border:1px solid transparent}
.btn-key{background:rgba(200,169,110,.15);border-color:rgba(200,169,110,.25);color:var(--gold)}
.btn-key:hover{background:rgba(200,169,110,.25)}
.btn-logout{width:38px;height:38px;background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.15);border-radius:9px;display:flex;align-items:center;justify-content:center;color:rgba(239,68,68,.7);text-decoration:none;transition:.2s}
.btn-logout:hover{background:rgba(239,68,68,.15);color:#ef4444}
.page{max-width:1200px;margin:0 auto;padding:28px 24px}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px}
.page-title{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:700;color:var(--dark)}
.page-sub{font-size:.82rem;color:var(--muted);margin-top:3px}
.page-date{display:flex;align-items:center;gap:7px;font-size:.8rem;color:var(--muted);background:var(--white);padding:8px 16px;border-radius:50px;border:1px solid var(--border)}
.page-date i{color:var(--gold)}
.welcome-banner{background:linear-gradient(135deg,#2d2010,#1a1208);border-radius:16px;padding:24px 28px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;border:1px solid rgba(200,169,110,.15);position:relative;overflow:hidden}
.welcome-banner::before{content:'';position:absolute;right:-20px;top:-20px;width:160px;height:160px;border-radius:50%;background:rgba(200,169,110,.04);pointer-events:none}
.wb-text h3{font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:700;color:white;margin-bottom:6px}
.wb-text p{font-size:.82rem;color:rgba(255,255,255,.5);display:flex;align-items:center;gap:6px}
.wb-icon{width:52px;height:52px;border-radius:13px;background:rgba(200,169,110,.1);display:flex;align-items:center;justify-content:center;border:1px solid rgba(200,169,110,.15);position:relative;z-index:1;flex-shrink:0}
.wb-icon i{font-size:1.3rem;color:var(--gold)}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px}
.stat-card{background:var(--white);border-radius:var(--radius);padding:18px;border:1px solid var(--border);display:flex;align-items:center;gap:14px;transition:.2s;position:relative;overflow:hidden;box-shadow:var(--shadow-sm)}
.stat-card::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2.5px;background:var(--accent,var(--gold))}
.stat-card:hover{transform:translateY(-2px);box-shadow:var(--shadow)}
.stat-icon{width:46px;height:46px;border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.stat-icon i{font-size:1.15rem}
.stat-num{font-family:'Playfair Display',serif;font-size:1.9rem;font-weight:700;color:var(--dark);line-height:1}
.stat-label{font-size:.75rem;color:var(--muted);margin-top:3px}
.card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden}
.card-head{padding:16px 20px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border)}
.card-title{font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:700;color:var(--dark);display:flex;align-items:center;gap:8px}
.card-title i{color:var(--gold);font-size:.9rem}
.card-link{font-size:.78rem;color:var(--gold-dark);font-weight:600;text-decoration:none;display:flex;align-items:center;gap:4px;transition:.2s}
.card-link:hover{color:var(--dark)}
.card-body{padding:18px}
.card-body.p0{padding:0}
.dash-grid{display:grid;grid-template-columns:1.4fr 1fr;gap:20px}
.cours-item{display:flex;align-items:center;gap:12px;padding:12px 18px;border-bottom:1px solid var(--border);transition:.15s}
.cours-item:last-child{border-bottom:none}
.cours-item:hover{background:var(--bg)}
.cours-time{width:64px;text-align:center;flex-shrink:0}
.cours-time .ct{font-family:'Playfair Display',serif;font-size:.82rem;font-weight:700;color:var(--dark)}
.cours-time .sep{font-size:.6rem;color:var(--muted)}
.cours-badge-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0}
.cours-info{flex:1;min-width:0}
.cours-matiere{font-weight:600;color:var(--dark);font-size:.87rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.cours-meta{font-size:.73rem;color:var(--muted);margin-top:2px;display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.cours-meta span{display:flex;align-items:center;gap:3px}
.cours-meta i{font-size:.7rem;color:var(--gold)}
.qa-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:16px}
.qa-btn{display:flex;align-items:center;gap:10px;padding:12px;background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-sm);text-decoration:none;color:var(--text);font-size:.82rem;font-weight:500;transition:.2s}
.qa-btn:hover{border-color:var(--gold);background:white;transform:translateY(-1px)}
.qa-btn i{font-size:1.1rem;color:var(--gold);width:20px;text-align:center}
.empty-state{text-align:center;padding:32px;color:var(--muted)}
.empty-state i{font-size:2rem;display:block;margin-bottom:10px;color:var(--border)}
.empty-state p{font-size:.85rem}
@media(max-width:1100px){.stats-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:900px){.dash-grid{grid-template-columns:1fr}}
@media(max-width:768px){.navbar-links{display:none}}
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
      <a href="dashboard.php" class="nav-link active"><i class="fi fi-rr-chart-pie-alt"></i> Dashboard</a>
      <a href="emploi_temps.php" class="nav-link"><i class="fi fi-rr-calendar"></i> Emploi du temps</a>
      <a href="eleves.php" class="nav-link"><i class="fi fi-rr-graduation-cap"></i> Mes élèves</a>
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
      <a href="changer_mdp.php" class="btn-icon btn-key" title="Changer mot de passe"><i class="fi fi-rr-key"></i></a>
      <a href="logout.php" class="btn-logout"><i class="fi fi-rr-sign-out-alt"></i></a>
    </div>
  </div>
</nav>

<div class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">Tableau de bord</h1>
      <p class="page-sub">Bienvenue dans votre espace enseignant</p>
    </div>
    <div class="page-date">
      <i class="fi fi-rr-calendar"></i>
      <?= date('d F Y') ?> — <?= $today_fr ?>
    </div>
  </div>

  <div class="welcome-banner">
    <div class="wb-text">
      <h3>Bonjour, <?= htmlspecialchars($ens_nom) ?> !</h3>
      <p><i class="fi fi-rr-book-open-cover"></i><?= htmlspecialchars($ens_spec) ?></p>
    </div>
    <div class="wb-icon"><i class="fi fi-sr-chalkboard-user"></i></div>
  </div>

  <div class="stats-grid">
    <div class="stat-card" style="--accent:#c8a96e">
      <div class="stat-icon" style="background:#fdf6e9"><i class="fi fi-rr-book-open-cover" style="color:#c8a96e"></i></div>
      <div><div class="stat-num"><?= $total_cours ?></div><div class="stat-label">Cours total</div></div>
    </div>
    <div class="stat-card" style="--accent:#3b82f6">
      <div class="stat-icon" style="background:#eff6ff"><i class="fi fi-rr-calendar-day" style="color:#3b82f6"></i></div>
      <div><div class="stat-num"><?= $jours_actifs ?></div><div class="stat-label">Jours actifs</div></div>
    </div>
    <div class="stat-card" style="--accent:#22c55e">
      <div class="stat-icon" style="background:#f0fdf4"><i class="fi fi-rr-graduation-cap" style="color:#22c55e"></i></div>
      <div><div class="stat-num"><?= $niveaux_count ?></div><div class="stat-label">Niveaux enseignés</div></div>
    </div>
    <div class="stat-card" style="--accent:#8b5cf6">
      <div class="stat-icon" style="background:#f5f3ff"><i class="fi fi-rr-calendar-day" style="color:#8b5cf6"></i></div>
      <div><div class="stat-num"><?= count($cours_today) ?></div><div class="stat-label">Cours aujourd'hui</div></div>
    </div>
  </div>

  <div class="dash-grid">
    <div class="card">
      <div class="card-head">
        <h3 class="card-title"><i class="fi fi-rr-calendar-day"></i> Cours aujourd'hui — <?= $today_fr ?></h3>
        <a href="emploi_temps.php" class="card-link">Voir tout <i class="fi fi-rr-arrow-right"></i></a>
      </div>
      <div class="card-body p0">
        <?php if(empty($cours_today)): ?>
        <div class="empty-state"><i class="fi fi-rr-calendar-xmark"></i><p>Aucun cours aujourd'hui</p></div>
        <?php else: ?>
        <?php foreach($cours_today as $c): $col=getC($c['matiere'],$matColors); ?>
        <div class="cours-item">
          <div class="cours-time">
            <div class="ct"><?= substr($c['heure_debut'],0,5) ?></div>
            <div class="sep">↓</div>
            <div class="ct"><?= substr($c['heure_fin'],0,5) ?></div>
          </div>
          <div class="cours-badge-dot" style="background:<?= $col ?>"></div>
          <div class="cours-info">
            <div class="cours-matiere"><?= htmlspecialchars($c['matiere']) ?></div>
            <div class="cours-meta">
              <span><i class="fi fi-rr-book-open-cover"></i><?= htmlspecialchars($c['niveau']) ?></span>
              <?php if($c['salle']): ?><span><i class="fi fi-rr-building"></i><?= htmlspecialchars($c['salle']) ?></span><?php endif; ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:20px">
      <div class="card">
        <div class="card-head">
          <h3 class="card-title"><i class="fi fi-rr-bolt"></i> Actions rapides</h3>
        </div>
        <div class="qa-grid">
          <a href="emploi_temps.php" class="qa-btn"><i class="fi fi-rr-calendar"></i> Emploi du temps</a>
          <a href="eleves.php" class="qa-btn"><i class="fi fi-rr-graduation-cap"></i> Mes élèves</a>
          <a href="ajouter_cours.php" class="qa-btn"><i class="fi fi-rr-plus"></i> Ajouter cours</a>
          <a href="ajouter_cours.php?type=td" class="qa-btn"><i class="fi fi-rr-pencil"></i> Ajouter TD</a>
        </div>
      </div>

      <div class="card">
        <div class="card-head">
          <h3 class="card-title"><i class="fi fi-rr-list"></i> Tous mes cours</h3>
        </div>
        <div class="card-body p0">
          <?php if(empty($cours_all)): ?>
          <div class="empty-state"><i class="fi fi-rr-book-open-cover"></i><p>Aucun cours assigné</p></div>
          <?php else: ?>
          <?php foreach($cours_all as $c): $col=getC($c['matiere'],$matColors); ?>
          <div class="cours-item">
            <div class="cours-badge-dot" style="background:<?= $col ?>"></div>
            <div class="cours-info">
              <div class="cours-matiere"><?= htmlspecialchars($c['matiere']) ?></div>
              <div class="cours-meta">
                <span><i class="fi fi-rr-calendar-day"></i><?= $c['jour'] ?></span>
                <span><i class="fi fi-rr-clock"></i><?= substr($c['heure_debut'],0,5) ?>–<?= substr($c['heure_fin'],0,5) ?></span>
                <span><i class="fi fi-rr-book-open-cover"></i><?= htmlspecialchars($c['niveau']) ?></span>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>