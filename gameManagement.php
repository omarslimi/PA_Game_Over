<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['roles'] != 1) {
    header('location: index.php');
    exit;
}
include('includes/header.php');
include('logs.php');
if(isset($_SESSION['email'])){
    writeLogLineVisit($_SESSION['email'], 'Gestion des jeux');
}else{
    writeLogLineVisit('Un utilisateur non connecté', 'Gestion des jeux');
}
?>
<main>
    <section>
        <div class="container-fluid">
            <div class="row pt-5">
                <?php include('includes/asideResponsiveDashboard.php'); ?>
                <?php include('includes/asideDashboard.php'); ?>
                <!-- modal ajout de jeu -->
                <div class="modal fade" id="gameModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Ajouter un jeu</h1>
                                <button type="button" class="btn-close closeModal" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="gameManagementCheck.php" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label class="form-label">Nom :</label>
                                        <input type="text" id="name" class="form-control" name="name">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Prix :</label>
                                        <input type="number" id="price" step="0.01" min="0.01" class="form-control" name="price">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Date de sortie :</label>
                                        <input type="date" id="releaseDate" class="form-control" name="releaseDate">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Développeur :</label>
                                        <input type="text" id="developer" class="form-control" name="developer">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Éditeur :</label>
                                        <input type="text" id="editor" class="form-control" name="editor">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Stock :</label>
                                        <select class="form-select" id="stock" name="stock">
                                            <option selected disabled>Stock</option>
                                            <option value="1">En stock</option>
                                            <option value="2">Hors stock</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description :</label>
                                        <textarea class="form-control" id="description" name="description"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Système :</label>
                                        <select class="form-select" id="system" name="system">
                                            <option selected disabled>Système</option>
                                            <option value="1">PC</option>
                                            <option value="2">Playstation</option>
                                            <option value="3">Xbox</option>
                                            <option value="4">Nintendo</option>
                                        </select>
                                    </div>
                                    <div class="mb-3 d-none platform">
                                        <label class="form-label">Plateforme :</label>
                                        <select class="form-select" id="platform" name="platform">
                                            <option selected disabled>Plateforme</option>
                                            <option value="1">Steam</option>
                                            <option value="2">Origin</option>
                                            <option value="3">Epic Games</option>
                                            <option value="4">Autre</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Catégorie :</label>
                                        <select class="form-select" id="category" name="category">
                                            <option selected disabled>Catégorie</option>
                                            <option value="1">Action</option>
                                            <option value="2">Aventure</option>
                                            <option value="3">Jeu solo</option>
                                            <option value="4">Multijoueur</option>
                                            <option value="5">Sport</option>
                                        </select>
                                    </div>
                                    <p class="text-primary">Les images ne doivent pas dépasser 2Mo</p>
                                    <div class="mb-3">
                                        <label class="form-label">Photo d'accueil :</label>
                                        <input type="file" class="form-control" name="mainPicture" accept="image/jpeg, image/png, image/jpg">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Grosse photo visuels :</label>
                                        <input type="file" id="bigPictureVisuals" class="form-control" name="bigPictureVisuals" accept="image/jpeg, image/png, image/jpg">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">1e photo visuels :</label>
                                        <input type="file" id="firstPictureVisuals" class="form-control" name="firstPictureVisuals" accept="image/jpeg, image/png, image/jpg">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">2e photo visuels :</label>
                                        <input type="file" id="secondPictureVisuals" class="form-control" name="secondPictureVisuals" accept="image/jpeg, image/png, image/jpg">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">3e photo visuels :</label>
                                        <input type="file" id="thirdPictureVisuals" class="form-control" name="thirdPictureVisuals" accept="image/jpeg, image/png, image/jpg">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">4e photo visuels :</label>
                                        <input type="file" id="fourthPictureVisuals" class="form-control" name="fourthPictureVisuals" accept="image/jpeg, image/png, image/jpg">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary secondCloseModal" data-bs-dismiss="modal">Fermer</button>
                                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- fin de la modal ajout de jeu -->
                <div class="col-12 col-lg-9">
                    <div class="row">
                        <h1 class="d-flex justify-content-center">Jeux</h1>
                        
                        <?php
                        include('includes/db.php');

                        $q = 'SELECT COUNT(id) AS gameCount FROM games';
                        // Préparation de la requête
                        $req = $bdd->prepare($q);
                        // Execution de la requête
                        $req->execute();
                        // Récupération des résultats
                        $results = $req->fetch();
                        $gameCount = $results['gameCount'];
                        ?>
                        <p class="d-flex justify-content-center">Nombre de jeux : <?= $gameCount ?></p>
                    </div>
                    <div class="d-flex justify-content-center pt-5">
                        <button type="button" id="addGame" class="btn btn-outline-success btnSuccessDashboard">Ajouter un jeux</button>
                    </div>
                    <div class="row d-flex justify-content-center pt-5">
                        <div class="d-flex pb-4">
                            <div class="col-3">
                                <h2>Liste des jeux</h2>
                            </div>
                            <div class="col-9 col-lg-9 d-flex justify-content-end align-items-center">
                                <div class="input-group searchBarDashboard">
                                    <input type="text" class="form-control" id="searchGameInput" placeholder="Nom du jeu">
                                    <div class="input-group-text"><a href=""><i class="bi bi-search"></i></a></div>
                                </div>
                            </div>
                        </div>
                        <div class="pb-5 overflow-y-scroll" style="height: 270px;margin-bottom : 2%;">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Nom</th>
                                            <th scope="col">Description</th>
                                            <th scope="col">Développeur</th>
                                            <th scope="col">Éditeur</th>
                                            <th scope="col">Prix</th>
                                            <th scope="col">Stock</th>
                                            <th scope="col">Voir</th>
                                            <th scope="col">Supprimer</th>
                                        </tr>
                                    </thead>
                                    <tbody id="gameTable">
                                        <?php
                                        $query = 'SELECT * FROM games';
                                        $stmt = $bdd->query($query);
                                        ?>
                                        <?php while ($results = $stmt->fetch()) { ?>
                                            <tr>
                                                <th scope="row"><?= $results['id'] ?></th>
                                                <td><?= $results['name'] ?></td>
                                                <td><?= $results['description'] ?></td>
                                                <td><?= $results['developer'] ?></td>
                                                <td><?= $results['editor'] ?></td>
                                                <td><?= $results['price'] ?>€</td>
                                                <td><?= $results['stock'] ?></td>
                                                <td><a href="product.php?g=<?= $results['id'] ?>"><i class="bi bi-eye iconDashboard text-success fs-4"></i></a></td>
                                                <td>
                                                    <form action="removeGame.php" method="POST">
                                                        <input type="hidden" name="idGame" value="<?= $results['id'] ?>">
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
            let searchGameInput = document.getElementById('searchGameInput');

            // Écouteur d'événement pour la saisie dans la barre de recherche
            searchGameInput.addEventListener('keyup', function () {
                let searchQuery = this.value; // Récupère la valeur de recherche

                // Création d'une requête AJAX
                let xhr = new XMLHttpRequest();
                xhr.open('GET', 'searchGame.php?search=' + encodeURIComponent(searchQuery), true);
                xhr.onload = function () {
                    if (xhr.status === 200) {
                        // Met à jour le contenu de la table des utilisateurs
                        document.getElementById('gameTable').innerHTML = xhr.responseText;
                    } else {
                        // Gère les erreurs de la requête AJAX
                        document.getElementById('gameTable').innerHTML = '<tr><td colspan="5">Une erreur s\'est produite lors de la recherche.</td></tr>';
                    }
                };
                xhr.onerror = function () {
                    // Gère les erreurs de la requête AJAX
                    document.getElementById('gameTable').innerHTML = '<tr><td colspan="5">Une erreur s\'est produite lors de la recherche.</td></tr>';
                };
                xhr.send();
            });
        });
    </script>