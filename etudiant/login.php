<?php
session_save_path('../sessions');
session_start();
if(isset($_SESSION['etudiant'])) { header('Location: dashboard.php'); exit; }

require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require '../PHPMailer/src/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$error = '';
$step  = $_SESSION['login_step'] ?? 1;

function sendCode($mail_obj, $to_email, $to_name, $code, $subject_ar, $body_intro) {
    $mail_obj->isSMTP(); $mail_obj->Host='smtp.gmail.com'; $mail_obj->SMTPAuth=true;
    $mail_obj->Username='a.c.academy220@gmail.com'; $mail_obj->Password='iswwvydzueimqoil';
    $mail_obj->SMTPSecure=PHPMailer::ENCRYPTION_STARTTLS; $mail_obj->Port=587;
    $mail_obj->SMTPOptions=array('ssl'=>array('verify_peer'=>false,'verify_peer_name'=>false,'allow_self_signed'=>true));
    $mail_obj->CharSet='UTF-8';
    $mail_obj->setFrom('a.c.academy220@gmail.com','A&C Academy');
    $mail_obj->addAddress($to_email, $to_name);
    $mail_obj->isHTML(true);
    $mail_obj->Subject = $subject_ar;
    $mail_obj->Body = '<!DOCTYPE html><html><head><meta charset="UTF-8"/></head>
<body style="margin:0;padding:0;background:#f5efe6;font-family:Arial,sans-serif;direction:rtl">
<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:16px 8px">
<table width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;background:#fff;border-radius:12px;border:1px solid #ddd0b8;overflow:hidden">
<tr><td style="background:#1a1208;padding:16px 20px;text-align:center">
  <div style="font-family:Georgia,serif;font-size:22px;font-weight:700;color:#c8a96e">A&C Academy</div>
</td></tr>
<tr><td style="padding:16px 18px;text-align:center;direction:rtl">
  <p style="font-size:13px;font-weight:700;color:#1a1208;margin:0 0 10px;">'.$body_intro.'</p>
  <div style="background:#f5efe6;border:2px dashed #ddd0b8;border-radius:14px;padding:14px;margin:0 0 14px">
    <div style="font-size:32px;font-weight:700;letter-spacing:10px;color:#1a1208;font-family:monospace">'.$code.'</div>
    <div style="font-size:12px;color:#7a6a50;margin-top:8px">صالح لمدة <strong>دقيقة واحدة</strong></div>
  </div>
  <p style="font-size:13px;color:#9b8b6e;margin:0;">إذا لم تطلب هذا، يرجى تجاهل هذا البريد.</p>
</td></tr>
<tr><td style="background:#f5efe6;padding:12px;text-align:center;border-top:1px solid #ddd0b8">
  <div style="font-size:11px;color:#9b8b6e">© 2026 A&C Academy — سيدي بلعباس</div>
</td></tr>
</table></td></tr></table></body></html>';
    $mail_obj->send();
}

// Toujours nettoyer forgot si pas en mode forgot
if(($_GET['mode']??'')!=='forgot' && !in_array($_POST['action']??'',['forgot_email','forgot_code','forgot_reset','forgot_resend'])) {
    unset($_SESSION['forgot_step'],$_SESSION['forgot_code'],
          $_SESSION['forgot_expiry'],$_SESSION['forgot_eleve_id'],$_SESSION['forgot_email']);
}

if(isset($_GET['reset'])) {
    unset($_SESSION['login_step'],$_SESSION['login_code'],$_SESSION['login_expiry'],
          $_SESSION['login_eleve_id'],$_SESSION['forgot_step'],$_SESSION['forgot_email'],
          $_SESSION['forgot_code'],$_SESSION['forgot_expiry'],$_SESSION['forgot_eleve_id']);
    header('Location: login.php'); exit;
}

// ── RESEND login code ─────────────────────────────────────────────────────
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='resend') {
    if(isset($_SESSION['login_eleve_id'])) {
        require '../db.php';
        $eleve=$pdo->prepare("SELECT * FROM eleves WHERE id=?");
        $eleve->execute([$_SESSION['login_eleve_id']]);
        $eleve=$eleve->fetch();
        $code=str_pad(rand(0,999999),6,'0',STR_PAD_LEFT);
        $_SESSION['login_code']=$code; $_SESSION['login_expiry']=time()+60;
        try { sendCode(new PHPMailer(true),$eleve['email_login'],$eleve['prenom'].' '.$eleve['nom'],$code,'رمز التأكيد الجديد — A&C Academy','رمز التأكيد الجديد'); } catch(Exception $e){}
    }
    header('Location: login.php'); exit;
}

// ── FORGOT : step 1 — saisir email ───────────────────────────────────────
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='forgot_email') {
    require '../db.php';
    $email = trim($_POST['email_forgot']??'');
    $eleve = $pdo->prepare("SELECT * FROM eleves WHERE email_login=? AND statut='actif'");
    $eleve->execute([$email]);
    $eleve = $eleve->fetch();
    if($eleve) {
        $code=str_pad(rand(0,999999),6,'0',STR_PAD_LEFT);
        $_SESSION['forgot_step']=2;
        $_SESSION['forgot_code']=$code;
        $_SESSION['forgot_expiry']=time()+60;
        $_SESSION['forgot_eleve_id']=$eleve['id'];
        $_SESSION['forgot_email']=$email;
        try { sendCode(new PHPMailer(true),$email,$eleve['prenom'].' '.$eleve['nom'],$code,'رمز إعادة تعيين كلمة المرور — A&C Academy','أهلاً، إليك رمز إعادة تعيين كلمة المرور'); } catch(Exception $e){}
        header('Location: login.php?mode=forgot'); exit;
    } else {
        $error='Aucun compte trouvé avec cet email.';
        $step='forgot1';
    }
}

// ── FORGOT : step 2 — vérifier code ──────────────────────────────────────
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='forgot_code') {
    $code_saisi=trim($_POST['code']??'');
    if(time()>($_SESSION['forgot_expiry']??0)) {
        $error='Code expiré.';
        unset($_SESSION['forgot_step'],$_SESSION['forgot_code'],$_SESSION['forgot_expiry']);
        $step='forgot1';
    } elseif($code_saisi!==($_SESSION['forgot_code']??'')) {
        $error='Code incorrect.'; $step='forgot2';
    } else {
        $_SESSION['forgot_step']=3;
        header('Location: login.php?mode=forgot'); exit;
    }
}

// ── FORGOT : step 3 — nouveau mot de passe ───────────────────────────────
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='forgot_reset') {
    require '../db.php';
    $pwd1=trim($_POST['new_password']??'');
    $pwd2=trim($_POST['confirm_password']??'');
    if(strlen($pwd1)<6) {
        $error='Le mot de passe doit contenir au moins 6 caractères.'; $step='forgot3';
    } elseif($pwd1!==$pwd2) {
        $error='Les mots de passe ne correspondent pas.'; $step='forgot3';
    } else {
        $hash=password_hash($pwd1, PASSWORD_BCRYPT);
        $pdo->prepare("UPDATE eleves SET password_login=? WHERE id=?")->execute([$hash,$_SESSION['forgot_eleve_id']]);
        unset($_SESSION['forgot_step'],$_SESSION['forgot_code'],$_SESSION['forgot_expiry'],
              $_SESSION['forgot_eleve_id'],$_SESSION['forgot_email']);
        header('Location: login.php?success_reset=1'); exit;
    }
}

// ── FORGOT resend ─────────────────────────────────────────────────────────
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='forgot_resend') {
    if(isset($_SESSION['forgot_eleve_id'])) {
        require '../db.php';
        $eleve=$pdo->prepare("SELECT * FROM eleves WHERE id=?");
        $eleve->execute([$_SESSION['forgot_eleve_id']]);
        $eleve=$eleve->fetch();
        $code=str_pad(rand(0,999999),6,'0',STR_PAD_LEFT);
        $_SESSION['forgot_code']=$code; $_SESSION['forgot_expiry']=time()+60;
        try { sendCode(new PHPMailer(true),$eleve['email_login'],$eleve['prenom'].' '.$eleve['nom'],$code,'رمز إعادة تعيين كلمة المرور — A&C Academy','رمز التأكيد الجديد'); } catch(Exception $e){}
    }
    header('Location: login.php?mode=forgot'); exit;
}

// ── LOGIN step 1 ──────────────────────────────────────────────────────────
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='login') {
    require '../db.php';
    $stmt=$pdo->prepare("SELECT * FROM eleves WHERE email_login=? AND statut='actif'");
    $stmt->execute([$_POST['email']]);
    $eleve=$stmt->fetch();
    if($eleve && password_verify($_POST['password'],$eleve['password_login'])) {
        if($eleve['premier_login']==1) {
            $code=str_pad(rand(0,999999),6,'0',STR_PAD_LEFT);
            $_SESSION['login_step']=2;
            $_SESSION['login_code']=$code;
            $_SESSION['login_expiry']=time()+60;
            $_SESSION['login_eleve_id']=$eleve['id'];
            try { sendCode(new PHPMailer(true),$eleve['email_login'],$eleve['prenom'].' '.$eleve['nom'],$code,'مرحباً بانضمامكم — رمز التأكيد','أهلاً '.$eleve['prenom'].' '.$eleve['nom'].'، مرحباً بكم في أكاديميتنا'); } catch(Exception $e){ $error='Erreur envoi email : '.$e->getMessage(); $_SESSION['login_step']=1; $step=1; }
            if(!$error) $step=2;
        } else {
            $_SESSION['etudiant']=$eleve['id'];
            $_SESSION['etudiant_nom']=$eleve['nom'].' '.$eleve['prenom'];
            $_SESSION['etudiant_niveau']=$eleve['niveau'];
            $_SESSION['etudiant_profil']=$eleve['profil'];
            header('Location: dashboard.php'); exit;
        }
    } else { $error='Identifiants incorrects !'; }
}

// ── LOGIN step 2 ──────────────────────────────────────────────────────────
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='confirm') {
    require '../db.php';
    $code_saisi=trim($_POST['code']??'');
    if(time()>($_SESSION['login_expiry']??0)) {
        $error='Code expiré.';
        unset($_SESSION['login_step'],$_SESSION['login_code'],$_SESSION['login_expiry'],$_SESSION['login_eleve_id']);
        $step=1;
    } elseif($code_saisi!==($_SESSION['login_code']??'')) {
        $error='Code incorrect.'; $step=2;
    } else {
        $id=$_SESSION['login_eleve_id'];
        $eleve=$pdo->prepare("SELECT * FROM eleves WHERE id=?");
        $eleve->execute([$id]); $eleve=$eleve->fetch();
        $pdo->prepare("UPDATE eleves SET premier_login=0 WHERE id=?")->execute([$id]);
        unset($_SESSION['login_step'],$_SESSION['login_code'],$_SESSION['login_expiry'],$_SESSION['login_eleve_id']);
        $_SESSION['etudiant']=$eleve['id'];
        $_SESSION['etudiant_nom']=$eleve['nom'].' '.$eleve['prenom'];
        $_SESSION['etudiant_niveau']=$eleve['niveau'];
        $_SESSION['etudiant_profil']=$eleve['profil'];
        header('Location: dashboard.php'); exit;
    }
}

// ── Determine display mode ────────────────────────────────────────────────
$mode = $_GET['mode'] ?? 'login';
$forgot_step = $_SESSION['forgot_step'] ?? 0;
$login_step = $_SESSION['login_step'] ?? 0;

if($login_step == 2) {
    $step = 2;
} elseif($mode === 'forgot') {
    if($forgot_step == 3) $step = 'forgot3';
    elseif($forgot_step == 2) $step = 'forgot2';
    else $step = 'forgot1';
} else {
    $step = 1;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Espace Étudiant — A&C Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;font-family:'Inter',sans-serif;overflow:hidden}
body{display:flex;height:100vh;background:#f5efe6}
.left-side{width:50%;background:#f5efe6;display:flex;flex-direction:column;justify-content:center;padding:80px 72px;position:relative;z-index:1;overflow-y:auto}
.left-side::after{content:'';position:absolute;right:0;top:10%;bottom:10%;width:1px;background:linear-gradient(to bottom,transparent,rgba(200,169,110,.35),transparent)}
.welcome-text{font-family:'Playfair Display',serif;font-size:2.8rem;font-weight:700;color:#1a1208;line-height:1.1;margin-bottom:8px}
.welcome-text span{color:#c8a96e}
.welcome-sub{font-size:.85rem;color:#7a6a50;margin-bottom:36px}
.error-box{background:#fef2f2;border:1px solid #fecaca;border-left:3px solid #dc2626;border-radius:10px;padding:11px 14px;margin-bottom:20px;display:flex;align-items:center;gap:8px;font-size:.83rem;color:#dc2626;animation:shake .4s ease}
.success-box{background:#f0fdf4;border:1px solid #bbf7d0;border-left:3px solid #22c55e;border-radius:10px;padding:11px 14px;margin-bottom:20px;display:flex;align-items:center;gap:8px;font-size:.83rem;color:#166534}
@keyframes shake{0%,100%{transform:translateX(0)}20%{transform:translateX(-6px)}40%{transform:translateX(6px)}60%{transform:translateX(-3px)}80%{transform:translateX(3px)}}
.form-field{margin-bottom:20px}
.form-field label{display:block;font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.8px;color:#3d3020;margin-bottom:8px}
.input-wrap{position:relative;display:flex;align-items:center}
.input-wrap .ico{position:absolute;left:14px;font-size:.95rem;color:#c8a96e;pointer-events:none;z-index:1}
.form-field input{width:100%;padding:13px 14px 13px 42px;border:1.5px solid #ddd0b8;border-radius:12px;font-family:'Inter',sans-serif;font-size:.92rem;color:#1a1208;background:white;outline:none;transition:all .25s;box-shadow:0 2px 6px rgba(26,18,8,.04)}
.form-field input:focus{border-color:#c8a96e;box-shadow:0 0 0 4px rgba(200,169,110,.12)}
.form-field input::placeholder{color:#bbb;font-size:.88rem}
.eye-btn{position:absolute;right:12px;background:none;border:none;cursor:pointer;color:#7a6a50;padding:4px;transition:.2s;display:flex;align-items:center}
.eye-btn:hover{color:#c8a96e}
.btn-login{width:100%;padding:14px;margin-top:8px;background:#1a1208;color:white;border:none;border-radius:12px;font-family:'Inter',sans-serif;font-size:.92rem;font-weight:600;cursor:pointer;letter-spacing:.3px;display:flex;align-items:center;justify-content:center;gap:8px;transition:all .25s}
.btn-login:hover{transform:translateY(-2px);box-shadow:0 10px 28px rgba(26,18,8,.22)}
.forgot-link{display:block;text-align:right;font-size:.75rem;color:#c8a96e;text-decoration:none;margin-top:8px;font-weight:500}
.forgot-link:hover{color:#a07840}
.form-footer{margin-top:24px;text-align:center;font-size:.75rem;color:#9b8b6e}
.form-footer a{color:#c8a96e;text-decoration:none;font-weight:500}
.code-title{font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:#1a1208;margin-bottom:6px}
.code-sub{font-size:.85rem;color:#7a6a50;margin-bottom:28px;line-height:1.6}
.code-input-wrap{display:flex;gap:10px;justify-content:flex-start;margin:8px 0 20px}
.code-input-wrap input{width:52px;height:58px;text-align:center;font-size:1.4rem;font-weight:700;font-family:'Playfair Display',serif;border:2px solid #ddd0b8;border-radius:12px;background:white;color:#1a1208;outline:none;transition:.2s;padding:0}
.code-input-wrap input:focus{border-color:#c8a96e;box-shadow:0 0 0 3px rgba(200,169,110,.1)}
.btn-back{display:inline-flex;align-items:center;gap:6px;color:#7a6a50;font-size:.82rem;text-decoration:none;margin-top:14px;transition:.2s;background:none;border:none;cursor:pointer;font-family:'Inter',sans-serif}
.btn-back:hover{color:#1a1208}
.right-side{width:50%;background:#f5efe6;display:flex;flex-direction:column;align-items:center;justify-content:center;position:relative;overflow:hidden;padding:40px}
.right-side::before{content:'';position:absolute;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(200,169,110,.1) 0%,transparent 70%);top:50%;left:50%;transform:translate(-50%,-50%);pointer-events:none}
.logo-container{position:relative;z-index:2;display:flex;flex-direction:column;align-items:center;gap:28px}
.logo-ring{width:300px;height:300px;border-radius:50%;border:1px solid rgba(200,169,110,.2);display:flex;align-items:center;justify-content:center;background:radial-gradient(circle,rgba(200,169,110,.06) 0%,transparent 70%)}
.logo-img{width:250px;height:250px;object-fit:contain;filter:drop-shadow(0 8px 24px rgba(26,18,8,.15))}
.academy-brand{text-align:center}
.academy-brand h2{font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:#1a1208;margin-bottom:4px}
.academy-brand p{font-size:.75rem;color:#c8a96e;text-transform:uppercase;letter-spacing:2px}
.copyright{position:absolute;bottom:24px;font-size:.7rem;color:#9b8b6e}
.pwd-strength{height:3px;border-radius:2px;margin-top:6px;transition:.3s;background:#ddd0b8}
@media(max-width:768px){body{flex-direction:column;overflow:auto}.left-side,.right-side{width:100%}.right-side{min-height:250px}.left-side::after{display:none}.logo-ring{width:180px;height:180px}.logo-img{width:150px;height:150px}.code-input-wrap{justify-content:center}}
</style>
</head>
<body>
<div class="left-side">

<?php if(isset($_GET['success_reset'])): ?>
  <div class="welcome-text">Espace<br><span>Étudiant</span></div>
  <p class="welcome-sub">Connectez-vous pour accéder à votre espace</p>
  <div class="success-box"><i class="fi fi-rr-check-circle"></i> Mot de passe modifié avec succès ! Vous pouvez maintenant vous connecter.</div>
  <a href="login.php" class="btn-login" style="text-decoration:none;margin-top:8px"><i class="fi fi-rr-sign-in-alt"></i> Se connecter</a>

<?php elseif($step==1 && $mode!=='forgot'): ?>
  <!-- ── LOGIN STEP 1 ── -->
  <div class="welcome-text">Espace<br><span>Étudiant</span></div>
  <p class="welcome-sub">Connectez-vous pour accéder à votre espace</p>
  <?php if($error): ?><div class="error-box"><i class="fi fi-rr-exclamation"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="POST">
    <input type="hidden" name="action" value="login"/>
    <div class="form-field">
      <label>Email</label>
      <div class="input-wrap"><i class="fi fi-rr-envelope ico"></i><input type="email" name="email" placeholder="votre@email.com" required autocomplete="off"/></div>
    </div>
    <div class="form-field">
      <label>Mot de passe</label>
      <div class="input-wrap">
        <i class="fi fi-rr-lock ico"></i>
        <input type="password" name="password" id="pwd" placeholder="••••••••" required/>
      </div>
    </div>
    <a href="login.php?mode=forgot" class="forgot-link">Mot de passe oublié ?</a>
    <button type="submit" class="btn-login"><i class="fi fi-rr-sign-in-alt"></i> Se connecter</button>
  </form>
  

<?php elseif($step==2): ?>
  <!-- ── LOGIN STEP 2 — CODE ── -->
  <div class="code-title">Confirmation<br><span style="color:#c8a96e">Email</span></div>
  <p class="code-sub">Un code a été envoyé à votre email.<br>Valable <strong>1 minute</strong>.</p>
  <?php if($error): ?><div class="error-box"><i class="fi fi-rr-exclamation"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="POST" id="codeForm">
    <input type="hidden" name="action" value="confirm"/>
    <input type="hidden" name="code" id="codeHidden"/>
    <div class="code-input-wrap">
      <?php for($i=0;$i<6;$i++): ?><input type="text" maxlength="1" class="code-digit" inputmode="numeric" autocomplete="off"/><?php endfor; ?>
    </div>
    <button type="submit" class="btn-login"><i class="fi fi-rr-check"></i> Confirmer</button>
  </form>
  <div style="margin-top:14px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
    <a href="login.php?reset=1" class="btn-back"><i class="fi fi-rr-arrow-left"></i> Recommencer</a>
    <form method="POST"><input type="hidden" name="action" value="resend"/>
      <button type="submit" id="resendBtn" class="btn-back" style="border:1px solid #ddd0b8;padding:6px 14px;border-radius:8px;background:white;cursor:pointer">
        <i class="fi fi-rr-refresh"></i> Renvoyer <span id="timer"></span>
      </button>
    </form>
  </div>

<?php elseif($step==='forgot1' || ($mode==='forgot' && $forgot_step==1)): ?>
  <!-- ── FORGOT STEP 1 — EMAIL ── -->
  <div class="welcome-text" style="font-size:2rem">Mot de passe<br><span>oublié ?</span></div>
  <p class="welcome-sub">Entrez votre email pour recevoir un code de réinitialisation.</p>
  <?php if($error): ?><div class="error-box"><i class="fi fi-rr-exclamation"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="POST">
    <input type="hidden" name="action" value="forgot_email"/>
    <div class="form-field">
      <label>Email</label>
      <div class="input-wrap"><i class="fi fi-rr-envelope ico"></i><input type="email" name="email_forgot" placeholder="votre@email.com" required autocomplete="off"/></div>
    </div>
    <button type="submit" class="btn-login"><i class="fi fi-rr-paper-plane"></i> Envoyer le code</button>
  </form>
  <a href="login.php" class="btn-back" style="margin-top:20px"><i class="fi fi-rr-arrow-left"></i> Retour à la connexion</a>

<?php elseif($step==='forgot2' || ($mode==='forgot' && $forgot_step==2)): ?>
  <!-- ── FORGOT STEP 2 — CODE ── -->
  <div class="code-title">Code de<br><span style="color:#c8a96e">Vérification</span></div>
  <p class="code-sub">Entrez le code envoyé à votre email.<br>Valable <strong>1 minute</strong>.</p>
  <?php if($error): ?><div class="error-box"><i class="fi fi-rr-exclamation"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="POST" id="forgotCodeForm">
    <input type="hidden" name="action" value="forgot_code"/>
    <input type="hidden" name="code" id="forgotCodeHidden"/>
    <div class="code-input-wrap">
      <?php for($i=0;$i<6;$i++): ?><input type="text" maxlength="1" class="forgot-digit" inputmode="numeric" autocomplete="off"/><?php endfor; ?>
    </div>
    <button type="submit" class="btn-login"><i class="fi fi-rr-check"></i> Vérifier</button>
  </form>
  <div style="margin-top:14px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
    <a href="login.php?reset=1" class="btn-back"><i class="fi fi-rr-arrow-left"></i> Recommencer</a>
    <form method="POST"><input type="hidden" name="action" value="forgot_resend"/>
      <button type="submit" id="resendForgotBtn" class="btn-back" style="border:1px solid #ddd0b8;padding:6px 14px;border-radius:8px;background:white;cursor:pointer">
        <i class="fi fi-rr-refresh"></i> Renvoyer <span id="timerForgot"></span>
      </button>
    </form>
  </div>

<?php elseif($step==='forgot3' || ($mode==='forgot' && $forgot_step==3)): ?>
  <!-- ── FORGOT STEP 3 — NEW PASSWORD ── -->
  <div class="welcome-text" style="font-size:2rem">Nouveau<br><span>Mot de passe</span></div>
  <p class="welcome-sub">Choisissez un nouveau mot de passe sécurisé.</p>
  <?php if($error): ?><div class="error-box"><i class="fi fi-rr-exclamation"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="POST">
    <input type="hidden" name="action" value="forgot_reset"/>
    <div class="form-field">
      <label>Nouveau mot de passe</label>
      <div class="input-wrap">
        <i class="fi fi-rr-lock ico"></i>
        <input type="password" name="new_password" id="newPwd" placeholder="Minimum 6 caractères" required oninput="checkStrength(this.value)"/>
        <button type="button" class="eye-btn" onclick="toggleEye2()"><i class="fi fi-rr-eye" id="eyeIco2"></i></button>
      </div>
      <div class="pwd-strength" id="pwdStrength"></div>
    </div>
    <div class="form-field">
      <label>Confirmer le mot de passe</label>
      <div class="input-wrap"><i class="fi fi-rr-lock ico"></i><input type="password" name="confirm_password" placeholder="Répétez le mot de passe" required/></div>
    </div>
    <button type="submit" class="btn-login"><i class="fi fi-rr-check"></i> Enregistrer le mot de passe</button>
  </form>

<?php endif; ?>

</div>
<div class="right-side">
  <div class="logo-container">
    <div class="logo-ring"><img src="../images/logo.png" alt="A&C Academy" class="logo-img"/></div>
    <div class="academy-brand">
      <h2>A&C Academy</h2>
      <p>Espace Étudiant</p>
    </div>
  </div>
  <div class="copyright">© 2026 A&C Academy — Sidi Bel Abbés</div>
</div>

<script>
// Eye toggle login
function toggleEye(){const p=document.getElementById('pwd');const i=document.getElementById('eyeIco');p.type=p.type==='password'?'text':'password';i.className=p.type==='password'?'fi fi-rr-eye':'fi fi-rr-eye-crossed';}
function toggleEye2(){const p=document.getElementById('newPwd');const i=document.getElementById('eyeIco2');p.type=p.type==='password'?'text':'password';i.className=p.type==='password'?'fi fi-rr-eye':'fi fi-rr-eye-crossed';}

// Password strength
function checkStrength(v){
  const el=document.getElementById('pwdStrength');
  if(!el) return;
  let s=0;
  if(v.length>=6)s++;if(v.length>=10)s++;if(/[A-Z]/.test(v))s++;if(/[0-9]/.test(v))s++;if(/[^A-Za-z0-9]/.test(v))s++;
  const c=['#ef4444','#f59e0b','#f59e0b','#22c55e','#16a34a'];
  el.style.width=(s*20)+'%';el.style.background=c[s-1]||'#ddd0b8';
}

// Code digits — login
function setupDigits(selector, hiddenId, formId) {
  const digits=document.querySelectorAll(selector);
  digits.forEach((d,i)=>{
    d.addEventListener('input',()=>{
      d.value=d.value.replace(/[^0-9]/g,'');
      if(d.value&&i<digits.length-1)digits[i+1].focus();
      document.getElementById(hiddenId).value=Array.from(digits).map(x=>x.value).join('');
    });
    d.addEventListener('keydown',e=>{if(e.key==='Backspace'&&!d.value&&i>0)digits[i-1].focus();});
    d.addEventListener('paste',e=>{
      e.preventDefault();
      const txt=e.clipboardData.getData('text').replace(/[^0-9]/g,'').slice(0,6);
      txt.split('').forEach((c,j)=>{if(digits[j])digits[j].value=c;});
      document.getElementById(hiddenId).value=Array.from(digits).map(x=>x.value).join('');
    });
  });
  document.getElementById(formId)?.addEventListener('submit',e=>{
    const code=Array.from(digits).map(d=>d.value).join('');
    if(code.length<6){e.preventDefault();alert('Entrez les 6 chiffres.');return;}
    document.getElementById(hiddenId).value=code;
  });
}
setupDigits('.code-digit','codeHidden','codeForm');
setupDigits('.forgot-digit','forgotCodeHidden','forgotCodeForm');

// Countdown timer
function startTimer(btnId, timerId, seconds) {
  const btn=document.getElementById(btnId);
  const timerEl=document.getElementById(timerId);
  if(!btn||!timerEl) return;
  btn.disabled=true; btn.style.opacity='0.5';
  let t=seconds;
  const iv=setInterval(()=>{
    t--;timerEl.textContent='('+t+'s)';
    if(t<=0){clearInterval(iv);timerEl.textContent='';btn.disabled=false;btn.style.opacity='1';}
  },1000);
}
startTimer('resendBtn','timer',60);
startTimer('resendForgotBtn','timerForgot',60);
</script>
</body>
</html>