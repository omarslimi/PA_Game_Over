<?php
session_start();
include('logs.php');
if(isset($_SESSION['email'])){
  writeLogLineVisit($_SESSION['email'], 'Mon panier');
}else{
  writeLogLineVisit('Un utilisateur non connecté', 'Mon panier');
}

if (!isset($_SESSION['email'])) {
    header('Location: index.php');
    exit;
}

include('includes/header.php');
?>

<head>
  <link rel="stylesheet" type="text/css" href="assets/css/panier.css">
</head>

<main>
  <div class="col-11 col-lg-8">
    <h1 class="d-flex justify-content-center pt-4">Mon Panier</h1>
    <?php include('includes/db.php'); ?>
  </div>

  <table>
    <thead>
      <tr>
        <th>Produit</th>
        <th>Prix</th>
        <th>Quantité</th>
        <th>Total</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php
      $totalPrice = 0; 

      $q = 'SELECT games.id AS game_id, games.*, user_panier.*, users.*
      FROM games
      JOIN user_panier ON games.id = user_panier.game_id
      JOIN users ON users.id = user_panier.user_id
      WHERE users.email = :email';
      $req = $bdd->prepare($q);
      $req->execute(['email' => $_SESSION['email']]);
      ?>
      <?php while ($results = $req->fetch(PDO::FETCH_ASSOC)) {
        $totalPrice += $results['price'];
      ?>
        <tr>
          <td><?= $results['name'] ?></td> 
          <td><?= $results['price'] ?>€</td>
          <td>1</td>
          <td>
          <form action="removeGamePanner.php" method="POST">
          <input type="hidden" name="gameId" value="<?= $results['game_id'] ?>">
          <button type="submit" class="remove-btn" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce jeu du panier ?')">Supprimer</button>
        </form>
        </td>
        </tr>
      <?php } ?>
      <tr>
        <td>Total</td>
        <td></td>
        <td></td>
        <td><?= $totalPrice ?>€</td>
        <td></td>
      </tr>
    </tbody>
  </table>

  <div class="actions">
    <a href="bill.php">
    <button class="checkout-btn">Passer la commande</button>
    </a>
  </div>
</main>
<?php include('includes/footer.php'); ?>
