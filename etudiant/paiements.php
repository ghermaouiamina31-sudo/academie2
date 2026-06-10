<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['etudiant'])) { header('Location: login.php'); exit; }
require '../db.php';
 
$etu_id  = $_SESSION['etudiant'];
$etu_nom = $_SESSION['etudiant_nom'];
$etu_niv = $_SESSION['etudiant_niveau'];
 
 
 
$paiements=$pdo->prepare("SELECT * FROM paiements WHERE eleve_id=? ORDER BY id DESC");
$paiements->execute([$etu_id]);
$paiements=$paiements->fetchAll();
 
$total_du   = array_sum(array_column(array_filter($paiements,fn($p)=>in_array($p['statut'],['en_attente','retard'])),'montant'));
$total_paye = array_sum(array_column(array_filter($paiements,fn($p)=>$p['statut']==='paye'),'montant'));
$count_att  = count(array_filter($paiements,fn($p)=>$p['statut']==='en_attente'));
$count_retard=count(array_filter($paiements,fn($p)=>$p['statut']==='retard'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Mes Paiements — Espace Étudiant</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#f5efe6;--bg2:#ede4d3;--gold:#c8a96e;--gold-dark:#a07840;--dark:#1a1208;--muted:#7a6a50;--border:#ddd0b8;--white:#fff;--radius:14px;--radius-sm:10px;--shadow-sm:0 2px 8px rgba(26,18,8,.06);--shadow:0 4px 16px rgba(26,18,8,.08)}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--dark);min-height:100vh;padding-top:72px}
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
.btn-logout{background:rgba(239,68,68,.08);border-color:rgba(239,68,68,.15);color:rgba(239,68,68,.7)}
.btn-logout:hover{background:rgba(239,68,68,.15);color:#ef4444}
.page{max-width:1100px;margin:0 auto;padding:28px 24px}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px}
.page-title{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:700;color:var(--dark)}
.page-sub{font-size:.82rem;color:var(--muted);margin-top:3px}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px}
.stat-card{background:var(--white);border-radius:var(--radius);padding:18px;border:1px solid var(--border);display:flex;align-items:center;gap:14px;box-shadow:var(--shadow-sm);position:relative;overflow:hidden}
.stat-card::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2.5px;background:var(--accent,var(--gold))}
.stat-icon{width:46px;height:46px;border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.stat-icon i{font-size:1.15rem}
.stat-num{font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:var(--dark);line-height:1}
.stat-label{font-size:.73rem;color:var(--muted);margin-top:3px}
.info-paiement{background:linear-gradient(135deg,#1a1208,#2d2010);border-radius:var(--radius);padding:20px 24px;margin-bottom:24px;display:flex;align-items:flex-start;gap:16px;border:1px solid rgba(200,169,110,.2)}
.info-paiement-ico{width:48px;height:48px;border-radius:12px;background:rgba(200,169,110,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;border:1px solid rgba(200,169,110,.2)}
.info-paiement-ico i{font-size:1.3rem;color:var(--gold)}
.info-paiement h4{font-family:'Playfair Display',serif;font-size:1rem;color:white;margin-bottom:6px}
.info-paiement p{font-size:.82rem;color:rgba(255,255,255,.6);line-height:1.6}
.info-paiement strong{color:var(--gold)}
.paiements-list{display:flex;flex-direction:column;gap:14px}
.pai-card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden;transition:.2s}
.pai-card:hover{box-shadow:var(--shadow)}
.pai-card-head{padding:16px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.pai-info{display:flex;align-items:center;gap:14px;flex:1}
.pai-ico{width:44px;height:44px;border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.pai-ico i{font-size:1.1rem}
.pai-type{font-weight:700;color:var(--dark);font-size:.9rem}
.pai-periode{font-size:.75rem;color:var(--muted);margin-top:2px;display:flex;align-items:center;gap:4px}
.pai-montant{font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:var(--dark)}
.pai-montant span{font-size:.8rem;font-weight:400;color:var(--muted)}
.badge{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:50px;font-size:.73rem;font-weight:600}
.badge.paye{background:#f0fdf4;color:#166534;border:1px solid #bbf7d0}
.badge.en_attente{background:#fffbeb;color:#92400e;border:1px solid #fde68a}
.badge.retard{background:#fef2f2;color:#dc2626;border:1px solid #fecaca}
.badge.en_verification{background:#eff6ff;color:#1d4e89;border:1px solid #bfdbfe}
 
/* METHODE SELECTION */
.pai-form{padding:16px 20px;border-top:1px solid var(--border);background:var(--bg)}
.pai-form-title{font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--muted);margin-bottom:14px;display:flex;align-items:center;gap:6px}
.methode-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:0}
.methode-card{border:2px solid var(--border);border-radius:var(--radius-sm);padding:16px 14px;cursor:pointer;transition:.2s;display:flex;align-items:center;gap:12px;background:var(--white);position:relative}
.methode-card:hover{border-color:var(--gold);transform:translateY(-1px);box-shadow:var(--shadow-sm)}
.methode-card.selected{border-color:var(--gold);background:rgba(200,169,110,.06)}
.methode-card.selected::after{content:'✓';position:absolute;top:8px;right:10px;width:18px;height:18px;background:var(--gold);border-radius:50%;color:white;font-size:.65rem;display:flex;align-items:center;justify-content:center;font-weight:700}
.methode-card input{display:none}
.methode-ico{width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.methode-ico i{font-size:1.2rem}
.methode-name{font-size:.85rem;font-weight:700;color:var(--dark)}
.methode-sub{font-size:.72rem;color:var(--muted);margin-top:2px}
 
/* MODALS PAIEMENT */
.pay-modal-overlay{display:none;position:fixed;inset:0;background:rgba(26,18,8,.55);z-index:2000;align-items:center;justify-content:center;backdrop-filter:blur(4px)}
.pay-modal-overlay.open{display:flex;animation:fadeIn .2s ease}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
.pay-modal{background:var(--white);border-radius:18px;padding:28px;width:100%;max-width:480px;max-height:90vh;overflow-y:auto;box-shadow:0 24px 64px rgba(0,0,0,.2);animation:slideUp .25s cubic-bezier(.16,1,.3,1)}
@keyframes slideUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.pay-modal-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px}
.pay-modal-title{font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:var(--dark);display:flex;align-items:center;gap:8px}
.pay-modal-title i{color:var(--gold)}
.pay-modal-close{width:30px;height:30px;border-radius:8px;border:none;background:var(--bg2);color:var(--muted);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.85rem}
.pay-modal-close:hover{background:var(--border);color:var(--dark)}
.mfield{display:flex;flex-direction:column;gap:5px;margin-bottom:14px}
.mfield label{font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.6px;color:var(--dark)}
.mfield input{padding:11px 13px;border:1.5px solid var(--border);border-radius:var(--radius-sm);font-family:'Inter',sans-serif;font-size:.88rem;color:var(--dark);background:var(--white);outline:none;transition:.2s}
.mfield input:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(200,169,110,.1)}
.upload-zone{border:2px dashed var(--border);border-radius:var(--radius-sm);padding:18px;text-align:center;cursor:pointer;transition:.2s;background:var(--bg)}
.upload-zone:hover{border-color:var(--gold);background:rgba(200,169,110,.04)}
.upload-zone i{font-size:1.8rem;color:var(--gold);display:block;margin-bottom:6px}
.upload-zone p{font-size:.82rem;color:var(--muted);font-weight:500}
.upload-zone span{font-size:.72rem;color:var(--muted)}
.upload-zone.uploaded{border-color:#22c55e;background:#f0fdf4}
.upload-zone.uploaded i{color:#22c55e}
.card-preview{background:linear-gradient(135deg,#1a1208,#2d2010);border-radius:14px;padding:20px;margin-bottom:16px;position:relative;overflow:hidden}
.card-preview::before{content:'';position:absolute;right:-20px;top:-20px;width:100px;height:100px;border-radius:50%;background:rgba(200,169,110,.1)}
.card-chip{width:36px;height:26px;background:linear-gradient(135deg,var(--gold),var(--gold-dark));border-radius:5px;margin-bottom:16px}
.card-num{font-family:'Playfair Display',serif;font-size:1.1rem;letter-spacing:3px;color:white;margin-bottom:12px}
.card-footer{display:flex;justify-content:space-between;align-items:flex-end}
.card-label{font-size:.62rem;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:1px}
.card-val{font-size:.85rem;color:white;font-weight:600}
.btn-payer{width:100%;padding:13px;background:var(--dark);color:white;border:none;border-radius:var(--radius-sm);font-family:'Inter',sans-serif;font-size:.9rem;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:.2s;margin-top:6px}
.btn-payer:hover{background:#2d2010;transform:translateY(-1px);box-shadow:0 6px 18px rgba(26,18,8,.2)}
.info-box{background:rgba(200,169,110,.08);border:1px solid var(--border);border-radius:var(--radius-sm);padding:12px 14px;margin-bottom:16px;font-size:.8rem;color:var(--dark);line-height:1.6;display:flex;align-items:flex-start;gap:8px}
.info-box i{color:var(--gold);flex-shrink:0;margin-top:1px}
.verification-info{display:flex;align-items:center;gap:10px;padding:12px 16px;background:#eff6ff;border-radius:var(--radius-sm);border:1px solid #bfdbfe}
.verification-info i{color:#1d4e89;font-size:1rem;flex-shrink:0}
.verification-info p{font-size:.8rem;color:#1d4e89;line-height:1.5}
.empty-state{text-align:center;padding:48px;color:var(--muted)}
.empty-state i{font-size:2.5rem;display:block;margin-bottom:12px;color:var(--border)}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;border-left:3px solid #22c55e;border-radius:var(--radius-sm);padding:12px 16px;margin-bottom:20px;display:flex;align-items:center;gap:8px;font-size:.85rem;color:#166534}
@media(max-width:768px){.stats-grid{grid-template-columns:repeat(2,1fr)}.methode-grid{grid-template-columns:1fr}.navbar-links{display:none}}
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
      <a href="emploi_temps.php" class="nav-link"><i class="fi fi-rr-calendar"></i> Emploi du temps</a>
      <a href="mes_cours.php" class="nav-link"><i class="fi fi-rr-book-open-cover"></i> Mes cours</a>
      <a href="paiements.php" class="nav-link active"><i class="fi fi-rr-coins"></i> Paiements</a>
      <a href="notifications.php" class="nav-link"><i class="fi fi-rr-bell"></i> Notifications</a>
    </div>
    <div class="navbar-right">
      <div class="etu-info">
        <div class="etu-ava"><?= strtoupper(substr($etu_nom,0,1)) ?></div>
        <div><span class="etu-nm"><?= htmlspecialchars($etu_nom) ?></span><span class="etu-rl"><?= htmlspecialchars($etu_niv) ?></span></div>
      </div>
      <a href="changer_mdp.php" class="btn-icon btn-key"><i class="fi fi-rr-key"></i></a>
      <a href="logout.php" class="btn-icon btn-logout"><i class="fi fi-rr-sign-out-alt"></i></a>
    </div>
  </div>
</nav>
 
<div class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">Mes Paiements</h1>
      <p class="page-sub"><i class="fi fi-rr-coins" style="color:var(--gold);margin-right:4px"></i>Suivi de vos frais de scolarité</p>
    </div>
  </div>
 
 
 
  <div class="stats-grid">
    <div class="stat-card" style="--accent:#22c55e"><div class="stat-icon" style="background:#f0fdf4"><i class="fi fi-rr-check-circle" style="color:#22c55e"></i></div><div><div class="stat-num"><?= number_format($total_paye,0,',',' ') ?> DA</div><div class="stat-label">Total payé</div></div></div>
    <div class="stat-card" style="--accent:#f59e0b"><div class="stat-icon" style="background:#fffbeb"><i class="fi fi-rr-clock" style="color:#f59e0b"></i></div><div><div class="stat-num"><?= number_format($total_du,0,',',' ') ?> DA</div><div class="stat-label">Reste à payer</div></div></div>
    <div class="stat-card" style="--accent:#ef4444"><div class="stat-icon" style="background:#fef2f2"><i class="fi fi-rr-exclamation" style="color:#ef4444"></i></div><div><div class="stat-num"><?= $count_retard ?></div><div class="stat-label">En retard</div></div></div>
    <div class="stat-card" style="--accent:#3b82f6"><div class="stat-icon" style="background:#eff6ff"><i class="fi fi-rr-hourglass" style="color:#3b82f6"></i></div><div><div class="stat-num"><?= $count_att ?></div><div class="stat-label">En attente</div></div></div>
  </div>
 
 
 
  <?php if(empty($paiements)): ?>
  <div class="empty-state"><i class="fi fi-rr-coins"></i><p>Aucun paiement enregistré pour votre compte.</p></div>
  <?php else: ?>
  <div class="paiements-list">
    <?php foreach($paiements as $p):
      $canPay = in_array($p['statut'],['en_attente','retard']);
      $isVerif = $p['statut']==='en_verification';
      $isPaid  = $p['statut']==='paye';
      $icoData=['Mensualité'=>['bg'=>'#eff6ff','color'=>'#1d4e89','ico'=>'fi-rr-calendar'],"Frais d'inscription"=>['bg'=>'#f0fdf4','color'=>'#166534','ico'=>'fi-rr-user-add'],'Frais de transport'=>['bg'=>'#fff7ed','color'=>'#ea580c','ico'=>'fi-rr-car'],'Frais de cantine'=>['bg'=>'#f5f3ff','color'=>'#5b21b6','ico'=>'fi-rr-restaurant']];
      $ico=$icoData[$p['type_paiement']]??['bg'=>'#f5f5f5','color'=>'#6b7280','ico'=>'fi-rr-coins'];
    ?>
    <div class="pai-card">
      <div class="pai-card-head">
        <div class="pai-info">
          <div class="pai-ico" style="background:<?= $ico['bg'] ?>"><i class="fi <?= $ico['ico'] ?>" style="color:<?= $ico['color'] ?>"></i></div>
          <div>
            <div class="pai-type"><?= htmlspecialchars($p['type_paiement']) ?></div>
            <div class="pai-periode"><i class="fi fi-rr-calendar" style="color:var(--gold)"></i><?= htmlspecialchars($p['mois'].' '.$p['annee']) ?></div>
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap">
          <div class="pai-montant"><?= number_format($p['montant'],0,',',' ') ?> <span>DA</span></div>
          <?php if($isPaid): ?><span class="badge paye"><i class="fi fi-rr-check"></i> Payé</span>
          <?php elseif($isVerif): ?><span class="badge en_verification"><i class="fi fi-rr-hourglass"></i> En vérification</span>
          <?php elseif($p['statut']==='retard'): ?><span class="badge retard"><i class="fi fi-rr-exclamation"></i> En retard</span>
          <?php else: ?><span class="badge en_attente"><i class="fi fi-rr-clock"></i> En attente</span>
          <?php endif; ?>
        </div>
      </div>
 
      <?php if($isVerif): ?>
      <div style="padding:12px 20px;border-top:1px solid var(--border);background:var(--bg)">
        <div class="verification-info"><i class="fi fi-rr-hourglass"></i><p>Votre paiement est en cours de vérification. Confirmé sous 24h.</p></div>
      </div>
 
      <?php elseif($canPay): ?>
      <div style="padding:12px 20px;border-top:1px solid var(--border);background:var(--bg)">
        <div style="display:flex;align-items:center;gap:8px;font-size:.82rem;color:var(--muted)">
          <i class="fi fi-rr-info" style="color:var(--gold)"></i>
          Veuillez contacter l'administration pour effectuer votre paiement.
        </div>
      </div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
 
<script>
</script>
</body>
</html>