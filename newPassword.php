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
                    <h5 class="card-title text-center pb-3">Nouveau mot de passe</h5>
                    <div class="alert alert-primary d-flex align-items-center" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 2rem;" class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2" viewBox="0 0 16 16" role="img" aria-label="Warning:">
                            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                        </svg>
                        <div>
                            Vous devez entrez un mot de passe contenant une minuscule et un chiffre.
                        </div>
                    </div>
                    <form action="newPasswordCheck.php" method="POST" class="d-flex flex-column justify-content-center align-items-center">
                        <input type="hidden" name="token" value="<?= $_GET['token']; ?>">
                        <input type="password" name="password" placeholder="********" class="w-75 p-2 mb-3 rounded-1 border" value="">
                        <input type="password" name="confirmPassword" placeholder="********" class="w-75 p-2 mb-3 rounded-1 border" value="">
                        <a href="login.php" class="pt-2 text-muted fst-italic text-decoration-none">Déjà un compte ? Se connecter</a>
                        <input type="submit" value="Envoyer" class="loginButton w-75 p-2 rounded-1 border fw-bold">
                        <a href="register.php" class="pt-2 text-muted fst-italic text-decoration-none">Pas encore inscrit ?</a>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <script src="assets/js/script.js"></script>
</body>

</html>