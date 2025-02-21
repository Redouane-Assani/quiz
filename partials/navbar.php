
<nav>
    <a href="./scripts/disconnect.php"><ul>Déconnexion</ul></a>
    <br><!-- TACHE 3G : Ajouter un lien vers la page admin.php -->
    <?php
    /**
    * ------------------TACHE 5E : N'afficher le lien vers "Administration" QUE si l'utilisateur est log comme admin----------------------------
    */
    session_start();
    if($_SESSION['authenticated'] == 'admin'){
        echo '<a href="admin.php"><ul>Admin</ul></a>';
    }

    ?>
    <!-- TACHE 4J : Ajouter un lien hypertexte vers highScores.php -->

    <a href="index.php"><ul>Accueil</ul></a>
    <ul><a href="quiz.php">Quiz</a></ul>
    <!-- <a href="admin.php"><ul>Admin</ul></a> -->
</nav>
<br>
<br>