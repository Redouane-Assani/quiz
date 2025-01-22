<!-- 
TACHE 1C :
    - Vérifier si les champs "login" et "mdp" obtenus depuis le formulaire à "index.php" se trouvent bien le fichier ./data/logins.csv
    - S'ils ne s'y trouvent pas, renvoyer à index.php
    - S'ils s'y trouvent, envoyer vers quiz.php ET stocker dans ./temp/login.txt le nom de l'utilisateur
POST !
-->

<?php




$login = ""; #Contiendra le login si l'identification est bonne
$isValidId = false; #Booléen pour savoir si l'identification est bonne
$ids = fopen("../login_data/logins.csv", "r"); #Ouverture du fichier contenant les logins, en mode lecture
while( ($line = fgetcsv($ids, null, ";") ) != false) { #Chaque ligne du fichier est parcourue, donnant la variable $line qui est un tableau
                                                        # $line[0] : champ à gauche du premier séparateur ; $line[1] : champ suivant...
    if ($_POST["login"] == $line[0] & $_POST["mdp"] == $line[1]){
        $login = $_POST["login"];
        $isValidId = true;
    }
    
    #TACHE 1C : Vérifier ici si le login et le mot de passe forment une combinaison valide

}
fclose($ids);

if ($isValidId == true) {
    #Si l'identification est bonne, création du fichier login.txt en mode écriture
        $loginFile = fopen("../temp/login.txt", "w");

        fwrite($loginFile, $login);
        fclose($loginFile);
        header("Location: ../quiz.php");

        #TACHE 1C : Compléter en y inscrivant le login, en fermant la ressource, puis en renvoyant vers la page quiz.php

} else {
    header("Location: ../index.php");
}