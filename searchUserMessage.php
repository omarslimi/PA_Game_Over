<?php
session_start();
if (!isset($_SESSION['email'])) {
	header('location: index.php');
	exit;
}
include('includes/header.php');
include('logs.php');
writeLogLineVisit($_SESSION['email'], 'Message');
?>


<main>
	<div class="container-fluid h-100">
		<div class="row justify-content-center h-100">
			<div class="col-md-8 col-xl-6 chat">
				<h2>Démarrer une nouvelle conversation</h2>
				<?php

				include('includes/db.php');

				$q = 'SELECT * FROM message WHERE (user_id1 = :id OR user_id2 = :id) ORDER BY timestamp ASC';
				$req = $bdd->prepare($q);
				$req->execute(['id' => $_SESSION['id']]);

				$messages = $req->fetchAll(PDO::FETCH_ASSOC);
				?>
				<input type="text" class="form-control" placeholder="pseudo" id="searchInputUserMessage">

				<div class="pb-5 overflow-y-scroll" style="height: 570px;margin-bottom : 2%;">
					<div class="table-responsive">
						<table class="table table-striped">
							<thead>
								<tr>
									<th scope="col">Pseudo</th>
									<th scope="col">Voir</th>
									<th scope="col">Message</th>
								</tr>
							</thead>
							<tbody id="userTableBodyMessage">
								<?php

								$query = 'SELECT * FROM users WHERE id != :id';
                                $stmt = $bdd->prepare($query);
								$stmt->execute(['id' => $_SESSION['id']]);
								?>
								<?php while ($results = $stmt->fetch()) { ?>
									<tr>
										<td><?= $results['pseudo']; ?></td>
										<td><a href="profile.php?id=<?= $results['id'] ?>"><i class="bi bi-eye iconDashboard text-success fs-4"></i></a></td>
										<td><a href="message.php?id=<?= $results['id'] ?>"><i class="bi bi-envelope iconDashboard text-success fs-4"></i></a></td>
									</tr>
								<?php } ?>
							</tbody>
						</table>
					</div>
				</div>
		</div>
	</div>
</main>



<?php include('includes/footer.php'); ?>