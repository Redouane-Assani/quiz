<?php
/**
 * ------------------TACHE 5B : réinitialisation de la session à la déconnexion----------------------------
 * 
 * A la déconnexion, détruire l'ensemble des variables de session, puis la session
 * 
 */
unlink('../temp/login.txt' );
header("Location: ../index.php");
?>
