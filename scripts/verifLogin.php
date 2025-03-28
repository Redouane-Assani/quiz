<?php



/**
 * ------------------TACHE 5A : utilisation des sessions pour l'authentification----------------------------
 */


// 5A : Demander à utiliser les sessions
session_start();
// 5A : Vérifier dans cette boucle si l'utilisateur est admin
 
require('../libraries/databaseFunctions.php');


//------------------------6E--------------------------

$login = $_POST['login'];
$role = verifyCredentials($login, $_POST["mdp"]);
$isValidId = $role !== false; #Booléen pour savoir si l'identification est bonne

if ($isValidId == true) {
    $isAdmin = $role === "admin";

    #Si l'identification est bonne, initialisation des valeurs stockées dans $_SESSION
    $_SESSION = [
        "authenticated" => $role,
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