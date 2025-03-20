<?php

// TACHE 5D : ne charger la page que si l'utilisateur est ADMIN




// ------------------------6H-----------------------------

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
