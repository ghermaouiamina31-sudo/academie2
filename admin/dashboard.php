<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../db.php';

$total_inscriptions = $pdo->query("SELECT COUNT(*) FROM inscriptions")->fetchColumn();
$en_attente = $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut='en_attente'")->fetchColumn();
$acceptes = $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut='accepte'")->fetchColumn();
$refuses = $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut='refuse'")->fetchColumn();
$total_eleves = $pdo->query("SELECT COUNT(*) FROM eleves")->fetchColumn();
$total_enseignants = $pdo->query("SELECT COUNT(*) FROM enseignants")->fetchColumn();
$contacts_nonlus = $pdo->query("SELECT COUNT(*) FROM contacts WHERE lu=0")->fetchColumn();
$total_paye = $pdo->query("SELECT COALESCE(SUM(montant),0) FROM paiements WHERE statut='paye'")->fetchColumn();
$total_attente_pay = $pdo->query("SELECT COALESCE(SUM(montant),0) FROM paiements WHERE statut='en_attente'")->fetchColumn();
$dernières_inscriptions = $pdo->query("SELECT * FROM inscriptions ORDER BY date_inscription DESC LIMIT 5")->fetchAll();
$derniers_contacts = $pdo->query("SELECT * FROM contacts ORDER BY date_contact DESC LIMIT 5")->fetchAll();

function formatMontant($val) {
    if($val >= 1000000) return number_format($val/1000000,1).'M';
    if($val >= 1000) return number_format($val/1000,1).'k';
    return number_format($val,0);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Dashboard — A&C Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style>
<?php include 'shared.css.php'; ?>
</style>
</head>
<body>

<?php if(isset($_GET['welcome'])): ?>

<style>
@keyframes pop{from{opacity:0;transform:translateY(-12px)}to{opacity:1;transform:translateY(0)}}
</style>
<script>
setTimeout(()=>document.getElementById('pbar').style.width='100%',100);
setTimeout(()=>{
  const s=document.getElementById('welcomeScreen');
  s.style.transition='opacity .6s';
  s.style.opacity='0';
  setTimeout(()=>s.remove(),600);
},3000);
</script>
<?php endif; ?>

<?php include 'navbar.php'; ?>

<div class="page-content">
  <div class="page-header">
    <div>
      <h1 class="page-title">Tableau de bord</h1>
      <p class="page-sub">Vue d'ensemble de A&C Academy</p>
    </div>
    <div class="page-date">
      <i class="fi fi-rr-calendar"></i>
      <?= date('d F Y') ?>
    </div>
  </div>

  <!-- WELCOME BANNER -->
  <div style="
    background:linear-gradient(135deg,#2d2010 0%,#1a1208 60%,#3d3020 100%);
    border-radius:16px;padding:24px 28px;margin-bottom:24px;
    display:flex;align-items:center;justify-content:space-between;
    position:relative;overflow:hidden;border:1px solid rgba(200,169,110,.15);
  ">
    <div style="position:absolute;right:-20px;top:-20px;width:160px;height:160px;border-radius:50%;background:rgba(200,169,110,.04);pointer-events:none"></div>
    <div style="position:absolute;right:80px;bottom:-30px;width:100px;height:100px;border-radius:50%;background:rgba(200,169,110,.03);pointer-events:none"></div>
    <div style="position:relative;z-index:1">
      <h3 style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:white;margin-bottom:6px;display:flex;align-items:center;gap:10px">
        Bonjour, <?= htmlspecialchars($_SESSION['admin']) ?>
      </h3>
      <p style="font-size:.83rem;color:rgba(255,255,255,.5)">Voici un résumé de l'activité de A&C Academy</p>
    </div>
    <div style="width:54px;height:54px;border-radius:14px;background:rgba(200,169,110,.1);display:flex;align-items:center;justify-content:center;position:relative;z-index:1;border:1px solid rgba(200,169,110,.15)">
      <i class="fi fi-sr-chart-pie-alt" style="font-size:1.4rem;color:#c8a96e"></i>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats-grid">
    <div class="stat-card" style="--accent:#c8a96e">
      <div class="stat-icon" style="background:#fdf6e9">
        <i class="fi fi-rr-document" style="color:#c8a96e"></i>
      </div>
      <div class="stat-body">
        <div class="stat-num"><?= $total_inscriptions ?></div>
        <div class="stat-label">Inscriptions totales</div>
      </div>
      <div class="stat-trend" style="background:#fdf6e9;color:#a07840">Total</div>
    </div>

    <div class="stat-card" style="--accent:#f59e0b">
      <div class="stat-icon" style="background:#fffbeb">
        <i class="fi fi-rr-clock" style="color:#f59e0b"></i>
      </div>
      <div class="stat-body">
        <div class="stat-num"><?= $en_attente ?></div>
        <div class="stat-label">En attente</div>
      </div>
      <?php if($en_attente>0): ?>
      <div class="stat-trend" style="background:#fffbeb;color:#b45309">Urgent</div>
      <?php endif; ?>
    </div>

    <div class="stat-card" style="--accent:#22c55e">
      <div class="stat-icon" style="background:#f0fdf4">
        <i class="fi fi-rr-check-circle" style="color:#22c55e"></i>
      </div>
      <div class="stat-body">
        <div class="stat-num"><?= $acceptes ?></div>
        <div class="stat-label">Dossiers acceptés</div>
      </div>
    </div>

    <div class="stat-card" style="--accent:#3b82f6">
      <div class="stat-icon" style="background:#eff6ff">
        <i class="fi fi-rr-graduation-cap" style="color:#3b82f6"></i>
      </div>
      <div class="stat-body">
        <div class="stat-num"><?= $total_eleves ?></div>
        <div class="stat-label">Élèves inscrits</div>
      </div>
    </div>

    <div class="stat-card" style="--accent:#8b5cf6">
      <div class="stat-icon" style="background:#f5f3ff">
        <i class="fi fi-rr-chalkboard-user" style="color:#8b5cf6"></i>
      </div>
      <div class="stat-body">
        <div class="stat-num"><?= $total_enseignants ?></div>
        <div class="stat-label">Enseignants</div>
      </div>
    </div>

    <div class="stat-card" style="--accent:#ef4444">
      <div class="stat-icon" style="background:#fef2f2">
        <i class="fi fi-rr-envelope" style="color:#ef4444"></i>
      </div>
      <div class="stat-body">
        <div class="stat-num"><?= $contacts_nonlus ?></div>
        <div class="stat-label">Messages non lus</div>
      </div>
      <?php if($contacts_nonlus>0): ?>
      <div class="stat-trend" style="background:#fef2f2;color:#dc2626">Nouveau</div>
      <?php endif; ?>
    </div>

    <div class="stat-card" style="--accent:#10b981">
      <div class="stat-icon" style="background:#ecfdf5">
        <i class="fi fi-rr-coin" style="color:#10b981"></i>
      </div>
      <div class="stat-body">
        <div class="stat-num"><?= formatMontant($total_paye) ?> DA</div>
        <div class="stat-label">Paiements reçus</div>
      </div>
    </div>

    <div class="stat-card" style="--accent:#f97316">
      <div class="stat-icon" style="background:#fff7ed">
        <i class="fi fi-rr-hourglass" style="color:#f97316"></i>
      </div>
      <div class="stat-body">
        <div class="stat-num"><?= formatMontant($total_attente_pay) ?> DA</div>
        <div class="stat-label">Paiements en attente</div>
      </div>
    </div>
  </div>

  <!-- GRID -->
  <div class="dash-grid">

    <!-- INSCRIPTIONS TABLE -->
    <div class="card">
      <div class="card-head">
        <h3 class="card-title">
          <i class="fi fi-rr-document"></i> Dernières inscriptions
        </h3>
        <a href="inscriptions.php" class="card-link">
          Voir tout <i class="fi fi-rr-arrow-right"></i>
        </a>
      </div>
      <div class="card-body p0">
        <table class="data-table">
          <thead>
            <tr>
              <th>Élève</th>
              <th>Profil</th>
              <th>Date</th>
              <th>Statut</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($dernières_inscriptions as $i): ?>
            <tr>
              <td>
                <div style="display:flex;align-items:center;gap:8px">
                  <div style="width:30px;height:30px;border-radius:50%;background:var(--bg2);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-family:'Playfair Display',serif;font-size:.8rem;font-weight:700;color:var(--gold-dark)">
                    <?= strtoupper(substr($i['nom'],0,1)) ?>
                  </div>
                  <div>
                    <div class="td-name"><?= htmlspecialchars($i['nom'].' '.$i['prenom']) ?></div>
                    <div class="td-sub"><?= htmlspecialchars($i['tel']) ?></div>
                  </div>
                </div>
              </td>
              <td class="td-muted"><?= htmlspecialchars($i['profil']) ?></td>
              <td class="td-muted td-sm"><?= date('d/m/Y',strtotime($i['date_inscription'])) ?></td>
              <td>
                <?php if($i['statut']==='en_attente'): ?>
                  <span class="badge warning"><i class="fi fi-rr-clock"></i> Attente</span>
                <?php elseif($i['statut']==='accepte'): ?>
                  <span class="badge success"><i class="fi fi-rr-check"></i> Accepté</span>
                <?php else: ?>
                  <span class="badge danger"><i class="fi fi-rr-cross"></i> Refusé</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($dernières_inscriptions)): ?>
            <tr><td colspan="4" class="td-empty">
              <i class="fi fi-rr-document" style="font-size:1.5rem;display:block;margin-bottom:6px;color:var(--border2)"></i>
              Aucune inscription
            </td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- RIGHT -->
    <div class="dash-right">

      <!-- RÉPARTITION -->
      <div class="card">
        <div class="card-head">
          <h3 class="card-title">
            <i class="fi fi-rr-chart-pie-alt"></i> Répartition dossiers
          </h3>
        </div>
        <div class="card-body">
          <?php
          $total_r = $total_inscriptions ?: 1;
          $items=[
            ['label'=>'En attente','val'=>$en_attente,'color'=>'#f59e0b'],
            ['label'=>'Acceptés','val'=>$acceptes,'color'=>'#22c55e'],
            ['label'=>'Refusés','val'=>$refuses,'color'=>'#ef4444'],
          ];
          foreach($items as $it):
            $pct = round($it['val']/$total_r*100);
          ?>
          <div class="rep-item">
            <div class="rep-top">
              <div class="rep-dot" style="background:<?= $it['color'] ?>"></div>
              <span class="rep-label"><?= $it['label'] ?></span>
              <span class="rep-val"><?= $it['val'] ?></span>
            </div>
            <div class="rep-bar">
              <div style="width:<?= $pct ?>%;background:<?= $it['color'] ?>;height:100%;border-radius:3px;transition:width .8s ease"></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- ACTIONS RAPIDES -->
      <div class="card">
        <div class="card-head">
          <h3 class="card-title">
            <i class="fi fi-rr-bolt"></i> Actions rapides
          </h3>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:16px">
          <?php
          $actions = [
            ['href'=>'inscriptions.php','icon'=>'fi-rr-document','label'=>'Inscriptions'],
            ['href'=>'eleves.php','icon'=>'fi-rr-graduation-cap','label'=>'Élèves'],
            ['href'=>'emploi_temps.php','icon'=>'fi-rr-calendar','label'=>'Emploi du temps'],
            ['href'=>'paiements.php','icon'=>'fi-rr-coin','label'=>'Paiements'],
            ['href'=>'actualites.php','icon'=>'fi-rr-newspaper','label'=>'Actualités'],
            ['href'=>'notifications.php','icon'=>'fi-rr-bell','label'=>'Notifications'],
          ];
          foreach($actions as $a): ?>
          <a href="<?= $a['href'] ?>" style="display:flex;align-items:center;gap:8px;padding:11px 12px;background:var(--bg);border:1px solid var(--border);border-radius:10px;text-decoration:none;color:var(--text2);font-size:.81rem;font-weight:500;transition:.2s"
            onmouseover="this.style.borderColor='var(--gold)';this.style.background='white'"
            onmouseout="this.style.borderColor='var(--border)';this.style.background='var(--bg)'">
            <i class="fi <?= $a['icon'] ?>" style="color:var(--gold);font-size:1rem;width:18px;text-align:center"></i>
            <?= $a['label'] ?>
          </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- MESSAGES RÉCENTS -->
      <div class="card">
        <div class="card-head">
          <h3 class="card-title">
            <i class="fi fi-rr-envelope"></i> Messages récents
          </h3>
          <a href="contacts.php" class="card-link">
            Voir tout <i class="fi fi-rr-arrow-right"></i>
          </a>
        </div>
        <div class="card-body p0">
          <?php foreach($derniers_contacts as $c): ?>
          <div class="msg-item <?= !$c['lu']?'unread':'' ?>">
            <div class="msg-avatar">
              <i class="fi fi-rr-user"></i>
            </div>
            <div class="msg-content">
              <div class="msg-name"><?= htmlspecialchars($c['nom']) ?></div>
              <div class="msg-text"><?= htmlspecialchars(substr($c['message'],0,55)) ?>...</div>
            </div>
            <div class="msg-time"><?= date('d/m',strtotime($c['date_contact'])) ?></div>
          </div>
          <?php endforeach; ?>
          <?php if(empty($derniers_contacts)): ?>
          <div class="td-empty" style="padding:24px">
            <i class="fi fi-rr-envelope" style="font-size:1.5rem;display:block;margin-bottom:6px;color:var(--border2)"></i>
            Aucun message
          </div>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>