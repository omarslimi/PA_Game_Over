<?php

if(!isset($_POST['name']) && empty($_POST['name'])){
    header('location: gameManagement.php');
    exit;
}

$priceRegex = '/^(?!0+(\.00?)?$)([1-9][0-9]*|0)(\.[0-9]{2})?$/';

if(!isset($_POST['price']) || empty($_POST['price']) || !preg_match($priceRegex, $_POST['price'])){
    header('location: gameManagement.php');
    exit;
}

$regexDate = '/^\d{4}-\d{2}-\d{2}$/';

if(!isset($_POST['releaseDate']) || empty($_POST['releaseDate']) || !preg_match($regexDate, $_POST['releaseDate'])){
    header('location: gameManagement.php');
    exit;
}

if(!isset($_POST['developer']) || empty($_POST['developer']) ){
    header('location: gameManagement.php');
    exit;
}

if(!isset($_POST['editor']) || empty($_POST['editor']) ){
    header('location: gameManagement.php');
    exit;
}

if(!isset($_POST['stock']) || $_POST['stock'] === '' || !in_array($_POST['stock'], ['1', '2'])){
    header('location: gameManagement.php');
    exit;
}


if(!isset($_POST['description']) || empty($_POST['description']) ){
    header('location: gameManagement.php');
    exit;
}

if(!isset($_POST['system']) || $_POST['system'] === '' || !in_array($_POST['system'], ['1','2','3','4'])){
    header('location: gameManagement.php');
    exit;
}
if(isset($_POST['platform'])){
    if($_POST['platform'] === '' || !in_array($_POST['platform'], ['1','2','3','4'])){
        header('location: gameManagement.php');
        exit;
    }
}

if(!isset($_POST['category']) || $_POST['category'] === '' || !in_array($_POST['category'], ['1','2','3','4','5'])){
    header('location: gameManagement.php');
    exit;
}

$images = ['mainPicture', 'bigPictureVisuals', 'firstPictureVisuals', 'secondPictureVisuals', 'thirdPictureVisuals', 'fourthPictureVisuals'];
foreach($images as $image){
if($_FILES[$image]['error'] != 4){

    if(!isset($_FILES[$image])){
        header('location: gameManagement.php');
        exit;
    }
    
    $acceptable = [
        'image/jpeg',
        'image/png',
        'image/jpg'
    ];
    if(!in_array($_FILES[$image]['type'], $acceptable)){
        header('location: gameManagement.php');
        exit;
    }
$maxSize = 2* 1024 * 1024;
if($_FILES[$image]['size'] >  $maxSize ){
    header('location: gameManagement.php');
    exit;
}

if(!file_exists('uploads')){
    mkdir('uploads');
}
$from = $_FILES[$image]['tmp_name'];
$array = explode('.', $_FILES[$image]['name']);
$ext = end($array);
$filename = 'image-' . uniqid() . '.' . $ext;
$destination = 'uploads/' . $filename;

$move = move_uploaded_file($from, $destination);

if(!$move){
    header('location: gameManagement.php');
    exit;
}

$filenames[] = $filename;

}else{
    header('location: gameManagement.php');
    exit;  
}
}


include('includes/db.php');

$q = 'INSERT INTO games (name,price,release_date,developer,editor,stock,description,`system`,platform,category,picture,picture2,picture3,picture4,picture5,picture6) VALUES (:name,:price,:release_date,:developer,:editor,:stock,:description,:system,:platform,:category,:picture,:picture2,:picture3,:picture4,:picture5,:picture6)';
// Préparation de la requête
$req = $bdd->prepare($q);
// Execution de la requête
if ($_POST['system'] == '1') {
    $systemValue = 'PC';
} elseif ($_POST['system'] == '2') {
    $systemValue = 'Playstation';
} elseif ($_POST['system'] == '3') {
    $systemValue = 'Xbox';
} elseif ($_POST['system'] == '4') {
    $systemValue = 'Nintendo';
}else{
    $systemValue = 'ERROR';
}
if(!isset($_POST['platform'])){
    $platformValue = '0';
}else{
    if ($_POST['platform'] == '1') {
        $platformValue = 'Steam';
    } else if ($_POST['platform'] == '2') {
        $platformValue = 'Origin';
    } else if ($_POST['platform'] == '3') {
        $platformValue = 'Epic Games';
    } else if ($_POST['platform'] == '4') {
        $platformValue = 'Autre';
    }else{
        $platformValue = 'ERROR';    
    }
}
if ($_POST['category'] == '1') {
    $categoryValue = 'Action';
} else if ($_POST['category'] == '2') {
    $categoryValue = 'Aventure';
} else if ($_POST['category'] == '3') {
    $categoryValue = 'Jeu solo';
} else if ($_POST['category'] == '4') {
    $categoryValue = 'Multijoueur';
} else if ($_POST['category'] == '5'){
    $categoryValue = 'Sport';
} else{
    $categoryValue = 'ERROR';
}

$req->execute([
    'name' => htmlspecialchars($_POST['name']),
    'price' => htmlspecialchars($_POST['price']),
    'release_date' => htmlspecialchars($_POST['releaseDate']),
    'developer' => htmlspecialchars($_POST['developer']),
    'editor' => htmlspecialchars($_POST['editor']),
    'stock' => $_POST['stock'] == 1 ? 'oui' : 'non',
    'description' => htmlspecialchars($_POST['description']),
    'system' => htmlspecialchars($systemValue),
    'platform' => htmlspecialchars($platformValue),
    'category' => htmlspecialchars($categoryValue),
    'picture' => isset($filenames[0]) ? $filenames[0] : '',
    'picture2' => isset($filenames[1]) ? $filenames[1] : '',
    'picture3' => isset($filenames[2]) ? $filenames[2] : '',
    'picture4' => isset($filenames[3]) ? $filenames[3] : '',
    'picture5' => isset($filenames[4]) ? $filenames[4] : '',
    'picture6' => isset($filenames[5]) ? $filenames[5] : '',

]);

header('location: gameManagement.php');
exit; 