<?php

include('includes/db.php');


if (isset($_GET['pseudo']) && !empty($_GET['pseudo']) && isset($_GET['key']) && !empty($_GET['key'])) {
    $pseudo = htmlspecialchars($_GET['pseudo']);
    $key = htmlspecialchars($_GET['key']);

    $q = 'SELECT * FROM users WHERE pseudo = ? AND verificationCode = ?';
    // Préparation de la requête
    $req = $bdd->prepare($q);
    // Execution de la requête
    $req->execute([
         $pseudo,
         $key
    ]);
    // Récupération des résultats
    $resultUser = $req->fetch();

    if (!$resultUser) {
        echo 'No user found';
        exit;
    }

    if ($resultUser[6] == 1) {
        echo 'User already verified';
        exit;
    }

    $q = 'UPDATE users SET userVerified = 1 WHERE pseudo = ? AND verificationCode = ?';
    // Préparation de la requête
    $req = $bdd->prepare($q);
    // Execution de la requête
    $req->execute([
        $pseudo,
        $key
    ]);
}

header('location: login.php?key=' . $key . '&pseudo=' . $pseudo);
exit;

?>