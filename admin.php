<?php


// TACHE 5D : ne charger la page que si l'utilisateur est ADMIN


require('./libraries/sessionFunctions.php');
$login = getSessionLogin();

// -----------------TACHE 3G : --------------------
// Si personne n'est connecté, OU si l'utilisateur est "user" et non "admin", renvoyer vers index.php
// Utiliser pour cela les propriétés de getSessionLogin, appelée ci-dessus, et de la fonction isUserAdmin() que vous avez créée

include('./partials/navbar.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interface d'administration</title>
</head>
<body>
    <h1>Création d'un nouvel utilisateur</h1>


<!-- ----------------TACHE 3H :--------------------
    Créer ici un formulaire pour créer un nouvel utilisateur. Il contiendra :
        - un champ "id" où renseigner le pseudo de l'utilisateur
        - un champ "mdp" où renseigner le mot de passe de l'utilisateur
        - un système de choix renseigné comme "role", proposant deux valeurs : "user" ou "admin"

    Ce formulaire renverra vers ./scripts/newUser.php en utilisant la méthode GET

-->

    <form method="POST" action="./scripts/newUser.php">
        <input type="text" name="id" placeholder="login utulisateur" required />
        <input type="password" name="mdp" placeholder="mot de passe utulisateur" required  />
        <legend> connecter en tant que :</legend>
            <div>
                <input type="radio" name="role" id="user" value="user">
                <label for="user">Utulisateur</label>
            </div>
            <div>
                <input type="radio" name="role" id="admin" value="admin">
                <label for="admin">Admimistrateur</label>
            </div>
        <input type="submit" value="Valider" />
    </form>

    <h1>Utilisateurs existants</h1>

<!-- ----------------TACHE 3J :--------------------
   Créer ci-dessous (la syntaxe pour la boucle est fournie) une liste des utilisateurs, et une option de suppression pour chacun, en utilisant la fonction que vous avez codée dans sessionFunctions.

-->

    <table>
    <?php

        $users = [];# A COMPLETER : Utiliser la fonction créée dans sessionFunctions pour stockers dans $users un tableau contenant les identifiants des utilisateurs
        foreach ($users as $user){
            # On génère les lignes du tableau pour chaque utilisateur
    ?>

        <tr>
            <td> <!-- A COMPLETER avec le nom de l'utilisateur à chaque répétition --></td>
            <td><a href="./scripts/deleteUser.php">Supprimer</a></td>
            <!-- Pour permettre la suppression de l'utilisateur, passer dans le lien hypertexte ci-dessus une référence au nom de l'utilisateur avec la syntaxe suivante :
              deleteUser.php?user=......      -->
        </tr>

    <?php
        }
    ?>
    </table>






</body>
</html>

<?php include('./partials/seeGlobals.php'); ?>