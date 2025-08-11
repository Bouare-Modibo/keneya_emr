-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 11 août 2025 à 21:56
-- Version du serveur : 8.2.0
-- Version de PHP : 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ci`
--

-- --------------------------------------------------------

--
-- Structure de la table `admissions`
--

DROP TABLE IF EXISTS `admissions`;
CREATE TABLE IF NOT EXISTS `admissions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_id` int NOT NULL,
  `user_id` int NOT NULL,
  `status` enum('admitted','discharged') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'admitted',
  `admission_days` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `admission_note` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `discharge_note` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `discharged_by` int DEFAULT NULL,
  `discharge_date` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `admissions`
--

INSERT INTO `admissions` (`id`, `patient_id`, `user_id`, `status`, `admission_days`, `admission_note`, `discharge_note`, `created_at`, `updated_at`, `discharged_by`, `discharge_date`) VALUES
(1, 1, 6, 'admitted', '2', NULL, NULL, '2025-04-09 14:48:16', '2025-04-09 14:48:16', NULL, NULL),
(2, 2, 5, 'admitted', '2', NULL, NULL, '2025-04-09 16:34:48', '2025-04-09 16:34:48', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `description` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `date` date NOT NULL,
  `app_time` time DEFAULT NULL,
  `doc_id` int NOT NULL,
  `patient_id` int NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `assigned_patients`
--

DROP TABLE IF EXISTS `assigned_patients`;
CREATE TABLE IF NOT EXISTS `assigned_patients` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` int NOT NULL,
  `patient_id` int NOT NULL,
  `user_id` int UNSIGNED DEFAULT NULL,
  `to_nurse` tinyint(1) DEFAULT NULL,
  `to_doctor` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nurse_id` int UNSIGNED DEFAULT NULL,
  `status` tinyint(1) NOT NULL,
  `seen_status` tinyint(1) NOT NULL,
  `nurse_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `doc_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `doc_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `assigned_patients`
--

INSERT INTO `assigned_patients` (`id`, `service_id`, `patient_id`, `user_id`, `to_nurse`, `to_doctor`, `created_at`, `updated_at`, `nurse_id`, `status`, `seen_status`, `nurse_name`, `doc_name`, `doc_id`) VALUES
(1, 1, 1, 3, 1, 1, '2025-04-09 14:39:42', '2025-04-09 14:40:37', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(2, 1, 2, 3, 1, 1, '2025-04-09 16:13:42', '2025-04-09 16:17:15', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(3, 10, 3, 3, 1, NULL, '2025-04-16 10:21:33', '2025-04-16 10:22:19', NULL, 1, 0, NULL, NULL, NULL),
(4, 1, 4, 3, 1, NULL, '2025-04-16 10:51:53', '2025-04-16 10:52:54', NULL, 1, 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `assigned_patient_doctors`
--

DROP TABLE IF EXISTS `assigned_patient_doctors`;
CREATE TABLE IF NOT EXISTS `assigned_patient_doctors` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` int NOT NULL,
  `patient_id` int NOT NULL,
  `user_id` int NOT NULL,
  `to_doctor` tinyint(1) NOT NULL,
  `vitals_record_id` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `doc_id` int NOT NULL,
  `seen_status` tinyint(1) DEFAULT NULL,
  `nurse_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `assigned_patient_doctors`
--

INSERT INTO `assigned_patient_doctors` (`id`, `service_id`, `patient_id`, `user_id`, `to_doctor`, `vitals_record_id`, `created_at`, `updated_at`, `doc_id`, `seen_status`, `nurse_name`) VALUES
(1, 1, 1, 5, 1, NULL, '2025-04-09 14:42:24', '2025-04-09 14:58:16', 6, 1, 'Nurse'),
(2, 1, 2, 5, 1, NULL, '2025-04-09 16:21:02', '2025-04-09 16:21:02', 6, 0, 'Nurse');

-- --------------------------------------------------------

--
-- Structure de la table `bills`
--

DROP TABLE IF EXISTS `bills`;
CREATE TABLE IF NOT EXISTS `bills` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` int NOT NULL,
  `patient_id` int NOT NULL,
  `user_id` int NOT NULL,
  `price` double(8,2) NOT NULL,
  `pay_status` tinyint(1) NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `delete_status` tinyint(1) NOT NULL,
  `payment_method` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `confirm_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `bills`
--

INSERT INTO `bills` (`id`, `service_id`, `patient_id`, `user_id`, `price`, `pay_status`, `quantity`, `delete_status`, `payment_method`, `created_at`, `updated_at`, `confirm_by`) VALUES
(1, 1, 1, 3, 2000.00, 1, 1, 0, 'Cash', '2025-04-09 14:39:42', '2025-04-09 14:40:37', NULL),
(2, 4, 1, 6, 2000.00, 1, 1, 0, 'Cash', '2025-04-09 14:49:46', '2025-04-09 14:50:13', NULL),
(3, 6, 1, 6, 1000.00, 1, 1, 0, 'Cash', '2025-04-09 14:49:46', '2025-04-09 14:50:00', NULL),
(4, 1, 2, 3, 2000.00, 1, 1, 0, 'Cash', '2025-04-09 16:13:42', '2025-04-09 16:17:15', NULL),
(5, 4, 2, 5, 2000.00, 1, 1, 0, 'Cash', '2025-04-09 16:41:09', '2025-04-09 16:42:07', NULL),
(6, 6, 2, 5, 1000.00, 1, 1, 0, 'Cash', '2025-04-09 16:41:09', '2025-04-09 16:41:38', NULL),
(7, 10, 3, 3, 1000.00, 1, 1, 0, 'Cash', '2025-04-16 10:21:33', '2025-04-16 10:22:19', NULL),
(8, 1, 4, 3, 2000.00, 1, 1, 0, 'Cash', '2025-04-16 10:51:53', '2025-04-16 10:52:54', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `bill_temps`
--

DROP TABLE IF EXISTS `bill_temps`;
CREATE TABLE IF NOT EXISTS `bill_temps` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_id` int NOT NULL,
  `user_id` int NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `bill_temps`
--

INSERT INTO `bill_temps` (`id`, `patient_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 1, '2025-04-09 14:49:46', '2025-04-09 14:39:42'),
(2, 2, 3, 1, '2025-04-09 16:41:09', '2025-04-09 16:13:42'),
(3, 3, 3, 1, '2025-04-16 10:21:33', '2025-04-16 10:21:33'),
(4, 4, 3, 1, '2025-04-16 10:51:53', '2025-04-16 10:51:53');

-- --------------------------------------------------------

--
-- Structure de la table `clinic_documents`
--

DROP TABLE IF EXISTS `clinic_documents`;
CREATE TABLE IF NOT EXISTS `clinic_documents` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_id` int NOT NULL,
  `user_id` int NOT NULL,
  `sysmptoms` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `clinic_exams` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `treatment_plans` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `direct_question` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `hypothese_diagnostic` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `diagnostic_retenu` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `suivi` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `clinic_documents`
--

INSERT INTO `clinic_documents` (`id`, `patient_id`, `user_id`, `sysmptoms`, `clinic_exams`, `treatment_plans`, `direct_question`, `created_at`, `updated_at`, `hypothese_diagnostic`, `diagnostic_retenu`, `suivi`) VALUES
(1, 1, 6, 'Motif ici', 'examen comp', 'plans', 'questions directe', '2025-04-09 14:46:50', '2025-04-09 14:46:50', 'Hypothese', 'retenu', 'Suivi'),
(2, 1, 6, 'azerty', 'azerty', 'azerty', 'azerty', '2025-04-09 14:47:42', '2025-04-09 14:47:42', 'azerty', 'azerty', 'azertyazertyazerty'),
(3, 2, 5, 'AA', 'AA', 'DDD', NULL, '2025-04-09 16:28:57', '2025-04-09 16:28:57', 'AA', 'E', 'TYYY');

-- --------------------------------------------------------

--
-- Structure de la table `dosage_forms`
--

DROP TABLE IF EXISTS `dosage_forms`;
CREATE TABLE IF NOT EXISTS `dosage_forms` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `dosage_forms`
--

INSERT INTO `dosage_forms` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Comprimé', '2023-12-23 19:50:34', '2025-04-15 21:31:19'),
(2, 'Sirop', '2023-12-23 19:50:57', '2023-12-23 19:50:57'),
(3, 'Ampoule', '2025-04-15 21:34:48', '2025-04-15 21:34:48'),
(4, 'Dispositif', '2025-04-15 21:35:08', '2025-04-15 21:35:08'),
(5, 'Flacon', '2025-04-15 21:35:19', '2025-04-15 21:35:19'),
(6, 'Gellule', '2025-04-15 21:35:29', '2025-04-15 21:35:29'),
(7, 'Paquet', '2025-04-15 21:35:39', '2025-04-15 21:35:39'),
(8, 'Plaquette', '2025-04-15 21:35:52', '2025-04-15 21:35:52'),
(9, 'Sachet', '2025-04-15 21:35:59', '2025-04-15 21:35:59'),
(10, 'Tube', '2025-04-15 21:36:07', '2025-04-15 21:36:07');

-- --------------------------------------------------------

--
-- Structure de la table `drugs_requests`
--

DROP TABLE IF EXISTS `drugs_requests`;
CREATE TABLE IF NOT EXISTS `drugs_requests` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `patient_id` int NOT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `delete_status` tinyint(1) DEFAULT NULL,
  `service_id` int NOT NULL,
  `drug_quantity` int NOT NULL,
  `dosage` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `payment_method` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `drug_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `ordonnance_drug_id` int NOT NULL,
  `total_price` decimal(20,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `drugs_requests`
--

INSERT INTO `drugs_requests` (`id`, `user_id`, `patient_id`, `status`, `delete_status`, `service_id`, `drug_quantity`, `dosage`, `payment_method`, `created_at`, `updated_at`, `drug_name`, `ordonnance_drug_id`, `total_price`) VALUES
(3, 6, 2, NULL, NULL, 1, 4, '3xJour', NULL, '2025-04-16 00:21:20', '2025-04-16 00:21:20', 'Paracetamol', 6, 8000.00),
(4, 6, 2, NULL, NULL, 3, 60, '2xJour 1 moi', NULL, '2025-04-16 00:21:20', '2025-04-16 00:21:20', 'Revolade 50mg comprimé', 6, 30000.00),
(5, 6, 2, NULL, NULL, 2, 1, '2xFois par jour', NULL, '2025-04-16 00:27:36', '2025-04-16 00:27:36', 'Paracetamol Sirop', 7, 5000.00),
(6, 6, 2, NULL, NULL, 3, 60, '2xFois par jour', NULL, '2025-04-16 00:27:36', '2025-04-16 00:27:36', 'Revolade 50mg comprimé', 7, 30000.00),
(7, 6, 2, NULL, NULL, 1, 4, '2xFoispar jour', NULL, '2025-04-16 00:27:36', '2025-04-16 00:27:36', 'Paracetamol', 7, 8000.00),
(8, 6, 1, NULL, NULL, 1, 5, 'cccc', NULL, '2025-04-16 00:37:02', '2025-04-16 00:37:02', 'Paracetamol', 8, 10000.00),
(9, 6, 1, NULL, NULL, 3, 80, 'bbbbb', NULL, '2025-04-16 00:37:02', '2025-04-16 00:37:02', 'Revolade 50mg comprimé', 8, 40000.00),
(10, 6, 1, NULL, NULL, 2, 1, 'pppp', NULL, '2025-04-16 00:37:02', '2025-04-16 00:37:02', 'Paracetamol Sirop', 8, 5000.00),
(11, 5, 3, NULL, NULL, 4, 2, '2xjour 1mois', NULL, '2025-04-16 10:24:52', '2025-04-16 10:24:52', 'test sirop', 9, 5000.00),
(12, 5, 3, NULL, NULL, 2, 3, '2xjour 1mois', NULL, '2025-04-16 10:24:52', '2025-04-16 10:24:52', 'Paracetamol Sirop', 9, 15000.00);

-- --------------------------------------------------------

--
-- Structure de la table `drugs_temps`
--

DROP TABLE IF EXISTS `drugs_temps`;
CREATE TABLE IF NOT EXISTS `drugs_temps` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `patient_id` int DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `service_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE IF NOT EXISTS `expenses` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `amount` decimal(30,2) NOT NULL,
  `category` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb3_unicode_ci NOT NULL,
  `delete_status` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `expenses`
--

INSERT INTO `expenses` (`id`, `user_id`, `amount`, `category`, `description`, `delete_status`, `created_at`, `updated_at`) VALUES
(1, 1, 10000.00, 'Non Renouvelable', 'Achat Carburant', 0, '2025-04-12 23:14:56', '2025-04-12 23:14:56'),
(2, 1, 2000.00, 'Non Renouvelable', 'Achat d\'eau', 0, '2025-04-12 23:16:17', '2025-04-12 23:16:17'),
(3, 1, 20000.00, 'Renouvelable', 'Achat de medicament', 0, '2025-04-12 23:34:05', '2025-04-12 23:51:52'),
(4, 1, 2000.00, 'Non Renouvelable', 'Achat de forfait internet', 0, '2025-04-12 23:51:07', '2025-04-13 01:00:18'),
(5, 1, 20000.00, 'Renouvelable', 'Bon Medoc', 0, '2025-04-14 15:33:13', '2025-04-14 15:33:13'),
(6, 1, 250000.00, 'Autre', 'Salaire', 0, '2025-04-14 15:34:08', '2025-04-14 15:34:08');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `lab_requests`
--

DROP TABLE IF EXISTS `lab_requests`;
CREATE TABLE IF NOT EXISTS `lab_requests` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_id` int NOT NULL,
  `user_id` int NOT NULL,
  `service_id` int NOT NULL,
  `bill_id` bigint UNSIGNED DEFAULT NULL,
  `status` tinyint(1) NOT NULL,
  `delete_status` tinyint(1) NOT NULL,
  `payment_method` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `upload_status` tinyint(1) NOT NULL,
  `pending_status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `lab_requests`
--

INSERT INTO `lab_requests` (`id`, `patient_id`, `user_id`, `service_id`, `bill_id`, `status`, `delete_status`, `payment_method`, `upload_status`, `pending_status`, `created_at`, `updated_at`) VALUES
(30, 1, 6, 4, 2, 1, 0, 'Cash', 1, 0, '2025-04-09 14:49:46', '2025-04-09 14:51:08'),
(31, 1, 6, 6, 3, 1, 0, 'Cash', 0, 0, '2025-04-09 14:49:46', '2025-04-09 14:50:00'),
(32, 2, 5, 4, 5, 1, 0, 'Cash', 0, 0, '2025-04-09 16:41:09', '2025-04-09 16:42:07'),
(33, 2, 5, 6, 6, 1, 0, 'Cash', 0, 0, '2025-04-09 16:41:09', '2025-04-09 16:41:38');

-- --------------------------------------------------------

--
-- Structure de la table `lab_results`
--

DROP TABLE IF EXISTS `lab_results`;
CREATE TABLE IF NOT EXISTS `lab_results` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `lab_request_id` bigint UNSIGNED NOT NULL,
  `patient_id` int NOT NULL,
  `user_id` int NOT NULL,
  `service_id` int NOT NULL,
  `file_path` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lab_results_lab_request_id_foreign` (`lab_request_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `lab_results`
--

INSERT INTO `lab_results` (`id`, `lab_request_id`, `patient_id`, `user_id`, `service_id`, `file_path`, `created_at`, `updated_at`) VALUES
(1, 30, 1, 11, 4, 'uploads/tolTVjhhuIzJo4V2O8gh8BZQTmfTGm7sjcvtd2at.pdf', '2025-04-09 14:51:08', '2025-04-09 14:51:08');

-- --------------------------------------------------------

--
-- Structure de la table `lab_temps`
--

DROP TABLE IF EXISTS `lab_temps`;
CREATE TABLE IF NOT EXISTS `lab_temps` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_id` int NOT NULL,
  `user_id` int NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `lab_temps`
--

INSERT INTO `lab_temps` (`id`, `patient_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 0, '2025-04-09 14:49:46', '2025-04-09 14:49:46'),
(2, 2, 5, 0, '2025-04-09 16:41:09', '2025-04-09 16:41:09');

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2023_02_02_162513_create_patients_table', 1),
(7, '2023_02_02_163737_create_services_table', 1),
(8, '2023_02_02_170625_create_service_categories_table', 1),
(9, '2023_02_03_200239_create_bills_table', 1),
(10, '2023_02_03_200415_create_assigned_patients_table', 1),
(11, '2023_02_11_135658_add_patient_no_patient_table', 1),
(12, '2023_02_11_143302_add_gender_to_patients_table', 1),
(13, '2023_02_12_141812_create_assigned_patient_doctors_table', 1),
(14, '2023_02_12_150011_create_bill_temps_table', 1),
(15, '2023_04_18_225729_create_roles_table', 1),
(16, '2023_05_04_150006_add_assurance_type_and_ass_card_no_to_patients', 1),
(17, '2023_05_04_151928_make_nullable_patients', 1),
(18, '2023_05_05_004339_add_fields_to_assigned_patients', 1),
(19, '2023_05_05_011526_add_fields2_to_assigned_patients', 1),
(20, '2023_05_05_014033_add_dob_patients', 1),
(21, '2023_05_05_143234_create_vital_signs_table', 1),
(22, '2023_05_05_163032_add_fields_to_vital_signs', 1),
(23, '2023_05_06_181348_change_fields_datatype_assigned_patients', 1),
(24, '2023_05_07_134342_change_fields_datatype', 1),
(25, '2023_05_07_151112_add_fields_assigned_patientsdoc', 1),
(26, '2023_05_07_151212_add_fields_bills', 1),
(27, '2023_05_07_154552_nurse_id_assigned_patients', 1),
(28, '2023_05_07_161611_makenull_assigned_patient_doctors', 1),
(29, '2023_05_07_180441_create_appointments_table', 1),
(30, '2023_05_08_105852_makenull__appt', 1),
(31, '2023_05_08_132637_add_to__appt', 1),
(32, '2023_05_18_170528_create_admissions_table', 1),
(33, '2023_05_22_171321_make_2f_nullable_admissions', 1),
(34, '2023_05_22_181134_add_dis_by_nullable_admissions', 1),
(35, '2023_05_23_004102_create_clinic_documents_table', 1),
(36, '2023_05_30_110356_create_pharmacy_inventories_table', 1),
(37, '2023_05_30_115430_create_dosage_forms_table', 1),
(38, '2023_05_31_134949_add_dosage_form_id_to_users_table', 1),
(39, '2023_06_01_152406_create_drugs_requests_table', 1),
(40, '2023_06_01_154600_create_drugs_temps_table', 1),
(41, '2023_06_02_150845_add_drug_name_form_id_to_drugs_requests', 1),
(42, '2023_11_21_001249_add_fields_to_patients', 1),
(43, '2023_12_05_204328_change_field_type_in_roles_table', 2),
(44, '2023_12_06_180436_add_fields_to_clinic_documents_table', 3),
(45, '2023_12_21_002921_create_out_side_pres_table', 4),
(46, '2023_12_21_150815_create_lab_requests_table', 5),
(47, '2023_12_21_150922_create_lab_temps_table', 5),
(48, '2024_06_04_223840_create_insurance_types_table', 6),
(49, '2024_06_04_224038_create_insurance_services_table', 6),
(50, '2024_07_16_130045_create_lab_results_table', 7),
(54, '2024_07_31_165302_add_bill_id_to_lab_requests_table', 8),
(55, '2024_08_01_192202_add_speciality_to_users_table', 8),
(56, '2024_08_01_211335_add_discharge_date_to_admissions_table', 9),
(57, '2024_08_07_161206_create_payment_types_table', 10),
(58, '2024_08_07_161232_create_payment_services_table', 10),
(60, '2024_08_07_161658_create_services_table', 11),
(61, '2025_04_12_222226_create_expenses_table', 12),
(62, '2025_04_13_003832_add_delete_status_to_expenses_table', 13),
(63, '2025_04_15_211343_remove_column_name_from_pharmacy_inventories', 14),
(64, '2025_04_15_211706_make_column_required_from_pharmacy_inventories', 15),
(65, '2025_04_15_212536_make_column_required2_from_pharmacy_inventories', 16),
(66, '2025_04_15_213205_add_dosage_form_id_to_pharmacy_inventories', 17),
(67, '2025_04_15_215734_make_column_required3_from_drugs_requests', 18),
(68, '2025_04_15_220111_make_column_required4_from_pharmacy_inventories', 18),
(69, '2025_04_15_220836_create_ordonnance_drugs_table', 19),
(70, '2025_04_15_220939_create_ordonnance_drug_drug_requests_table', 19),
(71, '2025_04_15_230529_add_fields_to_drugs_requests', 20),
(72, '2025_04_15_235320_add_fields_to_ordonnance_drugs', 21);

-- --------------------------------------------------------

--
-- Structure de la table `ordonnance_drugs`
--

DROP TABLE IF EXISTS `ordonnance_drugs`;
CREATE TABLE IF NOT EXISTS `ordonnance_drugs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `total` decimal(20,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `patient_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `ordonnance_drugs`
--

INSERT INTO `ordonnance_drugs` (`id`, `user_id`, `name`, `total`, `created_at`, `updated_at`, `patient_id`) VALUES
(5, 6, 'Ordonnance-No5', 36000.00, '2025-04-15 23:32:41', '2025-04-15 23:32:41', 2),
(6, 6, 'Ordonnance-No6', 38000.00, '2025-04-16 00:21:20', '2025-04-16 00:21:20', 2),
(7, 6, 'Ordonnance-No7', 43000.00, '2025-04-16 00:27:36', '2025-04-16 00:27:36', 2),
(8, 6, 'Ordonnance-No8', 55000.00, '2025-04-16 00:37:02', '2025-04-16 00:37:02', 1),
(9, 5, 'Ordonnance-No9', 20000.00, '2025-04-16 10:24:52', '2025-04-16 10:24:52', 3);

-- --------------------------------------------------------

--
-- Structure de la table `out_side_pres`
--

DROP TABLE IF EXISTS `out_side_pres`;
CREATE TABLE IF NOT EXISTS `out_side_pres` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `patient_id` int NOT NULL,
  `delete_status` tinyint(1) NOT NULL,
  `content` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `out_side_pres`
--

INSERT INTO `out_side_pres` (`id`, `user_id`, `patient_id`, `delete_status`, `content`, `created_at`, `updated_at`) VALUES
(1, 6, 1, 0, 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa\r\n\r\nbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb\r\n\r\nccccccccccccccccccccccccccccccccccccccccccccccccccc\r\n\r\nddddddddddddddddddddddddddddddddddddddddddd\r\n\r\neeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeee\r\n\r\nXXX', '2023-12-21 02:32:16', '2023-12-21 02:32:16'),
(2, 6, 1, 0, 'cv', '2023-12-21 04:05:27', '2023-12-21 04:05:27'),
(3, 6, 3, 0, 'HDJDJD  GIH', '2023-12-30 17:43:05', '2023-12-30 17:43:05'),
(4, 6, 2, 0, 'fjgjjjf\r\nbkb,k\r\nvv', '2024-02-18 14:43:39', '2024-02-18 14:43:39'),
(5, 6, 2, 0, 'gghhh\r\nppp\r\np', '2024-03-11 16:55:07', '2024-03-11 16:55:07'),
(6, 6, 9, 0, 'azz\r\na\r\naeea\r\nd\r\nd', '2024-05-03 15:11:38', '2024-05-03 15:11:38'),
(7, 6, 11, 0, 'AZERTY\r\n\r\nA\r\nZERTR\r\nT', '2024-06-05 14:01:22', '2024-06-05 14:01:22'),
(8, 6, 11, 0, 'ioijirfn 1 par \r\npara 1 par jour', '2024-08-01 15:02:14', '2024-08-01 15:02:14');

-- --------------------------------------------------------

--
-- Structure de la table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `patients`
--

DROP TABLE IF EXISTS `patients`;
CREATE TABLE IF NOT EXISTS `patients` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `fname` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `lname` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `number` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `urgent_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `urgent_number` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `assign_status` tinyint(1) NOT NULL,
  `payment_method` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `patient_no` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `insurance_type` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `insurance_cardno` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `date_ob` date DEFAULT NULL,
  `age` int DEFAULT NULL,
  `lifestatus` tinyint(1) NOT NULL DEFAULT '1',
  `arrivalmode` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'self',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `patients`
--

INSERT INTO `patients` (`id`, `fname`, `lname`, `number`, `email`, `address`, `urgent_name`, `urgent_number`, `assign_status`, `payment_method`, `created_at`, `updated_at`, `patient_no`, `gender`, `insurance_type`, `insurance_cardno`, `date_ob`, `age`, `lifestatus`, `arrivalmode`) VALUES
(1, 'MODIBO', 'BOUARE', '74264515', 'modibob42@gmail.com', 'Accra, Ghana', 'Van Van', '77779292', 1, 'Cash', '2025-04-09 14:39:21', '2025-04-09 14:39:21', 'MBEMR0001', 'Homme', 'NONE', 'NONE', '1998-12-19', 26, 1, 'self'),
(2, 'Makan', 'Diallo', '74264515', 'modibob42@gmail.com', 'Accra, Ghana', 'MODIBO BOUARE', '77772123', 1, 'Cash', '2025-04-09 16:09:10', '2025-04-09 16:09:10', 'MBEMR0002', 'Homme', 'NONE', 'NONE', '2021-01-01', 4, 1, 'self'),
(3, 'Ali', 'Bongo', '74264515', 'modibob42@gmail.com', 'Accra, Ghana', 'MODIBO BOUARE', '77777', 1, 'Cash', '2025-04-16 10:21:15', '2025-04-16 10:21:15', 'MBEMR0003', 'Homme', 'NONE', 'NONE', '2023-01-01', 2, 1, 'self'),
(4, 'Mamadou', 'Kouya', '74264515', 'modibob42@gmail.com', 'Accra, Ghana', 'MODIBO BOUARE', '7777777', 1, 'Cash', '2025-04-16 10:51:20', '2025-04-16 10:51:20', 'MBEMR0004', 'Homme', 'NONE', 'NONE', '2000-01-01', 25, 1, 'self');

-- --------------------------------------------------------

--
-- Structure de la table `payment_services`
--

DROP TABLE IF EXISTS `payment_services`;
CREATE TABLE IF NOT EXISTS `payment_services` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `payment_type_id` bigint UNSIGNED NOT NULL,
  `service_id` bigint UNSIGNED NOT NULL,
  `price` double(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `payment_services`
--

INSERT INTO `payment_services` (`id`, `payment_type_id`, `service_id`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2000.00, NULL, NULL),
(2, 1, 2, 3000.00, NULL, NULL),
(3, 1, 3, 5000.00, NULL, NULL),
(4, 1, 4, 2000.00, NULL, NULL),
(5, 1, 5, 1500.00, NULL, NULL),
(6, 1, 6, 1000.00, NULL, NULL),
(7, 1, 7, 5000.00, NULL, NULL),
(8, 2, 1, 600.00, NULL, NULL),
(9, 2, 2, 1000.00, '2025-04-13 02:07:20', '2025-04-13 02:07:20'),
(10, 1, 10, 1000.00, '2025-04-14 15:10:00', '2025-04-14 15:10:00'),
(11, 1, 9, 20000.00, '2025-04-14 15:10:18', '2025-04-15 22:25:37');

-- --------------------------------------------------------

--
-- Structure de la table `payment_types`
--

DROP TABLE IF EXISTS `payment_types`;
CREATE TABLE IF NOT EXISTS `payment_types` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payment_types_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `payment_types`
--

INSERT INTO `payment_types` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Cash', '2024-08-07 16:45:23', '2024-08-07 16:45:23'),
(2, 'AMO', '2024-08-07 16:47:02', '2024-08-07 16:47:02');

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `pharmacy_inventories`
--

DROP TABLE IF EXISTS `pharmacy_inventories`;
CREATE TABLE IF NOT EXISTS `pharmacy_inventories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `item_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `quantity` int NOT NULL,
  `manufacture_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `minimum_stock` int NOT NULL,
  `item_location` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `category` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `expiry_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `delete_status` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'false',
  `dosage_form_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `pharmacy_inventories`
--

INSERT INTO `pharmacy_inventories` (`id`, `user_id`, `item_name`, `price`, `selling_price`, `quantity`, `manufacture_name`, `minimum_stock`, `item_location`, `category`, `expiry_date`, `created_at`, `updated_at`, `delete_status`, `dosage_form_id`) VALUES
(1, 9, 'Paracetamol', 1500.00, 2000.00, 284, NULL, 29, NULL, 'ct', '2028-12-31', '2025-04-15 21:44:19', '2025-04-16 00:37:02', 'false', 8),
(2, 9, 'Paracetamol Sirop', 3000.00, 5000.00, 115, NULL, 10, NULL, 'ct', '2028-12-31', '2025-04-15 21:44:54', '2025-04-16 10:24:52', 'false', 2),
(3, 9, 'Revolade 50mg comprimé', 200.00, 500.00, 2740, NULL, 299, NULL, 'ct', '2029-12-31', '2025-04-15 21:51:27', '2025-04-16 00:37:02', 'false', 1),
(4, 9, 'test sirop', 1500.00, 2500.00, 18, NULL, 5, NULL, 'ct', '2027-12-31', '2025-04-16 10:18:46', '2025-04-16 10:24:52', 'false', 2);

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '2023-12-05 20:46:01', '2023-12-05 20:46:01'),
(2, 'Docteur', '2023-12-05 20:46:15', '2023-12-05 20:46:15'),
(3, 'Infirmier / Infirmière', '2023-12-05 20:46:34', '2023-12-05 20:46:34'),
(4, 'Caissier', '2023-12-05 20:47:02', '2023-12-05 20:47:02'),
(5, 'Réceptioniste', '2023-12-05 20:47:24', '2023-12-05 20:47:24'),
(6, 'Pharmacien', '2023-12-23 19:45:13', '2023-12-23 19:45:13'),
(7, 'Technicien / Technicienne laboratoire', '2024-05-13 21:40:37', '2024-05-13 21:40:37');

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

DROP TABLE IF EXISTS `services`;
CREATE TABLE IF NOT EXISTS `services` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_cat_id` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `services`
--

INSERT INTO `services` (`id`, `service_cat_id`, `name`, `created_at`, `updated_at`) VALUES
(1, '1', 'Consultation Générale', '2024-08-07 16:27:47', '2024-08-07 16:27:47'),
(2, '1', 'Pédiatrie', '2024-08-07 16:28:31', '2024-08-07 16:28:31'),
(3, '1', 'Gynécologie et Obstétrique', '2024-08-07 16:28:48', '2024-08-07 16:28:48'),
(4, '2', 'Test paludisme', '2024-08-07 16:31:12', '2024-08-07 16:31:12'),
(5, '2', 'Test de grossesse', '2024-08-07 16:31:51', '2024-08-07 16:31:51'),
(6, '2', 'Test sanguin', '2024-08-07 16:33:03', '2024-08-07 16:33:03'),
(8, '3', 'Hospitalisation', '2025-04-13 00:58:04', '2025-04-13 00:58:04'),
(9, '1', 'Accouchement', '2025-04-14 14:57:41', '2025-04-14 14:57:41'),
(10, '1', 'Consultation Prénantale', '2025-04-14 14:59:09', '2025-04-14 14:59:09');

-- --------------------------------------------------------

--
-- Structure de la table `service_categories`
--

DROP TABLE IF EXISTS `service_categories`;
CREATE TABLE IF NOT EXISTS `service_categories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `cat_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `service_categories`
--

INSERT INTO `service_categories` (`id`, `cat_name`, `created_at`, `updated_at`) VALUES
(1, 'Service Generale', '2023-12-05 20:34:46', '2025-04-14 15:01:34'),
(2, 'Service Laboratoire', '2023-12-21 14:43:38', '2025-04-14 15:01:47'),
(3, 'Hospitalisation', '2024-08-01 20:47:42', '2024-08-01 20:47:42');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `user_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `speciality` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `two_factor_secret` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `two_factor_recovery_codes` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `role_id`, `user_name`, `name`, `speciality`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 'Bouare', 'Bouare Modiboad', NULL, 'v@admin.com', NULL, '$2y$10$KCoUikkrdKb12gjw3xTwr.i4ytrKyEGkeZkNIZEARjlu0MZN2yRna', NULL, NULL, NULL, NULL, NULL, NULL),
(3, 5, 'Receptionist', 'Receptionist Name', NULL, 'receptionist@v', NULL, '$2y$10$LLX3lXOojO7oeSrbWzjoge8SWfDd5BJummIvLs0m3B5gDrdgImcw.', NULL, NULL, NULL, NULL, NULL, NULL),
(4, 4, 'Cashier', 'Ali Coulou', NULL, 'cashier@v', NULL, '$2y$10$5/dhsE/DM67r6kgQpIvbKuc7dMSqktd.iUpH/MAR/cbGBCRNWymZ6', NULL, NULL, NULL, NULL, NULL, NULL),
(5, 3, 'Nurse', 'Nurse', NULL, 'nurse@v', NULL, '$2y$10$WgNZyuOgAwCKC8NgvOQgteJwaTEduVLnvR.QmY3oOZ98WwuQPRy0u', NULL, NULL, NULL, NULL, NULL, NULL),
(6, 2, 'Bouare', 'Test Docteur', 'Médecin Interniste', 'docteur@v', NULL, '$2y$10$AEeciKVx3tv0y7qS4joRPeIYAt.M4lE3kMy9rJ596y6sWqv4JTtAe', NULL, NULL, NULL, NULL, NULL, NULL),
(8, 2, 'Bouare doc2', 'Dr. Bouare', 'Pédiatre', 'newdoc@v', NULL, '$2y$10$AEeciKVx3tv0y7qS4joRPeIYAt.M4lE3kMy9rJ596y6sWqv4JTtAe', NULL, NULL, NULL, NULL, NULL, NULL),
(9, 6, 'store', 'Store Manager', NULL, 'store@v', NULL, '$2y$10$AEeciKVx3tv0y7qS4joRPeIYAt.M4lE3kMy9rJ596y6sWqv4JTtAe', NULL, NULL, NULL, NULL, NULL, NULL),
(10, 6, 'pharmacien', 'Pharmacien', NULL, 'pharma@v', NULL, '$2y$10$lavDpJKQQKiIYOBZL1QEn.Xm2A32K.xpfWPEEy988AD3BDaSW1ZZm', NULL, NULL, NULL, NULL, '2023-12-23 19:47:55', '2023-12-23 19:47:55'),
(11, 7, 'laborantin', 'Laborantin Coulou', NULL, 'lab@v', NULL, '$2y$10$gwXHxhS8H6zrD3YhHsgLK.KTqDVeEX925J5NclHdMXgNGlayk1gMi', NULL, NULL, NULL, NULL, '2024-05-13 21:42:42', '2024-05-13 21:42:42'),
(12, 2, 'dr adama', 'Adama Coulibaly', 'Cardiologue', 'nos@v', NULL, '$2y$10$Md4Jnn9dtC2lcn3uvC6BkukCQK/8qp5HRfAVbJ3czS9Ki9yaRGx3q', NULL, NULL, NULL, NULL, '2024-08-01 20:12:10', '2024-08-01 20:12:10'),
(13, 2, 'Dr Amina', 'Amina Traore', 'Gynécologue', 'amina@v', NULL, '$2y$10$6UFjlHVkCnjenvj2qJOaDOuKYBWTC4wXZ25MTe.6vsMlbagBYp4Lm', NULL, NULL, NULL, NULL, '2024-08-01 20:16:42', '2024-08-01 20:16:42');

-- --------------------------------------------------------

--
-- Structure de la table `vital_signs`
--

DROP TABLE IF EXISTS `vital_signs`;
CREATE TABLE IF NOT EXISTS `vital_signs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `pulse` int DEFAULT NULL,
  `temperature` int DEFAULT NULL,
  `respiratory_rate` int DEFAULT NULL,
  `saturation` int DEFAULT NULL,
  `blood_pressure` int DEFAULT NULL,
  `blood_sugar` int DEFAULT NULL,
  `weight` int DEFAULT NULL,
  `height` int DEFAULT NULL,
  `complain` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `patient_id` int NOT NULL,
  `user_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `vital_signs`
--

INSERT INTO `vital_signs` (`id`, `pulse`, `temperature`, `respiratory_rate`, `saturation`, `blood_pressure`, `blood_sugar`, `weight`, `height`, `complain`, `created_at`, `updated_at`, `patient_id`, `user_id`) VALUES
(1, 7, 37, 11, 66, 8, NULL, 64, NULL, 'He is not ok', '2025-04-09 14:41:34', '2025-04-09 14:41:34', 1, 5),
(2, 78, 37, 25, 100, 128, NULL, 78, NULL, NULL, '2025-04-09 16:19:31', '2025-04-09 16:19:31', 2, 5),
(3, 66, 37, 11, 66, 8, NULL, 64, NULL, NULL, '2025-04-16 10:22:54', '2025-04-16 10:22:54', 3, 5);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `lab_results`
--
ALTER TABLE `lab_results`
  ADD CONSTRAINT `lab_results_lab_request_id_foreign` FOREIGN KEY (`lab_request_id`) REFERENCES `lab_requests` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
