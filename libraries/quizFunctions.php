<?php
/**
 * Affiche le résultat de la dernière question, selon que la réponse ait été bonne ou non
 */
function displayLastQuestionResult(){
    // -------------------------------6D------------------------------------
    if ($_SESSION["questionWasAnswered"] == "true"){
        $question = "";
        $correctAnswer = "";
        switch($_SESSION["questionType"]){
            case 'direct':
                $question = $_SESSION["question"];
                $correctAnswer = $_SESSION["expectedAnswer"];
                break;
            case 'qcm-texte':
                require_once('classes/qcmTexte.php');
                require_once('libraries/databaseFunctions.php');
                $qcm = GetQcmTexteById($_SESSION["question"]);
                $question = $qcm->getQuestion();
                // -----------------7B : afficher la réponse textuelle, pas 'a', 'b'...--------------------
                $correctAnswer = $qcm->getGoodAnswer();
                break;
            // -----------------7C : case'qcm-image'--------------------
            case 'qcm-image':
                require_once('classes/qcmImage.php');
                require_once('libraries/databaseFunctions.php');
                $qcm = GetQcmImageById($_SESSION['question']);
                $question = $qcm->getQuestion();
            default:
                return;
        }            
        if ($_GET["answer"] == $_SESSION["expectedAnswer"]){
?>
           <h4><i>Bravo ! La réponse à cette question :</i></h4>
            <p><i><?=$question?></i></p>
            <h4><i>était bien : <?=$correctAnswer?> !</i></h4>
<?php
        } else {
?>
            <h4><i>Dommage ! La réponse à cette question :</i></h4>
            <p><i><?=$question?></i></p>
            <h4><i>était en fait : <?=$correctAnswer?> !</i></h4>
<?php

        }
    }
}



/**
 * SI l'utilisateur n'a pas répondu a la dernière question posée, la repose (cas d'une déconnexion...)
 * 
 * Si l'utilisateur a répondu à la dernière question, en génère une nouvelle aléatoirement parmi les types de questions disponibles
 */
function displayQuestion(){
    require_once('classes/qcmTexte.php');
    require_once('libraries/databaseFunctions.php');

    $questionType = "";
    $question = "";
    $correctAnswer = "";

    if ($_SESSION["questionWasAnswered"] == "false" && $_SESSION["questionNumber"] != 0){

        // Si une question posée n'a pas encore été répondue par l'utilisateur

        $questionType = $_SESSION["questionType"];
        $question = $_SESSION["question"];
        $correctAnswer = $_SESSION["expectedAnswer"];

    } else {

        // Si l'utilisateur a bien répondu à la dernière question, nouvelle question


        $typesOfQuestions = ['CG', 'SIO', 'CITIES', 'MATHS'];
        $randomChoice = $typesOfQuestions[array_rand($typesOfQuestions)];
        switch($randomChoice){  
            case 'CG':
                // -----------------7C : générée aléatoirement qcmTexte ou qcmImage--------------------
                $randomQuestions = [randomQcmTexteQuestion('CG'), randomQcmImageQuestion('CG')];
                $cle = array_rand($randomQuestions);
                $randomQuestion = $randomQuestions[$cle];
                break;
            case 'SIO':
                $randomQuestion = randomQcmTexteQuestion('SIO');
                break;
            case 'CITIES':
                $randomQuestion = randomCapitalsQuestion();
                break;
            case 'MATHS':
                $randomQuestion = randomAlgebraQuestion();
                break;
            default:
                $randomQuestion = randomAlgebraQuestion();
                break;
        }
    
        $questionType = $randomQuestion[0];
    
        switch($questionType){
            case "qcm-texte":
                $question = $randomQuestion[1]->getDatabaseId(); 
                $correctAnswer = $randomQuestion[1]->getGoodAnswer();
                break;
            case "direct":
                $question = $randomQuestion[1];
                $correctAnswer = $randomQuestion[2];
                break;
            // -----------------7C : case'qcm-image'--------------------
            case "qcm-image":
                $question = $randomQuestion[1]->getDatabaseId();
                $correctAnswer = $randomQuestion[1]->getGoodAnswer();
                break;
            default:
                header("Location: index.php");
                break;
        }
        saveNewQuestion($questionType, $question, $correctAnswer);

    }
    ?>
        <h2>Question : </h2>
    <?php

    switch($questionType){        
        case "qcm-texte":
            $qcm = GetQcmTexteById($question);
            $qcm->displayQuestion();
            $qcm->displayAnswerForm();
            break;

        case "direct":
            ?>
                <h3><?=$question?></h3>
                <h4>Votre réponse : </h4>
                <form action="scripts/validateAnswer.php" method="GET">
                    <input type="text" name="answer" required>
                    <input type="submit" value="Valider">
                </form>
            <?php
            break;
        // -----------------7C : case'qcm-image'--------------------
        case "qcm-image":
            $qcm = GetQcmImageById($question);
            $qcm->displayQuestion();
            $qcm->displayAnswerForm();
            break;
        default:
            header("Location: index.php");
            break;
            
    }
}



/**
 * Renvoie sous la forme d'un tableau une question aléatoire de type QCM Texte du type indiqué
 * @return Array [0] : type de question (qcm-texte), [1] : objet qcmTexte
 */
function randomQcmTexteQuestion(string $questionFamily){
    require_once('./libraries/databaseFunctions.php');
    require_once('./classes/qcmTexte.php');
    
    $tableauid=GetQcmTexteIdsByType($questionFamily);
    $cle=array_rand($tableauid);
    $valeur=$tableauid[$cle];
    $randomQcm=GetQcmTexteById($valeur);
   return ['qcm-texte', $randomQcm];
}


/**
 * Renvoie sous la forme d'un tableau une question aléatoire de type QCM Image du type indiqué
 * @param string $questionFamily identifie le thème de la question ('CG', 'SIO'... voir BDD)
 * @return Array [0] : type de question (qcm-image), [1] : objet qcmImage
 */
function randomQcmImageQuestion(string $questionFamily){
    // -----------------7C --------------------
    require_once('./libraries/databaseFunctions.php');
    require_once('./classes/qcmImage.php');
    $tableauid = GetQcmImageIdsByType($questionFamily);
    $cle=array_rand($tableauid);
    $valeur=$tableauid[$cle];
    $randomQcm=GetQcmImageById($valeur);
    return ['qcm-image', $randomQcm];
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
    $randomChoice = rand(1,2);
    $question = [];
    $question[0] = "direct";
    $nb1 = rand(1,20);
    $nb2 = rand(25,$nb1 + 1); 

    switch ($randomChoice){
        case 1 :
            $question[1] ="Compléter  : $nb1 + $nb2 = ";
            $question [2]= $nb1 + $nb2;
        case 2 :
            $question[1] ="Compléter  : $nb1 + .... = $nb2";
            $question[2] = $nb2 - $nb1;
    break;
   }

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
      

    
    return $question;
}






// ----------TACHE 3E : Créer une question proposant de trouver le résultat d'une multiplication ----------------------
/**
 * Renvoie une question de type multiplication
 * @return Array [0] : type de question (direct), [1] : question, [2] : réponse attendue
 */
function multiplicationQuestion(){
    $randomChoice = rand(1,3);
    $question = [];
    $question[0] = "direct";
    $nb1 = rand(1,25);
    $nb2 = rand(30,$nb1 * 1);
    $nb3 = $nb1 * $nb2 ;
    switch ($randomChoice){
        case 1:
        $question[1]="Compléter : $nb1 x $nb2 =...";
        $question[2]= $nb3;
        break;
        case 2:
        $question[1]="Compléter : $nb1 x ...= $nb3";
        $question[2]=$nb2;
        break;
        case 3:
        $question[1]="Compléter : ... x $nb2 = $nb3 ";
        $question[2]=$nb1;
        break;           
    }
    return $question;

}





// ----------TACHE 3F : Créer une question proposant de trouver le résultat d'une division ----------------------
/**
 * Renvoie une question de type division
 * @return Array [0] : type de question (direct), [1] : question, [2] : réponse attendue
 */
function divisionQuestion(){
    $question = [];
    $question[0] = "direct";
    $nba = rand(2,10);
    $nbb = rand(2,20);
    $nbc = $nba * $nbb;
    $randomChoice = rand(1,3);
    
    switch ($randomChoice){  
        case 1 :
            $question[1] ="Compléter  : $nbc / $nbb = ";
            $question[2] = $nba;
        case 2 :
            $question[1] ="Compléter  : $nbc /.... = $nba";
            $question[2] = $nbb;
        case 3 : 
            $question[1] ="Compléter  : .... / $nba = $nbb";
            $question[2] = $nbc;
    break;
       }
    
    return $question;
}




/**
 * Sauvegarde la bonne réponse d'une nouvelle question
 * @param string $questionType : le type de question
 * @param string $answer : la réponse attendue
 * @param string $saveFile : le chemin du fichier de sauvegarde (./temp/quiz_login.csv)
 * 
 * Incrémente de 1 le numéro de la question, et sauvegarde la bonne réponse, la question et le type de question dans $_SESSION
 */
function saveNewQuestion($questionType, $question, $answer) {
    $_SESSION["questionNumber"] += 1;
    $_SESSION["questionType"] = $questionType;
    $_SESSION["question"] = $question;
    $_SESSION["expectedAnswer"] = $answer;
}

    /**
     * ------------------TACHE 5M : Modifier la fonction isQuizFinished----------------------------
     * - utiliser les paramètres de session pour obtenir les informations
     * - Ne plus demander de paramètres
     */
/**
 * Renvoie true si la limite de question du quiz est atteinte
 * @param string $login : l'identifiant de l'utilisateur
 * @param int $questionsLimit : Le nombre total de questions pour cette session de quiz
 * @return bool true si la fin du quiz est atteinte ; false sinon
 */
function isQuizFinished() {
    $question = $_SESSION['questionNumber'];
    $questionsLimit = $_SESSION['totalQuestions'];
    $limit = ($question >= $questionsLimit);
    
    return $limit;
}