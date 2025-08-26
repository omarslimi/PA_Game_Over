<?php

$name = trim($_POST['name']);
$description = trim($_POST['description']);
$date = trim($_POST['eventDate']);
$emailSession = $_POST['emailSession'];

if(!isset($name) && empty($name)){
    header('location: events.php?erreur=Veuillez entrer un nom');
    exit;
}

if(!isset($description) || empty($description) ){
    header('location: events.php?erreur=Veuillez entrer une description');
    exit;
}
$regexDate = '/^\d{4}-\d{2}-\d{2}$/';

if(!isset($date) || empty($date) || !preg_match($regexDate, $date)){
    header('location: events.php?erreur=Veuillez entrer une valeur correcte');
    exit;
}

if ($date < date('Y-m-d')) {
    header('location: events.php?erreur=Veuillez saisir une date future');
    exit;
}

include('includes/db.php');



if(isset($_GET['modify'])){

    $eventId = $_GET['id'];

    $q = 'UPDATE events SET name = :name, description = :description, eventDate = :eventDate WHERE id = :id';
    $req = $bdd->prepare($q);
    $req->execute([
        'name' => htmlspecialchars($name),
        'description' => htmlspecialchars($description),
        'eventDate' => htmlspecialchars($date),
        'id' => $eventId
    ]);

    if(isset($_GET['myEvent'])){
        header('location: myEvent.php?Évenement modifié !');
        exit; 
    }

    header('location: eventPage.php?Évenement modifié !');
    exit; 
}else{
    $q = 'SELECT id FROM users WHERE email = :email';
    $req = $bdd->prepare($q);
    $req->execute(['email' => $emailSession]);
    $idUser = $req->fetch();
    
    //ajout d'un evenements
    $q = 'INSERT INTO events (name,description,eventDate,id_owner) VALUES (:name,:description,:eventDate,:id_owner)';
    $req = $bdd->prepare($q);
    $req->execute([
        'name' => htmlspecialchars($name),
        'description' => htmlspecialchars($description),
        'eventDate' => htmlspecialchars($date),
        'id_owner' => $idUser['id']
    ]);
}

header('location: events.php?Évenement crée !');
exit; 