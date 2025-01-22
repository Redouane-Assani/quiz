<?php


// ----------TACHE 2G et 2H : Compléter la fonction displayNewQuestion ----------------------

/**
 * Affiche une nouvelle question pour le quiz de l'utilisateur passé en login
 * @param string $login
 * 
 * Génère une question de type aléatoire parmi ceux disponibles
 */
function displayNewQuestion($login){
    $saveFile = "./temp/quiz_$login.csv";
    #Variables qui seront utilisées quel que soit le type de questions
    $questionType = "";
    $question = "";
    $correctAnswer = "";

    #Pour l'instant, seulement ce type de question, mais d'autres viendront
    $randomQuestion = randomCapitalsQuestion();
    $questionType = $randomQuestion[0];

    switch($questionType){
        case "direct":
            #TACHE 2G : affecter aux variables les valeurs récupérées
            break;
        default:
            header("Location: index.php");
            break;
    }
    #TACHE 2G : Utiliser la fonction adéquate pour sauvegarder la réponse attendue
    ?>
        <h2>Question : </h2>

        <h3><!-- TACHE 2H : Faire afficher la question --></h3>

        <h4>Votre réponse : </h4>
    <?php

    switch($questionType){
        case "direct":
            ?>
            <!-- TACHE 2H : Faire afficher un formulaire qui :
                - enverra vers la page validateAnswer.php
                - Contiendra un champ caché de nom "login" auquel sera passé le login de l'utilisateur
                - contiendra un champ "answer" pour indiquer sa réponse-->

            <?php
            break;

        default:
            header("Location: index.php");
            break;
            
    }
}



// ----------TACHE 1G : Compléter la fonction randomCapitalsQuestion ----------------------


/**
 * Renvoie sous la forme d'un tableau une question aléatoire sur les capitales
 * @return Array [0] : type de question (direct), [1] : question, [2] : réponse attendue
 */
function randomCapitalsQuestion(){
    # A COMPLETER
    $file = fopen('./quiz_data/capitales.csv', 'r');
    $lines = file('./quiz_data/capitales.csv');
    $nbQuestions = count($lines);
    $i = 0;
    $randomQuestion = rand($i, $nbQuestions-1);

    do {
        $i++;
        if ($i == $randomQuestion) {
            $capitale = explode(",", $lines[$i]);
            $question = array(
                0 => $capitale[0],
                1 => $capitale[1],
                2 => $capitale[2]
            );
        }
    } while ($i !== $randomQuestion);

    return $question;
};

// ----------TACHE 2F : Compléter la fonction saveNewQuestionCorrectAnswer ----------------------

/**
 * Sauvegarde la bonne réponse d'une nouvelle question
 * @param string $answer : la réponse attendue
 * @param string $saveFile : le chemin du fichier de sauvegarde (./temp/quiz_login.csv)
 * 
 * Incrémente de 1 le numéro de la question(premier champ), et sauvegarde la bonne réponse (2e champ). Le 3e champ reste inchangé
 */
function saveNewQuestionCorrectAnswer($answer, $saveFile){
   
    # A COMPLETER

}

// ----------TACHE 1H : Compléter la fonction getSaveFileContent ----------------------

/**
 * Renvoie le contenu du fichier de sauvegarde
 * @param string $saveFile : le chemin du fichier de sauvegarde (./temp/quiz_login.csv)
 * @return Array $contents : [0]: numéro de dernière question ; [1]: réponse correcte de la dernière question ; [2]: score
 */
function getSaveFileContent($saveFile){
   # A COMPLETER
   $file = fopen("./temp/quiz_login.csv", 'r');
   $contents = fgetcsv($file, null, ";" );
   fclose($file);
   return($contents);   
}