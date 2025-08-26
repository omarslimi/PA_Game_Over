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


<div class="container my-3">
    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">

    <?php
    include('includes/db.php');
    $q = 'SELECT DISTINCT `system` FROM games';
    $req = $bdd->prepare($q);
    $req->execute();
    $systems = $req->fetchAll(PDO::FETCH_ASSOC);
    ?>

<div class="container-dropdown mx-2">
    <form method="GET" id="systemForm">
        <select class="form-select" data-bs-toggle="dropdown" id="systemSelect" name="system" onchange="document.getElementById('systemForm').submit()">
            <option value="all">System</option>
            <?php 
            foreach ($systems as $system ) {
                $selected = isset($_GET['system']) && $_GET['system'] == $system['system'] ? 'selected' : '';
                echo '<option value="'. $system['system'] .'" '. $selected .'>'. $system['system'] .'</option>';
            }
            ?>
        </select>
    </form>
</div>

    <?php
    $q = 'SELECT DISTINCT platform FROM games';
    $req = $bdd->prepare($q);
    $req->execute();
    $platforms = $req->fetchAll(PDO::FETCH_ASSOC);
    ?>

 
<div class="container-dropdown mx-2">
    <form method="GET" id="platformForm">
        <select class="form-select" data-bs-toggle="dropdown" id="platformSelect" name="platform" onchange="document.getElementById('platformForm').submit()">
            <option value="all">Platform</option>
            <?php 
            foreach ($platforms as $platform ) {
                $selected = isset($_GET['platform']) && $_GET['platform'] == $platform['platform'] ? 'selected' : '';
                echo '<option value="'. $platform['platform'] .'" '. $selected .'>'. $platform['platform'] .'</option>';
            }
            ?>
        </select>
    </form>
</div>

    <?php
    $q = 'SELECT DISTINCT category FROM games';
    $req = $bdd->prepare($q);
    $req->execute();
    $categories = $req->fetchAll(PDO::FETCH_ASSOC);
    ?>

<div class="container-dropdown m-2">
    <form method="GET" id="categoryForm">
        <select class="form-select" data-bs-toggle="dropdown" id="categorySelect" name="category" onchange="document.getElementById('categoryForm').submit()">
            <option value="all">Genre</option>
            <?php 
            foreach ($categories as $category ) {
                $selected = isset($_GET['category']) && $_GET['category'] == $category['category'] ? 'selected' : '';
                echo '<option value="'. $category['category'] .'" '. $selected .'>'. $category['category'] .'</option>';
            }
            ?>
        </select>
    </form>
</div>
    
    <div class="container-dropdown m-2">
        <form method="GET" id="sortForm">
            <select class="form-select" data-bs-toggle="dropdown" id="trier" name="trier" onchange="document.getElementById('sortForm').submit()">
                <option value="all">Trier par :</option>
                <option value="lowest_price">Prix les moins chères</option>
                <option value="highest_price">Prix les plus chères</option>
            </select>
        </form>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-3 g-4" id="results">
    <?php
    $q = 'SELECT * FROM games WHERE 1=1';

    if (isset($_GET['system']) && $_GET['system'] != 'all') {
        $q .= ' AND `system` = :system';
    }

    if (isset($_GET['platform']) && $_GET['platform'] != 'all') {
        $q .= ' AND platform = :platform';
    }

    if (isset($_GET['category']) && $_GET['category'] != 'all') {
        $q .= ' AND category = :category';
    }

    if (isset($_GET['trier']) && $_GET['trier'] != 'all') {
        if ($_GET['trier'] == 'lowest_price') {
            $q .= ' ORDER BY price ASC';
        } else if ($_GET['trier'] == 'highest_price') {
            $q .= ' ORDER BY price DESC';
        }
    }

    $req = $bdd->prepare($q);

    if (isset($_GET['system']) && $_GET['system'] != 'all') {
        $req->bindValue(':system', $_GET['system']);
    }

    if (isset($_GET['platform']) && $_GET['platform'] != 'all') {
        $req->bindValue(':platform', $_GET['platform']);
    }

    if (isset($_GET['category']) && $_GET['category'] != 'all') {
        $req->bindValue(':category', $_GET['category']);
    }

    $req->execute();
    $games = $req->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($games as $index => $game ) {
        echo '<div class="col">
        <a class="text-decoration-none" href="./product.php?g=' . $game['id'] . '">
            <div class="card h-80">
                <img src="uploads/' . $game['picture'] . '" class="card-img-top" alt="Image de ' . $game['name'] . '">
                <div class="card-body">
                    <h2 class="card-title">' . $game['name'] . '</h2>
                    <div class="d-flex justify-content-between">
                        <p class="card-text"><span class="badge bg-secondary badgeCard">' . $game['category'] . ' </span></p>
                        <p class="card-text">' . $game['price'] . '€</p>
                    </div>
                </div>
            </div>
        </a>
    </div>';
    }
    ?>
</div>
