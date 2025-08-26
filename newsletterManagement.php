<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['roles'] != 1) {
    header('location: index.php');
    exit;
}
include('includes/header.php');
include('logs.php');
writeLogLineVisit($_SESSION['email'], 'Newsletter');
?>
<main>
    <section>
        <div class="container-fluid">
            <div class="row pt-5">
                <?php include('includes/asideResponsiveDashboard.php'); ?>
                <?php include('includes/asideDashboard.php'); ?>
                <!-- modal ajout de newsletter -->
                <div class="modal fade" id="newsletterModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Ajouter une newsletter</h1>
                                <button type="button" class="btn-close closeNewsletterModal" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="newsletterManagementCheck.php">
                                    <div class="mb-3">
                                        <label class="form-label">Nom :</label>
                                        <input type="text" id="name" class="form-control" name="name">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description :</label>
                                        <textarea class="form-control" id="description" name="description"></textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary secondCloseNewsletterModal" data-bs-dismiss="modal">Fermer</button>
                                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- fin de la modal ajout de newsletter -->
                <!-- modal envoie newsletter -->
                <div class="modal fade" id="sendNewsletterModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Envoyer cette newsletter</h1>
                                <button type="button" class="btn-close closeSendNewsletterModal" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p>Voulez-vous envoyer cette newsletter a tous les abonnées ?</p>
                                <form method="POST" action="sendNewsletter.php">
                                    <input type="hidden" name="newsletter_id" id="newsletter_id">
                                    <label for="newsletterThemeSelect">Choisissez un thème pour la newsletter:</label>
                                    <select id="newsletterThemeSelect" name="theme">
                                        <option value="1">Thème 1</option>
                                        <option value="2">Thème 2</option>
                                        <option value="3">Thème 3</option>
                                    </select>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary secondCloseSendNewsletterModal" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-primary">Envoyer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- fin de la modal envoie newsletter -->
                <div class="col-12 col-lg-9">
                    <div class="row">
                        <h1 class="d-flex justify-content-center">Newsletter</h1>
                        <?php
                        include('includes/db.php');

                        $q = 'SELECT COUNT(id) AS newsletterCount FROM newsletter';
                        // Préparation de la requête
                        $req = $bdd->prepare($q);
                        // Execution de la requête
                        $req->execute();
                        // Récupération des résultats
                        $results = $req->fetch();
                        $newsletterCount = $results['newsletterCount'];

                        $q = 'SELECT COUNT(newsletter) AS newsletterSubscribers FROM users WHERE newsletter = 1';
                        // Préparation de la requête
                        $req = $bdd->prepare($q);
                        // Execution de la requête
                        $req->execute();
                        // Récupération des résultats
                        $subribes = $req->fetch();
                        $newsletterSubscribers = $subribes['newsletterSubscribers'];
                        ?>
                        <p class="d-flex justify-content-center">Nombre de newsletter : <?= $newsletterCount ?></p>
                        <p class="d-flex justify-content-center">Nombre d'abonnées : <?= $newsletterSubscribers ?></p>
                    </div>
                    <div class="d-flex justify-content-center pt-5">
                        <button type="button" id="addNewsletter" class="btn btn-outline-success btnSuccessDashboard">Ajouter une newsletter</button>
                    </div>
                    <div class="row d-flex justify-content-center pt-5">
                        <div class="d-flex pb-4">
                            <div class="col-3">
                                <h2>Liste des newsletters</h2>
                            </div>
                            <div class="col-9 col-lg-9 d-flex justify-content-end align-items-center">
                                <div class="input-group searchBarDashboard">
                                    <input type="text" class="form-control" id="autoSizingInputGroup" placeholder="play of hero est sortie ">
                                    <div class="input-group-text"><a href=""><i class="bi bi-search"></i></a></div>
                                </div>
                            </div>
                        </div>
                        <div class="pb-5 overflow-y-scroll" style="height: 370px;margin-bottom : 2%;">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Nom</th>
                                            <th scope="col">Description</th>
                                            <th scope="col">Envoyer</th>
                                            <th scope="col">Supprimer</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $q = 'SELECT * FROM newsletter';
                                        // Préparation de la requête
                                        $req = $bdd->prepare($q);
                                        // Execution de la requête
                                        $req->execute();
                                        ?>
                                        <?php while ($results = $req->fetch()) { ?>
                                            <tr>
                                                <th scope="row"><?= $results['id'] ?></th>
                                                <td><?= $results['title'] ?></td>
                                                <td><?= $results['content'] ?></td>
                                                <td><a href="" class="btnSendNewsletter" data-id="<?= $results['id'] ?>"><i class="bi bi-send"></i></a></td>
                                                <td>
                                                    <form action="removeNewsletter.php" method="POST">
                                                        <input type="hidden" name="idNewsletter" value="<?= $results['id'] ?>">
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