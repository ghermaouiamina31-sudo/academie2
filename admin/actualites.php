<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../db.php';

if($_SERVER['REQUEST_METHOD']==='POST'&&$_POST['action']==='ajouter'){
    $pdo->prepare("INSERT INTO actualites (titre,description,badge,badge_color,date_pub) VALUES (?,?,?,?,?)")->execute([$_POST['titre'],$_POST['description'],$_POST['badge'],$_POST['badge_color'],$_POST['date_pub']]);
    header('Location: actualites.php?success=1'); exit;
}
if(isset($_GET['delete'])){
    $pdo->prepare("DELETE FROM actualites WHERE id=?")->execute([$_GET['delete']]);
    header('Location: actualites.php'); exit;
}

$actualites=$pdo->query("SELECT * FROM actualites ORDER BY date_pub DESC")->fetchAll();
$total=$pdo->query("SELECT COUNT(*) FROM actualites")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Actualités — A&C Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style>
<?php include 'shared.css.php'; ?>
.actu-layout{display:grid;grid-template-columns:400px 1fr;gap:24px;align-items:start}
.actu-list{display:flex;flex-direction:column;gap:12px}
.actu-item{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);padding:20px;transition:.2s;box-shadow:var(--shadow-sm);position:relative;overflow:hidden}
.actu-item::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--gold)}
.actu-item:hover{transform:translateY(-2px);box-shadow:var(--shadow)}
.actu-item-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:10px;gap:10px}
.actu-badge-tag{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:50px;font-size:.72rem;font-weight:600}
.actu-title{font-weight:700;color:var(--dark);font-size:.92rem;margin-bottom:8px;line-height:1.4}
.actu-desc{font-size:.8rem;color:var(--muted);line-height:1.6;margin-bottom:12px}
.actu-footer{display:flex;align-items:center;justify-content:space-between;padding-top:10px;border-top:1px solid var(--border)}
.actu-date{font-size:.73rem;color:var(--muted);display:flex;align-items:center;gap:5px}
@media(max-width:900px){.actu-layout{grid-template-columns:1fr}}
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="page-content">
  <div class="page-header">
    <div>
      <h1 class="page-title">Actualités</h1>
      <p class="page-sub">
        <i class="fi fi-rr-newspaper" style="color:var(--gold);margin-right:4px"></i>
        <?= $total ?> actualité(s) publiée(s)
      </p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('mAdd').classList.add('open')">
      <i class="fi fi-rr-plus"></i> Nouvelle actualité
    </button>
  </div>

  <?php if(isset($_GET['success'])): ?>
  <div class="alert-success">
    <i class="fi fi-rr-check-circle"></i> Actualité publiée avec succès !
  </div>
  <?php endif; ?>

  <div class="actu-layout">

    <!-- FORM -->
    <div class="card">
      <div class="card-head">
        <h3 class="card-title">
          <i class="fi fi-rr-plus"></i> Ajouter une actualité
        </h3>
      </div>
      <div class="card-body">
        <form method="POST">
          <input type="hidden" name="action" value="ajouter"/>
          <div class="form-field">
            <label><i class="fi fi-rr-text"></i> Titre <span class="req">*</span></label>
            <input type="text" name="titre" required placeholder="Titre de l'actualité..."/>
          </div>
          <div class="form-field">
            <label><i class="fi fi-rr-comment"></i> Description <span class="req">*</span></label>
            <textarea name="description" required placeholder="Description..."></textarea>
          </div>
          <div class="form-row">
            <div class="form-field">
              <label><i class="fi fi-rr-tag"></i> Badge</label>
              <input type="text" name="badge" placeholder="Ex: Résultats, Événement..."/>
            </div>
            <div class="form-field">
              <label><i class="fi fi-rr-palette"></i> Couleur</label>
              <select name="badge_color">
                <option value="blue">Bleu</option>
                <option value="green">Vert</option>
                <option value="orange">Orange</option>
                <option value="red">Rouge</option>
              </select>
            </div>
          </div>
          <div class="form-field">
            <label><i class="fi fi-rr-calendar"></i> Date de publication</label>
            <input type="date" name="date_pub" value="<?= date('Y-m-d') ?>"/>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%">
            <i class="fi fi-rr-paper-plane"></i> Publier l'actualité
          </button>
        </form>
      </div>
    </div>

    <!-- LIST -->
    <div>
      <div style="font-size:.82rem;color:var(--muted);margin-bottom:14px;display:flex;align-items:center;gap:6px">
        <i class="fi fi-rr-list" style="color:var(--gold)"></i>
        <?= $total ?> actualité(s) publiée(s)
      </div>
      <div class="actu-list">
        <?php
        $badgeColors=[
          'blue'=>['bg'=>'#eff6ff','text'=>'#1d4e89'],
          'green'=>['bg'=>'#f0fdf4','text'=>'#166534'],
          'orange'=>['bg'=>'#fffbeb','text'=>'#b45309'],
          'red'=>['bg'=>'#fef2f2','text'=>'#dc2626']
        ];
        foreach($actualites as $a):
          $bc=$badgeColors[$a['badge_color']]??$badgeColors['blue'];
        ?>
        <div class="actu-item">
          <div class="actu-item-top">
            <?php if($a['badge']): ?>
            <span class="actu-badge-tag" style="background:<?= $bc['bg'] ?>;color:<?= $bc['text'] ?>">
              <i class="fi fi-rr-tag"></i>
              <?= htmlspecialchars($a['badge']) ?>
            </span>
            <?php else: ?><span></span><?php endif; ?>
            <a href="?delete=<?= $a['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">
              <i class="fi fi-rr-trash"></i>
            </a>
          </div>
          <div class="actu-title"><?= htmlspecialchars($a['titre']) ?></div>
          <div class="actu-desc"><?= htmlspecialchars(substr($a['description'],0,120)) ?>...</div>
          <div class="actu-footer">
            <span class="actu-date">
              <i class="fi fi-rr-calendar"></i>
              <?= date('d/m/Y',$a['date_pub']?strtotime($a['date_pub']):time()) ?>
            </span>
            <span style="font-size:.72rem;color:var(--muted);display:flex;align-items:center;gap:4px">
              <i class="fi fi-rr-check-circle" style="color:var(--gold)"></i> Publié
            </span>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if(empty($actualites)): ?>
        <div class="empty-state">
          <i class="fi fi-rr-newspaper"></i>
          <p>Aucune actualité publiée</p>
        </div>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>

<!-- MODAL -->
<div class="modal" id="mAdd">
  <div class="modal-card">
    <div class="modal-header">
      <h3 class="modal-title">
        <i class="fi fi-rr-newspaper" style="color:var(--gold);margin-right:8px"></i>
        Nouvelle actualité
      </h3>
      <button class="modal-close" onclick="document.getElementById('mAdd').classList.remove('open')">
        <i class="fi fi-rr-cross"></i>
      </button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="ajouter"/>
      <div class="form-field">
        <label><i class="fi fi-rr-text"></i> Titre <span class="req">*</span></label>
        <input type="text" name="titre" required placeholder="Titre..."/>
      </div>
      <div class="form-field">
        <label><i class="fi fi-rr-comment"></i> Description <span class="req">*</span></label>
        <textarea name="description" required placeholder="Description..."></textarea>
      </div>
      <div class="form-row">
        <div class="form-field">
          <label><i class="fi fi-rr-tag"></i> Badge</label>
          <input type="text" name="badge" placeholder="Ex: Résultats..."/>
        </div>
        <div class="form-field">
          <label><i class="fi fi-rr-palette"></i> Couleur</label>
          <select name="badge_color">
            <option value="blue">Bleu</option>
            <option value="green">Vert</option>
            <option value="orange">Orange</option>
            <option value="red">Rouge</option>
          </select>
        </div>
      </div>
      <div class="form-field">
        <label><i class="fi fi-rr-calendar"></i> Date</label>
        <input type="date" name="date_pub" value="<?= date('Y-m-d') ?>"/>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('mAdd').classList.remove('open')">
          <i class="fi fi-rr-cross"></i> Annuler
        </button>
        <button type="submit" class="btn btn-primary">
          <i class="fi fi-rr-paper-plane"></i> Publier
        </button>
      </div>
    </form>
  </div>
</div>

<script>
document.querySelectorAll('.modal').forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open')}))
</script>
</body>
</html>