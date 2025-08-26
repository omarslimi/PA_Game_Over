<?php

$idGame = $_POST['idGame'];

include('includes/db.php');

$q = 'DELETE FROM games WHERE id = :id';
$req = $bdd->prepare($q);
$req->execute(['id' => $idGame]);

header('Location: gameManagement.php');
exit;


?>