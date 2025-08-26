<?php

$dbData = include('includes/db.php');
$env = $dbData['env'];

if(!isset($_POST['email']) || empty($_POST['email'])){
    header('location: forgottenPassword.php');
    exit;
}

if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    header('location: forgottenPassword.php');
    exit;
}

$q = 'SELECT id FROM users WHERE email = :email';
// Préparation de la requête
$req = $bdd->prepare($q);
// Execution de la requête
$req->execute([
               'email' => $_POST['email']
                ]);
// Récupération des résultats
$user = $req->fetch();

if(empty($user)){
    header('location: forgottenPassword.php');
    exit;
}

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
    $mail->setFrom('gameoverpa@outlook.fr','Changez votre mot de passe');

    $token = uniqid();

    //Contenu
    $mail->isHTML(true);
    $mail->Subject = 'Changez votre mot de passe';
    $mail->Body = 'Veuillez cliquer sur le lien suivant pour Changez votre mot de passe: ' .
    'http://.fr/newPassword.php?token=' . $token;

    $mail->send();


}catch(Exception $e){
    echo 'message non envoyé. Erreur: ' . $mail->ErrorInfo;
}

$q = 'UPDATE users SET token = :token WHERE email = :email'; //requête
$req = $bdd->prepare($q); // Préparation de la requête
$results = $req->execute([
    'token' => $token,
    'email' => $_POST['email'],
]); //execution de la requête


header('location: forgottenPassword.php?mailSent');
exit;



?>