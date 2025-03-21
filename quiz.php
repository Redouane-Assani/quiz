<?php
require('./partials/verifyUser.php');
require('./partials/verifyUser.php');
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
include('./partials/navbar.php');
include('./partials/navbar.php');
#Page principale du quiz

    // Si l'utilisateur a déjà démarré un quiz
    if (sessionHasCurrentQuiz() == true) 
    {
        // -------------------------------6D------------------------------------
        $progressionPercentage = round($_SESSION["questionNumber"] / $_SESSION["totalQuestions"] * 100, 0);
        // Affichage du pourcentage de progression
?>
        <p>Vous en êtes à <?=$progressionPercentage?> % du Quiz !</p>
<?php
        //Tant que son quiz n'est pas arrivé à expiration
        if (isQuizFinished() == false){
            // Affichag de la question
            displayQuestion();
        } 
        // Si fin du quiz atteinte
        else {
            header("Location: quizEnd.php");
        }
    } 
    // Si un nouveau quiz a été lancé via le formulaire
    elseif ( $_GET["startQuiz"]!= null)
    {
        if ($_GET["startQuiz"] == "yes"){
            //Lancement du quiz avec le nb de questions demandé par l'utilisateur
            startQuizForSession($_GET["nbQuestions"]);
            //Lancement du quiz avec le nb de questions demandé par l'utilisateur
            startQuizForSession($_GET["nbQuestions"]);
        } else {
            header("Location: index.php");
            header("Location: index.php");
        }

    } 
    // S'il n'y a pas de quiz, on propose d'en commencer un
    else 
    // S'il n'y a pas de quiz, on propose d'en commencer un
    else 
    {
        ?>

            <form action="quiz.php" method="GET">
                <input type="hidden" name="startQuiz" value="yes">
                <label for="nbQuestions">Choisissez le nombre de questions du Quiz : </label>
                <input type="number" name="nbQuestions" id="nbQuestions" value ="5" >
                <input type="submit" value="Démarrer un Quiz">
            </form>

            <form action="quiz.php" method="GET">
                <input type="hidden" name="startQuiz" value="yes">
                <label for="nbQuestions">Choisissez le nombre de questions du Quiz : </label>
                <input type="number" name="nbQuestions" id="nbQuestions" value ="5" >
                <input type="submit" value="Démarrer un Quiz">
            </form>
        <?php
    }
?>


</body>
</html>


<?php include('./partials/seeGlobals.php'); ?>