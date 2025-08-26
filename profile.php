<?php
session_start();
include('logs.php');
writeLogLineVisit($_SESSION['email'], 'Mon compte');
if (!isset($_SESSION['email'])) {
  header('location: index.php');
  exit;
}
include('includes/header.php');
?>

<main>
  <?php
  include('includes/db.php');
  if(isset($_GET['id']) && !empty($_GET['id']) ){
    $q = 'SELECT * FROM users WHERE id = :id';
    // Préparation de la requête
    $statement = $bdd->prepare($q);
    $statement->execute(['id' => $_GET['id']]);
    // Execution de la requête
    $user = $statement->fetch(PDO::FETCH_ASSOC);
    $date = date('d-m');
    if($_SESSION['roles'] != 1){
      header('location: index.php?message=Vous ne pouvez pas faire ça');
      exit;
    }
  ?>

  <div class="container-fluid">
    <div class="row">
      <?php include('includes/asideProfile.php'); ?>
      <div class="col-11 col-lg-8">
        <section>
          <div class="row accountStart d-flex justify-content-center max-width: 100% mt-3 me-0">
            <img class="imgProfil text-center max-width: 100%" src="assets/img/foot.webp" alt="foot">
            <p class="text-center max-width: 100%"><?= $user['pseudo'] ?></p>
            <p class="text-center text-muted max-width: 100%">Membre depuis le <?= date('d/m/Y', strtotime($user['creationDate'])); ?><br></p>
          </div>
        </section>

        <div class="personalInfo pb-4">
          <div class="card" style="width: 45rem; height: auto;">
            <div class="card-header personalInfoTitle">
              Informations Personnelles
            </div>
              <form action="profileInfosCheck.php" method="POST">
                <?php $_SESSION['email'] ?>
              <ul class="list-group list-group-flush">
                <input type="text" name="session" value="<?= $_SESSION['email'] ?>" hidden>
                <label for="pseudo" class="my-2">Pseudo</label>
                <input type="text" class="inputInfos" name="pseudo" value="<?= $user['pseudo'] ?>" disabled>
                <label for="email" class="my-2">Email</label>
                <input type="text" name="email" class="inputInfos" value="<?= $user['email'] ?>" disabled>
                <div class="d-flex justify-content-center my-3">
                  </ul>
              </form>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php }else{
  $q = 'SELECT * FROM users WHERE email = :email';
  // Préparation de la requête
  $statement = $bdd->prepare($q);
  $statement->execute(['email' => $_SESSION['email']]);
  // Execution de la requête
  $user = $statement->fetch(PDO::FETCH_ASSOC);
  $date = date('d-m');
?>
<div class="container-fluid">
    <div class="row">
      <?php include('includes/asideProfile.php'); ?>
      <div class="col-11 col-lg-8">
        <section>
        <div class="row accountStart d-flex justify-content-center max-width: 100% mt-3 me-0">
  <h1>Création d'avatar <button id="modifyAvatar">Modifier</button></h1>

<?php
$q = 'SELECT id FROM users WHERE email = ?';
$req = $bdd->prepare($q);
$req->execute([$_SESSION['email']]);
$id = $req->fetch();


$q = 'SELECT * FROM user_avatar WHERE user_id = ?';
$req = $bdd->prepare($q);
$req->execute([$id['id']]);
$userAvatar = $req->fetch();
if(!empty($userAvatar)){
  ?>
  <div class="avatar-container">
    <div class="avatar-frame border">
      <img src="<?= $userAvatar['face'] ?>" class="avatar-element" id="face">
      <img src="<?= $userAvatar['eyes'] ?>" class="avatar-element" id="eyes">
      <img src="<?= $userAvatar['hair'] ?>" class="avatar-element" id="hair">
      <img src="<?= $userAvatar['beard'] ?>" class="avatar-element" id="beard">
      <img src="<?= $userAvatar['mouth'] ?>" class="avatar-element" id="mouth">
    </div>
  </div>
  <?php }else{ ?>
    <div class="avatar-container">
    <div class="avatar-frame border">
      <img src="assets/img/utilisateur.png" class="avatar-element" id="face">
      <img src="assets/img/utilisateur.png" class="avatar-element" id="eyes">
      <img src="assets/img/utilisateur.png" class="avatar-element" id="hair">
      <img src="assets/img/utilisateur.png" class="avatar-element" id="beard">
      <img src="assets/img/utilisateur.png" class="avatar-element" id="mouth">
    </div>
  </div>
  <?php } ?>
  
<?php

$avatarParts = [
  'face' => 'Visage',
  'eyes' => 'Yeux',
  'hair' => 'Cheveux',
  'beard' => 'Barbe',
  'mouth' => 'Bouche'
];

foreach ($avatarParts as $part => $partName) {
  echo "<div class=\"option-section inactive category-$part\">";
  echo "<h3>" . ucfirst($partName) . "</h3>"; 
  echo "<div class=\"options\">";

  $dir = 'assets/imgAvatar/' . $part;

  if ($handle = opendir($dir)) {
    while (false !== ($file = readdir($handle))) { 
      if(preg_match("/.png$/", $file)) { 
        $fileName = pathinfo($file, PATHINFO_FILENAME);
        echo '<div class="option">';
        echo '<img src="'.$dir.'/'.$file.'" alt="'.ucfirst($partName).' '.$fileName.'" class="option-element" data-part="'.$part.'" onclick="selectAvatarPart(\''.$part.'\', this.src)">';
        echo '</div>';
      }
    }
    closedir($handle); 
  }

  echo "</div>";
  echo "</div>";
}

?>

<form action="saveAvatar.php" method="POST" id="avatarForm">
  <input type="hidden" name="sessionEmail" value="<?= $_SESSION['email'] ?>">
  <input type="hidden" id="faceInput" name="face" value="<?= $userAvatar['face'] ? $userAvatar['face'] : '' ?>">
<input type="hidden" id="eyesInput" name="eyes" value="<?= $userAvatar['eyes'] ? $userAvatar['eyes'] : '' ?>">
<input type="hidden" id="hairInput" name="hair" value="<?= $userAvatar['hair'] ? $userAvatar['hair'] : '' ?>">
<input type="hidden" id="beardInput" name="beard" value="<?= $userAvatar['beard'] ? $userAvatar['beard'] : '' ?>">
<input type="hidden" id="mouthInput" name="mouth" value="<?= $userAvatar['mouth'] ? $userAvatar['mouth'] : '' ?>">
</form>

<button id="downloadBtn" onclick="document.getElementById('avatarForm').submit()">Sauvegarder</button>
            <p class="text-center max-width: 100%"><?= $user['pseudo'] ?></p>
            <p class="text-center text-muted max-width: 100%">Membre depuis le <?= date('d/m/Y', strtotime($user['creationDate'])); ?><br></p>
          </div>
        </section>

        <div class="personalInfo pb-4">
          <div class="card" style="width: 45rem; height: auto;">
            <div class="card-header personalInfoTitle">
              Informations Personnelles
            </div>
              <form action="profileInfosCheck.php" method="POST">
                <?php $_SESSION['email'] ?>
              <ul class="list-group list-group-flush">
                <input type="text" name="session" value="<?= $_SESSION['email'] ?>" hidden>
                <label for="pseudo" class="my-2">Pseudo</label>
                <input type="text" class="inputInfos" name="pseudo" value="<?= $user['pseudo'] ?>" disabled>
                <label for="email" class="my-2">Email</label>
                <input type="text" name="email" class="inputInfos" value="<?= $user['email'] ?>" disabled>
                <div class="d-flex justify-content-center my-3">
                  <button id="modifyInfos" class="btn btn-warning w-25 me-3">Modifier</button>
                  <input type="submit" value="Valider" class="loginButton w-25 p-2 rounded-1 border fw-bold">
                  </ul>
              </form>
          </div>
        </div>
      <div class="personalInfo pb-4">
        <div class="card" style="width: 45rem; height: auto;">
          <div class="card-header personalInfoTitle">
            Changer mon mot de passe
          </div>
          <form action="profilePasswordCheck.php" method="POST">
            <ul class="list-group list-group-flush">
              <input type="text" name="session" value="<?= $_SESSION['email'] ?>" hidden>
              <label for="currentPassword" class="my-2">Mot de passe actuel</label>
              <input type="password" name="currentPassword" value="">
              <label for="newPassword" class="my-2">Nouveau mot de passe</label>
              <input type="password" name="newPassword" value="">
              <label for="confirmNewPassword" class="my-2">Confirmer le mot de passe</label>
              <input type="password" name="confirmNewPassword" value="">
              <div class="d-flex justify-content-center my-3">
                <input type="submit" value="Valider" class="loginButton w-25 p-2 rounded-1 border fw-bold">
            </ul>
          </form>
        </div>
      </div>
      </div>
    </div>
  </div>
  <?php } ?>
  </main>

<?php include('includes/footer.php'); ?>