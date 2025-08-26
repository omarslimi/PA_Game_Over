<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['roles'] != 1) {
    header('location: index.php');
    exit;
}
include('includes/header.php');
include('logs.php');
if(isset($_SESSION['email'])){
    writeLogLineVisit($_SESSION['email'], 'Page inactivité');
}else{
    writeLogLineVisit('Un utilisateur non connecté', 'Page inactivité');
}
include('includes/db.php');
?>
<main>
    <section>
        <div class="container-fluid">
            <div class="row pt-5">
                <?php include('includes/asideResponsiveDashboard.php'); ?>
                <?php include('includes/asideDashboard.php'); ?>
                <!-- modal programation InactivityMail -->
                <div class="modal fade" id="progNewsletterModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Programmer la périodicité du mail d'inactivé</h1>
                                <button type="button" class="btn-close closeProgNewsletterModal" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="InactivityMailDashCheck.php.php">
                                    <input type="hidden" name="newsletter_id" id="newsletter_id">
                                    <label for="secondes">Entrez la période souhaité en secondes:</label>
                                    <input type="number" for="secondes" name="secondes">
                                    <p>Infos</p>
                                    <p>1 minute = 60 secondes</p>
                                    <p>1 heure = 3600 secondes</p>
                                    <p>1 jour = 86400 secondes</p>
                                    <p>1 mois = 2629800 secondes</p>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary secondCloseProgNewsletterModal" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-primary">Programmer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- fin de la modal programation InactivityMail -->
                <?php
                $q = 'SELECT * FROM `inactivity mail`';
                $req = $bdd->prepare($q);
                $req->execute();
                $result = $req->fetch(PDO::FETCH_ASSOC);                
                ?>
                <!-- Modal ajout / mise à jour du mail d'inactivité -->
                <div class="modal fade" id="addOrUpdateInactivityModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Ajouter ou mettre à jour le contenu du mail d'inactivité</h1>
                                <button type="button" class="btn-close closeAddOrUpdateInactivityModal" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                            <form method="POST" action="InactivityMailDashCheck.php">
                                    <label for="title">Entrez un titre(ou modifier le):</label>
                                    <input type="text" name="title" value="<?= empty($result['title']) ? '' : $result['title']; ?>">
                                    <label for="content">Entrez le contenu(ou modifier le):</label>
                                    <input type="text" name="content" value="<?= empty($result['content']) ? '' : $result['content']; ?>">
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary closeAddOrUpdateInactivityModal2" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-primary">Ajouter/Modifier</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Fin de la modal ajout / mise à jour du mail d'inactivité -->
                <div class="col-12 col-lg-9">
                    <div class="row">
                        <h1 class="d-flex justify-content-center">Mail d'inactivité</h1>
                    </div>
                    <div class="d-flex justify-content-center pt-5">
                        <button type="button" id="btnAddOrUpdateInactivity" class="btn btn-outline-success btnSuccessDashboard">Ajouter ou mettre à jour le contenu</button>
                    </div>
                    <div class="row d-flex justify-content-center pt-5">
                        <div class="d-flex pb-4">
                            <div class="col-3">
                                <h2>Mail</h2>
                            </div>
                            <div class="col-9 col-lg-9 d-flex justify-content-end align-items-center">
                                <div class="input-group searchBarDashboard w-50">
                                    <button id="btnProgInactivityMail">Modifier la périodicité d'innactivité</button>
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $q = 'SELECT * FROM `inactivity mail`';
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