<?php
// TACHE 5C : ne charger la page que si l'utilisateur est ADMIN ou USER



require('./libraries/sessionFunctions.php');



    /**
     * ------------------TACHE 5Q : Modifier le script pour :----------------------------
     * - Récupérer le score avec la bonne signature de fonction
     * - Récupérer la limite de questions depuis le paramètre de session adéquat
     */


#----------------TACHE 3B : Compléter la page de résultat du Quiz------------------

#Récupérer le login de l'utilisateur
$login = getSessionLogin(); # A COMPLETER
#Récupérer le score de l'utilisateur 
$score = getScore($login); # A COMPLETER (vous venez de coder une fonction pour ça...)
#Récupérer la limite de question, passée à la page par la méthode HTTP GET
$questionsLimit = $_GET["totalQuestions"]; # A COMPLETER
#Calculer le score sous forme de pourcentage
$scorePercentage = ($score / $questionsLimit) * 100; # A COMPLETER

#Mettre dans une variable un commentaire sur la performance du joueur
$performance = $scorePercentage < 31 ? "Tu n'es vraiment pas ouf ..." :
    ($scorePercentage < 51 ? "Tu peux mieux faire ..." : 
    ($scorePercentage < 81 ? "Il y a du niveau ..." : 
    ($scorePercentage < 100 ? "Tu es très bon !" : "WOW ! Excellent !"))); # A COMPLETER
#Changer le commentaire selon la performance du joueur
// echo "wesh";
 
// closeQuizForSession();
#Supprimer le fichier de sauvegarde du quiz en cours



// ---------------TACHE 4C : -----------------
    //Réaliser l'insertion du score de l'utilisateur dans le tableau des scores



?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fin du quiz</title>
</head>
<?php include('./partials/navbar.php'); ?>
<body>
    <h1>Hello <?=$login?>, vous avez fini votre quiz !</h1>

    <h3>SCORE : <?=$scorePercentage;?>%</h3>

    <p><?=$performance?></p>



<!-- TACHE 4K : 
 
    - Indiquer à l'utilisateur si c'est son meilleur score OU s'il a déjà fait mieux
    - Afficher le tableau des scores, avec une mise en évidence du score de l'utilisateur

-->



</body>
</html>

<?php include('./partials/seeGlobals.php'); ?>