<?php
session_start();
include('logs.php');
writeLogLineVisit($_SESSION['email'], 'Mes Évenements');
if (!isset($_SESSION['email'])) {
    header('location: index.php');
    exit;
}
include('includes/header.php');
?>

<main>
    <div class="container-fluid">
        <div class="row">
            <?php include('includes/asideProfile.php'); ?>
            <div class="col-11 col-lg-8">
                <h1 class="d-flex justify-content-center pt-4">Mes Évènements </h1>
                <?php include('includes/db.php'); ?>
                <h2>Mes évènements crées</h2>
                <div class="pb-5 overflow-y-scroll" style="height: 270px;margin-bottom : 2%;">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">Nom</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Date de l'évenement</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Voir</th>
                                    <th scope="col">Modifier</th>
                                    <th scope="col">Supprimer</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php

                                $q = 'SELECT id FROM users WHERE email = :email';
                                $req = $bdd->prepare($q);
                                $req->execute(['email' => $_SESSION['email']]);
                                $idUser = $req->fetch(PDO::FETCH_ASSOC);

                                $q = ' SELECT * FROM events
                                WHERE id_owner = :user_id';
                                $req = $bdd->prepare($q);
                                $req->execute(['user_id' => $idUser['id']]);
                                $events = $req->fetchAll(PDO::FETCH_ASSOC);
                                ?>
                                <?php foreach ($events as $event) {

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

                                    $date = strtotime($event['eventDate']);
                                    $dateFormatted = date('j', $date) . ' ' . $months[date('n', $date)] . ' ' . date('Y', $date);
                                ?>
                                    <tr>
                                        <th scope="row"><?= $event['name'] ?></th>
                                        <td><?= $event['description'] ?></td>
                                        <td><?= $dateFormatted ?></td>
                                        <td><?= $event['status'] == '1' ? 'ouvert' : 'terminé' ?></td>
                                        <td><a href="theEvent.php?id=<?= $event['id'] ?>"><i class="bi bi-eye iconDashboard text-success fs-4"></i></a></td>
                                        <td class="addEvent" <?php $eventId = $event['id'] ?> data-event-id="<?= $event['id'] ?>" data-event-name="<?= $event['name'] ?>" data-event-description="<?= $event['description'] ?>" data-event-date="<?= $event['eventDate'] ?>">
                                            <i class="bi bi-pencil-square text-warning fs-4"></i>
                                        </td>
                                        <td><a onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette évenement ?')" href="deleteEvent.php?id=<?= $event['id'] ?>&myEvent"><i class="bi bi-trash3 iconDashboard text-danger fs-4"></i></a></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <h2>Mes évènements rejoints</h2>
                <div class="pb-5 overflow-y-scroll" style="height: 270px;margin-bottom : 2%;">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">Nom</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Date de l'évenement</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Voir</th>
                                    <th scope="col">Quitter</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php

                                $q = 'SELECT * FROM events
                                JOIN event_user ON events.id = event_user.event_id
                                WHERE event_user.user_id = :user_id';
                                $req = $bdd->prepare($q);
                                $req->execute(['user_id' => $idUser['id']]);
                                $events = $req->fetchAll(PDO::FETCH_ASSOC);
                                ?>
                                <?php foreach ($events as $event) {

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

                                    $date = strtotime($event['eventDate']);
                                    $dateFormatted = date('j', $date) . ' ' . $months[date('n', $date)] . ' ' . date('Y', $date);
                                ?>
                                    <tr>
                                        <th scope="row"><?= $event['name'] ?></th>
                                        <td><?= $event['description'] ?></td>
                                        <td><?= $dateFormatted ?></td>
                                        <td><?= $event['status'] == '1' ? 'ouvert' : 'terminé' ?></td>
                                        <td><a href="theEvent.php?id=<?= $event['id'] ?>"><i class="bi bi-eye iconDashboard text-success fs-4"></i></a></td>
                                        <td><a href="leaveEvent.php?idEvent=<?= $event['id'] ?>&idUser=<?= $idUser['id'] ?>"><i class="bi bi-trash3 iconDashboard text-danger fs-4"></i></a></td>
                                    </tr>
                                <?php } ?>
                                <!-- modal ajout d'un évènement -->
                                <div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Ajouter un évènement</h1>
                                                <button type="button" class="btn-close closeModalEvent" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form method="POST" action="eventCheck.php?modify=1&id=<?= $eventId ?>&myEvent">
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
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include('includes/footer.php'); ?>