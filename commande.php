<?php
session_start();
include('logs.php');
writeLogLineVisit($_SESSION['email'], 'Mon compte');
if (!isset($_SESSION['email'])) {
    header('location: index.php');
    exit;
}
include('includes/header.php');
include('includes/db.php');
?>

<main>

    <div class="container-fluid">
        <div class="row">
            <?php include('includes/asideProfile.php'); ?>
            <?php
            $query = 'SELECT b.*, g.name AS nomjeu, u.pseudo AS pseudo
            FROM bill b
            INNER JOIN games g ON b.game_id = g.id
            INNER JOIN users u ON b.user_id = u.id
            WHERE u.id = ' . $_SESSION['id'];

            $stmt = $bdd->query($query);
            ?>
            <div class="col-11 col-lg-8">
                <div class="pb-5 overflow-y-scroll" style="height: 570px;margin-bottom : 2%;">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom du jeux</th>
                                    <th>Quantité</th>
                                    <th>Prix</th>
                                    <th>Pseudo utilisateur</th>
                                </tr>
                            </thead>
                            <tbody id="userTableBody">
                                <?php while ($results = $stmt->fetch()) { ?>
                                    <tr>
                                        <th><?= $results['id']; ?></th>
                                        <td><?= $results['nomjeu']; ?></td>
                                        <td>1</td>
                                        <td><?= $results['price']; ?></td>
                                        <td><?= $results['pseudo']; ?></td>
                                        <td><a href="profile.php?id=<?= $results['id'] ?>"><i class="bi bi-eye iconDashboard text-success fs-4"></i></a></td>
                                        <td>
                                            <form action="deleteUser.php" method="POST">
                                                <input type="hidden" name="idUser" value="<?= $results['id'] ?>">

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
</main>

<?php include('includes/footer.php'); ?>