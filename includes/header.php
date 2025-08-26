<!DOCTYPE html>
<html>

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
  <!--Lien script js-->
  <script type="text/javascript" src="assets/js/searchUsers.js"></script>
  <script type="text/javascript" src="assets/js/payement.js"></script>
  <script type="text/javascript" src="assets/js/script.js"></script>
  <script type="text/javascript" src="assets/js/addGameForm.js"></script>
  <script type="text/javascript" src="assets/js/profile.js"></script>
  <script type="text/javascript" src="assets/js/darkmode.js"></script>
  <script type="text/javascript" src="assets/js/message.js"></script>
  <?php if (basename($_SERVER['SCRIPT_NAME']) === 'panner.php'){ ?>
    <link rel="stylesheet" href="assets/css/panner.css">
    <?php } ?>
  <?php if (basename($_SERVER['SCRIPT_NAME']) === 'newsletterManagement.php'){ ?>
    <script type="text/javascript" src="assets/js/newsletterManagement.js"></script>
    <?php }else if (basename($_SERVER['SCRIPT_NAME']) === 'InactivityMailDash.php'){ ?>
    <script type="text/javascript" src="assets/js/InactivityMailDash.js"></script>
    <?php }else if(basename($_SERVER['SCRIPT_NAME']) === 'events.php'){ ?>
      <script type="text/javascript" src="assets/js/event.js"></script>
    <?php } ?>
    <?php if(basename($_SERVER['SCRIPT_NAME']) === 'eventPage.php' || basename($_SERVER['SCRIPT_NAME']) === 'myEvent.php'){ ?>
      <script type="text/javascript" src="assets/js/eventPage.js"></script>
    <?php }else if(basename($_SERVER['SCRIPT_NAME']) === 'profile.php'){ ?>
      <script type="text/javascript" src="assets/js/avatar.js"></script>
    <?php } ?>
    <script type="text/javascript" src="assets/js/ConversationSearch.js"></script>
  <title>Game Over</title>
</head>

<body>
  <header>
    <nav class="navbar navbar-expand-lg navbarColor" id="nav">
      <div class="container-fluid">
        <button class="navbar-toggler navbar-dark border border-0" type="button" data-bs-toggle="collapse" data-bs-target=".navbarNavDropdown " aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <a href="index.php"><img src="assets/img/GAME OVER.gif" alt="logo game over" class="navbar-brand logo"></a>
        <div class="col">
          <div class="collapse navbar-collapse justify-content-center navbarNavDropdown">
            <ul class="navbar-nav mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link secondaryM" href="events.php">Évenements</a>
              </li>
              <li class="nav-item">
                <a class="nav-link secondaryM" href="support.php">Support</a>
              </li>
              <li class="nav-item">
                <a class="nav-link secondaryM" href="searchUserMessage.php">Messagerie</a>
              </li>
            </ul>
          </div>
          <div class="collapse navbar-collapse justify-content-center navbarNavDropdown">
  
          </div>
        </div>
        <i class="bi bi-moon text-white me-3" id="toggleDark" style="font-size: 1.6rem;"></i>
        <a href="panner.php"><i class="bi bi-cart2 text-white me-3 panner" style="font-size: 1.7rem;"></i></a>
        <div class="dropDownAccount">
        <a href="" class="iconDropdownMenu"><i class="bi bi-person text-white me-3 account" style="font-size: 1.7rem;"></i></a>
        <ul class="dropdownMenu dropdown-menu-end">
          <?php
          if (isset($_SESSION['roles'])) {
            if ($_SESSION['roles'] != 1) {
              echo  '<li><a class="dropdown-item" href="profile.php">Mon compte</a></li>';
              echo  '<li><a class="dropdown-item" href="logout.php">Deconnexion</a></li>';
            } else {
              echo  '<li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>';
              echo  '<li><a class="dropdown-item" href="profile.php">Mon compte</a></li>';
              echo  '<li><a class="dropdown-item" href="logout.php">Deconnexion</a></li>';
            }
          } else {
            echo '<li><a class="dropdown-item" href="login.php">Connexion</a></li>';
            echo '<li><a class="dropdown-item" href="register.php">Inscription</a></li>';
          }
          ?>
        </ul>
        </div>
      </div>
    </nav>
  </header>