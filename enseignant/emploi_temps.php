<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['enseignant'])) { header('Location: login.php'); exit; }
require '../db.php';

$ens_id = $_SESSION['enseignant'];
$ens_nom = $_SESSION['enseignant_nom'];
$ens_spec = $_SESSION['enseignant_specialite'];

if(isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM emploi_temps WHERE id=? AND enseignant_id=?")->execute([$_GET['delete'],$ens_id]);
    header('Location: emploi_temps.php?niveau='.urlencode($_GET['niveau']??'')); exit;
}

// Niveaux où ce prof a des cours SEULEMENT
$niveaux_prof = $pdo->prepare("SELECT DISTINCT niveau FROM emploi_temps WHERE enseignant_id=? AND niveau IS NOT NULL ORDER BY niveau");
$niveaux_prof->execute([$ens_id]);
$niveaux_list = array_column($niveaux_prof->fetchAll(), 'niveau');

if(empty($niveaux_list)) {
    $niveauFiltre = '';
} else {
    $niveauFiltre = $_GET['niveau'] ?? $niveaux_list[0];
    if(!in_array($niveauFiltre, $niveaux_list)) $niveauFiltre = $niveaux_list[0];
}

// Cours de ce prof pour ce niveau
$emplois = [];
if($niveauFiltre) {
    $stmt = $pdo->prepare("SELECT * FROM emploi_temps WHERE enseignant_id=? AND niveau=? ORDER BY FIELD(jour,'Dimanche','Lundi','Mardi','Mercredi','Jeudi','Samedi'), heure_debut");
    $stmt->execute([$ens_id, $niveauFiltre]);
    $emplois = $stmt->fetchAll();
}

$jours = ['Dimanche','Lundi','Mardi','Mercredi','Jeudi','Samedi'];

$matColors = [
    'Arabe'=>'#9b59b6','Mathématiques'=>'#3498db','Français'=>'#e74c3c',
    'Anglais'=>'#f39c12','Sciences'=>'#27ae60','Physique'=>'#e67e22',
    'Histoire'=>'#1abc9c','Philosophie'=>'#8e44ad','Informatique'=>'#2980b9',
    'Islamique'=>'#16a085','Espagnol'=>'#c0392b','Allemand'=>'#7f8c8d','Italien'=>'#2ecc71',
];
function getC($m,$c){
    foreach($c as $k=>$v){if(stripos($m,$k)!==false)return $v;}
    $p=['#9b59b6','#3498db','#e74c3c','#f39c12','#27ae60','#e67e22','#1abc9c','#8e44ad'];
    return $p[abs(crc32($m))%count($p)];
}

$grid=[];
foreach($jours as $j) $grid[$j]=[];
foreach($emplois as $e) $grid[$e['jour']][]=$e;

$startH=8; $endH=18; $pxPerH=72;
$totalPx=($endH-$startH)*$pxPerH;
function t2m($t){[$h,$m]=explode(':',$t);return intval($h)*60+intval($m);}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Emploi du Temps — Espace Enseignant</title>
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

/* NAVBAR */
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
.ens-info{display:flex;align-items:center;gap:8px;padding:6px 12px;background:rgba(255,255,255,.04);border-radius:9px}
.ens-ava{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:.9rem;font-weight:700;color:white;flex-shrink:0}
.ens-nm{font-size:.8rem;font-weight:600;color:white;display:block}
.ens-rl{font-size:.62rem;color:rgba(255,255,255,.3);display:block;text-transform:uppercase;letter-spacing:.8px}
.btn-logout{width:38px;height:38px;background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.15);border-radius:9px;display:flex;align-items:center;justify-content:center;color:rgba(239,68,68,.7);text-decoration:none;transition:.2s}
.btn-logout:hover{background:rgba(239,68,68,.15);color:#ef4444}

/* PAGE */
.page{max-width:1200px;margin:0 auto;padding:28px 24px}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px}
.page-title{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:700;color:var(--dark)}
.page-sub{font-size:.82rem;color:var(--muted);margin-top:3px}

/* NIVEAU BAR */
.niveau-bar{display:flex;gap:6px;overflow-x:auto;margin-bottom:16px;padding:8px;background:var(--bg2);border-radius:var(--radius-sm)}
.nbtn{padding:5px 12px;border-radius:50px;border:1.5px solid var(--border);background:var(--white);font-size:.76rem;font-weight:500;cursor:pointer;white-space:nowrap;color:var(--muted);text-decoration:none;transition:.2s}
.nbtn:hover{border-color:var(--gold);color:var(--gold-dark)}
.nbtn.active{background:var(--dark);color:white;border-color:var(--dark)}

/* CALENDAR */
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

/* COURS */
.ccard{position:absolute;left:3px;right:3px;border-radius:9px;padding:7px 9px;overflow:hidden;transition:.18s;box-shadow:0 2px 8px rgba(0,0,0,.15);cursor:default}
.ccard:hover{transform:scale(1.03);box-shadow:0 5px 18px rgba(0,0,0,.22);z-index:20}
.ccard .cm{font-family:'Playfair Display',serif;font-size:.72rem;font-weight:700;color:white;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ccard .cn{font-size:.6rem;color:rgba(255,255,255,.85);margin-top:2px}
.ccard .ch{font-size:.58rem;color:rgba(255,255,255,.7);margin-top:2px;display:flex;align-items:center;gap:2px}
.ccard .cs{font-size:.58rem;color:rgba(255,255,255,.65);margin-top:1px;display:flex;align-items:center;gap:2px}

.empty-cal{text-align:center;padding:48px 20px;background:var(--white);border-radius:var(--radius);border:2px dashed var(--border)}
.empty-cal i{font-size:2.5rem;color:var(--border);display:block;margin-bottom:12px}
.empty-cal p{color:var(--muted);font-size:.87rem}

.no-cours{text-align:center;padding:60px 20px;background:var(--white);border-radius:var(--radius);border:2px dashed var(--border)}
.no-cours i{font-size:2.5rem;color:var(--border);display:block;margin-bottom:14px}
.no-cours p{color:var(--muted);font-size:.88rem}
</style>
</head>
<body>

<!-- NAVBAR -->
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
      <a href="emploi_temps.php" class="nav-link active"><i class="fi fi-rr-calendar"></i> Emploi du temps</a>
      <a href="eleves.php" class="nav-link"><i class="fi fi-rr-graduation-cap"></i> Mes élèves</a>
      <a href="mes_cours.php" class="nav-link"><i class="fi fi-rr-book-open-cover"></i> Mes cours</a>
      <a href="ajouter_cours.php" class="nav-link"><i class="fi fi-rr-plus"></i> Ajouter</a>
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
      <h1 class="page-title">Mon Emploi du Temps</h1>
      <p class="page-sub">
        <i class="fi fi-rr-calendar" style="color:var(--gold);margin-right:4px"></i>
        <?= $niveauFiltre ? htmlspecialchars($niveauFiltre).' — Vue semaine complète' : 'Aucun cours assigné' ?>
      </p>
    </div>
  </div>

  <?php if(empty($niveaux_list)): ?>
  <div class="no-cours">
    <i class="fi fi-rr-calendar"></i>
    <p>Aucun cours n'a été assigné pour le moment</p>
    <p style="margin-top:6px;font-size:.78rem">Contactez l'administrateur pour plus d'informations</p>
  </div>

  <?php else: ?>

  <!-- NIVEAU BAR -->
  <div class="niveau-bar">
    <?php foreach($niveaux_list as $n): ?>
    <a href="?niveau=<?= urlencode($n) ?>" class="nbtn <?= $niveauFiltre===$n?'active':'' ?>"><?= htmlspecialchars($n) ?></a>
    <?php endforeach; ?>
  </div>

  <?php if(!empty($emplois)): ?>
  <div class="cal-wrapper">
    <div class="cal-table">
      <div class="jours-wrap">
        <?php foreach($jours as $jour):
          $coursJour = $grid[$jour];
          $isEmpty = empty($coursJour);
        ?>
        <div class="jour-col <?= $isEmpty?'vide':'' ?>">
          <div class="jour-col-head">
            <div class="jour-col-name"><?= $jour ?></div>
            <div class="jour-col-count"><?= count($coursJour) ?> cours</div>
          </div>
          <div class="jour-col-body">
            <?php foreach($coursJour as $cours):
              $dm=t2m(substr($cours['heure_debut'],0,5));
              $fm=t2m(substr($cours['heure_fin'],0,5));
              $top=(($dm-$startH*60)/60)*$pxPerH;
              $ht=(($fm-$dm)/60)*$pxPerH-4;
              if($top<0||$top>=$totalPx) continue;
              $color=getC($cours['matiere'],$matColors);
            ?>
            <div class="ccard" style="top:<?= $top ?>px;height:<?= max($ht,26) ?>px;background:<?= $color ?>">
              <div class="cm"><?= htmlspecialchars($cours['matiere']) ?></div>
              <div class="cn"><i class="fi fi-rr-book-open-cover" style="font-size:.55rem;margin-right:2px"></i><?= htmlspecialchars($cours['niveau']) ?></div>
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
    <p>Aucun cours pour <strong><?= htmlspecialchars($niveauFiltre) ?></strong></p>
  </div>
  <?php endif; ?>

  <?php endif; ?>

</div>
</body>
</html>