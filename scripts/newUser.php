<?php
// TACHE 5D : ne charger la page que si l'utilisateur est ADMIN

#---------------Tache 3I : Script réalisant la création d'un nouvel utilisateur

# Ce script est appelé depuis un formulaire qui fourni, avec la méthode GET, les informations suivantes :
    #- un champ "id" correpsondant au pseudo de l'utilisateur
    #- un champ "mdp" correspondant au mot de passe de l'utilisateur
    #- un champ "role", proposant deux valeurs : "user" ou "admin"

# Après ajout de l'utlisateur au fichier logins.csv, vérifier qu'une nouvelle ligne est bien créée (\n)
# Après création, renvoyer sur la page admin.php