<?php

function writeLogLineLogin($success,$email){

    //ouverture du flux (fopen)
    $log = fopen('log.txt','a+');
    //Construction de la ligne à ajouter ($ligne)
    $line = date('d/m/Y - H:i:s') . ' - Tentative de connexion ' . ($success == true ? 'réussi' : 'échouée') . ' de : ' . $email . "\n";
    // Ajout de la ligne au flux ouvert (fputs)
    fputs($log, $line);
    // fermeture du flux (fclose)
    fclose($log);

}

function writeLogLineVisit($email,$page){

    //ouverture du flux (fopen)
    $log2 = fopen('log.txt','a+');
    //Construction de la ligne à ajouter ($ligne)
    $line2 = date('d/m/Y - H:i:s') . ' - Visite de ' . $email . ' sur la page : ' . $page . "\n";
    // Ajout de la ligne au flux ouvert (fputs)
    fputs($log2, $line2);
    // fermeture du flux (fclose)
    fclose($log2);

}

?>