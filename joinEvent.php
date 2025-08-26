<?php 

include('includes/db.php');

$userMail = $_GET['mail'];
$eventId = $_GET['id'];

$stmt = $bdd->prepare("SELECT id FROM users WHERE email = :email");
$stmt->execute(['email' => $userMail]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$userId = $user['id'];

        $stmt = $bdd->prepare("INSERT INTO event_user (event_id, user_id, join_date) VALUES (:event_id, :user_id, NOW())");
        $stmt->execute(['event_id' => $eventId, 'user_id' => $userId]);

header("Location: events.php?id=$eventId");
?>