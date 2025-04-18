<?php
require('./partials/verifyUser.php');
require('./libraries/sessionFunctions.php');
require('./libraries/quizFunctions.php');
include('./partials/navbar.php');
#Page principale du quiz
echo "<div class='row mx-3 mt-5'>
        <div class='col-12 mt-5'></div>
        <div class='col-12 offset-md-1 col-md-10 offset-xl-2 col-xl-8'>";
    // Si l'utilisateur a déjà démarré un quiz
    if (sessionHasCurrentQuiz() == true) 
    {
        displayLastQuestionResult();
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
        } else {
            header("Location: index.php");
        }

    } 
    // S'il n'y a pas de quiz, on propose d'en commencer un
    else 
    {
        ?>


            <form class="form" action="quiz.php" method="GET">
                <div class="form-group">
                    <div class="col-sm-8 col-lg-6 offset-lg-3 col-12">
                        <input type="hidden" name="startQuiz" value="yes">
                    </div>
                    <div class="col-sm-4 col-lg-3 offset-lg-3 col-12 ">
                        <label for="nbQuestions">Choisissez le nombre de questions du Quiz : </label>
                    </div>
                    <div class="col-sm-8 col-lg-6 offset-lg-3 col-12">
                        <input type="number" name="nbQuestions" id="nbQuestions" value ="5" >
                        <input type="submit" value="Démarrer un Quiz">
                    </div>
                </div>
            </form>
        <?php
    }
    echo"</div>    
        <div class='col-12 mt-5'></div>
        <div class='col-12 offset-md-1 col-md-10 offset-xl-2 col-xl-8'>
    </div>";
?>


<?php 
include('./partials/footer.php'); 
include('./partials/seeGlobals.php'); ?>