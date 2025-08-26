<?php
include('includes/db.php');


// Vérifier si la requête de recherche est définie et non vide
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $searchQuery = $_GET['search'];

    // Requête SQL pour rechercher les utilisateurs correspondants à l'e-mail
    $query = "SELECT * FROM users WHERE pseudo LIKE :searchQuery";
    $stmt = $bdd->prepare($query);
    $stmt->bindValue(':searchQuery', $searchQuery . '%'); // Modifier ici pour rechercher de gauche à droite
    $stmt->execute();
} else {
    // Requête SQL pour récupérer tous les utilisateurs
    $query = "SELECT * FROM users";
    $stmt = $bdd->query($query);
}

// Vérifier s'il y a des résultats
if ($stmt->rowCount() > 0) {
    // Générer le contenu HTML des résultats de recherche ou de tous les utilisateurs
    ob_start();
    while ($results = $stmt->fetch()) {
?>
        <tr>
            <th><?= $results['id']; ?></th>
            <td><?= $results['pseudo']; ?></td>
            <td><?= $results['email']; ?></td>
            <td>a faire jeux achetés</td>
            <?php if ($results['roles'] == 2) { ?>
                <td>utilisateur</td>
            <?php } else if ($results['roles'] == 1) { ?>
                <td>Administrateur</td>
            <?php } else { ?>
                <td>Inconnu</td>
            <?php } ?>
            <?php if ($results['userVerified'] == 0) { ?>
                <td>Non</td>
            <?php } else if ($results['roles'] == 1) { ?>
                <td>Oui</td>
            <?php } else { ?>
                <td>?</td>
            <?php } ?>
            <td><a href=""><i class="bi bi-eye iconDashboard text-success fs-4"></i></a></td>
            <td><a href=""><i class="bi bi-trash3 iconDashboard text-danger fs-4"></i></a></td>
        </tr>
<?php
    }
    $html = ob_get_clean();

    // Renvoyer le contenu HTML des résultats de recherche ou de tous les utilisateurs
    echo $html;
} else {
    // Si aucun utilisateur n'est trouvé, afficher un message approprié
    echo '<tr><td colspan="5">Aucun utilisateur trouvé.</td></tr>';
}
?><br>