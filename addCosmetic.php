<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['roles'] != 1) {
    header('location: index.php');
    exit;
}
include('includes/header.php');
include('logs.php');
if(isset($_SESSION['email'])){
    writeLogLineVisit($_SESSION['email'], 'Ajout de cosmétique');
}else{
    writeLogLineVisit('Un utilisateur non connecté', 'Ajout de cosmétique');
}
?>
<main>
    <section>
        <div class="container-fluid">
            <div class="row pt-5">
                <?php include('includes/asideResponsiveDashboard.php'); ?>
                <?php include('includes/asideDashboard.php'); ?>
                <div class="col-11 col-lg-8 ps-5">
                    <h1>Ajouter un cosmétique d'avatar</h1>
                    <!-- HTML form for file upload -->
                    <form action="addCosmeticCheck.php" method="POST" enctype="multipart/form-data">
                        <p>Sélectionnez le type d'élément d'avatar :</p>
                        <select name="avatarType">
                            <option value="face">Visage</option>
                            <option value="eyes">Yeux</option>
                            <option value="hair">Cheveux</option>
                            <option value="beard">Barbe</option>
                            <option value="mouth">Bouche</option>
                        </select><br>
                        Sélectionnez l'image à télécharger (PNG) :
                        <input type="file" name="img" id="fileToUpload">
                        <input type="submit" value="Ajouter" name="submit">
                    </form>
                </div>
            </div>
        </div>
    </section>


</main>
<?php include('includes/footer.php'); ?>