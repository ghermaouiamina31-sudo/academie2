<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['enseignant'])) { header('Location: login.php'); exit; }
require '../db.php';

$ens_id = $_SESSION['enseignant'];
$ens_nom = $_SESSION['enseignant_nom'];
$ens_spec = $_SESSION['enseignant_specialite'];

if($_SERVER['REQUEST_METHOD']==='POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $niveau = $_POST['niveau'];
    $type_cours = $_POST['type_cours'];
    $fichier_name = '';

    if(isset($_FILES['fichier']) && $_FILES['fichier']['error']==0) {
        $upload_dir = '../uploads/cours/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $ext = pathinfo($_FILES['fichier']['name'], PATHINFO_EXTENSION);
        $allowed = ['pdf','doc','docx','ppt','pptx','xls','xlsx','jpg','jpeg','png','zip'];
        if(in_array(strtolower($ext), $allowed)) {
            $fichier_name = uniqid().'_'.time().'.'.$ext;
            move_uploaded_file($_FILES['fichier']['tmp_name'], $upload_dir.$fichier_name);
            $pdo->prepare("INSERT INTO cours_fichiers (enseignant_id,titre,description,fichier,type_cours,niveau) VALUES (?,?,?,?,?,?)")->execute([$ens_id,$titre,$description,$fichier_name,$type_cours,$niveau]);
            header('Location: mes_cours.php?success=1'); exit;
        } else {
            $error = "Format de fichier non autorisé !";
        }
    } else {
        $error = "Veuillez sélectionner un fichier !";
    }
}

$type = $_GET['type'] ?? 'cours';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Ajouter un cours — Espace Enseignant</title>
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
.ens-info{display:flex;align-items:center;gap:8px;padding:6px 12px;background:rgba(255,255,255,.04);border-radius:9px}
.ens-ava{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:.9rem;font-weight:700;color:white;flex-shrink:0}
.ens-nm{font-size:.8rem;font-weight:600;color:white;display:block}
.ens-rl{font-size:.62rem;color:rgba(255,255,255,.3);display:block;text-transform:uppercase;letter-spacing:.8px}
.btn-logout{width:38px;height:38px;background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.15);border-radius:9px;display:flex;align-items:center;justify-content:center;color:rgba(239,68,68,.7);text-decoration:none;transition:.2s}
.btn-logout:hover{background:rgba(239,68,68,.15);color:#ef4444}

/* PAGE */
.page{max-width:800px;margin:0 auto;padding:28px 24px}
.page-header{margin-bottom:24px}
.page-title{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:700;color:var(--dark)}
.page-sub{font-size:.82rem;color:var(--muted);margin-top:3px}
.btn-secondary{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-sm);color:var(--muted);text-decoration:none;font-size:.83rem;font-weight:500;transition:.2s;margin-bottom:20px}
.btn-secondary:hover{border-color:var(--gold);color:var(--gold-dark)}

/* TYPE TABS */
.type-tabs{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:24px}
.type-tab{padding:16px 10px;border:2px solid var(--border);border-radius:var(--radius);text-align:center;cursor:pointer;transition:.2s;text-decoration:none;display:flex;flex-direction:column;align-items:center;gap:8px}
.type-tab:hover{border-color:var(--gold);transform:translateY(-2px)}
.type-tab.active{border-color:var(--gold);background:linear-gradient(135deg,rgba(200,169,110,.12),rgba(200,169,110,.04));box-shadow:0 4px 12px rgba(200,169,110,.15)}
.type-tab i{font-size:1.6rem}
.type-tab.t-cours i{color:#3b82f6}
.type-tab.t-td i{color:#22c55e}
.type-tab.t-tp i{color:#8b5cf6}
.type-tab .tt{font-family:'Playfair Display',serif;font-size:.92rem;font-weight:700;color:var(--dark)}
.type-tab .ts{font-size:.72rem;color:var(--muted)}

/* CARD */
.card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden}
.card-head{padding:18px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px}
.card-head-ico{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.card-title{font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:700;color:var(--dark)}
.card-body{padding:24px}

/* FORM */
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.form-field{display:flex;flex-direction:column;gap:6px;margin-bottom:14px}
.form-field label{font-size:.71rem;font-weight:600;text-transform:uppercase;letter-spacing:.7px;color:var(--dark);display:flex;align-items:center;gap:6px}
.form-field label i{color:var(--gold);font-size:.8rem}
.form-field input,.form-field select,.form-field textarea{padding:10px 13px;border:1.5px solid var(--border);border-radius:var(--radius-sm);font-family:'Inter',sans-serif;font-size:.87rem;color:var(--text);background:#faf8f4;outline:none;transition:.2s}
.form-field input:focus,.form-field select:focus,.form-field textarea:focus{border-color:var(--gold);background:white;box-shadow:0 0 0 3px rgba(200,169,110,.1)}
.form-field textarea{resize:vertical;min-height:80px}
.req{color:#ef4444}

/* FILE DROP */
.file-drop{border:2px dashed var(--border);border-radius:var(--radius);padding:36px;text-align:center;cursor:pointer;transition:.2s;position:relative;background:#faf8f4}
.file-drop:hover{border-color:var(--gold);background:rgba(200,169,110,.04)}
.file-drop.drag{border-color:var(--gold);background:rgba(200,169,110,.08)}
.file-drop-ico{width:56px;height:56px;border-radius:14px;background:var(--bg2);display:flex;align-items:center;justify-content:center;margin:0 auto 14px}
.file-drop-ico i{font-size:1.5rem;color:var(--gold)}
.file-drop h3{font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;color:var(--dark);margin-bottom:6px}
.file-drop p{font-size:.78rem;color:var(--muted)}
.file-drop input{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%}
.file-selected{display:none;align-items:center;gap:12px;padding:14px 16px;background:var(--bg);border-radius:var(--radius-sm);margin-top:12px;border:1px solid var(--border)}
.file-selected-ico{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.file-selected-ico i{font-size:1.2rem}
.file-selected .fn{font-size:.83rem;font-weight:600;color:var(--dark);flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.file-selected .fs{font-size:.72rem;color:var(--muted)}
.formats{display:flex;gap:6px;flex-wrap:wrap;margin-top:12px;justify-content:center}
.fmt{padding:3px 10px;border-radius:50px;font-size:.67rem;font-weight:600;background:var(--bg2);color:var(--muted)}

/* ERROR */
.error-box{background:#fef2f2;border:1px solid #fecaca;border-radius:var(--radius-sm);padding:12px 16px;margin-bottom:16px;display:flex;align-items:center;gap:8px;font-size:.83rem;color:#dc2626}

/* BTN */
.btn-submit{width:100%;padding:14px;background:var(--dark);color:white;border:none;border-radius:var(--radius-sm);font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;cursor:pointer;transition:.2s;display:flex;align-items:center;justify-content:center;gap:8px;margin-top:8px}
.btn-submit:hover{transform:translateY(-1px);box-shadow:0 6px 16px rgba(26,18,8,.2)}

@media(max-width:600px){.form-row{grid-template-columns:1fr}.type-tabs{grid-template-columns:1fr}}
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
      <a href="emploi_temps.php" class="nav-link"><i class="fi fi-rr-calendar"></i> Emploi du temps</a>
      <a href="eleves.php" class="nav-link"><i class="fi fi-rr-graduation-cap"></i> Mes élèves</a>
      <a href="mes_cours.php" class="nav-link"><i class="fi fi-rr-book-open-cover"></i> Mes cours</a>
      <a href="ajouter_cours.php" class="nav-link active"><i class="fi fi-rr-plus"></i> Ajouter</a>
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
  <a href="mes_cours.php" class="btn-secondary">
    <i class="fi fi-rr-arrow-left"></i> Mes cours
  </a>

  <div class="page-header">
    <h1 class="page-title">Ajouter un document</h1>
    <p class="page-sub">Partagez vos cours, TD et TP avec vos élèves</p>
  </div>

  <!-- TYPE TABS -->
  <div class="type-tabs">
    <a href="?type=cours" class="type-tab t-cours <?= $type==='cours'?'active':'' ?>">
      <i class="fi fi-rr-book-open-cover"></i>
      <div class="tt">Cours</div>
      <div class="ts">Document de cours</div>
    </a>
    <a href="?type=td" class="type-tab t-td <?= $type==='td'?'active':'' ?>">
      <i class="fi fi-rr-pencil"></i>
      <div class="tt">TD</div>
      <div class="ts">Travaux dirigés</div>
    </a>
    <a href="?type=tp" class="type-tab t-tp <?= $type==='tp'?'active':'' ?>">
      <i class="fi fi-rr-flask"></i>
      <div class="tt">TP</div>
      <div class="ts">Travaux pratiques</div>
    </a>
  </div>

  <?php if(isset($error)): ?>
  <div class="error-box"><i class="fi fi-rr-exclamation"></i><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php
  $tabColors=['cours'=>['bg'=>'#eff6ff','ico_bg'=>'#dbeafe','ico_color'=>'#1d4e89','icon'=>'fi-rr-book-open-cover'],
              'td'=>['bg'=>'#f0fdf4','ico_bg'=>'#dcfce7','ico_color'=>'#166534','icon'=>'fi-rr-pencil'],
              'tp'=>['bg'=>'#f5f3ff','ico_bg'=>'#ede9fe','ico_color'=>'#5b21b6','icon'=>'fi-rr-flask']];
  $tc = $tabColors[$type] ?? $tabColors['cours'];
  ?>

  <div class="card">
    <div class="card-head">
      <div class="card-head-ico" style="background:<?= $tc['ico_bg'] ?>">
        <i class="fi <?= $tc['icon'] ?>" style="color:<?= $tc['ico_color'] ?>"></i>
      </div>
      <div class="card-title">
        Nouveau <?= strtoupper($type) ?>
      </div>
    </div>
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="type_cours" value="<?= htmlspecialchars($type) ?>"/>

        <div class="form-row">
          <div class="form-field">
            <label><i class="fi fi-rr-text"></i> Titre <span class="req">*</span></label>
            <input type="text" name="titre" required placeholder="Ex: Chapitre 1 — Introduction"/>
          </div>
          <div class="form-field">
            <label><i class="fi fi-rr-book-open-cover"></i> Niveau <span class="req">*</span></label>
            <select name="niveau" required>
              <optgroup label="Primaire">
                <option>1ère Année Primaire</option>
                <option>2ème Année Primaire</option>
                <option>3ème Année Primaire</option>
                <option>4ème Année Primaire</option>
                <option>5ème Année Primaire</option>
              </optgroup>
              <optgroup label="Moyen">
                <option>1ère AM</option>
                <option>2ème AM</option>
                <option>3ème AM</option>
                <option>4ème AM</option>
              </optgroup>
              <optgroup label="Lycée">
                <option>1ère AS</option>
                <option>2ème AS</option>
                <option>Terminale</option>
              </optgroup>
              <optgroup label="Anglais">
                <option>Anglais A1</option>
                <option>Anglais A2</option>
                <option>Anglais B1</option>
                <option>Anglais B2</option>
                <option>Anglais C1</option>
              </optgroup>
              <optgroup label="Français">
                <option>Français A1</option>
                <option>Français A2</option>
                <option>Français B1</option>
                <option>Français B2</option>
                <option>Français C1</option>
              </optgroup>
              <optgroup label="Espagnol">
                <option>Espagnol A1</option>
                <option>Espagnol A2</option>
                <option>Espagnol B1</option>
                <option>Espagnol B2</option>
              </optgroup>
              <optgroup label="Allemand">
                <option>Allemand A1</option>
                <option>Allemand A2</option>
                <option>Allemand B1</option>
              </optgroup>
              <optgroup label="Italien">
                <option>Italien A1</option>
                <option>Italien A2</option>
                <option>Italien B1</option>
              </optgroup>
              <optgroup label="Formation Professionnelle">
                <option>Formation Informatique</option>
                <option>Formation Comptabilité</option>
                <option>Formation Marketing</option>
                <option>Formation Anglais Professionnel</option>
                <option>Formation Communication</option>
                <option>Formation Gestion</option>
              </optgroup>
            </select>
          </div>
        </div>

        <div class="form-field">
          <label><i class="fi fi-rr-comment"></i> Description</label>
          <textarea name="description" placeholder="Description du cours, objectifs pédagogiques..."></textarea>
        </div>

        <!-- FILE DROP -->
        <div class="form-field">
          <label><i class="fi fi-rr-paperclip"></i> Fichier <span class="req">*</span></label>
          <div class="file-drop" id="fileDrop">
            <input type="file" name="fichier" id="fileInput" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.zip" onchange="showFile(this)"/>
            <div class="file-drop-ico">
              <i class="fi fi-rr-cloud-upload"></i>
            </div>
            <h3>Glissez votre fichier ici</h3>
            <p>ou cliquez pour sélectionner un fichier</p>
          </div>
          <div class="file-selected" id="fileSelected">
            <div class="file-selected-ico" id="fileIcoWrap" style="background:#fef2f2">
              <i class="fi fi-rr-document" id="fileIcon" style="color:#dc2626"></i>
            </div>
            <div>
              <div class="fn" id="fileName">—</div>
              <div class="fs" id="fileSize">—</div>
            </div>
          </div>
          <div class="formats">
            <span class="fmt">PDF</span>
            <span class="fmt">Word</span>
            <span class="fmt">PowerPoint</span>
            <span class="fmt">Excel</span>
            <span class="fmt">Image</span>
            <span class="fmt">ZIP</span>
          </div>
        </div>

        <button type="submit" class="btn-submit" style="background:<?= $tc['ico_color'] ?>">
          <i class="fi fi-rr-paper-plane"></i>
          Publier le <?= strtoupper($type) ?>
        </button>
      </form>
    </div>
  </div>
</div>

<script>
function showFile(input) {
  if(input.files && input.files[0]) {
    const file = input.files[0];
    const ext = file.name.split('.').pop().toLowerCase();
    const icons = {
      pdf:{ico:'fi-rr-file-pdf',bg:'#fef2f2',color:'#dc2626'},
      doc:{ico:'fi-rr-file-word',bg:'#eff6ff',color:'#1d4e89'},
      docx:{ico:'fi-rr-file-word',bg:'#eff6ff',color:'#1d4e89'},
      ppt:{ico:'fi-rr-file-powerpoint',bg:'#fff7ed',color:'#ea580c'},
      pptx:{ico:'fi-rr-file-powerpoint',bg:'#fff7ed',color:'#ea580c'},
      xls:{ico:'fi-rr-file-spreadsheet',bg:'#f0fdf4',color:'#16a34a'},
      xlsx:{ico:'fi-rr-file-spreadsheet',bg:'#f0fdf4',color:'#16a34a'},
      jpg:{ico:'fi-rr-picture',bg:'#f5f3ff',color:'#7c3aed'},
      jpeg:{ico:'fi-rr-picture',bg:'#f5f3ff',color:'#7c3aed'},
      png:{ico:'fi-rr-picture',bg:'#f5f3ff',color:'#7c3aed'},
      zip:{ico:'fi-rr-file-zip',bg:'#fef3c7',color:'#b45309'}
    };
    const fi = icons[ext] || {ico:'fi-rr-document',bg:'#f5f5f5',color:'#6b7280'};
    document.getElementById('fileIcon').className = 'fi '+fi.ico;
    document.getElementById('fileIcon').style.color = fi.color;
    document.getElementById('fileIcoWrap').style.background = fi.bg;
    document.getElementById('fileName').textContent = file.name;
    const size = file.size < 1024*1024 ? (file.size/1024).toFixed(1)+' KB' : (file.size/1024/1024).toFixed(1)+' MB';
    document.getElementById('fileSize').textContent = size;
    document.getElementById('fileSelected').style.display = 'flex';
  }
}

const drop = document.getElementById('fileDrop');
drop.addEventListener('dragover', e => { e.preventDefault(); drop.classList.add('drag'); });
drop.addEventListener('dragleave', () => drop.classList.remove('drag'));
drop.addEventListener('drop', e => {
  e.preventDefault(); drop.classList.remove('drag');
  const input = document.getElementById('fileInput');
  input.files = e.dataTransfer.files;
  showFile(input);
});
</script>
</body>
</html>