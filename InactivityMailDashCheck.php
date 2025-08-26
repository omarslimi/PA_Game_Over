<?php 
include('includes/db.php');

$q = 'SELECT * FROM `inactivity mail`';
$req = $bdd->prepare($q);
$req->execute();
$result = $req->fetch(PDO::FETCH_ASSOC);

$title = trim($_POST['title']);
$content = trim($_POST['content']);

if(!isset($title) || empty($title) || !isset($content) || empty($content)){
    header('location: inactivityMailDash.php');
    exit;
}

if(empty($result)){

    $q = 'INSERT INTO `inactivity mail` (title, creationDate, content) VALUES (:title,NOW(), :content)';
    $req = $bdd->prepare($q);
    $results = $req->execute([
        'title' => htmlspecialchars($title),
        'content' => htmlspecialchars($content), 
    ]);
    
    header('location: inactivityMailDash.php');
    exit;

}else{

$q = 'UPDATE `inactivity mail` SET title = :title, creationDate = NOW(), content = :content  WHERE id = :id';
$req = $bdd->prepare($q);
$results = $req->execute([
    'id' => $result['id'],
    'title' => $_POST['title'],
    'content' => $_POST['content'],
]);

header('location: inactivityMailDash.php');
exit;

}

if(isset($_POST['secondes'])){

    if(!empty($_POST['secondes'])){
        header('location: inactivityMailDash.php');
        exit;
    }

}



?>