<?php session_start();

include('./partials/navbar.php'); 
require('./libraries/highScoreFunctions.php');
?>
    <div class="row mx-3 mt-5">
        <div class="col-12 mt-5"></div>
        <div class="col-12 offset-md-1 col-md-10 offset-xl-2 col-xl-8">
            <h1>Projet Quiz SIO</h1>

            <h3>Identification</h3>
        

            
            <form class="form" action="./scripts/verifLogin.php" method="POST">
                <div class="form-group">
                <!-- <div class="row mb-3"> -->
                    <!-- <div class="col-lg-3"></div> -->
                    <div class="col-sm-4 col-lg-3 offset-lg-3 col-12 ">
                        <label for="username" class="form-label">Identifiant:</label>
                    </div>
                    <div class="col-sm-8 col-lg-6 offset-lg-3 col-12">
                        <input type="text" name="login" id="username" placeholder="Votre login" class="form-control" required>
                    </div>
                    <!-- <div class="col-lg-2"></div> -->
                <!-- </div> -->
                </div>
                <div class="form-group">
                <!-- <div class="row mb-3">
                    <div class="col-lg-3"></div> -->
                    <div class="col-sm-4 col-lg-3 offset-lg-3 col-12 ">
                        <label for="passwd" class="form-label">Mot de passe:</label>
                    </div>
                    <div class="col-sm-8 col-lg-6 offset-lg-3 col-12">
                        <input type="password" name="mdp" id="passwd" placeholder="Mot de passe" class="form-control" required>
                    </div>
                    <!-- <div class="col-lg-2"></div> -->
                </div>
                <div class="form-group">
                    <input type="submit" value="Connexion" class="btn btn-primary offset-sm-4 col-sm-4">
                </div>            
            </form>
        </div>    
        <div class="col-12 mt-5"></div>
        <div class="col-12 offset-md-1 col-md-10 offset-xl-2 col-xl-8">
    </div>

    <?php
       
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


<?php 

include('./partials/footer.php'); 
include('./partials/seeGlobals.php'); 

?>