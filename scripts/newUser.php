<?php
// TACHE 5D : ne charger la page que si l'utilisateur est ADMIN
// -------------------------------6G---------------------------


$loginFile = fopen("../login_data/logins.csv", "a");
$id = $_POST["login"];
$mdp = $_POST["mdp"];
$role = $_POST["role"];
if($id != null && $mdp != null && ($role == "user" || $role == "admin")){
    fwrite($loginFile, $id. ";" .$mdp. ";" .$role. "\n");
}
fclose($loginFile);
header("Location: ../admin.php");
