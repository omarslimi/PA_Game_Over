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
        <div class="container d-flex justify-content-center">
            <div class="card lolo" style="width: 30rem;">
                <div class="card-body">
                    <h5 class="card-title text-center pb-3">Connexion</h5>
                    <?php if (isset($_GET['pseudo']) && isset($_GET['key'])) { ?>
                        <?php if ($_GET['pseudo'] != '' && $_GET['key'] != '') { ?>
                            <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                <symbol id="check-circle-fill" viewBox="0 0 16 16">
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                                </symbol>
                            </svg>
                            <div class="alert alert-success d-flex align-items-center" role="alert">
                                <svg class="bi" role="img" aria-label="Success:">
                                    <use xlink:href="#check-circle-fill" />
                                </svg>
                                <div>
                                    Votre compte est validé vous pouvez vous connecter
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <svg class="bi flex-shrink-0 me-2" role="img" aria-label="Danger:">
                                    <use xlink:href="#exclamation-triangle-fill" />
                                </svg>
                                <div>
                                    Vous devez validé votre compte avant de pouvoir vous connecter
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                    <?php if (isset($_GET['success'])) { ?>
                        <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                            <symbol id="check-circle-fill" viewBox="0 0 16 16">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                            </symbol>
                        </svg>
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <svg class="bi flex-shrink-0 me-2" style="width: 4rem;" role="img" aria-label="Success:">
                                <use xlink:href="#check-circle-fill" />
                            </svg>
                            <div>
                                Votre mot de passe a bien été changer
                            </div>
                        </div>
                    <?php } ?>
                    <form action="loginCheck.php" method="POST" class="d-flex flex-column justify-content-center align-items-center">
                        <input type="email" name="email" placeholder="Email" class="w-75 p-2 mb-3 rounded-1 border" value="<?= (isset($_COOKIE['email']) ? $_COOKIE['email'] : '') ?>">
                        <input type="password" name="password" placeholder="********" class="w-75 p-2 mb-3 rounded-1 border">
                        <a href="forgottenPassword.php" class="loginLinks pb-2 text-muted fst-italic text-decoration-none">Mot de passe oublié ?</a>
                        <input type="submit" value="Se connecter" class="loginButton w-75 p-2 rounded-1 border fw-bold">
                        <a href="register.php" class="pt-2 text-muted fst-italic text-decoration-none">Pas encore inscrit ?</a>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <script src="assets/js/script.js"></script>
</body>

</html>