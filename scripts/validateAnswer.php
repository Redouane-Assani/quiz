<?php
// TACHE 5C : ne charger la page que si l'utilisateur est ADMIN ou USER

# TACHE 2H : Compléter le script de vérification de la réponse de l'utilisateur

# On arrive sur ce script depuis un formulaire comportant deux champs : "login" et "answer"
require('../libraries/quizFunctions.php');



    /**
     * ------------------TACHE 5P : Modifier le script pour :----------------------------
     * - SI l'utilisateur a répondu à la question :
     *      Vérifier si la réponse fournie est la bonne en utilisant les paramètres de session
     *          Si elle est bonne, incrémenter le score dans les paramètres de session
     * - Ne plus utiliser le champ "login" du formulaire qui a été supprimé
     */

     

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