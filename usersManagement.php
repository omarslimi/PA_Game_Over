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
                                <h2>Liste des utilisateurs</h2>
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

                        $query = 'SELECT * FROM users';
                        $stmt = $bdd->query($query);
                        ?>
                        <div class="pb-5 overflow-y-scroll" style="height: 570px;margin-bottom : 2%;">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Pseudo</th>
                                            <th scope="col">Adresse mail</th>
                                            <th scope="col">Nbr de jeux achetés</th>
                                            <th scope="col">Roles</th>
                                            <th scope="col">Vérifié</th>
                                            <th scope="col">Voir</th>
                                            <th scope="col">Supprimer</th>
                                        </tr>
                                    </thead>
                                    <tbody id="userTableBody">
                                        <?php while ($results = $stmt->fetch()) { ?>
                                            <tr>
                                                <th><?= $results['id']; ?></th>
                                                <td><?= $results['pseudo']; ?></td>
                                                <td><?= $results['email']; ?></td>
                                                <td>a faire jeux achetés</td>
                                                <?php if ($results['roles'] == 2) { ?>
                                                    <td>utilisateur</td>
                                                <?php } else if ($results['roles'] == 1) { ?>
                                                    <td>Administrateur</td>
                                                <?php } else { ?>
                                                    <td>Inconnu</td>
                                                <?php } ?>
                                                <?php if ($results['userVerified'] == 0) { ?>
                                                    <td>Non</td>
                                                <?php } else if ($results['userVerified'] == 1) { ?>
                                                    <td>Oui</td>
                                                <?php } else { ?>
                                                    <td>?</td>
                                                <?php } ?>
                                                <td><a href="profile.php?id=<?= $results['id'] ?>"><i class="bi bi-eye iconDashboard text-success fs-4"></i></a></td>
                                                <td>
                                                    <form action="deleteUser.php" method="POST">
                                                        <input type="hidden" name="idUser" value="<?= $results['id'] ?>">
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