<?php

$currentPassword = trim($_POST['currentPassword']);
$newPassword = trim($_POST['newPassword']);
$confirmNewPassword = trim($_POST['confirmNewPassword']);

$dbData = include('includes/db.php');
$env = $dbData['env'];

$session = $_POST['session'];

$q = 'SELECT password FROM users WHERE email = :email';
// Préparation de la requête
$req = $bdd->prepare($q);
// Execution de la requête
$req->execute(['email' => $session]);
// Récupération des résultats
$password = $req->fetch();

if(!isset($currentPassword) || empty($currentPassword)){
    header('location: profile.php');
    exit;
}

$passwordHash = $password['password'];

if(!password_verify($currentPassword, $passwordHash)){
    header('location: profile.php');
    exit;
}

if (strlen($newPassword) < 6) {
    header('location: register.php?c');
    exit;
}

if ($newPassword != $confirmNewPassword) {
    header('location: register.php?d');
    exit;
}


$sessionMail = $_POST['session'];
  

$q = 'SELECT id FROM users WHERE email = ?';
// Préparation de la requête
$req = $bdd->prepare($q);
// Execution de la requête
$req->execute([$sessionMail]);
// Récupération des résultats
$userId = $req->fetch();

$q = 'UPDATE users SET password = :newPassword WHERE id = :userId'; //requête
$req = $bdd->prepare($q); // Préparation de la requête
$results = $req->execute([
    'newPassword' => password_hash($_POST['newPassword'], PASSWORD_DEFAULT),
    'userId' => $userId['id']
]); //execution de la requête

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
    $mail->addAddress($session);

    //Expéditeur
    $mail->setFrom('gameoverpa@outlook.fr','Mot de passe réinitialisé.');
 

    //Contenu
    $mail->isHTML(true);
    $mail->Subject = 'Confirmation d\'email';
    $mail->Body = 'Votre mot de passe a bien été réinitialisé si vous n\'êtes pas l\'auteur de ce changement veuillez nous contacter en remplissant le formulaire de contact sur notre site  :' .
    'http://game-over-game.fr/Projet_annuel_game_over/formContact.php';

    $mail->send();


}catch(Exception $e){
    echo 'message non envoyé. Erreur: ' . $mail->ErrorInfo;
}

header('location: logout.php');
exit;


?>