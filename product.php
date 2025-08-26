    <?php
    session_start();
    include('includes/header.php');
    include('logs.php');
    writeLogLineVisit(isset($_SESSION['email']) ? $_SESSION['email'] : 'Un utilisateurs non connecté', ' Produit');
    ?>
    <main>
        <?php
        include('includes/db.php');
        $q = 'SELECT * FROM games WHERE id = :g LIMIT 6';
        // Préparation de la requête
        $statement = $bdd->prepare($q);
        $statement->execute(['g' => $_GET['g']]);
        // Execution de la requête
        $game = $statement->fetch(PDO::FETCH_ASSOC);
        $thisIdGame = $_GET['g'];
        ?>
        <section>
            <div class="container">
                <div class="row py-5">
                    <div class="col">
                        <img src="uploads/<?= $game['picture'] ?>" alt="image de <?= $game['name'] ?>" class="imgProduct">
                    </div>
                    <div class="col border border-dark p-3 rounded-3">
                        <h1 class="text-center mb-5"><?= $game['name'] ?></h1>
                        <div class="d-flex justify-content-center btnPlatformSystem">
                            <?php if ($game['platform'] == '0') { ?>
                                <button class="btn btn-secondary btn-lg bg-transparent text-dark me-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?= $game['system'] ?>
                                </button>
                            <?php } else { ?>
                                <button class="btn btn-secondary btn-lg bg-transparent text-dark me-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?= $game['system'] ?>
                                </button>
                                <button class="btn btn-secondary btn-lg bg-transparent text-dark" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?= $game['platform'] ?>
                                </button>
                            <?php } ?>
                        </div>
                        <p id="gamePrice"><?= $game['price'] ?>€</p>
                        <div class="btnGroup">
                            <?php if(isset($_SESSION['email'])){ ?>
                                <a href="pannerAdd.php?mail=<?= $_SESSION['email'] ?>&id=<?= $thisIdGame ?>" class="btnProduct1 text-white px-2 py-2 rounded-3 me-4 text-decoration-none d-inline-flex align-items-center justify-content-center"><i class="bi bi-cart2" style="font-size: 1.7rem;"></i></a>
                            <?php }else{ ?>
                                <a href="login.php" class="btnProduct1 text-white px-2 py-2 rounded-3 me-4 text-decoration-none d-inline-flex align-items-center justify-content-center"><i class="bi bi-cart2" style="font-size: 1.7rem;"></i></a>
                            <?php } ?>
                            <button class="btnProduct2 text-white px-2 py-2 rounded-3 me-4">Acheter maintenant</button>
                            <?php if(!isset($_SESSION['email'])){ ?>
                                <a href="product.php?g=<?= $thisIdGame ?>&Vous devez vous connecter pour pouvoir ajouter un favoris>" class="btnProduct1 text-white px-2 py-2 rounded-3 text-decoration-none d-inline-flex align-items-center justify-content-center">
                                    <i class="bi bi-heart" style="font-size: 1.3rem;"></i>
                                </a>
                            <?php }else{ ?>
                                <?php 
                                        $stmt = $bdd->prepare("SELECT id FROM users WHERE email = :email");
                                        $stmt->execute(['email' => $_SESSION['email']]);
                                        $user = $stmt->fetch(PDO::FETCH_ASSOC);
                                        $userId = $user['id'];

                                        $stmt = $bdd->prepare("SELECT * FROM user_game_favorites WHERE user_id = :userId AND game_id = :gameId");
                                        $stmt->execute(['userId' => $userId, 'gameId' => $game['id']]);
                                        $favorite = $stmt->fetch(PDO::FETCH_ASSOC);
                                    if(!$favorite){ ?>
                                        <a href="addFavorite.php?gameId=<?= $game['id'] ?>&mail=<?= $_SESSION['email'] ?>" class="btnProduct1 text-white px-2 py-2 rounded-3 w-50 text-decoration-none d-inline-flex align-items-center justify-content-center">
                                            <i class="bi bi-heart" style="font-size: 1.3rem;"></i>
                                        </a>
                                <?php }else{ ?>
                                        <a href="deleteFavorite.php?gameId=<?= $game['id'] ?>&mail=<?= $_SESSION['email'] ?>" class="btnProduct1 text-white px-2 py-2 rounded-3 w-50 text-decoration-none d-inline-flex align-items-center justify-content-center">
                                            <i class="bi bi-heart-fill" style="font-size: 1.3rem;"></i>
                                        </a>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="bgGrey">
            <div class="container pb-5 pt-3">
                <div class="row">
                    <div class="col-9">
                        <h2 class="mb-4 fw-bolder">À propos du jeu</h2>
                        <p class="m-0"><?= substr($game['description'], 0, 230) ?>...</p>
                        <a href="#description" id="moreDescription">Voir plus</a>
                    </div>
                    <div class="col-3">
                        <div class="container mt-3">
                            <div class="row">
                                <div class="col-xxl col-xl-5">
                                    <p class="gameFeatures">Développeur :</p>
                                </div>
                                <div class="col">
                                    <p class="widthGameFeatures"><?= $game['developer'] ?></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xxl col-xl-5">
                                    <p class="gameFeatures">Éditeur :</p>
                                </div>
                                <div class="col">
                                    <p class="widthGameFeatures"><?= $game['editor'] ?></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xxl col-xl-5">
                                    <p class="gameFeatures">Date de sortie :</p>
                                </div>
                                <div class="col">
                                    <p class="widthGameFeatures"><?= date('d M Y', strtotime($game['release_date'])) ?></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xxl col-xl-5">
                                    <p class="gameFeatures">Genre :</p>
                                </div>
                                <div class="col">
                                    <p class="widthGameFeatures"><?= $game['category'] ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="container pb-5 pt-3">
                <div class="row">
                    <h2 class="fw-bolder mb-4">Visuels</h2>
                    <div class="col-6">
                        <img src="uploads/<?= $game['picture2'] ?>" alt="image de <?= $game['name'] ?>" class="rounded-3">
                    </div>
                    <div class="col-6 d-flex justify-content-between">
                        <div class="row d-flex justify-content-between">
                            <div class="colVisualImg col-6">
                                <img src="uploads/<?= $game['picture3'] ?>" alt="image de <?= $game['name'] ?>" class="rounded-3">
                                <img src="uploads/<?= $game['picture4'] ?>" alt="image de <?= $game['name'] ?>" class="rounded-3">
                            </div>
                            <div class="colVisualImg col-6">
                                <img src="uploads/<?= $game['picture5'] ?>" alt="image de <?= $game['name'] ?>" class="rounded-3">
                                <img src="uploads/<?= $game['picture6'] ?>" alt="image de <?= $game['name'] ?>" class="rounded-3">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="bgGrey">
            <div class="container pb-4 pt-4">
                <div class="row">
                    <h2 class="fw-bolder" id="description">Description</h2>
                    <p><?= $game['description'] ?></p>
                </div>
            </div>
        </section>
        <section>
            <div class="container my-5">
                <h2 class="fw-bolder mb-4">Avis</h2>
                <div class="d-flex justify-content-between">
                    <div class="pe-3 d-flex align-items-center">
                        <div class="card">
                            <div class="card-body">
                                <div class="cardRow">
                                    <i class="bi bi-person-fill fs-4 pe-1 rounded-3"></i>
                                    <h5 class="card-title m-0">Eky</h5>
                                </div>
                                <p class="card-text">Aucun problème lors de l'achat , rapide , simple et efficace , attention je vous conseilles d'...</p>
                                <h6 class="card-subtitle mb-2 text-body-secondary">Il y a 41 minutes</h6>
                            </div>
                        </div>
                    </div>
                    <div class="px-3 d-flex align-items-center">
                        <div class="card">
                            <div class="card-body">
                                <div class="cardRow">
                                    <i class="bi bi-person-fill fs-4 pe-1 rounded-3"></i>
                                    <h5 class="card-title m-0">Eky</h5>
                                </div>
                                <p class="card-text">Aucun problème lors de l'achat , rapide , simple et efficace , attention je vous conseilles d'...</p>
                                <h6 class="card-subtitle mb-2 text-body-secondary">Il y a 41 minutes</h6>
                            </div>
                        </div>
                    </div>
                    <div class="px-3 d-flex align-items-center">
                        <div class="card">
                            <div class="card-body">
                                <div class="cardRow">
                                    <i class="bi bi-person-fill fs-4 pe-1 rounded-3"></i>
                                    <h5 class="card-title m-0">Eky</h5>
                                </div>
                                <p class="card-text">Aucun problème lors de l'achat , rapide , simple et efficace , attention je vous conseilles d'...</p>
                                <h6 class="card-subtitle mb-2 text-body-secondary">Il y a 41 minutes</h6>
                            </div>
                        </div>
                    </div>
                    <div class="ps-3 d-flex align-items-center">
                        <div class="card">
                            <div class="card-body">
                                <div class="cardRow">
                                    <i class="bi bi-person-fill fs-4 pe-1 rounded-3"></i>
                                    <h5 class="card-title m-0">Eky</h5>
                                </div>
                                <p class="card-text">Aucun problème lors de l'achat , rapide , simple et efficace , attention je vous conseilles d'...</p>
                                <h6 class="card-subtitle mb-2 text-body-secondary">Il y a 41 minutes</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="newsletterSection">
            <div class="container">
                <div class="row">
                    <div class="col-1 d-flex justify-content-end align-items-center p-0 pe-1">
                        <i class="bi bi-envelope-at fs-1"></i>
                    </div>
                    <div class="col-8 p-0">
                        <div class="container">
                            <div class="column">
                                <h2 class="fw-bolder mb-0 pt-4">Ne ratez plus aucune offre et promo !</h2>
                                <p class="pb-4 mb-0">Et soyez le premier à recevoir nos offres privées, newsletters et promos de la semaine</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <button class="btnNewsletterSection text-white mt-4 rounded-3" id="addGame">Inscrivez-vous !</button>
                    </div>
                    <!-- modal inscrition newsletter -->
                    <div class="modal fade" id="gameModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Inscription à la newsletter</h1>
                                    <button type="button" class="btn-close closeModal" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Voulez-vous vous inscrire à la newsletter ? </p>
                                    <form method="POST" action="registerNewsletter.php">
                                        <input type="hidden" name="email" value="<?= $_SESSION['email']; ?>">
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary secondCloseModal" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-primary">M'inscrire</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- fin de la modal inscrition newsletter -->
                </div>
            </div>
        </section>
    </main>
    <?php include('includes/footer.php'); ?>