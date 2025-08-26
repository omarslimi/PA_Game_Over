<?php

include('includes/db.php');


// Vérifier si la requête de recherche est définie et non vide
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $searchQuery = $_GET['search'];

    // Requête SQL pour rechercher les utilisateurs correspondants à l'e-mail
    $query = "SELECT * FROM events WHERE name LIKE :searchQuery";
    $stmt = $bdd->prepare($query);
    $stmt->bindValue(':searchQuery', $searchQuery . '%'); // Modifier ici pour rechercher de gauche à droite
    $stmt->execute();
} else {
    // Requête SQL pour récupérer tous les utilisateurs
    $query = 'SELECT users.pseudo, events.* FROM events 
    LEFT JOIN users ON events.id_owner = users.id';
    $stmt = $bdd->query($query);
}
$months = [
    1 => 'Janvier',
    2 => 'Février',
    3 => 'Mars',
    4 => 'Avril',
    5 => 'Mai',
    6 => 'Juin',
    7 => 'Juillet',
    8 => 'Août',
    9 => 'Septembre',
    10 => 'Octobre',
    11 => 'Novembre',
    12 => 'Décembre'
];


// Vérifier s'il y a des résultats
if ($stmt->rowCount() > 0) {
    // Générer le contenu HTML des résultats de recherche ou de tous les utilisateurs
    ob_start();
    while ($results = $stmt->fetch()) {
        $date = strtotime($results['eventDate']);
        $dateFormatted = date('j', $date) . ' ' . $months[date('n', $date)] . ' ' . date('Y', $date);
?>

        <tr>
            <th scope="row"><?= $results['id'] ?></th>
            <td><?= $results['name'] ?></td>
            <td><?= $results['description'] ?></td>
            <td><?= $dateFormatted ?></td>
            <td><?= $results['status'] == '1' ? 'ouvert' : 'terminé' ?></td>
            <td><?= $results['pseudo'] ?></td>
            <td><a href="theEvent.php?id=<?= $results['id'] ?>"><i class="bi bi-eye iconDashboard text-success fs-4"></i></a></td>
            <td class="addEvent" <?php $eventId = $results['id'] ?> data-event-id="<?= $results['id'] ?>" data-event-name="<?= $results['name'] ?>" data-event-description="<?= $results['description'] ?>" data-event-date="<?= $results['eventDate'] ?>">
                <i class="bi bi-pencil-square text-warning fs-4"></i>
            </td>
            <td><a onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette évenement ?')" href="deleteEvent.php?id=<?= $results['id'] ?>"><i class="bi bi-trash3 iconDashboard text-danger fs-4"></i></a></td>
        </tr>
<?php
    }
    $html = ob_get_clean();

    // Renvoyer le contenu HTML des résultats de recherche ou de tous les utilisateurs
    echo $html;
} else {
    // Si aucun utilisateur n'est trouvé, afficher un message approprié
    echo '<tr><td colspan="5">Aucun évènement trouvé.</td></tr>';
}
?><br>