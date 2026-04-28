<?php

require_once __DIR__ . '/../Model/UserModel.php';
require_once __DIR__ . '/../View/UserView.php';
require_once __DIR__ . '/../Strategy/SortStrategies.php';

/**
 * Contrôleur : UserController
 *
 * Responsabilités :
 *  - Initialiser le Modèle, la Vue et les Stratégies
 *  - Enregistrer la Vue comme Observateur du Modèle
 *  - Traiter les requêtes HTTP POST (ajouter, trier, supprimer)
 *  - Valider les données et propager les erreurs vers la Vue
 */
class UserController
{
    private UserModel $model;
    private UserView  $view;

    /** @var SortStrategy[] Stratégies disponibles indexées par clé */
    private array $strategies;

    /** @var string[] Erreurs de validation */
    private array $errors = [];

    /** @var string Clé de la stratégie active */
    private string $currentStrategyKey = '';

    /** @var array Données du formulaire à repopuler en cas d'erreur */
    private array $oldInput = [];

    public function __construct()
    {
        $this->model = new UserModel();
        $this->view  = new UserView();

        // Enregistrement de la Vue comme Observateur (pattern Observateur)
        $this->model->addObserver($this->view);

        // Déclaration des stratégies disponibles (pattern Stratégie)
        $this->strategies = [
            'name_asc'  => new SortByName(),
            'name_desc' => new SortByNameDesc(),
            'age_asc'   => new SortByAge(),
            'age_desc'  => new SortByAgeDesc(),
        ];
    }

    /**
     * Point d'entrée principal : traite la requête HTTP courante.
     */
    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $action = $_POST['action'] ?? '';

        match ($action) {
            'add'    => $this->handleAdd(),
            'sort'   => $this->handleSort(),
            'delete' => $this->handleDelete(),
            default  => null,
        };
    }

    private function handleAdd(): void
    {
        $name = trim($_POST['name'] ?? '');
        $age  = $_POST['age'] ?? '';

        $this->oldInput = ['name' => $name, 'age' => $age];

        if ($name === '') {
            $this->errors[] = "Le nom est obligatoire.";
        } elseif (mb_strlen($name) > 80) {
            $this->errors[] = "Le nom ne doit pas dépasser 80 caractères.";
        }

        if (!is_numeric($age)) {
            $this->errors[] = "L'âge doit être un nombre entier.";
        } elseif ((int)$age < 0 || (int)$age > 150) {
            $this->errors[] = "L'âge doit être compris entre 0 et 150.";
        }

        if (empty($this->errors)) {
            $this->model->addUser($name, (int)$age);
            $this->oldInput = [];
        }
    }

    private function handleSort(): void
    {
        $key = $_POST['strategy'] ?? '';

        if (!array_key_exists($key, $this->strategies)) {
            $this->errors[] = "Stratégie de tri inconnue.";
            return;
        }

        $this->currentStrategyKey = $key;
        $this->model->setSortStrategy($this->strategies[$key]);
    }

    private function handleDelete(): void
    {
        $id = trim($_POST['id'] ?? '');

        if ($id === '') {
            $this->errors[] = "Identifiant utilisateur manquant.";
            return;
        }

        $this->model->deleteUser($id);
    }

    // Accesseurs
    public function getModel(): UserModel           { return $this->model; }
    public function getView(): UserView             { return $this->view; }
    public function getErrors(): array              { return $this->errors; }
    public function getStrategies(): array          { return $this->strategies; }
    public function getCurrentStrategyKey(): string { return $this->currentStrategyKey; }
    public function getOldInput(): array            { return $this->oldInput; }
}
