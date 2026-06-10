<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['etudiant'])) { header('Location: login.php'); exit; }
require '../db.php';

$etu_id = $_SESSION['etudiant'];
$etu_nom = $_SESSION['etudiant_nom'];
$etu_niveau = $_SESSION['etudiant_niveau'];

$emplois = $pdo->prepare("SELECT e.*, ens.nom as ens_nom, ens.prenom as ens_prenom FROM emploi_temps e LEFT JOIN enseignants ens ON e.enseignant_id=ens.id WHERE e.niveau=? ORDER BY FIELD(jour,'Dimanche','Lundi','Mardi','Mercredi','Jeudi','Samedi'), heure_debut");
$emplois->execute([$etu_niveau]);
$emplois = $emplois->fetchAll();

$jours = ['Dimanche','Lundi','Mardi','Mercredi','Jeudi','Samedi'];
$grid=[];
foreach($jours as $j) $grid[$j]=[];
foreach($emplois as $e) $grid[$e['jour']][]=$e;

$matColors=['Arabe'=>'#9b59b6','Mathématiques'=>'#3498db','Français'=>'#e74c3c','Anglais'=>'#f39c12','Sciences'=>'#27ae60','Physique'=>'#e67e22','Histoire'=>'#1abc9c','Philosophie'=>'#8e44ad','Informatique'=>'#2980b9'];
function getC($m,$c){foreach($c as $k=>$v){if(stripos($m,$k)!==false)return $v;}$p=['#9b59b6','#3498db','#e74c3c','#f39c12','#27ae60'];return $p[abs(crc32($m))%count($p)];}

$startH=8; $endH=18; $pxPerH=72;
$totalPx=($endH-$startH)*$pxPerH;
function t2m($t){[$h,$m]=explode(':',$t);return intval($h)*60+intval($m);}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Emploi du Temps — Espace Étudiant</title>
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
.cal-wrapper{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:auto}
.cal-table{display:flex;min-width:600px}
.jours-wrap{flex:1;display:flex;overflow-x:auto}
.jour-col{flex:1;min-width:140px;border-right:1px solid var(--border)}
.jour-col:last-child{border-right:none}
.jour-col-head{height:56px;border-bottom:2px solid var(--border);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;background:var(--bg2);padding:0 8px}
.jour-col-name{font-family:'Playfair Display',serif;font-size:.82rem;font-weight:700;color:var(--dark)}
.jour-col-count{font-size:.65rem;color:var(--muted);background:var(--bg);border-radius:50px;padding:1px 8px}
.jour-col-body{position:relative;height:<?= $totalPx ?>px;background:white}
.jour-col-body::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(to bottom,transparent,transparent <?= $pxPerH-1 ?>px,var(--border) <?= $pxPerH-1 ?>px,var(--border) <?= $pxPerH ?>px);pointer-events:none;opacity:.25}
.jour-col.vide .jour-col-body{background:repeating-linear-gradient(45deg,var(--bg),var(--bg) 8px,var(--bg2) 8px,var(--bg2) 16px)}
.ccard{position:absolute;left:3px;right:3px;border-radius:9px;padding:7px 9px;overflow:hidden;transition:.18s;box-shadow:0 2px 8px rgba(0,0,0,.15);cursor:default}
.ccard:hover{transform:scale(1.03);box-shadow:0 5px 18px rgba(0,0,0,.22);z-index:20}
.ccard .cm{font-family:'Playfair Display',serif;font-size:.72rem;font-weight:700;color:white;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ccard .ce{font-size:.6rem;color:rgba(255,255,255,.85);margin-top:2px}
.ccard .ch{font-size:.58rem;color:rgba(255,255,255,.7);margin-top:2px;display:flex;align-items:center;gap:2px}
.ccard .cs{font-size:.58rem;color:rgba(255,255,255,.65);margin-top:1px;display:flex;align-items:center;gap:2px}
.empty-cal{text-align:center;padding:48px;background:var(--white);border-radius:var(--radius);border:2px dashed var(--border)}
.empty-cal i{font-size:2.5rem;color:var(--border);display:block;margin-bottom:12px}
.empty-cal p{color:var(--muted);font-size:.87rem}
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
      <a href="emploi_temps.php" class="nav-link active"><i class="fi fi-rr-calendar"></i> Mon emploi du temps</a>
      <a href="mes_cours.php" class="nav-link"><i class="fi fi-rr-book-open-cover"></i> Mes cours</a>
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
      <h1 class="page-title">Mon Emploi du Temps</h1>
      <p class="page-sub"><i class="fi fi-rr-graduation-cap" style="color:var(--gold);margin-right:4px"></i><?= htmlspecialchars($etu_niveau) ?></p>
    </div>
  </div>
  <?php if(!empty($emplois)): ?>
  <div class="cal-wrapper">
    <div class="cal-table">
      <div class="jours-wrap">
        <?php foreach($jours as $jour):
          $coursJour=$grid[$jour];$isEmpty=empty($coursJour);
        ?>
        <div class="jour-col <?= $isEmpty?'vide':'' ?>">
          <div class="jour-col-head">
            <div class="jour-col-name"><?= $jour ?></div>
            <div class="jour-col-count"><?= count($coursJour) ?> cours</div>
          </div>
          <div class="jour-col-body">
            <?php foreach($coursJour as $cours):
              $dm=t2m(substr($cours['heure_debut'],0,5));$fm=t2m(substr($cours['heure_fin'],0,5));
              $top=(($dm-$startH*60)/60)*$pxPerH;$ht=(($fm-$dm)/60)*$pxPerH-4;
              if($top<0||$top>=$totalPx) continue;
              $color=getC($cours['matiere'],$matColors);
              $ens=$cours['ens_nom']?$cours['ens_nom'].' '.$cours['ens_prenom']:'';
            ?>
            <div class="ccard" style="top:<?= $top ?>px;height:<?= max($ht,26) ?>px;background:<?= $color ?>">
              <div class="cm"><?= htmlspecialchars($cours['matiere']) ?></div>
              <?php if($ens): ?><div class="ce"><i class="fi fi-rr-chalkboard-user" style="font-size:.55rem;margin-right:2px"></i><?= htmlspecialchars($ens) ?></div><?php endif; ?>
              <div class="ch"><i class="fi fi-rr-clock" style="font-size:.55rem"></i><?= substr($cours['heure_debut'],0,5) ?>–<?= substr($cours['heure_fin'],0,5) ?></div>
              <?php if($cours['salle']): ?><div class="cs"><i class="fi fi-rr-building" style="font-size:.55rem"></i><?= htmlspecialchars($cours['salle']) ?></div><?php endif; ?>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php else: ?>
  <div class="empty-cal">
    <i class="fi fi-rr-calendar"></i>
    <p>Aucun cours pour le niveau <strong><?= htmlspecialchars($etu_niveau) ?></strong></p>
  </div>
  <?php endif; ?>
</div>
</body>
</html>