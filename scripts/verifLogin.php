<?php


/**
 * ------------------TACHE 5A : utilisation des sessions pour l'authentification----------------------------
 */


// 5A : Demander à utiliser les sessions
session_start();
// 5A : Vérifier dans cette boucle si l'utilisateur est admin




//------------------------6E--------------------------


$login = ""; #Contiendra le login si l'identification est bonne
$isValidId = false; #Booléen pour savoir si l'identification est bonne
$isAdmin;
$ids = fopen("../login_data/logins.csv", "r"); #Ouverture du fichier contenant les logins, en mode lecture


while( ($line = fgetcsv($ids, null, ";") ) != false) { #Chaque ligne du fichier est parcourue, donnant la variable $line qui est un tableau
                                                        # $line[0] : champ à gauche du premier séparateur ; $line[1] : champ suivant...
    if ($_POST["login"] == $line[0] & $_POST["mdp"] == $line[1]){
        $login = $_POST["login"];
        $isValidId = true;
        $isAdmin = ($line[2] == "admin");
    }
}
fclose($ids);

if ($isValidId == true) {
    #Si l'identification est bonne, initialisation des valeurs stockées dans $_SESSION
    $_SESSION = [
        "authenticated" => $isAdmin ? "admin" : "user",
        "pseudo" => $login,
        "quizStarted" => "false",
        "questionNumber" => 0,
        "questionWasAnswered" => "false",
        "questionType" => "",
        "question" => "",
        "expectedAnswer" => "",
        "score" => 0,
        "totalQuestions" => 5
    ];

    header("Location: ../quiz.php");
} else {
    header("Location: ../index.php");
}