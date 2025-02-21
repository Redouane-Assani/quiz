<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meilleurs scores</title>
</head>
<body>

<?php
    require('partials/navbar.php') ;
    require('libraries/highScoreFunctions.php');

    displayHighScores();
    ?>

    
</body>
</html>

<?php include('./partials/seeGlobals.php'); ?>