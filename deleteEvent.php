<?php

    $dbData = include('includes/db.php');
    $env = $dbData['env'];

    $eventId = $_GET['id'];

    $q = 'SELECT u.*
    FROM users u
    JOIN event_user eu ON u.id = eu.user_id
    WHERE eu.event_id = :id';
    $req = $bdd->prepare($q);
    $req->execute(['id' => $eventId]);
    $users = $req->fetchAll(PDO::FETCH_ASSOC);

    $q = 'DELETE FROM event_user WHERE event_id = :id';
    $req = $bdd->prepare($q);
    $req->execute(['id' => $eventId]);
        
    $q = 'DELETE FROM events WHERE id = :id';
    $req = $bdd->prepare($q);
    $req->execute(['id' => $eventId]);


    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';
    
    $mail = new PHPMailer(true);
    
    try{
        $mail->IsSMTP();
        $mail->Host = 'smtp.office365.com';
        $mail->SMTPAuth = true;
        $mail->Username   = 'gameoverpa@outlook.fr';
        $mail->Password   = $env['SMTP_PASS'];
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
    
        $mail->CharSet = 'UTF-8'; 
    
        foreach ($users as $user) {
            $mail->addAddress($user['email']);
        }
    
        $mail->setFrom('gameoverpa@outlook.fr','GAME OVER événement supprimé');
    
        $token = uniqid();
    
        $mail->isHTML(true);
        $mail->Subject = 'Un événement à été supprimé';
        $mail->Body = 'Un événement que vous avez rejoins à été supprimé pour en savoir plus rendez vous sur ' . 'http://game-over-game.fr/Projet_annuel_game_over/index.php';
    
        $mail->send();
    
    
    }catch(Exception $e){
        echo 'message non envoyé. Erreur: ' . $mail->ErrorInfo;
    }


    
    if(isset($_GET['myEvent'])){
        header('location: myEvent.php');
        exit;
    }
    header('location: eventPage.php');
    exit;

?>