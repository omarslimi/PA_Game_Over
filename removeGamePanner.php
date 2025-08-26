<?php
// delete_game.php

  $gameId = $_POST['gameId'];
  
  // Effectuer les opérations de suppression dans la base de données
  // Utilisez $gameId pour identifier le jeu à supprimer de la table "panier"
  
  // Exemple de code pour supprimer le jeu en utilisant PDO
  include('includes/db.php');
  $q = 'DELETE FROM user_panier WHERE game_id = :gameId';
  $req = $bdd->prepare($q);
  $req->execute(['gameId' => $gameId]);
  
  // Rediriger vers la page "panier.php" pour afficher le panier mis à jour
  header('Location: panner.php');
  exit;
?>
