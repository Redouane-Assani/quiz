<?php

# TACHE 2H : Compléter le script de vérification de la réponse de l'utilisateur

# On arrive sur ce script depuis un formulaire comportant deux champs : "login" et "answer"
require('../libraries/quizFunctions.php');

$login = $_GET['login'];
$file = "../temp/quiz_$login.csv";
$saveFileContent = getSaveFileContent($file);
#Regarder la définition de la fonction pour savoir ce que contient $saveFileContent
$userAnswer = $_GET["answer"];
$question = $saveFileContent[0];
$trueAnswer = $saveFileContent[1];
$score = $saveFileContent[2];
$valid = ($trueAnswer == $userAnswer);

if ($valid) {
    $score++;
    $data = "$question;$trueAnswer;$score";
    $quizFile = fopen($file, "w");
    fwrite($quizFile, $data);
    fclose($quizFile);
}

#Renvoie sur la page du quiz une fois la vérification effectuée
header("Location: ../quiz.php");


# NOTE : pour les tests, taper les valeurs des champs $_GET dans l'URL de la page !