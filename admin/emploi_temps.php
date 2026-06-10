<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../db.php';

if($_SERVER['REQUEST_METHOD']==='POST' && $_POST['action']==='ajouter') {
    $pdo->prepare("INSERT INTO emploi_temps (niveau,jour,heure_debut,heure_fin,matiere,enseignant_id,salle) VALUES (?,?,?,?,?,?,?)")->execute([$_POST['niveau'],$_POST['jour'],$_POST['heure_debut'],$_POST['heure_fin'],$_POST['matiere'],$_POST['enseignant_id']?:null,$_POST['salle']]);
    header('Location: emploi_temps.php?niveau='.urlencode($_POST['niveau']).'&success=1'); exit;
}
if($_SERVER['REQUEST_METHOD']==='POST' && $_POST['action']==='add_salle') {
    if(!isset($_SESSION['salles_custom'])) $_SESSION['salles_custom']=[];
    $ns=trim($_POST['new_salle']);
    if($ns && !in_array($ns,$_SESSION['salles_custom'])) $_SESSION['salles_custom'][]=$ns;
    header('Location: emploi_temps.php?niveau='.urlencode($_POST['niveau'])); exit;
}
if(isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM emploi_temps WHERE id=?")->execute([$_GET['delete']]);
    header('Location: emploi_temps.php?niveau='.urlencode($_GET['niveau']??'')); exit;
}

$niveauFiltre = $_GET['niveau'] ?? '1ère AM';

$emplois = $pdo->prepare("SELECT e.*, ens.nom as ens_nom, ens.prenom as ens_prenom FROM emploi_temps e LEFT JOIN enseignants ens ON e.enseignant_id=ens.id WHERE e.niveau=? ORDER BY FIELD(jour,'Dimanche','Lundi','Mardi','Mercredi','Jeudi','Samedi'), heure_debut");
$emplois->execute([$niveauFiltre]);
$emplois = $emplois->fetchAll();

$enseignants = $pdo->query("SELECT * FROM enseignants WHERE statut='actif' ORDER BY nom")->fetchAll();
$jours = ['Dimanche','Lundi','Mardi','Mercredi','Jeudi','Samedi'];
$sallesBase = ['Salle 1','Salle 2','Salle 3','Salle 4'];
$sallesCustom = $_SESSION['salles_custom'] ?? [];
$salles = array_merge($sallesBase,$sallesCustom);

$niveaux = [
    'primaire' => ['1ère Année Primaire','2ème Année Primaire','3ème Année Primaire','4ème Année Primaire','5ème Année Primaire'],
    'moyen' => ['1ère AM','2ème AM','3ème AM','4ème AM'],
    'lycee' => ['1ère AS','2ème AS','Terminale'],
    'anglais' => ['Anglais A1','Anglais A2','Anglais B1','Anglais B2','Anglais C1'],
    'francais' => ['Français A1','Français A2','Français B1','Français B2','Français C1'],
    'espagnol' => ['Espagnol A1','Espagnol A2','Espagnol B1','Espagnol B2'],
    'allemand' => ['Allemand A1','Allemand A2','Allemand B1'],
    'italien' => ['Italien A1','Italien A2','Italien B1'],
    'formation' => ['Formation Informatique','Formation Comptabilité','Formation Marketing','Formation Anglais Professionnel','Formation Communication','Formation Gestion'],
];

$matColors = [
    'Arabe'=>'#9b59b6','Mathématiques'=>'#3498db','Français'=>'#e74c3c',
    'Anglais'=>'#f39c12','Sciences'=>'#27ae60','Physique'=>'#e67e22',
    'Histoire'=>'#1abc9c','Philosophie'=>'#8e44ad','Informatique'=>'#2980b9',
    'Islamique'=>'#16a085','Espagnol'=>'#c0392b','Allemand'=>'#7f8c8d','Italien'=>'#2ecc71',
];
function getMatColor($m,$c){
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

$currentGroup = 'moyen';
foreach($niveaux as $key=>$list) {
    if(in_array($niveauFiltre, $list)) { $currentGroup = $key; break; }
}

$en_attente = $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut='en_attente'")->fetchColumn();
$contacts_nonlus = $pdo->query("SELECT COUNT(*) FROM contacts WHERE lu=0")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Emploi du Temps — A&C Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style>
<?php include 'shared.css.php'; ?>

.niveau-groups{display:flex;gap:6px;overflow-x:auto;margin-bottom:10px;padding-bottom:4px}
.ng-btn{padding:6px 14px;border-radius:50px;border:1.5px solid var(--border);background:var(--white);font-size:.76rem;font-weight:600;cursor:pointer;white-space:nowrap;color:var(--muted);text-decoration:none;transition:.2s;display:flex;align-items:center;gap:6px}
.ng-btn:hover{border-color:var(--gold);color:var(--gold-dark)}
.ng-btn.active{background:var(--dark);color:white;border-color:var(--dark)}

.niveau-bar{display:flex;gap:6px;overflow-x:auto;margin-bottom:20px;padding:8px;background:var(--bg2);border-radius:var(--radius-sm)}
.nbtn{padding:5px 12px;border-radius:50px;border:1.5px solid var(--border);background:var(--white);font-size:.76rem;font-weight:500;cursor:pointer;white-space:nowrap;color:var(--muted);text-decoration:none;transition:.2s}
.nbtn:hover{border-color:var(--gold);color:var(--gold-dark)}
.nbtn.active{background:var(--dark);color:white;border-color:var(--dark)}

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
.ccard .ce{font-size:.6rem;color:rgba(255,255,255,.85);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ccard .ch{font-size:.58rem;color:rgba(255,255,255,.7);margin-top:2px;display:flex;align-items:center;gap:2px}
.ccard .cs{font-size:.58rem;color:rgba(255,255,255,.65);margin-top:1px;display:flex;align-items:center;gap:2px}
.ccard .cdel{position:absolute;top:3px;right:3px;background:rgba(0,0,0,.25);color:white;border:none;border-radius:50%;width:14px;height:14px;font-size:.48rem;cursor:pointer;display:none;align-items:center;justify-content:center;text-decoration:none}
.ccard:hover .cdel{display:flex}

.empty-cal{text-align:center;padding:48px;background:var(--white);border-radius:var(--radius);border:2px dashed var(--border)}
.empty-cal i{font-size:2.5rem;color:var(--border);display:block;margin-bottom:12px}
.empty-cal p{color:var(--muted);font-size:.87rem}
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="page-content">

  <div class="page-header">
    <div>
      <h1 class="page-title">Emploi du Temps</h1>
      <p class="page-sub">
        <i class="fi fi-rr-calendar" style="color:var(--gold);margin-right:4px"></i>
        <?= htmlspecialchars($niveauFiltre) ?> — Vue semaine complète
      </p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <button class="btn btn-outline" onclick="document.getElementById('mSalle').classList.add('open')">
        <i class="fi fi-rr-building"></i> + Salle
      </button>
      <button class="btn btn-primary" onclick="document.getElementById('mCours').classList.add('open')">
        <i class="fi fi-rr-plus"></i> Ajouter un cours
      </button>
    </div>
  </div>

  <?php if(isset($_GET['success'])): ?>
  <div class="alert-success"><i class="fi fi-rr-check-circle"></i> Cours ajouté avec succès !</div>
  <?php endif; ?>

  <!-- NIVEAU GROUPS -->
  <div class="niveau-groups">
    <?php
    $groups=[
      'primaire'=>['label'=>'Primaire','icon'=>'fi-rr-backpack'],
      'moyen'=>['label'=>'Moyen','icon'=>'fi-rr-book-open-cover'],
      'lycee'=>['label'=>'Lycée','icon'=>'fi-rr-graduation-cap'],
      'anglais'=>['label'=>'Anglais','icon'=>'fi-rr-language'],
      'francais'=>['label'=>'Français','icon'=>'fi-rr-language'],
      'espagnol'=>['label'=>'Espagnol','icon'=>'fi-rr-language'],
      'allemand'=>['label'=>'Allemand','icon'=>'fi-rr-language'],
      'italien'=>['label'=>'Italien','icon'=>'fi-rr-language'],
      'formation'=>['label'=>'Formation','icon'=>'fi-rr-briefcase'],
    ];
    foreach($groups as $key=>$g):
      $isActive = in_array($niveauFiltre, $niveaux[$key]);
    ?>
    <a href="?niveau=<?= urlencode($niveaux[$key][0]) ?>" class="ng-btn <?= $isActive?'active':'' ?>">
      <i class="fi <?= $g['icon'] ?>"></i><?= $g['label'] ?>
    </a>
    <?php endforeach; ?>
  </div>

  <!-- NIVEAU BAR -->
  <div class="niveau-bar">
    <?php foreach($niveaux[$currentGroup] as $n): ?>
    <a href="?niveau=<?= urlencode($n) ?>" class="nbtn <?= $niveauFiltre===$n?'active':'' ?>"><?= $n ?></a>
    <?php endforeach; ?>
  </div>

  <?php if(!empty($emplois)): ?>
  <div class="cal-wrapper">
    <div class="cal-table">

      <!-- JOURS -->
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
              $color=getMatColor($cours['matiere'],$matColors);
              $ens=$cours['ens_nom']?$cours['ens_nom'].' '.$cours['ens_prenom']:'';
            ?>
            <div class="ccard" style="top:<?= $top ?>px;height:<?= max($ht,26) ?>px;background:<?= $color ?>">
              <div class="cm"><?= htmlspecialchars($cours['matiere']) ?></div>
              <?php if($ens): ?><div class="ce"><?= htmlspecialchars($ens) ?></div><?php endif; ?>
              <div class="ch"><i class="fi fi-rr-clock" style="font-size:.55rem"></i><?= substr($cours['heure_debut'],0,5) ?>–<?= substr($cours['heure_fin'],0,5) ?></div>
              <?php if($cours['salle']): ?><div class="cs"><i class="fi fi-rr-building" style="font-size:.55rem"></i><?= htmlspecialchars($cours['salle']) ?></div><?php endif; ?>
              <a href="?delete=<?= $cours['id'] ?>&niveau=<?= urlencode($niveauFiltre) ?>" class="cdel" onclick="return confirm('Supprimer ?')">
                <i class="fi fi-rr-cross"></i>
              </a>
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
    <p style="margin-top:6px;font-size:.78rem">Cliquez sur "+ Ajouter un cours" pour commencer</p>
  </div>
  <?php endif; ?>

</div>

<!-- MODAL COURS -->
<div class="modal" id="mCours">
  <div class="modal-card">
    <div class="modal-header">
      <h3 class="modal-title">
        <i class="fi fi-rr-calendar-plus" style="color:var(--gold);margin-right:8px"></i>
        Ajouter un cours
      </h3>
      <button class="modal-close" onclick="document.getElementById('mCours').classList.remove('open')">
        <i class="fi fi-rr-cross"></i>
      </button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="ajouter"/>
      <div class="form-row">
        <div class="form-field">
          <label><i class="fi fi-rr-book-open-cover"></i> Niveau *</label>
          <select name="niveau" required>
            <optgroup label="─ Primaire ─"><?php foreach($niveaux['primaire'] as $n): ?><option <?= $niveauFiltre===$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?></optgroup>
            <optgroup label="─ Moyen ─"><?php foreach($niveaux['moyen'] as $n): ?><option <?= $niveauFiltre===$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?></optgroup>
            <optgroup label="─ Lycée ─"><?php foreach($niveaux['lycee'] as $n): ?><option <?= $niveauFiltre===$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?></optgroup>
            <optgroup label="─ Anglais ─"><?php foreach($niveaux['anglais'] as $n): ?><option <?= $niveauFiltre===$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?></optgroup>
            <optgroup label="─ Français ─"><?php foreach($niveaux['francais'] as $n): ?><option <?= $niveauFiltre===$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?></optgroup>
            <optgroup label="─ Espagnol ─"><?php foreach($niveaux['espagnol'] as $n): ?><option <?= $niveauFiltre===$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?></optgroup>
            <optgroup label="─ Allemand ─"><?php foreach($niveaux['allemand'] as $n): ?><option <?= $niveauFiltre===$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?></optgroup>
            <optgroup label="─ Italien ─"><?php foreach($niveaux['italien'] as $n): ?><option <?= $niveauFiltre===$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?></optgroup>
            <optgroup label="─ Formation ─"><?php foreach($niveaux['formation'] as $n): ?><option <?= $niveauFiltre===$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?></optgroup>
          </select>
        </div>
        <div class="form-field">
          <label><i class="fi fi-rr-calendar-day"></i> Jour *</label>
          <select name="jour" required>
            <?php foreach($jours as $j): ?><option><?= $j ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-field">
          <label><i class="fi fi-rr-list"></i> Matière *</label>
          <input type="text" name="matiere" required placeholder="Ex: Mathématiques"/>
        </div>
        <div class="form-field">
          <label><i class="fi fi-rr-building"></i> Salle *</label>
          <select name="salle" required>
            <?php foreach($salles as $s): ?><option><?= htmlspecialchars($s) ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-field">
          <label><i class="fi fi-rr-clock"></i> Heure début *</label>
          <input type="time" name="heure_debut" required value="08:00"/>
        </div>
        <div class="form-field">
          <label><i class="fi fi-rr-clock"></i> Heure fin *</label>
          <input type="time" name="heure_fin" required value="09:30"/>
        </div>
      </div>
      <div class="form-field">
        <label><i class="fi fi-rr-chalkboard-user"></i> Enseignant</label>
        <select name="enseignant_id">
          <option value="">— Choisir —</option>
          <?php foreach($enseignants as $e): ?>
          <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nom'].' '.$e['prenom']) ?> — <?= htmlspecialchars($e['specialite']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('mCours').classList.remove('open')"><i class="fi fi-rr-cross"></i> Annuler</button>
        <button type="submit" class="btn btn-primary"><i class="fi fi-rr-check"></i> Enregistrer</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL SALLE -->
<div class="modal" id="mSalle">
  <div class="modal-card">
    <div class="modal-header">
      <h3 class="modal-title"><i class="fi fi-rr-building" style="color:var(--gold);margin-right:8px"></i>Ajouter une salle</h3>
      <button class="modal-close" onclick="document.getElementById('mSalle').classList.remove('open')"><i class="fi fi-rr-cross"></i></button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="add_salle"/>
      <input type="hidden" name="niveau" value="<?= htmlspecialchars($niveauFiltre) ?>"/>
      <div class="form-field">
        <label><i class="fi fi-rr-building"></i> Nom de la salle *</label>
        <input type="text" name="new_salle" required placeholder="Ex: Salle 5, Labo Info..."/>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('mSalle').classList.remove('open')"><i class="fi fi-rr-cross"></i> Annuler</button>
        <button type="submit" class="btn btn-primary"><i class="fi fi-rr-check"></i> Ajouter</button>
      </div>
    </form>
  </div>
</div>

<script>
document.querySelectorAll('.modal').forEach(m=>{
  m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open')});
});
</script>
</body>
</html>