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
        <nav class= "navbar navbar-expand-md fixed-top bg-primary">
            <div class="container">
                <!-- Bouton responsive -->
                <button class="navbar-toggler btn-navbar" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>

                
                <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link text-secondary" href="./scripts/disconnect.php">Déconnexion</a>
                        </li>
                        <?php
                        if($_SESSION['authenticated'] == 'admin'){
                            echo '<li class="nav-item text-secondary"><a href="admin.php">Admin</a></li>';
                        } ?>
                        <li class="nav-item">
                            <a class="nav-link text-secondary" href="highScores.php">Meilleurs scores</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-secondary" href="index.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-secondary" href="quiz.php">Quiz</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>


    <!-- CONTAINER pour le corps de chaque page HTML -->
        <div class="container">