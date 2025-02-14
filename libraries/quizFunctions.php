<?php
    /**
     * ------------------TACHE 5O : Modifier la fonction displayNewQuestion pour :----------------------------
     * - renommer la fonction en "displayQuestion"
     * - ne plus demander de paramètre (modifier la signature !)
     * - Vérifier grâce aux paramètres de session :
     *          SI  le numéro de question est > 0 + l'utilisateur n'a pas répondu à la question en cours: 
     *                  alors reposer la question (elle est stockée dans les différents paramètres de session)
     *          SINON :
     *                  poser une nouvelle question comme précédemment
     * - Ne plus passer le "login" en champ caché dans le formulaire de réponse
     */

use LDAP\Result;

// ----------TACHE 2G : Compléter la fonction displayNewQuestion ----------------------

/**
 * Affiche une nouvelle question pour le quiz de l'utilisateur passé en login
 * @param string $login
 * 
 * Génère une question de type aléatoire parmi ceux disponibles
 */
function displayNewQuestion($login)
{
    $saveFile = "./temp/quiz_$login.csv";
    #Variables qui seront utilisées quel que soit le type de questions
    $questionType = "";
    $question = "";
    $correctAnswer = "";


    # -------------------------------------TACHE 3L : ---------------------------------
    // Permettre la sélection d'un type aléatoire de questions entre algèbre et géographie !

    $randomQuestion = [];

    $nbaleatoire = rand(1,2);

    switch($nbaleatoire){
        case 1:
            $randomQuestion = randomCapitalsQuestion();
            break;
        case 2:    
            $randomQuestion = randomAlgebraQuestion(); 
            break;


    }

    #Tache 2 : Pour l'instant, seulement ce type de question, mais d'autres viendront
   



    $questionType = $randomQuestion[0];

    switch ($questionType) {
        case "direct":
            $question=$randomQuestion[1];
            $correctAnswer=$randomQuestion[2];
            break;
        default:
            header("Location: index.php");
            break;
    }
    #TACHE 2G : Utiliser la fonction adéquate pour sauvegarder la réponse attendue
    saveNewQuestionCorrectAnswer($correctAnswer, $saveFile);
    ?>
        <h2>Question : </h2>

        <h3><?=$question?> </h3>


        <h4>Votre réponse : </h4>
    <?php
    #Affiche le formulaire de réponse selon le types de questions dont il s'agit (pour l'instant, seulement direct...)
    switch($questionType){
        case "direct":
            ?>
                <form method="GET" action="/scripts/validateAnswer.php">
                    <input type ="hidden" name ="login" value="<?=$login?>">
                    <input type ="text" name = "answer" placeholder="votre reponse"> 
                    <input type="submit" value="Valider" />
                </form>
            <?php
            break;

        default:
            header("Location: index.php");
            break;
            
    }
}


/**
 * Renvoie sous la forme d'un tableau une question aléatoire sur les capitales
 * @return Array [0] : type de question (direct), [1] : question, [2] : réponse attendue
 */
function randomCapitalsQuestion()
{
    # A COMPLETER
    $lines = file('./quiz_data/capitales.csv');
    $nbQuestions = count($lines);
    $i = 0;
    $randomQuestion = rand($i, $nbQuestions - 1);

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




// ----------TACHES 3C-3D-3E-3F : Compléter randomAlgebraQuestion ----------------------

/**
 * Renvoie sous la forme d'un tableau une question aléatoire d'algèbre
 * @return Array [0] : type de question (direct), [1] : question, [2] : réponse attendue
 */
function randomAlgebraQuestion()
{
    $question = [];

    $typesOfAlgebraQuestions = 4; # A modifier au fur et à mesure des fusions dans la branche principale (de plus en plus de questions dispo, jusqu'à 4)
    $randomChoice = rand(1,$typesOfAlgebraQuestions);
    switch ($randomChoice){
        case 1:
            $question = multiplicationQuestion();
            break;
        case 2:
            $question = divisionQuestion();
            # COMPLETER pour que la question soit obtenue par l'appel à la fonction que vous avez développée
            break;

        case 3:
            $question = additionQuestion();
            break;
        case 4:
            $question = soustractionQuestion();
            break;
        #LORS DE LA REVISION DE CODE, AJOUTER D'AUTRES CASES AU BESOIN. S'ASSURER QUE LES FONCTIONS DEJA AJOUTEES PAR VOS CAMARADES SONT TJS DISPOS
    }
    return $question;
}

// ----------TACHE 3C : Créer une question proposant de trouver le résultat d'une addition ----------------------


/**
 * Renvoie une question de type addition
 * @return Array [0] : type de question (direct), [1] : question, [2] : réponse attendue
 */
function additionQuestion(){
    $question = [];
    $question[0] = "direct";
    $nb1 = rand(1,20);
    $nb2 = rand(25,69); 
    $resultat = $nb1+$nb2;
    #Cette fonction génère à chaque exécution une question ALEATOIRE. Utiliser à bon escient la fonction rand() !

    #Le tableau $question doit comporter deux autres champs :
        #$question[1] : Retourne la question sous forme d'une string, type : "Compléter : 2 + 5 = ..."
            # !!!!!!! 2 et 5 sont ici des exemples, ces nombres doivent être aléatoires !
        #$question[2] : Retourne un entier qui est la réponse correcte à la question (dans l'exemple ci-dessus, 7)

    return $question;
}
//--------------------Tâche 4E : Modifier la fonction CI-DESSUS ------------------------
    // De manière aléatoire, la question peut être de compléter A + B = ..... OU A + .... = C



// ----------TACHE 3D : Créer une question proposant de trouver le résultat d'une soustraction ----------------------

/**
 * Renvoie une question de type soustraction
 * @return Array [0] : type de question (direct), [1] : question, [2] : réponse attendue
 */
function soustractionQuestion()
{
    $randomChoice = rand(1,3);
    $question[0] = "direct";

    do {
        $grandNombre = rand(5, 30);
        $petitNombre = rand(1, $grandNombre - 1);
    } while ($grandNombre - $petitNombre == 0);



    $resultat = $grandNombre - $petitNombre;
    
    switch ($randomChoice){
  
        case 1 :
         $question[1] ="Completer  : $grandNombre - $petitNombre = ...";
         $question [2]= $resultat;
        break;
         case 2 :
          $question[1] ="Completer  : $grandNombre - .... = $resultat";
          $question[2] = $petitNombre;
        break;
          case 3 : 
            $question[1] ="completer : ... - $petitNombre = $resultat";
            $question[2] =$grandNombre;
        break;
         }
      

    #Cette fonction génère à chaque exécution une question ALEATOIRE. Utiliser à bon escient la fonction rand() !

    #Le tableau $question doit comporter deux autres champs :
    #$question[1] : Retourne la question sous forme d'une string, type : "Compléter : 5 - 2 = ..."
    # !!!!!!! 2 et 5 sont ici des exemples, ces nombres doivent être aléatoires !
    #$question[2] : Retourne un entier qui est la réponse correcte à la question (dans l'exemple ci-dessus, 7)
    #ATTENTION : s'assurer que :
    # On ne peut pas avoir de réponse négative (tjs faire Gd nb - petit nb)
    # On ne peut pas avoir de réponse = à 0

    return $question;
}
//--------------------Tâche 4F : Modifier la fonction CI-DESSUS ------------------------
    // De manière aléatoire, la question peut être de compléter A - B = ..... OU A - .... = C OU .... - B = C





// ----------TACHE 3E : Créer une question proposant de trouver le résultat d'une multiplication ----------------------
/**
 * Renvoie une question de type multiplication
 * @return Array [0] : type de question (direct), [1] : question, [2] : réponse attendue
 */
function multiplicationQuestion()
{
    $question = [];
    $question[0] = "direct";
   
    #Cette fonction génère à chaque exécution une question ALEATOIRE. Utiliser à bon escient la fonction rand() !

    #Le tableau $question doit comporter deux autres champs :
        #$question[1] : Retourne la question sous forme d'une string, type : "Compléter : 2 * 5 = ..."
            # !!!!!!! 2 et 5 sont ici des exemples, ces nombres doivent être aléatoires !
        #$question[2] : Retourne un entier qui est la réponse correcte à la question (dans l'exemple ci-dessus, 10)

    return $question;
}
//--------------------Tâche 4G : Modifier la fonction CI-DESSUS ------------------------
    // De manière aléatoire, la question peut être de compléter A x B = ..... OU A x .... = C






// ----------TACHE 3F : Créer une question proposant de trouver le résultat d'une division ----------------------
/**
 * Renvoie une question de type division
 * @return Array [0] : type de question (direct), [1] : question, [2] : réponse attendue
 */
function divisionQuestion()
{
    $question = [];
    $question[0] = "direct";
    
    #Cette fonction génère à chaque exécution une question ALEATOIRE. Utiliser à bon escient la fonction rand() !

    #Le tableau $question doit comporter deux autres champs :
    #$question[1] : Retourne la question sous forme d'une string, type : "Compléter : 8 / 2 = ..."
    # !!!!!!! 8 et 2 sont ici des exemples, ces nombres doivent être aléatoires !
    #$question[2] : Retourne un entier qui est la réponse correcte à la question (dans l'exemple ci-dessus, 4)
    # ATTENTION : s'assurer que la réponse est toujours un NOMBRE ENTIER !

    
}
//--------------------Tâche 4H : Modifier la fonction CI-DESSUS ------------------------
    // De manière aléatoire, la question peut être de compléter A / B = ..... OU A / .... = C OU .... / B = C




    /**
     * ------------------TACHE 5N : Modifier la fonction saveNewQuestionCorrectAnswer pour :----------------------------
     * - renommer la fonction en "saveNewQuestion"
     * - demander 3 paramètres : $questionType, $question, $answer (modifier la signature !)
     * - Modifier les paramètres de session suivants :
     *      numéro de question à +1 ; question répondu à "false" ;
     *      $questionType, $question, $answer seront passés aux paramètres de session adéquats
     */



// ----------TACHE 2F : Compléter la fonction saveNewQuestionCorrectAnswer ----------------------

/**
 * Sauvegarde la bonne réponse d'une nouvelle question
 * @param string $answer : la réponse attendue
 * @param string $saveFile : le chemin du fichier de sauvegarde (./temp/quiz_login.csv)
 * 
 * Incrémente de 1 le numéro de la question(premier champ), et sauvegarde la bonne réponse (2e champ). Le 3e champ reste inchangé
 */
function saveNewQuestionCorrectAnswer($answer, $saveFile)
{

    # A COMPLETER
    # Pour rappel le contenu du fichier csv est le suivant : numéro de question;bonne réponse;score

    $contenue = getSaveFileContent($saveFile);
    $numQuestion = $contenue[0] ;
    $numQuestion += 1;
    $score = $contenue[2];
    
    $file = fopen($saveFile, 'w'); 
    fwrite($file, $numQuestion.";". $answer. ";". $score . "\n");
    fclose($saveFile);

}



    /**
     * ------------------TACHE 5M : Supprimer la fonction getSaveFileContent----------------------------
     */




/**
 * Renvoie le contenu du fichier de sauvegarde
 * @param string $saveFile : le chemin du fichier de sauvegarde (./temp/quiz_login.csv)
 * @return Array $contents : [0]: numéro de dernière question ; [1]: réponse correcte de la dernière question ; [2]: score
 */
function getSaveFileContent($saveFile)
{

    $file = fopen($saveFile, 'r');
    $contents = fgetcsv($file, null, ";");
    fclose($file);
    return ($contents);
}




    /**
     * ------------------TACHE 5M : Modifier la fonction isQuizFinished----------------------------
     * - utiliser les paramètres de session pour obtenir les informations
     * - Ne plus demander de paramètres
     */



#------------TACHE 3A : Ecrire une fonction permettant de vérifier si la limite de questions du quiz est atteinte---------------

/**
 * Renvoie true si la limite de question du quiz est atteinte
 * @param string $login : l'identifiant de l'utilisateur
 * @param int $questionsLimit : Le nombre total de questions pour cette session de quiz
 * @return bool true si la fin du quiz est atteinte ; false sinon
 */
function isQuizFinished($login, $questionsLimit){
    $file = "./temp/quiz_$login.csv";
    $saveFileContent = getSaveFileContent($file);
    $question = $saveFileContent[0];
    $limit = ($question >= $questionsLimit);
    
    return $limit;
    #A COMPLETER
    #Rappel : le numéro de la dernière question posée est le premier champ du fichier ./temp/quiz_login.csv, avec "login" = identifiant de l'utilisateur
}