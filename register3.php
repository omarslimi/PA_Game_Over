<?php
session_start();
if (isset($_SESSION['email'])) {
    header('location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html class="htmlLogin">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--Lien bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <!--Lien css-->
    <link rel="stylesheet" href="assets/css/style.css">
    <!--Lien icon bootstrap-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!--Lien police d'écriture-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital@0;1&display=swap" rel="stylesheet">
    <!-- <script type="text/javascript" src="assets/js/ca.js"></script> -->
    <link rel="stylesheet" href="assets/css/ca.css">
    <script type="text/javascript" src="assets/js/register.js"></script>

    <title>Game Over</title>
</head>

<body class="bodyLogin">
    <header>
        <nav class="navbar navbar-expand-lg navbarColor" id="nav">
            <div class="container-fluid">
                <button class="navbar-toggler navbar-dark border border-0" type="button" data-bs-toggle="collapse" data-bs-target=".navbarNavDropdown " aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a href="index.php"><img src="assets/img/GAME OVER.gif" alt="logo game over" class="navbar-brand logo"></a>
                <div class="col">

                </div>
                <a href="index.php"><i class="bi bi-x-lg text-white" style="font-size: 1.8rem;"></i></a>
            </div>
        </nav>
    </header>
    <main>
        <?php if (isset($_GET['sendMail'])) { ?>
            <div class="alert alert-warning" role="alert">
                <svg class="bi flex-shrink-0 me-2" role="img" aria-label="Warning:">
                    <use xlink:href="#exclamation-triangle-fill" />
                </svg>
                <div>
                    <p><?= $_GET['sendMail'] ?></p>
                </div>
            </div>
        <?php } else { ?>
            <div class="container d-flex justify-content-center">
                <div class="card lolo" style="width: 30rem;">
                    <div class="card-body ">
                        <h5 class="card-title text-center pb-3">Inscription</h5>
                        <div class="progress mb-4 w-75 mx-auto" role="progressbar">
                            <div class="progress-bar w-75"></div>
                        </div>
                        <?php
                        $pseudo = $_POST['pseudo'];
                        $email = $_POST['email']; ?>
                        <form action="registrationCheck.php" method="POST" class="d-flex flex-column justify-content-center align-items-center">
                            <input type="password" name="password" placeholder="Mot de passe" class="w-100 p-2 mb-3 rounded-1 border text-align-center d-flex">
                            <input type="password" name="ConfirmPassword" placeholder="Confirmer le mot de passe" class="w-100 p-2 mb-3 rounded-1 border">
                            <input type="text" name="pseudo" hidden value="<?= $pseudo ?>">
                            <input type="email" name="email" hidden value="<?= $email ?>">
                            <?php include('includes/message.php'); ?>
                            <input type="submit" value="S'inscrire" class="loginSubmit w-100 p-2 rounded-1 border fw-bold">
                            <button type="button" id="backButton2" class="backLogin w-100 p-2 rounded-1 border fw-bold backButton">Retour</button>
                            <a href="login.php" class="pt-2 text-muted fst-italic text-decoration-none">Déjà un compte ? Se connecter</a>
                        </form>
                    </div>
                </div>
            </div>
            <!-- modal ajout d'un captcha -->
            <div class="custom-modal hidden" id="captchaModal">
                <?php
                include('logs.php');
                writeLogLineVisit('Un utilisateur non connecté', 'Captcha');
                // Obtenez le contenu du fichier
                $json = file_get_contents('captchaInfos.json');

                // Décoder le JSON en un tableau PHP
                $captchaInfos = json_decode($json, true);

                // Mélangez les informations de captcha
                shuffle($captchaInfos);

                // Récupérez les informations de captcha aléatoires
                $randomCaptchaInfo = array_pop($captchaInfos);

                // Récupérez le chemin du dossier et les chemins d'image du captcha aléatoire
                $captchaDirPath = $randomCaptchaInfo['dir'];
                $imagePaths = $randomCaptchaInfo['tiles'];
                ?>
                <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Captcha</h1>
                                <button type="button" class="btn-close close"></button>
                            </div>
                            <div class="modal-body">
                                <div id="captchaDirs" style="display: none;"><?= $captchaDirPath; ?></div>

                                <div id="imagePaths" style="display: none;">
                                    <?php foreach ($imagePaths as $imagePath) { ?>
                                        <span><?= $imagePath; ?></span>
                                    <?php } ?>
                                </div>


                                <div id="board" class="d-flex justify-content-center">
                                    <?php foreach ($imagePaths as $imagePath) { ?>
                                        <img src="<?= $captchaDirPath . '/' . $imagePath ?>" class="captchaImage" draggable="true">
                                    <?php } ?>
                                </div>
                                <button id="validate" class="btn btn-primary mt-3">Vérifier</button>
                            </div>
                        </div>
                </div>
            </div>
            <!-- fin de la modal ajout captcha -->
        <?php } ?>
    </main>
</body>

</html>