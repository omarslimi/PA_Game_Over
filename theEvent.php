<?php
session_start();
include('includes/header.php');
include('logs.php');
if(isset($_SESSION['email'])){
    writeLogLineVisit($_SESSION['email'], 'Un évènement');
}else{
    writeLogLineVisit('Un utilisateur non connecté', 'Un évènement');
}
include('includes/db.php');

$q = 'SELECT events.*, users.pseudo 
      FROM events 
      INNER JOIN users ON events.id_owner = users.id 
      WHERE events.id = :id';
$req = $bdd->prepare($q);
$req->execute(['id' => $_GET['id']]);
$event = $req->fetch(PDO::FETCH_ASSOC);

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

<main>
    <section>
        <div class="container pb-5 pt-5">
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">

                <div class="card" style="width: 55rem;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="card-title"><?= $event['name'] ?></h5>
                            <h6 class="card-subtitle mb-3 text-body-secondary"><i class="bi bi-gem"></i> Crée par : <?= $event['pseudo'] ?></h6>
                        </div>
                        <h6 class="card-subtitle mb-2 mt-2 text-body-secondary"><i class="bi bi-calendar pe-1 fw-bold"></i><?= $dateFormatted; ?></h6>
                        <p class="card-text"><?= $event['description'] ?></p>
                        <p>
                            <?php if ($event['status'] == '1') { ?>
                                <span class="badge bg-secondary bg-success">Ouvert</span>
                            <?php } else { ?>
                                <span class="badge bg-secondary bg-danger">Terminé</span>
                            <?php } ?>
                        </p>
                    </div>
                </div>
                <?php
                $q = 'SELECT users.*, event_user.join_date FROM users
                INNER JOIN event_user ON users.id = event_user.user_id
                WHERE event_user.event_id = :event_id';
                $req = $bdd->prepare($q);
                $req->execute(['event_id' => $_GET['id']]);
                $usersOnThisEvent = $req->fetchAll(PDO::FETCH_ASSOC);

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
                $joinDateFormatted = date('j', $date) . ' ' . $months[date('n', $date)] . ' ' . date('Y', $date);
                ?>
                <div class="card" style="width: 40rem;">
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Pseudo</th>
                                    <th scope="col">Entrée</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $count = 1;
                                 foreach ($usersOnThisEvent as $userOnThisEvent) { 
                                    $joinDate = strtotime($userOnThisEvent['join_date']);
                                    $joinDateFormatted = date('j', $joinDate) . ' ' . $months[date('n', $joinDate)] . ' ' . date('Y', $joinDate);    
                                ?>
                                    <tr>
                                        <th scope="row"><?= $count ?></th>
                                        <td><?= $userOnThisEvent['pseudo'] ?></td>
                                        <td>A rejoint le : <?= $joinDateFormatted ?></td>
                                    </tr>
                                <?php 
                                    $count++;
                                    } ?>
                            </tbody>
                        </table>

                    </div>
                </div>

            </div>
        </div>
    </section>
</main>

<?php include('includes/footer.php'); ?>