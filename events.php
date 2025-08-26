<?php
session_start();
include('includes/header.php');
include('logs.php');
if(isset($_SESSION['email'])){
    writeLogLineVisit($_SESSION['email'], 'Évènements');
}else{
    writeLogLineVisit('Un utilisateur non connecté', 'Évènements');
}
?>
<main>
    <section>
        <div class="container pb-5">
            <div class="d-flex justify-content-between pt-3 mb-3">
                <h1 style="margin-bottom: 30px;">Évènements</h1>
                <?php if(!isset($_SESSION['email'])){ ?>
                    <a href="login.php?message=Vous devez d'abord vous connecter">
                        <button style="margin-bottom: 30px; background-color: #0E1D55;" class="btnMoreTendances text-white px-2 py-2 rounded-3 btn fw-bold">+ Créer un évènement</button>
                    </a>
                <?php }else{ ?>
                    <button id="addEvent" style="margin-bottom: 30px; background-color: #0E1D55;" class="btnMoreTendances text-white px-2 py-2 rounded-3 btn fw-bold">+ Créer un évènement</button>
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
                                <form method="POST" action="eventCheck.php">
                                    <div class="mb-3">
                                        <label class="form-label">Nom de l'évènement:</label>
                                        <input type="hidden" name="emailSession" value="<?= $_SESSION['email']; ?>">
                                        <input type="text" id="name" class="form-control" name="name">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description : </label>
                                        <textarea class="form-control" id="description" name="description" placeholder="Précisez le type de tournois, le nombre de participants souhaité... "></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Date :</label>
                                        <input type="date" id="eventDate" class="form-control" name="eventDate">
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
            <div class="row row-cols-1 row-cols-md-3 g-5">
                <?php
                include('includes/db.php');

                $currentDate = date("Y-m-d");

                $q = 'UPDATE events SET status = 0 WHERE eventDate < :currentDate';
                $req = $bdd->prepare($q);
                $req->execute(['currentDate' => $currentDate]);

                $q = 'SELECT * FROM events WHERE eventDate >= :currentDate';
                $req = $bdd->prepare($q);
                $req->execute(['currentDate' => $currentDate]);
                $events = $req->fetchAll(PDO::FETCH_ASSOC);

                if(isset($_SESSION['email'])){
                //récupere l'id de l'utilisateur
                $q = 'SELECT id FROM users WHERE email = :email';
                $req = $bdd->prepare($q);
                $req->execute(['email' => $_SESSION['email']]);
                $idUser = $req->fetch(PDO::FETCH_ASSOC);
                }

                foreach ($events as $event) { 

                if(isset($_SESSION['email'])){
                $q = 'SELECT * FROM event_user WHERE user_id = :id AND event_id = :event';
                $req = $bdd->prepare($q);
                $req->execute(['id' => $idUser['id'], 'event' => $event['id']]);
                $userEvent = $req->fetch(PDO::FETCH_ASSOC); 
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
                
                $date = strtotime($event['eventDate']);
                $dateFormatted = date('j', $date) . ' ' . $months[date('n', $date)] . ' ' . date('Y', $date);
                ?>

                    <div class="col">
                        <div class="card bg-light w-100">
                            <div class="card-header fw-bold fs-5">
                            <div class="d-flex justify-content-between">
                            <?= $event['name'] ?>
                            <a href="theEvent.php?id=<?= $event['id'] ?>" class="p-1 px-2 rounded-1 border fw-bold bg-secondary text-white text-decoration-none fs-6 opacity-50"><i class="bi bi-list pe-1"></i>Voir</a>
                        </div>
                    </div>
                            <div class="card-body fs-6">
                                <p class="card-text"><i class="bi bi-circle-fill text-success pe-1" style="font-size: 8px;"></i><?= $event['status'] = '1' ? 'Ouvert' : 'Terminé' ?></p>
                                <p class="card-text"><?= substr($event['description'], 0, 22) ?>...</p>
                                <div class="d-flex justify-content-between">
                                <p class="card-text text-muted fst-italic m-0">A lieu le : <?= $dateFormatted ?></p>
                                <div class="d-flex justify-content-end">
                                <?php if(!isset($_SESSION['email'])){ ?>
                                    <a href="login.php?message=Vous devez d'abord vous connecter" class="p-1 rounded-1 border fw-bold bg-success text-white text-decoration-none">Rejoindre</a>
                                <?php }else{ ?>
                                    <?php if(empty($userEvent)){ ?>
                                        <a href="joinEvent.php?id=<?= $event['id'] ?>&mail=<?= $_SESSION['email'] ?>" class="p-1 rounded-1 border fw-bold bg-success text-white text-decoration-none">Rejoindre</a>
                                    <?php }else{?>
                                        <a href="events.php" class="p-1 rounded-1 border fw-bold bg-success text-white text-decoration-none">Rejoint</a>
                                    <?php }?>
                                <?php } ?>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
</main>
<?php include('includes/footer.php'); ?>