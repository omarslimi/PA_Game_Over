<?php
session_start();

// Vérifier si le formulaire a été soumis
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    // Vérifier si l'image est une image valide (JPEG, PNG)
    $validImageTypes = array(IMAGETYPE_JPEG, IMAGETYPE_PNG);
    $detectedImageType = exif_imagetype($_FILES['image']['tmp_name']);
    if (!in_array($detectedImageType, $validImageTypes)) {
        header('location: addCaptcha.php?error=Invalid image type');
        exit;
    }

    // Créer un répertoire pour stocker les images captcha si nécessaire
    $captchaDir = 'assets/imgCaptcha/';
    if (!file_exists($captchaDir)) {
        mkdir($captchaDir, 0777, true);
    }

    // Générer un nom de dossier basé sur le nom original de l'image
    $imageName = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
    $imageDir = $captchaDir . $imageName;
    
    // Créer un sous-répertoire pour cette image spécifique
    if (!file_exists($imageDir)) {
        mkdir($imageDir, 0777, true);
    }

    // Déplacer l'image téléchargée vers le sous-répertoire de l'image
    $imagePath = $imageDir . '/' . $_FILES['image']['name'];
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
        header('location: addCaptcha.php?error=Failed to move uploaded image');
        exit;
    }

    // Diviser l'image en 4 parties
    $originalImage = imagecreatefromstring(file_get_contents($imagePath));
    $imageWidth = imagesx($originalImage);
    $imageHeight = imagesy($originalImage);
    $tileWidth = $imageWidth / 2;
    $tileHeight = $imageHeight / 2;

    // Créer et enregistrer les 4 parties de l'image
    $tileNames = [];
    for ($y = 0; $y < 2; $y++) {
        for ($x = 0; $x < 2; $x++) {
            $tileImage = imagecrop($originalImage, array(
                'x' => $x * $tileWidth,
                'y' => $y * $tileHeight,
                'width' => $tileWidth,
                'height' => $tileHeight
            ));
    
            // Modifier ici pour utiliser le nom du répertoire et le compteur comme nom du fichier
            $tileName = ($y * 2 + $x + 1) . '.jpg';
            $tilePath = $imageDir . '/' . $tileName;
    
            imagejpeg($tileImage, $tilePath);
    
            imagedestroy($tileImage);
            
            $tileNames[] = $tileName;  // Ajoutez le chemin de l'image au tableau
        }
    }

    imagedestroy($originalImage);

    $captchaInfo = [
        'dir' => $imageDir,
        'tiles' => $tileNames
    ];
    
      // Récupérer les informations captcha à partir du fichier s'ils existent déjà
    $captchaFile = 'captchaInfos.json';
    $captchaInfos = file_exists($captchaFile) ? json_decode(file_get_contents($captchaFile), true) : [];
    
    // Ajouter les nouvelles informations de captcha au tableau
    $captchaInfos[] = $captchaInfo;
    
    // Enregistrer les informations de captcha dans le fichier
    file_put_contents($captchaFile, json_encode($captchaInfos, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

    // var_dump($_SESSION['captchaInfos']);
    header('location: addCaptcha.php?success');
    exit;
}
?>
