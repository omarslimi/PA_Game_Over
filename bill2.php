<?php 
    session_start();
    if(!isset($_SESSION['email']) || $_SESSION['roles'] != 1){
        header('location: index.php');
        exit;
    }
    include('includes/header.php'); 
    include('logs.php');
    writeLogLineVisit($_SESSION['email'], 'Gestion des utilisateurs');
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
                                <h2>Liste des paiements</h2>
                            </div>
                            <div class="col-9 col-lg-9 d-flex justify-content-end align-items-center">
                                <div class="input-group searchBarDashboard">
                                <input type="text" class="form-control" id="searchInput" placeholder="Nom de l'utilisateur">
                                    <div class="input-group-text"><a href=""><i class="bi bi-search"></i></a></div>
                                </div>
                            </div>
                        </div>
                        <?php
                        include('includes/db.php');

                        $query = 'SELECT b.*, g.name AS nomjeu, u.pseudo AS pseudo
                        FROM bill b
                        INNER JOIN games g ON b.game_id = g.id
                        INNER JOIN users u ON b.user_id = u.id';
                        
                        $stmt = $bdd->query($query);
                        ?>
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
        </div>
    </section>
</main>
<?php include('includes/footer.php'); ?>