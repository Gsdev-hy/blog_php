<?php
// Informations de connexion
$strServer= "localhost"; // Serveur, par défaut localhost
$strBDD= "blog_db"; // Nom de la BDD
$strUtilisateur= "root"; // Nom d'utilisateur de la base de données
$strPwd= ""; // Mot de passe de la base de données (vide en local)
try{    // try…catch pour récupérer les erreurs PDO
    // Connexion à la base de données
    $db= new PDO("mysql:host=". $strServer.";dbname=". $strBDD. '"',
        $strUtilisateur, $strPwd, array(PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC)); // Mode de renvoi)
    // Pour résoudre les problèmes d’encodage
    $db->exec("SET CHARACTER SET utf8");
    // Configuration des exceptions
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException$e) { echo"Echec :".$e->getMessage(); }

// Formulation des requêtes SQL à l'aide de placeholder:

// Création de la requête dans une variable

$strQuery= "SELECT * 
            FROM articles
            INNER JOIN users ON article_creator = user_id
            WHERE (article_title LIKE "%keyword1%" 
                OR article_title LIKE "%keyword2%")
                AND article_creator=1
                AND article_createdate BETWEEN "2017-05-01" AND "2017-05-31"
            ORDER BY article_createdate DESC
            LIMIT 4;";

// $strQuery= "SELECT * 
//             FROM articles
//             WHERE id=:id 
//                 AND cat=:categorie
//             LIMIT :limit;";

// Définition de la requête en tant que requête préparée
$strQueryPrep= $db->prepare($strQuery);

// Définition de la valeur des paramètres
$strQueryPrep->bindValue(':limit', 10, PDO::PARAM_INT);
$strQueryPrep->bindValue(':id', 120, PDO::PARAM_INT);
$strQueryPrep->bindValue(':categorie', 'bar', PDO::PARAM_STR);

// Exécution de la requête préparée
$strQueryPrep->execute();

// Récupération de tous les résultats de la requête

$arrAllResult= $strQueryPrep->fetchAll();

?>