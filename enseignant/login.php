<?php
session_save_path('../sessions');
session_start();
if(isset($_SESSION['enseignant'])) { header('Location: dashboard.php'); exit; }

require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require '../PHPMailer/src/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$error = '';
$step  = $_SESSION['login_step'] ?? 1;

if(isset($_GET['reset'])) {
    unset($_SESSION['login_step'],$_SESSION['login_code'],$_SESSION['login_expiry'],$_SESSION['login_ens_id']);
    header('Location: login.php'); exit;
}

// RESEND
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='resend') {
    if(isset($_SESSION['login_ens_id'])) {
        require '../db.php';
        $ens = $pdo->prepare("SELECT * FROM enseignants WHERE id=?");
        $ens->execute([$_SESSION['login_ens_id']]);
        $ens = $ens->fetch();
        $code = str_pad(rand(0,999999),6,'0',STR_PAD_LEFT);
        $_SESSION['login_code']   = $code;
        $_SESSION['login_expiry'] = time() + 60;
        $mail2 = new PHPMailer(true);
        try {
            $mail2->isSMTP(); $mail2->Host='smtp.gmail.com'; $mail2->SMTPAuth=true;
            $mail2->Username='a.c.academy220@gmail.com'; $mail2->Password='iswwvydzueimqoil';
            $mail2->SMTPSecure=PHPMailer::ENCRYPTION_STARTTLS; $mail2->Port=587; $mail2->CharSet='UTF-8';
            $mail2->SMTPOptions=array('ssl'=>array('verify_peer'=>false,'verify_peer_name'=>false,'allow_self_signed'=>true));
            $mail2->setFrom('a.c.academy220@gmail.com','A&C Academy');
            $mail2->addAddress($ens['email_login'], $ens['prenom'].' '.$ens['nom']);
            $mail2->isHTML(true);
            $mail2->Subject = 'رمز التأكيد الجديد — A&C Academy';
            $mail2->Body = '<html><body style="font-family:Arial,sans-serif;background:#f5efe6;padding:16px"><div style="max-width:420px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #ddd0b8"><div style="background:#1a1208;padding:16px 20px;text-align:center"><div style="font-family:Georgia,serif;font-size:18px;font-weight:700;color:#c8a96e">A&C Academy</div></div><div style="padding:20px;text-align:center;direction:rtl"><p style="font-size:12px;color:#1a1208;margin:0 0 12px">رمز التأكيد الجديد :</p><div style="background:#f5efe6;border:2px dashed #ddd0b8;border-radius:10px;padding:14px;margin:0 0 10px"><div style="font-size:28px;font-weight:700;letter-spacing:8px;color:#1a1208;font-family:monospace">'.$code.'</div><div style="font-size:11px;color:#7a6a50;margin-top:6px">صالح لمدة <strong>دقيقة واحدة</strong></div></div></div></div></body></html>';
            $mail2->send();
        } catch(Exception $e) {}
    }
    header('Location: login.php'); exit;
}

// ETAPE 1
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='login') {
    require '../db.php';
    $stmt = $pdo->prepare("SELECT * FROM enseignants WHERE email_login=? AND statut='actif'");
    $stmt->execute([$_POST['email']]);
    $ens = $stmt->fetch();
    if($ens && password_verify($_POST['password'], $ens['password_login'])) {
        if($ens['premier_login'] == 1) {
            $code = str_pad(rand(0,999999),6,'0',STR_PAD_LEFT);
            $_SESSION['login_step']   = 2;
            $_SESSION['login_code']   = $code;
            $_SESSION['login_expiry'] = time() + 60;
            $_SESSION['login_ens_id'] = $ens['id'];

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP(); $mail->Host='smtp.gmail.com'; $mail->SMTPAuth=true;
                $mail->Username='a.c.academy220@gmail.com'; $mail->Password='iswwvydzueimqoil';
                $mail->SMTPSecure=PHPMailer::ENCRYPTION_STARTTLS; $mail->Port=587; $mail->CharSet='UTF-8';
                $mail->SMTPOptions=array('ssl'=>array('verify_peer'=>false,'verify_peer_name'=>false,'allow_self_signed'=>true));
                $mail->setFrom('a.c.academy220@gmail.com','A&C Academy');
                $mail->addAddress($ens['email_login'], $ens['prenom'].' '.$ens['nom']);
                $mail->isHTML(true);
                $mail->Subject = 'مرحباً بانضمامكم — رمز التأكيد';
                $mail->Body = '<html><body style="font-family:Arial,sans-serif;background:#f5efe6;padding:16px"><div style="max-width:420px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #ddd0b8"><div style="background:#1a1208;padding:16px 20px;text-align:center"><div style="font-family:Georgia,serif;font-size:18px;font-weight:700;color:#c8a96e">A&C Academy</div><div style="font-size:10px;color:rgba(255,255,255,.4);margin-top:4px">Espace Enseignant</div></div><div style="padding:20px;text-align:center;direction:rtl"><p style="font-size:13px;font-weight:700;color:#1a1208;margin:0 0 6px">أهلاً '.$ens['prenom'].' '.$ens['nom'].'،</p><p style="font-size:12px;color:#5a4638;margin:0 0 14px;line-height:1.7">مرحبًا بكم في أكاديميتنا، نتشرف بانضمامكم ونتمنى لكم مسارًا مهنيًا موفقًا.</p><div style="background:#f5efe6;border:2px dashed #ddd0b8;border-radius:10px;padding:14px;margin:0 0 12px"><div style="font-size:28px;font-weight:700;letter-spacing:8px;color:#1a1208;font-family:monospace">'.$code.'</div><div style="font-size:11px;color:#7a6a50;margin-top:6px">صالح لمدة <strong>دقيقة واحدة</strong></div></div><p style="font-size:11px;color:#9b8b6e;margin:0">إذا لم تطلب هذا، يرجى تجاهل هذا البريد.</p></div><div style="background:#f5efe6;padding:10px;text-align:center;border-top:1px solid #ddd0b8"><div style="font-size:10px;color:#9b8b6e">© 2026 A&C Academy — سيدي بلعباس</div></div></div></body></html>';
                $mail->send();
                $step = 2;
            } catch(Exception $e) {
                $error = 'Erreur envoi email : '.$mail->ErrorInfo;
                $_SESSION['login_step'] = 1; $step = 1;
            }
        } else {
            $_SESSION['enseignant']           = $ens['id'];
            $_SESSION['enseignant_nom']        = $ens['nom'].' '.$ens['prenom'];
            $_SESSION['enseignant_specialite'] = $ens['specialite'];
            header('Location: dashboard.php'); exit;
        }
    } else {
        $error = 'Identifiants incorrects !';
    }
}

// ETAPE 2
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='confirm') {
    require '../db.php';
    $code_saisi = trim($_POST['code'] ?? '');
    if(time() > ($_SESSION['login_expiry'] ?? 0)) {
        $error = 'Code expiré. Veuillez recommencer.';
        unset($_SESSION['login_step'],$_SESSION['login_code'],$_SESSION['login_expiry'],$_SESSION['login_ens_id']);
        $step = 1;
    } elseif($code_saisi !== ($_SESSION['login_code'] ?? '')) {
        $error = 'Code incorrect.';
        $step = 2;
    } else {
        $id = $_SESSION['login_ens_id'];
        $ens = $pdo->prepare("SELECT * FROM enseignants WHERE id=?");
        $ens->execute([$id]);
        $ens = $ens->fetch();
        $pdo->prepare("UPDATE enseignants SET premier_login=0 WHERE id=?")->execute([$id]);
        unset($_SESSION['login_step'],$_SESSION['login_code'],$_SESSION['login_expiry'],$_SESSION['login_ens_id']);
        $_SESSION['enseignant']           = $ens['id'];
        $_SESSION['enseignant_nom']        = $ens['nom'].' '.$ens['prenom'];
        $_SESSION['enseignant_specialite'] = $ens['specialite'];
        header('Location: dashboard.php'); exit;
    }
}

$step = $_SESSION['login_step'] ?? 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Espace Enseignant — A&C Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;font-family:'Inter',sans-serif;overflow:hidden}
body{display:flex;height:100vh;background:#f5efe6}
.left-side{width:50%;background:#f5efe6;display:flex;flex-direction:column;justify-content:center;padding:80px 72px;position:relative;z-index:1}
.left-side::after{content:'';position:absolute;right:0;top:10%;bottom:10%;width:1px;background:linear-gradient(to bottom,transparent,rgba(200,169,110,.35),transparent)}
.welcome-text{font-family:'Playfair Display',serif;font-size:2.8rem;font-weight:700;color:#1a1208;line-height:1.1;margin-bottom:8px}
.welcome-text span{color:#c8a96e}
.welcome-sub{font-size:.85rem;color:#7a6a50;margin-bottom:36px}
.error-box{background:#fef2f2;border:1px solid #fecaca;border-left:3px solid #dc2626;border-radius:10px;padding:11px 14px;margin-bottom:20px;display:flex;align-items:center;gap:8px;font-size:.83rem;color:#dc2626;animation:shake .4s ease}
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
.form-footer{margin-top:24px;text-align:center;font-size:.75rem;color:#9b8b6e}
.form-footer a{color:#c8a96e;text-decoration:none;font-weight:500}
.code-title{font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:#1a1208;margin-bottom:6px}
.code-sub{font-size:.85rem;color:#7a6a50;margin-bottom:28px;line-height:1.6}
.code-input-wrap{display:flex;gap:10px;justify-content:flex-start;margin:8px 0 20px}
.code-input-wrap input{width:52px;height:58px;text-align:center;font-size:1.4rem;font-weight:700;font-family:'Playfair Display',serif;border:2px solid #ddd0b8;border-radius:12px;background:white;color:#1a1208;outline:none;transition:.2s;padding:0}
.code-input-wrap input:focus{border-color:#c8a96e;box-shadow:0 0 0 3px rgba(200,169,110,.1)}
.btn-back{display:inline-flex;align-items:center;gap:6px;color:#7a6a50;font-size:.82rem;text-decoration:none;transition:.2s}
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
@media(max-width:768px){body{flex-direction:column;overflow:auto}.left-side,.right-side{width:100%}.right-side{min-height:250px}.left-side::after{display:none}.logo-ring{width:180px;height:180px}.logo-img{width:150px;height:150px}.code-input-wrap{justify-content:center}}
</style>
</head>
<body>
<div class="left-side">

<?php if($step == 1): ?>
  <div class="welcome-text">Espace<br><span>Enseignant</span></div>
  <p class="welcome-sub">Connectez-vous pour accéder à votre espace</p>
  <?php if($error): ?>
  <div class="error-box"><i class="fi fi-rr-exclamation"></i><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="POST">
    <input type="hidden" name="action" value="login"/>
    <div class="form-field">
      <label>Email</label>
      <div class="input-wrap">
        <i class="fi fi-rr-envelope ico"></i>
        <input type="email" name="email" placeholder="votre@email.com" required autocomplete="off"/>
      </div>
    </div>
    <div class="form-field">
      <label>Mot de passe</label>
      <div class="input-wrap">
        <i class="fi fi-rr-lock ico"></i>
        <input type="password" name="password" id="pwd" placeholder="••••••••" required/>
        
      </div>
    </div>
    <button type="submit" class="btn-login">
      <i class="fi fi-rr-sign-in-alt"></i> Se connecter
    </button>
  </form>
 

<?php else: ?>
  <div class="code-title">Confirmation<br><span style="color:#c8a96e">Email</span></div>
  <p class="code-sub">Un code de confirmation a été envoyé à votre adresse email.<br>Vérifiez votre boîte mail — valable <strong>1 minute</strong>.</p>
  <?php if($error): ?>
  <div class="error-box"><i class="fi fi-rr-exclamation"></i><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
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
    <button type="submit" class="btn-login"><i class="fi fi-rr-check"></i> Confirmer</button>
  </form>
  <div style="margin-top:14px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
    <a href="login.php?reset=1" class="btn-back"><i class="fi fi-rr-arrow-left"></i> Recommencer</a>
    <form method="POST">
      <input type="hidden" name="action" value="resend"/>
      <button type="submit" id="resendBtn" class="btn-back" style="border:1px solid #ddd0b8;padding:6px 14px;border-radius:8px;background:white;cursor:pointer;display:flex;align-items:center;gap:6px" disabled>
        <i class="fi fi-rr-refresh"></i> Renvoyer <span id="timer">(60s)</span>
      </button>
    </form>
  </div>
<?php endif; ?>

</div>
<div class="right-side">
  <div class="logo-container">
    <div class="logo-ring">
      <img src="../images/logo.png" alt="A&C Academy" class="logo-img"/>
    </div>
    <div class="academy-brand">
      <h2>A&C Academy</h2>
      <p>Espace Enseignant</p>
    </div>
  </div>
  <div class="copyright">© 2026 A&C Academy — Sidi Bel Abbés</div>
</div>
<script>
function toggleEye(){
  const p=document.getElementById('pwd');
  const i=document.getElementById('eyeIco');
  p.type=p.type==='password'?'text':'password';
  i.className=p.type==='password'?'fi fi-rr-eye':'fi fi-rr-eye-crossed';
}
// Countdown timer
let timerVal=60;
const timerEl=document.getElementById('timer');
const resendBtn=document.getElementById('resendBtn');
if(timerEl&&resendBtn){
  const interval=setInterval(()=>{
    timerVal--;
    timerEl.textContent='('+timerVal+'s)';
    if(timerVal<=0){
      clearInterval(interval);
      timerEl.textContent='';
      resendBtn.disabled=false;
      resendBtn.style.opacity='1';
      resendBtn.style.color='#1a1208';
    }
  },1000);
}
const digits=document.querySelectorAll('.code-digit');
digits.forEach((d,i)=>{
  d.addEventListener('input',()=>{
    d.value=d.value.replace(/[^0-9]/g,'');
    if(d.value&&i<digits.length-1)digits[i+1].focus();
    updateHidden();
  });
  d.addEventListener('keydown',e=>{if(e.key==='Backspace'&&!d.value&&i>0)digits[i-1].focus();});
  d.addEventListener('paste',e=>{
    e.preventDefault();
    const txt=e.clipboardData.getData('text').replace(/[^0-9]/g,'').slice(0,6);
    txt.split('').forEach((c,j)=>{if(digits[j])digits[j].value=c;});
    updateHidden();
  });
});
function updateHidden(){document.getElementById('codeHidden').value=Array.from(digits).map(d=>d.value).join('');}
document.getElementById('codeForm')?.addEventListener('submit',e=>{
  const code=Array.from(digits).map(d=>d.value).join('');
  if(code.length<6){e.preventDefault();alert('Entrez les 6 chiffres.');return;}
  document.getElementById('codeHidden').value=code;
});
</script>
</body>
</html>