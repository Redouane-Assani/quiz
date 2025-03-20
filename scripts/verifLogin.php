<?php


/**
 * ------------------TACHE 5A : utilisation des sessions pour l'authentification----------------------------
 */


// 5A : Demander à utiliser les sessions

// 5A : Vérifier dans cette boucle si l'utilisateur est admin




//------------------------6E--------------------------


$login = ""; #Contiendra le login si l'identification est bonne
$isValidId = false; #Booléen pour savoir si l'identification est bonne
$ids = fopen("../login_data/logins.csv", "r"); #Ouverture du fichier contenant les logins, en mode lecture


while( ($line = fgetcsv($ids, null, ";") ) != false) { #Chaque ligne du fichier est parcourue, donnant la variable $line qui est un tableau
                                                        # $line[0] : champ à gauche du premier séparateur ; $line[1] : champ suivant...
    if ($_POST["login"] == $line[0] & $_POST["mdp"] == $line[1]){
        $login = $_POST["login"];
        $isValidId = true;
    }
    
    #TACHE 1C : Vérifier ici si le login et le mot de passe forment une combinaison valide

}
fclose($ids);





/**
 * 5A : Revoir complètement cette partie du code.
 * On n'utilise PLUS de fichier.
 * A la place, les informations sont stockées dans $_SESSION.
 * Informations à stocker et valeurs par défaut quand pertinent:
 *      "authenticated" => "admin" ou "user"
 *      "pseudo" => le login de l'utilisateur
 *      "quizStarted" => "false"
 *      "questionNumber" => 0
 *      "questionWasAnswered" => "false"
 *      "questionType" => ""
 *      "question" => ""
 *      "expectedAnswer" => ""
 *      "score" => 0
 *      "totalQuestions" => 5
 */
if ($isValidId == true) {
    #Si l'identification est bonne, création du fichier login.txt en mode écriture
        $loginFile = fopen("../temp/login.txt", "w");

        fwrite($loginFile, $login);
        fclose($loginFile);
        header("Location: ../quiz.php");

        #TACHE 1C : Compléter en y inscrivant le login, en fermant la ressource, puis en renvoyant vers la page quiz.php

} else {
    header("Location: ../index.php");
}