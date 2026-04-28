<?php

require_once __DIR__ . '/../Observer/UserObserver.php';


class UserView implements UserObserver
{
    /** @var array Journal des notifications reçues depuis le modèle */
    private array $notifications = [];

  
    public function update(string $event, array $users): void
    {
        $count = count($users);

        $this->notifications[] = match ($event) {
            'add'    => "✅ Utilisateur ajouté. Total : <strong>{$count}</strong> utilisateur(s).",
            'sort'   => "🔀 Liste triée avec succès.",
            'delete' => "🗑️ Utilisateur supprimé. Total : <strong>{$count}</strong> utilisateur(s).",
            default  => "ℹ️ Événement reçu : {$event}.",
        };
    }

    /** Retourne les notifications accumulées. */
    public function getNotifications(): array
    {
        return $this->notifications;
    }

   
     */
    public function renderNotifications(): void
    {
        if (empty($this->notifications)) {
            return;
        }
        echo '<div class="notifications">';
        foreach ($this->notifications as $msg) {
            echo "<p class=\"notif\">{$msg}</p>";
        }
        echo '</div>';
    }

    /**
     * Affiche les erreurs de validation.
     *
     * @param string[] $errors
     */
    public function renderErrors(array $errors): void
    {
        if (empty($errors)) {
            return;
        }
        echo '<div class="errors">';
        foreach ($errors as $err) {
            echo "<p class=\"error\">⚠️ " . htmlspecialchars($err) . "</p>";
        }
        echo '</div>';
    }

    /**
     * Affiche le formulaire d'ajout d'un utilisateur.
     *
     * @param array $old Anciennes valeurs pour repopuler le formulaire.
     */
    public function renderAddForm(array $old = []): void
    {
        $name = htmlspecialchars($old['name'] ?? '', ENT_QUOTES);
        $age  = htmlspecialchars($old['age']  ?? '', ENT_QUOTES);
        ?>
        <section class="card">
            <h2 class="card-title">
                <span class="icon">👤</span> Ajouter un utilisateur
            </h2>
            <form method="POST" action="" class="add-form">
                <input type="hidden" name="action" value="add">

                <div class="field">
                    <label for="name">Nom complet</label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="<?= $name ?>"
                           placeholder="Ex : Alice Martin"
                           required
                           maxlength="80">
                </div>

                <div class="field">
                    <label for="age">Âge</label>
                    <input type="number"
                           id="age"
                           name="age"
                           value="<?= $age ?>"
                           placeholder="Ex : 28"
                           min="0"
                           max="150"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    ➕ Ajouter
                </button>
            </form>
        </section>
        <?php
    }

    /**
     * Affiche le formulaire de tri avec les stratégies disponibles.
     *
     * @param array  $strategies  Tableau [clé => SortStrategy]
     * @param string $currentKey  Clé de la stratégie active
     */
    public function renderSortForm(array $strategies, string $currentKey = ''): void
    {
        ?>
        <section class="card">
            <h2 class="card-title">
                <span class="icon">🔀</span> Trier les utilisateurs
                <small class="pattern-badge">Pattern Stratégie</small>
            </h2>
            <form method="POST" action="" class="sort-form">
                <input type="hidden" name="action" value="sort">
                <div class="sort-options">
                    <?php foreach ($strategies as $key => $strategy): ?>
                        <label class="radio-card <?= $key === $currentKey ? 'active' : '' ?>">
                            <input type="radio"
                                   name="strategy"
                                   value="<?= htmlspecialchars($key) ?>"
                                   <?= $key === $currentKey ? 'checked' : '' ?>>
                            <?= htmlspecialchars($strategy->getLabel()) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <button type="submit" class="btn btn-secondary">
                    ↕ Appliquer le tri
                </button>
            </form>
        </section>
        <?php
    }

    /**
     * Affiche la liste des utilisateurs sous forme de tableau.
     *
     * @param array $users   Liste des utilisateurs
     * @param array $stats   Statistiques d'âge
     */
    public function renderUserList(array $users, array $stats): void
    {
        ?>
        <section class="card">
            <h2 class="card-title">
                <span class="icon">📋</span>
                Liste des utilisateurs
                <span class="count-badge"><?= count($users) ?></span>
                <small class="pattern-badge">Pattern Observateur</small>
            </h2>

            <?php if (!empty($users)): ?>
                <!-- Statistiques -->
                <div class="stats-bar">
                    <div class="stat">
                        <span class="stat-label">Âge moyen</span>
                        <span class="stat-value"><?= $stats['avg'] ?> ans</span>
                    </div>
                    <div class="stat">
                        <span class="stat-label">Âge min</span>
                        <span class="stat-value"><?= $stats['min'] ?> ans</span>
                    </div>
                    <div class="stat">
                        <span class="stat-label">Âge max</span>
                        <span class="stat-value"><?= $stats['max'] ?> ans</span>
                    </div>
                </div>

                <!-- Tableau -->
                <div class="table-wrap">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nom</th>
                                <th>Âge</th>
                                <th>Ajouté le</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $i => $user): ?>
                                <tr>
                                    <td class="num"><?= $i + 1 ?></td>
                                    <td class="name">
                                        <span class="avatar">
                                            <?= mb_strtoupper(mb_substr($user['name'], 0, 1)) ?>
                                        </span>
                                        <?= $user['name'] ?>
                                    </td>
                                    <td>
                                        <span class="age-pill"><?= $user['age'] ?> ans</span>
                                    </td>
                                    <td class="date"><?= $user['createdAt'] ?></td>
                                    <td>
                                        <form method="POST" action=""
                                              onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                            <button type="submit" class="btn-del" title="Supprimer">🗑</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>
                <p class="empty">Aucun utilisateur pour l'instant. Ajoutez-en un ci-dessus !</p>
            <?php endif; ?>
        </section>
        <?php
    }

    /**
     * Affiche le schéma des design patterns utilisés.
     */
    public function renderPatternDiagram(): void
    {
        ?>

        <?php
    }
}
