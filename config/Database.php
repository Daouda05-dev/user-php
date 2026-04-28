<?php

/**
 * Configuration de la connexion MySQL
 * ─────────────────────────────────────
 * Modifiez uniquement les constantes ci-dessous
 * pour correspondre à votre environnement local.
 */

define('DB_HOST',    'localhost');   // Adresse du serveur MySQL
define('DB_PORT',    '3306');        // Port MySQL (3306 par défaut)
define('DB_NAME',    'user_manager'); // Nom de la base de données
define('DB_USER',    'root');        // Utilisateur MySQL (XAMPP : root)
define('DB_PASS',    'Sonko1985');            // Mot de passe  (XAMPP : vide)
define('DB_CHARSET', 'utf8mb4');     // Encodage des caractères


/**
 * Classe Database — Connexion PDO (Singleton)
 *
 * Garantit une seule connexion à la base de données
 * pendant toute la durée de la requête HTTP.
 */
class Database
{
    /** @var PDO|null Instance unique de la connexion */
    private static ?PDO $instance = null;

    /** Empêche l'instanciation directe */
    private function __construct() {}

    /** Empêche le clonage */
    private function __clone() {}

    /**
     * Retourne la connexion PDO unique.
     * La crée si elle n'existe pas encore.
     *
     * @throws PDOException Si la connexion échoue.
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // Lance des exceptions SQL
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // Retourne des tableaux associatifs
                PDO::ATTR_EMULATE_PREPARES   => false,                     // Vraies requêtes préparées
            ];

            self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
        }

        return self::$instance;
    }
}
