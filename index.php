    <?php 
        session_start();
        include('includes/header.php');
        include('logs.php');
        if(isset($_SESSION['email'])){
            writeLogLineVisit($_SESSION['email'], 'Accueil');
        }else{
            writeLogLineVisit('Un utilisateur non connecté', 'Accueil');
        }
     ?>
    <main>
        <section id="banner">
            <h1 id="textBanner" class="text-white fs-3">Star Wars Jedi: Survivor <br> 69.99€</h1>
        </section>
        <section class="sectionGrey">
            <div class="container pb-5">
                <div class="d-flex justify-content-between pt-5 mb-3">
                    <h1>Tendances</h1>
                   <a href="category.php"><button class="btnMoreTendances text-white px-2 py-2 rounded-3 btn">Voir plus</button></a>
                </div>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php
                    include('includes/db.php');
                    $q = 'SELECT * FROM games';
                    // Préparation de la requête
                    $req = $bdd->prepare($q);
                    // Execution de la requête
                    $req->execute();
                    $games = $req->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($games as $game) { ?>
                        <a class="text-decoration-none" href="./product.php?g=<?= $game['id'] ?>">
                            <div class="col">
                                <div class="card h-80">
                                    <img src="uploads/<?= $game['picture'] ?>" class="card-img-top" alt="Image de" . <?= $game['name'] ?> .   >
                                    <div class="card-body">
                                        <h2 class="card-title"><?= $game['name'] ?></h2>
                                        <div class="d-flex justify-content-between">
                                            <p class="card-text"><span class="badge bg-secondary badgeCard"><?= $game['category'] ?></span></p>
                                            <p class="card-text"><?= $game['price'] ?>€</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    <?php } ?>
                </div>
            </div>
        </section>
        <section>
            <div class="container pt-3">
                <div class="row align-items-center">
                    <div class="col-4">
                        <div class="col d-flex justify-content-center">
                            <img src="assets/img/gamer.webp" alt="">
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="d-flex justify-content-center mb-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="d-flex text-center mb-4">Game over est une plateforme incroyable pour acheter ses jeux tout en supportant les developpeurs. C'est rapide, paiement effectué avec Paypal, et code reçu immédiatement.</p>
                        <div class="d-flex justify-content-center">
                            <button class="btnMoreTendances text-white px-2 py-2 rounded-3 btn">Voir les avis utilisateurs </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <div class="wrapper">
      <header>
        <i class="bx bx-cookie"></i>
        <h2>Game Over</h2>
      </header>
      <div class="data">
        <p>Notre site utilise des cookies pour améliorer votre expérience de navigation et vous fournir un contenu personnalisé. <a href="cgu.php"> Lire plus...</a></p>
      </div>
      <div class="buttons">
      <button class="button" id="declineBtn">Refuser</button>
        <button class="button" id="acceptBtn">Accepter</button>
      </div>
    </div>
    <script type="text/javascript" src="assets/js/cookies.js"></script>
    <?php include('includes/footer.php'); ?>