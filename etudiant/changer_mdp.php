<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['etudiant'])) { header('Location: login.php'); exit; }
require '../db.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require '../PHPMailer/src/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$etu_id  = $_SESSION['etudiant'];
$etu_nom = $_SESSION['etudiant_nom'];
$success = '';
$error   = '';
$step    = $_SESSION['mdp_step'] ?? 1;

// Reset
if(isset($_GET['reset'])) {
  unset($_SESSION['mdp_code'], $_SESSION['mdp_nouveau'], $_SESSION['mdp_step'], $_SESSION['mdp_expiry']);
  header('Location: changer_mdp.php'); exit;
}

// RESEND code
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='resend') {
    $stmt = $pdo->prepare("SELECT * FROM eleves WHERE id=?");
    $stmt->execute([$etu_id]);
    $eleve = $stmt->fetch();
    $code = str_pad(rand(0,999999),6,'0',STR_PAD_LEFT);
    $_SESSION['mdp_code']   = $code;
    $_SESSION['mdp_expiry'] = time() + 60;
    $mail2 = new PHPMailer(true);
    try {
        $mail2->isSMTP(); $mail2->Host='smtp.gmail.com'; $mail2->SMTPAuth=true;
        $mail2->Username='a.c.academy220@gmail.com'; $mail2->Password='iswwvydzueimqoil';
        $mail2->SMTPSecure=PHPMailer::ENCRYPTION_SMTPS; $mail2->Port=465; $mail2->CharSet='UTF-8';
        $mail2->SMTPOptions=array('ssl'=>array('verify_peer'=>false,'verify_peer_name'=>false,'allow_self_signed'=>true));
        $mail2->setFrom('a.c.academy220@gmail.com','A&C Academy');
        $mail2->addAddress($eleve['email_login'], $eleve['prenom'].' '.$eleve['nom']);
        $mail2->isHTML(true);
        $mail2->Subject = 'Nouveau code — Changement de mot de passe';
        $mail2->Body = '<html><body style="font-family:Arial,sans-serif;background:#f5efe6;padding:16px"><div style="max-width:420px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #ddd0b8"><div style="background:#1a1208;padding:16px 20px;text-align:center"><div style="font-family:Georgia,serif;font-size:18px;font-weight:700;color:#c8a96e">A&C Academy</div></div><div style="padding:20px;text-align:center"><p style="font-size:13px;color:#1a1208;margin:0 0 12px">Voici votre nouveau code de confirmation :</p><div style="background:#f5efe6;border:2px dashed #ddd0b8;border-radius:10px;padding:14px;margin:0 0 10px"><div style="font-size:28px;font-weight:700;letter-spacing:8px;color:#1a1208;font-family:monospace">'.$code.'</div><div style="font-size:11px;color:#7a6a50;margin-top:6px">Valable <strong>1 minute</strong></div></div></div></div></body></html>';
        $mail2->send();
    } catch(Exception $e) {}
    header('Location: changer_mdp.php'); exit;
}

// ETAPE 1 — vérifier ancien mdp + envoyer code
if($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action']??'') === 'verify') {
    $ancien  = $_POST['ancien_mdp']  ?? '';
    $nouveau = $_POST['nouveau_mdp'] ?? '';
    $confirm = $_POST['confirm_mdp'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM eleves WHERE id=?");
    $stmt->execute([$etu_id]);
    $eleve = $stmt->fetch();

    if(!password_verify($ancien, $eleve['password_login'])) {
        $error = 'Ancien mot de passe incorrect.';
    } elseif(strlen($nouveau) < 6) {
        $error = 'Le nouveau mot de passe doit contenir au moins 6 caractères.';
    } elseif($nouveau !== $confirm) {
        $error = 'Les deux nouveaux mots de passe ne correspondent pas.';
    } else {
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $_SESSION['mdp_code']    = $code;
        $_SESSION['mdp_nouveau'] = $nouveau;
        $_SESSION['mdp_step']    = 2;
        $_SESSION['mdp_expiry']  = time() + 60;

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'a.c.academy220@gmail.com';
            $mail->Password   = 'iswwvydzueimqoil';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->SMTPOptions=array('ssl'=>array('verify_peer'=>false,'verify_peer_name'=>false,'allow_self_signed'=>true));
            $mail->CharSet    = 'UTF-8';
            $mail->setFrom('a.c.academy220@gmail.com', 'A&C Academy');
            $mail->addAddress($eleve['email_login'], $eleve['prenom'].' '.$eleve['nom']);
            $mail->isHTML(true);
            $mail->Subject = 'Code de confirmation — Changement de mot de passe';
            $mail->Body = '
<!DOCTYPE html><html><head><meta charset="UTF-8"/></head>
<body style="margin:0;padding:0;background:#f5efe6;font-family:Inter,sans-serif">
<table width="100%" cellpadding="0" cellspacing="0">
<tr><td align="center" style="padding:40px 20px">
<table width="520" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:16px;border:1px solid #ddd0b8;overflow:hidden">
  <tr><td style="background:#1a1208;padding:28px 32px;text-align:center">
    <div style="font-family:Georgia,serif;font-size:22px;font-weight:700;color:#c8a96e;letter-spacing:1px">A&C Academy</div>
    <div style="font-size:11px;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:2px;margin-top:4px">Espace Étudiant</div>
  </td></tr>
  <tr><td style="padding:36px 32px;text-align:center">
    <div style="width:56px;height:56px;background:rgba(200,169,110,.1);border-radius:14px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:20px">
      <span style="font-size:28px">🔑</span>
    </div>
    <h2 style="font-family:Georgia,serif;font-size:20px;font-weight:700;color:#1a1208;margin:0 0 8px">Code de confirmation</h2>
    <p style="font-size:14px;color:#7a6a50;margin:0 0 28px">Bonjour <strong style="color:#1a1208">'.$eleve['prenom'].'</strong>, voici votre code :</p>
    <div style="background:#f5efe6;border:2px dashed #ddd0b8;border-radius:14px;padding:24px;margin:0 0 24px">
      <div style="font-size:42px;font-weight:700;letter-spacing:12px;color:#1a1208;font-family:monospace">'.$code.'</div>
      <div style="font-size:12px;color:#7a6a50;margin-top:8px">Ce code est valable <strong>1 minute</strong></div>
    </div>
    <p style="font-size:13px;color:#9b8b6e;margin:0">Si vous n\'avez pas demandé ce changement, ignorez cet email.</p>
  </td></tr>
  <tr><td style="background:#f5efe6;padding:16px 32px;text-align:center;border-top:1px solid #ddd0b8">
    <div style="font-size:11px;color:#9b8b6e">© 2025 A&C Academy — Sidi Bel Abbés</div>
  </td></tr>
</table></td></tr></table>
</body></html>';
            $mail->send();
            $step = 2;
        } catch(Exception $e) {
            $error = 'Erreur envoi email : '.$mail->ErrorInfo;
            $_SESSION['mdp_step'] = 1;
            $step = 1;
        }
    }
}

// ETAPE 2 — vérifier code et changer mdp
if($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action']??'') === 'confirm') {
    $code_saisi = trim($_POST['code'] ?? '');
    if(time() > ($_SESSION['mdp_expiry'] ?? 0)) {
        $error = 'Code expiré. Veuillez recommencer.';
        $_SESSION['mdp_step'] = 1;
        $step = 1;
    } elseif($code_saisi !== ($_SESSION['mdp_code'] ?? '')) {
        $error = 'Code incorrect. Vérifiez votre email.';
        $step = 2;
    } else {
        $hash = password_hash($_SESSION['mdp_nouveau'], PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE eleves SET password_login=? WHERE id=?")->execute([$hash, $etu_id]);
        unset($_SESSION['mdp_code'], $_SESSION['mdp_nouveau'], $_SESSION['mdp_step'], $_SESSION['mdp_expiry']);
        $success = 'Mot de passe modifié avec succès !';
        $step = 1;
    }
}

$step = $_SESSION['mdp_step'] ?? 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Changer mot de passe — Espace Étudiant</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#f5efe6;--gold:#c8a96e;--gold-dark:#a07840;--dark:#1a1208;--muted:#7a6a50;--border:#ddd0b8;--white:#fff;--radius:14px;--shadow-sm:0 2px 8px rgba(26,18,8,.06)}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--dark);min-height:100vh;padding-top:72px}
.navbar{position:fixed;top:0;left:0;right:0;height:72px;background:var(--dark);z-index:1000;box-shadow:0 2px 20px rgba(0,0,0,.3)}
.navbar-inner{max-width:1200px;margin:0 auto;height:100%;display:flex;align-items:center;padding:0 24px;gap:8px}
.navbar-brand{display:flex;align-items:center;gap:12px;text-decoration:none}
.brand-logo{height:40px;filter:brightness(0) invert(1);opacity:.9}
.brand-text{display:flex;flex-direction:column}
.brand-name{font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;color:white;line-height:1.1}
.brand-sub{font-size:.6rem;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:1.5px}
.navbar-right{display:flex;align-items:center;gap:8px;margin-left:auto}
.etu-info{display:flex;align-items:center;gap:8px;padding:6px 12px;background:rgba(255,255,255,.04);border-radius:9px}
.etu-ava{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:.9rem;font-weight:700;color:white}
.etu-nm{font-size:.8rem;font-weight:600;color:white}
.btn-icon{width:38px;height:38px;border-radius:9px;display:flex;align-items:center;justify-content:center;text-decoration:none;transition:.2s;border:1px solid transparent}
.btn-key{background:rgba(200,169,110,.15);border-color:rgba(200,169,110,.25);color:var(--gold)}
.btn-key:hover{background:rgba(200,169,110,.25)}
.btn-logout{background:rgba(239,68,68,.08);border-color:rgba(239,68,68,.15);color:rgba(239,68,68,.7)}
.btn-logout:hover{background:rgba(239,68,68,.15);color:#ef4444}
.page{max-width:500px;margin:0 auto;padding:40px 24px}
.back-link{display:inline-flex;align-items:center;gap:6px;color:var(--muted);font-size:.82rem;text-decoration:none;margin-bottom:24px;transition:.2s}
.back-link:hover{color:var(--dark)}
.steps{display:flex;align-items:center;margin-bottom:28px}
.step{display:flex;align-items:center;gap:8px;flex:1}
.step-num{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;flex-shrink:0;transition:.3s}
.step.done .step-num{background:var(--dark);color:white}
.step.active .step-num{background:var(--gold);color:white}
.step.pending .step-num{background:var(--border);color:var(--muted)}
.step-label{font-size:.75rem;font-weight:600;color:var(--muted)}
.step.active .step-label{color:var(--dark)}
.step-line{flex:1;height:2px;background:var(--border);margin:0 8px}
.step-line.done{background:var(--dark)}
.card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden}
.card-head{padding:22px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:14px}
.card-head-ico{width:46px;height:46px;border-radius:13px;background:rgba(200,169,110,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.card-head-ico i{font-size:1.2rem;color:var(--gold)}
.card-head h2{font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:var(--dark)}
.card-head p{font-size:.75rem;color:var(--muted);margin-top:2px}
.card-body{padding:24px}
.alert{padding:12px 14px;border-radius:10px;margin-bottom:20px;font-size:.83rem;display:flex;align-items:center;gap:8px}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;border-left:3px solid #22c55e}
.alert-error{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;border-left:3px solid #ef4444;animation:shake .4s ease}
@keyframes shake{0%,100%{transform:translateX(0)}20%{transform:translateX(-5px)}40%{transform:translateX(5px)}60%{transform:translateX(-3px)}80%{transform:translateX(3px)}}
.form-field{margin-bottom:18px}
.form-field label{display:block;font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.8px;color:var(--dark);margin-bottom:8px}
.input-wrap{position:relative;display:flex;align-items:center}
.input-wrap .ico{position:absolute;left:14px;font-size:.9rem;color:var(--gold);pointer-events:none;z-index:1}
.form-field input{width:100%;padding:12px 42px;border:1.5px solid var(--border);border-radius:10px;font-family:'Inter',sans-serif;font-size:.9rem;color:var(--dark);background:var(--bg);outline:none;transition:all .2s}
.form-field input:focus{border-color:var(--gold);background:white;box-shadow:0 0 0 3px rgba(200,169,110,.1)}
.eye-btn{position:absolute;right:12px;background:none;border:none;cursor:pointer;color:var(--muted);padding:4px;display:flex;align-items:center;transition:.2s}
.eye-btn:hover{color:var(--gold)}
.code-input-wrap{display:flex;gap:10px;justify-content:center;margin:8px 0 20px}
.code-input-wrap input{width:52px;height:58px;text-align:center;font-size:1.4rem;font-weight:700;font-family:'Playfair Display',serif;border:2px solid var(--border);border-radius:12px;background:var(--bg);color:var(--dark);outline:none;transition:.2s;padding:0}
.code-input-wrap input:focus{border-color:var(--gold);background:white;box-shadow:0 0 0 3px rgba(200,169,110,.1)}
.email-hint{text-align:center;font-size:.78rem;color:var(--muted);margin-bottom:20px;display:flex;align-items:center;justify-content:center;gap:6px}
.btn-submit{width:100%;padding:13px;background:var(--dark);color:white;border:none;border-radius:10px;font-family:'Inter',sans-serif;font-size:.9rem;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all .2s;margin-top:8px}
.btn-submit:hover{background:#2d2010;transform:translateY(-1px);box-shadow:0 6px 20px rgba(26,18,8,.15)}
.btn-back{width:100%;padding:11px;background:transparent;color:var(--muted);border:1.5px solid var(--border);border-radius:10px;font-family:'Inter',sans-serif;font-size:.85rem;font-weight:500;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:.2s;margin-top:10px;text-decoration:none}
.btn-back:hover{border-color:var(--dark);color:var(--dark)}
.rules{background:var(--bg);border-radius:9px;padding:13px 16px;margin-top:16px}
.rules p{font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.6px;color:var(--muted);margin-bottom:8px}
.rules ul{list-style:none;display:flex;flex-direction:column;gap:5px}
.rules li{font-size:.78rem;color:var(--muted);display:flex;align-items:center;gap:7px}
.rules li i{font-size:.72rem;color:var(--gold)}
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
    <div class="navbar-right">
      <div class="etu-info">
        <div class="etu-ava"><?= strtoupper(substr($etu_nom,0,1)) ?></div>
        <span class="etu-nm"><?= htmlspecialchars($etu_nom) ?></span>
      </div>
      <a href="changer_mdp.php" class="btn-icon btn-key" title="Changer mot de passe"><i class="fi fi-rr-key"></i></a>
      <a href="logout.php" class="btn-icon btn-logout" title="Déconnexion"><i class="fi fi-rr-sign-out-alt"></i></a>
    </div>
  </div>
</nav>

<div class="page">
  <a href="dashboard.php" class="back-link"><i class="fi fi-rr-arrow-left"></i> Retour au dashboard</a>

  <div class="steps">
    <div class="step <?= $step>=1?($step>1?'done':'active'):'pending' ?>">
      <div class="step-num"><?= $step>1?'✓':'1' ?></div>
      <div class="step-label">Vérification</div>
    </div>
    <div class="step-line <?= $step>1?'done':'' ?>"></div>
    <div class="step <?= $step>=2?'active':'pending' ?>">
      <div class="step-num">2</div>
      <div class="step-label">Confirmation</div>
    </div>
  </div>

  <div class="card">
    <?php if($step == 1): ?>
    <div class="card-head">
      <div class="card-head-ico"><i class="fi fi-rr-key"></i></div>
      <div>
        <h2>Changer le mot de passe</h2>
        <p>Entrez votre ancien et nouveau mot de passe</p>
      </div>
    </div>
    <div class="card-body">
      <?php if($success): ?>
      <div class="alert alert-success"><i class="fi fi-rr-check-circle"></i><?= $success ?></div>
      <?php endif; ?>
      <?php if($error): ?>
      <div class="alert alert-error"><i class="fi fi-rr-exclamation"></i><?= $error ?></div>
      <?php endif; ?>
      <form method="POST">
        <input type="hidden" name="action" value="verify"/>
        <div class="form-field">
          <label>Ancien mot de passe</label>
          <div class="input-wrap">
            <i class="fi fi-rr-lock ico"></i>
            <input type="password" name="ancien_mdp" id="p1" placeholder="••••••••" required/>
            <button type="button" class="eye-btn" onclick="toggleEye('p1','e1')"><i class="fi fi-rr-eye" id="e1"></i></button>
          </div>
        </div>
        <div class="form-field">
          <label>Nouveau mot de passe</label>
          <div class="input-wrap">
            <i class="fi fi-rr-lock ico"></i>
            <input type="password" name="nouveau_mdp" id="p2" placeholder="••••••••" required/>
            <button type="button" class="eye-btn" onclick="toggleEye('p2','e2')"><i class="fi fi-rr-eye" id="e2"></i></button>
          </div>
        </div>
        <div class="form-field">
          <label>Confirmer le nouveau mot de passe</label>
          <div class="input-wrap">
            <i class="fi fi-rr-lock ico"></i>
            <input type="password" name="confirm_mdp" id="p3" placeholder="••••••••" required/>
            <button type="button" class="eye-btn" onclick="toggleEye('p3','e3')"><i class="fi fi-rr-eye" id="e3"></i></button>
          </div>
        </div>
        <button type="submit" class="btn-submit"><i class="fi fi-rr-arrow-right"></i> Continuer</button>
      </form>
      <div class="rules">
        <p>Règles du mot de passe</p>
        <ul>
          <li><i class="fi fi-rr-check"></i> Au moins 6 caractères</li>
          <li><i class="fi fi-rr-check"></i> Mélangez lettres et chiffres</li>
          <li><i class="fi fi-rr-check"></i> Ne partagez jamais votre mot de passe</li>
        </ul>
      </div>
    </div>

    <?php else: ?>
    <div class="card-head">
      <div class="card-head-ico"><i class="fi fi-rr-envelope"></i></div>
      <div>
        <h2>Code de confirmation</h2>
        <p>Un code a été envoyé à votre adresse email</p>
      </div>
    </div>
    <div class="card-body">
      <?php if($error): ?>
      <div class="alert alert-error"><i class="fi fi-rr-exclamation"></i><?= $error ?></div>
      <?php endif; ?>
      <div class="email-hint"><i class="fi fi-rr-envelope" style="color:var(--gold)"></i> Vérifiez votre boîte mail — code valable 10 min</div>
      <form method="POST" id="codeForm">
        <input type="hidden" name="action" value="confirm"/>
        <input type="hidden" name="code" id="codeHidden"/>
        <div class="code-input-wrap">
          <input type="text" maxlength="1" class="code-digit" inputmode="numeric" autocomplete="off"/>
          <input type="text" maxlength="1" class="code-digit" inputmode="numeric" autocomplete="off"/>
          <input type="text" maxlength="1" class="code-digit" inputmode="numeric" autocomplete="off"/>
          <input type="text" maxlength="1" class="code-digit" inputmode="numeric" autocomplete="off"/>
          <input type="text" maxlength="1" class="code-digit" inputmode="numeric" autocomplete="off"/>
          <input type="text" maxlength="1" class="code-digit" inputmode="numeric" autocomplete="off"/>
        </div>
        <button type="submit" class="btn-submit"><i class="fi fi-rr-check"></i> Confirmer le changement</button>
      </form>
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-top:4px">
        <a href="changer_mdp.php?reset=1" class="btn-back"><i class="fi fi-rr-arrow-left"></i> Recommencer</a>
        <form method="POST">
          <input type="hidden" name="action" value="resend"/>
          <button type="submit" id="resendBtn" class="btn-back" style="border:1.5px solid var(--border);padding:8px 14px;border-radius:10px;background:white;cursor:pointer;display:flex;align-items:center;gap:6px;font-family:Inter,sans-serif;font-size:.82rem;color:var(--muted)" disabled>
            <i class="fi fi-rr-refresh"></i> Renvoyer <span id="timer" style="color:var(--gold)">(60s)</span>
          </button>
        </form>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<script>
// Countdown timer
let timerVal = 60;
const timerEl = document.getElementById('timer');
const resendBtn = document.getElementById('resendBtn');
if(timerEl && resendBtn) {
  const interval = setInterval(() => {
    timerVal--;
    timerEl.textContent = '(' + timerVal + 's)';
    if(timerVal <= 0) {
      clearInterval(interval);
      timerEl.textContent = '';
      resendBtn.disabled = false;
      resendBtn.style.opacity = '1';
      resendBtn.style.color = 'var(--dark)';
    }
  }, 1000);
}

function toggleEye(inputId, iconId) {
  const p = document.getElementById(inputId);
  const i = document.getElementById(iconId);
  p.type = p.type === 'password' ? 'text' : 'password';
  i.className = p.type === 'password' ? 'fi fi-rr-eye' : 'fi fi-rr-eye-crossed';
}
const digits = document.querySelectorAll('.code-digit');
digits.forEach((d, i) => {
  d.addEventListener('input', () => {
    d.value = d.value.replace(/[^0-9]/g, '');
    if(d.value && i < digits.length - 1) digits[i+1].focus();
    updateHidden();
  });
  d.addEventListener('keydown', e => {
    if(e.key === 'Backspace' && !d.value && i > 0) digits[i-1].focus();
  });
  d.addEventListener('paste', e => {
    e.preventDefault();
    const txt = e.clipboardData.getData('text').replace(/[^0-9]/g,'').slice(0,6);
    txt.split('').forEach((c,j) => { if(digits[j]) digits[j].value = c; });
    if(digits[Math.min(txt.length, digits.length-1)]) digits[Math.min(txt.length, digits.length-1)].focus();
    updateHidden();
  });
});
function updateHidden() {
  document.getElementById('codeHidden').value = Array.from(digits).map(d=>d.value).join('');
}
document.getElementById('codeForm')?.addEventListener('submit', e => {
  const code = Array.from(digits).map(d=>d.value).join('');
  if(code.length < 6) { e.preventDefault(); alert('Entrez les 6 chiffres du code.'); return; }
  document.getElementById('codeHidden').value = code;
});
</script>
</body>
</html>