<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'db.php';

// Sauvegarder dans la BDD
try {
    $stmt = $pdo->prepare("INSERT INTO contacts (nom, tel, email, sujet, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['nom'] ?? '',
        $_POST['tel'] ?? '',
        $_POST['email'] ?? '',
        $_POST['sujet'] ?? '',
        $_POST['message'] ?? ''
    ]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Erreur BDD: ' . $e->getMessage()]);
    exit;
}

// Envoyer email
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
    $mail->setFrom('a.c.academy220@gmail.com', 'A&C Academy');
    $mail->addAddress('a.c.academy220@gmail.com');
    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';
    $mail->Subject = 'Nouveau Message Contact — A&C Academy';
    $mail->Body = "
    <h2 style='color:#1a3c6e;'>Nouveau message de contact</h2>
    <table style='width:100%;border-collapse:collapse;font-family:sans-serif;'>
        <tr style='background:#f0f4ff;'><td style='padding:10px;border:1px solid #ddd;font-weight:bold;'>Nom</td><td style='padding:10px;border:1px solid #ddd;'>".$_POST['nom']."</td></tr>
        <tr><td style='padding:10px;border:1px solid #ddd;font-weight:bold;'>Téléphone</td><td style='padding:10px;border:1px solid #ddd;'>".$_POST['tel']."</td></tr>
        <tr style='background:#f0f4ff;'><td style='padding:10px;border:1px solid #ddd;font-weight:bold;'>Email</td><td style='padding:10px;border:1px solid #ddd;'>".$_POST['email']."</td></tr>
        <tr><td style='padding:10px;border:1px solid #ddd;font-weight:bold;'>Sujet</td><td style='padding:10px;border:1px solid #ddd;'>".$_POST['sujet']."</td></tr>
        <tr style='background:#f0f4ff;'><td style='padding:10px;border:1px solid #ddd;font-weight:bold;'>Message</td><td style='padding:10px;border:1px solid #ddd;'>".$_POST['message']."</td></tr>
    </table>";
    $mail->send();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>