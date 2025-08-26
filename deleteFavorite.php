<?php 

include('includes/db.php');

$userMail = $_GET['mail'];

$stmt = $bdd->prepare("SELECT id FROM users WHERE email = :email");
$stmt->execute(['email' => $userMail]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$userId = $user['id'];

$gameId = $_GET['gameId'];



        $stmt = $bdd->prepare("DELETE FROM user_game_favorites WHERE user_id = :user_id AND game_id = :game_id");
        $stmt->execute(['user_id' => $userId, 'game_id' => $gameId]);


// Rediriger l'utilisateur vers la page du produit
header("Location: product.php?g=$gameId");





?>