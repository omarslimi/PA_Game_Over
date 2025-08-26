<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['roles'] != 1) {
    header('location: index.php');
    exit;
}
include('includes/header.php');
include('logs.php');
if(isset($_SESSION['email'])){
    writeLogLineVisit($_SESSION['email'], 'Gestion des événements');
}else{
    writeLogLineVisit('Un utilisateur non connecté', 'Gestion des événements');
}
?>
<main>
    <section>
        <div class="container-fluid">
            <div class="row pt-5">
                <?php include('includes/asideResponsiveDashboard.php'); ?>
                <?php include('includes/asideDashboard.php'); ?>
                <div class="col-12 col-lg-9">
                    <div class="row d-flex justify-content-center pt-5">
                        <div class="d-flex pb-4">
                            <div class="col-3">
                                <h2>Liste des évenements</h2>
                            </div>
                            <div class="col-9 col-lg-9 d-flex justify-content-end align-items-center">
                                <div class="input-group searchBarDashboard">
                                    <input type="text" class="form-control" id="searchEventInput" placeholder="exemple : tournois">
                                    <div class="input-group-text"><a href=""><i class="bi bi-search"></i></a></div>
                                </div>
                            </div>
                        </div>
                        <div class="pb-5 overflow-y-scroll" style="height: 570px;margin-bottom : 2%;">
                            <div class="table-responsive">
                                <?php

                                include('includes/db.php');

                                $currentDate = date("Y-m-d");

                                $q = 'UPDATE events SET status = 0 WHERE eventDate < :currentDate';
                                $req = $bdd->prepare($q);
                                $req->execute(['currentDate' => $currentDate]);

                                $query = 'SELECT users.pseudo, events.* FROM events 
LEFT JOIN users ON events.id_owner = users.id';
                                $stmt = $bdd->query($query);
                                $events = $req->fetchAll(PDO::FETCH_ASSOC);
                                ?>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Nom</th>
                                            <th scope="col">Description</th>
                                            <th scope="col">Date de l'évenement</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Pseudo du créateur</th>
                                            <th scope="col">Voir</th>
                                            <th scope="col">Modifier</th>
                                            <th scope="col">Supprimer</th>
                                        </tr>
                                    </thead>
                                    <tbody id="eventTable">
                                        <?php while ($results = $stmt->fetch()) {

                                            $q = 'SELECT * FROM events WHERE id = :id';
                                            $req = $bdd->prepare($q);
                                            $req->execute(['id' => $results['id']]);
                                            $modifyEvent = $req->fetch(PDO::FETCH_ASSOC);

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
                                        <?php } ?>
                                    </tbody>
                                </table>
                                <!-- modal ajout d'un évènement -->
                                <div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Ajouter un évènement</h1>
                                                <button type="button" class="btn-close closeModalEvent" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form method="POST" action="eventCheck.php?modify=1&id=<?= $eventId ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label">Nom de l'évènement:</label>
                                                        <input type="hidden" name="emailSession" value="<?= $_SESSION['email']; ?>">
                                                        <input type="text" id="name" class="form-control" name="name" value="<?= isset($modifyEvent['name']) ? $modifyEvent['name'] : '' ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Description : </label>
                                                        <textarea class="form-control" id="description" name="description" placeholder="Précisez le type de tournois, le nombre de participants souhaité... "></textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Date :</label>
                                                        <input type="date" id="eventDate" class="form-control" name="eventDate">
                                                        <input type="hidden" id="idEvent">
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary secondCloseModalEvent" data-bs-dismiss="modal">Fermer</button>
                                                        <input type="submit" class="btn btn-primary" value="Enregistrer">
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- fin de la modal ajout d'évènement -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include('includes/footer.php'); ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Récupération de l'élément de recherche
        let searchEventInput = document.getElementById('searchEventInput');

        // Écouteur d'événement pour la saisie dans la barre de recherche
        searchEventInput.addEventListener('keyup', function() {
            let searchQuery = this.value; // Récupère la valeur de recherche

            // Création d'une requête AJAX
            let xhr = new XMLHttpRequest();
            xhr.open('GET', 'searchEvents.php?search=' + encodeURIComponent(searchQuery), true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    // Met à jour le contenu de la table des utilisateurs
                    document.getElementById('eventTable').innerHTML = xhr.responseText;
                } else {
                    // Gère les erreurs de la requête AJAX
                    document.getElementById('eventTable').innerHTML = '<tr><td colspan="5">Une erreur s\'est produite lors de la recherche.</td></tr>';
                }
            };
            xhr.onerror = function() {
                // Gère les erreurs de la requête AJAX
                document.getElementById('eventTable').innerHTML = '<tr><td colspan="5">Une erreur s\'est produite lors de la recherche.</td></tr>';
            };
            xhr.send();
        });
    });
</script>