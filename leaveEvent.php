<?php

    include('includes/db.php');

    $eventId = $_GET['idEvent'];
    $userId = $_GET['idUser'];

    $q = 'DELETE FROM event_user WHERE event_id = :idEvent AND user_id = :idUser';
    $req = $bdd->prepare($q);
    $req->execute([
                    'idEvent' => $eventId,
                    'idUser' => $userId,
                     ]);

    header('location: myEvent.php');
    exit;

?>