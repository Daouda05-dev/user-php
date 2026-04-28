<?php

/**
 * Interface Observateur
 * Toute classe souhaitant être notifiée des changements doit implémenter cette interface.
 */
interface UserObserver
{
    /**
     * Méthode appelée automatiquement lors d'un changement dans le modèle.
     *
     * @param string $event  Le type d'événement : 'add', 'sort', 'delete'
     * @param array  $users  La liste mise à jour des utilisateurs
     */
    public function update(string $event, array $users): void;
}
