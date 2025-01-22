<?php
require('./libraries/sessionFunctions.php');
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

        #TACHE 2D : Si l'utilisateur a démarré un quiz, faire afficher les questions ici (voir fichier quizFunctions)
        
    } 
    elseif ( $_GET["startQuiz"]!= null)
    {

        #Si l'utilisateur a cliqué sur démarrer un quiz, un fichier de sauvegarde est généré

        if ($_GET["startQuiz"] == "yes"){
            #TACHE 2E : Faire démarrer un quiz
        } else {
            #TACHE 2E : Renvoi à l'accueil
        }

    } 
    else 
    #S'il n'y a pas de quiz, on propose d'en commencer un
    {
        ?>
            <!-- TACHE 1E : 
             Créer un formulaire qui renvoie sur cette page (quiz.php) :
                - contindra un champ masqué associant au nom "startQuiz" la valeur "yes" 
                - Visible par l'utilisateur, uniquement un bouton proposant de Démarrer un Quiz-->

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