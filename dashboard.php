<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['roles'] != 1) {
    header('location: index.php');
    exit;
}
include('includes/header.php');
include('logs.php');
if(isset($_SESSION['email'])){
    writeLogLineVisit($_SESSION['email'], 'Dashboard');
}else{
    writeLogLineVisit('Un utilisateur non connecté', 'Dashboard');
}
?>
<main>
    <section>
        <div class="container-fluid">
            <div class="row pt-5">
                <?php include('includes/asideResponsiveDashboard.php'); ?>
                <?php include('includes/asideDashboard.php'); ?>
                <div class="col-11 col-lg-8 ps-5">
                    <h1 class="pb-4">Dashboard</h1>
                    <div class="row">
                        <div class="col">
                            <div class="card text-bg-light mb-3 cardDashboard">
                                <div class="card-header">Utilisateurs</div>
                                <div class="card-body d-flex align-items-center justify-content-center">
                                    <div class="row">
                                        <div class="col d-flex align-items-center justify-content-center">
                                            <?php
                                            include('includes/db.php');
                                            $q = 'SELECT COUNT(id) AS user_count FROM users';
                                            $req = $bdd->prepare($q);
                                            $req->execute();
                                            $results = $req->fetch();
                                            $userCount = $results['user_count'];

                                            $q = 'SELECT * FROM users';
                                            $req = $bdd->prepare($q);
                                            $req->execute();
                                            $users = $req->fetchAll(PDO::FETCH_ASSOC);

                                            $q = 'SELECT COUNT(id) AS games_count FROM games';
                                            $req = $bdd->prepare($q);
                                            $req->execute();
                                            $games = $req->fetch();
                                            $gamesCount = $games['games_count'];

                                            $q = 'SELECT COUNT(id) AS events_count FROM events';
                                            $req = $bdd->prepare($q);
                                            $req->execute();
                                            $events = $req->fetch();
                                            $eventsCount = $events['events_count'];
                                            ?>
                                            <p class="textIconSizeDashboard m-0"><?= $userCount ?></p>
                                        </div>
                                        <div class="col d-flex align-items-center justify-content-center">
                                            <i class="textIconSizeDashboard bi bi-people-fill"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card text-bg-light mb-3 cardDashboard">
                                <div class="card-header">Ventes</div>
                                <div class="card-body d-flex align-items-center justify-content-center">
                                    <div class="row">
                                        <div class="col d-flex align-items-center justify-content-center">
                                            <p class="textIconSizeDashboard m-0">404</p>
                                        </div>
                                        <div class="col d-flex align-items-center justify-content-center">
                                            <i class="textIconSizeDashboard bi bi-basket2"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card text-bg-light mb-3 cardDashboard">
                                <div class="card-header">Jeux</div>
                                <div class="card-body d-flex align-items-center justify-content-center">
                                    <div class="row">
                                        <div class="col d-flex align-items-center justify-content-center">
                                            <p class="textIconSizeDashboard m-0"><?= $gamesCount ?></p>
                                        </div>
                                        <div class="col d-flex align-items-center justify-content-center">
                                            <i class="textIconSizeDashboard bi bi-controller"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card text-bg-light mb-3 cardDashboard">
                                <div class="card-header">évenements</div>
                                <div class="card-body d-flex align-items-center justify-content-center">
                                    <div class="row">
                                        <div class="col d-flex align-items-center justify-content-center">
                                            <p class="textIconSizeDashboard m-0"><?= $eventsCount ?></p>
                                        </div>
                                        <div class="col d-flex align-items-center justify-content-center">
                                            <i class="textIconSizeDashboard bi bi-calendar-date"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center pt-5">
                        <div class="d-flex pb-4">
                            <div class="col-3">
                                <h2>Liste des utilisateurs</h2>
                            </div>
                            <div class="col-9 d-flex justify-content-end align-items-center">
                                <a href="usersManagement.php" class="seeMoreBtnDashboard text-white ms-auto w-25 py-2 rounded-2">Voir tout</a>
                            </div>
                        </div>
                        <div class="pb-5 overflow-y-scroll" style="height: 270px;margin-bottom : 2%;">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Pseudo</th>
                                            <th scope="col">Adresse mail</th>
                                            <th scope="col">Roles</th>
                                            <th scope="col">Vérifié</th>
                                            <th scope="col">Nbr de jeux achetés</th>
                                            <th scope="col">Voir</th>
                                            <th scope="col">Supprimer</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users as $user) { ?>
                                            <tr>
                                                <th scope="row"><?= $user['id']; ?></th>
                                                <td><?= $user['pseudo']; ?></td>
                                                <td><?= $user['email']; ?></td>
                                                <?php if ($user['roles'] == 2) { ?>
                                                    <td>utilisateur</td>
                                                <?php } else if ($user['roles'] == 1) { ?>
                                                    <td>Administrateur</td>
                                                <?php } else { ?>
                                                    <td>Inconnu</td>
                                                <?php } ?>
                                                <?php if ($user['userVerified'] == 2) { ?>
                                                    <td>Non</td>
                                                <?php } else if ($user['userVerified'] == 1) { ?>
                                                    <td>Oui</td>
                                                <?php } else { ?>
                                                    <td>?</td>
                                                <?php } ?>
                                                <td><?= 'a faire' ?></td>
                                                <td><a href="profile.php?id=<?= $user['id'] ?>"><i class="bi bi-eye iconDashboard text-success fs-4"></i></a></td>
                                                <td>
                                                    <form action="deleteUser.php" method="POST">
                                                        <input type="hidden" name="idUser" value="<?= $user['id'] ?>">
                                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                                            <i class="bi bi-trash3 iconDashboard fs-4"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>


</main>
<?php include('includes/footer.php'); ?>