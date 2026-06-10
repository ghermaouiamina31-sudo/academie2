<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'db.php';

// Sauvegarder dans la BDD
try {
    $pdo->prepare("INSERT INTO candidatures_enseignants 
        (nom, prenom, tel, email, specialite, experience, niveaux, motivation) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)")->execute([
        $_POST['nom'] ?? '',
        $_POST['prenom'] ?? '',
        $_POST['tel'] ?? '',
        $_POST['email'] ?? '',
        $_POST['specialite'] ?? '',
        $_POST['experience'] ?? '',
        $_POST['niveaux'] ?? '',
        $_POST['motivation'] ?? ''
    ]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Erreur BDD: ' . $e->getMessage()]);
    exit;
}

$nom        = htmlspecialchars($_POST['nom'] ?? '');
$prenom     = htmlspecialchars($_POST['prenom'] ?? '');
$tel        = htmlspecialchars($_POST['tel'] ?? '');
$email      = htmlspecialchars($_POST['email'] ?? '');
$specialite = htmlspecialchars($_POST['specialite'] ?? '');
$experience = htmlspecialchars($_POST['experience'] ?? '');
$niveaux    = htmlspecialchars($_POST['niveaux'] ?? '');
$motivation = htmlspecialchars($_POST['motivation'] ?? '');

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'a.c.academy220@gmail.com';
    $mail->Password   = 'iswwvydzueimqoil';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;
    $mail->SMTPOptions=array('ssl'=>array('verify_peer'=>false,'verify_peer_name'=>false,'allow_self_signed'=>true));
    $mail->CharSet    = 'UTF-8';
    $mail->setFrom('a.c.academy220@gmail.com', 'A&C Academy');
    $mail->addAddress('a.c.academy220@gmail.com');
    $mail->isHTML(true);
    $mail->Subject = 'Nouvelle candidature enseignant — A&C Academy';
    $mail->Body = '<!DOCTYPE html><html><head><meta charset="UTF-8"/></head>
<body style="margin:0;padding:0;background:#f5efe6;font-family:Arial,sans-serif">
<table width="100%" cellpadding="0" cellspacing="0">
<tr><td align="center" style="padding:20px 10px">
<table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#fff;border-radius:14px;border:1px solid #ddd0b8;overflow:hidden">

  <tr><td style="background:#1a1208;padding:18px 24px;text-align:center">
    <div style="font-family:Georgia,serif;font-size:20px;font-weight:700;color:#c8a96e">A&C Academy</div>
    <div style="font-size:10px;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:2px;margin-top:3px">Nouvelle candidature enseignant</div>
  </td></tr>

  <tr><td style="padding:14px 24px 8px;text-align:center">
    <div style="display:inline-block;background:rgba(200,169,110,.12);border:1px solid #ddd0b8;border-radius:50px;padding:5px 16px;font-size:12px;font-weight:700;color:#a07840">
      🎓 Dossier enseignant en attente
    </div>
  </td></tr>

  <tr><td style="padding:12px 24px 6px">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#7a6a50;margin-bottom:8px;border-bottom:1px solid #f0e8d8;padding-bottom:6px">
      👤 Informations personnelles
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size:13px">
      <tr><td style="padding:6px 0;color:#7a6a50;font-weight:600;width:38%">Nom complet</td>
          <td style="padding:6px 0;color:#1a1208;font-weight:700">'.$nom.' '.$prenom.'</td></tr>
      <tr style="background:#faf7f2"><td colspan="2" style="padding:1px"></td></tr>
      <tr><td style="padding:6px 0;color:#7a6a50;font-weight:600">Téléphone</td>
          <td style="padding:6px 0;color:#1a1208">'.$tel.'</td></tr>
      <tr style="background:#faf7f2"><td colspan="2" style="padding:1px"></td></tr>
      <tr><td style="padding:6px 0;color:#7a6a50;font-weight:600">Email</td>
          <td style="padding:6px 0;color:#c8a96e">'.$email.'</td></tr>
    </table>
  </td></tr>

  <tr><td style="padding:12px 24px 6px">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#7a6a50;margin-bottom:8px;border-bottom:1px solid #f0e8d8;padding-bottom:6px">
      📚 Compétences
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size:13px">
      <tr><td style="padding:6px 0;color:#7a6a50;font-weight:600;width:38%">Spécialité</td>
          <td style="padding:6px 0;color:#1a1208">'.$specialite.'</td></tr>
      <tr style="background:#faf7f2"><td colspan="2" style="padding:1px"></td></tr>
      <tr><td style="padding:6px 0;color:#7a6a50;font-weight:600">Expérience</td>
          <td style="padding:6px 0;color:#1a1208">'.$experience.'</td></tr>
      '.($niveaux ? '<tr style="background:#faf7f2"><td colspan="2" style="padding:1px"></td></tr>
      <tr><td style="padding:6px 0;color:#7a6a50;font-weight:600">Niveaux souhaités</td>
          <td style="padding:6px 0;color:#1a1208">'.$niveaux.'</td></tr>' : '').'
    </table>
  </td></tr>

  '.($motivation ? '<tr><td style="padding:12px 24px 6px">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#7a6a50;margin-bottom:8px;border-bottom:1px solid #f0e8d8;padding-bottom:6px">
      💬 Motivation
    </div>
    <p style="font-size:13px;color:#1a1208;margin:0;line-height:1.7;background:#faf7f2;padding:10px;border-radius:8px">'.nl2br($motivation).'</p>
  </td></tr>' : '').'

  <tr><td style="background:#f5efe6;padding:12px 24px;text-align:center;border-top:1px solid #ddd0b8">
    <div style="font-size:11px;color:#9b8b6e">© 2025 A&C Academy — Sidi Bel Abbés</div>
  </td></tr>

</table></td></tr></table>
</body></html>';
    $mail->send();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>