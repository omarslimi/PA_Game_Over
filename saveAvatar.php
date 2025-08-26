<?php
session_start();
include('logs.php');
writeLogLineVisit($_SESSION['email'], 'Mon compte');
if (!isset($_SESSION['email'])) {
  header('location: index.php');
  exit;
}

include('includes/db.php');

$face = $_POST['face'];
$eyes = $_POST['eyes'];
$hair = $_POST['hair'];
$beard = $_POST['beard'];
$mouth = $_POST['mouth'];
$sessionEmail = $_POST['sessionEmail'];

$q = 'SELECT id FROM users WHERE email = :email';
$statement = $bdd->prepare($q);
$statement->execute(['email' => $sessionEmail]);
$user = $statement->fetch(PDO::FETCH_ASSOC);
$userID = $user['id'];

$q = 'SELECT * FROM user_avatar WHERE user_id = :user_id';
$statement = $bdd->prepare($q);
$statement->execute(['user_id' => $userID]);
$avatar = $statement->fetch(PDO::FETCH_ASSOC);

if ($avatar) {
  $q = 'UPDATE user_avatar SET face = :face, eyes = :eyes, hair = :hair, beard = :beard, mouth = :mouth WHERE user_id = :user_id';
  $statement = $bdd->prepare($q);
  $statement->execute([
    'face' => $face,
    'eyes' => $eyes,
    'hair' => $hair,
    'beard' => $beard,
    'mouth' => $mouth,
    'user_id' => $userID
  ]);
} else {
  $q = 'INSERT INTO user_avatar (user_id, face, eyes, hair, beard, mouth) VALUES (:user_id, :face, :eyes, :hair, :beard, :mouth)';
  $statement = $bdd->prepare($q);
  $statement->execute([
    'user_id' => $userID,
    'face' => $face,
    'eyes' => $eyes,
    'hair' => $hair,
    'beard' => $beard,
    'mouth' => $mouth
  ]);
}

header('location: profile.php?message=Avatar changé avec succès !');
exit;
?>
