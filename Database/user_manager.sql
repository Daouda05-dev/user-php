-- ============================================================
-- FICHIER SQL — Gestion des Utilisateurs
-- À exécuter UNE SEULE FOIS dans phpMyAdmin ou MySQL CLI
-- ============================================================

-- 1. Créer la base de données
CREATE DATABASE IF NOT EXISTS user_manager
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- 2. Sélectionner la base
USE user_manager;

-- 3. Créer la table des utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id         VARCHAR(40)  NOT NULL PRIMARY KEY,        -- identifiant unique (uniqid)
    name       VARCHAR(80)  NOT NULL,                    -- nom de l'utilisateur
    age        TINYINT UNSIGNED NOT NULL,                -- âge (0-150)
    created_at DATETIME     NOT NULL DEFAULT NOW()       -- date d'ajout
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Données de démonstration
INSERT INTO users (id, name, age, created_at) VALUES
    (CONCAT('u_', UUID()), 'Alice Martin',  28, NOW()),
    (CONCAT('u_', UUID()), 'Bob Dupont',    35, NOW()),
    (CONCAT('u_', UUID()), 'Claire Leroy',  22, NOW()),
    (CONCAT('u_', UUID()), 'David Moreau',  41, NOW()),
    (CONCAT('u_', UUID()), 'Emma Bernard',  19, NOW());
