<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../Observer/UserObserver.php';
require_once __DIR__ . '/../Strategy/SortStrategy.php';

/**
 * Modèle : UserModel
 *
 * Responsabilités :
 *  - Toutes les opérations CRUD via PDO (MySQL)
 *  - Appliquer la stratégie de tri (pattern Stratégie)
 *  - Notifier les observateurs à chaque changement (pattern Observateur)
 */
class UserModel
{
    /** @var PDO Connexion à la base de données */
    private PDO $db;

    /** @var UserObserver[] Liste des observateurs enregistrés */
    private array $observers = [];

    /** @var SortStrategy|null Stratégie de tri active */
    private ?SortStrategy $sortStrategy = null;

    public function __construct()
    {
        // Récupère la connexion PDO unique (Singleton)
        $this->db = Database::getInstance();
    }

    // ─────────────────────────────────────────────────────────
    // Pattern OBSERVATEUR
    // ─────────────────────────────────────────────────────────

    /** Enregistre un observateur. */
    public function addObserver(UserObserver $observer): void
    {
        $this->observers[] = $observer;
    }

    /** Notifie tous les observateurs d'un événement. */
    private function notifyObservers(string $event): void
    {
        $users = $this->getUsers();
        foreach ($this->observers as $observer) {
            $observer->update($event, $users);
        }
    }

    // ─────────────────────────────────────────────────────────
    // Pattern STRATÉGIE
    // ─────────────────────────────────────────────────────────

    /**
     * Définit la stratégie de tri active.
     * Le tri est appliqué en PHP sur le résultat de la BDD.
     */
    public function setSortStrategy(SortStrategy $strategy): void
    {
        $this->sortStrategy = $strategy;
        $this->notifyObservers('sort');
    }

    public function getSortStrategy(): ?SortStrategy
    {
        return $this->sortStrategy;
    }

    // ─────────────────────────────────────────────────────────
    // CRUD — Base de données (PDO)
    // ─────────────────────────────────────────────────────────

    /**
     * Récupère tous les utilisateurs depuis MySQL.
     * Applique la stratégie de tri si elle est définie.
     */
    public function getUsers(): array
    {
        $stmt = $this->db->query(
            "SELECT id, name, age,
                    DATE_FORMAT(created_at, '%d/%m/%Y %H:%i:%s') AS createdAt
             FROM users"
        );
        $users = $stmt->fetchAll();

        // Tri en PHP via le pattern Stratégie
        if ($this->sortStrategy !== null) {
            $this->sortStrategy->sort($users);
        }

        return $users;
    }

    /**
     * Ajoute un utilisateur en base de données.
     *
     * @return bool True si l'ajout a réussi.
     */
    public function addUser(string $name, int $age): bool
    {
        $name = trim($name);
        if ($name === '' || $age < 0 || $age > 150) {
            return false;
        }

        $stmt = $this->db->prepare(
            "INSERT INTO users (id, name, age, created_at)
             VALUES (:id, :name, :age, NOW())"
        );

        $stmt->execute([
            ':id'   => uniqid('u_', true),
            ':name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
            ':age'  => $age,
        ]);

        $this->notifyObservers('add');
        return true;
    }

    /**
     * Supprime un utilisateur par son identifiant.
     */
    public function deleteUser(string $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);

        $this->notifyObservers('delete');
    }

    /**
     * Retourne le nombre total d'utilisateurs en BDD.
     */
    public function getCount(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }

    /**
     * Calcule les statistiques d'âge directement en SQL.
     *
     * @return array{avg: float, min: int, max: int}
     */
    public function getAgeStats(): array
    {
        $row = $this->db->query(
            "SELECT
                ROUND(AVG(age), 1) AS avg,
                MIN(age)           AS min,
                MAX(age)           AS max
             FROM users"
        )->fetch();

        return [
            'avg' => (float)($row['avg'] ?? 0),
            'min' => (int)($row['min']   ?? 0),
            'max' => (int)($row['max']   ?? 0),
        ];
    }
}
