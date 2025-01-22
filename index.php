<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projet Quiz</title>
</head>
<body>
    <!-- TACHE 1A : Inclure la navbar développée -->
    <?php
    require('partials/navbar.php') ;
    ?>
    <h1>Projet Quiz SIO</h1>

    <h3>Identification</h3>

    <!-- TACHE 1D :  
     
    créer ici un formulaire d'authentification qui pointera vers la page ./scripts/verifLogin.php :
        - Un champ texte pour le nom, identifié sous "login"
        - Un champ texte, en saisie masquée (chercher sur le net), identifié sous "mdp"  
        - methode "POST" (PAS de transmission en clair d'un mot de passe !)      
        -->

        
        <form method="GET" action="./scripts/verifLogin.php">
            <input type="text"name="login" placeholder="login" required/>
            <input type="password" name="mdp" placeholder="mot de passe" required/>
            <input type="submit" value="se connecter"/>
        </form>



    <h3>Auteurs</h3>
    <a href="./collaborateurs/collabs.html">Découvrez les auteurs du Quiz !</a>
</body>
</html>