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
                    <h5 class="card-title text-center pb-3">Mot de passe oublié</h5>
                    <?php if(isset($_GET['mailSent'])) {?>
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2" style="width: 2rem;" viewBox="0 0 16 16" role="img" aria-label="Warning:">
                            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                        </svg>
                        <div>
                        Un mail de réinitialisation vous a été envoyé.
                        </div>
                    </div>
                        <div class="d-flex justify-content-center">
                            <a href="login.php" class="loginButton w-75 p-2 rounded-1 border fw-bold text-decoration-none text-center">Se connecter</a>
                        </div>
                        <?php }else{ ?>
                    <div class="alert alert-primary d-flex align-items-center" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2" style="width: 2rem;" viewBox="0 0 16 16" role="img" aria-label="Warning:">
                            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                        </svg>
                        <div>
                        Entrez une adresse mail associé à un compte pour recevoir un mail de réinitialisation.
                        </div>
                    </div>
                    <form action="forgottenPasswordCheck.php" method="POST" class="d-flex flex-column justify-content-center align-items-center">
                        <input type="email" name="email" placeholder="Email" class="w-75 p-2 mb-3 rounded-1 border" value="<?= (isset($_COOKIE['email']) ? $_COOKIE['email'] : '') ?>">
                        <a href="login.php" class="pt-2 text-muted fst-italic text-decoration-none">Déjà un compte ? Se connecter</a>
                        <input type="submit" value="Envoyer" class="loginButton w-75 p-2 rounded-1 border fw-bold">
                        <a href="register.php" class="pt-2 text-muted fst-italic text-decoration-none">Pas encore inscrit ?</a>
                    </form>
                    <?php } ?>
                </div>
            </div>
        </div>
    </main>
    <script src="assets/js/script.js"></script>
</body>

</html>