<?php
/**
 * ------------------TACHE 5B : Ajouter l'utilisation de session à cette page----------------------------
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projet Quiz</title>
</head>
<body>

    <?php
    require('partials/navbar.php') ;
    ?>
    <h1>Projet Quiz SIO</h1>

    <h3>Identification</h3>


        
        <form method="POST" action="./scripts/verifLogin.php">
            <input type="text"name="login" placeholder="login" required/>
            <input type="password" name="mdp" placeholder="mot de passe" required/>
            <input type="submit" value="se connecter"/>
        </form>


    <?php
    /**
     * ------------------TACHE 5F : Ajouter un message d'accueil personnalisé à l'utilisateur s'il est log----------------------------
     */




    
    // Vérifiez si l'utilisateur est connecté
    if($_SESSION['pseudo'] != null) {
        $username = $_SESSION['pseudo'];
        echo "Bienvenue, $username !";
    } 
       
 
    ?>


    <!-- TACHE 4I : Ajouter une section affichant les 3 meilleurs scores -->

    <h3>Auteurs</h3>
    <a href="./collaborateurs/collabs.html">Découvrez les auteurs du Quiz !</a>
    <h4> TOP SCORES </h4>
    <p> les trois meileurs scores sont : </p>
    <?php
        include('./libraries/highScoreFunctions.php');
        displayHighScores(3);
    ?>

</body>
</html>

<?php include('./partials/seeGlobals.php'); ?>

