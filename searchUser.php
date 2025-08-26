<?php
include('includes/db.php');

if(isset($_GET['pseudo'])) {
    $pseudo = $_GET['pseudo'];
    $q = 'SELECT * FROM users WHERE pseudo LIKE :pseudo';
    $req = $bdd->prepare($q);
    $req->execute(['pseudo' => '%' . $pseudo . '%']);
} else {
    $q = 'SELECT * FROM users';
    $req = $bdd->prepare($q);
    $req->execute();
}

$results = $req->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($results);
?>
