<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quiz Project</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link rel="stylesheet" href="./Styles/style.css">
</head>



<body>
    <header>

        <!-- NAVBAR A MODIFIER : 7D -->



        <nav>
            <a href="./scripts/disconnect.php"><ul>Déconnexion</ul></a>
            <br><!-- TACHE 3G : Ajouter un lien vers la page admin.php -->
            <?php
            /**
            * ------------------TACHE 5E : N'afficher le lien vers "Administration" QUE si l'utilisateur est log comme admin----------------------------
            */
            if($_SESSION['authenticated'] == 'admin'){
                echo '<a href="admin.php"><ul>Admin</ul></a>';
            }

            ?>
                <a href="highScores.php"><ul>Meilleurs scores</ul></a>

            <a href="index.php"><ul>Accueil</ul></a>
            <ul><a href="quiz.php">Quiz</a></ul>
            <!-- <a href="admin.php"><ul>Admin</ul></a> -->
        </nav>




    </header>


    <!-- CONTAINER pour le corps de chaque page HTML -->
        <div class="container">