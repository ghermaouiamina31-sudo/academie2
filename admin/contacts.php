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

if(isset($_GET['lu'])) {
    $pdo->prepare("UPDATE contacts SET lu=1 WHERE id=?")->execute([$_GET['lu']]);
    header('Location: contacts.php'); exit;
}
if(isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([$_GET['delete']]);
    header('Location: contacts.php'); exit;
}

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['reply_id'])) {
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
        $mail->addAddress($_POST['reply_email']);
        $mail->Subject = $_POST['reply_subject'];
        $mail->Body    = $_POST['reply_message'];
        $mail->send();
        $pdo->prepare("UPDATE contacts SET lu=1 WHERE id=?")->execute([$_POST['reply_id']]);
        $success = "Réponse envoyée à " . htmlspecialchars($_POST['reply_email']) . " !";
    } catch (Exception $e) {
        $error = "Erreur envoi : " . $mail->ErrorInfo;
    }
}

$filtre = $_GET['filtre'] ?? 'tous';
$contacts = $filtre === 'nonlus'
    ? $pdo->query("SELECT * FROM contacts WHERE lu=0 ORDER BY date_contact DESC")->fetchAll()
    : $pdo->query("SELECT * FROM contacts ORDER BY date_contact DESC")->fetchAll();

$nonlus = $pdo->query("SELECT COUNT(*) FROM contacts WHERE lu=0")->fetchColumn();
$total  = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Messages — A&C Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style>
<?php include 'shared.css.php'; ?>
.msg-card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);padding:20px;margin-bottom:12px;transition:.2s;box-shadow:var(--shadow-sm)}
.msg-card:hover{box-shadow:var(--shadow);transform:translateY(-1px)}
.msg-card.unread{border-left:3px solid var(--gold);background:#fffdf8}
.msg-card-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px;gap:12px}
.msg-sender{display:flex;align-items:center;gap:12px}
.msg-ava{width:44px;height:44px;border-radius:50%;background:var(--bg2);display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;color:var(--gold-dark);flex-shrink:0}
.msg-from{font-weight:600;color:var(--dark);font-size:.9rem}
.msg-contact-info{font-size:.75rem;color:var(--muted);margin-top:3px;display:flex;gap:14px;flex-wrap:wrap}
.msg-contact-info span{display:flex;align-items:center;gap:4px}
.msg-contact-info i{color:var(--gold);font-size:.78rem}
.msg-meta{display:flex;flex-direction:column;align-items:flex-end;gap:6px;flex-shrink:0}
.msg-date{font-size:.74rem;color:var(--muted);display:flex;align-items:center;gap:4px}
.msg-subject{display:inline-flex;align-items:center;gap:6px;background:var(--bg2);color:var(--text2);border-radius:50px;padding:4px 12px;font-size:.75rem;font-weight:500;margin-bottom:10px}
.msg-subject i{color:var(--gold);font-size:.78rem}
.msg-body{font-size:.85rem;color:var(--text2);line-height:1.7;background:var(--bg);border-radius:var(--radius-sm);padding:12px 14px}
.msg-actions{display:flex;gap:8px;margin-top:14px;flex-wrap:wrap}
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;}
.modal-overlay.open{display:flex;}
.modal-box{background:var(--white);border-radius:var(--radius);padding:32px;max-width:560px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,0.2);position:relative;}
.modal-box h3{font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--dark);margin-bottom:6px;}
.modal-to{font-size:.82rem;color:var(--muted);margin-bottom:20px;}
.modal-to span{color:var(--gold-dark);font-weight:600;}
.modal-field{margin-bottom:16px;}
.modal-field label{display:block;font-size:.78rem;font-weight:600;color:var(--dark);margin-bottom:6px;text-transform:uppercase;letter-spacing:.5px;}
.modal-field input,.modal-field textarea{width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:8px;font-family:'Inter',sans-serif;font-size:.9rem;color:var(--dark);background:var(--bg);outline:none;transition:border-color .2s;}
.modal-field input:focus,.modal-field textarea:focus{border-color:var(--gold);}
.modal-field textarea{resize:vertical;min-height:140px;}
.modal-actions{display:flex;gap:10px;justify-content:flex-end;margin-top:20px;}
.modal-close{position:absolute;top:14px;right:14px;background:none;border:none;font-size:1.1rem;cursor:pointer;color:var(--muted);transition:color .2s;}
.modal-close:hover{color:var(--dark);}
.alert-success{background:#f0fdf4;border:1px solid #86efac;color:#166534;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:.88rem;display:flex;align-items:center;gap:8px;}
.alert-error{background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:.88rem;display:flex;align-items:center;gap:8px;}
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="page-content">
  <div class="page-header">
    <div>
      <h1 class="page-title">Messages Contact</h1>
      <p class="page-sub">
        <i class="fi fi-rr-envelope" style="color:var(--gold);margin-right:4px"></i>
        <?= $nonlus ?> non lu(s) · <?= $total ?> total
      </p>
    </div>
  </div>

  <?php if(isset($success)): ?>
  <div class="alert-success"><i class="fi fi-rr-check-circle"></i> <?= $success ?></div>
  <?php endif; ?>
  <?php if(isset($error)): ?>
  <div class="alert-error"><i class="fi fi-rr-cross-circle"></i> <?= $error ?></div>
  <?php endif; ?>

  <div class="filters-bar">
    <a href="?filtre=tous" class="filter-btn <?= $filtre==='tous'?'active':'' ?>">
      <i class="fi fi-rr-apps"></i> Tous (<?= $total ?>)
    </a>
    <a href="?filtre=nonlus" class="filter-btn <?= $filtre==='nonlus'?'active':'' ?>">
      <i class="fi fi-rr-envelope"></i> Non lus (<?= $nonlus ?>)
    </a>
  </div>

  <?php if(empty($contacts)): ?>
  <div class="empty-state">
    <i class="fi fi-rr-envelope"></i>
    <p>Aucun message</p>
  </div>
  <?php endif; ?>

  <?php foreach($contacts as $c): ?>
  <div class="msg-card <?= !$c['lu']?'unread':'' ?>">
    <div class="msg-card-header">
      <div class="msg-sender">
        <div class="msg-ava"><?= strtoupper(substr($c['nom'],0,1)) ?></div>
        <div>
          <div class="msg-from"><?= htmlspecialchars($c['nom']) ?></div>
          <div class="msg-contact-info">
            <?php if($c['tel']): ?>
            <span><i class="fi fi-rr-phone-call"></i><?= htmlspecialchars($c['tel']) ?></span>
            <?php endif; ?>
            <?php if($c['email']): ?>
            <span><i class="fi fi-rr-envelope"></i><?= htmlspecialchars($c['email']) ?></span>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="msg-meta">
        <div class="msg-date">
          <i class="fi fi-rr-calendar"></i>
          <?= date('d/m/Y H:i',strtotime($c['date_contact'])) ?>
        </div>
        <?php if(!$c['lu']): ?>
        <span class="badge warning"><i class="fi fi-rr-sparkles"></i> Nouveau</span>
        <?php else: ?>
        <span class="badge neutral"><i class="fi fi-rr-check"></i> Lu</span>
        <?php endif; ?>
      </div>
    </div>

    <div class="msg-subject">
      <i class="fi fi-rr-tag"></i>
      <?= htmlspecialchars($c['sujet']) ?>
    </div>

    <div class="msg-body"><?= nl2br(htmlspecialchars($c['message'])) ?></div>

    <div class="msg-actions">
      <?php if(!$c['lu']): ?>
      <a href="?lu=<?= $c['id'] ?>" class="btn btn-gold btn-sm">
        <i class="fi fi-rr-check"></i> Marquer lu
      </a>
      <?php endif; ?>
      <?php if($c['email']): ?>
      <button onclick="openReply(
        <?= $c['id'] ?>,
        '<?= addslashes(htmlspecialchars($c['email'])) ?>',
        '<?= addslashes(htmlspecialchars($c['nom'])) ?>',
        '<?= addslashes(htmlspecialchars($c['sujet'])) ?>'
      )" class="btn btn-outline btn-sm">
        <i class="fi fi-rr-paper-plane"></i> Répondre
      </button>
      <?php endif; ?>
      <a href="?delete=<?= $c['id'] ?>" class="btn btn-danger btn-sm"
         onclick="return confirm('Supprimer ce message ?')">
        <i class="fi fi-rr-trash"></i> Supprimer
      </a>
    </div>
  </div>
  <?php endforeach; ?>

</div>

<!-- MODAL REPONDRE -->
<div class="modal-overlay" id="replyModal">
  <div class="modal-box">
    <button class="modal-close" onclick="closeReply()">
      <i class="fi fi-rr-cross"></i>
    </button>
    <h3><i class="fi fi-rr-paper-plane" style="color:var(--gold);margin-right:8px;"></i>Répondre</h3>
    <p class="modal-to">À : <span id="modal-to-name"></span> &lt;<span id="modal-to-email"></span>&gt;</p>
    <form method="POST">
      <input type="hidden" name="reply_id"    id="reply_id"/>
      <input type="hidden" name="reply_email" id="reply_email"/>
      <div class="modal-field">
        <label>Sujet</label>
        <input type="text" name="reply_subject" id="reply_subject"/>
      </div>
      <div class="modal-field">
        <label>Message</label>
        <textarea name="reply_message" id="reply_message" placeholder="Votre réponse..."></textarea>
      </div>
      <div class="modal-actions">
        <button type="button" onclick="closeReply()" class="btn btn-outline btn-sm">Annuler</button>
        <button type="submit" class="btn btn-gold btn-sm">
          <i class="fi fi-rr-paper-plane"></i> Envoyer
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openReply(id, email, nom, sujet) {
  document.getElementById('reply_id').value     = id;
  document.getElementById('reply_email').value  = email;
  document.getElementById('reply_subject').value = 'RE: ' + sujet;
  document.getElementById('modal-to-name').textContent  = nom;
  document.getElementById('modal-to-email').textContent = email;
  document.getElementById('reply_message').value = '';
  document.getElementById('replyModal').classList.add('open');
}
function closeReply() {
  document.getElementById('replyModal').classList.remove('open');
}
document.getElementById('replyModal').addEventListener('click', function(e) {
  if(e.target === this) closeReply();
});
</script>
</body>
</html>