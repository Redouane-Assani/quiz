<?php

# TACHE 2H : Compléter le script de vérification de la réponse de l'utilisateur



# On arrive sur ce script depuis un formulaire comportant deux champs : "login" et "answer"
require('../libraries/quizFunctions.php');

$login = $_GET['login'];
$saveFileContent = getSaveFileContent("../temp/quiz_$login.csv");
#Regarder la définition de la fonction pour savoir ce que contient $saveFileContent

# A COMPLETER : extraire la réponse attendue du fichier de sauvegarde


# A COMPLETER : vérifier si la réponse fournie par l'utilisateur depuis le formulaire est bien la réponse attendue

# A COMPLETER : si la réponse est bien celle attendue, incrémenter le score de 1 (bonne réponse !) puis sauvegarder le nouveau score dans le fichier de sauvegarde
# (Il faut réécrire toute la ligne...)


#Renvoie sur la page du quiz une fois la vérification effectuée
header("Location: ../quiz.php");


# NOTE : pour les tests, taper les valeurs des champs $_GET dans l'URL de la page !