<?php
session_start();
include('logs.php');
writeLogLineVisit($_SESSION['email'], 'Mes favoris');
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
                <h1 class="d-flex justify-content-center pt-4">Mes favoris </h1>
                <?php include('includes/db.php'); ?>

                <div class="pb-5 overflow-y-scroll" style="height: 270px;margin-bottom : 2%;">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">Nom</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Développeur</th>
                                    <th scope="col">Éditeur</th>
                                    <th scope="col">Prix</th>
                                    <th scope="col">Voir</th>
                                    <th scope="col">Retirer</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $q = '
                                    SELECT games.id AS game_id, games.*, user_game_favorites.*, users.*
                                    FROM games
                                    JOIN user_game_favorites ON games.id = user_game_favorites.game_id
                                    JOIN users ON users.id = user_game_favorites.user_id
                                    WHERE users.email = :email';
                                    $req = $bdd->prepare($q);
                                    $req->execute(['email' => $_SESSION['email']]);
                                ?>
                                <?php while ($results = $req->fetch(PDO::FETCH_ASSOC)) { ?>
                                    <tr>
                                        <th scope="row"><?= $results['name'] ?></th>
                                        <td><?= $results['description'] ?></td>
                                        <td><?= $results['developer'] ?></td>
                                        <td><?= $results['editor'] ?></td>
                                        <td><?= $results['price'] ?>€</td>
                                        <td><a href="product.php?g=<?= $results['game_id'] ?>"><i class="bi bi-eye iconDashboard text-success fs-4"></i></a></td>
                                        <td><a href="deleteFavorite.php?gameId=<?= $results['game_id'] ?>&mail=<?= $_SESSION['email'] ?>"><i class="bi bi-trash3 iconDashboard text-danger fs-4"></i></a></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include('includes/footer.php'); ?>