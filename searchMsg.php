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
            <td><?= $results['pseudo']; ?></td>
            <td><a href="profile.php?id=<?= $results['id'] ?>"><i class="bi bi-eye iconDashboard text-success fs-4"></i></a></td>
            <td><a href="message.php?id=<?= $results['id'] ?>"><i class="bi bi-envelope iconDashboard text-success fs-4"></i></a></td>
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