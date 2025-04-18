<?php

require('../partials/verifyAdmin.php');
require('../libraries/databaseFunctions.php');

$id = $_POST["id"];
$mdp = $_POST["mdp"];
$role = $_POST["role"];

if($id != null && $mdp != null && ($role == "user" || $role == "admin")){
    insertUser($id, $mdp, $role);
}

header("Location: ../admin.php");
