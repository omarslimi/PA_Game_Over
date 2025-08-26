<?php

$pseudo = trim($_POST['pseudo']);
$email = trim($_POST['email']);

if(!isset($pseudo) || empty($pseudo)){
    header('location: profile.php');
    exit;
}

if(!isset($_POST['email']) || empty($_POST['email']) ){
    header('location: profile.php');
    exit;
}

if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    header('location: profile.php?');
    exit;
}

$sessionMail = $_POST['session'];

include('includes/db.php');

$q = 'SELECT id, email FROM users WHERE email = :email';
$req = $bdd->prepare($q);
$req->execute(['email' => $sessionMail]);
$user = $req->fetch();

$q = 'SELECT id FROM users WHERE email = :email AND id != :id';
$req = $bdd->prepare($q);
$req->execute(['email' => $email, 'id' => $user['id']]);
$emailAlreadyExist = $req->fetch();

if(!empty($emailAlreadyExist)) {
    header('location: profile.php?erreur=email existe déjà');
    exit;
}

if($user['email'] !== $_POST['email']) {
    // Generate the verification code only if the email is changed
    $verificationCode = '';
    for ($i = 0; $i < 15; $i++) {
        $verificationCode  .= mt_rand(0, 9);
    }   

    $q = 'UPDATE users SET email = :email, pseudo = :pseudo,userVerified = 0,verificationCode = :verificationCode WHERE id = :userId';
    $req = $bdd->prepare($q);
    $results = $req->execute([
        'email' => htmlspecialchars($_POST['email']),
        'pseudo' => $_POST['pseudo'],
        'userId' => $user['id'],
        'verificationCode' => $verificationCode
    ]);

    // ...rest of the mail sending code...

    header('location: logout.php');
    exit;
} else {
    // Update the user without changing the email
    $q = 'UPDATE users SET pseudo = :pseudo WHERE id = :userId';
    $req = $bdd->prepare($q);
    $results = $req->execute([
        'pseudo' => $_POST['pseudo'],
        'userId' => $user['id'],
    ]);
    
    header('location: profile.php');
    exit;
}
