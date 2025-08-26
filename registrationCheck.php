<?php
session_start();
header('Content-Type: application/json');

$email = trim($_POST['email']);
$pseudo = trim($_POST['pseudo']);
$_SESSION['dataPseudo'] = $pseudo;
$_SESSION['dataEmail'] = $email;

if (isset($email) && !empty($email)) {
    setcookie('email', $email, time() + 24 * 3600);
}

if(!isset($pseudo) || empty($pseudo)){
    echo json_encode(['redirect' => 'register.php', 'message' => 'pseudo Incorrect', 'type' => 'danger']);
    exit;
}
if(!isset($email) || empty($email)){
    echo json_encode(['redirect' => 'register.php', 'message' => 'email Incorrect', 'type' => 'danger']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['redirect' => 'register.php', 'message' => 'email Incorrect', 'type' => 'danger']);
    exit;
}

if(!isset($_POST['password']) || empty($_POST['password'])){
    echo json_encode(['redirect' => 'register.php', 'message' => 'mot de passe Incorrect', 'type' => 'danger']);
    exit;
}
if(!isset($_POST['ConfirmPassword']) || empty($_POST['ConfirmPassword'])){
    echo json_encode(['redirect' => 'register.php', 'message' => 'confirmation du mot de passe Incorrect', 'type' => 'danger']);
    exit;
}

if (strlen($_POST['password']) < 6) {
    echo json_encode(['redirect' => 'register.php', 'message' => 'le mot de passe doit faire plus de 6 caractères', 'type' => 'danger']);
    exit;
}

if ($_POST['password'] != $_POST['ConfirmPassword']) {
    echo json_encode(['redirect' => 'register.php', 'message' => 'les mot de passes doivent être identique ', 'type' => 'danger']);
    exit;
}

$dbData = include('includes/db.php');
$env = $dbData['env'];


$q = 'SELECT id FROM users WHERE email = ?';
$req = $bdd->prepare($q);
$req->execute([$email]);
$results = $req->fetchAll();

if (!empty($results)) {
    echo json_encode(['redirect' => 'register.php', 'message' => 'Email deja utilisé', 'type' => 'danger']);
    exit;
}

// Génération d'un code de vérification unique

$verificationCode = '';
for ($i = 0; $i < 15; $i++) {
    $verificationCode  .= mt_rand(0, 9);
}


$q = 'INSERT INTO users (pseudo, email, password,verificationCode,creationDate) VALUES (:pseudo,:email, :password, :verificationCode,NOW())'; //requête
$req = $bdd->prepare($q);
$results = $req->execute([
    'pseudo' => htmlspecialchars($pseudo),
    'email' => htmlspecialchars($email),
    'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
    'verificationCode' => $verificationCode
]);

if (!$results) {
echo json_encode(['redirect' => 'register.php', 'message' => 'Erreur lors de l\'inscription', 'type' => 'danger']);
exit;
}

$message = '
<p>Bonjour ' . $pseudo . '</p>
<p>Votre inscription est validé</p>
';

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
    $mail->addAddress($email);

    //Expéditeur
    $mail->setFrom('gameoverpa@outlook.fr','Confirmez votre compte');

    //Contenu
    $mail->isHTML(true);
    $mail->Subject = 'Confirmation d\'inscription';
    $mail->Body = 'Veuillez cliquer sur le lien suivant pour confirmer votre compte :' .
    'http://game-over-game.fr/Projet_annuel_game_over/confirmationAccount.php?key=' . $verificationCode . '&pseudo=' . $pseudo;

    $mail->send();


}catch(Exception $e){
    echo json_encode(['redirect' => 'register.php', 'message' => 'message non envoyé. Erreur: ' . $mail->ErrorInfo]);
    exit;
}


$sendMail = 'vous devez valider votre compte en cliquant sur le lien!!';
echo json_encode(['redirect' => 'register.php', 'message' => 'compte crée', 'type' => 'success', 'sendMail' => $sendMail]);
exit;
