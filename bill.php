<?php 
    session_start();
    include('includes/header.php');
    include('logs.php');
    writeLogLineVisit($_SESSION['email'], 'Accueil');
?>

<table>
    <tr>
        <th>ID</th>
        <th>Nom du jeux</th>
        <th>Quantité</th>
        <th>Prix unitaire</th>
        <th>Total payé</th>
        <th>Nom de l'utilisateur</th>
    </tr>

    <?php
        include('includes/db.php');

        $totalPrice = 0; 

        $q = 'SELECT games.id AS game_id, games.*, user_panier.*, users.*
        FROM games
        JOIN user_panier ON games.id = user_panier.game_id
        JOIN users ON users.id = user_panier.user_id
        WHERE users.email = :email';
        $req = $bdd->prepare($q);
        $req->execute(['email' => $_SESSION['email']]);

        while ($results = $req->fetch(PDO::FETCH_ASSOC)) {
            $totalPrice += $results['price'];
    ?>
            <tr>
                <th><?= $results['game_id']; ?></th>
                <td><?= $results['name']; ?></td>
                <td>1</td>
                <td><?= $results['price']; ?></td>
                <td><?= $results['price']; ?></td>
                <td><?= $results['user_id']; ?></td>
            </tr>

    <?php
            // Now update the bill table
            $q_update = "INSERT INTO bill (game_id, user_id, price) VALUES (:game_id, :user_id, :price)";
            $req_update = $bdd->prepare($q_update);
            $req_update->execute(['game_id' => $results['game_id'], 'user_id' => $results['user_id'], 'price' => $results['price']]);

            // If you want to remove the game from the cart after it is added to bill
            $q_delete = "DELETE FROM user_panier WHERE game_id = :game_id AND user_id = :user_id";
            $req_delete = $bdd->prepare($q_delete);
            $req_delete->execute(['game_id' => $results['game_id'], 'user_id' => $results['user_id']]);
        }
    ?>
    <tr>
        <td>Total</td>
        <td><?= $totalPrice;?>€</td>
    </tr>
</table>

<?php include('includes/footer.php'); ?>