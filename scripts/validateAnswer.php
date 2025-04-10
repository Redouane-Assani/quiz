<?php
session_start();
require('../libraries/quizFunctions.php');




$login = $_SESSION["pseudo"];
#Regarder la définition de la fonction pour savoir ce que contient $saveFileContent
$userAnswer = $_GET["answer"];
$question = $_SESSION["question"];
$trueAnswer = $_SESSION["expectedAnswer"];
$score = $_SESSION["score"];
$valid = ($trueAnswer == $userAnswer);

if ($valid) {
    $score++;
    $_SESSION['score'] = $score;
}
$_SESSION["questionWasAnswered"] = "true";
#Renvoie sur la page du quiz une fois la vérification effectuée
$answer = $_GET["answer"];
header("Location: ../quiz.php?answer=$answer");


# NOTE : pour les tests, taper les valeurs des champs $_GET dans l'URL de la page !