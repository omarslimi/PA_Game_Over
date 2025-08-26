<?php 

$dbData = include('includes/db.php');
$env = $dbData['env'];

$q = 'UPDATE users SET newsletter = 1 WHERE email = :email';
// Préparation de la requête
$req = $bdd->prepare($q);
// Execution de la requête
$req->execute([
    'email' => $_POST['email']
]);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try{
    //configuration du smtp
    $mail->IsSMTP();
    //Adresse IP ou DNS du serveur SMTP
    $mail->Host = 'smtp.office365.com';
    $mail->SMTPAuth = true;
    $mail->Username   = 'gameoverpa@outlook.fr';//EMAIL
    $mail->Password   = $env['SMTP_PASS'];//MOT DE PASSE
    $mail->SMTPSecure = 'tls';
    //Port TCP du serveur SMTP
    $mail->Port = 587;

    //Format d'encodage à utiliser pour les caractères
    $mail->CharSet = 'UTF-8'; 

    //Destinataires
    $mail->addAddress($_POST['email']);

    //Expéditeur
    $mail->setFrom('gameoverpa@outlook.fr','Inscription à la newsletter');
 

    //Contenu
    $mail->isHTML(true);
    $mail->Subject = 'GAME OVER Inscription à la newsletter';
    $mail->Body = 'Merci de vous être inscris à la newsletter:';

    $mail->send();


}catch(Exception $e){
    echo 'message non envoyé. Erreur: ' . $mail->ErrorInfo;
}

header('location: index.php?success');
exit; 



?>