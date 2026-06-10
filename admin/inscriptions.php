<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../db.php';
 
// ================================================
// HELPERS EMAIL
// ================================================
function envoyerEmailEtudiant($email, $prenom, $nom, $profil, $niveau, $email_login, $pwd_temp) {
    require_once '../PHPMailer/src/PHPMailer.php';
    require_once '../PHPMailer/src/SMTP.php';
    require_once '../PHPMailer/src/Exception.php';
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP(); $mail->Host='smtp.gmail.com'; $mail->SMTPAuth=true;
        $mail->Username='a.c.academy220@gmail.com'; $mail->Password='iswwvydzueimqoil';
        $mail->SMTPSecure='tls'; $mail->Port=587; $mail->CharSet='UTF-8';
        $mail->setFrom('a.c.academy220@gmail.com','A&C Academy');
        $mail->addAddress($email, $prenom.' '.$nom);
        $mail->isHTML(true);
        $mail->Subject = 'Inscription acceptee - Vos identifiants A&C Academy';
        $mail->Body = "
        <html><body style='font-family:Arial,sans-serif;background:#f5efe6;padding:20px;'>
        <div style='max-width:560px;margin:0 auto;background:#fff;border-radius:14px;overflow:hidden;'>
          <div style='background:#2b1d13;padding:24px 28px;text-align:center;'>
            <h2 style='color:#f5efe6;margin:0;font-weight:400;'>A&amp;C Academy</h2>
            <p style='color:rgba(245,239,230,.6);margin:6px 0 0;font-size:.85rem;'>Inscription acceptee !</p>
          </div>
          <div style='padding:28px;'>
            <p style='color:#2b1d13;'>Bonjour <strong>{$prenom} {$nom}</strong>,</p>
            <p style='color:#5a4638;font-size:.9rem;line-height:1.7;'>
              Nous avons le plaisir de vous informer que votre inscription a ete <strong style='color:#16a34a;'>acceptee</strong>.<br>
              Profil : <strong>{$profil}</strong> — Niveau : <strong>{$niveau}</strong>
            </p>
            <div style='background:#fff8f0;border-radius:10px;padding:20px;margin:16px 0;border-left:4px solid #c97b4a;'>
              <p style='margin:0 0 6px;font-size:.85rem;color:#8b7866;font-weight:600;'>Identifiants de connexion :</p>
              <p style='margin:0 0 6px;color:#2b1d13;'><strong>Email :</strong> {$email_login}</p>
              <p style='margin:0 0 16px;color:#2b1d13;'><strong>Mot de passe temporaire :</strong>
                <span style='font-family:monospace;background:#ebe2d3;padding:3px 8px;border-radius:6px;font-size:1rem;'>{$pwd_temp}</span>
              </p>
              <p style='margin:0;color:#dc2626;font-size:.85rem;'>Veuillez changer votre mot de passe apres la premiere connexion.</p>
            </div>
            <div style='background:#f5efe6;border-radius:10px;padding:14px 16px;margin-top:16px;'>
              <p style='margin:0;font-size:.85rem;color:#8b7866;'>Pour toute question :</p>
              <p style='margin:6px 0 0;color:#2b1d13;font-weight:600;'>a.c.academy220@gmail.com</p>
              <p style='margin:4px 0 0;color:#2b1d13;font-weight:600;'>+213 657 10 17 66</p>
            </div>
            <p style='color:#5a4638;font-size:.88rem;margin-top:20px;'>Cordialement,<br><strong>L'equipe A&amp;C Academy</strong></p>
          </div>
          <div style='background:#ebe2d3;padding:14px 28px;text-align:center;font-size:.78rem;color:#8b7866;'>
            A&amp;C Academy &mdash; Sidi Bel Abbes, Algerie
          </div>
        </div>
        </body></html>";
        $mail->AltBody = "Bonjour {$prenom} {$nom}, inscription acceptee. Email: {$email_login} | MDP: {$pwd_temp}";
        $mail->send();
    } catch(Exception $e) {}
}
 
function envoyerEmailLuEtudiant($email, $prenom, $nom) {
    require_once '../PHPMailer/src/PHPMailer.php';
    require_once '../PHPMailer/src/SMTP.php';
    require_once '../PHPMailer/src/Exception.php';
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP(); $mail->Host='smtp.gmail.com'; $mail->SMTPAuth=true;
        $mail->Username='a.c.academy220@gmail.com'; $mail->Password='iswwvydzueimqoil';
        $mail->SMTPSecure='tls'; $mail->Port=587; $mail->CharSet='UTF-8';
        $mail->setFrom('a.c.academy220@gmail.com','A&C Academy');
        $mail->addAddress($email, $prenom.' '.$nom);
        $mail->isHTML(true);
        $mail->Subject = 'A&C Academy - Message important';
        $mail->Body = "
        <html><body style='font-family:Arial,sans-serif;background:#f5efe6;padding:20px;'>
        <div style='max-width:560px;margin:0 auto;background:#fff;border-radius:14px;overflow:hidden;'>
          <div style='background:#2b1d13;padding:24px 28px;text-align:center;'>
            <h2 style='color:#f5efe6;margin:0;font-weight:400;'>A&amp;C Academy</h2>
            <p style='color:rgba(245,239,230,.6);margin:6px 0 0;font-size:.85rem;'>Message important</p>
          </div>
          <div style='padding:28px;'>
            <p style='color:#2b1d13;'>Bonjour <strong>{$prenom} {$nom}</strong>,</p>
            <div style='background:#fff8f0;border-radius:10px;padding:20px;margin:16px 0;border-left:4px solid #c97b4a;font-size:.92rem;color:#2b1d13;line-height:1.8;'>
              &#9888; يرجى التقدم إلى الأكاديمية لإتمام الإجراءات اللازمة.<br><br>
              <span style='color:#5a4638;'>Veuillez vous présenter à l'académie afin d'effectuer les démarches nécessaires.</span>
            </div>
            <div style='background:#f5efe6;border-radius:10px;padding:14px 16px;margin-top:16px;'>
              <p style='margin:0;font-size:.85rem;color:#8b7866;'>Nous contacter :</p>
              <p style='margin:6px 0 0;color:#2b1d13;font-weight:600;'>a.c.academy220@gmail.com</p>
              <p style='margin:4px 0 0;color:#2b1d13;font-weight:600;'>+213 657 10 17 66</p>
            </div>
            <p style='color:#5a4638;font-size:.88rem;margin-top:20px;'>Cordialement,<br><strong>L'equipe A&amp;C Academy</strong></p>
          </div>
          <div style='background:#ebe2d3;padding:14px 28px;text-align:center;font-size:.78rem;color:#8b7866;'>
            A&amp;C Academy &mdash; Sidi Bel Abbes, Algerie
          </div>
        </div>
        </body></html>";
        $mail->AltBody = "يرجى التقدم إلى الأكاديمية لإتمام الإجراءات اللازمة.";
        $mail->send();
    } catch(Exception $e) {}
}
 
function envoyerEmailEntretien($email, $prenom, $nom, $specialite) {
    require_once '../PHPMailer/src/PHPMailer.php';
    require_once '../PHPMailer/src/SMTP.php';
    require_once '../PHPMailer/src/Exception.php';
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP(); $mail->Host='smtp.gmail.com'; $mail->SMTPAuth=true;
        $mail->Username='a.c.academy220@gmail.com'; $mail->Password='iswwvydzueimqoil';
        $mail->SMTPSecure='tls'; $mail->Port=587; $mail->CharSet='UTF-8';
        $mail->setFrom('a.c.academy220@gmail.com','A&C Academy');
        $mail->addAddress($email, $prenom.' '.$nom);
        $mail->isHTML(true);
        $mail->Subject = 'Convocation entretien - A&C Academy';
        $mail->Body = "
        <html><body style='font-family:Arial,sans-serif;background:#f5efe6;padding:20px;'>
        <div style='max-width:560px;margin:0 auto;background:#fff;border-radius:14px;overflow:hidden;'>
          <div style='background:#2b1d13;padding:24px 28px;text-align:center;'>
            <h2 style='color:#f5efe6;margin:0;font-weight:400;'>A&amp;C Academy</h2>
            <p style='color:rgba(245,239,230,.6);margin:6px 0 0;font-size:.85rem;'>Candidature Enseignant</p>
          </div>
          <div style='padding:28px;'>
            <p style='color:#2b1d13;'>Bonjour <strong>{$prenom} {$nom}</strong>,</p>
            <p style='color:#5a4638;font-size:.9rem;line-height:1.7;'>
              Suite à l'examen de votre candidature pour le poste d'enseignant en <strong>{$specialite}</strong>,
              nous avons le plaisir de vous informer que votre profil a retenu notre attention.
            </p>
            <div style='background:#fff8f0;border-radius:10px;padding:20px;margin:16px 0;border-left:4px solid #c97b4a;font-size:.92rem;color:#2b1d13;line-height:1.8;'>
              &#128197; يرجى التقدم إلى الأكاديمية لإجراء المقابلة.<br><br>
              <span style='color:#5a4638;'>Veuillez vous rapprocher de l'académie afin de convenir d'un entretien.</span>
            </div>
            <div style='background:#f5efe6;border-radius:10px;padding:14px 16px;margin-top:16px;'>
              <p style='margin:0;font-size:.85rem;color:#8b7866;'>Nous contacter :</p>
              <p style='margin:6px 0 0;color:#2b1d13;font-weight:600;'>a.c.academy220@gmail.com</p>
              <p style='margin:4px 0 0;color:#2b1d13;font-weight:600;'>+213 657 10 17 66</p>
            </div>
            <p style='color:#5a4638;font-size:.88rem;margin-top:20px;'>Cordialement,<br><strong>L'equipe A&amp;C Academy</strong></p>
          </div>
          <div style='background:#ebe2d3;padding:14px 28px;text-align:center;font-size:.78rem;color:#8b7866;'>
            A&amp;C Academy &mdash; Sidi Bel Abbes, Algerie
          </div>
        </div>
        </body></html>";
        $mail->AltBody = "يرجى التقدم إلى الأكاديمية لإجراء المقابلة.";
        $mail->send();
    } catch(Exception $e) {}
}
 
function envoyerEmailEnseignantAccepte($email, $prenom, $nom, $specialite, $pwd_temp) {
    require_once '../PHPMailer/src/PHPMailer.php';
    require_once '../PHPMailer/src/SMTP.php';
    require_once '../PHPMailer/src/Exception.php';
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP(); $mail->Host='smtp.gmail.com'; $mail->SMTPAuth=true;
        $mail->Username='a.c.academy220@gmail.com'; $mail->Password='iswwvydzueimqoil';
        $mail->SMTPSecure='tls'; $mail->Port=587; $mail->CharSet='UTF-8';
        $mail->setFrom('a.c.academy220@gmail.com','A&C Academy');
        $mail->addAddress($email, $prenom.' '.$nom);
        $mail->isHTML(true);
        $mail->Subject = 'Candidature acceptee - Vos identifiants A&C Academy';
        $mail->Body = "
        <html><body style='font-family:Arial,sans-serif;background:#f5efe6;padding:20px;'>
        <div style='max-width:560px;margin:0 auto;background:#fff;border-radius:14px;overflow:hidden;'>
          <div style='background:#2b1d13;padding:24px 28px;text-align:center;'>
            <h2 style='color:#f5efe6;margin:0;font-weight:400;'>A&amp;C Academy</h2>
            <p style='color:rgba(245,239,230,.6);margin:6px 0 0;font-size:.85rem;'>Candidature acceptee !</p>
          </div>
          <div style='padding:28px;'>
            <p style='color:#2b1d13;'>Bonjour <strong>{$prenom} {$nom}</strong>,</p>
            <p style='color:#5a4638;font-size:.9rem;line-height:1.7;'>
              Nous avons le plaisir de vous informer que votre candidature a ete <strong style='color:#16a34a;'>acceptee</strong>.<br>
              Voici vos identifiants pour acceder a votre espace enseignant :
            </p>
            <div style='background:#fff8f0;border-radius:10px;padding:20px;margin:16px 0;border-left:4px solid #c97b4a;'>
              <p style='margin:0 0 6px;font-size:.85rem;color:#8b7866;font-weight:600;'>Identifiants de connexion :</p>
              <p style='margin:0 0 6px;color:#2b1d13;'><strong>Email :</strong> {$email}</p>
              <p style='margin:0 0 16px;color:#2b1d13;'><strong>Mot de passe temporaire :</strong>
                <span style='font-family:monospace;background:#ebe2d3;padding:3px 8px;border-radius:6px;font-size:1rem;'>{$pwd_temp}</span>
              </p>
              <p style='margin:0;color:#dc2626;font-size:.85rem;'>Veuillez changer votre mot de passe apres la premiere connexion.</p>
            </div>
            <div style='background:#f5efe6;border-radius:10px;padding:14px 16px;margin-top:16px;'>
              <p style='margin:0;font-size:.85rem;color:#8b7866;'>Pour toute question :</p>
              <p style='margin:6px 0 0;color:#2b1d13;font-weight:600;'>a.c.academy220@gmail.com</p>
              <p style='margin:4px 0 0;color:#2b1d13;font-weight:600;'>+213 657 10 17 66</p>
            </div>
            <p style='color:#5a4638;font-size:.88rem;margin-top:20px;'>Cordialement,<br><strong>L'equipe A&amp;C Academy</strong></p>
          </div>
          <div style='background:#ebe2d3;padding:14px 28px;text-align:center;font-size:.78rem;color:#8b7866;'>
            A&amp;C Academy &mdash; Sidi Bel Abbes, Algerie
          </div>
        </div>
        </body></html>";
        $mail->AltBody = "Bonjour {$prenom} {$nom}, candidature acceptee. Email: {$email} | MDP: {$pwd_temp}";
        $mail->send();
    } catch(Exception $e) {}
}
 
// ================================================
// ACTIONS ETUDIANTS
// ================================================
if(isset($_GET['action']) && $_GET['action']==='accepter' && isset($_GET['id'])) {
    $insc = $pdo->prepare("SELECT * FROM inscriptions WHERE id=?");
    $insc->execute([$_GET['id']]);
    $etudiant = $insc->fetch();
    if($etudiant) {
        // Générer pwd_temp TOUJOURS
        $pwd_temp = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 10);
        $hash = password_hash($pwd_temp, PASSWORD_DEFAULT);
        $exist = $pdo->prepare("SELECT id FROM eleves WHERE email_login=?");
        $exist->execute([$etudiant['email']]);
        if(!$exist->fetch()) {
            $pdo->prepare("INSERT INTO eleves (nom,prenom,tel,email,profil,niveau,statut,date_inscription,email_login,password_login) VALUES (?,?,?,?,?,?,'actif',NOW(),?,?)")->execute([
                $etudiant['nom'],$etudiant['prenom'],$etudiant['tel'],$etudiant['email'],
                $etudiant['profil'],$etudiant['niveau'],$etudiant['email'],$hash
            ]);
        } else {
            // Mettre à jour le mot de passe si l'élève existe déjà
            $pdo->prepare("UPDATE eleves SET password_login=? WHERE email_login=?")->execute([$hash, $etudiant['email']]);
        }
        // Toujours sauvegarder pwd_temp
        $pdo->prepare("UPDATE inscriptions SET pwd_temp=?, statut='accepte' WHERE id=?")->execute([$pwd_temp, $_GET['id']]);
    }
    header('Location: inscriptions.php?tab=etudiants&show_send_etu='.$_GET['id']); exit;
}
 
if(isset($_GET['send_etu']) && isset($_GET['id'])) {
    $insc = $pdo->prepare("SELECT * FROM inscriptions WHERE id=?");
    $insc->execute([$_GET['id']]);
    $etudiant = $insc->fetch();
    $eleve = $pdo->prepare("SELECT * FROM eleves WHERE email_login=?");
    $eleve->execute([$etudiant['email']]);
    $el = $eleve->fetch();
    if($etudiant && $el) {
        $pwd_temp = $etudiant['pwd_temp'] ?? '(voir admin)';
        envoyerEmailEtudiant($etudiant['email'], $etudiant['prenom'], $etudiant['nom'], $etudiant['profil'], $etudiant['niveau'], $el['email_login'], $pwd_temp);
        $pdo->prepare("UPDATE inscriptions SET pwd_temp=NULL WHERE id=?")->execute([$_GET['id']]);
    }
    header('Location: inscriptions.php?tab=etudiants&sent_etu=1'); exit;
}
 
if(isset($_GET['lu_etu']) && isset($_GET['id'])) {
    $insc = $pdo->prepare("SELECT * FROM inscriptions WHERE id=?");
    $insc->execute([$_GET['id']]);
    $etudiant = $insc->fetch();
    if($etudiant) envoyerEmailLuEtudiant($etudiant['email'], $etudiant['prenom'], $etudiant['nom']);
    header('Location: inscriptions.php?tab=etudiants&sent_etu=1'); exit;
}
 
if(isset($_GET['action']) && $_GET['action']==='refuser' && isset($_GET['id'])) {
    $insc = $pdo->prepare("SELECT * FROM inscriptions WHERE id=?");
    $insc->execute([$_GET['id']]);
    $etudiant = $insc->fetch();
    $pdo->prepare("UPDATE inscriptions SET statut='refuse' WHERE id=?")->execute([$_GET['id']]);
    if($etudiant && $etudiant['email']) {
        require_once '../PHPMailer/src/PHPMailer.php';
        require_once '../PHPMailer/src/SMTP.php';
        require_once '../PHPMailer/src/Exception.php';
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP(); $mail->Host='smtp.gmail.com'; $mail->SMTPAuth=true;
            $mail->Username='a.c.academy220@gmail.com'; $mail->Password='iswwvydzueimqoil';
            $mail->SMTPSecure='tls'; $mail->Port=587; $mail->CharSet='UTF-8';
            $mail->setFrom('a.c.academy220@gmail.com','A&C Academy');
            $mail->addAddress($etudiant['email'],$etudiant['prenom'].' '.$etudiant['nom']);
            $mail->isHTML(true);
            $mail->Subject="Demande d'inscription - A&C Academy";
            $mail->Body="<html><body style='font-family:Arial,sans-serif;background:#f5efe6;padding:20px;'>
            <div style='max-width:560px;margin:0 auto;background:#fff;border-radius:14px;overflow:hidden;'>
              <div style='background:#2b1d13;padding:24px 28px;text-align:center;'><h2 style='color:#f5efe6;margin:0;font-weight:400;'>A&amp;C Academy</h2></div>
              <div style='padding:28px;'>
                <p style='color:#2b1d13;'>Bonjour <strong>{$etudiant['prenom']} {$etudiant['nom']}</strong>,</p>
                <p style='color:#5a4638;font-size:.9rem;line-height:1.7;'>Apres examen de votre dossier, nous ne sommes pas en mesure de donner suite a votre demande pour le moment.</p>
                <div style='background:#f5efe6;border-radius:10px;padding:14px 16px;margin-top:16px;'>
                  <p style='margin:0;font-size:.85rem;color:#8b7866;'>Pour plus d'informations :</p>
                  <p style='margin:6px 0 0;color:#2b1d13;font-weight:600;'>a.c.academy220@gmail.com</p>
                  <p style='margin:4px 0 0;color:#2b1d13;font-weight:600;'>+213 657 10 17 66</p>
                </div>
                <p style='color:#5a4638;font-size:.88rem;margin-top:20px;'>Cordialement,<br><strong>L'equipe A&amp;C Academy</strong></p>
              </div>
              <div style='background:#ebe2d3;padding:14px 28px;text-align:center;font-size:.78rem;color:#8b7866;'>A&amp;C Academy &mdash; Sidi Bel Abbes, Algerie</div>
            </div></body></html>";
            $mail->send();
        } catch(Exception $e) {}
    }
    header('Location: inscriptions.php?tab=etudiants&refused_etu=1'); exit;
}
 
if(isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM inscriptions WHERE id=?")->execute([$_GET['delete']]);
    header('Location: inscriptions.php?tab=etudiants'); exit;
}
 
// ================================================
// ACTIONS ENSEIGNANTS
// ================================================
if(isset($_GET['lu_ens']) && isset($_GET['ens_id'])) {
    $cand = $pdo->prepare("SELECT * FROM candidatures_enseignants WHERE id=?");
    $cand->execute([$_GET['ens_id']]);
    $c = $cand->fetch();
    if($c) envoyerEmailEntretien($c['email'], $c['prenom'], $c['nom'], $c['specialite']);
    header('Location: inscriptions.php?tab=enseignants&sent_ens=1'); exit;
}
 
if(isset($_GET['action_ens']) && $_GET['action_ens']==='accepter' && isset($_GET['ens_id'])) {
    $cand = $pdo->prepare("SELECT * FROM candidatures_enseignants WHERE id=?");
    $cand->execute([$_GET['ens_id']]);
    $c = $cand->fetch();
    if($c) {
        $pwd_temp = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 10);
        $hash = password_hash($pwd_temp, PASSWORD_DEFAULT);
        $exist = $pdo->prepare("SELECT id FROM enseignants WHERE email_login=?");
        $exist->execute([$c['email']]);
        if(!$exist->fetch()) {
            $pdo->prepare("INSERT INTO enseignants (nom,prenom,specialite,experience,niveaux,motivation,tel,email,email_login,password_login,statut,date_ajout) VALUES (?,?,?,?,?,?,?,?,?,?,'actif',NOW())")->execute([
                $c['nom'],$c['prenom'],$c['specialite'],$c['experience'],$c['niveaux'],$c['motivation'],$c['tel'],$c['email'],$c['email'],$hash
            ]);
        }
        $pdo->prepare("UPDATE candidatures_enseignants SET statut='accepte' WHERE id=?")->execute([$c['id']]);
        envoyerEmailEnseignantAccepte($c['email'], $c['prenom'], $c['nom'], $c['specialite'], $pwd_temp);
    }
    header('Location: inscriptions.php?tab=enseignants&accepted=1'); exit;
}
 
if(isset($_GET['action_ens']) && $_GET['action_ens']==='refuser' && isset($_GET['ens_id'])) {
    $cand = $pdo->prepare("SELECT * FROM candidatures_enseignants WHERE id=?");
    $cand->execute([$_GET['ens_id']]);
    $c = $cand->fetch();
    $pdo->prepare("UPDATE candidatures_enseignants SET statut='refuse' WHERE id=?")->execute([$_GET['ens_id']]);
    if($c) {
        require_once '../PHPMailer/src/PHPMailer.php';
        require_once '../PHPMailer/src/SMTP.php';
        require_once '../PHPMailer/src/Exception.php';
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP(); $mail->Host='smtp.gmail.com'; $mail->SMTPAuth=true;
            $mail->Username='a.c.academy220@gmail.com'; $mail->Password='iswwvydzueimqoil';
            $mail->SMTPSecure='tls'; $mail->Port=587; $mail->CharSet='UTF-8';
            $mail->setFrom('a.c.academy220@gmail.com','A&C Academy');
            $mail->addAddress($c['email'],$c['prenom'].' '.$c['nom']);
            $mail->isHTML(true);
            $mail->Subject='Candidature enseignant - A&C Academy';
            $mail->Body="<html><body style='font-family:Arial,sans-serif;background:#f5efe6;padding:20px;'>
            <div style='max-width:560px;margin:0 auto;background:#fff;border-radius:14px;overflow:hidden;'>
              <div style='background:#2b1d13;padding:24px 28px;text-align:center;'><h2 style='color:#f5efe6;margin:0;font-weight:400;'>A&amp;C Academy</h2></div>
              <div style='padding:28px;'>
                <p style='color:#2b1d13;'>Bonjour <strong>{$c['prenom']} {$c['nom']}</strong>,</p>
                <p style='color:#5a4638;font-size:.9rem;line-height:1.7;'>Apres examen de votre candidature, nous ne sommes pas en mesure de donner suite pour le moment.</p>
                <div style='background:#f5efe6;border-radius:10px;padding:14px 16px;margin-top:16px;'>
                  <p style='margin:0;font-size:.85rem;color:#8b7866;'>Pour plus d'informations :</p>
                  <p style='margin:6px 0 0;color:#2b1d13;font-weight:600;'>a.c.academy220@gmail.com</p>
                  <p style='margin:4px 0 0;color:#2b1d13;font-weight:600;'>+213 657 10 17 66</p>
                </div>
                <p style='color:#5a4638;font-size:.88rem;margin-top:20px;'>Cordialement,<br><strong>L'equipe A&amp;C Academy</strong></p>
              </div>
              <div style='background:#ebe2d3;padding:14px 28px;text-align:center;font-size:.78rem;color:#8b7866;'>A&amp;C Academy &mdash; Sidi Bel Abbes, Algerie</div>
            </div></body></html>";
            $mail->send();
        } catch(Exception $e) {}
    }
    header('Location: inscriptions.php?tab=enseignants&refused=1'); exit;
}
 
if(isset($_GET['delete_ens'])) {
    $pdo->prepare("DELETE FROM candidatures_enseignants WHERE id=?")->execute([$_GET['delete_ens']]);
    header('Location: inscriptions.php?tab=enseignants'); exit;
}
 
// ================================================
// DONNEES
// ================================================
$filtre = $_GET['filtre'] ?? 'tous';
$search = $_GET['search'] ?? '';
$where = []; $params = [];
if($filtre !== 'tous') { $where[] = "statut=?"; $params[] = $filtre; }
if($search) { $where[] = "(nom LIKE ? OR prenom LIKE ? OR tel LIKE ? OR email LIKE ?)"; $params = array_merge($params, ["%$search%","%$search%","%$search%","%$search%"]); }
$sql = "SELECT * FROM inscriptions".($where?" WHERE ".implode(" AND ",$where):"")." ORDER BY date_inscription DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$inscriptions = $stmt->fetchAll();
 
$counts = [
    'tous'       => $pdo->query("SELECT COUNT(*) FROM inscriptions")->fetchColumn(),
    'en_attente' => $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut='en_attente'")->fetchColumn(),
    'accepte'    => $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut='accepte'")->fetchColumn(),
    'refuse'     => $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut='refuse'")->fetchColumn(),
];
 
$filtre_ens = $_GET['filtre_ens'] ?? 'tous';
$search_ens = $_GET['search_ens'] ?? '';
$where_ens = []; $params_ens = [];
if($filtre_ens !== 'tous') { $where_ens[] = "statut=?"; $params_ens[] = $filtre_ens; }
if($search_ens) { $where_ens[] = "(nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR specialite LIKE ?)"; $params_ens = array_merge($params_ens, ["%$search_ens%","%$search_ens%","%$search_ens%","%$search_ens%"]); }
$sql_ens = "SELECT * FROM candidatures_enseignants".($where_ens?" WHERE ".implode(" AND ",$where_ens):"")." ORDER BY date_ajout DESC";
$stmt_ens = $pdo->prepare($sql_ens); $stmt_ens->execute($params_ens);
$candidatures = $stmt_ens->fetchAll();
 
$counts_ens = [
    'tous'       => $pdo->query("SELECT COUNT(*) FROM candidatures_enseignants")->fetchColumn(),
    'en_attente' => $pdo->query("SELECT COUNT(*) FROM candidatures_enseignants WHERE statut='en_attente'")->fetchColumn(),
    'accepte'    => $pdo->query("SELECT COUNT(*) FROM candidatures_enseignants WHERE statut='accepte'")->fetchColumn(),
    'refuse'     => $pdo->query("SELECT COUNT(*) FROM candidatures_enseignants WHERE statut='refuse'")->fetchColumn(),
];
 
$tab = $_GET['tab'] ?? 'etudiants';
$show_send_etu = $_GET['show_send_etu'] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Inscriptions — A&C Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css"/>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css"/>
<style>
<?php include 'shared.css.php'; ?>
.detail-cell{font-size:.72rem;color:var(--muted);margin-top:2px}
.tabs{display:flex;gap:4px;margin-bottom:24px;border-bottom:2px solid var(--border);padding-bottom:0}
.tab-btn{padding:10px 22px;border:none;background:none;cursor:pointer;font-family:'Inter',sans-serif;font-size:.88rem;font-weight:500;color:var(--muted);border-bottom:2px solid transparent;margin-bottom:-2px;transition:all .2s;display:flex;align-items:center;gap:7px;border-radius:8px 8px 0 0}
.tab-btn:hover{color:var(--dark);background:var(--bg)}
.tab-btn.active{color:var(--gold-dark);border-bottom-color:var(--gold);background:var(--bg)}
.tab-badge{background:var(--gold);color:#fff;border-radius:50px;padding:1px 8px;font-size:.68rem;font-weight:700}
.tab-badge.red{background:#ef4444}
.btn-lu{background:#eff6ff;border:1.5px solid #bfdbfe;color:#1d4ed8;border-radius:8px;padding:5px 10px;cursor:pointer;font-size:.78rem;display:inline-flex;align-items:center;gap:5px;transition:all .2s;white-space:nowrap;}
.btn-lu:hover{background:#dbeafe;}
</style>
</head>
<body>
<?php include 'navbar.php'; ?>
 
<div class="page-content">
  <div class="page-header">
    <div>
      <h1 class="page-title">Inscriptions</h1>
      <p class="page-sub">Gérez toutes les demandes d'inscription</p>
    </div>
  </div>
 
  <?php if(isset($_GET['accepted_etu'])): ?><div class="alert-success"><i class="fi fi-rr-check-circle"></i> Inscription acceptée !</div><?php endif; ?>
  <?php if(isset($_GET['refused_etu'])): ?><div class="alert-success" style="background:#fef2f2;border-color:#fecaca;color:#dc2626"><i class="fi fi-rr-cross-circle"></i> Inscription refusée — email envoyé.</div><?php endif; ?>
  <?php if(isset($_GET['sent_etu'])): ?><div class="alert-success"><i class="fi fi-rr-envelope"></i> Email envoyé à l'étudiant !</div><?php endif; ?>
  <?php if(isset($_GET['accepted'])): ?><div class="alert-success"><i class="fi fi-rr-check-circle"></i> Candidature acceptée — compte créé et email envoyé !</div><?php endif; ?>
  <?php if(isset($_GET['refused'])): ?><div class="alert-success" style="background:#fef2f2;border-color:#fecaca;color:#dc2626"><i class="fi fi-rr-cross-circle"></i> Candidature refusée — email envoyé.</div><?php endif; ?>
  <?php if(isset($_GET['sent_ens'])): ?><div class="alert-success"><i class="fi fi-rr-envelope"></i> Email de convocation envoyé !</div><?php endif; ?>
 
  <div class="tabs">
    <button class="tab-btn <?= $tab==='etudiants'?'active':'' ?>" onclick="switchTab('etudiants', this)">
      <i class="fi fi-rr-backpack"></i> Étudiants
      <?php if($counts['en_attente'] > 0): ?><span class="tab-badge red"><?= $counts['en_attente'] ?></span>
      <?php else: ?><span class="tab-badge"><?= $counts['tous'] ?></span><?php endif; ?>
    </button>
    <button class="tab-btn <?= $tab==='enseignants'?'active':'' ?>" onclick="switchTab('enseignants', this)">
      <i class="fi fi-rr-chalkboard-user"></i> Enseignants
      <?php if($counts_ens['en_attente'] > 0): ?><span class="tab-badge red"><?= $counts_ens['en_attente'] ?></span>
      <?php else: ?><span class="tab-badge"><?= $counts_ens['tous'] ?></span><?php endif; ?>
    </button>
  </div>
 
  <div id="tab-etudiants" style="display:<?= $tab==='etudiants'?'block':'none' ?>">
    <div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px">
      <div class="stat-card" style="--accent:#c8a96e"><div class="stat-icon" style="background:#fdf6e9"><i class="fi fi-rr-file-add" style="color:#c8a96e"></i></div><div class="stat-body"><div class="stat-num"><?= $counts['tous'] ?></div><div class="stat-label">Total</div></div></div>
      <div class="stat-card" style="--accent:#f59e0b"><div class="stat-icon" style="background:#fffbeb"><i class="fi fi-rr-clock" style="color:#f59e0b"></i></div><div class="stat-body"><div class="stat-num"><?= $counts['en_attente'] ?></div><div class="stat-label">En attente</div></div></div>
      <div class="stat-card" style="--accent:#22c55e"><div class="stat-icon" style="background:#f0fdf4"><i class="fi fi-rr-check-circle" style="color:#22c55e"></i></div><div class="stat-body"><div class="stat-num"><?= $counts['accepte'] ?></div><div class="stat-label">Acceptés</div></div></div>
      <div class="stat-card" style="--accent:#ef4444"><div class="stat-icon" style="background:#fef2f2"><i class="fi fi-rr-cross-circle" style="color:#ef4444"></i></div><div class="stat-body"><div class="stat-num"><?= $counts['refuse'] ?></div><div class="stat-label">Refusés</div></div></div>
    </div>
    <div class="filters-bar">
      <a href="?tab=etudiants&filtre=tous" class="filter-btn <?= $filtre==='tous'?'active':'' ?>"><i class="fi fi-rr-apps"></i> Tous (<?= $counts['tous'] ?>)</a>
      <a href="?tab=etudiants&filtre=en_attente" class="filter-btn <?= $filtre==='en_attente'?'active':'' ?>"><i class="fi fi-rr-clock"></i> En attente (<?= $counts['en_attente'] ?>)</a>
      <a href="?tab=etudiants&filtre=accepte" class="filter-btn <?= $filtre==='accepte'?'active':'' ?>"><i class="fi fi-rr-check"></i> Acceptés (<?= $counts['accepte'] ?>)</a>
      <a href="?tab=etudiants&filtre=refuse" class="filter-btn <?= $filtre==='refuse'?'active':'' ?>"><i class="fi fi-rr-cross"></i> Refusés (<?= $counts['refuse'] ?>)</a>
      <form class="search-wrap" method="GET">
        <input type="hidden" name="tab" value="etudiants"/>
        <input type="hidden" name="filtre" value="<?= $filtre ?>"/>
        <i class="fi fi-rr-search"></i>
        <input type="text" name="search" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>"/>
      </form>
    </div>
    <div class="card"><div class="card-body p0">
      <table class="data-table">
        <thead><tr><th>#</th><th>Élève</th><th>Profil / Niveau</th><th>Contact</th><th>Parent</th><th>Soutien</th><th>Date</th><th>Statut</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach($inscriptions as $i): ?>
          <tr>
            <td class="td-muted td-sm"><?= $i['id'] ?></td>
            <td><div class="td-name"><?= htmlspecialchars($i['nom'].' '.$i['prenom']) ?></div><div class="detail-cell"><?= $i['ddn']??'' ?> · <?= $i['sexe']??'' ?></div></td>
            <td><div style="font-weight:600;font-size:.82rem"><?= htmlspecialchars($i['profil']) ?></div><div class="detail-cell"><?= htmlspecialchars($i['niveau']) ?></div></td>
            <td>
              <div class="detail-cell"><i class="fi fi-rr-phone-call" style="margin-right:4px;color:var(--gold)"></i><?= htmlspecialchars($i['tel']) ?></div>
              <?php if($i['email']): ?><div class="detail-cell"><i class="fi fi-rr-envelope" style="margin-right:4px;color:var(--gold)"></i><?= htmlspecialchars($i['email']) ?></div><?php endif; ?>
            </td>
            <td><?php if($i['pnom']): ?><div class="td-sub"><?= htmlspecialchars($i['pnom']) ?></div><?php if($i['ptel']): ?><div class="detail-cell"><i class="fi fi-rr-phone-call" style="margin-right:4px;color:var(--gold)"></i><?= htmlspecialchars($i['ptel']) ?></div><?php endif; ?><?php else: ?><span class="td-muted">—</span><?php endif; ?></td>
            <td><?php if($i['soutien']): ?><div class="detail-cell" style="max-width:120px"><?= htmlspecialchars(substr($i['soutien'],0,50)) ?></div><?php else: ?><span class="td-muted">—</span><?php endif; ?></td>
            <td class="td-muted td-sm"><?= date('d/m/Y',strtotime($i['date_inscription'])) ?></td>
            <td>
              <?php if($i['statut']==='en_attente'): ?><span class="badge warning"><i class="fi fi-rr-clock"></i> Attente</span>
              <?php elseif($i['statut']==='accepte'): ?><span class="badge success"><i class="fi fi-rr-check"></i> Accepté</span>
              <?php else: ?><span class="badge danger"><i class="fi fi-rr-cross"></i> Refusé</span><?php endif; ?>
            </td>
            <td>
              <div class="btn-group">
                <button class="btn-lu" onclick="ouvrirLuEtu(<?= $i['id'] ?>, '<?= htmlspecialchars($i['nom'].' '.$i['prenom']) ?>')" title="Envoyer message"><i class="fi fi-rr-envelope"></i> Lu</button>
                <?php if($i['statut']!=='accepte'): ?>
                <button class="btn btn-success btn-sm" onclick="ouvrirConfirmEtu(<?= $i['id'] ?>, '<?= htmlspecialchars($i['nom'].' '.$i['prenom']) ?>', '<?= htmlspecialchars($i['profil']) ?>', 'accepter')"><i class="fi fi-rr-check"></i></button>
                <?php endif; ?>
                <?php if($i['statut']!=='refuse'): ?>
                <button class="btn btn-danger btn-sm" onclick="ouvrirConfirmEtu(<?= $i['id'] ?>, '<?= htmlspecialchars($i['nom'].' '.$i['prenom']) ?>', '<?= htmlspecialchars($i['profil']) ?>', 'refuser')"><i class="fi fi-rr-cross"></i></button>
                <?php endif; ?>
                <button class="btn btn-outline btn-sm" onclick="ouvrirSupprEtu(<?= $i['id'] ?>, '<?= htmlspecialchars($i['nom'].' '.$i['prenom']) ?>')"><i class="fi fi-rr-trash"></i></button>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($inscriptions)): ?><tr><td colspan="9" class="td-empty"><i class="fi fi-rr-file-add" style="font-size:2rem;display:block;margin-bottom:8px;color:var(--border2)"></i>Aucune inscription trouvée</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div></div>
  </div>
 
  <div id="tab-enseignants" style="display:<?= $tab==='enseignants'?'block':'none' ?>">
    <div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px">
      <div class="stat-card" style="--accent:#c8a96e"><div class="stat-icon" style="background:#fdf6e9"><i class="fi fi-rr-chalkboard-user" style="color:#c8a96e"></i></div><div class="stat-body"><div class="stat-num"><?= $counts_ens['tous'] ?></div><div class="stat-label">Total</div></div></div>
      <div class="stat-card" style="--accent:#f59e0b"><div class="stat-icon" style="background:#fffbeb"><i class="fi fi-rr-clock" style="color:#f59e0b"></i></div><div class="stat-body"><div class="stat-num"><?= $counts_ens['en_attente'] ?></div><div class="stat-label">En attente</div></div></div>
      <div class="stat-card" style="--accent:#22c55e"><div class="stat-icon" style="background:#f0fdf4"><i class="fi fi-rr-check-circle" style="color:#22c55e"></i></div><div class="stat-body"><div class="stat-num"><?= $counts_ens['accepte'] ?></div><div class="stat-label">Acceptés</div></div></div>
      <div class="stat-card" style="--accent:#ef4444"><div class="stat-icon" style="background:#fef2f2"><i class="fi fi-rr-cross-circle" style="color:#ef4444"></i></div><div class="stat-body"><div class="stat-num"><?= $counts_ens['refuse'] ?></div><div class="stat-label">Refusés</div></div></div>
    </div>
    <div class="filters-bar">
      <a href="?tab=enseignants&filtre_ens=tous" class="filter-btn <?= $filtre_ens==='tous'?'active':'' ?>"><i class="fi fi-rr-apps"></i> Tous (<?= $counts_ens['tous'] ?>)</a>
      <a href="?tab=enseignants&filtre_ens=en_attente" class="filter-btn <?= $filtre_ens==='en_attente'?'active':'' ?>"><i class="fi fi-rr-clock"></i> En attente (<?= $counts_ens['en_attente'] ?>)</a>
      <a href="?tab=enseignants&filtre_ens=accepte" class="filter-btn <?= $filtre_ens==='accepte'?'active':'' ?>"><i class="fi fi-rr-check"></i> Acceptés (<?= $counts_ens['accepte'] ?>)</a>
      <a href="?tab=enseignants&filtre_ens=refuse" class="filter-btn <?= $filtre_ens==='refuse'?'active':'' ?>"><i class="fi fi-rr-cross"></i> Refusés (<?= $counts_ens['refuse'] ?>)</a>
      <form class="search-wrap" method="GET">
        <input type="hidden" name="tab" value="enseignants"/>
        <input type="hidden" name="filtre_ens" value="<?= $filtre_ens ?>"/>
        <i class="fi fi-rr-search"></i>
        <input type="text" name="search_ens" placeholder="Rechercher..." value="<?= htmlspecialchars($search_ens) ?>"/>
      </form>
    </div>
    <div class="card"><div class="card-body p0">
      <table class="data-table">
        <thead><tr><th>#</th><th>Candidat</th><th>Spécialité</th><th>Expérience / Niveaux</th><th>Contact</th><th>Date</th><th>Statut</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach($candidatures as $c): ?>
          <tr>
            <td class="td-muted td-sm"><?= $c['id'] ?></td>
            <td><div class="td-name"><?= htmlspecialchars($c['nom'].' '.$c['prenom']) ?></div></td>
            <td><div style="font-weight:600;font-size:.82rem"><?= htmlspecialchars($c['specialite']) ?></div></td>
            <td>
              <?php if($c['experience']): ?><div class="detail-cell"><i class="fi fi-rr-star" style="margin-right:4px;color:var(--gold)"></i><?= htmlspecialchars($c['experience']) ?></div><?php endif; ?>
              <?php if($c['niveaux']): ?><div class="detail-cell"><i class="fi fi-rr-apps" style="margin-right:4px;color:var(--gold)"></i><?= htmlspecialchars(substr($c['niveaux'],0,40)) ?></div><?php endif; ?>
            </td>
            <td>
              <div class="detail-cell"><i class="fi fi-rr-phone-call" style="margin-right:4px;color:var(--gold)"></i><?= htmlspecialchars($c['tel']) ?></div>
              <div class="detail-cell"><i class="fi fi-rr-envelope" style="margin-right:4px;color:var(--gold)"></i><?= htmlspecialchars($c['email']) ?></div>
            </td>
            <td class="td-muted td-sm"><?= date('d/m/Y',strtotime($c['date_ajout'])) ?></td>
            <td>
              <?php if($c['statut']==='en_attente'): ?><span class="badge warning"><i class="fi fi-rr-clock"></i> Attente</span>
              <?php elseif($c['statut']==='accepte'): ?><span class="badge success"><i class="fi fi-rr-check"></i> Accepté</span>
              <?php else: ?><span class="badge danger"><i class="fi fi-rr-cross"></i> Refusé</span><?php endif; ?>
            </td>
            <td>
              <div class="btn-group">
                <button class="btn-lu" onclick="ouvrirLuEns(<?= $c['id'] ?>, '<?= htmlspecialchars($c['nom'].' '.$c['prenom']) ?>', '<?= htmlspecialchars($c['specialite']) ?>')" title="Envoyer convocation"><i class="fi fi-rr-envelope"></i> Lu</button>
                <?php if($c['statut']!=='accepte'): ?>
                <button class="btn btn-success btn-sm" onclick="ouvrirConfirmEns(<?= $c['id'] ?>, '<?= htmlspecialchars($c['nom'].' '.$c['prenom']) ?>', '<?= htmlspecialchars($c['specialite']) ?>', 'accepter')"><i class="fi fi-rr-check"></i></button>
                <?php endif; ?>
                <?php if($c['statut']!=='refuse'): ?>
                <button class="btn btn-danger btn-sm" onclick="ouvrirConfirmEns(<?= $c['id'] ?>, '<?= htmlspecialchars($c['nom'].' '.$c['prenom']) ?>', '<?= htmlspecialchars($c['specialite']) ?>', 'refuser')"><i class="fi fi-rr-cross"></i></button>
                <?php endif; ?>
                <button class="btn btn-outline btn-sm" onclick="ouvrirSupprEns(<?= $c['id'] ?>, '<?= htmlspecialchars($c['nom'].' '.$c['prenom']) ?>')"><i class="fi fi-rr-trash"></i></button>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($candidatures)): ?><tr><td colspan="8" class="td-empty"><i class="fi fi-rr-chalkboard-user" style="font-size:2rem;display:block;margin-bottom:8px;color:var(--border2)"></i>Aucune candidature trouvée</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div></div>
  </div>
</div>
 
<!-- MODALS -->
<div class="modal" id="mConfirmEtu">
  <div class="modal-card" style="max-width:440px">
    <div class="modal-header"><h3 class="modal-title" id="confirmEtuTitle"></h3><button class="modal-close" onclick="document.getElementById('mConfirmEtu').classList.remove('open')"><i class="fi fi-rr-cross"></i></button></div>
    <div style="padding:20px 28px">
      <p style="color:var(--dark);font-size:.92rem;margin-bottom:8px" id="confirmEtuMsg"></p>
      <p style="font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--dark);font-weight:600;margin-bottom:4px" id="confirmEtuNom"></p>
      <p style="font-size:.82rem;color:var(--gold-dark);margin-bottom:16px" id="confirmEtuProfil"></p>
      <div id="confirmEtuInfo"></div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="document.getElementById('mConfirmEtu').classList.remove('open')"><i class="fi fi-rr-cross"></i> Annuler</button>
      <a id="confirmEtuLien" href="#" class="btn btn-success"><i class="fi fi-rr-check"></i> Confirmer</a>
    </div>
  </div>
</div>
<div class="modal" id="mLuEtu">
  <div class="modal-card" style="max-width:420px">
    <div class="modal-header"><h3 class="modal-title"><i class="fi fi-rr-envelope" style="color:#1d4ed8;margin-right:8px"></i>Envoyer message</h3><button class="modal-close" onclick="document.getElementById('mLuEtu').classList.remove('open')"><i class="fi fi-rr-cross"></i></button></div>
    <div style="padding:20px 28px">
      <p style="color:var(--dark);font-size:.92rem;margin-bottom:8px">Envoyer un message de convocation à</p>
      <p style="font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--dark);font-weight:600;margin-bottom:16px" id="luEtuNom"></p>
      <div style="background:#fff8f0;border:1px solid #fed7aa;border-radius:10px;padding:14px 16px;font-size:.85rem;color:#92400e;line-height:1.7;">
        <strong>Message qui sera envoyé :</strong><br><br>
        &#9888; يرجى التقدم إلى الأكاديمية لإتمام الإجراءات اللازمة.<br>
        <em>Veuillez vous présenter à l'académie afin d'effectuer les démarches nécessaires.</em>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="document.getElementById('mLuEtu').classList.remove('open')"><i class="fi fi-rr-cross"></i> Annuler</button>
      <a id="luEtuLien" href="#" class="btn" style="background:#1d4ed8;color:#fff"><i class="fi fi-rr-paper-plane"></i> Envoyer</a>
    </div>
  </div>
</div>
<div class="modal" id="mSupprEtu">
  <div class="modal-card" style="max-width:400px">
    <div class="modal-header"><h3 class="modal-title"><i class="fi fi-rr-trash" style="color:#ef4444;margin-right:8px"></i>Supprimer l'inscription</h3><button class="modal-close" onclick="document.getElementById('mSupprEtu').classList.remove('open')"><i class="fi fi-rr-cross"></i></button></div>
    <div style="padding:20px 28px">
      <p style="color:var(--dark);font-size:.92rem;margin-bottom:8px">Voulez-vous vraiment supprimer l'inscription de</p>
      <p style="font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--dark);font-weight:600;margin-bottom:16px" id="supprEtuNom"></p>
      <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:13px 16px;font-size:.82rem;color:#dc2626;display:flex;align-items:flex-start;gap:8px"><i class="fi fi-rr-info" style="flex-shrink:0;margin-top:2px"></i><span>Cette action est irréversible.</span></div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="document.getElementById('mSupprEtu').classList.remove('open')"><i class="fi fi-rr-cross"></i> Annuler</button>
      <a id="supprEtuLien" href="#" class="btn btn-danger"><i class="fi fi-rr-trash"></i> Supprimer</a>
    </div>
  </div>
</div>
<div class="modal" id="mConfirmEns">
  <div class="modal-card" style="max-width:440px">
    <div class="modal-header"><h3 class="modal-title" id="confirmEnsTitle"></h3><button class="modal-close" onclick="document.getElementById('mConfirmEns').classList.remove('open')"><i class="fi fi-rr-cross"></i></button></div>
    <div style="padding:20px 28px">
      <p style="color:var(--dark);font-size:.92rem;margin-bottom:8px" id="confirmEnsMsg"></p>
      <p style="font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--dark);font-weight:600;margin-bottom:4px" id="confirmEnsNom"></p>
      <p style="font-size:.82rem;color:var(--gold-dark);margin-bottom:16px" id="confirmEnsSpec"></p>
      <div id="confirmEnsInfo"></div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="document.getElementById('mConfirmEns').classList.remove('open')"><i class="fi fi-rr-cross"></i> Annuler</button>
      <a id="confirmEnsLien" href="#" class="btn btn-success"><i class="fi fi-rr-check"></i> Confirmer</a>
    </div>
  </div>
</div>
<div class="modal" id="mLuEns">
  <div class="modal-card" style="max-width:420px">
    <div class="modal-header"><h3 class="modal-title"><i class="fi fi-rr-envelope" style="color:#1d4ed8;margin-right:8px"></i>Envoyer convocation</h3><button class="modal-close" onclick="document.getElementById('mLuEns').classList.remove('open')"><i class="fi fi-rr-cross"></i></button></div>
    <div style="padding:20px 28px">
      <p style="color:var(--dark);font-size:.92rem;margin-bottom:8px">Envoyer un email de convocation à</p>
      <p style="font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--dark);font-weight:600;margin-bottom:4px" id="luEnsNom"></p>
      <p style="font-size:.82rem;color:var(--gold-dark);margin-bottom:16px" id="luEnsSpec"></p>
      <div style="background:#fff8f0;border:1px solid #fed7aa;border-radius:10px;padding:14px 16px;font-size:.85rem;color:#92400e;line-height:1.7;">
        <strong>Message qui sera envoyé :</strong><br><br>
        &#128197; يرجى التقدم إلى الأكاديمية لإجراء المقابلة.<br>
        <em>Veuillez vous rapprocher de l'académie afin de convenir d'un entretien.</em>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="document.getElementById('mLuEns').classList.remove('open')"><i class="fi fi-rr-cross"></i> Annuler</button>
      <a id="luEnsLien" href="#" class="btn" style="background:#1d4ed8;color:#fff"><i class="fi fi-rr-paper-plane"></i> Envoyer</a>
    </div>
  </div>
</div>
<div class="modal" id="mSupprEns">
  <div class="modal-card" style="max-width:400px">
    <div class="modal-header"><h3 class="modal-title"><i class="fi fi-rr-trash" style="color:#ef4444;margin-right:8px"></i>Supprimer la candidature</h3><button class="modal-close" onclick="document.getElementById('mSupprEns').classList.remove('open')"><i class="fi fi-rr-cross"></i></button></div>
    <div style="padding:20px 28px">
      <p style="color:var(--dark);font-size:.92rem;margin-bottom:8px">Voulez-vous vraiment supprimer la candidature de</p>
      <p style="font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--dark);font-weight:600;margin-bottom:16px" id="supprEnsNom"></p>
      <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:13px 16px;font-size:.82rem;color:#dc2626;display:flex;align-items:flex-start;gap:8px"><i class="fi fi-rr-info" style="flex-shrink:0;margin-top:2px"></i><span>Cette action est irréversible.</span></div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="document.getElementById('mSupprEns').classList.remove('open')"><i class="fi fi-rr-cross"></i> Annuler</button>
      <a id="supprEnsLien" href="#" class="btn btn-danger"><i class="fi fi-rr-trash"></i> Supprimer</a>
    </div>
  </div>
</div>

<?php if($show_send_etu): ?>
<div class="modal open" id="mSendEtuAuto">
  <div class="modal-card" style="max-width:440px">
    <div class="modal-header"><h3 class="modal-title"><i class="fi fi-rr-check-circle" style="color:#22c55e;margin-right:8px"></i>Inscription acceptée !</h3></div>
    <div style="padding:20px 28px">
      <p style="color:var(--dark);font-size:.92rem;margin-bottom:16px">Voulez-vous envoyer les identifiants de connexion par email à l'étudiant ?</p>
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:13px 16px;font-size:.82rem;color:#166534;display:flex;align-items:flex-start;gap:8px">
        <i class="fi fi-rr-info" style="flex-shrink:0;margin-top:2px"></i>
        <span>L'email contiendra les identifiants de connexion.</span>
      </div>
    </div>
    <div class="modal-footer">
      <a href="?tab=etudiants&accepted_etu=1" class="btn btn-outline"><i class="fi fi-rr-cross"></i> Non, plus tard</a>
      <a href="?send_etu=1&id=<?= $show_send_etu ?>&tab=etudiants" class="btn btn-success"><i class="fi fi-rr-paper-plane"></i> Oui, envoyer</a>
    </div>
  </div>
</div>
<?php endif; ?>
 
<script>
document.querySelectorAll('.modal').forEach(m => m.addEventListener('click', e => { if(e.target===m) m.classList.remove('open'); }));
function switchTab(tab, btn) {
  document.getElementById('tab-etudiants').style.display   = tab==='etudiants'   ? 'block' : 'none';
  document.getElementById('tab-enseignants').style.display = tab==='enseignants' ? 'block' : 'none';
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  history.replaceState(null,'','?tab='+tab);
}
function ouvrirConfirmEtu(id, nom, profil, action) {
  var isAccept = action === 'accepter';
  document.getElementById('confirmEtuTitle').innerHTML = isAccept ? '<i class="fi fi-rr-check-circle" style="color:#22c55e;margin-right:8px"></i>Accepter l\'inscription' : '<i class="fi fi-rr-cross-circle" style="color:#ef4444;margin-right:8px"></i>Refuser l\'inscription';
  document.getElementById('confirmEtuMsg').textContent = isAccept ? 'Voulez-vous vraiment accepter l\'inscription de' : 'Voulez-vous vraiment refuser l\'inscription de';
  document.getElementById('confirmEtuNom').textContent = nom;
  document.getElementById('confirmEtuProfil').textContent = profil;
  var info = document.getElementById('confirmEtuInfo');
  info.style.cssText = isAccept ? 'background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:13px 16px;font-size:.82rem;color:#166534;display:flex;align-items:flex-start;gap:8px' : 'background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:13px 16px;font-size:.82rem;color:#dc2626;display:flex;align-items:flex-start;gap:8px';
  info.innerHTML = '<i class="fi fi-rr-info" style="flex-shrink:0;margin-top:2px"></i><span>' + (isAccept ? 'Un compte étudiant sera créé et vous pourrez envoyer les identifiants par email.' : 'Un email de notification sera envoyé à l\'étudiant.') + '</span>';
  var btn = document.getElementById('confirmEtuLien');
  btn.href = '?action=' + action + '&id=' + id + '&tab=etudiants';
  btn.className = isAccept ? 'btn btn-success' : 'btn btn-danger';
  btn.innerHTML = isAccept ? '<i class="fi fi-rr-check"></i> Oui, accepter' : '<i class="fi fi-rr-cross"></i> Oui, refuser';
  document.getElementById('mConfirmEtu').classList.add('open');
}
function ouvrirLuEtu(id, nom) {
  document.getElementById('luEtuNom').textContent = nom;
  document.getElementById('luEtuLien').href = '?lu_etu=1&id=' + id + '&tab=etudiants';
  document.getElementById('mLuEtu').classList.add('open');
}
function ouvrirSupprEtu(id, nom) {
  document.getElementById('supprEtuNom').textContent = nom;
  document.getElementById('supprEtuLien').href = '?delete=' + id + '&tab=etudiants';
  document.getElementById('mSupprEtu').classList.add('open');
}
function ouvrirConfirmEns(id, nom, spec, action) {
  var isAccept = action === 'accepter';
  document.getElementById('confirmEnsTitle').innerHTML = isAccept ? '<i class="fi fi-rr-check-circle" style="color:#22c55e;margin-right:8px"></i>Accepter la candidature' : '<i class="fi fi-rr-cross-circle" style="color:#ef4444;margin-right:8px"></i>Refuser la candidature';
  document.getElementById('confirmEnsMsg').textContent = isAccept ? 'Voulez-vous vraiment accepter la candidature de' : 'Voulez-vous vraiment refuser la candidature de';
  document.getElementById('confirmEnsNom').textContent = nom;
  document.getElementById('confirmEnsSpec').textContent = spec;
  var info = document.getElementById('confirmEnsInfo');
  info.style.cssText = isAccept ? 'background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:13px 16px;font-size:.82rem;color:#166534;display:flex;align-items:flex-start;gap:8px' : 'background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:13px 16px;font-size:.82rem;color:#dc2626;display:flex;align-items:flex-start;gap:8px';
  info.innerHTML = '<i class="fi fi-rr-info" style="flex-shrink:0;margin-top:2px"></i><span>' + (isAccept ? 'Un compte enseignant sera créé automatiquement et les identifiants envoyés par email.' : 'Un email de notification sera envoyé au candidat.') + '</span>';
  var btn = document.getElementById('confirmEnsLien');
  btn.href = '?action_ens=' + action + '&ens_id=' + id + '&tab=enseignants';
  btn.className = isAccept ? 'btn btn-success' : 'btn btn-danger';
  btn.innerHTML = isAccept ? '<i class="fi fi-rr-check"></i> Oui, accepter' : '<i class="fi fi-rr-cross"></i> Oui, refuser';
  document.getElementById('mConfirmEns').classList.add('open');
}
function ouvrirLuEns(id, nom, spec) {
  document.getElementById('luEnsNom').textContent = nom;
  document.getElementById('luEnsSpec').textContent = spec;
  document.getElementById('luEnsLien').href = '?lu_ens=1&ens_id=' + id + '&tab=enseignants';
  document.getElementById('mLuEns').classList.add('open');
}
function ouvrirSupprEns(id, nom) {
  document.getElementById('supprEnsNom').textContent = nom;
  document.getElementById('supprEnsLien').href = '?delete_ens=' + id + '&tab=enseignants';
  document.getElementById('mSupprEns').classList.add('open');
}
</script>
</body>