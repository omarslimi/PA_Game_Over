<?php 

trim($_POST['name']);
trim($_POST['description']);

if(!isset($_POST['name']) && empty($_POST['name'])){
    header('location: gameManagement.php');
    exit;
}

if(!isset($_POST['description']) || empty($_POST['description']) ){
    header('location: gameManagement.php');
    exit;
}

include('includes/db.php');

$q = 'INSERT INTO newsletter (title,creationDate,content) VALUES (:name,NOW(),:description)';
$req = $bdd->prepare($q);
$req->execute([
    'name' => htmlspecialchars($_POST['name']),
    'description' => htmlspecialchars($_POST['description'])
]);

header('location: newsletterManagement.php');
exit; 



?>