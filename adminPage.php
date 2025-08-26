<?php 
    session_start();
    if(!isset($_SESSION['email']) || $_SESSION['roles'] != 1){
        header('location: index.php');
        exit;
    }
    include('includes/header.php');
    include('logs.php');
    if(isset($_SESSION['email'])){
        writeLogLineVisit($_SESSION['email'], 'Gestion des administrateurs');
    }else{
        writeLogLineVisit('Un utilisateur non connecté', 'Gestion des administrateurs');
    }
?>
<main>
    <section>
        <div class="container-fluid">
            <div class="row pt-5">
                <?php include('includes/asideResponsiveDashboard.php'); ?>
                <?php include('includes/asideDashboard.php'); ?>
                <div class="col-12 col-lg-9">
                    <div class="row">
                        <h1 class="d-flex justify-content-center">Ajouter un administrateur</h1>
                        <?php
                        include('includes/db.php');

                        $q = 'SELECT COUNT(id) AS userAdminCount FROM users WHERE roles = 1';
                        $req = $bdd->prepare($q);
                        $req->execute();
                        $results = $req->fetch();
                        $userAdminCount = $results['userAdminCount'];
                        ?>
                        <p class="d-flex justify-content-center">Nombre d'administrateur : <?= $userAdminCount ?></p>
                    </div>
                    <?php
                    include('includes/db.php');

                    if (isset($_POST['email'])) {
                        $q = 'UPDATE users SET roles = 1 WHERE email = :email';
                        $req = $bdd->prepare($q);
                        $req->execute([
                            'email' => $_POST['email']
                        ]);
                    }
                    ?>
                    <form method="POST">
                        <div class="row d-flex justify-content-center">
                            <p class="d-flex justify-content-center">Entrer l'adresse mail du compte que vous souhaitez ajouter entant que administrateur</p>
                            <input class="w-50 rounded-2" type="text" name="email" placeholder="ex: jean.dupont@gmail.com">
                        </div>
                        <div class="d-flex justify-content-center pt-3">
                            <button type="submit" class="btn btn-outline-success btnSuccessDashboard">Ajouter</button>
                        </div>
                    </form>
                    <div class="row d-flex justify-content-center pt-5">
                        <div class="d-flex pb-4">
                            <div class="col-3">
                                <h2>Liste des Administrateur</h2>
                            </div>
                            <div class="col-9 col-lg-9 d-flex justify-content-end align-items-center">
                                <div class="input-group searchBarDashboard">
                                    
<input type="text" class="form-control" id="searchAdmin" placeholder="Nom de l'administrateur">
                                    <div class="input-group-text"><a href=""><i class="bi bi-search"></i></a></div>
                                </div>
                            </div>
                        </div>
                        <?php
                        include('includes/db.php');

                        $query = 'SELECT id,pseudo,email FROM users WHERE roles = 1';
                        // Préparation de la requête
                        $stmt = $bdd->query($query);
                        ?>
                        <div class="pb-5 overflow-y-scroll" style="height: 370px;margin-bottom : 2%;">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Pseudo</th>
                                            <th scope="col">Adresse mail</th>
                                            <th scope="col">Voir</th>
                                            <th scope="col">Supprimer</th>
                                        </tr>
                                    </thead>
                                    <tbody id="userTableAdmin">
                                        <?php while ($results = $stmt->fetch()) { ?>
                                            <tr>
                                                <th><?= $results['id']; ?></th>
                                                <td><?= $results['pseudo']; ?></td>
                                                <td><?= $results['email']; ?></td>
                                                <td><a href="profile.php?id=<?= $results['id'] ?>"><i class="bi bi-eye iconDashboard text-success fs-4"></i></a></td>
                                                <td>
                                                    <form action="removeAdmin.php" method="POST">
                                                        <input type="hidden" name="idUser" value="<?= $results['id']; ?>">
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
<script>
        document.addEventListener('DOMContentLoaded', function () {
            // Récupération de l'élément de recherche
            let searchAdmin = document.getElementById('searchAdmin');

            // Écouteur d'événement pour la saisie dans la barre de recherche
            searchAdmin.addEventListener('keyup', function () {
                let searchQuery = this.value; // Récupère la valeur de recherche

                // Création d'une requête AJAX
                let xhr = new XMLHttpRequest();
                xhr.open('GET', 'searchAdmin.php?search=' + encodeURIComponent(searchQuery), true);
                xhr.onload = function () {
                    if (xhr.status === 200) {
                        // Met à jour le contenu de la table des utilisateurs
                        document.getElementById('userTableAdmin').innerHTML = xhr.responseText;
                    } else {
                        // Gère les erreurs de la requête AJAX
                        document.getElementById('userTableAdmin').innerHTML = '<tr><td colspan="5">Une erreur s\'est produite lors de la recherche.</td></tr>';
                    }
                };
                xhr.onerror = function () {
                    // Gère les erreurs de la requête AJAX
                    document.getElementById('userTableAdmin').innerHTML = '<tr><td colspan="5">Une erreur s\'est produite lors de la recherche.</td></tr>';
                };
                xhr.send();
            });
        });
    </script>