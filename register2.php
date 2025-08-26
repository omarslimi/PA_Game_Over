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
    <script type="text/javascript" src="assets/js/register.js"></script>
    <link rel="stylesheet" href="assets/css/ca.css">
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
                            <div class="progress-bar w-50"></div>
                        </div>
                        <?php  
                        $pseudo = $_POST['pseudo'];
                        $dataEmail = '';
                        if (isset($_SESSION['dataEmail'])) {
                            $dataEmail = $_SESSION['dataEmail'];
                            unset($_SESSION['dataEmail']);
                        }
                        ?>
                        <form action="register3.php" method="POST" class="d-flex flex-column justify-content-center align-items-center">
                                <input type="email" name="email" value="<?= htmlspecialchars($dataEmail) ?>" placeholder="Email" class="w-100 p-2 mb-3 rounded-1 border">
                                <input type="text" hidden name="pseudo" value="<?= $pseudo ?>">
                                <?php include('includes/message.php'); ?>
                                <input type="submit" value="Suivant" class="loginButton w-100 p-2 rounded-1 border fw-bold nextButton">
                                <button type="button" id="backButton1" class="backLogin w-100 p-2 rounded-1 border fw-bold backButton">Retour</button>
                            <a href="login.php" class="pt-2 text-muted fst-italic text-decoration-none">Déjà un compte ? Se connecter</a>
                        </form>
                    </div>
                </div>
            </div>
        <?php } ?>
    </main>
</body>

</html>