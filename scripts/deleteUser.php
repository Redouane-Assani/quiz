<?php

// TACHE 5D : ne charger la page que si l'utilisateur est ADMIN



// ---------------Tache 3K : Script supprimant un utilisateur

if (isset($_GET["user"])) {
    $userToDelete = $_GET["user"];

    $file = '/var/www/html/quiz214/login_data/logins.csv';

    if (file_exists($file)) {
        $lines = file($file, FILE_IGNORE_NEW_LINES);
    }

    $newLines = [];

    foreach ($lines as $line) {
        $lineData = str_getcsv($line, ";");

        if ($lineData[0] !== $userToDelete) {
            $newLines[] = $line;
        }
    }

    var_dump($newLines);

    if (count($newLines) < count($lines)) {
        file_put_contents($file, implode(PHP_EOL, $newLines) . PHP_EOL);
    }
}

header("Location: ../admin.php");

#Ce script doit supprimer une la ligne correspondant à l'utilisateur dont le nom est obtenu par  $_GET["user"] 
# Le fichier contenant les utilisateurs est ../login_data/logins.csv

#Pour effectuer ce genre de tâches, la méthode la plus simple et de stocker dans une variable les lignes à conserver,
# puis de recréer le fichier avec ces lignes.

# En fin d'exécution, le script renverra sur la page admin.php
