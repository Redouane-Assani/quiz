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
    $login = getSessionLogin();

    if ($login) {
        return ($login);
        header("Location: quiz.php");
    } else {
        return False;
        header("Location: index.php");
    }

    $quizLogin = './temp/quiz_' . $login . '.csv';

    # ATTENTION : le chemin du fichier dépend du login ! Si ./temp/login.txt contient "bob", le fichier de sauvegarde du quiz sera ./temp/quiz_bob.csv 
    # Pour l'initialisation, écrire dans ce fichier la chaine de caractère "0;0;0\n"
    # Lors du quiz, les 3 champs du fichier CSV auront le sens suivant : numéro de question;bonne réponse de la question;score
}


#----------------TACHE 2B : Compléter la fonction sessionHasCurrentQuiz-------------------

/**
 * Vérifie que l'utilisateur authentifié dispose d'un quiz actif
 * @return bool true si l'utilisateur a un quiz (fichier ./temp/quiz_utilisateur.csv), false sinon
 */
function sessionHasCurrentQuiz()
{
    # A COMPLETER
    # Utiliser la fonction getSessionLogin() à bon escient !
    $login = getSessionLogin();
    $existe = file_exists("./temp/quiz_$login.csv");
    if($existe == true){
        return true;
    } else {
        return false;
    }

}

#----------------TACHE 2C : Compléter la fonction closeQuizForSession-------------------

/**
 * Supprime la sauvegarde du quiz pour la session en cours
 * @return bool true si l'opération s'est bien déroulée, false sinon
 */
function closeQuizForSession()
{
    # A COMPLETER
    # Supprimer la sauvegarde du quiz revient à supprimer, si l'utilisateur enregistré est "bob", le fichier ./temp/quiz_bob.csv 
    # Utiliser donc à bon escient la fonction ci-dessous getSessionLogin() !
    $session = getSessionLogin();
    
    if ($session) {
        unlink("./temp/quiz_$session.csv");
        return true;
    } else return false;
}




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



#----------------TACHE 3G : Compléter la fonction isUserAdmin()------------

/**
 * Vérifie si l'utilisateur est administrateur
 * @param string $login : identifiant de l'utilisateur
 * @return bool true si admin ; false si simple user
 */
function isUserAdmin($login)
{
    # A COMPLETER
    # Rappel : les utilisateurs sont stockés dans le fichier "./login_data/logins.csv", 
    #et une nouvelle colonne a été ajoutée : elle indique s'ils sont "user" ou "admin"
}

#----------------TACHE 3J : Compléter la fonction getUserList()------------

/**
 * Renvoie la liste des utilisateurs 
 * @return Array contenant les différents utilisateurs
 */
function getUserList()
{
    # A COMPLETER
    # Rappel : les utilisateurs sont stocjés dans le fichier "./login_data/logins.csv",
}




#----------------TACHE 3B : Compléter la fonction getScore------------

/**
 * Renvoie le score de l'utilisateur
 * @param string $login : identifiant de l'utilisateur
 * @return int $score : le score de l'utilisateur
 */
function getScore($login)
{
    #A COMPLETER
    # Rappel : pour l'utilisateur "bob", le score est stocké dans le 3e champ du fichier ./temp/quiz_bob.csv
}
