<?php
/**
* ------------------TACHE 5C : SI l'utilisateur n'est PAS authentifié en tant qu'ADMIN ou USER, le renvoyer sur le lien ci-dessous----------------------------
*/
session_start();

if ($_SESSION['authenticated'] =! "user" and $_SESSION['authenticated'] =! "admin" ){
    header('Location: /quiz214/index.php');
}
