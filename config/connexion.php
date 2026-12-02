
<?php
require_once __DIR__ . '/config.php';

/**
 * Retourne un objet PDO connecté à la base de données.
 * La connexion est créée une seule fois (variable statique).
 */
function getConnexion(): PDO
{
    static $pdo = null;

    if ($pdo === null) {

        // TODO 2.1 : construire le DSN
        $dsn = 'mysql:host=' . DB_HOST .
               ';port=' . DB_PORT .
               ';dbname=' . DB_NAME .
               ';charset=' . DB_CHARSET;

        // TODO 2.2 : définir les options PDO
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        // TODO 2.3 : créer l'objet PDO
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

        } catch (PDOException $e) {
            die('Erreur de connexion : ' . $e->getMessage());
        }
    }

    return $pdo;
}

/**
 * Protection XSS
 */
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}
