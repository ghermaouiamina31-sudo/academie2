<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['etudiant'])) { header('Location: login.php'); exit; }
require '../db.php';

$etu_id = $_SESSION['etudiant'];
$etu_nom = $_SESSION['etudiant_nom'];
$etu_niveau = $_SESSION['etudiant_niveau'];
$etu_profil = $_SESSION['etudiant_profil'];

$today = date('l');
$days_fr = ['Monday'=>'Lundi','Tuesday'=>'Mardi','Wednesday'=>'Mercredi','Thursday'=>'Jeudi','Friday'=>'Vendredi','Saturday'=>'Samedi','Sunday'=>'Dimanche'];
$today_fr = $days_fr[$today] ?? 'Lundi';

$cours_today = $pdo->prepare("SELECT e.*, ens.nom as ens_nom, ens.prenom as ens_prenom FROM emploi_temps e LEFT JOIN enseignants ens ON e.enseignant_id=ens.id WHERE e.niveau=? AND e.jour=? ORDER BY heure_debut");
$cours_today->execute([$etu_niveau, $today_fr]);
$cours_today = $cours_today->fetchAll();

$cours_fichiers = $pdo->prepare("SELECT cf.*, ens.nom as ens_nom, ens.prenom as ens_prenom FROM cours_fichiers cf LEFT JOIN enseignants ens ON cf.enseignant_id=ens.id WHERE cf.niveau=? ORDER BY cf.date_ajout DESC LIMIT 6");
$cours_fichiers->execute([$etu_niveau]);
$cours_fichiers = $cours_fichiers->fetchAll();

$notifications = $pdo->query("SELECT * FROM notifications WHERE cible='tous' ORDER BY date_creation DESC LIMIT 5")->fetchAll();
$actualites = $pdo->query("SELECT * FROM actualites ORDER BY date_pub DESC LIMIT 3")->fetchAll();

$matColors=['Arabe'=>'#9b59b6','Mathématiques'=>'#3498db','Français'=>'#e74c3c','Anglais'=>'#f39c12','Sciences'=>'#27ae60','Physique'=>'#e67e22','Histoire'=>'#1abc9c','Philosophie'=>'#8e44ad','Informatique'=>'#2980b9'];
function getC($m,$c){foreach($c as $k=>$v){if(stripos($m,$k)!==false)return $v;}$p=['#9b59b6','#3498db','#e74c3c','#f39c12','#27ae60'];return $p[abs(crc32($m))%count($p)];}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Dashboard — Espace Étudiant</title>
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
.btn-icon{width:38px;height:38px;border-radius:9px;display:flex;align-items:center;justify-content:center;text-decoration:none;transition:.2s;border:1px solid transparent}
.btn-key{background:rgba(200,169,110,.15);border-color:rgba(200,169,110,.25);color:var(--gold)}
.btn-key:hover{background:rgba(200,169,110,.25)}
.btn-logout{background:rgba(239,68,68,.08);border-color:rgba(239,68,68,.15);color:rgba(239,68,68,.7)}
.btn-logout:hover{background:rgba(239,68,68,.15);color:#ef4444}
.page{max-width:1200px;margin:0 auto;padding:28px 24px}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px}
.page-title{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:700;color:var(--dark)}
.page-sub{font-size:.82rem;color:var(--muted);margin-top:3px}
.page-date{display:flex;align-items:center;gap:7px;font-size:.8rem;color:var(--muted);background:var(--white);padding:8px 16px;border-radius:50px;border:1px solid var(--border)}
.welcome-banner{background:linear-gradient(135deg,#2d2010,#1a1208);border-radius:16px;padding:24px 28px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;border:1px solid rgba(200,169,110,.15);position:relative;overflow:hidden}
.welcome-banner::before{content:'';position:absolute;right:-20px;top:-20px;width:160px;height:160px;border-radius:50%;background:rgba(200,169,110,.04);pointer-events:none}
.wb-text h3{font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:700;color:white;margin-bottom:6px}
.wb-text p{font-size:.82rem;color:rgba(255,255,255,.5);display:flex;align-items:center;gap:6px}
.wb-icon{width:52px;height:52px;border-radius:13px;background:rgba(200,169,110,.1);display:flex;align-items:center;justify-content:center;border:1px solid rgba(200,169,110,.15);position:relative;z-index:1;flex-shrink:0}
.wb-icon i{font-size:1.3rem;color:var(--gold)}
.dash-grid{display:grid;grid-template-columns:1.4fr 1fr;gap:20px;margin-bottom:24px}
.card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden}
.card-head{padding:16px 20px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border)}
.card-title{font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:700;color:var(--dark);display:flex;align-items:center;gap:8px}
.card-title i{color:var(--gold);font-size:.9rem}
.card-link{font-size:.78rem;color:var(--gold-dark);font-weight:600;text-decoration:none;display:flex;align-items:center;gap:4px}
.card-link:hover{color:var(--dark)}
.card-body{padding:18px}
.card-body.p0{padding:0}
.cours-item{display:flex;align-items:center;gap:12px;padding:12px 18px;border-bottom:1px solid var(--border);transition:.15s}
.cours-item:last-child{border-bottom:none}
.cours-item:hover{background:var(--bg)}
.cours-time{width:64px;text-align:center;flex-shrink:0}
.cours-time .ct{font-family:'Playfair Display',serif;font-size:.82rem;font-weight:700;color:var(--dark)}
.cours-time .sep{font-size:.6rem;color:var(--muted)}
.cours-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0}
.cours-info{flex:1}
.cours-matiere{font-weight:600;color:var(--dark);font-size:.87rem}
.cours-meta{font-size:.73rem;color:var(--muted);margin-top:2px;display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.cours-meta span{display:flex;align-items:center;gap:3px}
.cours-meta i{font-size:.7rem;color:var(--gold)}
.fichiers-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.fichier-card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);padding:16px;transition:.2s;box-shadow:var(--shadow-sm)}
.fichier-card:hover{transform:translateY(-2px);box-shadow:var(--shadow)}
.fichier-ico{width:44px;height:44px;border-radius:11px;display:flex;align-items:center;justify-content:center;margin-bottom:12px}
.fichier-ico i{font-size:1.2rem}
.fichier-type{font-size:.68rem;font-weight:600;padding:2px 8px;border-radius:50px;margin-bottom:8px;display:inline-block}
.fichier-title{font-weight:700;color:var(--dark);font-size:.85rem;margin-bottom:4px;line-height:1.3}
.fichier-ens{font-size:.73rem;color:var(--muted);margin-bottom:10px;display:flex;align-items:center;gap:4px}
.fichier-dl{display:flex;align-items:center;justify-content:center;gap:6px;padding:7px;background:var(--dark);color:white;border-radius:var(--radius-sm);text-decoration:none;font-size:.75rem;font-weight:500;transition:.2s}
.fichier-dl:hover{background:var(--dark2)}
.notif-item{padding:12px 18px;border-bottom:1px solid var(--border);transition:.15s}
.notif-item:last-child{border-bottom:none}
.notif-item:hover{background:var(--bg)}
.notif-item.info{border-left:3px solid #3b82f6}
.notif-item.success{border-left:3px solid #22c55e}
.notif-item.warning{border-left:3px solid #f59e0b}
.notif-item.danger{border-left:3px solid #ef4444}
.notif-title{font-weight:600;color:var(--dark);font-size:.85rem}
.notif-msg{font-size:.78rem;color:var(--muted);margin-top:3px;line-height:1.5}
.notif-date{font-size:.7rem;color:var(--muted);margin-top:4px;display:flex;align-items:center;gap:4px}
.actu-item{padding:14px 18px;border-bottom:1px solid var(--border);transition:.15s}
.actu-item:last-child{border-bottom:none}
.actu-item:hover{background:var(--bg)}
.actu-badge{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:50px;font-size:.67rem;font-weight:600;margin-bottom:6px}
.actu-title{font-weight:700;color:var(--dark);font-size:.88rem;margin-bottom:4px}
.actu-desc{font-size:.77rem;color:var(--muted);line-height:1.5}
.empty-state{text-align:center;padding:32px;color:var(--muted)}
.empty-state i{font-size:2rem;display:block;margin-bottom:10px;color:var(--border)}
.empty-state p{font-size:.85rem}
@media(max-width:900px){.dash-grid,.fichiers-grid{grid-template-columns:1fr}}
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
        <span class="brand-sub">Espace Étudiant</span>
      </div>
    </a>
    <div class="navbar-links">
      <a href="dashboard.php" class="nav-link active"><i class="fi fi-rr-chart-pie-alt"></i> Dashboard</a>
      <a href="emploi_temps.php" class="nav-link"><i class="fi fi-rr-calendar"></i> Mon emploi du temps</a>
      <a href="mes_cours.php" class="nav-link"><i class="fi fi-rr-book-open-cover"></i> Mes cours</a>
      <a href="paiements.php" class="nav-link"><i class="fi fi-rr-coins"></i> Paiements</a>
      <a href="notifications.php" class="nav-link"><i class="fi fi-rr-bell"></i> Notifications</a>
      <a href="actualites.php" class="nav-link"><i class="fi fi-rr-newspaper"></i> Actualités</a>
    </div>
    <div class="navbar-right">
      <div class="etu-info">
        <div class="etu-ava"><?= strtoupper(substr($etu_nom,0,1)) ?></div>
        <div>
          <span class="etu-nm"><?= htmlspecialchars($etu_nom) ?></span>
          <span class="etu-rl"><?= htmlspecialchars($etu_niveau) ?></span>
        </div>
      </div>
      <a href="changer_mdp.php" class="btn-icon btn-key" title="Changer mot de passe"><i class="fi fi-rr-key"></i></a>
      <a href="logout.php" class="btn-icon btn-logout" title="Déconnexion"><i class="fi fi-rr-sign-out-alt"></i></a>
    </div>
  </div>
</nav>

<div class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">Tableau de bord</h1>
      <p class="page-sub">Bienvenue dans votre espace étudiant</p>
    </div>
    <div class="page-date">
      <i class="fi fi-rr-calendar" style="color:var(--gold)"></i>
      <?= date('d F Y') ?> — <?= $today_fr ?>
    </div>
  </div>

  <div class="welcome-banner">
    <div class="wb-text">
      <h3>Bonjour, <?= htmlspecialchars($etu_nom) ?> !</h3>
      <p><i class="fi fi-rr-graduation-cap"></i><?= htmlspecialchars($etu_profil) ?> — <?= htmlspecialchars($etu_niveau) ?></p>
    </div>
    <div class="wb-icon"><i class="fi fi-sr-graduation-cap"></i></div>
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
        <?php foreach($cours_today as $c):
          $col=getC($c['matiere'],$matColors);
          $ens=$c['ens_nom']?$c['ens_nom'].' '.$c['ens_prenom']:'';
        ?>
        <div class="cours-item">
          <div class="cours-time">
            <div class="ct"><?= substr($c['heure_debut'],0,5) ?></div>
            <div class="sep">↓</div>
            <div class="ct"><?= substr($c['heure_fin'],0,5) ?></div>
          </div>
          <div class="cours-dot" style="background:<?= $col ?>"></div>
          <div class="cours-info">
            <div class="cours-matiere"><?= htmlspecialchars($c['matiere']) ?></div>
            <div class="cours-meta">
              <?php if($ens): ?><span><i class="fi fi-rr-chalkboard-user"></i><?= htmlspecialchars($ens) ?></span><?php endif; ?>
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
          <h3 class="card-title"><i class="fi fi-rr-bell"></i> Notifications</h3>
          <a href="notifications.php" class="card-link">Voir tout <i class="fi fi-rr-arrow-right"></i></a>
        </div>
        <div class="card-body p0">
          <?php if(empty($notifications)): ?>
          <div class="empty-state"><i class="fi fi-rr-bell"></i><p>Aucune notification</p></div>
          <?php else: ?>
          <?php foreach($notifications as $n): ?>
          <div class="notif-item <?= $n['type'] ?>">
            <div class="notif-title"><?= htmlspecialchars($n['titre']) ?></div>
            <div class="notif-msg"><?= htmlspecialchars(substr($n['message'],0,80)) ?>...</div>
            <div class="notif-date"><i class="fi fi-rr-calendar"></i><?= date('d/m/Y',strtotime($n['date_creation'])) ?></div>
          </div>
          <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <div class="card">
        <div class="card-head">
          <h3 class="card-title"><i class="fi fi-rr-newspaper"></i> Actualités</h3>
          <a href="actualites.php" class="card-link">Voir tout <i class="fi fi-rr-arrow-right"></i></a>
        </div>
        <div class="card-body p0">
          <?php
          $badgeColors=['blue'=>['bg'=>'#eff6ff','text'=>'#1d4e89'],'green'=>['bg'=>'#f0fdf4','text'=>'#166534'],'orange'=>['bg'=>'#fffbeb','text'=>'#b45309'],'red'=>['bg'=>'#fef2f2','text'=>'#dc2626']];
          foreach($actualites as $a):
            $bc=$badgeColors[$a['badge_color']]??$badgeColors['blue'];
          ?>
          <div class="actu-item">
            <?php if($a['badge']): ?>
            <span class="actu-badge" style="background:<?= $bc['bg'] ?>;color:<?= $bc['text'] ?>"><?= htmlspecialchars($a['badge']) ?></span>
            <?php endif; ?>
            <div class="actu-title"><?= htmlspecialchars($a['titre']) ?></div>
            <div class="actu-desc"><?= htmlspecialchars(substr($a['description'],0,100)) ?>...</div>
          </div>
          <?php endforeach; ?>
          <?php if(empty($actualites)): ?>
          <div class="empty-state"><i class="fi fi-rr-newspaper"></i><p>Aucune actualité</p></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head">
      <h3 class="card-title"><i class="fi fi-rr-book-open-cover"></i> Derniers cours disponibles</h3>
      <a href="mes_cours.php" class="card-link">Voir tout <i class="fi fi-rr-arrow-right"></i></a>
    </div>
    <div class="card-body">
      <?php if(empty($cours_fichiers)): ?>
      <div class="empty-state"><i class="fi fi-rr-book-open-cover"></i><p>Aucun cours disponible</p></div>
      <?php else: ?>
      <div class="fichiers-grid">
        <?php
        $typeColors=['cours'=>['bg'=>'#eff6ff','text'=>'#1d4e89'],'td'=>['bg'=>'#f0fdf4','text'=>'#166534'],'tp'=>['bg'=>'#f5f3ff','text'=>'#5b21b6']];
        $fileIcons=['pdf'=>['ico'=>'fi-rr-file-pdf','bg'=>'#fef2f2','color'=>'#dc2626'],'doc'=>['ico'=>'fi-rr-file-word','bg'=>'#eff6ff','color'=>'#1d4e89'],'docx'=>['ico'=>'fi-rr-file-word','bg'=>'#eff6ff','color'=>'#1d4e89'],'ppt'=>['ico'=>'fi-rr-file-powerpoint','bg'=>'#fff7ed','color'=>'#ea580c'],'pptx'=>['ico'=>'fi-rr-file-powerpoint','bg'=>'#fff7ed','color'=>'#ea580c']];
        foreach($cours_fichiers as $cf):
          $ext=strtolower(pathinfo($cf['fichier'],PATHINFO_EXTENSION));
          $fi=$fileIcons[$ext]??['ico'=>'fi-rr-document','bg'=>'#f5f5f5','color'=>'#6b7280'];
          $tc=$typeColors[$cf['type_cours']]??$typeColors['cours'];
          $ens=$cf['ens_nom']?$cf['ens_nom'].' '.$cf['ens_prenom']:'';
        ?>
        <div class="fichier-card">
          <div class="fichier-ico" style="background:<?= $fi['bg'] ?>">
            <i class="fi <?= $fi['ico'] ?>" style="color:<?= $fi['color'] ?>"></i>
          </div>
          <span class="fichier-type" style="background:<?= $tc['bg'] ?>;color:<?= $tc['text'] ?>"><?= ucfirst($cf['type_cours']) ?></span>
          <div class="fichier-title"><?= htmlspecialchars($cf['titre']) ?></div>
          <?php if($ens): ?>
          <div class="fichier-ens"><i class="fi fi-rr-chalkboard-user" style="color:var(--gold)"></i><?= htmlspecialchars($ens) ?></div>
          <?php endif; ?>
          <a href="../uploads/cours/<?= $cf['fichier'] ?>" download class="fichier-dl">
            <i class="fi fi-rr-download"></i> Télécharger
          </a>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>