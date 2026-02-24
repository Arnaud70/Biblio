-- ============================================
-- Base de données Bibliothèque en Ligne
-- Script de création complète
-- ============================================

DROP DATABASE IF EXISTS `library_db`;
CREATE DATABASE `library_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `library_db`;

-- ============================================
-- 1. Table CATEGORIES
-- ============================================
CREATE TABLE `categories` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. Table USERS
-- ============================================
CREATE TABLE `users` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `firstname` VARCHAR(50) NOT NULL,
  `lastname` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20),
  `address` TEXT,
  `city` VARCHAR(50),
  `postal_code` VARCHAR(10),
  `role` ENUM('user', 'admin') DEFAULT 'user',
  `status` ENUM('active', 'suspended', 'deleted') DEFAULT 'active',
  `profile_image` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_email` (`email`),
  INDEX `idx_role` (`role`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. Table BOOKS
-- ============================================
CREATE TABLE `books` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(100) NOT NULL,
  `isbn` VARCHAR(20) UNIQUE,
  `description` TEXT,
  `category_id` INT NOT NULL,
  `publisher` VARCHAR(100),
  `publication_year` YEAR,
  `pages` INT,
  `quantity` INT DEFAULT 1,
  `available_quantity` INT DEFAULT 1,
  `cover_image` VARCHAR(255),
  `status` ENUM('available', 'unavailable', 'archived') DEFAULT 'available',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT,
  INDEX `idx_title` (`title`),
  INDEX `idx_author` (`author`),
  INDEX `idx_isbn` (`isbn`),
  INDEX `idx_category` (`category_id`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 4. Table RESERVATIONS
-- ============================================
CREATE TABLE `reservations` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `book_id` INT NOT NULL,
  `reservation_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `start_date` DATE NOT NULL,
  `end_date` DATE NOT NULL,
  `status` ENUM('pending', 'confirmed', 'in_progress', 'returned', 'cancelled') DEFAULT 'pending',
  `return_date` DATE,
  `notes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`book_id`) REFERENCES `books`(`id`) ON DELETE CASCADE,
  INDEX `idx_user` (`user_id`),
  INDEX `idx_book` (`book_id`),
  INDEX `idx_status` (`status`),
  INDEX `idx_reservation_date` (`reservation_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 5. Table NEWS
-- ============================================
CREATE TABLE `news` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `content` LONGTEXT NOT NULL,
  `author_id` INT,
  `thumbnail` VARCHAR(255),
  `status` ENUM('published', 'draft', 'archived') DEFAULT 'draft',
  `published_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  INDEX `idx_status` (`status`),
  INDEX `idx_published_at` (`published_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 6. Table REVIEWS (Optionnel: Avis utilisateurs)
-- ============================================
CREATE TABLE `reviews` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `book_id` INT NOT NULL,
  `rating` INT CHECK (rating >= 1 AND rating <= 5),
  `comment` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`book_id`) REFERENCES `books`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_review` (`user_id`, `book_id`),
  INDEX `idx_book` (`book_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 7. Table ACTIVITY_LOGS (Audit trail)
-- ============================================
CREATE TABLE `activity_logs` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT,
  `action` VARCHAR(100) NOT NULL,
  `entity_type` VARCHAR(50),
  `entity_id` INT,
  `description` TEXT,
  `ip_address` VARCHAR(45),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  INDEX `idx_user` (`user_id`),
  INDEX `idx_created_at` (`created_at`),
  INDEX `idx_action` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Données de test - Catégories
-- ============================================
INSERT INTO `categories` (`name`, `description`) VALUES
('Fiction', 'Livres de fiction et littérature générale'),
('Sciences', 'Livres de sciences et technologie'),
('Histoire', 'Livres d\'histoire et géographie'),
('Biographie', 'Biographies et mémoires'),
('Développement Personnel', 'Livres de développement personnel et bien-être'),
('Jeunesse', 'Livres pour enfants et jeunesse'),
('Poésie', 'Recueils de poésie'),
('Philosophie', 'Livres de philosophie et réflexion');

-- ============================================
-- Données de test - Utilisateur Admin
-- ============================================
INSERT INTO `users` (`firstname`, `lastname`, `email`, `password`, `role`, `status`) VALUES
('Admin', 'Biblio', 'admin@library.local', '$2y$10$kBgyJS/V8BwqikSs./Ol/.5at1mcYWBoNFmowf19CYjj9wOmn2RkS', 'admin', 'active'),
('Jean', 'Dupont', 'jean.dupont@email.com', '$2y$10$kBgyJS/V8BwqikSs./Ol/.5at1mcYWBoNFmowf19CYjj9wOmn2RkS', 'user', 'active'),
('Marie', 'Martin', 'marie.martin@email.com', '$2y$10$kBgyJS/V8BwqikSs./Ol/.5at1mcYWBoNFmowf19CYjj9wOmn2RkS', 'user', 'active');

-- ============================================
-- Données de test - Livres
-- ============================================
INSERT INTO `books` (`title`, `author`, `isbn`, `description`, `category_id`, `publisher`, `publication_year`, `pages`, `quantity`, `available_quantity`) VALUES
('Le Seigneur des Anneaux', 'J.R.R. Tolkien', '978-2-253-04940-4', 'Une épopée fantastique incontournable', 1, 'Le Livre de Poche', 1954, 528, 3, 2),
('1984', 'George Orwell', '978-2-07-036822-8', 'Un roman dystopique perturbant', 1, 'Gallimard', 1949, 456, 2, 1),
('Le Comte de Monte Cristo', 'Alexandre Dumas', '978-2-253-06722-2', 'Un classique de l\'aventure et de la vengeance', 1, 'Le Livre de Poche', 1844, 672, 2, 2),
('Sapiens', 'Yuval Noah Harari', '978-2-226-32722-0', 'Une histoire de l\'humanité', 2, 'Robert Laffont', 2011, 512, 4, 3),
('L\'Univers en Expansion', 'Stephen Hawking', '978-2-253-08968-3', 'Les mystères de l\'espace', 2, 'Odile Jacob', 2002, 384, 2, 2),
('Les Misérables', 'Victor Hugo', '978-2-253-04695-3', 'Un chef-d\'œuvre de la littérature française', 1, 'Le Livre de Poche', 1862, 1464, 3, 2),
('Le Hobbit', 'J.R.R. Tolkien', '978-2-253-11903-7', 'Une aventure fantastique captivante', 1, 'Le Livre de Poche', 1937, 416, 2, 1),
('La Seconde Guerre Mondiale', 'Winston Churchill', '978-2-262-03500-1', 'Mémoires d\'un personnage clé de l\'histoire', 3, 'Fayard', 1948, 800, 1, 1);

-- ============================================
-- Données de test - Actualités
-- ============================================
INSERT INTO `news` (`title`, `content`, `author_id`, `status`, `published_at`) VALUES
('Bienvenue à la Bibliothèque en Ligne', 'Nous sommes heureux de vous accueillir sur notre nouvelle plateforme de gestion de bibliothèque. Découvrez notre catalogue complet et réservez vos livres préférés en quelques clics.', 1, 'published', NOW()),
('Nouvelle Collection Disponible', 'Nous venons d\'ajouter 50 nouveaux titres dans nos catégories Fiction et Sciences. Consultez notre catalogue pour découvrir les nouveautés!', 1, 'published', NOW());

-- ============================================
-- Index supplémentaires pour performance
-- ============================================
CREATE INDEX idx_books_created_at ON books(created_at);
CREATE INDEX idx_reservations_dates ON reservations(start_date, end_date);
CREATE INDEX idx_reviews_rating ON reviews(rating);
