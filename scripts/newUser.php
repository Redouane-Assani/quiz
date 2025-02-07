<?php
// TACHE 5D : ne charger la page que si l'utilisateur est ADMIN

#---------------Tache 3I : Script réalisant la création d'un nouvel utilisateur

# Ce script est appelé depuis un formulaire qui fourni, avec la méthode GET, les informations suivantes :
    #- un champ "id" correpsondant au pseudo de l'utilisateur
    #- un champ "mdp" correspondant au mot de passe de l'utilisateur
    #- un champ "role", proposant deux valeurs : "user" ou "admin"

$loginFile = fopen("../login_data/logins.csv", "a");
$id = $_POST["login"];
$mdp = $_POST["mdp"];
$role = $_POST["role"];
if($id != null && $mdp != null && ($role == "user" || $role == "admin")){
    fwrite($loginFile, $id. ";" .$mdp. ";" .$role. "\n");
}
fclose($loginFile);
header("Location: ../admin.php");

# Après ajout de l'utlisateur au fichier logins.csv, vérifier qu'une nouvelle ligne est bien créée (\n)
# Après création, renvoyer sur la page admin.php