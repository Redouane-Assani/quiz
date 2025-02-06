<?php

// TACHE 5D : ne charger la page que si l'utilisateur est ADMIN



// ---------------Tache 3K : Script supprimant un utilisateur

#Ce script doit supprimer une la ligne correspondant à l'utilisateur dont le nom est obtenu par  $_GET["user"] 
# Le fichier contenant les utilisateurs est ../login_data/logins.csv

#Pour effectuer ce genre de tâches, la méthode la plus simple et de stocker dans une variable les lignes à conserver,
# puis de recréer le fichier avec ces lignes.

# En fin d'exécution, le script renverra sur la page admin.php
