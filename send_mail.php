<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'db.php';

// Sauvegarder dans la BDD
try {
    $stmt = $pdo->prepare("INSERT INTO inscriptions 
        (nom, prenom, tel, email, adresse, profil, niveau, pnom, ptel, soutien, remarques) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['nom'] ?? '',
        $_POST['prenom'] ?? '',
        $_POST['tel'] ?? '',
        $_POST['email'] ?? '',
        $_POST['adresse'] ?? '',
        $_POST['profil'] ?? '',
        $_POST['niveau'] ?? '',
        $_POST['pnom'] ?? '',
        $_POST['ptel'] ?? '',
        $_POST['soutien'] ?? '',
        $_POST['remarques'] ?? ''
    ]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Erreur BDD: ' . $e->getMessage()]);
    exit;
}

$nom     = htmlspecialchars($_POST['nom'] ?? '');
$prenom  = htmlspecialchars($_POST['prenom'] ?? '');
$tel     = htmlspecialchars($_POST['tel'] ?? '');
$email   = htmlspecialchars($_POST['email'] ?? '');
$adresse = htmlspecialchars($_POST['adresse'] ?? '');
$profil  = htmlspecialchars($_POST['profil'] ?? '');
$niveau  = htmlspecialchars($_POST['niveau'] ?? '');
$pnom    = htmlspecialchars($_POST['pnom'] ?? '');
$ptel    = htmlspecialchars($_POST['ptel'] ?? '');
$soutien = htmlspecialchars($_POST['soutien'] ?? '');
$remarques = htmlspecialchars($_POST['remarques'] ?? '');

$parent_section = '';
if(!empty($pnom) || !empty($ptel)) {
    $parent_section = '
  <tr><td colspan="2" style="padding:14px 20px;background:#1a1208;color:#c8a96e;font-family:Georgia,serif;font-size:13px;font-weight:700;letter-spacing:.5px">
    INFORMATIONS PARENT
  </td></tr>
  <tr><td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:12px;font-weight:600;color:#5a4638;width:38%">Parent</td>
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:13px;color:#1a1208">'.$pnom.'</td></tr>
  <tr style="background:#faf6f0"><td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:12px;font-weight:600;color:#5a4638">Tél. Parent</td>
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:13px;color:#1a1208">'.$ptel.'</td></tr>';
}

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'a.c.academy220@gmail.com';
    $mail->Password   = 'iswwvydzueimqoil';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;
    $mail->SMTPOptions = array('ssl'=>array('verify_peer'=>false,'verify_peer_name'=>false,'allow_self_signed'=>true));
    $mail->setFrom('a.c.academy220@gmail.com', 'A&C Academy');
    $mail->addAddress('a.c.academy220@gmail.com');
    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';
    $mail->Subject = '📋 Nouvelle Inscription — A&C Academy';
    $mail->Body = '
<!DOCTYPE html><html><head><meta charset="UTF-8"/></head>
<body style="margin:0;padding:0;background:#f5efe6;font-family:Arial,sans-serif">
<table width="100%" cellpadding="0" cellspacing="0">
<tr><td align="center" style="padding:30px 16px">
<table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#fff;border-radius:14px;overflow:hidden;border:1px solid #ddd0b8">

  <!-- HEADER -->
  <tr><td style="background:#1a1208;padding:22px 28px">
    <table width="100%" cellpadding="0" cellspacing="0">
      <tr>
        <td>
          <div style="font-family:Georgia,serif;font-size:20px;font-weight:700;color:#c8a96e">A&C Academy</div>
          <div style="font-size:10px;color:rgba(255,255,255,.4);letter-spacing:2px;margin-top:3px">ACADÉMIE PRIVÉE — سيدي بلعباس</div>
        </td>
        <td align="right">
          <div style="background:rgba(200,169,110,.15);border:1px solid rgba(200,169,110,.3);border-radius:8px;padding:6px 12px;display:inline-block">
            <div style="font-size:10px;color:#c8a96e;font-weight:700;letter-spacing:.5px">NOUVELLE</div>
            <div style="font-size:10px;color:#c8a96e;font-weight:700;letter-spacing:.5px">INSCRIPTION</div>
          </div>
        </td>
      </tr>
    </table>
  </td></tr>

  <!-- BANNER -->
  <tr><td style="background:linear-gradient(135deg,#2d1f0e,#1a1208);padding:16px 28px;border-bottom:2px solid #c8a96e">
    <div style="font-size:15px;font-weight:700;color:#fff">Nouvelle demande d\'inscription</div>
    <div style="font-size:11px;color:rgba(255,255,255,.5);margin-top:3px">Reçue le <?= date("d/m/Y à H:i") ?></div>
  </td></tr>

  <!-- SECTION ETUDIANT -->
  <tr><td colspan="2" style="padding:14px 20px;background:#f5efe6;border-bottom:1px solid #ede5d8">
    <div style="font-family:Georgia,serif;font-size:12px;font-weight:700;color:#1a1208;letter-spacing:.5px">👤 INFORMATIONS ÉTUDIANT</div>
  </td></tr>

  <table width="100%" cellpadding="0" cellspacing="0">
    <tr>
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:12px;font-weight:600;color:#5a4638;width:38%">Nom complet</td>
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:13px;font-weight:700;color:#1a1208">'.$prenom.' '.$nom.'</td>
    </tr>
    <tr style="background:#faf6f0">
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:12px;font-weight:600;color:#5a4638">Téléphone</td>
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:13px;color:#1a1208">'.$tel.'</td>
    </tr>
    <tr>
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:12px;font-weight:600;color:#5a4638">Email</td>
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:13px;color:#c8a96e">'.$email.'</td>
    </tr>
    <tr style="background:#faf6f0">
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:12px;font-weight:600;color:#5a4638">Adresse</td>
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:13px;color:#1a1208">'.$adresse.'</td>
    </tr>

    <!-- SECTION FORMATION -->
    <tr><td colspan="2" style="padding:14px 20px;background:#f5efe6;border-bottom:1px solid #ede5d8">
      <div style="font-family:Georgia,serif;font-size:12px;font-weight:700;color:#1a1208;letter-spacing:.5px">🎓 FORMATION SOUHAITÉE</div>
    </td></tr>
    <tr>
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:12px;font-weight:600;color:#5a4638">Profil</td>
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:13px;color:#1a1208">'.$profil.'</td>
    </tr>
    <tr style="background:#faf6f0">
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:12px;font-weight:600;color:#5a4638">Niveau</td>
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:13px;color:#1a1208">'.$niveau.'</td>
    </tr>
    <tr>
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:12px;font-weight:600;color:#5a4638">Cours de soutien</td>
      <td style="padding:11px 20px;border-bottom:1px solid #ede5d8;font-size:13px;color:#1a1208">'.$soutien.'</td>
    </tr>

    <!-- PARENT -->
    '.$parent_section.'

    <!-- REMARQUES -->
    '.(!empty($remarques) ? '
    <tr><td colspan="2" style="padding:14px 20px;background:#f5efe6;border-bottom:1px solid #ede5d8">
      <div style="font-family:Georgia,serif;font-size:12px;font-weight:700;color:#1a1208;letter-spacing:.5px">📝 REMARQUES</div>
    </td></tr>
    <tr><td colspan="2" style="padding:14px 20px;border-bottom:1px solid #ede5d8;font-size:13px;color:#1a1208;line-height:1.6">'.$remarques.'</td></tr>
    ' : '').'
  </table>

  <!-- FOOTER -->
  <tr><td style="background:#1a1208;padding:16px 24px;text-align:center">
    <div style="font-size:11px;color:rgba(255,255,255,.4)">© 2025 A&C Academy — Sidi Bel Abbés</div>
    <div style="font-size:10px;color:rgba(255,255,255,.25);margin-top:4px">Connectez-vous au dashboard pour traiter cette demande</div>
  </td></tr>

</table>
</td></tr>
</table>
</body></html>';

    $mail->send();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>