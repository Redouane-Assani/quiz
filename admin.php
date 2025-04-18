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
    <div class="row mx-3 mt-5">
        <div class="col-12 mt-5"></div>
        <div class="col-12 offset-md-1 col-md-10 offset-xl-2 col-xl-8">
        <h1>Création d'une nouvelle question de type QCM - texte</h1>

        <form class="form" action="./scripts/newQcmTexte.php" method="GET">
            <div class="form-group">
            <div class="col-12 offset-md-1 col-md-10 offset-xl-2 col-xl-8">
                <textarea name="question" id="question" cols="50" rows="5" required>Votre question...</textarea>
            </div>
            <div class="col-12 offset-md-1 col-md-10 offset-xl-2 col-xl-8">
                <div class="text-center">
                    <input type="text" name="answA" placeholder="Réponse A ..." required>
                    <input type="text" name="answB" placeholder="Réponse B ..." required>
                    <input type="text" name="answC" placeholder="Réponse C ..." required>
                    <input type="text" name="answD" placeholder="Réponse D ..." required>
                </div>

            </div>
            <div class="col-12 offset-md-1 col-md-10 offset-xl-2 col-xl-8">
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
            </div>
            </div>
        </form>
        
<?php
    } else {
?>
        <h1>Création d'un nouvel utilisateur</h1>

        <form action="./scripts/newUser.php" method="POST">
            <div class="form-group">
                <div class="offset-lg-3">
                    <input type="text" name="id" placeholder="Pseudo" required>
                    <input type="text" name="mdp" placeholder="Mot de passe" required>
                    <select name="role">
                        <option value="user">Utilisateur</option>
                        <option value="admin">Administrateur</option>
                    </select>
                    <input type="submit" value="Créer l'utilisateur">
                </div>
            </div>
        </form>
        </div>    
        <div class="col-12 mt-5"></div>
        <div class="col-12 offset-md-1 col-md-10 offset-xl-2 col-xl-8">
    </div>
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

<?php 


include('./partials/footer.php');
include('./partials/seeGlobals.php'); ?>