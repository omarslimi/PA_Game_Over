<?php 
    session_start();
    
    if (!isset($_SESSION['email'])) {
        header('Location: login.php');
        exit();
    }
    
    include('includes/header.php');
    include('logs.php');
    writeLogLineVisit($_SESSION['email'], ' Support');
?>
<body>
  <div class="container d-flex justify-content-center align-items-center">
    <div class="row">
        <form action="supportCheck.php" method="POST">
      <div class="col">
        <div class="text-center">
          <h1 class="pt-5">Contact</h1>
        </div>
        <div class="pt-4">
              <div class="mb-3">
                <input type="hidden" name="sessionEmail" value="<?= $_SESSION['email'] ?>">
                <input name="object" class="form-control form-control input-grey" type="text" placeholder="Objet">
              </div>
              <div class="mb-3">
                <textarea name="description" class="form-control form-control input-grey" style="height: 200px;" placeholder="Description"></textarea>
              </div>
          <div class="mb-5 text-center">
            <input type="submit" class="btn btn-light" value="Envoyer">
          </div>
        </div>
      </div>
      </form>
    </div>
  </div>
  <?php include('includes/footer.php'); ?>