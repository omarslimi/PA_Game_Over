<?php

session_start();

include('includes/db.php');
$id_user2 = $_POST['id_user2'];

$q = ("INSERT INTO message (content, user_id1, user_id2, `timestamp`) VALUES (:content,:user_id1,:user_id2,NOW())");
$req = $bdd->prepare($q);
$req->execute([
        'content' => $_POST['message'],
        'user_id1' => $_SESSION['id'],
        'user_id2' => $id_user2,
    ]);


header('location: message.php?id='.$id_user2);
exit;

?>