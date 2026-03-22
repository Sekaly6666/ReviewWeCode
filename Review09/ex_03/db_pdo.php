<?php

define('ERROR_LOG_FILE', __DIR__ . '/sekaly.txt');

/**
 * Établit une connexion à une base de données MySQL via PDO.
 * 
 * @param string $host L'adresse de l'hôte de la base de données.
 * @param string $username Le nom d'utilisateur.
 * @param string $passwd Le mot de passe.
 * @param string $port Le port de connexion.
 * @param string $db Le nom de la base de données.
 * @return PDO|null Retourne l'objet PDO si réussi, sinon null.
 * 
 * EXPLICATION : 
 * - Le DSN (Data Source Name) contient les informations de connexion.
 * - PDO est une interface d'accès aux bases de données orientée objet et sécurisée.
 * - Le bloc try-catch permet de capturer les erreurs de connexion sans exposer de données sensibles.
 * - Les erreurs sont journalisées dans un fichier défini par ERROR_LOG_FILE.
 * 
 * ALTERNATIVE : mysqli (MySQL Improved) est une autre extension pour MySQL, 
 * mais PDO est préférable pour sa compatibilité avec de multiples SGBD.
 * @see https://www.php.net/manual/fr/book.pdo.php
 */
function connect_db($host, $username, $passwd, $port, $db)
{
    try {

        // Construction du DSN pour MySQL
        $dsn = "mysql:host=$host;port=$port;dbname=$db";

        // Initialisation de la connexion PDO
        $pdo = new PDO($dsn, $username, $passwd);

        return $pdo;

    } catch (PDOException $seka) {

    // Préparation du message d'erreur avec journalisation
    $erreur_message = "PDO ERROR: " . $seka->getMessage() . " storage in " . ERROR_LOG_FILE . PHP_EOL;

    // Écriture de l'erreur dans le fichier sekaly.txt
    file_put_contents(ERROR_LOG_FILE, $erreur_message, FILE_APPEND);

    // Affichage pour le débogage (à retirer en production)
    echo $erreur_message;

    return null;
}

}

