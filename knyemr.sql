-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 11 août 2025 à 21:55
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
-- Base de données : `knyemr`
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
  `status` enum('admitted','discharged') COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'admitted',
  `admission_days` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `admission_note` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `discharge_note` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `discharged_by` int DEFAULT NULL,
  `discharge_date` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `admissions`
--

INSERT INTO `admissions` (`id`, `patient_id`, `user_id`, `status`, `admission_days`, `admission_note`, `discharge_note`, `created_at`, `updated_at`, `discharged_by`, `discharge_date`) VALUES
(1, 1, 6, 'discharged', '12', 'Note for admission', 'free', '2023-12-06 21:51:43', '2023-12-06 21:51:43', 6, NULL),
(2, 1, 6, 'discharged', '2', 'Un peu faible', 'ça va now', '2023-12-06 22:01:57', '2023-12-06 22:01:57', 6, NULL),
(3, 3, 6, 'discharged', '7', 'LE PA', 'HDHDH', '2023-12-30 17:40:11', '2023-12-30 17:40:11', 6, NULL),
(4, 3, 6, 'discharged', '12', NULL, NULL, '2024-01-17 21:46:16', '2024-01-17 21:46:16', 6, NULL),
(5, 3, 6, 'admitted', '12', 'Hello Note', NULL, '2024-01-17 21:46:58', '2024-01-17 21:46:58', NULL, NULL),
(6, 9, 6, 'discharged', '10', 'AZERT', 'IL VA', '2024-05-03 15:09:17', '2024-05-03 15:09:17', 6, NULL),
(7, 11, 6, 'discharged', '5', 'IRRIIR', NULL, '2024-06-05 13:58:46', '2024-06-05 13:58:46', 6, NULL),
(8, 11, 6, 'discharged', '7', NULL, NULL, '2024-06-05 13:59:15', '2024-06-05 13:59:15', 6, NULL),
(9, 11, 6, 'discharged', '2', NULL, NULL, '2024-08-01 15:00:17', '2024-08-01 21:51:10', 6, '2024-08-01 23:59:59');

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `appointments`
--

INSERT INTO `appointments` (`id`, `description`, `date`, `app_time`, `doc_id`, `patient_id`, `status`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'AZERTY', '2024-01-18', '21:47:00', 6, 3, 1, '2024-01-17 21:47:57', '2024-01-17 21:47:57', NULL),
(2, NULL, '2024-06-06', NULL, 6, 9, 1, '2024-06-03 18:02:14', '2024-06-03 18:02:14', NULL),
(3, NULL, '2024-05-29', NULL, 6, 8, 1, '2024-06-03 18:02:31', '2024-06-03 18:02:31', NULL),
(4, 'NOTE NN', '2024-06-21', '00:00:11', 6, 11, 1, '2024-06-05 13:54:15', '2024-06-05 13:54:15', NULL);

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
  `nurse_name` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `doc_name` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `doc_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `assigned_patients`
--

INSERT INTO `assigned_patients` (`id`, `service_id`, `patient_id`, `user_id`, `to_nurse`, `to_doctor`, `created_at`, `updated_at`, `nurse_id`, `status`, `seen_status`, `nurse_name`, `doc_name`, `doc_id`) VALUES
(1, 1, 1, 3, 1, 1, '2023-12-05 21:08:56', '2023-12-05 21:39:14', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(2, 2, 1, 3, 1, NULL, '2023-12-06 00:34:53', '2023-12-06 00:35:16', NULL, 1, 0, NULL, NULL, NULL),
(3, 1, 2, 3, 1, NULL, '2023-12-06 00:38:50', '2023-12-06 00:38:50', NULL, 1, 0, NULL, NULL, NULL),
(4, 1, 2, 3, 1, 1, '2023-12-24 20:51:35', '2023-12-24 20:51:35', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(5, 1, 3, 3, 1, 1, '2023-12-28 11:37:13', '2023-12-28 11:38:57', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(6, 1, 3, 3, 1, NULL, '2023-12-28 19:23:55', '2023-12-28 19:29:44', NULL, 1, 0, NULL, NULL, NULL),
(7, 1, 3, 3, 1, 1, '2023-12-30 17:29:40', '2023-12-30 17:32:41', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(8, 2, 3, 3, 1, NULL, '2024-01-16 21:39:44', '2024-01-16 22:41:26', NULL, 1, 0, NULL, NULL, NULL),
(9, 1, 2, 3, 1, NULL, '2024-01-17 00:32:43', '2024-01-17 00:32:43', NULL, 1, 0, NULL, NULL, NULL),
(10, 3, 2, 3, 1, 1, '2024-01-17 00:32:50', '2024-01-17 00:32:50', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(11, 1, 4, 3, 1, NULL, '2024-02-18 14:33:00', '2024-02-18 14:33:00', NULL, 0, 0, NULL, NULL, NULL),
(12, 2, 4, 3, 1, NULL, '2024-02-18 14:33:28', '2024-02-18 14:33:28', NULL, 0, 0, NULL, NULL, NULL),
(13, 1, 5, 3, 1, NULL, '2024-03-08 13:07:54', '2024-03-08 13:07:54', NULL, 0, 0, NULL, NULL, NULL),
(14, 2, 5, 3, 1, NULL, '2024-03-08 13:08:00', '2024-03-08 13:09:48', NULL, 1, 0, NULL, NULL, NULL),
(15, 3, 5, 3, 1, NULL, '2024-03-08 13:08:07', '2024-03-08 13:08:34', NULL, 1, 0, NULL, NULL, NULL),
(16, 2, 6, 3, 1, 1, '2024-03-08 15:18:43', '2024-03-08 15:20:27', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(17, 1, 7, 3, 1, 1, '2024-03-11 16:39:15', '2024-03-11 16:41:16', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(18, 1, 9, 3, 1, 1, '2024-05-03 14:56:53', '2024-05-03 14:58:43', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(19, 1, 10, 3, 1, 1, '2024-06-03 17:06:25', '2024-06-03 17:11:23', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(20, 3, 10, 3, 1, NULL, '2024-06-05 13:35:53', '2024-06-05 13:45:23', NULL, 1, 0, NULL, NULL, NULL),
(21, 1, 11, 3, 1, 1, '2024-06-05 13:42:26', '2024-06-05 13:47:07', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(22, 4, 11, 3, 1, 1, '2024-06-05 19:28:33', '2024-06-05 19:28:57', NULL, 1, 0, 'Nurse', 'Dr. Bouare', 8),
(23, 2, 11, 3, 1, 1, '2024-06-05 19:28:40', '2024-06-05 19:29:25', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(24, 1, 12, 3, 1, 1, '2024-06-06 21:45:43', '2024-06-06 21:45:55', NULL, 1, 0, 'Nurse', 'Test Docteur', 6),
(25, 1, 8, 3, 1, NULL, '2024-08-01 14:38:06', '2024-08-01 18:26:25', NULL, 1, 0, NULL, NULL, NULL),
(26, 2, 8, 3, 1, NULL, '2024-08-01 14:38:27', '2024-08-01 16:29:23', NULL, 1, 0, NULL, NULL, NULL),
(27, 4, 8, 3, 1, NULL, '2024-08-01 14:45:29', '2024-08-01 14:45:29', NULL, 0, 0, NULL, NULL, NULL),
(28, 1, 12, 3, 1, NULL, '2024-08-01 17:12:18', '2024-08-01 18:20:22', NULL, 1, 0, NULL, NULL, NULL),
(29, 2, 12, 3, 1, NULL, '2024-08-01 17:12:24', '2024-08-01 17:32:55', NULL, 1, 0, NULL, NULL, NULL),
(30, 3, 12, 3, 1, NULL, '2024-08-01 17:12:30', '2024-08-01 17:28:24', NULL, 1, 0, NULL, NULL, NULL),
(31, 3, 12, 3, 1, NULL, '2024-08-01 17:12:37', '2024-08-01 17:27:03', NULL, 1, 0, NULL, NULL, NULL),
(32, 4, 12, 3, 1, NULL, '2024-08-01 17:12:43', '2024-08-01 17:23:47', NULL, 1, 0, NULL, NULL, NULL),
(33, 1, 12, 3, 1, NULL, '2024-08-01 18:20:58', '2024-08-01 18:21:18', NULL, 1, 0, NULL, NULL, NULL),
(34, 1, 12, 3, 1, NULL, '2024-08-07 20:51:02', '2024-08-07 20:51:19', NULL, 1, 0, NULL, NULL, NULL);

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
  `nurse_name` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `assigned_patient_doctors`
--

INSERT INTO `assigned_patient_doctors` (`id`, `service_id`, `patient_id`, `user_id`, `to_doctor`, `vitals_record_id`, `created_at`, `updated_at`, `doc_id`, `seen_status`, `nurse_name`) VALUES
(1, 1, 1, 5, 1, NULL, '2023-12-05 21:42:46', '2023-12-06 17:59:09', 6, 1, 'Nurse'),
(2, 1, 3, 5, 1, NULL, '2023-12-28 11:41:31', '2023-12-28 11:41:31', 6, 0, 'Nurse'),
(3, 1, 2, 5, 1, NULL, '2023-12-28 19:31:29', '2023-12-28 19:31:29', 6, 0, 'Nurse'),
(4, 1, 3, 5, 1, NULL, '2023-12-30 17:35:33', '2023-12-30 17:35:33', 6, 0, 'Nurse'),
(5, 3, 2, 5, 1, NULL, '2024-02-18 14:38:50', '2024-02-18 14:38:50', 6, 0, 'Nurse'),
(6, 2, 6, 5, 1, NULL, '2024-03-08 15:26:01', '2024-03-08 15:27:40', 6, 1, 'Nurse'),
(7, 1, 7, 5, 1, NULL, '2024-03-11 16:47:00', '2024-03-11 16:47:00', 6, 0, 'Nurse'),
(8, 1, 9, 5, 1, NULL, '2024-05-03 15:04:49', '2024-05-03 15:06:56', 6, 1, 'Nurse'),
(9, 1, 10, 5, 1, NULL, '2024-06-03 17:15:22', '2024-06-03 17:15:22', 6, 0, 'Nurse'),
(10, 1, 11, 5, 1, NULL, '2024-06-05 13:51:34', '2024-06-05 14:02:44', 6, 1, 'Nurse'),
(11, 1, 12, 5, 1, NULL, '2024-06-06 21:47:01', '2024-06-06 21:47:01', 6, 0, 'Nurse'),
(12, 2, 11, 5, 1, NULL, '2024-08-01 14:53:30', '2024-08-01 14:57:23', 6, 1, 'Nurse'),
(13, 4, 11, 5, 1, NULL, '2024-08-01 14:53:42', '2024-08-01 14:53:42', 8, 0, 'Nurse');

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
  `payment_method` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `confirm_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `bills`
--

INSERT INTO `bills` (`id`, `service_id`, `patient_id`, `user_id`, `price`, `pay_status`, `quantity`, `delete_status`, `payment_method`, `created_at`, `updated_at`, `confirm_by`) VALUES
(1, 1, 1, 3, 5000.00, 1, 1, 0, 'Liquide', '2023-12-05 21:08:56', '2023-12-05 21:39:14', NULL),
(2, 2, 1, 3, 10000.00, 1, 1, 0, 'Liquide', '2023-12-06 00:34:53', '2023-12-06 00:35:16', NULL),
(3, 1, 2, 3, 3000.00, 1, 1, 0, 'Assurance', '2023-12-06 00:38:50', '2023-12-06 00:38:50', NULL),
(4, 1, 2, 3, 3000.00, 1, 1, 0, 'Assurance', '2023-12-24 20:51:35', '2023-12-24 20:51:35', NULL),
(5, 1, 3, 3, 5000.00, 1, 1, 0, 'Liquide', '2023-12-28 11:37:13', '2023-12-28 11:38:57', NULL),
(6, 1, 3, 3, 5000.00, 1, 1, 0, 'Liquide', '2023-12-28 19:23:55', '2023-12-28 19:29:44', NULL),
(7, 1, 3, 3, 5000.00, 1, 1, 0, 'Liquide', '2023-12-30 17:29:40', '2023-12-30 17:32:41', NULL),
(8, 2, 3, 3, 10000.00, 1, 1, 0, 'Liquide', '2024-01-16 21:39:44', '2024-01-16 22:41:26', NULL),
(9, 1, 2, 3, 3000.00, 1, 1, 0, 'Assurance', '2024-01-17 00:32:43', '2024-01-17 00:32:43', NULL),
(10, 3, 2, 3, 2000.00, 1, 1, 0, 'Assurance', '2024-01-17 00:32:50', '2024-01-17 00:32:50', NULL),
(11, 1, 4, 3, 5000.00, 1, 1, 0, 'Liquide', '2024-02-18 14:33:00', '2024-03-08 13:09:02', NULL),
(12, 2, 4, 3, 10000.00, 1, 1, 0, 'Liquide', '2024-02-18 14:33:28', '2024-03-08 13:08:57', NULL),
(13, 1, 5, 3, 5000.00, 0, 1, 0, 'Liquide', '2024-03-08 13:07:54', '2024-03-08 13:07:54', NULL),
(14, 2, 5, 3, 10000.00, 1, 1, 0, 'Liquide', '2024-03-08 13:08:00', '2024-03-08 13:09:48', NULL),
(15, 3, 5, 3, 3000.00, 1, 1, 0, 'Liquide', '2024-03-08 13:08:07', '2024-03-08 13:08:34', NULL),
(16, 2, 6, 3, 10000.00, 1, 1, 0, 'Liquide', '2024-03-08 15:18:43', '2024-03-08 15:20:27', NULL),
(17, 1, 7, 3, 5000.00, 1, 1, 0, 'Liquide', '2024-03-11 16:39:15', '2024-03-11 16:41:16', NULL),
(18, 1, 9, 3, 5000.00, 1, 1, 0, 'Liquide', '2024-05-03 14:56:53', '2024-05-03 14:58:43', NULL),
(19, 1, 10, 3, 5000.00, 1, 1, 0, 'Liquide', '2024-06-03 17:06:25', '2024-06-03 17:11:23', NULL),
(24, 3, 10, 3, 3000.00, 1, 1, 0, 'Liquide', '2024-06-05 13:35:53', '2024-06-05 13:45:23', NULL),
(25, 1, 11, 3, 5000.00, 1, 1, 0, 'Liquide', '2024-06-05 13:42:26', '2024-06-05 13:47:07', NULL),
(28, 4, 11, 3, 5000.00, 1, 1, 0, 'Liquide', '2024-06-05 19:28:33', '2024-06-05 19:28:57', NULL),
(29, 2, 11, 3, 10000.00, 1, 1, 0, 'Liquide', '2024-06-05 19:28:40', '2024-06-05 19:29:25', NULL),
(30, 1, 12, 3, 5000.00, 1, 1, 0, 'Liquide', '2024-06-06 21:45:43', '2024-06-06 21:45:55', NULL),
(33, 5, 11, 6, 2000.00, 1, 1, 0, 'Liquide', '2024-08-01 03:35:30', '2024-08-01 03:50:20', NULL),
(34, 6, 11, 6, 1000.00, 1, 1, 0, 'Liquide', '2024-08-01 03:35:30', '2024-08-01 03:53:20', NULL),
(35, 1, 8, 3, 5000.00, 1, 1, 0, 'Liquide', '2024-08-01 14:38:06', '2024-08-01 18:26:25', NULL),
(36, 2, 8, 3, 10000.00, 1, 1, 0, 'Liquide', '2024-08-01 14:38:27', '2024-08-01 16:29:23', NULL),
(37, 4, 8, 3, 5000.00, 1, 1, 0, 'Liquide', '2024-08-01 14:45:29', '2024-08-01 16:29:11', NULL),
(38, 5, 11, 6, 2000.00, 1, 1, 0, 'Liquide', '2024-08-01 15:04:18', '2024-08-01 16:28:10', NULL),
(39, 6, 11, 6, 1000.00, 1, 1, 0, 'Liquide', '2024-08-01 15:04:18', '2024-08-01 16:28:50', NULL),
(40, 1, 12, 3, 5000.00, 1, 1, 0, 'Liquide', '2024-08-01 17:12:18', '2024-08-01 18:20:22', NULL),
(41, 2, 12, 3, 10000.00, 1, 1, 0, 'Liquide', '2024-08-01 17:12:24', '2024-08-01 18:20:02', NULL),
(42, 3, 12, 3, 3000.00, 1, 1, 0, 'Liquide', '2024-08-01 17:12:30', '2024-08-01 18:19:04', NULL),
(43, 3, 12, 3, 3000.00, 1, 1, 0, 'Liquide', '2024-08-01 17:12:37', '2024-08-01 18:17:27', NULL),
(44, 4, 12, 3, 5000.00, 1, 1, 0, 'Liquide', '2024-08-01 17:12:43', '2024-08-01 17:57:29', NULL),
(45, 1, 12, 3, 5000.00, 1, 1, 0, 'Liquide', '2024-08-01 18:20:58', '2024-08-01 18:21:18', NULL),
(46, 7, 11, 6, 5000.00, 1, 1, 0, 'Liquide', '2024-08-01 21:51:10', '2024-08-01 21:52:27', NULL),
(47, 1, 12, 3, 5000.00, 1, 1, 0, 'Liquide', '2024-08-07 20:51:02', '2024-08-07 20:51:19', NULL);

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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `bill_temps`
--

INSERT INTO `bill_temps` (`id`, `patient_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 0, '2023-12-06 00:34:53', '2023-12-05 21:08:56'),
(2, 2, 3, 1, '2024-01-17 00:32:50', '2023-12-06 00:38:50'),
(3, 3, 3, 0, '2024-01-16 21:39:44', '2023-12-28 11:37:13'),
(4, 4, 3, 0, '2024-02-18 14:33:28', '2024-02-18 14:33:00'),
(5, 5, 3, 0, '2024-03-08 13:08:07', '2024-03-08 13:07:54'),
(6, 6, 3, 0, '2024-03-08 15:18:43', '2024-03-08 15:18:43'),
(7, 7, 3, 0, '2024-03-11 16:39:15', '2024-03-11 16:39:15'),
(8, 9, 3, 0, '2024-05-03 14:56:53', '2024-05-03 14:56:53'),
(9, 10, 3, 0, '2024-06-05 13:35:53', '2024-06-03 17:06:25'),
(10, 11, 3, 0, '2024-08-01 21:51:10', '2024-06-05 13:42:26'),
(11, 12, 3, 0, '2024-08-07 20:51:02', '2024-06-06 21:45:43'),
(12, 8, 3, 0, '2024-08-01 14:45:29', '2024-08-01 14:38:06');

-- --------------------------------------------------------

--
-- Structure de la table `clinic_documents`
--

DROP TABLE IF EXISTS `clinic_documents`;
CREATE TABLE IF NOT EXISTS `clinic_documents` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_id` int NOT NULL,
  `user_id` int NOT NULL,
  `sysmptoms` text COLLATE utf8mb3_unicode_ci,
  `clinic_exams` text COLLATE utf8mb3_unicode_ci,
  `treatment_plans` text COLLATE utf8mb3_unicode_ci,
  `direct_question` text COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `hypothese_diagnostic` text COLLATE utf8mb3_unicode_ci,
  `diagnostic_retenu` text COLLATE utf8mb3_unicode_ci,
  `suivi` text COLLATE utf8mb3_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `clinic_documents`
--

INSERT INTO `clinic_documents` (`id`, `patient_id`, `user_id`, `sysmptoms`, `clinic_exams`, `treatment_plans`, `direct_question`, `created_at`, `updated_at`, `hypothese_diagnostic`, `diagnostic_retenu`, `suivi`) VALUES
(1, 1, 6, 'Van  Motif Edited', 'Van Exam_CompVan Exam_CompVan Exam_CompVan Exam_CompVan Exam_CompVan Exam_CompVan Exam_CompVan Exam_CompVan Exam_CompVan Exam_CompVan Exam_CompVan Exam_CompVan Exam_CompVan Exam_CompVan Exam_CompVan Exam_CompVan Exam_Comp', 'Van Plan_trait Edited', 'Van Question_directe Edited', '2023-12-06 19:13:03', '2023-12-06 19:13:03', 'Van Hypo_Diag Edited', 'Van Diag_Ret Edited', 'Van Suivi  Edited'),
(2, 1, 6, 'In Laravel you could make new models', 'In Laravel you could make new models', NULL, NULL, '2023-12-06 20:41:59', '2023-12-06 20:41:59', 'In Laravel you could make new models', 'In Laravel you could make new models', 'In Laravel you could make new models'),
(3, 2, 6, 'KKk', 'kkkk', 'kkkk', 'kkk', '2023-12-28 19:38:14', '2023-12-28 19:38:14', 'kk', 'kk', 'kk'),
(4, 3, 6, 'AAAA', 'EEE', NULL, 'PPPP', '2023-12-30 17:38:04', '2023-12-30 17:38:04', 'AAAE', 'E', 'PPP'),
(5, 3, 6, 'AAAA', 'AA', 'ZZZ', 'ZZZ', '2023-12-30 17:38:51', '2023-12-30 17:38:51', 'AAA', 'FF', 'ZZZ'),
(6, 2, 6, 'RR', 'RR', 'RR', 'RR', '2024-02-18 14:41:28', '2024-02-18 14:41:28', 'R', 'RR', 'RR'),
(7, 6, 6, 'KK', 'HH', 'HH', 'HH', '2024-03-08 15:28:55', '2024-03-08 15:28:55', 'HH', 'HH', 'H'),
(8, 9, 6, 'P', 'P', 'PP', 'P', '2024-05-03 15:07:53', '2024-05-03 15:07:53', 'P', 'P', 'PP'),
(9, 9, 6, 'LLL', 'LL', 'LL', 'LL', '2024-05-03 15:08:23', '2024-05-03 15:08:23', 'LL', 'LL', 'LLL'),
(10, 11, 6, 'FFHHFH', 'RRIRI', 'PRIGNVN', 'AZDVBUVUJFNV', '2024-06-05 13:56:19', '2024-06-05 13:56:19', 'FHGIUUGU', 'IFIFI', 'KGKGKG'),
(11, 11, 6, 'UUU', 'HHH', 'HH', 'HHH', '2024-06-05 13:56:49', '2024-06-05 13:56:49', 'UUHYH', 'HH', 'HH'),
(12, 11, 6, 'C\'est un test', 'C\'est un test', 'C\'est un test', 'C\'est un test', '2024-08-01 14:59:17', '2024-08-01 14:59:17', 'C\'est un test', 'C\'est un test', 'C\'est un test');

-- --------------------------------------------------------

--
-- Structure de la table `dosage_forms`
--

DROP TABLE IF EXISTS `dosage_forms`;
CREATE TABLE IF NOT EXISTS `dosage_forms` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `dosage_forms`
--

INSERT INTO `dosage_forms` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Medicament', '2023-12-23 19:50:34', '2023-12-23 19:50:34'),
(2, 'Sirop', '2023-12-23 19:50:57', '2023-12-23 19:50:57');

-- --------------------------------------------------------

--
-- Structure de la table `drugs_requests`
--

DROP TABLE IF EXISTS `drugs_requests`;
CREATE TABLE IF NOT EXISTS `drugs_requests` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `patient_id` int DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `delete_status` tinyint(1) DEFAULT NULL,
  `service_id` int DEFAULT NULL,
  `drug_quantity` int DEFAULT NULL,
  `dosage` text COLLATE utf8mb3_unicode_ci,
  `payment_method` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `drug_name` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `drugs_requests`
--

INSERT INTO `drugs_requests` (`id`, `user_id`, `patient_id`, `status`, `delete_status`, `service_id`, `drug_quantity`, `dosage`, `payment_method`, `created_at`, `updated_at`, `drug_name`) VALUES
(1, 6, 1, NULL, NULL, NULL, 3, 'Azry', NULL, '2023-12-06 22:05:52', '2023-12-06 22:05:52', 'Paracetamol'),
(2, 6, 1, NULL, NULL, NULL, 4, 'Azerty', NULL, '2023-12-06 22:05:52', '2023-12-06 22:05:52', 'Paracetamol23'),
(3, 6, 1, NULL, NULL, NULL, 3, 'Azerty', NULL, '2023-12-07 01:13:24', '2023-12-07 01:13:24', 'Amoxi'),
(4, 6, 1, NULL, NULL, NULL, 4, 'WXCVBN', NULL, '2023-12-07 01:13:24', '2023-12-07 01:13:24', 'Amoxi2'),
(6, 6, 1, NULL, NULL, NULL, 3, 'xcvbn', NULL, '2023-12-07 02:01:05', '2023-12-07 02:01:05', 'Tramadol'),
(9, 6, 2, NULL, NULL, NULL, 1, 'yy', NULL, '2023-12-28 20:07:16', '2023-12-28 20:07:16', 'yy'),
(10, 6, 3, NULL, NULL, NULL, 1, '12', NULL, '2023-12-30 17:42:28', '2023-12-30 17:42:28', 'PARA'),
(11, 6, 3, NULL, NULL, NULL, 1, '33', NULL, '2023-12-30 17:42:28', '2023-12-30 17:42:28', 'AZR'),
(12, 6, 2, NULL, NULL, NULL, 1, 'st', NULL, '2024-02-18 14:43:05', '2024-02-18 14:43:05', 'para'),
(13, 6, 6, NULL, NULL, NULL, 1, 'II', NULL, '2024-03-08 15:29:34', '2024-03-08 15:29:34', 'OOO'),
(14, 6, 9, NULL, NULL, NULL, 1, 'az', NULL, '2024-05-03 15:10:25', '2024-05-03 15:10:25', 'para'),
(15, 6, 9, NULL, NULL, NULL, 1, 'ss', NULL, '2024-05-03 15:10:25', '2024-05-03 15:10:25', 'amoxi'),
(16, 6, 11, NULL, NULL, NULL, 1, '1PJ', NULL, '2024-06-05 14:00:28', '2024-06-05 14:00:28', 'PARA'),
(17, 6, 11, NULL, NULL, NULL, 1, '1PJ', NULL, '2024-06-05 14:00:28', '2024-06-05 14:00:28', 'AMOX'),
(18, 6, 12, NULL, NULL, NULL, 4, '2xj', NULL, '2024-07-12 19:45:42', '2024-07-12 19:45:42', 'maxilase'),
(19, 6, 11, NULL, NULL, NULL, 1, '1 PAR JOUR', NULL, '2024-08-01 15:03:09', '2024-08-01 15:03:09', 'para'),
(20, 6, 11, NULL, NULL, NULL, 1, '1 PAR JOUR', NULL, '2024-08-01 15:03:09', '2024-08-01 15:03:09', 'AMOXI');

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
-- Structure de la table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb3_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb3_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb3_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb3_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `insurance_services`
--

DROP TABLE IF EXISTS `insurance_services`;
CREATE TABLE IF NOT EXISTS `insurance_services` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` bigint UNSIGNED NOT NULL,
  `insurance_type_id` bigint UNSIGNED NOT NULL,
  `price` double(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `insurance_services_service_id_foreign` (`service_id`),
  KEY `insurance_services_insurance_type_id_foreign` (`insurance_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `insurance_types`
--

DROP TABLE IF EXISTS `insurance_types`;
CREATE TABLE IF NOT EXISTS `insurance_types` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `insurance_types`
--

INSERT INTO `insurance_types` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Liquide', '2024-06-04 23:25:51', '2024-06-04 23:25:51');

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
  `payment_method` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `upload_status` tinyint(1) NOT NULL,
  `pending_status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `lab_requests`
--

INSERT INTO `lab_requests` (`id`, `patient_id`, `user_id`, `service_id`, `bill_id`, `status`, `delete_status`, `payment_method`, `upload_status`, `pending_status`, `created_at`, `updated_at`) VALUES
(22, 11, 6, 5, 33, 1, 0, 'Liquide', 1, 0, '2024-08-01 03:35:30', '2024-08-01 16:33:15'),
(23, 11, 6, 6, 34, 1, 0, 'Liquide', 1, 0, '2024-08-01 03:35:30', '2024-08-01 16:34:26'),
(24, 11, 6, 5, 38, 1, 0, 'Liquide', 1, 0, '2024-08-01 15:04:18', '2024-08-01 16:32:53'),
(25, 11, 6, 6, 39, 1, 0, 'Liquide', 1, 0, '2024-08-01 15:04:18', '2024-08-01 16:33:56');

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
  `file_path` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lab_results_lab_request_id_foreign` (`lab_request_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `lab_results`
--

INSERT INTO `lab_results` (`id`, `lab_request_id`, `patient_id`, `user_id`, `service_id`, `file_path`, `created_at`, `updated_at`) VALUES
(6, 24, 11, 11, 5, 'uploads/XdtF0ViXR7Bof3Z1SGebnJ4RO6tCH8tOIMsdVqcF.png', '2024-08-01 16:32:53', '2024-08-01 16:32:53'),
(7, 22, 11, 11, 5, 'uploads/KzO2aqBzaYKRlnxDCSgF3exoLHwRgkvky7b0Qod1.jpg', '2024-08-01 16:33:15', '2024-08-01 16:33:15'),
(8, 25, 11, 11, 6, 'uploads/R9i8Sk2gzPQJzMKCOqt1SMGwuq1jq82KE5Z1ppdA.png', '2024-08-01 16:33:56', '2024-08-01 16:33:56'),
(9, 23, 11, 11, 6, 'uploads/zO95BuY6MI1a8uMWdHnhqPEHk4s6xZJMi2yhOCPh.pdf', '2024-08-01 16:34:26', '2024-08-01 16:34:26');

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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `lab_temps`
--

INSERT INTO `lab_temps` (`id`, `patient_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 0, '2023-12-24 20:53:42', '2023-12-24 20:53:42'),
(2, 3, 6, 0, '2023-12-30 17:44:29', '2023-12-30 17:44:29'),
(3, 2, 6, 0, '2024-03-11 16:56:04', '2024-03-11 16:56:04'),
(4, 9, 6, 0, '2024-05-13 21:08:38', '2024-05-13 21:08:38'),
(5, 10, 6, 0, '2024-06-04 23:55:43', '2024-06-04 23:55:43'),
(6, 11, 6, 0, '2024-08-01 15:04:18', '2024-08-01 15:04:18'),
(7, 12, 6, 0, '2024-06-06 21:49:36', '2024-06-06 21:49:36');

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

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
(56, '2024_08_01_211335_add_discharge_date_to_admissions_table', 9);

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
  `content` text COLLATE utf8mb3_unicode_ci NOT NULL,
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
  `email` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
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
  `fname` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `lname` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `number` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `urgent_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `urgent_number` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `assign_status` tinyint(1) NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `patient_no` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `gender` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `insurance_type` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `insurance_cardno` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `date_ob` date DEFAULT NULL,
  `age` int DEFAULT NULL,
  `lifestatus` tinyint(1) NOT NULL DEFAULT '1',
  `arrivalmode` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'self',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `patients`
--

INSERT INTO `patients` (`id`, `fname`, `lname`, `number`, `email`, `address`, `urgent_name`, `urgent_number`, `assign_status`, `payment_method`, `created_at`, `updated_at`, `patient_no`, `gender`, `insurance_type`, `insurance_cardno`, `date_ob`, `age`, `lifestatus`, `arrivalmode`) VALUES
(1, 'Amidou', 'Maiga', '74264515', 'modibob42@gmail.com', 'Accra, Ghana', 'MODIBO BOUARE', 'MODIBO BOUARE', 1, 'Liquide', '2023-12-05 16:18:06', '2023-12-05 16:18:06', 'MBEMR0001', 'Homme', 'NONE', 'NONE', '2023-10-05', 0, 1, 'self'),
(2, 'Mamadou', 'Kone', '74264515', 'agentk@ntm', 'BKO', 'Van', 'Van', 1, 'Assurance', '2023-12-06 00:38:40', '2023-12-06 00:38:40', 'MBEMR0002', 'Homme', 'Cash', 'AK11', '1996-10-06', 27, 1, 'self'),
(3, 'MAMOUDOU', 'KOUYATE', '74264515', 'modibob42@gmail.com', 'Accra, Ghana', 'MODIBO BOUARE', 'MODIBO BOUARE', 1, 'Liquide', '2023-12-28 11:35:55', '2023-12-28 11:35:55', 'MBEMR0003', 'Homme', 'NONE', 'NONE', '2023-12-03', 0, 1, 'self'),
(4, 'Amadou', 'nnn', '74264515', 'modibob42@gmail.com', 'Mali, Bamako Hippodrome, Rue 463, Porte 65', 'MODIBO BOUARE', 'MODIBO BOUARE', 1, 'Liquide', '2024-02-18 14:31:55', '2024-02-18 14:31:55', 'MBEMR0004', 'Homme', 'NONE', 'NONE', '2024-02-05', 0, 1, 'self'),
(5, 'Dahirou', 'Diallo', '74264515', 'modibob42@gmail.com', 'Mali, Bamako Hippodrome, Rue 463, Porte 65', 'MODIBO BOUARE', 'MODIBO BOUARE', 1, 'Liquide', '2024-03-08 13:07:38', '2024-03-08 13:07:38', 'MBEMR0005', 'Homme', 'NONE', 'NONE', '2001-12-30', 22, 1, 'self'),
(6, 'Mohamed', 'Pene', '74264515', 'bb@gmail.com', 'Bko', 'Ali Badra', 'Ali Badra', 1, 'Liquide', '2024-03-08 13:11:50', '2024-03-08 13:11:50', 'MBEMR0006', 'Homme', 'NONE', 'NONE', '1997-02-19', 27, 1, 'self'),
(7, 'Ali', 'BOUARE', '74264515', 'modibob42@gmail.com', 'Mali, Bamako Hippodrome, Rue 463, Porte 65', 'MODIBO BOUARE', 'MODIBO BOUARE', 1, 'Liquide', '2024-03-11 16:38:07', '2024-03-11 16:38:07', 'MBEMR0007', 'Homme', 'NONE', 'NONE', '2024-02-28', 0, 1, 'self'),
(8, 'Alima', 'Gassama', '99999999', 'modibob42@gmail.com', 'Bamako, Mali', 'MODIBO BOUARE', 'MODIBO BOUARE', 1, 'Liquide', '2024-05-03 14:14:58', '2024-05-03 14:14:58', 'MBEMR0008', 'Femme', 'NONE', 'NONE', '1997-01-01', 27, 1, 'self'),
(9, 'Issa', 'Dembele', '74264515', 'modibob42@gmail.com', 'Bamako, Mali', 'MODIBO BOUARE', 'MODIBO BOUARE', 1, 'Liquide', '2024-05-03 14:56:14', '2024-05-03 14:56:14', 'MBEMR0009', 'Homme', 'NONE', 'NONE', '2024-04-28', 0, 1, 'self'),
(10, 'Mamadou', 'Kouyaté', '74264515', 'modibob42@gmail.com', 'Accra, Ghana', 'MODIBO BOUARE', 'MODIBO BOUARE', 1, 'Liquide', '2024-06-03 17:05:54', '2024-06-03 17:05:54', 'MBEMR0010', 'Homme', 'NONE', 'NONE', '2024-01-01', 0, 1, 'self'),
(11, 'Makan', 'Diallo', '74264515', 'modibob42@gmail.com', 'Mali, Bamako Hippodrome, Rue 463, Porte 65', 'MODIBO BOUARE', 'MODIBO BOUARE', 1, 'Liquide', '2024-06-05 13:42:11', '2024-06-05 13:42:11', 'MBEMR0011', 'Homme', 'NONE', 'NONE', '2024-04-28', 0, 1, 'self'),
(12, 'Djeneba', 'Coulibaly', '74264515', 'modibob42@gmail.com', 'Accra, Ghana', 'MODIBO BOUARE', 'MODIBO BOUARE', 1, 'Liquide', '2024-06-06 21:45:35', '2024-06-06 21:45:35', 'MBEMR0012', 'Femme', 'NONE', 'NONE', '2024-01-01', 0, 1, 'self');

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb3_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb3_unicode_ci,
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
  `user_id` int DEFAULT NULL,
  `item_name` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `price` double(8,2) DEFAULT NULL,
  `selling_price` double(8,2) DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `manufacture_name` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `minimum_stock` int DEFAULT NULL,
  `item_location` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `category` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `dosage_form` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `prescription_required` tinyint(1) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `dosage_form_id` int DEFAULT NULL,
  `delete_status` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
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
  `service_cat_id` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `price` double(8,2) NOT NULL,
  `insurance` double(8,2) NOT NULL,
  `corporate` double(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `services`
--

INSERT INTO `services` (`id`, `service_cat_id`, `name`, `price`, `insurance`, `corporate`, `created_at`, `updated_at`) VALUES
(1, '1', 'Consultation générale', 5000.00, 3000.00, 1000.00, '2023-12-05 20:35:49', '2023-12-05 20:35:49'),
(2, '1', 'Soins dentaires', 10000.00, 7000.00, 5000.00, '2023-12-05 20:37:05', '2023-12-05 20:37:05'),
(3, '1', 'Obstétrique et gynécologie', 3000.00, 2000.00, 1000.00, '2023-12-05 20:38:00', '2023-12-05 20:38:00'),
(4, '1', 'Pédiatrie', 5000.00, 3000.00, 1000.00, '2023-12-05 20:38:29', '2023-12-05 20:38:29'),
(5, '2', 'Tts Palu', 2000.00, 1500.00, 1000.00, '2023-12-21 14:51:00', '2023-12-21 14:51:00'),
(6, '2', 'Taux de glycemie', 1000.00, 550.00, 500.00, '2023-12-21 14:52:14', '2023-12-21 14:52:14'),
(7, '3', 'Hospitalisation', 5000.00, 5000.00, 5000.00, '2024-08-01 20:48:16', '2024-08-01 20:48:16');

-- --------------------------------------------------------

--
-- Structure de la table `service_categories`
--

DROP TABLE IF EXISTS `service_categories`;
CREATE TABLE IF NOT EXISTS `service_categories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `cat_name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `service_categories`
--

INSERT INTO `service_categories` (`id`, `cat_name`, `created_at`, `updated_at`) VALUES
(1, 'Consultation', '2023-12-05 20:34:46', '2023-12-05 20:34:46'),
(2, 'Laboratoire', '2023-12-21 14:43:38', '2023-12-21 14:43:38'),
(3, 'Hospitalisation', '2024-08-01 20:47:42', '2024-08-01 20:47:42');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `user_name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `speciality` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb3_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb3_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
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
  `complain` text COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `patient_id` int NOT NULL,
  `user_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `vital_signs`
--

INSERT INTO `vital_signs` (`id`, `pulse`, `temperature`, `respiratory_rate`, `saturation`, `blood_pressure`, `blood_sugar`, `weight`, `height`, `complain`, `created_at`, `updated_at`, `patient_id`, `user_id`) VALUES
(1, 35, 35, 33, 36, 34, NULL, 60, NULL, 'Hello Van', '2023-12-05 21:41:59', '2023-12-05 21:41:59', 1, 5),
(2, 100, 37, 200, 66, 400, NULL, 70, NULL, 'VAN', '2023-12-06 00:27:41', '2023-12-06 00:27:41', 1, 5),
(3, 100, 300, 200, 66, 34, NULL, 644, NULL, 'VV', '2023-12-06 00:41:27', '2023-12-06 00:41:27', 2, 5),
(4, 22, 33, 22, 22, 22, NULL, 33, NULL, 'AZERTYU', '2023-12-06 21:50:02', '2023-12-06 21:50:02', 1, 6),
(5, 9999, 37, 99, 99, 99, NULL, 80, NULL, 'AZRTY', '2023-12-28 11:41:20', '2023-12-28 11:41:20', 3, 5),
(6, 99, 9, 99, 99, 99, NULL, 99, NULL, '9JJJD', '2023-12-28 19:31:02', '2023-12-28 19:31:02', 2, 5),
(7, 88, 88, 88, 88, 888, NULL, 88, NULL, 'GHJ', '2023-12-30 17:34:17', '2023-12-30 17:34:17', 3, 5),
(8, 8, 37, 8, 88, 8, NULL, 88, NULL, 'TVV', '2024-02-18 14:38:37', '2024-02-18 14:38:37', 2, 5),
(9, 9, 99, 99, 9, 99, NULL, 9, NULL, '9BHHHHHGGUG', '2024-03-08 15:25:33', '2024-03-08 15:25:33', 6, 5),
(10, 7, 37, 70, 8, 8, NULL, 78, NULL, 'azerty', '2024-03-11 16:46:43', '2024-03-11 16:46:43', 7, 5),
(11, 11, 37, 11, 11, 11, NULL, 64, NULL, 'AA', '2024-05-03 15:04:11', '2024-05-03 15:04:11', 9, 5),
(12, 777, 77, 777, 7, 77, NULL, 777, NULL, 'LDLEKJ', '2024-06-03 17:15:11', '2024-06-03 17:15:11', 10, 5),
(13, 66, 37, 66, 66, 66, NULL, 66, NULL, 'IL EST', '2024-06-05 13:51:18', '2024-06-05 13:51:18', 11, 5),
(14, 77, 37, 77, 7, 77, NULL, 77, NULL, '77', '2024-06-05 13:57:59', '2024-06-05 13:57:59', 11, 6),
(15, 11, 37, 99, 88, 34, NULL, 78, NULL, 'AZERTYU', '2024-06-06 21:46:53', '2024-06-06 21:46:53', 12, 5),
(16, 88, 37, 88, 88, 88, NULL, 64, NULL, 'p est un', '2024-08-01 14:52:23', '2024-08-01 14:52:23', 11, 5),
(17, 66, 37, 99, 66, 34, NULL, 64, NULL, 'zzzz', '2024-08-01 14:56:05', '2024-08-01 14:56:05', 12, 5);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `insurance_services`
--
ALTER TABLE `insurance_services`
  ADD CONSTRAINT `insurance_services_insurance_type_id_foreign` FOREIGN KEY (`insurance_type_id`) REFERENCES `insurance_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `insurance_services_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `lab_results`
--
ALTER TABLE `lab_results`
  ADD CONSTRAINT `lab_results_lab_request_id_foreign` FOREIGN KEY (`lab_request_id`) REFERENCES `lab_requests` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
