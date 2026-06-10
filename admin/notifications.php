<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../db.php';
require_once '../PHPMailer/src/PHPMailer.php';
require_once '../PHPMailer/src/SMTP.php';
require_once '../PHPMailer/src/Exception.php';

// Récupérer les groupes dynamiquement
if(isset($_GET['get_groupes'])) {
    $cible = $_GET['cible'];
    if($cible === 'tous') {
        $groupes = $pdo->query("SELECT DISTINCT niveau FROM eleves WHERE niveau IS NOT NULL AND niveau != '' ORDER BY niveau")->fetchAll(PDO::FETCH_COLUMN);
    } else {
        $stmt = $pdo->prepare("SELECT DISTINCT niveau FROM eleves WHERE profil LIKE ? AND niveau IS NOT NULL AND niveau != '' ORDER BY niveau");
        $stmt->execute(['%'.$cible.'%']);
        $groupes = $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    header('Content-Type: application/json');
    echo json_encode($groupes);
    exit;
}

if($_SERVER['REQUEST_METHOD']==='POST' && $_POST['action']==='ajouter'){
    $pdo->prepare("INSERT INTO notifications (titre,message,type,cible) VALUES (?,?,?,?)")
        ->execute([$_POST['titre'],$_POST['message'],$_POST['type'],$_POST['cible']]);
    header('Location: notifications.php?success=1'); exit;
}

if($_SERVER['REQUEST_METHOD']==='POST' && $_POST['action']==='email_individuel'){
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'a.c.academy220@gmail.com';
        $mail->Password   = 'ldkldzzgouioiatl';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';
        $mail->setFrom('a.c.academy220@gmail.com', 'A&C Academy');

        // بعث لـ groupe أو طالب واحد
        if(!empty($_POST['email_dest_direct'])) {
            $mail->addAddress($_POST['email_dest_direct']);
            $dest = htmlspecialchars($_POST['email_dest_direct']);
        } else {
            // بعث لكل طلاب الـ groupe
            $cible  = $_POST['email_cible'];
            $groupe = $_POST['email_groupe'];
            if($cible === 'tous') {
                $stmt = $pdo->prepare("SELECT email FROM eleves WHERE email IS NOT NULL AND email != '' AND niveau=?");
            } else {
                $stmt = $pdo->prepare("SELECT email FROM eleves WHERE profil LIKE ? AND email IS NOT NULL AND email != '' AND niveau=?");
            }
            if($cible === 'tous') {
                $stmt->execute([$groupe]);
            } else {
                $stmt->execute(['%'.$cible.'%', $groupe]);
            }
            $emails = $stmt->fetchAll(PDO::FETCH_COLUMN);
            foreach($emails as $em) { $mail->addAddress($em); }
            $dest = count($emails) . " étudiant(s) — " . htmlspecialchars($groupe);
        }

        $mail->Subject = $_POST['email_sujet'];
        $mail->Body    = $_POST['email_message'];
        $mail->send();
        $success_email = "Email envoyé à : $dest !";
    } catch (Exception $e) {
        $error_email = "Erreur : " . $mail->ErrorInfo;
    }
}

if(isset($_GET['delete'])){
    $pdo->prepare("DELETE FROM notifications WHERE id=?")->execute([$_GET['delete']]);
    header('Location: notifications.php'); exit;
}

$notifications = $pdo->query("SELECT * FROM notifications ORDER BY date_creation DESC")->fetchAll();
$total = $pdo->query("SELECT COUNT(*) FROM notifications")->fetchColumn();

// Élèves pour recherche individuelle
$eleves = $pdo->query("SELECT id, CONCAT(prenom,' ',nom) as nom_complet, email, niveau, profil FROM eleves WHERE email IS NOT NULL AND email != '' ORDER BY nom")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Notifications — A&C Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style>
<?php include 'shared.css.php'; ?>
.notif-layout{display:grid;grid-template-columns:420px 1fr;gap:24px;align-items:start}
.notif-list{display:flex;flex-direction:column;gap:10px}
.notif-item{border-radius:var(--radius);padding:18px;border:1px solid;transition:.2s;box-shadow:var(--shadow-sm);position:relative}
.notif-item:hover{transform:translateY(-1px);box-shadow:var(--shadow)}
.notif-item.info{background:#eff6ff;border-color:#bfdbfe}
.notif-item.success{background:#f0fdf4;border-color:#bbf7d0}
.notif-item.warning{background:#fffbeb;border-color:#fde68a}
.notif-item.danger{background:#fef2f2;border-color:#fecaca}
.notif-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.notif-icon.info{background:#dbeafe}.notif-icon.info i{color:#1d4e89}
.notif-icon.success{background:#dcfce7}.notif-icon.success i{color:#166534}
.notif-icon.warning{background:#fef3c7}.notif-icon.warning i{color:#b45309}
.notif-icon.danger{background:#fee2e2}.notif-icon.danger i{color:#dc2626}
.notif-header{display:flex;align-items:flex-start;gap:12px;margin-bottom:10px}
.notif-title{font-weight:700;font-size:.88rem;color:var(--dark);flex:1}
.notif-msg{font-size:.81rem;color:var(--text2);line-height:1.6;margin-bottom:10px}
.notif-meta{display:flex;align-items:center;gap:14px;font-size:.72rem;color:var(--muted);flex-wrap:wrap}
.notif-meta span{display:flex;align-items:center;gap:4px}
.notif-meta i{font-size:.75rem;color:var(--gold)}
.tabs{display:flex;gap:4px;margin-bottom:20px;background:var(--bg2);padding:4px;border-radius:10px;}
.tab-btn{flex:1;padding:9px 12px;border:none;background:transparent;border-radius:8px;font-size:.82rem;font-weight:500;cursor:pointer;color:var(--muted);transition:all .2s;display:flex;align-items:center;justify-content:center;gap:6px;}
.tab-btn.active{background:var(--white);color:var(--dark);box-shadow:0 1px 4px rgba(0,0,0,0.08);}
.tab-content{display:none;}
.tab-content.active{display:block;}
/* Search select */
.search-select-wrap{position:relative;}
.search-select-input{width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:8px;font-size:.9rem;font-family:'Inter',sans-serif;color:var(--dark);background:var(--bg);outline:none;transition:border-color .2s;}
.search-select-input:focus{border-color:var(--gold);}
.search-dropdown{display:none;position:absolute;top:100%;left:0;right:0;background:white;border:1.5px solid var(--border);border-radius:8px;max-height:220px;overflow-y:auto;z-index:999;box-shadow:0 8px 24px rgba(0,0,0,0.12);margin-top:4px;}
.search-dropdown.open{display:block;}
.search-option{padding:10px 14px;font-size:.85rem;cursor:pointer;border-bottom:1px solid var(--bg2);color:var(--dark);transition:background .15s;}
.search-option:last-child{border-bottom:none;}
.search-option:hover{background:var(--bg2);}
.search-option .opt-sub{font-size:.73rem;color:var(--muted);display:block;margin-top:2px;}
.selected-badge{display:flex;align-items:center;justify-content:space-between;margin-top:8px;padding:8px 12px;background:#fffbeb;border:1px solid #fde68a;border-radius:8px;font-size:.82rem;color:var(--dark);}
.groupe-tags{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;}
.groupe-tag{padding:5px 12px;background:var(--bg2);border:1px solid var(--border);border-radius:50px;font-size:.78rem;color:var(--dark);cursor:pointer;transition:all .2s;}
.groupe-tag:hover,.groupe-tag.selected{background:var(--gold);border-color:var(--gold-dark);color:white;font-weight:600;}
.groupe-loading{font-size:.82rem;color:var(--muted);padding:8px 0;}
.alert-success{background:#f0fdf4;border:1px solid #86efac;color:#166534;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:.88rem;display:flex;align-items:center;gap:8px;}
.alert-error{background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:.88rem;display:flex;align-items:center;gap:8px;}
@media(max-width:900px){.notif-layout{grid-template-columns:1fr}}
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="page-content">
  <div class="page-header">
    <div>
      <h1 class="page-title">Notifications</h1>
      <p class="page-sub">
        <i class="fi fi-rr-bell" style="color:var(--gold);margin-right:4px"></i>
        <?= $total ?> notification(s) envoyée(s)
      </p>
    </div>
  </div>

  <?php if(isset($_GET['success'])): ?>
  <div class="alert-success"><i class="fi fi-rr-check-circle"></i> Notification envoyée avec succès !</div>
  <?php endif; ?>
  <?php if(isset($success_email)): ?>
  <div class="alert-success"><i class="fi fi-rr-check-circle"></i> <?= $success_email ?></div>
  <?php endif; ?>
  <?php if(isset($error_email)): ?>
  <div class="alert-error"><i class="fi fi-rr-cross-circle"></i> <?= $error_email ?></div>
  <?php endif; ?>

  <div class="notif-layout">

    <!-- FORMULAIRES -->
    <div class="card">
      <div class="card-head">
        <h3 class="card-title"><i class="fi fi-rr-bell"></i> Envoyer</h3>
      </div>
      <div class="card-body">

        <div class="tabs">
          <button class="tab-btn active" onclick="switchTab('groupe',this)">
            <i class="fi fi-rr-users"></i> Groupe
          </button>
          <button class="tab-btn" onclick="switchTab('individuel',this)">
            <i class="fi fi-rr-user"></i> Individuel
          </button>
        </div>

        <!-- TAB GROUPE -->
        <div id="tab-groupe" class="tab-content active">
          <form method="POST">
            <input type="hidden" name="action" value="ajouter"/>
            <div class="form-field">
              <label><i class="fi fi-rr-text"></i> Titre <span class="req">*</span></label>
              <input type="text" name="titre" required placeholder="Titre..."/>
            </div>
            <div class="form-field">
              <label><i class="fi fi-rr-comment"></i> Message <span class="req">*</span></label>
              <textarea name="message" required placeholder="Message..."></textarea>
            </div>
            <div class="form-row">
              <div class="form-field">
                <label><i class="fi fi-rr-info"></i> Type</label>
                <select name="type">
                  <option value="info">Information</option>
                  <option value="success">Succès</option>
                  <option value="warning">Avertissement</option>
                  <option value="danger">Urgent</option>
                </select>
              </div>
              <div class="form-field">
                <label><i class="fi fi-rr-users"></i> Filière</label>
                <select name="cible" id="cible-select" onchange="loadGroupes(this.value)">
                  <option value="tous">Tous</option>
                  <option value="Primaire">Primaire</option>
                  <option value="CEM">CEM</option>
                  <option value="Lycée">Lycée</option>
                  <option value="Langues">Langues</option>
                  <option value="Formation">Formation</option>
                </select>
              </div>
            </div>
            <!-- GROUPES DYNAMIQUES -->
            <div class="form-field" id="groupe-field" style="display:none;">
              <label><i class="fi fi-rr-layer-group"></i> Groupe / Niveau</label>
              <div class="groupe-loading" id="groupe-loading" style="display:none;">
                <i class="fi fi-rr-spinner" style="margin-right:6px;"></i> Chargement...
              </div>
              <div class="groupe-tags" id="groupe-tags"></div>
              <input type="hidden" name="groupe" id="groupe-value"/>
              <div style="font-size:.75rem;color:var(--muted);margin-top:6px;">
                Laisser vide = tous les niveaux de la filière
              </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">
              <i class="fi fi-rr-paper-plane"></i> Envoyer la notification
            </button>
          </form>
        </div>

        <!-- TAB INDIVIDUEL -->
        <div id="tab-individuel" class="tab-content">
          <form method="POST">
            <input type="hidden" name="action" value="email_individuel"/>
            <input type="hidden" name="email_cible" value="individuel"/>
            <input type="hidden" name="email_groupe" value=""/>

            <div class="form-field">
              <label><i class="fi fi-rr-user"></i> Rechercher un étudiant</label>
              <div class="search-select-wrap">
                <input type="text" class="search-select-input" id="search-eleve"
                       placeholder="🔍 Nom ou email..."
                       autocomplete="off"
                       oninput="filterEleves(this.value)"
                       onfocus="document.getElementById('eleve-dropdown').classList.add('open')"/>
                <div class="search-dropdown" id="eleve-dropdown">
                  <?php foreach($eleves as $e): ?>
                  <div class="search-option"
                       onclick="selectEleve('<?= htmlspecialchars($e['email'],ENT_QUOTES) ?>','<?= htmlspecialchars($e['nom_complet'],ENT_QUOTES) ?>','<?= htmlspecialchars($e['niveau'],ENT_QUOTES) ?>')"
                       data-nom="<?= strtolower($e['nom_complet']) ?>"
                       data-email="<?= strtolower($e['email']) ?>">
                    <?= htmlspecialchars($e['nom_complet']) ?>
                    <span class="opt-sub"><?= htmlspecialchars($e['email']) ?> · <?= htmlspecialchars($e['niveau']) ?></span>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>
              <div id="selected-eleve-badge" style="display:none;" class="selected-badge">
                <span id="selected-eleve-name"></span>
                <button type="button" onclick="clearEleve()" style="background:none;border:none;cursor:pointer;color:var(--muted);">✕</button>
              </div>
            </div>

            <input type="hidden" name="email_dest_direct" id="email_dest_hidden"/>

            <div class="form-field">
              <label><i class="fi fi-rr-text"></i> Sujet <span class="req">*</span></label>
              <input type="text" name="email_sujet" required placeholder="Sujet..."/>
            </div>
            <div class="form-field">
              <label><i class="fi fi-rr-comment"></i> Message <span class="req">*</span></label>
              <textarea name="email_message" required placeholder="Votre message..." style="min-height:120px"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">
              <i class="fi fi-rr-paper-plane"></i> Envoyer l'email
            </button>
          </form>
        </div>

      </div>
    </div>

    <!-- LISTE -->
    <div>
      <div style="font-size:.82rem;color:var(--muted);margin-bottom:14px;display:flex;align-items:center;gap:6px">
        <i class="fi fi-rr-list" style="color:var(--gold)"></i>
        <?= $total ?> notification(s)
      </div>
      <div class="notif-list">
        <?php
        $typeIcons=['info'=>'fi-rr-info','success'=>'fi-rr-check-circle','warning'=>'fi-rr-exclamation','danger'=>'fi-rr-bell-ring'];
        foreach($notifications as $n):
          $ico=$typeIcons[$n['type']]??'fi-rr-bell';
        ?>
        <div class="notif-item <?= $n['type'] ?>">
          <div class="notif-header">
            <div class="notif-icon <?= $n['type'] ?>"><i class="fi <?= $ico ?>"></i></div>
            <div class="notif-title"><?= htmlspecialchars($n['titre']) ?></div>
            <a href="?delete=<?= $n['id'] ?>" class="btn btn-outline btn-sm" onclick="return confirm('Supprimer ?')">
              <i class="fi fi-rr-trash"></i>
            </a>
          </div>
          <div class="notif-msg"><?= htmlspecialchars($n['message']) ?></div>
          <div class="notif-meta">
            <span><i class="fi fi-rr-users"></i> <?= ucfirst($n['cible']) ?></span>
            <span><i class="fi fi-rr-calendar"></i> <?= date('d/m/Y H:i',strtotime($n['date_creation'])) ?></span>
            <span style="background:var(--bg2);padding:2px 8px;border-radius:50px;font-size:.68rem;font-weight:600;color:var(--muted)"><?= ucfirst($n['type']) ?></span>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if(empty($notifications)): ?>
        <div class="empty-state"><i class="fi fi-rr-bell"></i><p>Aucune notification</p></div>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>

<script>
// TABS
function switchTab(tab, btn) {
  document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-' + tab).classList.add('active');
  btn.classList.add('active');
}

// GROUPES DYNAMIQUES
function loadGroupes(cible) {
  const field = document.getElementById('groupe-field');
  const tags  = document.getElementById('groupe-tags');
  const loading = document.getElementById('groupe-loading');
  document.getElementById('groupe-value').value = '';

  if(cible === 'tous') { field.style.display='none'; return; }

  field.style.display = 'block';
  loading.style.display = 'block';
  tags.innerHTML = '';

  fetch('notifications.php?get_groupes=1&cible=' + encodeURIComponent(cible))
    .then(r => r.json())
    .then(groupes => {
      loading.style.display = 'none';
      if(groupes.length === 0) {
        tags.innerHTML = '<span style="font-size:.8rem;color:var(--muted)">Aucun groupe trouvé</span>';
        return;
      }
      groupes.forEach(g => {
        const tag = document.createElement('div');
        tag.className = 'groupe-tag';
        tag.textContent = g;
        tag.onclick = function() {
          document.querySelectorAll('.groupe-tag').forEach(t => t.classList.remove('selected'));
          this.classList.add('selected');
          document.getElementById('groupe-value').value = g;
        };
        tags.appendChild(tag);
      });
    });
}

// SEARCH ELEVES
function filterEleves(val) {
  const dropdown = document.getElementById('eleve-dropdown');
  const options  = dropdown.querySelectorAll('.search-option');
  val = val.toLowerCase();
  let visible = 0;
  options.forEach(opt => {
    const match = opt.dataset.nom.includes(val) || opt.dataset.email.includes(val);
    opt.style.display = match ? '' : 'none';
    if(match) visible++;
  });
  dropdown.classList.toggle('open', visible > 0 || val === '');
}

function selectEleve(email, nom, niveau) {
  document.getElementById('email_dest_hidden').value = email;
  document.getElementById('search-eleve').value = nom;
  document.getElementById('selected-eleve-name').textContent = nom + ' — ' + email + ' (' + niveau + ')';
  document.getElementById('selected-eleve-badge').style.display = 'flex';
  document.getElementById('eleve-dropdown').classList.remove('open');
}

function clearEleve() {
  document.getElementById('email_dest_hidden').value = '';
  document.getElementById('search-eleve').value = '';
  document.getElementById('selected-eleve-badge').style.display = 'none';
}

document.addEventListener('click', function(e) {
  if(!e.target.closest('.search-select-wrap')) {
    document.getElementById('eleve-dropdown').classList.remove('open');
  }
});
</script>
</body>
</html>