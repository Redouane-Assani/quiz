<!-- TACHE 1B :
Quand ce script est activé, le fichier ./temp/login.txt doit être supprimé
L'utilisateur doit ensuite être redirigé vers index.php 
-->
<?php
unlink('../temp/login.txt' );
header("Location: ../index.php");
?>
