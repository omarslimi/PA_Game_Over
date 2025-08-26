<?php

if(!isset($_POST['password']) || empty($_POST['password']) || !isset($_POST['confirmPassword']) || empty($_POST['confirmPassword'])){
    header('location: newPassword.php');
    exit;
}

if (strlen($_POST['password']) < 6) {
    header('location: newPassword.php?');
    exit;
}

if ($_POST['password'] != $_POST['confirmPassword']) {
    header('location: newPassword.php?');
    exit;
}

include('includes/db.php');

$token = $_POST['token'];

$q = 'SELECT email FROM users WHERE token = :token';
$req = $bdd->prepare($q);
$req->execute([ 'token' => $token]);
$result = $req->fetch(PDO::FETCH_ASSOC);

if(empty($result['email'])){
    header('location: forgottenPassword.php?message=token invalide');
    exit;
}


//préparation de la requête = Sécurité
$q = 'UPDATE users SET password = :password, token = NULL WHERE email = :email'; //requête
$req = $bdd->prepare($q); // Préparation de la requête
$results = $req->execute([
    'password' => hash('sha256', $_POST['password']),
    'email' => $result['email']
]); //execution de la requête

header('location: login.php?success');
exit;


?>