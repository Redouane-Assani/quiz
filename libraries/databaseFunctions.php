<?php

//--------------------FONCTIONS PERMETTANT LA CONNEXION A LA BASE----------------------------------------------

/**
 * Lecture des paramètres de la base de données
 * à partir du fichier /database/database.cfg
 */
function GetDbParams() {
    $CONFIG_FILE = $_SERVER['DOCUMENT_ROOT']."/quiz214/database/database.cfg";
    return parse_ini_file($CONFIG_FILE, true); 
}

/**
 * Création d'une connexion à la base de données
 * @return objet PDO de connexion à la base
 */
function ConnexionDB() {
    $dbParams = GetDbParams();
    try {
        $dbh = new PDO(
            $dbParams['databaseServer']['driver'].':host='.$dbParams['databaseServer']['dbHost'].';dbname='.$dbParams['databaseServer']['dbName'].';charset='.$dbParams['databaseServer']['charset'] ,
            $dbParams['databaseServer']['username'] ,
            $dbParams['databaseServer']['passwd']
        );
    }
    catch (Exception $e) {
        die("Erreur dans le fichier ".__FILE__." : ".$e->getMessage());
    }
    return $dbh;
}
//--------------------------FONCTIONS ASSOCIEES A L'UTILISATEUR----------------------------------
/**
 * Effectue une vérification des identifiants fournis
 * @param string $username le nom d'utilisateur
 * @param string $password le mot de passe
 * @return false si les identifiants ne correspondent pas
 * @return string le rôle (user ou admin) si les identifiants correspondent
 */
function verifyCredentials($username, $password) {
        // ----------------------6E---------------------------
        // Récupération des paramètres et de la poignée de connexion
        $dbParams = GetDbParams();
        $dbh = ConnexionDB();
        
        //Utiliser la requête getCredentials pour obtenir le mot de passe et le rôle de l'utilisateur passé en paramètre
        $statement = $dbParams['querySQL']['getCredentials'];
        $pdoStmt = $dbh->prepare($statement);
        $pdoStmt->bindParam(':nom', $username);    // Lien de variable nécessaire pour l'exécution de la requête préparée
        $pdoStmt->execute();

        $result = $pdoStmt->fetch();

        $pdoStmt=null;
        $dbh=null;

        if ($password !== null && $result['uMotDePasse'] == $password) {
            $role = $result['uRole'];
            return $role;
        } else {
            return false;
        }
}

/**
 * Renvoie une liste des utilisateurs présents dans la base de données
 * @return array contenant les utilisateurs
 */
function getUsers(){
    // ----------------------6F---------------------------
    // Récupération des paramètres et de la poignée de connexion
    $dbParams = GetDbParams();
    $dbh = ConnexionDB();

    // Penser à fermer la connexion après avoir complété un tableau avec la liste des utilisateurs. Ce tableau sera ensuite retourné.
}

/**
 * Insère un nouvel utilisateur dans la base de données
 * @param string $username
 * @param string $password
 * @param string $role 'user' ou 'admin'
 */
function insertUser(){
    // ----------------------6G---------------------------
    // Récupération des paramètres et de la poignée de connexion
    $dbParams = GetDbParams();
    $dbh = ConnexionDB();
        
    //Utiliser la requête addUser pour ajouter un utilisateur à la BDD dont les informations seront fournies en paramètres (bien regarder la doc)

    // Penser à fermer la connexion
    
}

/**
 * Supprime un utilisateur de la base de données
 * @param string $username l'utilisateur à supprimer
 */
function deleteUser(){
    // ----------------------6H---------------------------
    // Récupération des paramètres et de la poignée de connexion
    $dbParams = GetDbParams();
    $dbh = ConnexionDB();

    //Utiliser la requête deleteUser pour supprimer un utilisateur de la BDD dont le nom aura été fourni en paramètre (bien regarder la doc)

    // Penser à fermer la connexion
}

//--------------------------FONCTIONS D'ADMINISTRATION DES QUESTIONS----------------------------------

/**
 * Renvoie un tableau contenant les familles de questions
 * @return array [sigle] => description
 */
function getQuestionTypes(){
    // -------------------------6I-----------------------------
    // Récupération des paramètres et de la poignée de connexion
    $dbParams = GetDbParams();
    $dbh = ConnexionDB();
  
    //Utiliser la requête getQuestionTypes pour obtenir un set de résultat contenant les sigles et description

    // Parcourir ce set de résultat et peupler un tableau [sigle] => description

    // Penser à fermer la connexion

    // Retourner le tableau
}


/**
 * Ajoute une question de type QCM texte
 * @param string $question
 * @param string $answA la réponse A
 * @param string $answB la réponse B
 * @param string $answC la réponse C
 * @param string $answD la réponse D
 * @param string $goodAnsw la bonne réponse
 * @param string $type faisant référence aux types disponibles dans la BDD
 */
function addQcmTexte(string $question, string $answA, string $answB, string $answC, string $answD, string $goodAnsw, string $type){
    // -------------------------6I-----------------------------
    // Récupération des paramètres et de la poignée de connexion
    $dbParams = GetDbParams();
    $dbh = ConnexionDB();
        // La requête est lue directement depuis le contenu du fichier database.cfg, converti en tableau plus haut.
   
    //Utiliser la requête addQcmTexte pour ajouter une question QCM à la BDD

    // Penser à fermer la connexion
}


//--------------------------FONCTIONS UTILISEES PAR LE QUIZ----------------------------------

/**
 * Génère un tableau contenant les Ids (numéros dans la base)
 * des questions correspondant au type passé en paramètre
 * @param string $type code lettré identifiant un type de question dans la base
 * @return array $ids tableau comportant les numéros des questions
 */
function GetQcmTexteIdsByType(string $type)
{
        // Récupération des paramètres et de la poignée de connexion
    $dbParams = GetDbParams();
    $dbh = ConnexionDB();
        // La requête est lue directement depuis le contenu du fichier database.cfg, converti en tableau plus haut.
    $statement = $dbParams['querySQL']['getQcmTexteIdsByType'];
    $pdoStmt = $dbh->prepare($statement);
    $pdoStmt->bindParam(':type', $type);    // Lien de variable nécessaire pour l'exécution de la requête préparée
    $pdoStmt->execute();
    $ids=[];    // Tableau de résultat
    while ($row = $pdoStmt->fetch())    // Remplissage avec chaque ligne du résultat de la requête
    {
        $ids[] = $row['qtId'];
    }
    $pdoStmt=null;
    $dbh=null;
    return $ids;
}


/**
 * Renvoie un objet de classe qcmTexte contenant les champs de la question
 * de la table qcmTexte dont l'ID a été passé en paramètre
 * @param int $id identifiant de la question
 * @return qcmTexte objet de classe qcmTexte
 */
function GetQcmTexteById(int $id)
{
        // Récupération des paramètres et de la poignée de connexion
    $dbParams = GetDbParams();
    $dbh = ConnexionDB();
        // La requête est lue directement depuis le contenu du fichier database.cfg, converti en tableau plus haut.
    $statement = $dbParams['querySQL']['getQcmTexteById'];
    $pdoStmt = $dbh->prepare($statement);
    $pdoStmt->bindParam(':id', $id);    // Lien de variable nécessaire pour l'exécution de la requête préparée
    $pdoStmt->execute();

    require_once('./classes/qcmTexte.php');

    while($result = $pdoStmt->fetch())  // Boucle exécutée une seule fois sur le résultat
    {
            // Création d'un OBJET de type qcmTexte (défini dans /Classes) qui contient tous les éléments d'une question
        $qcm = new qcmTexte(
            $result['qtId'],
            $result['qtQuestion'], 
            $result['qtReponseA'], 
            $result['qtReponseB'], 
            $result['qtReponseC'], 
            $result['qtReponseD'],
            $result['qtBonneReponse']
        );
        break;
    }

    $pdoStmt=null;
    $dbh=null;
    return $qcm;
}





/**
 * Génère un tableau contenant les Ids (numéros dans la base)
 * des questions correspondant au type passé en paramètre
 * @param string $type code lettré identifiant un type de question dans la base
 * @return array $ids tableau comportant les numéros des questions
 */
function GetQcmImageIdsByType(string $type)
{
    // -------------------------7C------------------------------
    $dbParams = GetDbParams();
    $dbh = ConnexionDB();
        // La requête est lue directement depuis le contenu du fichier database.cfg, converti en tableau plus haut.
    $statement = $dbParams['querySQL']['getQcmImageIdsByType'];
    $pdoStmt = $dbh->prepare($statement);
    $pdoStmt->bindParam(':type', $type);    // Lien de variable nécessaire pour l'exécution de la requête préparée
    $pdoStmt->execute();
    $ids=[];    // Tableau de résultat
    while ($row = $pdoStmt->fetch())    // Remplissage avec chaque ligne du résultat de la requête
    {
        $ids[] = $row['qiId'];
    }
    $pdoStmt=null;
    $dbh=null;
    return $ids;
}

/**
 * Renvoie un objet de classe qcmImage contenant les champs de la question
 * de la table qcmImage dont l'ID a été passé en paramètre
 * @param int $id identifiant de la question
 * @return qcmImage objet de classe qcmImage
 */
function GetQcmImageById(int $id)
{
   // -------------------------7C------------------------------
    $dbParams = GetDbParams();
    $dbh = ConnexionDB();
        // La requête est lue directement depuis le contenu du fichier database.cfg, converti en tableau plus haut.
    $statement = $dbParams['querySQL']['getQcmImageById'];
    $pdoStmt = $dbh->prepare($statement);
    $pdoStmt->bindParam(':id', $id);    // Lien de variable nécessaire pour l'exécution de la requête préparée
    $pdoStmt->execute();

    require_once('./classes/qcmImage.php');

    while($result = $pdoStmt->fetch())  // Boucle exécutée une seule fois sur le résultat
    {
            // Création d'un OBJET de type qcmTexte (défini dans /Classes) qui contient tous les éléments d'une question
        $qcm = new qcmImage(
            $id,
            $result['qiImage'],
            $result['qiReponseA'], 
            $result['qiReponseB'], 
            $result['qiReponseC'], 
            $result['qiReponseD'],
            $result['qiBonneReponse']
        );
        break;
    }

    $pdoStmt=null;
    $dbh=null;
    return $qcm;
}

//--------------------------FONCTIONS LIEES AUX SCORES----------------------------------

/**
 * Renvoie une liste des utilisateurs associés à leur scores
 * @return Array [pseudo] => score en pourcentage
 */
function getScores(){
   // -------------------------7A------------------------------

}



/**
 * Renvoie le meilleur score actuel de l'utilisateur
 * @param string $username
 * @return int le meilleur score actuel
 */
function getUserScore(string $username){
    // -------------------------7A------------------------------
}


/**
 * Insère un nouveau score pour l'utilisateur
 * @param string $username
 * @param int $score
 */
function editUserScore(string $username, int $score){
     // -------------------------7A------------------------------
}