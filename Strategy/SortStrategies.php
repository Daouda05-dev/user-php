<?php

require_once __DIR__ . '/SortStrategy.php';

/**
 * Stratégie : Tri par nom alphabétique (A → Z)
 */
class SortByName implements SortStrategy
{
    public function sort(array &$users): void
    {
        usort($users, fn($a, $b) => strcmp($a['name'], $b['name']));
    }

    public function getLabel(): string
    {
        return 'Nom (A → Z)';
    }
}

/**
 * Stratégie : Tri par nom alphabétique inversé (Z → A)
 */
class SortByNameDesc implements SortStrategy
{
    public function sort(array &$users): void
    {
        usort($users, fn($a, $b) => strcmp($b['name'], $a['name']));
    }

    public function getLabel(): string
    {
        return 'Nom (Z → A)';
    }
}

/**
 * Stratégie : Tri par âge croissant
 */
class SortByAge implements SortStrategy
{
    public function sort(array &$users): void
    {
        usort($users, fn($a, $b) => $a['age'] <=> $b['age']);
    }

    public function getLabel(): string
    {
        return 'Âge (croissant)';
    }
}

/**
 * Stratégie : Tri par âge décroissant
 */
class SortByAgeDesc implements SortStrategy
{
    public function sort(array &$users): void
    {
        usort($users, fn($a, $b) => $b['age'] <=> $a['age']);
    }

    public function getLabel(): string
    {
        return 'Âge (décroissant)';
    }
}
