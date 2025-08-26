<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['roles'] != 1) {
    header('location: index.php');
    exit;
}
include('includes/header.php');
include('logs.php');
if(isset($_SESSION['email'])){
    writeLogLineVisit($_SESSION['email'], 'Ajout de captcha');
}else{
    writeLogLineVisit('Un utilisateur non connecté', 'Ajout de captcha');
}
?>
<main>
    <section>
        <div class="container-fluid">
            <div class="row pt-5">
                <?php include('includes/asideResponsiveDashboard.php'); ?>
                <?php include('includes/asideDashboard.php'); ?>
                <div class="col-11 col-lg-8 ps-5">
                    <h1>Ajouter une image et diviser en 4 parties</h1>
                    <form method="POST" enctype="multipart/form-data" action="addCaptchaCheck.php">
                        <label for="image">Sélectionnez une image :</label>
                        <input type="file" name="image" id="image" accept="image/jpeg, image/png">
                        <br>
                        <input type="submit" value="Envoyer">
                    </form>
                </div>
            </div>
        </div>
    </section>


</main>
<?php include('includes/footer.php'); ?>