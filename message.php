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
				<?php

				include('includes/db.php');

				$id_user2 = $_GET['id'];

				$q = 'SELECT * FROM message WHERE (user_id1 = :id AND user_id2 = :id2 OR user_id2 = :id AND user_id1 = :id2) ORDER BY timestamp ASC';
				$req = $bdd->prepare($q);
				$req->execute(['id' => $_SESSION['id'], 'id2' => $id_user2]);

				$messages = $req->fetchAll(PDO::FETCH_ASSOC);


				$q_pseudo = 'SELECT pseudo FROM users WHERE id = :id';
				$req_pseudo = $bdd->prepare($q_pseudo);
				$req_pseudo->execute(['id' => $id_user2]);

				$result_pseudo = $req_pseudo->fetch(PDO::FETCH_ASSOC);
				$pseudo = $result_pseudo['pseudo'];
				?>
				<div class="card cardStart my-5">
					<div class="card-header msg_head">
						<div class="d-flex bd-highlight">
							<div class="user_info">
								<h1><?= $pseudo ?></h1>
							</div>
						</div>
					</div>
					<div class="card-body msg_card_body">
						<?php
						foreach ($messages as $message) {
							$date = new DateTime($message['timestamp']);
$formattedDate = $date->format('d-m H:i');
							if ($message['user_id1'] == $_SESSION['id']) {
								echo '
            <div class="d-flex justify-content-end mb-4">
                <div class="msg_container_send">
                    <p class="textmsg">' . $message['content'] . '</p>
                    <span class="msg_time">' . $formattedDate . '</span>
                </div>
            </div>';
							} else if ($message['user_id2'] == $_SESSION['id']) {
								echo '
            <div class="d-flex justify-content-start mb-4">
                <div class="msg_container_receive">
                    <p class="textmsg">' . $message['content'] . '</p>
                    <span class="msg_time">' . $formattedDate . '</span>
                </div>
            </div>';
							}
						}
						?>
					</div>
					<div class="card-footer">
						<div class="input-group">
							<div class="input-group-append">
								<span class="input-group-text attach_btn"><i class="bi bi-paperclip"></i></span>
							</div>
							<form action="messageCheck.php" method="POST">
								<input type="hidden" name="id_user2" value="<?= $id_user2 ?>">
								<input type="text" name="message" class="form-control type_msg" placeholder="Écris ton message...">
								<div class="input-group-append">
									<button type="submit" class="input-group-text send_btn">Envoyer</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>



<?php include('includes/footer.php'); ?>