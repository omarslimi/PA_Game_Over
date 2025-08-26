<?php 

include('includes/db.php');

$userMail = $_GET['mail'];

$stmt = $bdd->prepare("SELECT id FROM users WHERE email = :email");
$stmt->execute(['email' => $userMail]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$userId = $user['id'];

$gameId = $_GET['id'];



        $stmt = $bdd->prepare("INSERT INTO user_panier (user_id, game_id) VALUES (:user_id, :game_id)");
        $stmt->execute(['user_id' => $userId, 'game_id' => $gameId]);


header("Location: product.php?g=$gameId&success");
exit;
?>