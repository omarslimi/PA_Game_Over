<?php

$idUser = $_POST['idUser'];

include('includes/db.php');

$q = 'UPDATE users SET roles = 0 WHERE id = :id';
// Préparation de la requête
$req = $bdd->prepare($q);
// Execution de la requête
$req->execute([
    'id' => $idUser
]);

header('location: adminPage.php');
exit;


?>