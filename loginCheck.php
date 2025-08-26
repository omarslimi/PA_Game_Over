<?php
include('logs.php');

if(isset($_POST['email']) && !empty($_POST['email'])){
    setcookie('email',$_POST['email'],time()+ 24*3600);
}
//vérifications

if(!isset($_POST['email']) || empty($_POST['email']) || !isset($_POST['password']) || empty($_POST['password'])){
    writeLogLineLogin(false, $_POST['email']);
    header('location: login.php?message=Vous devez remplir les 2 champs !');
    exit;
}

if(!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)){
    writeLogLineLogin(false, $_POST['email']);
    header('location: login.php?message=email invalide.');
    exit;
}

include('includes/db.php');

$q = 'SELECT id,roles,userVerified,password FROM users WHERE email = :email';
// Préparation de la requête
$req = $bdd->prepare($q);
// Execution de la requête
$req->execute([
               'email' => $_POST['email']
                ]);
// Récupération des résultats
$results = $req->fetch();

if(empty($results)){
    writeLogLineLogin(false, $_POST['email']);
    header('location: login.php?message=échec de la connexion');
    exit;
}
if(!password_verify($_POST['password'], $results['password'])){
    writeLogLineLogin(false, $_POST['email']);
    header('location: login.php?message=échec de la connexion');
    exit;
}

if($results['userVerified'] == 0){
    writeLogLineLogin(false, $_POST['email']);
    header('location: login.php?message=échec de la connexion&pseudo=&key=');
    exit;
}

//tout est ok on peut connecter l'utilisateur !

//ouverture d'une session utilisateurs

session_start();
//ajout d'une valeur dans la session
$_SESSION['id'] = $results['id'];
$_SESSION['email'] = $_POST['email'];
$_SESSION['roles'] = $results['roles'];

writeLogLineLogin(true, $_POST['email']);

//redirection page accueil
header('location: index.php');
