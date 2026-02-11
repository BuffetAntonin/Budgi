-- Création de la base de données
CREATE DATABASE IF NOT EXISTS budgie_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE budgie_db;

-- 1. Table des Utilisateurs
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL, -- Stocker le mot de passe haché (pas en clair !)
    subscription_plan ENUM('FREE', 'PREMIUM') DEFAULT 'FREE', -- Pour la gestion des abonnements
    role ENUM('USER', 'ADMIN') DEFAULT 'USER', -- Pour la page d'administration
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 2. Table des Comptes Bancaires
CREATE TABLE accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    short_name VARCHAR(50) NOT NULL, -- Ex: "Société Générale"
    description TEXT,
    creation_date DATE NOT NULL,
    interest_rate DECIMAL(5, 2) DEFAULT 0.00, -- Taux rémunération (ex: 1.70)
    tax_rate DECIMAL(5, 2) DEFAULT 0.00, -- Taux imposition (ex: 30.00)
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
-- 3. Table des Dépenses (Expenses)
CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    short_name VARCHAR(100) NOT NULL,
    description TEXT,
    amount DECIMAL(10, 2) NOT NULL, -- Toujours utiliser DECIMAL pour l'argent
    is_recurring BOOLEAN DEFAULT FALSE, -- Ponctuelle (FALSE) ou Récurrente (TRUE)
    recurrence_months INT DEFAULT NULL, -- NULL si ponctuel, sinon nombre de mois (ex: 1 ou 12)
    start_date DATE NOT NULL,
    end_date DATE NULL, -- Peut être NULL si indéfini
    FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE CASCADE
);

-- 4. Table des Revenus (Incomes)
CREATE TABLE incomes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    short_name VARCHAR(100) NOT NULL,
    description TEXT,
    amount DECIMAL(10, 2) NOT NULL,
    is_recurring BOOLEAN DEFAULT FALSE,
    recurrence_months INT DEFAULT NULL,
    start_date DATE NOT NULL,
    end_date DATE NULL,
    FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE CASCADE
);

-- 5. Table des Exceptions (Bonus)
-- Permet de modifier une dépense ou un revenu pour une période donnée
CREATE TABLE exceptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expense_id INT NULL, -- Lien vers dépense (peut être NULL)
    income_id INT NULL,  -- Lien vers revenu (peut être NULL)
    name VARCHAR(100) NOT NULL,
    description TEXT,
    new_amount DECIMAL(10, 2) NOT NULL, -- Le montant modifié
    start_date DATE NOT NULL,
    end_date DATE NULL,
    FOREIGN KEY (expense_id) REFERENCES expenses(id) ON DELETE CASCADE,
    FOREIGN KEY (income_id) REFERENCES incomes(id) ON DELETE CASCADE
);
-- 6. Table de Partage de Comptes (Bonus)
-- Gère qui a le droit de voir le compte de qui
CREATE TABLE account_shares (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    viewer_user_id INT NOT NULL, -- L'utilisateur qui reçoit l'invitation
    permission_level ENUM('READ_ONLY') DEFAULT 'READ_ONLY', -- Pour l'instant lecture seule
    FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE CASCADE,
    FOREIGN KEY (viewer_user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE(account_id, viewer_user_id) -- Évite de partager 2 fois le même compte à la même personne
);
