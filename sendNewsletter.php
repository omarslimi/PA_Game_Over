<?php 

$dbData = include('includes/db.php');
$env = $dbData['env'];
include('newsletterTheme/theme1.php');
include('newsletterTheme/theme2.php');
include('newsletterTheme/theme3.php');

$q = 'SELECT * FROM users WHERE newsletter = 1';
$req = $bdd->prepare($q);
$req->execute();
$results = $req->fetchAll();

$q = 'SELECT * FROM newsletter WHERE id = :id';
$req = $bdd->prepare($q);
$req->execute([
     'id' => $_POST['newsletter_id']
]);
$newsletter = $req->fetch();


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

foreach($results AS $resultUser){
    $mail = new PHPMailer(true);

    try {
        $mail->IsSMTP();
        $mail->Host = 'smtp.office365.com';
        $mail->SMTPAuth = true;
        $mail->Username   = 'gameoverpa@outlook.fr';
        $mail->Password   = $env['SMTP_PASS'];
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
    
        $mail->CharSet = 'UTF-8'; 
        $mail->addAddress($resultUser['email']);
        $mail->setFrom('gameoverpa@outlook.fr','Newsletter GAME OVER');
     
        $mail->isHTML(true);
        $mail->Subject = $newsletter['title'];
        
        switch ($_POST['theme']) {
            case 1:
                $body = generateTheme1Html($newsletter['title'], $newsletter['content']);
                break;
            case 2:
                $body = generateTheme2Html($newsletter['title'], $newsletter['content']);
                break;
            case 3:
                $body = generateTheme3Html($newsletter['title'], $newsletter['content']);
                break;
            default:
                throw new Exception("Thème non valide: ".$newsletter['theme']);
        }
        
        $mail->Body = $body;
        $mail->send();
        
    } catch(Exception $e){
        echo 'Exception attrapée: ',  $e->getMessage(), "\n";
        echo 'Message non envoyé. Erreur: ' . $mail->ErrorInfo;
    }
}

header('location: newsletterManagement.php');
exit; 
