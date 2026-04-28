<?php

/**
 * Interface Stratégie de tri
 * Définit le contrat que toute stratégie de tri doit respecter.
 */
interface SortStrategy
{
    /**
     * Trie le tableau d'utilisateurs passé par référence.
     *
     * @param array $users Tableau des utilisateurs à trier (modifié en place)
     */
    public function sort(array &$users): void;

    /**
     * Retourne le libellé lisible de la stratégie (pour l'affichage).
     */
    public function getLabel(): string;
}
