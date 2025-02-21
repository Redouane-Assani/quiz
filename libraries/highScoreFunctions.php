<?php

// ---------------------------DESCRIPTION FICHIER HIGH SCORES--------------------------

/**
 * Localisé en :
 *      login_data/highScores.csv
 * Contient sur chaque ligne :
 *      user;score
 *          user : pseudo correspondant à ceux stockés dans logins.csv
 *          score : entier entre 0 et 100 (score calculé en pourcentage)
 */




//-----------------------------TACHE 4A : Compléter la fonction getHighScores()-------------------------


/**
 * Renvoie un tableau contenant les scores par pseudo
 * @return Array [pseudo] => score en pourcentage
 */
function getHighScores()
{
    $scoreArray = [];
    $scorefile=file('./login_data/highScores.csv');
    #A COMPLETER : 
    # Remplir le tableau $scoreArray avec les scores des utilisateurs en valeur, indexés sur leurs pseudos (clés)
    foreach ($scorefile as $line ){
        $scoreInfo = explode(";", $line);
        $scoreArray[$scoreInfo[0]] = $scoreInfo[1] ;

    } 
    return $scoreArray;
}

//-----------------------------TACHE 4B : Compléter la fonction getHighScoresByDescendingOrder()-------------------------

/**
 * Renvoie un tableau contenant les scores par pseudo, trié dans l'ordre décroissant des scores
 * @return Array [pseudo] => score en pourcentage
 */
function getHighScoresByDescendingScore()
{

    #A COMPLETER : Utiliser la fonction getHighScores() pour obtenir le tableau des scores
    # Renvoyer ce tableau, trié par ordre décroissant de valeurs (scores)

    $scoreArray = getHighScores();   
    arsort($scoreArray);  
    return $scoreArray;
}




//-----------------------------TACHE 4C : Compléter la fonction insertScoreIfHigher()-------------------------


/**
 * Insère le score de l'utilisateur.
 * 
 * Si l'utilisateur avait déjà un score, n'ajoute le score que s'il est meilleur
 * @param string $login identifiant de l'utilisateur
 * @param int $score le score en pourcentage
 * @return bool true si le score a été ajouté ; false si l'utilisateur avait déjà un meilleur score
 */
function insertScoreIfHigher($login, $score){
    $newHigherScore = false;
    $find = false;
    $scoresList = getHighScores();
    $file = fopen("./login_data/highScores.csv", "r+");

    foreach ($scoresList as $scorer => $points) {
        if ($login == $scorer) {
            $find = true;
            
            if ($score > $points) {
                $newHigherScore = true;
                $data = "$login;$score";
                foreach ($scoresList as $scorer => $points) {
                    $data;
                    if ($login == $scorer) {
                        $data = "$login;$score\n";
                    } else {
                        $data = "$scorer;$points";
                    }

                    fwrite($file, $data);
                }

                fwrite($file, "");
            }
            
            var_dump($find);
            break;
        }
    }

    if (!$find) {
        $file = fopen("./login_data/highScores.csv", "a+");
        $newHigherScore = true;
        $data = "$login;$score\n";
        fwrite($file, $data);
    }

    fclose($file);
    return $newHigherScore;
}




//-----------------------------TACHE 4D : Compléter la fonction displayHighScores()-------------------------

/**
 * Affiche un tableau contenant les plus hauts scores, dans l'ordre décroissant
 * @param int $scoresToDisplay (optional) Le nombre de scores à afficher (si laissé à 0, tous les scores sont affichés 
 */
function displayHighScores($scoresToDisplay = 0)
{
    $highScores = getHighScoresByDescendingScore();

    echo '<table>';
    echo '<tr><th>Pseudo</th><th>Score</th></tr>';

    $count = 0;
    foreach ($highScores as $pseudo => $score) {
        if ($scoresToDisplay > 0 && $count >= $scoresToDisplay) {
            break;
        }

        echo "<tr><td>{$pseudo}</td><td>{$score}%</td></tr>";
        $count++;
    }

    echo '</table>';

    #A COMPLETER : Utiliser la fonction getHighScoresByDescendingScore() pour obtenir le tableau des scores par ordre décroissant

    #Afficher ensuite un tableau HTML contenant dans une colonne les utilisateurs, dans l'autre leur score

    #Si le paramètre $scoresToDisplay est différent de 0, interrompre l'affichage au niveau indiqué
}



//-----------------------------TACHE 4K : Compléter la fonction displayPlayerScoreAmongHighScores()-------------------------

/**
 * Affiche un tableau contenant les plus hauts scores, dans l'ordre décroissant
 * @param string $login l'identifiant de l'utilisateur 
 */
function displayPlayerScoreAmongHighScores($userLogin)
{
    #A COMPLETER : Utiliser la fonction getHighScoresByDescendingScore() pour obtenir le tableau des scores par ordre décroissant

    #Afficher ensuite un tableau HTML contenant dans une colonne les utilisateurs, dans l'autre leur score

    #A la ligne correspondant au login passé en paramètre, ajouter un style mettant en évidence le score (ex : color:red )

    $highScores = getHighScoresByDescendingScore();

    echo '<table>';
    echo '<tr><th>Pseudo</th><th>Score</th></tr>';

    foreach ($highScores as $pseudo => $score) {
        if($pseudo == $userLogin) {
            echo "<tr style='color:#C7050E'><td>{$pseudo}</td><td>{$score}%</td></tr>";
        } else {
            echo "<tr><td>{$pseudo}</td><td>{$score}%</td></tr>";
    
        }
    }
    echo '</table>';
}
