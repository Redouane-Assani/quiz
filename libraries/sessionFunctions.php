<?php
    /**
     * ------------------TACHE 5G : Modifier la fonction startQuizForSession pour correspondre à la nouvelle signature ci-dessous ----------------------------
     */
/**
 * Passe $_SESSION["quizStarted"] à "true", indiquant qu'un Quiz est démarré pour l'utilisateur
 * @param $nbQuestions le nombre de questions souhaité par l'utilisateur (minimum 4)
 */
     /**
     * ------------------TACHE 5G : Il n'est plus utile de vérifier que l'utilisateur est authentifié. ----------------------------
     */


#----------------TACHE 2A : Compléter la fonction startQuizForSession-------------------

/**
 * Passe $_SESSION["quizStarted"] à "true", indiquant qu'un Quiz est démarré pour l'utilisateur
 * @param $nbQuestions le nombre de questions souhaité par l'utilisateur (minimum 4)
 */
function startQuizForSession($nbQuestions)
{
    if ($_SESSION["authenticated"] != null ) {
        $_SESSION["quizStarted"] = "true";
        if ($nbQuestions <= 4) {
            $_SESSION["totalQuestions"] = $nbQuestions;
        } else {
            $_SESSION["totalQuestions"] = 4;
        }
        header("Location: quiz.php");
    } else {
        header("Location: index.php");
    }
}



    /**
     * ------------------TACHE 5H : Modifier la fonction sessionHasCurrentQuiz pour vérifier à l'aide de $_SESSION["quizStarted"]----------------------------
     */

#----------------TACHE 2B : Compléter la fonction sessionHasCurrentQuiz-------------------

/**
 * Vérifie que l'utilisateur authentifié dispose d'un quiz actif
 * @return bool true si l'utilisateur a un quiz (fichier ./temp/quiz_utilisateur.csv), false sinon
 */
function sessionHasCurrentQuiz()
{
    if($_SESSION["quizStarted"] == "true"){
        return true;
    } 
    else {
        return false;
    }
}


    /**
     * ------------------TACHE 5I : Modifier la fonction closeQuizForSession ----------------------------
     * Elle devra réinitialiser tous les paramètres de $_SESSION à leur valeur par défaut,
     * SAUF "authenticated" et "pseudo"
     * Elle n'a plus besoin de retourner un booleen
     */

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
   
    $_SESSION['quizStarted'] = 'false';
    $_SESSION['questionNumber'] = 0;
    $_SESSION['questionWasAnswered'] = 'false';
    $_SESSION['questionType'] = "";
    $_SESSION['question'] = "";
    $_SESSION['expectedAnswer'] = "";
    $_SESSION['score'] = 0;
    $_SESSION['totalQuestions'] = 0;
}


    /**
     * ------------------TACHE 5J : Modifier la fonction getSessionLogin pour utiliser $_SESSION["pseudo"]----------------------------
     */


/**
 * Vérifie si une session est enregistrée sur le serveur
 * @return bool false si aucune session n'est enregistrée
 * @return string login si une session est enregistée
 */
function getSessionLogin()
{

    if ($_SESSION["pseudo"] != null) {
         return ($_SESSION["pseudo"]);
    } 
    else {
        return False;
      }
}
    /**
     * ------------------TACHE 5K : Modifier la fonction isUserAdmin pour :----------------------------
     *  - Utiliser $_SESSION["authenticated"]
     *  - Ne plus prendre de paramètre (modifier la signature de la fonction !)
     */

#----------------TACHE 3G : Compléter la fonction isUserAdmin()------------

/**
 * Vérifie si l'utilisateur est administrateur
 * @param string $login : identifiant de l'utilisateur
 * @return bool true si admin ; false si simple user
 */

function isUserAdmin()
{
    # A COMPLETER
    # Rappel : les utilisateurs sont stockés dans le fichier "./login_data/logins.csv", 
    #et une nouvelle colonne a été ajoutée : elle indique s'ils sont "user" ou "admin"
   
    if($_SESSION['authenticated'] == 'admin'){
        return true;
    }
    else{
        return false;
    }
}
#----------------TACHE 3J : Compléter la fonction getUserList()------------

/**
 * Renvoie la liste des utilisateurs 
 * @return Array contenant les différents utilisateurs
 */
function getUserList()
{
    // -------------6F-----------------
    $users = [];
    $lines = file('./login_data/logins.csv');

    foreach ($lines as $line) {
        $userInfos = explode(";", $line);
        $users[] = $userInfos[0];
    }

    return $users;
}



/**
 * Renvoie le score de l'utilisateur
 * @return int $score : le score de l'utilisateur
 */
function getScore()
{
    return  $_SESSION["score"];
}

