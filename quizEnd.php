<?php
require('./libraries/sessionFunctions.php');

#----------------TACHE 3B : Compléter la page de résultat du Quiz------------------


#Récupérer le login de l'utilisateur
$login = ""; # A COMPLETER
#Récupérer le score de l'utilisateur 
$score = 0; # A COMPLETER (vous venez de coder une fonction pour ça...)

#Récupérer la limite de question, passée à la page par la méthode HTTP GET
$questionsLimit = ""; # A COMPLETER

#Calculer le score sous forme de pourcentage
$scorePercentage = 0; # A COMPLETER

#Mettre dans une variable un commentaire sur la performance du joueur
$performance = ""; # A COMPLETER
#Changer le commentaire selon la performance du joueur

# A COMPLETER : envisager au moins 3 commentaires en fonction du score obtenu

#Supprimer le fichier de sauvegarde du quiz en cours
# A COMPLETER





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

    <h3><!--  Réaliser ici un affichage du score, avec une petite phrase d'accompagnement, l'unité...  --></h3>

    <p>C'est une performance <?=$performance?> !</p>


<!-- TACHE 4K : 
 
    - Indiquer à l'utilisateur si c'est son meilleur score OU s'il a déjà fait mieux
    - Afficher le tableau des scores, avec une mise en évidence du score de l'utilisateur

-->

</body>
</html>