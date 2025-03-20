<?php
require('./partials/verifyAdmin.php');
require('./libraries/sessionFunctions.php');
$login = getSessionLogin();
if ($login == false){
    header("Location: index.php");
}
if (isUserAdmin($login) == false){
    header("Location: index.php");
}

include('./partials/navbar.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interface d'administration</title>
</head>
<h2>Menus d'administration</h2>
<nav>
    <ul><a href="admin.php?mode=users">Gestion des utilisateurs</a></ul>
    <ul><a href="admin.php?mode=qcm-texte">Gestion des questions QCM type texte</a></ul>
</nav>
<body>
<?php
    if ($_GET['mode'] == 'qcm-texte'){
        require_once('libraries/databaseFunctions.php');
        $questionTypes = getQuestionTypes();
?>
        <h1>Création d'une nouvelle question de type QCM - texte</h1>

        <form action="./scripts/newQcmTexte.php" method="GET">
            <textarea name="question" id="question" cols="30" rows="5" required>Votre question...</textarea>
            <input type="text" name="answA" placeholder="Réponse A ..." required>
            <input type="text" name="answB" placeholder="Réponse B ..." required>
            <input type="text" name="answC" placeholder="Réponse C ..." required>
            <input type="text" name="answD" placeholder="Réponse D ..." required>
            <select name="goodAnsw">
                <option value="a">Réponse A</option>
                <option value="b">Réponse B</option>
                <option value="c">Réponse C</option>
                <option value="d">Réponse D</option>
            </select>
            <select name="type">
<?php
            foreach($questionTypes as $sigle => $nom){
?>
                <option value="<?=$sigle?>"><?=$nom?></option>
<?php
            }
?>
            </select>
            <input type="submit" value="Créer la question">
        </form>
<?php
    } else {
?>
        <h1>Création d'un nouvel utilisateur</h1>

        <form action="./scripts/newUser.php" method="GET">
            <input type="text" name="id" placeholder="Pseudo" required>
            <input type="text" name="mdp" placeholder="Mot de passe" required>
            <select name="role">
                <option value="user">Utilisateur</option>
                <option value="admin">Administrateur</option>
            </select>
            <input type="submit" value="Créer l'utilisateur">
        </form>
        <h1>Utilisateurs existants</h1>
        <table>
<?php
            $users = getUserList();
            foreach ($users as $user){
?>

            <tr>
                <td><?=$user?></td>
                <td><a href="./scripts/deleteUser.php?user=<?=$user?>">Supprimer</a></td>
            </tr>

<?php
            }
?>
        </table>
<?php
    } 
?>
</body>
</html>

<?php include('./partials/seeGlobals.php'); ?>