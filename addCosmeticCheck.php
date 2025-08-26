<?php
$avatarType = $_POST["avatarType"];
$targetDir = "assets/imgAvatar/" . $avatarType . "/";
$targetFile = $targetDir . basename($_FILES["img"]["name"]);
$imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

if($_FILES['img']['error'] != 4) {

    if(!isset($_FILES['img'])){
        header('location: addCosmetic.php');
        exit;
    }

    if($imageFileType != 'png'){
        header('location: addCosmetic.php');
        exit;
    }

    $maxSize = 2 * 1024 * 1024;
    if($_FILES['img']['size'] > $maxSize){
        header('location: addCosmetic.php');
        exit;
    }

    $from = $_FILES['img']['tmp_name'];
    $filename = 'image-' . uniqid() . '.' . $imageFileType;
    $destination = $targetDir . $filename;

    $move = move_uploaded_file($from, $destination);

    if(!$move){
        header('location: addCosmetic.php');
        exit;
    }

    header('location: addCosmetic.php?gooood');
    exit;


}else{
    header('location: gameManagement.php');
    exit;  
}
?>
