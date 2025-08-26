<?php 

$object = trim($_POST['object']);
$description = trim($_POST['description']);
$sessionEmail = $_POST['sessionEmail'];

if(!$sessionEmail){
    header('location: register.php?message=Vous devez vous connecté pour envoyer un message !');
    exit;
}

if (!isset($object) || empty($object) || !isset($description) || empty($description)) {
    header('location: register.php?message=Les valeurs entrées ne sont pas correctes');
    exit;
}

$dbData = include('includes/db.php');
$env = $dbData['env'];

$q = 'SELECT pseudo,email FROM users WHERE email = :email';
$req = $bdd->prepare($q);
$req->execute(['email' => $sessionEmail]);
$user = $req->fetch();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try{
    $mail->IsSMTP();
    $mail->Host = 'smtp.office365.com';
    $mail->SMTPAuth = true;
    $mail->Username   = 'gameoverpa@outlook.fr';
    $mail->Password   = $env['SMTP_PASS'];
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->CharSet = 'UTF-8'; 

    $mail->addAddress('gameoverpa@outlook.fr');    
    $mail->addReplyTo($sessionEmail, $user['pseudo']);

    $mail->setFrom('gameoverpa@outlook.fr','GAME OVER Contact ' . $object);

    $mail->isHTML(true);
    $mail->Subject = $object;
    $mail->Body = $description;

    $mail->send();


}catch(Exception $e){
    echo 'message non envoyé. Erreur: ' . $mail->ErrorInfo;
}

header('location: support.php?message=Message envoyé avec succès !');
exit;

?>