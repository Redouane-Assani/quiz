<?php

#----------------TACHE 2A : Compléter la fonction startQuizForSession-------------------

/**
 * Créée le fichier de sauvegarde du Quiz pour la session en cours.
 * 
 * La session est déterminée par lecture du fichier ./temp/login.txt
 * 
 * Si l'utilisateur n'est pas authentifié, renvoie à la page d'accueil.
 * 
 * S'il est authentifié, création d'un fichier utilisant le login de la personne, format ./temp/quiz_login.csv. Ce fichier contiendra "0;0;0\n".Puis la fonction recharge la page quiz.php
 */
function startQuizForSession()
{
    # A COMPLETER
}


#----------------TACHE 2B : Compléter la fonction sessionHasCurrentQuiz-------------------

/**
 * Vérifie que l'utilisateur authentifié dispose d'un quiz actif
 * @return bool true si l'utilisateur a un quiz (fichier ./temp/quiz_login.csv), false sinon
 */
function sessionHasCurrentQuiz()
{
    # A COMPLETER
}

#----------------TACHE 2C : Compléter la fonction closeQuizForSession-------------------

/**
 * Supprime la sauvegarde du quiz pour la session en cours
 * @return bool true si l'opération s'est bien déroulée, false sinon
 */
function closeQuizForSession()
{
    # A COMPLETER
}


#----------------TACHE 1F : Compléter la fonction getSessionLogin-------------------

/**
 * Vérifie si une session est enregistrée sur le serveur
 * @return bool false si aucune session n'est enregistrée
 * @return string login si une session est enregistée
 */
function getSessionLogin()
{

    $session = './temp/login.txt';

    if (file_exists($session)) {
        $login = file_get_contents($session);

        if ($login) {
            return ($login);
        } else {
            return False;
        }
    } else {
        return False;
    }
}
