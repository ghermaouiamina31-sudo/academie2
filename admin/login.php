<?php
session_save_path('../sessions');
session_start();
if(isset($_SESSION['admin'])) { header('Location: dashboard.php'); exit; }
$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    require '../db.php';
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    $admin = $stmt->fetch();
    if($admin && password_verify($_POST['password'], $admin['password'])) {
        $_SESSION['admin'] = $admin['username'];
        header('Location: dashboard.php?welcome=1');
        exit;
    } else {
        $error = 'Identifiants incorrects. Veuillez réessayer.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Connexion — A&C Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Chewy&family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;font-family:'Inter',sans-serif;overflow:hidden}

body{
  display:flex;
  height:100vh;
  background:#f5efe6;
}

/* ══════════════════
   LEFT — FORM
══════════════════ */
.left-side{
  width:50%;
  background:#f5efe6;
  display:flex;
  flex-direction:column;
  justify-content:center;
  padding:80px 72px;
  position:relative;
  z-index:1;
}

.left-side::after{
  content:'';
  position:absolute;
  right:0;top:10%;bottom:10%;
  width:1px;
  background:linear-gradient(to bottom,transparent,rgba(200,169,110,.35),transparent);
}

.welcome-text{
  font-family:'Chewy',cursive;
  font-size:96px;
  color:#1a1208;
  line-height:.85;
  margin-bottom:12px;
  letter-spacing:2px;
}
.welcome-text span{
  display:block;
  font-size:.55em;
  font-family:'Inter',sans-serif;
  font-weight:400;
  color:#7a6a50;
  letter-spacing:1px;
  margin-top:8px;
}

.form-sub{
  font-size:.85rem;
  color:#7a6a50;
  margin-bottom:36px;
  letter-spacing:.3px;
}

/* ERROR */
.error-box{
  background:#fef2f2;
  border:1px solid #fecaca;
  border-left:3px solid #dc2626;
  border-radius:10px;
  padding:11px 14px;
  margin-bottom:20px;
  display:flex;align-items:center;gap:8px;
  font-size:.83rem;color:#dc2626;
}
@keyframes shake{0%,100%{transform:translateX(0)}20%{transform:translateX(-6px)}40%{transform:translateX(6px)}60%{transform:translateX(-3px)}80%{transform:translateX(3px)}}

/* FIELDS */
.form-field{margin-bottom:20px}
.form-field label{
  display:block;
  font-size:.72rem;font-weight:600;
  text-transform:uppercase;letter-spacing:.8px;
  color:#3d3020;margin-bottom:8px;
}
.input-wrap{position:relative;display:flex;align-items:center}
.input-wrap .ico{
  position:absolute;left:14px;
  font-size:.95rem;color:#c8a96e;
  pointer-events:none;z-index:1;
}
.form-field input{
  width:100%;
  padding:13px 14px 13px 42px;
  border:1.5px solid #ddd0b8;
  border-radius:12px;
  font-family:'Inter',sans-serif;
  font-size:.92rem;
  color:#1a1208;
  background:white;
  outline:none;
  transition:all .25s;
  box-shadow:0 2px 6px rgba(26,18,8,.04);
}
.form-field input:focus{
  border-color:#c8a96e;
  box-shadow:0 0 0 4px rgba(200,169,110,.12);
}
.form-field input::placeholder{color:#bbb;font-size:.88rem}

/* LOGIN BTN */
.btn-login{
  width:100%;
  padding:14px;
  margin-top:8px;
  background:#1a1208;
  color:white;
  border:none;border-radius:12px;
  font-family:'Inter',sans-serif;
  font-size:.92rem;font-weight:600;
  cursor:pointer;
  letter-spacing:.3px;
  display:flex;align-items:center;justify-content:center;gap:8px;
  transition:all .25s;
  position:relative;overflow:hidden;
}
.btn-login::before{
  content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,rgba(200,169,110,.25),transparent);
  opacity:0;transition:.25s;
}
.btn-login:hover::before{opacity:1}
.btn-login:hover{transform:translateY(-2px);box-shadow:0 10px 28px rgba(26,18,8,.22)}

/* FOOTER */
.form-footer{
  margin-top:28px;
  display:flex;align-items:center;gap:10px;
}
.footer-line{flex:1;height:1px;background:linear-gradient(to right,transparent,#ddd0b8)}
.footer-text{font-size:.72rem;color:#9b8b6e;white-space:nowrap}

/* ══════════════════
   RIGHT — LOGO
══════════════════ */
.right-side{
  width:50%;
  background:#f5efe6;
  display:flex;flex-direction:column;
  align-items:center;justify-content:center;
  position:relative;overflow:hidden;
  padding:40px;
}

.right-side::before{
  content:'';position:absolute;
  width:500px;height:500px;border-radius:50%;
  background:radial-gradient(circle,rgba(200,169,110,.1) 0%,transparent 70%);
  top:50%;left:50%;transform:translate(-50%,-50%);
  pointer-events:none;
}

/* LOGO */
.logo-container{
  position:relative;z-index:2;
  display:flex;flex-direction:column;
  align-items:center;gap:28px;
}

.logo-ring{
  width:360px;height:360px;
  border-radius:50%;
  border:1px solid rgba(200,169,110,.2);
  display:flex;align-items:center;justify-content:center;
  position:relative;
  background:radial-gradient(circle,rgba(200,169,110,.06) 0%,transparent 70%);
}
.logo-ring::before{
  content:'';position:absolute;inset:-10px;border-radius:50%;
  border:1px solid rgba(200,169,110,.1);
  pointer-events:none;
}

.logo-img{
  width:300px;height:300px;
  object-fit:contain;
  filter:drop-shadow(0 8px 24px rgba(26,18,8,.15));
}

/* ACADEMY NAME */
.academy-brand{text-align:center}
.academy-brand h2{
  font-family:'Playfair Display',serif;
  font-size:1.8rem;font-weight:700;
  color:#1a1208;
  margin-bottom:6px;
  letter-spacing:1px;
}
.academy-brand p{
  font-size:.78rem;
  color:#a07840;
  text-transform:uppercase;
  letter-spacing:3px;
}

.brand-dots{
  display:flex;gap:6px;margin-top:10px;justify-content:center;
}
.brand-dot{
  width:5px;height:5px;border-radius:50%;
  background:rgba(200,169,110,.3);
}
.brand-dot:nth-child(2){background:rgba(200,169,110,.7)}
.brand-dot:nth-child(3){background:rgba(200,169,110,.3)}

/* COPYRIGHT */
.copyright{
  position:absolute;bottom:24px;
  font-size:.7rem;color:#9b8b6e;
  letter-spacing:.5px;
}

/* RESPONSIVE */
@media(max-width:1100px){
  .left-side{padding:60px 48px}
  .welcome-text{font-size:72px}
  .logo-ring{width:300px;height:300px}
  .logo-img{width:250px;height:250px}
}
@media(max-width:768px){
  body{flex-direction:column;overflow:auto}
  .left-side,.right-side{width:100%}
  .left-side{padding:48px 32px;order:2}
  .right-side{padding:48px 32px;order:1;min-height:280px}
  .left-side::after{display:none}
  .logo-ring{width:220px;height:220px}
  .logo-img{width:180px;height:180px}
  .welcome-text{font-size:56px}
}
</style>
</head>
<body>

<!-- LEFT — FORM -->
<div class="left-side">

  <div class="welcome-text">
    Bienvenue!
    <span></span>
  </div>

  <p class="form-sub">Connectez-vous pour accéder au panneau de gestion</p>

  <?php if($error): ?>
  <div class="error-box">
    <i class="fi fi-rr-exclamation"></i>
    <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-field">
      <label>Nom d'utilisateur</label>
      <div class="input-wrap">
        <i class="fi fi-rr-user ico"></i>
        <input type="text" name="username" placeholder="Entrez votre identifiant" required autocomplete="off"/>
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
      <i class="fi fi-rr-sign-in-alt"></i>
      Se connecter
    </button>
  </form>

  <div class="form-footer">
    <div class="footer-line"></div>
    <span class="footer-text">© 2026 A&C Academy</span>
    <div class="footer-line"></div>
  </div>

</div>

<!-- RIGHT — LOGO -->
<div class="right-side">

  <div class="logo-container">
    <div class="logo-ring">
      <img src="../images/logo.png" alt="A&C Academy" class="logo-img"/>
    </div>

    <div class="academy-brand">
      <h2>A&C Academy</h2>
      <p>Administration</p>
      <div class="brand-dots">
        <div class="brand-dot"></div>
        <div class="brand-dot"></div>
        <div class="brand-dot"></div>
      </div>
    </div>
  </div>

  <div class="copyright">Sidi Bel Abbés, Algérie · 2025 – 2026</div>

</div>

<script>
</script>
</body>
</html>