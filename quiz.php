<?php
require('./libraries/sessionFunctions.php');
require('./libraries/quizFunctions.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>
</head>
<body>
<?php

#Page principale du quiz

#Vérification du login, sinon renvoi vers la page d'accueil
if (($login = getSessionLogin()) != false){



    if (sessionHasCurrentQuiz() == true) 
    {
        $maxQuestions = 5;
        $quizEnded = isQuizFinished($login, $maxQuestions);
            #TACHE 2D : Si l'utilisateur a démarré un quiz, faire afficher les questions ici (voir fichier quizFunctions)
        # PENSER A IMPORTER LA BIBLIOTHEQUE quizFunctions ;)
        if ($quizEnded) {
            header("Location: ./quizEnd.php?totalQuestions=$quizEnded");
        } else {
            

            // TACHE 4L : Ajouter ici un affichage indiquant à l'utilisateur à quel pourcentage du Quiz total correspond la question en cours

            $pourcentage = round( getSaveFileContent("./temp/quiz_$login.csv")[0]/$maxQuestions *100);
            echo "<h3> Vous en etes à $pourcentage % du quiz. <h3>";

            displayNewQuestion($login);
        }


        #TACHE 3A : Conditionner l'affichage du question au fait que la limite de questions du Quiz n'est pas encore atteinte
        #Fixer, pour l'instant, la limite à cinq questions
        #Si la limite est atteinte, renvoyer vers la page quizEnd.php
        #Passer à cette page le nombre de questions limite avec la syntaxe suivante :
        #       quizEnd.php?totalQuestions=...


    } 
    elseif ( $_GET["startQuiz"]!= null)
    {

        #Si l'utilisateur a cliqué sur démarrer un quiz, un fichier de sauvegarde est généré

        if ($_GET["startQuiz"] == "yes"){
            startQuizForSession();

            #TACHE 2E : Faire démarrer un quiz
        } else {
            header("Location: ./index.php");
            #TACHE 2E : Renvoi à l'accueil
        }

    } 
    else 
    #S'il n'y a pas de quiz, on propose d'en commencer un
    {
        ?>
            
        <html>
        <form method="get" action="quiz.php">
        <input name="startQuiz" type="hidden" value="yes" />
        <input type="submit" value="Démarrer un Quiz" />

        </form>

        </html>

        

        <?php

        
    }

} else {
    header("Location: index.php");
}

?>


</body>
</html>
<?php include('./partials/seeGlobals.php'); ?>