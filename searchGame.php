<?php

include('includes/db.php');


// Vérifier si la requête de recherche est définie et non vide
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $searchQuery = $_GET['search'];

    // Requête SQL pour rechercher les utilisateurs correspondants à l'e-mail
    $query = "SELECT * FROM games WHERE name LIKE :searchQuery";
    $stmt = $bdd->prepare($query);
    $stmt->bindValue(':searchQuery', $searchQuery . '%'); // Modifier ici pour rechercher de gauche à droite
    $stmt->execute();
} else {
    // Requête SQL pour récupérer tous les utilisateurs
    $query = "SELECT * FROM games";
    $stmt = $bdd->query($query);
}

// Vérifier s'il y a des résultats
if ($stmt->rowCount() > 0) {
    // Générer le contenu HTML des résultats de recherche ou de tous les utilisateurs
    ob_start();
    while ($results = $stmt->fetch()) {
?>
        <tr>
            <th scope="row"><?= $results['id'] ?></th>
            <td><?= $results['name'] ?></td>
            <td><?= $results['description'] ?></td>
            <td><?= $results['developer'] ?></td>
            <td><?= $results['editor'] ?></td>
            <td><?= $results['price'] ?>€</td>
            <td><?= $results['stock'] ?></td>
            <td><a href="product.php?g=<?= $results['id'] ?>"><i class="bi bi-eye iconDashboard text-success fs-4"></i></a></td>
            <td><a href=""><i class="bi bi-trash3 iconDashboard text-danger fs-4"></i></a></td>
        </tr>
<?php
    }
    $html = ob_get_clean();

    // Renvoyer le contenu HTML des résultats de recherche ou de tous les utilisateurs
    echo $html;
} else {
    // Si aucun utilisateur n'est trouvé, afficher un message approprié
    echo '<tr><td colspan="5">Aucun jeu trouvé.</td></tr>';
}
?><br>