<?php

$idUser = $_POST['idUser'];

$dbData = include('includes/db.php');
$env = $dbData['env'];


$q = 'SELECT email FROM users
WHERE id = :id';
$req = $bdd->prepare($q);
$req->execute(['id' => $idUser]);
$userMail = $req->fetch();

$q = 'DELETE FROM users WHERE id = :id';
$req = $bdd->prepare($q);
$req->execute(['id' => $idUser]);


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

        $mail->addAddress($userMail['email']);

    $mail->setFrom('gameoverpa@outlook.fr','GAME OVER');

    $token = uniqid();

    $mail->isHTML(true);
    $mail->Subject = 'Votre compte viens d\'être supprimé';
    $mail->Body = 'Votre compte vient d\'être supprimé pour en savoir plus rendez vous sur ' . 'http://game-over-game.fr/Projet_annuel_game_over/support.php';

    $mail->send();


}catch(Exception $e){
    echo 'message non envoyé. Erreur: ' . $mail->ErrorInfo;
}

header('location: dashboard.php');
exit;


?>