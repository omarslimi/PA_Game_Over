<?php
include('includes/header.php');
?>

<style>
    body {
        flex-direction: column;
        min-height: 100vh;
        justify-content: center;
        align-items: center;
        text-align: center;
        margin: 0;
        padding: 0;
    }
    .content {
        margin: 200px;
    }
    footer {
        flex-shrink: 0;
    }

    @media screen and (max-width: 768px) {
        .content {
            margin: 50px;
        }
    }
</style>

<div class="content">
    <h1>Merci pour votre achat !</h1>
    <p>Votre commande a été traitée avec succès.</p>
    <p><a href="index.php">Retour à la page d'accueil</a></p>
</div>

<?php 
    include('includes/footer.php'); 
?>
