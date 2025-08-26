<?php

$idNewsletter = $_POST['idNewsletter'];

include('includes/db.php');

$q = 'DELETE FROM newsletter WHERE id = :id';
$req = $bdd->prepare($q);
$req->execute(['id' => $idNewsletter]);

header('Location: newsletterManagement.php');
exit;


?>