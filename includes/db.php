<?php

// Fonction pour charger les variables d'environnement
function loadEnv($path) {
    if (!file_exists($path)) {
        die('Fichier .env introuvable');
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $env = [];
    
    foreach ($lines as $line) {
        if (strpos($line, '#') === 0) continue; // Ignorer les commentaires
        
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $env[trim($key)] = trim($value);
        }
    }
    
    return $env;
}

// Charger les variables d'environnement
$env = loadEnv(__DIR__ . '/../.env');

try{
    $bdd = new PDO(
        'mysql:host=' . $env['DB_HOST'] . ';dbname=' . $env['DB_NAME'], 
        $env['DB_USER'], 
        $env['DB_PASS']
    );
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (Exception $e){
    die('Erreur de connexion à la base de données');
}

return [
    'pdo' => $bdd,
    'bdd' => $bdd,
    'env' => $env
];
?>