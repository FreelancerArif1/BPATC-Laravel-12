-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Feb 05, 2026 at 06:44 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bpatc`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` char(36) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `requisition_id` varchar(191) DEFAULT NULL,
  `requisition_type` varchar(191) DEFAULT NULL,
  `item_ids` varchar(191) DEFAULT NULL,
  `inventory_id` varchar(191) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `category_ids` varchar(191) DEFAULT NULL,
  `user_id` varchar(191) DEFAULT NULL,
  `action_by` varchar(191) DEFAULT NULL,
  `created_by` varchar(191) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `previous_status` varchar(191) DEFAULT NULL,
  `current_status` varchar(191) DEFAULT NULL,
  `previous_condition` varchar(191) DEFAULT NULL,
  `current_condition` varchar(191) DEFAULT NULL,
  `previous_product_holder` varchar(191) DEFAULT NULL,
  `current_product_holder` varchar(191) DEFAULT NULL,
  `workflow_setup_id` int(11) DEFAULT NULL,
  `total_qty` int(11) DEFAULT NULL,
  `total_price` decimal(16,2) DEFAULT NULL,
  `action_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `parent_id`, `requisition_id`, `requisition_type`, `item_ids`, `inventory_id`, `supplier_id`, `category_ids`, `user_id`, `action_by`, `created_by`, `description`, `previous_status`, `current_status`, `previous_condition`, `current_condition`, `previous_product_holder`, `current_product_holder`, `workflow_setup_id`, `total_qty`, `total_price`, `action_time`, `created_at`, `updated_at`) VALUES
('013d4749-0060-4e98-9102-33df46ffb5d8', NULL, '269', 'Printing Job', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 47, 10, 10.00, '2025-12-24 06:48:50', '2025-12-24 06:48:50', '2025-12-24 06:48:50'),
('0706b6a0-3a51-4148-a4d7-dac913f3cd3f', NULL, '240', 'Product', NULL, NULL, NULL, '\"58\"', '8702', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, NULL, NULL, NULL, 61, 1, NULL, '2025-12-23 05:36:23', '2025-12-23 05:36:23', '2025-12-24 08:56:53'),
('0818d7d6-32a9-42c9-8290-e2e7b0495c22', NULL, '279', 'Return', '719', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'average', NULL, '8702', NULL, 1, 0.00, '2025-12-29 23:45:39', '2025-12-29 23:45:39', '2025-12-29 23:45:39'),
('084711da-cd80-4c7b-88e1-a6777c382f9b', NULL, '289', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2026-01-01 00:10:00', '2026-01-01 00:10:00', '2026-01-01 00:10:00'),
('0ae30b75-e00b-42fa-aaf0-68f503b9ed64', NULL, '279', 'Return', '719', NULL, NULL, '62', '8702', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'average', NULL, '8702', NULL, 1, 0.00, '2025-12-29 23:45:03', '2025-12-29 23:45:03', '2025-12-29 23:45:03'),
('0c2487bc-738d-4eb0-b433-291874ecbf93', NULL, '257', 'Replacement', '\"644,599\"', NULL, NULL, '\"58,58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'good,damaged', NULL, '7865', NULL, 2, 0.00, '2025-12-24 03:04:58', '2025-12-24 03:04:58', '2025-12-24 03:04:58'),
('0e32418b-9bfb-4eb1-87fa-3a60efd69e02', NULL, '273', 'Product', '\"252,124,661\"', NULL, NULL, '\"7,7,7\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 3, 0.00, '2025-12-29 03:16:49', '2025-12-29 03:16:49', '2025-12-29 03:16:49'),
('0f4dc69a-9464-454c-bc1f-f865c2f92098', NULL, '291', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2026-01-01 00:41:09', '2026-01-01 00:41:09', '2026-01-01 00:41:09'),
('1173ff28-9705-4e2c-8840-32d0bae8d76e', NULL, '266', 'Replacement', '\"644\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:35:44', '2025-12-24 06:35:44', '2025-12-24 06:35:44'),
('1198720d-ff20-46e3-ad08-711168213e3b', NULL, '298', 'Return', '722', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'damaged', NULL, '7865', NULL, 1, 0.00, '2026-01-01 05:44:02', '2026-01-01 05:44:02', '2026-01-01 05:44:02'),
('144b6705-7fa1-4a82-9ea8-4cc63ad59d07', NULL, '268', 'Return', '\"644\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:41:32', '2025-12-24 06:41:32', '2025-12-24 06:41:32'),
('15777988-94b4-42e4-8d48-7df4607939b5', NULL, '283', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2025-12-30 01:20:00', '2025-12-30 01:20:00', '2025-12-30 01:20:00'),
('15c4cb32-8084-455d-8bd2-d183df418256', NULL, '263', 'Replacement', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'good', NULL, '7865', NULL, 0, 0.00, '2025-12-24 06:10:06', '2025-12-24 06:10:06', '2025-12-24 06:10:06'),
('16c3e1bb-79ae-40c1-b678-13a07ddca9a5', NULL, '249', 'Rental', '\"643\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-12-24 05:23:12', '2025-12-24 05:23:12', '2025-12-24 05:23:12'),
('174be0af-52a8-4da5-b7fa-35129bd1cfd2', NULL, '271', 'Product', '\"\"', NULL, NULL, '\"58\"', '8702', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2025-12-28 04:21:58', '2025-12-28 04:21:58', '2025-12-28 04:21:58'),
('176314c6-0ba8-4aae-bc00-a6014b41ced2', NULL, '245', 'Return', NULL, NULL, NULL, '\"58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-12-24 00:40:39', '2025-12-24 00:40:40', '2025-12-24 08:56:30'),
('18269816-d180-4fba-8048-d82072d5b2c1', NULL, '262', 'Printing Job', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 20, 20.00, '2025-12-24 05:46:06', '2025-12-24 05:46:06', '2025-12-24 05:46:06'),
('183f7da8-c442-4660-9624-5818ffd46e18', NULL, '276', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2025-12-29 23:00:43', '2025-12-29 23:00:43', '2025-12-29 23:00:43'),
('184fec40-4646-4116-a392-6187792ee4e5', NULL, '264', 'Replacement', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'excellent', NULL, '7865', NULL, 0, 0.00, '2025-12-24 06:12:48', '2025-12-24 06:12:48', '2025-12-24 06:12:48'),
('194e99a8-cc9c-4085-8caa-c95dbbca9840', NULL, '276', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2025-12-29 23:00:55', '2025-12-29 23:00:55', '2025-12-29 23:00:55'),
('1c8186ad-a1cc-4fec-87f9-4461e8c0df41', NULL, '274', 'Product', '\"\"', NULL, NULL, '\"62\"', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2025-12-29 04:59:00', '2025-12-29 04:59:00', '2025-12-29 04:59:00'),
('1d59e0aa-e658-4b5c-9abc-bf9020e5cab8', NULL, '289', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2026-01-01 00:08:07', '2026-01-01 00:08:07', '2026-01-01 00:08:07'),
('1e83a670-43b8-47d9-bdb3-81b425cae208', NULL, '293', 'Printing Job', '', NULL, NULL, '', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 71, 20, 34.00, '2026-01-01 05:25:01', '2026-01-01 05:25:02', '2026-01-01 05:25:02'),
('1f6684fc-639f-4bc3-8f6b-57da890a4504', NULL, '272', 'Hiring Requisition', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition accepted at Director Sign-off and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 69, 0, 0.00, '2025-12-29 01:12:48', '2025-12-29 01:12:48', '2025-12-29 01:12:48'),
('21d7a86f-aa80-4ccd-8c90-d4a0b8fecc8b', NULL, '289', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2026-01-01 00:08:13', '2026-01-01 00:08:13', '2026-01-01 00:08:13'),
('235a2a06-13de-44eb-9256-994cb711a6ed', NULL, '268', 'Return', '\"644\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:45:27', '2025-12-24 06:45:27', '2025-12-24 06:45:27'),
('239cfd54-cddc-4a8b-ad65-dea28dea2c3e', NULL, '277', 'Return', '720', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'good', NULL, '8702', NULL, 1, 0.00, '2025-12-29 23:17:01', '2025-12-29 23:17:01', '2025-12-29 23:17:01'),
('23dfc343-f535-4769-b1c9-0e98c7e0277e', NULL, '276', 'Product', '720', '49', NULL, '62', '8702', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-29 23:01:57', '2025-12-29 23:01:57', '2025-12-29 23:01:57'),
('23f0894c-5e24-4c8a-bcb7-6dde163d57e3', NULL, '273', 'Product', '\"\"', NULL, NULL, '\"7\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2025-12-29 03:11:08', '2025-12-29 03:11:08', '2025-12-29 03:11:08'),
('24f996aa-f219-45f8-89a9-8c57d08dbe52', NULL, '248', 'Product', '\"43\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-12-24 05:18:41', '2025-12-24 05:18:41', '2025-12-24 05:18:41'),
('297a3b50-1efe-42c8-9bfc-74fe70f2c9f4', NULL, '280', 'Product', '719', '49', NULL, '62', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-30 00:02:16', '2025-12-30 00:02:16', '2025-12-30 00:02:16'),
('2e840b06-68a0-418e-92af-d0bc0c9d0ce3', NULL, '266', 'Replacement', '\"645\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:36:10', '2025-12-24 06:36:10', '2025-12-24 06:36:10'),
('2fd2cb35-8fec-4954-9ab4-9be0bd2ad091', NULL, '276', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-29 23:01:04', '2025-12-29 23:01:04', '2025-12-29 23:01:04'),
('31261c1f-5189-45a1-9405-f88703859d20', NULL, '275', 'Product', '\"614\"', '39', NULL, '\"58\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-29 06:48:46', '2025-12-29 06:48:46', '2025-12-29 06:48:46'),
('31a2d9a6-f011-4a62-b6f6-8aa3d823ccf8', NULL, '256', 'Return', '\"607\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition accepted at 0', NULL, '1', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 03:56:52', '2025-12-24 03:56:52', '2025-12-24 03:56:52'),
('33095734-22a2-475d-8611-e2ad3b451695', NULL, '286', 'Product', '710', '49', NULL, '62', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-30 01:37:05', '2025-12-30 01:37:05', '2025-12-30 01:37:05'),
('3573b63e-7607-4e2e-b620-c99cbacb13d4', NULL, '286', 'Product', '', NULL, NULL, '62', '7865', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2025-12-30 01:36:35', '2025-12-30 01:36:35', '2025-12-30 01:36:35'),
('37b33319-e836-4ceb-9688-7c411d032b1c', NULL, '285', 'Return', '710', NULL, NULL, '62', '8702', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'average', NULL, '8702', NULL, 1, 0.00, '2025-12-30 01:34:56', '2025-12-30 01:34:56', '2025-12-30 01:34:56'),
('38004d67-2d03-4679-b05a-afc71f718e9a', NULL, '244', 'Rental', NULL, NULL, NULL, '\"58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-12-23 23:21:14', '2025-12-23 23:21:14', '2025-12-24 08:56:36'),
('39883eb8-3c8a-44de-b4ea-d7293f9a41c2', NULL, '292', 'Product', '', NULL, NULL, '64', '8702', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2026-01-01 05:31:30', '2026-01-01 05:31:30', '2026-01-01 05:31:30'),
('3a9d6841-6a76-4053-b8c9-51ace2c27822', NULL, '274', 'Product', '\"\"', NULL, NULL, '\"62\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-29 04:59:15', '2025-12-29 04:59:15', '2025-12-29 04:59:15'),
('3c32053c-0e4b-44b0-8054-6e840c776000', NULL, '269', 'Printing Job', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 10, 10.00, '2025-12-24 06:48:55', '2025-12-24 06:48:55', '2025-12-24 06:48:55'),
('3d1fb58a-e841-44f7-a344-faac1ce0f1c1', NULL, '278', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-29 23:42:25', '2025-12-29 23:42:25', '2025-12-29 23:42:25'),
('3db350a6-bd24-46db-9eb9-d4e33c1b4ff5', NULL, '287', 'Rental', '', NULL, NULL, '62', '8702', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-30 01:39:44', '2025-12-30 01:39:44', '2025-12-30 01:39:44'),
('3ed332c6-ce54-4e24-bc0a-f7a5d7a47c3b', NULL, '261', 'Hiring Requisition', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 0, 0.00, '2025-12-24 06:38:47', '2025-12-24 06:38:47', '2025-12-24 06:38:47'),
('3f0ff547-739d-424b-87ec-1c889b88101c', NULL, '287', 'Rental', '', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-30 01:39:51', '2025-12-30 01:39:51', '2025-12-30 01:39:51'),
('3fa2f118-2d42-449d-bd15-2055ef827bcf', NULL, '280', 'Product', '', NULL, NULL, '62', '7865', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2025-12-30 00:01:47', '2025-12-30 00:01:47', '2025-12-30 00:01:47'),
('43079994-f945-42ea-844a-d8d03168494f', NULL, '269', 'Printing Job', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 10, 10.00, '2025-12-24 06:49:14', '2025-12-24 06:49:14', '2025-12-24 06:49:14'),
('4310530b-bf04-42d8-9f2c-b98f770141e1', NULL, '262', 'Printing Job', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 46, 20, 20.00, '2025-12-24 05:44:39', '2025-12-24 05:44:39', '2025-12-24 05:44:39'),
('4bfd7006-76e8-4472-84c7-1611fbf961ae', NULL, '290', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2026-01-01 00:36:20', '2026-01-01 00:36:20', '2026-01-01 00:36:20'),
('4df08a54-3025-42fb-9c03-120f6fa5a623', NULL, '270', 'Replacement', '\"644\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'good', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:55:30', '2025-12-24 06:55:30', '2025-12-24 06:55:30'),
('4e41c20f-4c82-4280-b0ca-cdf6bbbba61f', NULL, '275', 'Product', '\"\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-29 06:47:32', '2025-12-29 06:47:32', '2025-12-29 06:47:32'),
('50cb4d03-1128-46a1-91f3-e435c089d689', NULL, '283', 'Product', '711', '49', NULL, '62', '8702', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-30 01:20:40', '2025-12-30 01:20:40', '2025-12-30 01:20:40'),
('50e8a4d6-92d1-4a28-be77-98b8f5d7a9dd', NULL, '280', 'Product', '', NULL, NULL, '62', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-30 00:01:52', '2025-12-30 00:01:52', '2025-12-30 00:01:52'),
('51237c75-1b91-4084-b95e-dace97aaf265', NULL, '294', 'Rental', '', NULL, NULL, '64', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 70, 1, 0.00, '2026-01-01 05:27:37', '2026-01-01 05:27:37', '2026-01-01 05:27:37'),
('5237f9e9-fbb0-48aa-8e39-6c7e493210c4', NULL, '276', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2025-12-29 23:01:00', '2025-12-29 23:01:00', '2025-12-29 23:01:00'),
('5374a0d1-315d-40dd-83b6-1315dbaeeef9', NULL, '284', 'Replacement', '711', NULL, NULL, '62', '8702', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'good', NULL, '8702', NULL, 1, 0.00, '2025-12-30 01:25:00', '2025-12-30 01:25:00', '2025-12-30 01:25:00'),
('53a42b01-5bd8-4561-a780-38366429bc40', NULL, '274', 'Product', '721', '\"49\"', NULL, '\"62\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-29 04:59:44', '2025-12-29 04:59:44', '2025-12-29 13:00:39'),
('546e6162-642b-43fa-87db-4dc5655c1a9c', NULL, '252', 'Printing Job', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition accepted atAdmin Approval', NULL, '1', NULL, NULL, NULL, NULL, NULL, 0, 20.00, '2025-12-24 04:06:53', '2025-12-24 04:06:53', '2025-12-24 04:06:53'),
('54a634b8-fc2d-402f-9151-ab0349ef2951', NULL, NULL, NULL, '\"682,683,684,685,686,687,688,689,690,691\"', NULL, NULL, '\"15\"', '7865', '7865', '7865', 'New product purchased from supplier', NULL, '6', NULL, NULL, NULL, NULL, NULL, 0, 0.00, '2025-12-29 00:03:11', '2025-12-29 00:03:11', '2025-12-29 00:03:11'),
('58cd8b4d-d7f2-4b5a-9e73-b52c1d55af25', NULL, '282', 'Return', '718', NULL, NULL, '62', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-30 01:02:07', '2025-12-30 01:02:07', '2025-12-30 01:02:07'),
('59095599-e801-4d94-8861-1c95db3ea49c', NULL, '283', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2025-12-30 01:20:16', '2025-12-30 01:20:16', '2025-12-30 01:20:16'),
('594ee1d1-00fd-45a8-9905-79f781fdc81f', NULL, '266', 'Replacement', '\"644\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:35:53', '2025-12-24 06:35:53', '2025-12-24 06:35:53'),
('5c60b532-59b4-4d70-b6fa-c72e6c655d90', NULL, '289', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2026-01-01 00:09:53', '2026-01-01 00:09:53', '2026-01-01 00:09:53'),
('5d056b2d-a954-49a4-92e7-fb75768b6ad9', NULL, '256', 'Return', '\"607\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 05:46:54', '2025-12-24 05:46:54', '2025-12-24 05:46:54'),
('5d454891-7957-4db5-b9a9-4317220f33a9', NULL, '296', 'Return', '710', NULL, NULL, '62', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'damaged', NULL, '7865', 72, 1, 0.00, '2026-01-01 05:29:13', '2026-01-01 05:29:13', '2026-01-01 05:29:13'),
('5ddfbb16-c467-45da-93b7-ac024ff2cb8d', NULL, '268', 'Return', '\"644\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:50:35', '2025-12-24 06:50:35', '2025-12-24 06:50:35'),
('62e68845-7042-48c9-9c47-78992a549bb4', NULL, '281', 'Replacement', '718', '49', NULL, '62', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'damaged', NULL, '7865', NULL, 1, 0.00, '2025-12-30 00:28:23', '2025-12-30 00:28:23', '2025-12-30 00:28:23'),
('65ab3e94-aae7-4c68-a9ef-d3663305f6ab', NULL, '288', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2025-12-31 23:57:31', '2025-12-31 23:57:31', '2025-12-31 23:57:31'),
('65bca5b5-70ad-4fd1-9d8c-e2dc5ad49c33', NULL, '285', 'Return', '710', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'average', NULL, '8702', NULL, 1, 0.00, '2025-12-30 01:35:19', '2025-12-30 01:35:19', '2025-12-30 01:35:19'),
('664d7b73-89cf-4d88-8a88-71aad8a13b50', NULL, '283', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2025-12-30 01:20:08', '2025-12-30 01:20:08', '2025-12-30 01:20:08'),
('66602400-2ad6-4995-8b12-555e0742d005', NULL, '280', 'Product', '', NULL, NULL, '62', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2025-12-30 00:01:33', '2025-12-30 00:01:33', '2025-12-30 00:01:33'),
('6858d89f-9c79-44c5-aefb-33783f5796a4', NULL, '273', 'Product', '\"\"', NULL, NULL, '\"7\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-29 03:12:02', '2025-12-29 03:12:02', '2025-12-29 03:12:02'),
('6a663102-b1b6-4b33-b8ed-db9f9a8eca40', NULL, '248', 'Product', '\"\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, NULL, NULL, NULL, 64, 1, NULL, '2025-12-24 04:08:28', '2025-12-24 04:08:28', '2025-12-24 04:08:28'),
('6f133d5c-6ed2-4b4d-933f-9374f085572f', NULL, '272', 'Hiring Requisition', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 0, 0.00, '2025-12-29 01:12:54', '2025-12-29 01:12:54', '2025-12-29 01:12:54'),
('700cc52d-e4e6-435f-abab-b70d71329bec', NULL, '277', 'Return', '720', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'good', NULL, '8702', NULL, 1, 0.00, '2025-12-29 23:20:43', '2025-12-29 23:20:43', '2025-12-29 23:20:43'),
('7031f928-3f2e-4f02-87be-22ae32a83116', NULL, '271', 'Product', '\"\"', NULL, NULL, '\"58\"', '8702', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2025-12-28 04:21:32', '2025-12-28 04:21:32', '2025-12-28 04:21:32'),
('71fce203-125c-4e05-8e9a-63ecd431ea1e', NULL, '271', 'Product', '\"\"', NULL, NULL, '\"58\"', '8702', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2025-12-28 03:52:38', '2025-12-28 03:52:38', '2025-12-28 03:52:38'),
('725980cb-8067-4a2b-a523-61793fcf91f7', NULL, '289', 'Product', '722', '50', NULL, '64', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 1, 0.00, '2026-01-01 00:10:44', '2026-01-01 00:10:44', '2026-01-01 00:10:44'),
('74d4c21d-c1b6-464a-be94-933ce81e903d', NULL, '288', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2026-01-01 00:06:51', '2026-01-01 00:06:51', '2026-01-01 00:06:51'),
('751e66c0-1639-46e1-a6df-86595ff06289', NULL, '282', 'Return', '718', NULL, NULL, '62', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-30 01:02:53', '2025-12-30 01:02:53', '2025-12-30 01:02:53'),
('76863721-d418-41d6-9279-8f431aaa4e75', NULL, '265', 'Replacement', '\"645\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:20:31', '2025-12-24 06:20:31', '2025-12-24 06:20:31'),
('780c4cc8-e87e-4460-8a68-a88f77b6b379', NULL, '283', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2025-12-30 01:20:12', '2025-12-30 01:20:12', '2025-12-30 01:20:12'),
('7b0d7a12-4efb-4a94-b33b-ac662bdd84ba', NULL, '286', 'Product', '', NULL, NULL, '62', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-30 01:36:44', '2025-12-30 01:36:44', '2025-12-30 01:36:44'),
('7d6b8cec-294e-4372-a1a4-e1192c6a9be6', NULL, '274', 'Product', '\"\"', NULL, NULL, '\"62\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2025-12-29 04:58:50', '2025-12-29 04:58:50', '2025-12-29 04:58:50'),
('7e537dee-0757-49af-abc3-556df42ef305', NULL, '273', 'Product', '\"\"', NULL, NULL, '\"7\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, NULL, 3, 0.00, '2025-12-29 03:15:27', '2025-12-29 03:15:27', '2025-12-29 03:15:27'),
('7e702567-9542-4c75-8733-d21b8db2dcc7', NULL, '289', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2026-01-01 00:07:59', '2026-01-01 00:07:59', '2026-01-01 00:07:59'),
('800a3608-5411-41f1-8400-8c366814fd33', NULL, '269', 'Printing Job', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 46, 10, 10.00, '2025-12-24 06:48:44', '2025-12-24 06:48:44', '2025-12-24 06:48:44'),
('81fb55e6-dc3f-4721-b99e-1e72eddfe503', NULL, '278', 'Product', '719', '49', NULL, '62', '8702', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, NULL, NULL, NULL, NULL, 1, 0.00, '2025-12-29 23:42:48', '2025-12-29 23:42:48', '2025-12-30 05:44:03'),
('8287ed76-3969-4bd4-ab6f-174d76e90edc', NULL, '280', 'Product', '', NULL, NULL, '62', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2025-12-30 00:01:39', '2025-12-30 00:01:39', '2025-12-30 00:01:39'),
('83d37391-1162-48ab-89d2-55cc3c102379', NULL, '272', 'Hiring Requisition', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 66, 0, 0.00, '2025-12-29 01:12:33', '2025-12-29 01:12:33', '2025-12-29 01:12:33'),
('850eca2a-6c01-45b1-a76b-f9242b0bf481', NULL, '272', 'Hiring Requisition', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 67, 0, 0.00, '2025-12-29 01:12:39', '2025-12-29 01:12:39', '2025-12-29 01:12:39'),
('852d4643-7867-41c1-a941-e54f80f66a3b', NULL, '267', 'Replacement', '\"645\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:36:56', '2025-12-24 06:36:56', '2025-12-24 06:36:56'),
('89869033-5c99-432d-bf2f-16234e83080e', NULL, '273', 'Product', '\"\"', NULL, NULL, '\"7\"', '7865', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2025-12-29 03:11:50', '2025-12-29 03:11:50', '2025-12-29 03:11:50'),
('8abd36bb-b112-4801-bc50-fb4640a7eb1a', NULL, '278', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2025-12-29 23:42:16', '2025-12-29 23:42:16', '2025-12-29 23:42:16'),
('91027a30-696c-420f-841e-fa80c91b5aeb', NULL, '249', 'Rental', '\"\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-12-24 01:23:20', '2025-12-24 01:23:20', '2025-12-24 08:56:22'),
('920772fa-0a01-447b-a036-4876c55ef5ad', NULL, '277', 'Return', '720', NULL, NULL, '62', '8702', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'good', NULL, '8702', NULL, 1, 0.00, '2025-12-29 23:16:51', '2025-12-29 23:16:51', '2025-12-29 23:16:51'),
('926af341-198c-489f-aa33-403a6a838215', NULL, '285', 'Return', '710', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'average', NULL, '8702', NULL, 1, 0.00, '2025-12-30 01:35:02', '2025-12-30 01:35:02', '2025-12-30 01:35:02'),
('93170437-332a-4f18-8261-bac1c1e1283c', NULL, '278', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2025-12-29 23:42:13', '2025-12-29 23:42:13', '2025-12-29 23:42:13'),
('933f0ed0-db2c-483f-a17b-5ffdaa9d5af6', NULL, '291', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2026-01-01 00:40:49', '2026-01-01 00:40:49', '2026-01-01 00:40:49'),
('9427d549-31c9-4371-94e4-e38d23aeef77', NULL, '280', 'Product', '', NULL, NULL, '62', '7865', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2025-12-30 00:01:43', '2025-12-30 00:01:43', '2025-12-30 00:01:43'),
('9504a214-9dbe-4b64-8b88-8e84ecf7f0c5', NULL, '278', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2025-12-29 23:42:07', '2025-12-29 23:42:07', '2025-12-29 23:42:07'),
('986c1db4-0c28-41d3-ac55-7212415b2a78', NULL, '261', 'Hiring Requisition', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition accepted at Director Sign-off and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 69, 0, 0.00, '2025-12-24 03:53:47', '2025-12-24 03:53:47', '2025-12-24 03:53:47'),
('9a36bf90-d410-46c2-8b12-a33e72483b74', NULL, NULL, NULL, '722,723,724,725,726,727,728,729,730,731', '50', 8, '64', '7865', '7865', '7865', 'New product purchased from supplier', NULL, '6', NULL, NULL, NULL, NULL, NULL, 10, 50000.00, '2025-12-31 23:56:24', '2025-12-31 23:56:24', '2025-12-31 23:56:24'),
('9ba22fb5-ed62-42df-aab6-9f5b4292a24a', NULL, '257', 'Replacement', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'good,damaged', NULL, '7865', NULL, 0, 0.00, '2025-12-24 05:59:46', '2025-12-24 05:59:46', '2025-12-24 05:59:46'),
('9bfee6bb-aa7a-42d7-9b1c-5f88ddc1f40a', NULL, '267', 'Replacement', '\"645\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:37:02', '2025-12-24 06:37:02', '2025-12-24 06:37:02'),
('a18ef9ea-8bb9-4b00-8b4e-4ae18acc5ae2', NULL, '252', 'Printing Job', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Admin Approval', NULL, '0', NULL, NULL, NULL, NULL, 47, 0, 20.00, '2025-12-24 03:58:45', '2025-12-24 03:58:45', '2025-12-24 03:58:45'),
('a6532e68-e014-4bd6-9172-d39b3f19ffb6', NULL, '290', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2026-01-01 00:33:09', '2026-01-01 00:33:09', '2026-01-01 00:33:09'),
('a944b152-b5a9-4e59-a5f9-8402925d20dc', NULL, '264', 'Replacement', '\"644\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:12:21', '2025-12-24 06:12:21', '2025-12-24 06:12:21'),
('ab0731ad-9e40-410e-ad11-d066d5ef5d77', NULL, '297', 'Hiring Requisition', '', NULL, NULL, '', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 74, 0, 0.00, '2026-01-01 05:29:43', '2026-01-01 05:29:43', '2026-01-01 05:29:43'),
('ae22bcf1-6853-46d9-a372-4abad011a1da', NULL, '262', 'Printing Job', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 20, 20.00, '2025-12-24 05:45:04', '2025-12-24 05:45:04', '2025-12-24 05:45:04'),
('ae4b00e8-8920-413c-90c6-ad0dce588f94', NULL, '257', 'Replacement', '\"644,599\"', NULL, NULL, '\"58,58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'average,damaged', NULL, '7865', NULL, 2, 0.00, '2025-12-24 01:46:31', '2025-12-24 01:46:31', '2025-12-24 08:56:10'),
('aedb3783-198d-44d3-9b2e-8bff63906938', NULL, '248', 'Product', '\"\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-12-24 04:08:39', '2025-12-24 04:08:39', '2025-12-24 04:08:39'),
('af801973-511a-4055-aa22-fbb5218955b5', NULL, '261', 'Hiring Requisition', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition accepted atAdmin Approval', NULL, '1', NULL, '', NULL, NULL, NULL, 0, 0.00, '2025-12-24 04:06:11', '2025-12-24 04:06:11', '2025-12-24 04:06:11'),
('b013efa9-8260-4d42-9a5c-c1c9ca320c02', NULL, '298', 'Return', '722', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'damaged', NULL, '7865', NULL, 1, 0.00, '2026-01-01 05:44:22', '2026-01-01 05:44:22', '2026-01-01 05:44:22'),
('b1159559-a136-4b7e-998a-f36ff7177143', NULL, '275', 'Product', '\"\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2025-12-29 06:46:54', '2025-12-29 06:46:54', '2025-12-29 06:46:54'),
('b2737838-1f2f-402b-9242-9ae57991f400', NULL, '271', 'Product', '\"644\"', NULL, NULL, '\"58\"', '8702', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-28 04:30:00', '2025-12-28 04:30:00', '2025-12-28 04:30:00'),
('b48e2aae-a427-41dc-9033-f460bb551a11', NULL, '298', 'Return', '722', NULL, NULL, '64', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'damaged', NULL, '7865', 72, 1, 0.00, '2026-01-01 05:42:38', '2026-01-01 05:42:38', '2026-01-01 05:42:38'),
('b5ce60c4-7841-437d-ab7b-cfc1a45c46cf', NULL, '248', 'Product', '\"\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, NULL, NULL, NULL, 63, 1, NULL, '2025-12-24 04:08:10', '2025-12-24 04:08:10', '2025-12-24 04:08:10'),
('b6049beb-7c79-4ea2-81e5-8b91aedca818', NULL, '275', 'Product', '\"\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2025-12-29 06:46:39', '2025-12-29 06:46:39', '2025-12-29 06:46:39'),
('b6f85bbe-42c0-47d3-bba2-276d37166b5a', NULL, '292', 'Product', '', NULL, NULL, '64', '8702', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2026-01-01 05:31:35', '2026-01-01 05:31:35', '2026-01-01 05:31:35'),
('b95c2261-d6b6-4ed0-9c16-47b03efe2dec', NULL, '265', 'Replacement', '[]', NULL, NULL, '[]', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'excellent', NULL, '7865', NULL, 0, 0.00, '2025-12-24 06:21:08', '2025-12-24 06:21:08', '2025-12-24 06:21:08'),
('bad83913-9d6e-46db-8c67-4cfd5084da92', NULL, '284', 'Replacement', '711', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'good', NULL, '8702', NULL, 1, 0.00, '2025-12-30 01:25:06', '2025-12-30 01:25:06', '2025-12-30 01:25:06'),
('bb67b82c-adc5-47a0-a2fb-78dd2cd7b1e2', NULL, '240', 'Product', NULL, NULL, NULL, '\"15\"', '8702', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-12-23 06:37:52', '2025-12-23 06:37:52', '2025-12-24 08:56:48'),
('bbc0d7c5-ae37-4f40-87f6-8f22581f2da2', NULL, '270', 'Replacement', '\"644\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'good', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:55:38', '2025-12-24 06:55:38', '2025-12-24 06:55:38'),
('bbc4c88b-c3d2-45f4-a5ba-3588498f5071', NULL, '256', 'Return', '\"607\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 01:45:05', '2025-12-24 01:45:05', '2025-12-24 08:56:14'),
('bd671f11-0d28-4160-92af-62c6700751ca', NULL, '241', 'Product', NULL, NULL, NULL, '\"15,58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, NULL, NULL, NULL, 61, 2, NULL, '2025-12-23 06:38:30', '2025-12-23 06:38:30', '2025-12-24 08:56:44'),
('bfe64303-e5a5-48fc-b8c6-50ee518ec2ab', NULL, '270', 'Replacement', '\"645\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'good', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:55:56', '2025-12-24 06:55:56', '2025-12-24 06:55:56'),
('c13a9343-7356-4cbe-80ac-197cbb40464f', NULL, '281', 'Replacement', '719', NULL, NULL, '62', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'damaged', NULL, '7865', NULL, 1, 0.00, '2025-12-30 00:27:22', '2025-12-30 00:27:22', '2025-12-30 00:27:22'),
('c55bb976-f768-4461-a170-8a8ea295412a', NULL, '292', 'Product', '', NULL, NULL, '64', '8702', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2026-01-01 05:31:25', '2026-01-01 05:31:25', '2026-01-01 05:31:25'),
('c631b6ae-e3a7-49d3-b978-108b03843b03', NULL, '263', 'Replacement', '\"646\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'good', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:09:21', '2025-12-24 06:09:21', '2025-12-24 06:09:21'),
('c7bc8a34-8e47-4954-bb94-e8d5a4f6532b', NULL, '261', 'Hiring Requisition', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 65, 0, 0.00, '2025-12-24 01:49:45', '2025-12-24 01:49:45', '2025-12-24 08:56:06'),
('c7c0e487-262c-42cb-856b-9070c86b6f9e', NULL, '292', 'Product', '', NULL, NULL, '64', '8702', '8702', '8702', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2026-01-01 00:45:58', '2026-01-01 00:45:58', '2026-01-01 00:45:58'),
('c95636f9-02aa-4af7-a0c6-411e52e0dc07', NULL, '288', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2026-01-01 00:06:31', '2026-01-01 00:06:31', '2026-01-01 00:06:31'),
('c9b0dc09-c307-4bcf-8f13-f541ff65891f', NULL, '278', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2025-12-29 23:42:20', '2025-12-29 23:42:20', '2025-12-29 23:42:20'),
('ca2dacb6-15af-4487-a088-320300a6d7f1', NULL, '267', 'Replacement', '\"644\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:37:30', '2025-12-24 06:37:30', '2025-12-24 06:37:30'),
('ca74feaa-2f76-4a84-b7e7-34c43cbf2d59', NULL, '282', 'Return', '718', NULL, NULL, '62', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-30 01:03:10', '2025-12-30 01:03:10', '2025-12-30 01:03:10'),
('cc233d37-d3db-411a-8d8a-76ef74a9d5c5', NULL, '279', 'Return', '719', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'average', NULL, '8702', NULL, 1, 0.00, '2025-12-29 23:45:24', '2025-12-29 23:45:24', '2025-12-29 23:45:24'),
('cdbf1200-1d5c-4165-b324-93b65c549586', NULL, '248', 'Product', '\"\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, NULL, NULL, NULL, 61, 1, NULL, '2025-12-24 01:22:16', '2025-12-24 01:22:16', '2025-12-24 08:56:27'),
('ce347e46-86b6-4333-b208-fd5d300b44ad', NULL, NULL, NULL, '\"692,693,694,695,696,697,698,699,700,701\"', '48', NULL, '\"7\"', '7865', '7865', '7865', 'New product purchased from supplier', NULL, '6', NULL, NULL, NULL, NULL, NULL, 10, 5000.00, '2025-12-29 00:07:41', '2025-12-29 00:07:41', '2025-12-29 00:07:41'),
('ce4d191f-caa3-4359-b02a-5d0574acc08a', NULL, '274', 'Product', '\"\"', NULL, NULL, '\"62\"', '7865', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2025-12-29 04:59:05', '2025-12-29 04:59:05', '2025-12-29 04:59:05'),
('ce66b4bc-3f13-4116-84d4-f9f1aa8ca450', NULL, '273', 'Product', '\"\"', NULL, NULL, '\"7\"', '7865', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2025-12-29 03:11:35', '2025-12-29 03:11:35', '2025-12-29 03:11:35'),
('ceb00920-3c56-4ffd-a695-461515299cfa', NULL, '292', 'Product', '', NULL, NULL, '64', '8702', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2026-01-01 05:31:42', '2026-01-01 05:31:42', '2026-01-01 05:31:42'),
('d35b88f2-b364-42e8-9f95-7b85f5a44bca', NULL, '276', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2025-12-29 23:00:50', '2025-12-29 23:00:50', '2025-12-29 23:00:50'),
('d41bd2bc-a1fa-4399-be35-6227601d1d3a', NULL, '284', 'Replacement', '710', '49', NULL, '62', '8702', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, 'good', NULL, '8702', NULL, 1, 0.00, '2025-12-30 01:25:37', '2025-12-30 01:25:37', '2025-12-30 01:25:37'),
('d5046bf8-4793-4795-9545-fc3f8684414b', NULL, '295', 'Replacement', '722', NULL, NULL, '64', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, 'good', NULL, '7865', 73, 1, 0.00, '2026-01-01 05:28:18', '2026-01-01 05:28:18', '2026-01-01 05:28:18'),
('d85f943b-353d-4ca9-bd17-1da4df44169c', NULL, '288', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2025-12-31 23:57:43', '2025-12-31 23:57:43', '2025-12-31 23:57:43'),
('d862e926-3eb2-4ebc-a391-ac4de6ff2000', NULL, '261', 'Hiring Requisition', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition accepted at 3', NULL, '0', NULL, '', NULL, NULL, 67, 0, 0.00, '2025-12-24 03:47:06', '2025-12-24 03:47:06', '2025-12-24 03:47:06'),
('db1aaea5-482c-480e-9d00-0f2710387123', NULL, '290', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2026-01-01 00:36:32', '2026-01-01 00:36:32', '2026-01-01 00:36:32'),
('db2a08ca-6266-4e20-810e-ea2620c7adab', NULL, '265', 'Replacement', '\"645\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:20:38', '2025-12-24 06:20:38', '2025-12-24 06:20:38'),
('db75cfee-52d5-4abe-9d11-e19609cf8e85', NULL, '262', 'Printing Job', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 47, 20, 20.00, '2025-12-24 05:44:51', '2025-12-24 05:44:51', '2025-12-24 05:44:51'),
('dbfde6ca-e16a-4282-8a66-63e73209031c', NULL, '290', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2026-01-01 00:33:02', '2026-01-01 00:33:02', '2026-01-01 00:33:02'),
('dc570b8b-e9e8-49c8-9f1c-55a492d3d413', NULL, '287', 'Rental', '709', '49', NULL, '62', '8702', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-30 01:40:21', '2025-12-30 01:40:21', '2025-12-30 01:40:21'),
('ddc4523e-bf16-43d2-b69e-13a6106f96ef', NULL, '275', 'Product', '\"\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2025-12-29 06:47:20', '2025-12-29 06:47:20', '2025-12-29 06:47:20'),
('e171d8ad-ceee-4f62-b70b-202c557f88d5', NULL, '290', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2026-01-01 00:33:13', '2026-01-01 00:33:13', '2026-01-01 00:33:13'),
('e1761cf8-7bd8-4bb2-bc0f-074abffe16f7', NULL, '241', 'Product', NULL, NULL, NULL, '\"14,21\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, NULL, NULL, NULL, NULL, 2, NULL, '2025-12-23 06:39:52', '2025-12-23 06:39:52', '2025-12-24 08:56:40'),
('e2d7563c-6ea6-442a-85c0-8dd96f117543', NULL, '283', 'Product', '', NULL, NULL, '62', '8702', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-30 01:20:21', '2025-12-30 01:20:21', '2025-12-30 01:20:21'),
('e472b55f-1705-4d4f-928c-3ff9387a419e', NULL, NULL, NULL, '\"702,703,704,705,706,707,708,709,710,711,712,713,714,715,716,717,718,719,720,721\"', '\"49\"', 1, '\"62\"', '7865', '7865', '7865', 'New product purchased from supplier', NULL, '6', NULL, NULL, NULL, NULL, NULL, 20, 900000.00, '2025-12-29 04:20:31', '2025-12-29 04:20:31', '2025-12-29 12:08:31'),
('e4d811e0-464e-4a66-8e32-dde8fde274fe', NULL, '264', 'Replacement', '\"644\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'excellent', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:12:32', '2025-12-24 06:12:32', '2025-12-24 06:12:32'),
('e51e94c4-0baf-40ef-91d8-9ad184ed524a', NULL, '252', 'Printing Job', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, NULL, NULL, NULL, 46, 0, 20.00, '2025-12-24 01:31:00', '2025-12-24 01:31:00', '2025-12-24 08:56:19'),
('ea61a0eb-b3b1-4abd-98e9-865066f83efd', NULL, '291', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2026-01-01 00:40:57', '2026-01-01 00:40:57', '2026-01-01 00:40:57'),
('eacc47f6-7bcb-4d76-91c7-7888498584cb', NULL, '288', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2026-01-01 00:02:04', '2026-01-01 00:02:04', '2026-01-01 00:02:04'),
('eb8c7d1a-79dc-443d-975a-fd80eef98174', NULL, '291', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2026-01-01 00:41:05', '2026-01-01 00:41:05', '2026-01-01 00:41:05'),
('ebbe5e24-ebab-4957-8266-f2c79673dcc1', NULL, '248', 'Product', '\"\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, NULL, NULL, NULL, 62, 1, NULL, '2025-12-24 04:07:56', '2025-12-24 04:07:56', '2025-12-24 04:07:56'),
('ece90a4b-2dce-4168-a86a-bf8cfaf243d0', NULL, '274', 'Product', '\"\"', NULL, NULL, '\"62\"', '7865', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2025-12-29 04:59:10', '2025-12-29 04:59:10', '2025-12-29 04:59:10'),
('efeb49ab-43ef-441e-8d42-cfb57b764c4f', NULL, '286', 'Product', '', NULL, NULL, '62', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 61, 1, 0.00, '2025-12-30 01:36:25', '2025-12-30 01:36:25', '2025-12-30 01:36:25'),
('f12773be-73ac-4bc1-81f6-148d57de0096', NULL, '291', 'Product', '', NULL, NULL, '64', '7865', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2026-01-01 00:41:01', '2026-01-01 00:41:01', '2026-01-01 00:41:01'),
('f16dcc65-5a13-4a7f-a564-f0ead4a9b0ed', NULL, '263', 'Replacement', '\"646\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'good', NULL, '7865', NULL, 1, 0.00, '2025-12-24 06:09:30', '2025-12-24 06:09:30', '2025-12-24 06:09:30'),
('f2f245cb-c088-40d0-9785-1ec57a15a509', NULL, '275', 'Product', '\"\"', NULL, NULL, '\"58\"', '7865', '7865', '7865', 'Requisition accepted at Finance Review and moved to Manager Approval', NULL, '0', NULL, '', NULL, NULL, 63, 1, 0.00, '2025-12-29 06:47:07', '2025-12-29 06:47:07', '2025-12-29 06:47:07'),
('f2f26bde-ef98-469c-8633-8a7a1a49ca1f', NULL, '272', 'Hiring Requisition', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Director Sign-off', NULL, '0', NULL, '', NULL, NULL, 68, 0, 0.00, '2025-12-29 01:12:44', '2025-12-29 01:12:44', '2025-12-29 01:12:44'),
('f3ee7c34-3679-4c54-88ec-eb6a9c4ff836', NULL, '291', 'Product', '725', '50', NULL, '64', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, NULL, NULL, NULL, NULL, 1, 0.00, '2026-01-01 00:41:28', '2026-01-01 00:41:28', '2026-01-01 00:41:28'),
('f5817037-eb76-4339-ab13-1ad44ddc4bb5', NULL, '272', 'Hiring Requisition', '\"\"', NULL, NULL, '\"\"', '7865', '7865', '7865', 'New Requisition Created', NULL, '0', NULL, '', NULL, NULL, 65, 0, 0.00, '2025-12-29 01:12:10', '2025-12-29 01:12:10', '2025-12-29 01:12:10'),
('f8dad8d2-ead8-499e-8bc9-763fbffd586f', NULL, '273', 'Product', '\"\"', NULL, NULL, '\"7\"', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2025-12-29 03:11:24', '2025-12-29 03:11:24', '2025-12-29 03:11:24'),
('fb5b549f-9801-4147-986e-638a5f397d28', NULL, '286', 'Product', '', NULL, NULL, '62', '7865', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2025-12-30 01:36:39', '2025-12-30 01:36:39', '2025-12-30 01:36:39'),
('fb829f75-46dc-4e3e-af03-75d35663f9e2', NULL, '288', 'Product', '723', '50', NULL, '64', '7865', '7865', '7865', 'Requisition issued.', NULL, '2', NULL, '', NULL, NULL, NULL, 1, 0.00, '2026-01-01 00:11:09', '2026-01-01 00:11:09', '2026-01-01 00:11:09'),
('fc01b3bd-a636-4da1-8415-e4b867b9687f', NULL, '281', 'Replacement', '719', NULL, NULL, '62', '7865', '7865', '7865', 'Requisition approved', NULL, '1', NULL, 'damaged', NULL, '7865', NULL, 1, 0.00, '2025-12-30 00:27:28', '2025-12-30 00:27:28', '2025-12-30 00:27:28'),
('fcf2d7d7-6ea6-4eb0-a4fa-bb4422debb97', NULL, '271', 'Product', '\"\"', NULL, NULL, '\"58\"', '8702', '7865', '7865', 'Requisition approved', NULL, '1', NULL, '', NULL, NULL, NULL, 1, 0.00, '2025-12-28 04:22:36', '2025-12-28 04:22:36', '2025-12-28 04:22:36'),
('fe06fd18-29b2-469f-abc7-37ad84ccad2f', NULL, '286', 'Product', '', NULL, NULL, '62', '7865', '7865', '7865', 'Requisition accepted at HR Approval and moved to Finance Review', NULL, '0', NULL, '', NULL, NULL, 62, 1, 0.00, '2025-12-30 01:36:31', '2025-12-30 01:36:31', '2025-12-30 01:36:31'),
('fe465ead-da70-47dc-bced-0498860f834b', NULL, '271', 'Product', '\"\"', NULL, NULL, '\"58\"', '8702', '7865', '7865', 'Requisition accepted at Manager Approval and moved to Admin Approval', NULL, '0', NULL, '', NULL, NULL, 64, 1, 0.00, '2025-12-28 04:22:21', '2025-12-28 04:22:21', '2025-12-28 04:22:21');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `phone` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `address` text DEFAULT NULL,
  `website_url` text DEFAULT NULL,
  `logo` longtext DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `phone`, `email`, `address`, `website_url`, `logo`, `description`, `created_at`, `updated_at`) VALUES
(1, 'BPATC', '01777777777', 'test1@gmail.com', NULL, NULL, 'uploads/companies/1767082205_695388ddac003.png', NULL, '2025-12-21 01:49:24', '2025-12-30 02:10:05'),
(6, 'test', '01345654345', 'test@gmail.com', NULL, NULL, 'uploads/companies/1767526337_695a4fc1dd322.png', NULL, '2025-12-21 03:38:04', '2026-01-04 05:32:17');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `company_id`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Department', 1, '2025', '2025-12-21 04:15:37', '2026-01-04 05:34:36');

-- --------------------------------------------------------

--
-- Table structure for table `equipments_approveds`
--

CREATE TABLE `equipments_approveds` (
  `id` int(11) NOT NULL,
  `serial_no` varchar(255) DEFAULT NULL,
  `requisitions_id` int(11) DEFAULT NULL,
  `inventory_id` int(11) DEFAULT NULL,
  `quantity` varchar(255) DEFAULT NULL,
  `inventory_items_id` int(11) DEFAULT NULL,
  `item_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `issued_at` date DEFAULT NULL,
  `expected_return_at` date DEFAULT NULL,
  `returned_at` date DEFAULT NULL,
  `returned_quantity` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `replaces_approved_id` bigint(20) UNSIGNED DEFAULT NULL,
  `replacement_note` text DEFAULT NULL,
  `replaced_at` timestamp NULL DEFAULT NULL,
  `replaced_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `equipments_approveds`
--

INSERT INTO `equipments_approveds` (`id`, `serial_no`, `requisitions_id`, `inventory_id`, `quantity`, `inventory_items_id`, `item_category_id`, `type`, `user_id`, `issued_at`, `expected_return_at`, `returned_at`, `returned_quantity`, `status`, `created_at`, `updated_at`, `replaces_approved_id`, `replacement_note`, `replaced_at`, `replaced_by`) VALUES
(1, 'EQP-6785F10D4BE96', 17, 6, '1', 1, NULL, 'Requisition', 7379, NULL, NULL, NULL, NULL, NULL, '2025-01-13 23:00:43', '2025-01-13 23:00:43', NULL, NULL, NULL, NULL),
(6, 'EQP-6785F10D4BE96', 17, 6, '1', 1, NULL, 'Requisition', 7379, NULL, NULL, NULL, NULL, NULL, '2025-01-13 23:07:25', '2025-01-13 23:07:25', NULL, NULL, NULL, NULL),
(11, 'EQP-67860B967602A', 19, 7, '1', 10, NULL, 'Requisition', 4221, NULL, NULL, NULL, NULL, NULL, '2025-01-14 01:00:38', '2025-01-14 01:00:38', NULL, NULL, NULL, NULL),
(14, 'EQP-6787747943A40', 19, 7, '1', 12, NULL, 'Requisition', 4221, NULL, NULL, NULL, NULL, NULL, '2025-01-15 02:40:25', '2025-01-15 02:40:25', NULL, NULL, NULL, NULL),
(19, 'EQP-67878DDAEC60E', 17, 6, '1', 1, NULL, 'Requisition', 7379, NULL, NULL, NULL, NULL, NULL, '2025-01-15 04:28:42', '2025-01-15 04:28:42', NULL, NULL, NULL, NULL),
(20, 'EQP-67878DDAEC60E', 17, 6, '1', 1, NULL, 'Requisition', 7379, NULL, NULL, NULL, NULL, NULL, '2025-01-15 04:28:42', '2025-01-15 04:28:42', NULL, NULL, NULL, NULL),
(21, 'EQP-67878E436D866', 17, 6, '1', 80, NULL, 'Requisition', 7379, NULL, NULL, NULL, NULL, NULL, '2025-01-15 04:30:27', '2025-01-15 04:30:27', NULL, NULL, NULL, NULL),
(22, 'EQP-67878E436D866', 17, 6, '1', 83, NULL, 'Requisition', 7379, NULL, NULL, NULL, NULL, NULL, '2025-01-15 04:30:27', '2025-01-15 04:30:27', NULL, NULL, NULL, NULL),
(23, 'EQP-6787A0E03846E', 17, 6, '1', 88, NULL, 'Requisition', 7379, NULL, NULL, NULL, NULL, NULL, '2025-01-15 05:49:52', '2025-01-15 05:49:52', NULL, NULL, NULL, NULL),
(24, 'EQP-6787A0E03846E', 17, 6, '1', 91, NULL, 'Requisition', 7379, NULL, NULL, NULL, NULL, NULL, '2025-01-15 05:49:52', '2025-01-15 05:49:52', NULL, NULL, NULL, NULL),
(25, 'EQP-682ECF3C345DE', 27, 7, '1', 12, NULL, 'Requisition', 6042, NULL, NULL, NULL, NULL, NULL, '2025-05-22 01:16:12', '2025-05-22 01:16:12', NULL, NULL, NULL, NULL),
(26, 'EQP-682ECF7DA7475', 28, 7, '1', 12, NULL, 'Requisition', 6042, NULL, NULL, NULL, NULL, NULL, '2025-05-22 01:17:17', '2025-05-22 01:17:17', NULL, NULL, NULL, NULL),
(27, 'EQP-682F0FFB20E35', 24, 7, '1', 12, NULL, 'Requisition', 6042, NULL, NULL, NULL, NULL, NULL, '2025-05-22 05:52:27', '2025-05-22 05:52:27', NULL, NULL, NULL, NULL),
(32, 'EQP-682F122772689', 24, 7, '1', 14, NULL, 'Requisition', 6042, NULL, NULL, NULL, NULL, NULL, '2025-05-22 06:01:43', '2025-05-22 06:01:43', NULL, NULL, NULL, NULL),
(33, 'EQP-682F1284DD452', 24, 7, '1', 13, NULL, 'Requisition', 6042, NULL, NULL, NULL, NULL, NULL, '2025-05-22 06:03:16', '2025-05-22 06:03:16', NULL, NULL, NULL, NULL),
(34, 'EQP-682F128BA2DA9', 24, 7, '1', 14, NULL, 'Requisition', 6042, NULL, NULL, NULL, NULL, NULL, '2025-05-22 06:03:23', '2025-05-22 06:03:23', NULL, NULL, NULL, NULL),
(35, 'EQP-682F1496C7E63', 24, 7, '1', 11, NULL, 'Requisition', 6042, NULL, NULL, NULL, NULL, NULL, '2025-05-22 06:12:06', '2025-05-22 06:12:06', NULL, NULL, NULL, NULL),
(36, 'EQP-6832F3B4E20CC', 34, 14, '1', 243, NULL, 'Requisition', 7379, NULL, NULL, NULL, NULL, NULL, '2025-05-25 04:40:52', '2025-05-25 04:40:52', NULL, NULL, NULL, NULL),
(37, 'EQP-683313BED3147', 33, 12, '1', 156, NULL, 'Requisition', 5422, NULL, NULL, NULL, NULL, NULL, '2025-05-25 06:57:34', '2025-05-25 06:57:34', NULL, NULL, NULL, NULL),
(38, 'EQP-68331592391FD', 36, 15, '1', 351, NULL, 'Requisition', 4221, NULL, NULL, NULL, NULL, NULL, '2025-05-25 07:05:22', '2025-05-25 07:05:22', NULL, NULL, NULL, NULL),
(42, 'EQP-683446DED1B23', 41, 14, '1', 245, NULL, 'Requisition', 4221, NULL, NULL, NULL, NULL, NULL, '2025-05-26 04:47:58', '2025-05-26 04:47:58', NULL, NULL, NULL, NULL),
(43, 'EQP-683587E997BF1', 44, 16, '1', 365, NULL, 'Requisition', 6042, NULL, NULL, NULL, NULL, NULL, '2025-05-27 03:37:45', '2025-05-27 03:37:45', NULL, NULL, NULL, NULL),
(44, 'EQP-6835881C2AB1D', 40, 11, '1', 118, NULL, 'Requisition', 7379, NULL, NULL, NULL, NULL, NULL, '2025-05-27 03:38:36', '2025-05-27 03:38:36', NULL, NULL, NULL, NULL),
(45, 'EQP-683588C42AAA3', 45, 14, '1', 129, NULL, 'Requisition', 7379, NULL, NULL, NULL, NULL, NULL, '2025-05-27 03:41:24', '2025-05-27 03:41:24', NULL, NULL, NULL, NULL),
(46, 'EQP-6837FC188005C', 49, 10, '1', 115, NULL, 'Requisition', 7379, NULL, NULL, NULL, NULL, NULL, '2025-05-29 00:18:00', '2025-05-29 00:18:00', NULL, NULL, NULL, NULL),
(47, 'EQP-6837FC188005C', 49, 10, '1', 116, NULL, 'Requisition', 7379, NULL, NULL, NULL, NULL, NULL, '2025-05-29 00:18:00', '2025-05-29 00:18:00', NULL, NULL, NULL, NULL),
(48, 'EQP-691EAEF60F6F4', 52, 18, '1', 366, NULL, 'Requisition', 6390, NULL, NULL, NULL, NULL, NULL, '2025-11-20 00:02:30', '2025-11-20 00:02:30', NULL, NULL, NULL, NULL),
(49, 'EQP-6922AF88EAD9B', 55, 15, '1', 343, NULL, 'Requisition', 7865, NULL, NULL, NULL, NULL, NULL, '2025-11-23 00:54:00', '2025-11-23 00:54:00', NULL, NULL, NULL, NULL),
(50, 'EQP-6922AF88EAD9B', 55, 15, '1', 344, NULL, 'Requisition', 7865, NULL, NULL, NULL, NULL, NULL, '2025-11-23 00:54:01', '2025-11-23 00:54:01', NULL, NULL, NULL, NULL),
(51, 'EQP-6922AF88EAD9B', 55, 15, '1', 346, NULL, 'Requisition', 7865, NULL, NULL, NULL, NULL, NULL, '2025-11-23 00:54:01', '2025-11-23 00:54:01', NULL, NULL, NULL, NULL),
(52, 'EQP-6922AF88EAD9B', 55, 15, '1', 347, NULL, 'Requisition', 7865, NULL, NULL, NULL, NULL, NULL, '2025-11-23 00:54:01', '2025-11-23 00:54:01', NULL, NULL, NULL, NULL),
(53, 'EQP-6922B0FBDDB46', 56, 15, '1', 348, NULL, 'Requisition', 7865, NULL, NULL, NULL, NULL, NULL, '2025-11-23 01:00:11', '2025-11-23 01:00:11', NULL, NULL, NULL, NULL),
(54, 'EQP-6922B0FBDDB46', 56, 15, '1', 349, NULL, 'Requisition', 7865, NULL, NULL, NULL, NULL, NULL, '2025-11-23 01:00:12', '2025-11-23 01:00:12', NULL, NULL, NULL, NULL),
(55, 'EQP-6922B0FBDDB46', 56, 15, '1', 350, NULL, 'Requisition', 7865, NULL, NULL, NULL, NULL, NULL, '2025-11-23 01:00:12', '2025-11-23 01:00:12', NULL, NULL, NULL, NULL),
(56, 'EQP-6922B0FBDDB46', 56, 15, '1', 352, NULL, 'Requisition', 7865, NULL, NULL, NULL, NULL, NULL, '2025-11-23 01:00:12', '2025-11-23 01:00:12', NULL, NULL, NULL, NULL),
(87, 'EQP-6922F2FB7FBF7', 64, 28, '1', 512, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-11-23 05:41:47', '2025-11-23 05:41:47', NULL, NULL, NULL, NULL),
(88, 'EQP-6922F2FB7FBF7', 64, 28, '1', 517, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-11-23 05:41:47', '2025-11-23 05:41:47', NULL, NULL, NULL, NULL),
(97, 'EQP-6927E79B8A272', 71, 33, '1', 555, NULL, 'Requisition', 7865, NULL, NULL, NULL, NULL, NULL, '2025-11-26 23:54:35', '2025-11-26 23:54:35', NULL, NULL, NULL, NULL),
(98, 'EQP-6927E79B8A272', 71, 33, '1', 565, NULL, 'Requisition', 7865, NULL, NULL, NULL, NULL, NULL, '2025-11-26 23:54:35', '2025-11-26 23:54:35', NULL, NULL, NULL, NULL),
(100, 'EQP-692EC3030D8CB', 89, 33, '1', 558, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-02 04:44:19', '2025-12-02 04:44:19', NULL, NULL, NULL, NULL),
(101, 'EQP-692ECFC0ED64D', 90, 34, '1', 561, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-02 05:38:40', '2025-12-02 05:38:40', NULL, NULL, NULL, NULL),
(102, 'EQP-69313369ED2DA', 95, 58, '0', 559, NULL, 'Requisition', 7865, NULL, NULL, NULL, NULL, NULL, '2025-12-04 01:08:26', '2025-12-15 04:49:19', NULL, NULL, NULL, NULL),
(103, 'EQP-693134926CC5B', 96, 58, '0', 560, NULL, 'Requisition', 7865, NULL, NULL, NULL, NULL, NULL, '2025-12-04 01:13:22', '2025-12-15 04:49:19', NULL, NULL, NULL, NULL),
(104, 'EQP-693134926CC5B', 96, 58, '1', 570, NULL, 'Requisition', 7865, NULL, NULL, NULL, NULL, NULL, '2025-12-04 01:13:22', '2025-12-04 01:13:22', NULL, NULL, NULL, NULL),
(106, 'EQP-3705FC-001', 97, 33, '1', 562, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 01:30:27', '2025-12-04 01:30:27', NULL, NULL, NULL, NULL),
(107, 'EQP-3705FC-002', 97, 34, '1', 572, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 01:30:27', '2025-12-04 01:30:27', NULL, NULL, NULL, NULL),
(108, 'EQP-43E36A-001', 98, 39, '1', 585, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 01:34:44', '2025-12-04 01:34:44', NULL, NULL, NULL, NULL),
(109, 'EQP-43E36A-002', 98, 40, '1', 595, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 01:34:44', '2025-12-04 01:34:44', NULL, NULL, NULL, NULL),
(110, 'EQP-CDDBBB-001', 102, 39, '1', 586, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 06:18:04', '2025-12-04 06:18:04', NULL, NULL, NULL, NULL),
(111, 'EQP-CDDBBB-002', 102, 17, '1', 358, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 06:18:05', '2025-12-04 06:18:05', NULL, NULL, NULL, NULL),
(112, 'EQP-C8110C-001', 101, 39, '1', 589, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 06:37:00', '2025-12-04 06:37:00', NULL, NULL, NULL, NULL),
(113, 'EQP-C8110C-002', 101, 28, '1', 513, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 06:37:00', '2025-12-04 06:37:00', NULL, NULL, NULL, NULL),
(114, 'EQP-C8110C-003', 101, 29, '1', 518, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 06:37:00', '2025-12-04 06:37:00', NULL, NULL, NULL, NULL),
(115, 'EQP-C8110C-004', 101, 32, '1', 549, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 06:37:00', '2025-12-04 06:37:00', NULL, NULL, NULL, NULL),
(116, 'EQP-C8110C-005', 101, 32, '1', 551, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 06:37:00', '2025-12-04 06:37:00', NULL, NULL, NULL, NULL),
(117, 'EQP-C8110C-006', 101, 32, '1', 550, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 06:37:00', '2025-12-04 06:37:00', NULL, NULL, NULL, NULL),
(118, 'EQP-C8110C-007', 101, 32, '1', 552, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 06:37:01', '2025-12-04 06:37:01', NULL, NULL, NULL, NULL),
(119, 'EQP-C8110C-008', 101, 32, '1', 553, NULL, 'Requisition', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-04 06:37:01', '2025-12-04 06:37:01', NULL, NULL, NULL, NULL),
(120, 'EQP-D1EDCE-001', 117, 40, '1', 596, NULL, 'Rent', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-07 03:32:45', '2025-12-07 03:32:45', NULL, NULL, NULL, NULL),
(121, 'EQP-D1EDCE-002', 117, 32, '1', 545, NULL, 'Rent', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-07 03:32:45', '2025-12-07 03:32:45', NULL, NULL, NULL, NULL),
(122, 'EQP-D1EDCE-003', 117, 32, '1', 546, NULL, 'Rent', 8702, NULL, NULL, NULL, NULL, NULL, '2025-12-07 03:32:45', '2025-12-07 03:32:45', NULL, NULL, NULL, NULL),
(123, 'EQP-C6D252-001', 118, 39, '1', 587, NULL, 'Rent', 8702, '2025-12-07', '2025-12-08', NULL, NULL, NULL, '2025-12-07 03:37:16', '2025-12-07 03:37:16', NULL, NULL, NULL, NULL),
(124, 'EQP-AABA4B-001', 119, 39, '0', 588, NULL, 'Rent', 7865, '2025-12-07', '2025-12-08', NULL, NULL, NULL, '2025-12-07 04:42:50', '2025-12-15 05:14:28', NULL, NULL, NULL, NULL),
(125, 'EQP-B41B5C-001', 120, 39, '0', 590, NULL, 'Rent', 7865, '2025-12-07', '2025-12-08', NULL, NULL, NULL, '2025-12-07 04:58:03', '2025-12-15 05:22:52', NULL, NULL, NULL, NULL),
(126, 'EQP-B41B5C-002', 120, 40, '0', 600, NULL, 'Rent', 7865, '2025-12-07', '2025-12-08', NULL, NULL, NULL, '2025-12-07 04:58:03', '2025-12-15 05:27:34', NULL, NULL, NULL, NULL),
(127, 'EQP-F895E1-001', 121, 39, '0', 590, NULL, 'Rent', 7865, '2025-12-07', '2025-12-08', NULL, NULL, NULL, '2025-12-07 05:02:55', '2025-12-15 05:33:53', NULL, NULL, NULL, NULL),
(128, 'EQP-F895E1-002', 121, 40, '0', 600, NULL, 'Rent', 7865, '2025-12-07', '2025-12-08', NULL, NULL, NULL, '2025-12-07 05:02:55', '2025-12-15 05:37:37', NULL, NULL, NULL, NULL),
(129, 'EQP-E48530-001', 132, 40, '1', 597, NULL, 'Product', 8702, '2025-12-09', NULL, NULL, NULL, NULL, '2025-12-09 04:05:18', '2025-12-09 04:05:18', NULL, NULL, NULL, NULL),
(130, 'EQP-E48530-002', 132, 39, '1', 590, NULL, 'Product', 8702, '2025-12-09', NULL, NULL, NULL, NULL, '2025-12-09 04:05:18', '2025-12-09 04:05:18', NULL, NULL, NULL, NULL),
(131, 'EQP-E48530-003', 132, 29, '1', 520, NULL, 'Product', 8702, '2025-12-09', NULL, NULL, NULL, NULL, '2025-12-09 04:05:18', '2025-12-09 04:05:18', NULL, NULL, NULL, NULL),
(132, 'EQP-E48530-004', 132, 29, '1', 519, NULL, 'Product', 8702, '2025-12-09', NULL, NULL, NULL, NULL, '2025-12-09 04:05:18', '2025-12-09 04:05:18', NULL, NULL, NULL, NULL),
(133, 'EQP-388ACE-001', 138, 40, '0', 599, NULL, 'Rental', 7865, '2025-12-11', '2025-12-12', NULL, NULL, NULL, '2025-12-11 04:25:39', '2025-12-15 05:57:20', NULL, NULL, NULL, NULL),
(134, 'EQP-906049-001', 144, 40, '1', 598, NULL, 'New Purchase', NULL, '2025-12-14', NULL, '2025-12-14', 1, NULL, '2025-12-14 00:05:29', '2025-12-14 03:41:56', NULL, NULL, NULL, NULL),
(135, 'EQP-906049-002', 144, 40, '1', 599, NULL, 'New Purchase', NULL, '2025-12-14', NULL, '2025-12-14', 1, NULL, '2025-12-14 00:05:29', '2025-12-14 03:58:16', NULL, NULL, NULL, NULL),
(136, 'EQP-D7712D-001', 148, 39, '1', 591, NULL, 'New Purchase', 8702, '2025-12-14', NULL, NULL, NULL, NULL, '2025-12-14 00:59:57', '2025-12-14 00:59:57', NULL, NULL, NULL, NULL),
(137, 'EQP-D7712D-002', 148, 40, '1', 601, NULL, 'New Purchase', 8702, '2025-12-14', NULL, NULL, NULL, NULL, '2025-12-14 00:59:57', '2025-12-14 00:59:57', NULL, NULL, NULL, NULL),
(139, 'EQP-55146D-R-0001', 169, 40, '1', 598, NULL, 'Replacement', 8702, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 02:01:41', '2025-12-15 02:01:41', NULL, NULL, NULL, NULL),
(140, 'EQP-A8F6CB-R-0001', 170, 40, '1', 599, NULL, 'Replacement', 8702, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 02:05:30', '2025-12-15 02:05:30', NULL, NULL, NULL, NULL),
(141, 'EQP-F65220-R-0001', 171, 40, '1', 600, NULL, 'Replacement', 8702, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 03:23:27', '2025-12-15 03:23:27', NULL, NULL, NULL, NULL),
(142, 'EQP-B2D0D5-0001', 172, 39, '0', 592, NULL, 'New Purchase', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 04:03:23', '2025-12-15 06:12:00', NULL, NULL, NULL, NULL),
(143, 'EQP-B2D0D5-0002', 172, 40, '0', 602, NULL, 'New Purchase', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 04:03:23', '2025-12-15 06:23:56', NULL, NULL, NULL, NULL),
(144, 'EQP-B2D0D5-0003', 172, 39, '0', 593, NULL, 'New Purchase', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 04:03:23', '2025-12-15 06:44:36', NULL, NULL, NULL, NULL),
(145, 'EQP-B2D0D5-0004', 172, 40, '0', 603, NULL, 'New Purchase', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 04:03:23', '2025-12-17 01:29:28', NULL, NULL, NULL, NULL),
(146, 'EQP-B2D0D5-0005', 172, 39, '0', 594, NULL, 'New Purchase', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 04:03:23', '2025-12-17 23:21:17', NULL, NULL, '2025-12-17 23:21:17', NULL),
(147, 'EQP-B2D0D5-0006', 172, 40, '0', 604, NULL, 'New Purchase', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 04:03:23', '2025-12-17 23:51:08', NULL, NULL, '2025-12-17 23:51:08', NULL),
(148, 'EQP-B2D0D5-0007', 172, 39, '0', 609, NULL, 'New Purchase', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 04:03:23', '2025-12-18 00:02:06', NULL, NULL, '2025-12-18 00:02:06', NULL),
(149, 'EQP-B2D0D5-0008', 172, 39, '0', 608, NULL, 'New Purchase', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 04:03:23', '2025-12-18 00:16:38', NULL, NULL, '2025-12-18 00:16:38', NULL),
(150, 'EQP-B2D0D5-0009', 172, 39, '0', 606, NULL, 'New Purchase', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 04:03:24', '2025-12-18 00:19:47', NULL, NULL, '2025-12-18 00:19:47', NULL),
(151, 'EQP-B2D0D5-0010', 172, 39, '0', 605, NULL, 'New Purchase', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 04:03:24', '2025-12-22 00:35:30', NULL, NULL, '2025-12-22 00:35:30', NULL),
(152, 'EQP-F5DF21-R-0001', 173, 39, '0', 613, NULL, 'Replacement', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 04:49:19', '2025-12-24 05:59:46', NULL, NULL, '2025-12-24 05:59:46', NULL),
(154, 'EQP-44B8E2-R-0001', 174, 39, '0', 610, NULL, 'Replacement', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 05:14:28', '2025-12-24 05:59:46', NULL, NULL, '2025-12-24 05:59:46', NULL),
(155, 'EQP-C34C6F-R-0001', 175, 39, '1', 588, NULL, 'Replacement', NULL, '2025-12-15', NULL, '2025-12-24', 1, NULL, '2025-12-15 05:22:52', '2025-12-24 00:41:36', NULL, NULL, NULL, NULL),
(156, 'EQP-6149E9-R-0001', 176, 39, '1', 607, NULL, 'Replacement', NULL, '2025-12-15', NULL, '2025-12-24', 1, NULL, '2025-12-15 05:27:34', '2025-12-24 05:46:54', NULL, NULL, NULL, NULL),
(157, 'EQP-10C1B3-R-0001', 177, 39, '0', 611, NULL, 'Replacement', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 05:33:53', '2025-12-24 06:10:06', NULL, NULL, '2025-12-24 06:10:06', NULL),
(160, 'EQP-1D28C9-R-0001', 178, 39, '0', 612, NULL, 'Replacement', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 05:37:37', '2025-12-24 06:12:48', NULL, NULL, '2025-12-24 06:12:48', NULL),
(161, 'EQP-7E97A7-0001', 180, 39, '0', 590, NULL, 'Rental', 7865, '2025-12-15', '2025-12-16', NULL, NULL, NULL, '2025-12-15 05:52:55', '2025-12-24 06:21:08', NULL, NULL, '2025-12-24 06:21:08', NULL),
(162, 'EQP-050000-R-0001', 181, 39, '0', 613, NULL, 'Replacement', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 05:57:20', '2025-12-24 06:36:10', NULL, NULL, '2025-12-24 06:36:10', NULL),
(163, 'EQP-0C2023-R-0001', 182, 39, '1', 614, NULL, 'Replacement', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 06:12:00', '2025-12-22 00:35:30', NULL, NULL, '2025-12-22 00:35:30', NULL),
(164, 'EQP-C6D547-R-0001', 183, 40, '0', 599, NULL, 'Replacement', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 06:23:56', '2025-12-24 06:37:30', NULL, NULL, '2025-12-24 06:37:30', NULL),
(165, 'EQP-47A123-R-0001', 184, 39, '0', 590, NULL, 'Replacement', 7865, '2025-12-15', NULL, NULL, NULL, NULL, '2025-12-15 06:44:36', '2025-12-24 06:55:02', NULL, NULL, '2025-12-24 06:55:02', NULL),
(166, 'EQP-C73EC1-0001', 186, 40, '0', 600, NULL, 'New Purchase', 7865, '2025-12-17', NULL, NULL, NULL, NULL, '2025-12-17 00:21:48', '2025-12-24 06:55:56', NULL, NULL, '2025-12-24 06:55:56', NULL),
(167, 'EQP-467B92-0001', 187, 40, '1', 600, NULL, 'New Purchase', 7865, '2025-12-17', NULL, NULL, NULL, NULL, '2025-12-17 00:23:00', '2025-12-17 00:23:00', NULL, NULL, NULL, NULL),
(168, 'EQP-65428E-0001', 188, 39, '1', 592, NULL, 'New Purchase', 7865, '2025-12-17', NULL, NULL, NULL, NULL, '2025-12-17 00:24:22', '2025-12-17 00:24:22', NULL, NULL, NULL, NULL),
(170, 'EQP-049C5F-0001', 189, 39, '1', 593, NULL, 'New Purchase', 7865, '2025-12-17', NULL, NULL, NULL, NULL, '2025-12-17 00:29:20', '2025-12-17 00:29:20', NULL, NULL, NULL, NULL),
(171, 'EQP-2513E8-0001', 190, 39, '1', 615, NULL, 'New Purchase', 7865, '2025-12-17', NULL, NULL, NULL, NULL, '2025-12-17 00:41:54', '2025-12-17 00:41:54', NULL, NULL, NULL, NULL),
(172, 'EQP-80171B-0001', 192, 39, '1', 616, NULL, 'Product', 7865, '2025-12-17', NULL, NULL, NULL, NULL, '2025-12-17 01:04:56', '2025-12-17 23:21:17', NULL, NULL, '2025-12-17 23:21:17', NULL),
(176, 'EQP-E74344-R-0001', 217, 39, '1', 617, NULL, 'Replacement', 7865, '2025-12-18', NULL, NULL, NULL, NULL, '2025-12-18 00:02:06', '2025-12-18 00:02:06', NULL, NULL, NULL, NULL),
(177, 'EQP-5E8161-R-0001', 218, 39, '1', 618, NULL, 'Replacement', 7865, '2025-12-18', NULL, NULL, NULL, NULL, '2025-12-18 00:16:38', '2025-12-24 06:55:02', NULL, NULL, '2025-12-24 06:55:02', NULL),
(178, 'EQP-2B09FC-R-0001', 219, 39, '1', 614, NULL, 'Replacement', 7865, '2025-12-18', NULL, NULL, NULL, NULL, '2025-12-18 00:19:47', '2025-12-18 00:19:47', NULL, NULL, NULL, NULL),
(179, 'EQP-8C7236-0001', 222, 39, '1', 619, NULL, 'Product', 7865, '2025-12-18', NULL, NULL, NULL, NULL, '2025-12-18 04:34:16', '2025-12-18 04:34:16', NULL, NULL, NULL, NULL),
(180, 'EQP-1D5761-R-0001', 223, 43, '1', 642, NULL, 'Replacement', NULL, '2025-12-22', NULL, '2025-12-23', 1, NULL, '2025-12-22 00:35:30', '2025-12-23 03:17:06', NULL, NULL, NULL, NULL),
(181, 'EQP-2EA266-0001', 243, 43, '1', 642, NULL, 'Rental', 7865, '2025-12-24', '2025-12-24', NULL, NULL, NULL, '2025-12-23 23:17:54', '2025-12-23 23:17:54', NULL, NULL, NULL, NULL),
(182, 'EQP-421448-0001', 244, 43, '1', 643, 58, 'Rental', 7865, '2025-12-24', '2025-12-25', NULL, NULL, NULL, '2025-12-23 23:21:40', '2025-12-23 23:21:40', NULL, NULL, NULL, NULL),
(183, 'EQP-DC6CD8-0001', 222, 43, '1', 644, 58, 'Product', 7865, '2025-12-24', NULL, NULL, NULL, NULL, '2025-12-23 23:22:37', '2025-12-24 06:55:56', NULL, NULL, '2025-12-24 06:55:56', NULL),
(184, 'EQP-BEF6F9-0001', 192, 43, '1', 645, 58, 'Product', NULL, '2025-12-24', NULL, '2025-12-24', 1, NULL, '2025-12-23 23:24:44', '2025-12-24 06:37:30', NULL, NULL, '2025-12-24 06:37:30', NULL),
(185, 'EQP-1B9249-0001', 248, 43, '1', 642, 58, 'Product', 7865, '2025-12-24', NULL, NULL, NULL, NULL, '2025-12-24 05:18:41', '2025-12-24 05:18:41', NULL, NULL, NULL, NULL),
(186, 'EQP-0B6D47-0001', 249, 43, '1', 643, 58, 'Rental', 7865, '2025-12-24', '2025-12-25', NULL, NULL, NULL, '2025-12-24 05:23:12', '2025-12-24 05:23:12', NULL, NULL, NULL, NULL),
(193, 'EQP-1CA5B6-R-0001', 257, 39, '1', 588, 58, 'Replacement', 7865, '2025-12-24', NULL, NULL, NULL, NULL, '2025-12-24 05:59:46', '2025-12-24 05:59:46', NULL, NULL, NULL, NULL),
(194, 'EQP-1CA5B6-R-0002', 257, 43, '1', 646, 58, 'Replacement', 7865, '2025-12-24', NULL, NULL, NULL, NULL, '2025-12-24 05:59:46', '2025-12-24 06:10:06', NULL, NULL, '2025-12-24 06:10:06', NULL),
(195, 'EQP-E46A62-R-0001', 263, 43, '1', 644, 58, 'Replacement', 7865, '2025-12-24', NULL, NULL, NULL, NULL, '2025-12-24 06:10:06', '2025-12-24 06:10:06', NULL, NULL, NULL, NULL),
(196, 'EQP-09EBFD-R-0001', 264, 43, '1', 645, 58, 'Replacement', 7865, '2025-12-24', NULL, NULL, NULL, NULL, '2025-12-24 06:12:48', '2025-12-24 06:12:48', NULL, NULL, NULL, NULL),
(197, 'EQP-4A964C-R-0001', 265, 43, '1', 644, 58, 'Replacement', 7865, '2025-12-24', NULL, NULL, NULL, NULL, '2025-12-24 06:21:08', '2025-12-24 06:21:08', NULL, NULL, NULL, NULL),
(198, 'EQP-A406C7-R-0001', 266, 43, '1', 645, 58, 'Replacement', 7865, '2025-12-24', NULL, NULL, NULL, NULL, '2025-12-24 06:36:10', '2025-12-24 06:36:10', NULL, NULL, NULL, NULL),
(199, 'EQP-9E1626-R-0001', 267, 43, '1', 644, 58, 'Replacement', NULL, '2025-12-24', NULL, '2025-12-24', 1, NULL, '2025-12-24 06:37:29', '2025-12-24 06:50:35', NULL, NULL, NULL, NULL),
(200, 'EQP-68D450-R-0001', 219, 43, '1', 644, 58, 'Replacement', 7865, '2025-12-24', NULL, NULL, NULL, NULL, '2025-12-24 06:55:02', '2025-12-24 06:55:02', NULL, NULL, NULL, NULL),
(201, 'EQP-CA89A0-R-0001', 270, 43, '1', 645, 58, 'Replacement', 7865, '2025-12-24', NULL, NULL, NULL, NULL, '2025-12-24 06:55:56', '2025-12-24 06:55:56', NULL, NULL, NULL, NULL),
(202, 'EQP-8B5AAA-0001', 271, 43, '1', 644, 58, 'Product', 8702, '2025-12-28', NULL, NULL, NULL, NULL, '2025-12-28 04:30:00', '2025-12-28 04:30:00', NULL, NULL, NULL, NULL),
(203, 'EQP-10743D-0001', 273, 14, '1', 252, 7, 'Product', 7865, '2025-12-29', NULL, NULL, NULL, NULL, '2025-12-29 03:16:49', '2025-12-29 03:16:49', NULL, NULL, NULL, NULL),
(204, 'EQP-10743D-0002', 273, 10, '1', 124, 7, 'Product', 7865, '2025-12-29', NULL, NULL, NULL, NULL, '2025-12-29 03:16:49', '2025-12-29 03:16:49', NULL, NULL, NULL, NULL),
(205, 'EQP-10743D-0003', 273, 44, '1', 661, 7, 'Product', 7865, '2025-12-29', NULL, NULL, NULL, NULL, '2025-12-29 03:16:49', '2025-12-29 03:16:49', NULL, NULL, NULL, NULL),
(206, 'EQP-FED6C0-0001', 274, 49, '0', 721, 62, 'Product', 7865, '2025-12-29', NULL, NULL, NULL, NULL, '2025-12-29 04:59:43', '2025-12-30 00:28:23', NULL, NULL, '2025-12-30 00:28:23', NULL),
(207, 'EQP-E11128-0001', 275, 39, '1', 614, 58, 'Product', 7865, '2025-12-29', NULL, NULL, NULL, NULL, '2025-12-29 06:48:46', '2025-12-29 06:48:46', NULL, NULL, NULL, NULL),
(208, 'EQP-5229F2-0001', 276, 49, '1', 720, 62, 'Product', NULL, '2025-12-30', NULL, '2025-12-30', 1, NULL, '2025-12-29 23:01:57', '2025-12-29 23:20:43', NULL, NULL, NULL, NULL),
(209, 'EQP-811534-0001', 278, 49, '1', 719, 62, 'Product', NULL, '2025-12-30', NULL, '2025-12-30', 1, NULL, '2025-12-29 23:42:48', '2025-12-30 00:28:23', NULL, NULL, '2025-12-30 00:28:23', NULL),
(210, 'EQP-8459F5-0001', 280, 49, '1', 719, 62, 'Product', 7865, '2025-12-30', NULL, NULL, NULL, NULL, '2025-12-30 00:02:16', '2025-12-30 00:02:16', NULL, NULL, NULL, NULL),
(211, 'EQP-73B264-R-0001', 281, 49, '1', 718, 62, 'Replacement', NULL, '2025-12-30', NULL, '2025-12-30', 1, NULL, '2025-12-30 00:28:23', '2025-12-30 01:03:10', NULL, NULL, NULL, NULL),
(212, 'EQP-8C8431-0001', 283, 49, '0', 711, 62, 'Product', 8702, '2025-12-30', NULL, NULL, NULL, NULL, '2025-12-30 01:20:40', '2025-12-30 01:25:37', NULL, NULL, '2025-12-30 01:25:37', NULL),
(213, 'EQP-1A8133-R-0001', 284, 49, '1', 710, 62, 'Replacement', NULL, '2025-12-30', NULL, '2025-12-30', 1, NULL, '2025-12-30 01:25:37', '2025-12-30 01:35:19', NULL, NULL, NULL, NULL),
(214, 'EQP-1D0847-0001', 286, 49, '1', 710, 62, 'Product', 7865, '2025-12-30', NULL, NULL, NULL, NULL, '2025-12-30 01:37:05', '2025-12-30 01:37:05', NULL, NULL, NULL, NULL),
(215, 'EQP-5C2508-0001', 287, 49, '1', 709, 62, 'Rental', 8702, '2025-12-30', '2025-12-31', NULL, NULL, NULL, '2025-12-30 01:40:21', '2025-12-30 01:40:21', NULL, NULL, NULL, NULL),
(216, 'EQP-43D4F0-0001', 289, 50, '1', 722, 64, 'Product', NULL, '2026-01-01', NULL, '2026-01-01', 1, NULL, '2026-01-01 00:10:44', '2026-01-01 05:44:22', NULL, NULL, NULL, NULL),
(217, 'EQP-DD04B2-0001', 288, 50, '1', 723, 64, 'Product', 7865, '2026-01-01', NULL, NULL, NULL, NULL, '2026-01-01 00:11:09', '2026-01-01 00:11:09', NULL, NULL, NULL, NULL),
(218, 'EQP-743CB2-0001', 290, 50, '1', 724, 64, 'Product', 7865, '2026-01-01', NULL, NULL, NULL, NULL, '2026-01-01 00:37:11', '2026-01-01 00:37:11', NULL, NULL, NULL, NULL),
(219, 'EQP-8DDFFE-0001', 291, 50, '1', 725, 64, 'Product', 7865, '2026-01-01', NULL, NULL, NULL, NULL, '2026-01-01 00:41:28', '2026-01-01 00:41:28', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext DEFAULT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `serial_no` varchar(255) DEFAULT NULL,
  `item_category_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `supplier_id` bigint(20) DEFAULT NULL,
  `quantity` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `serial_no`, `item_category_id`, `item_id`, `user_id`, `supplier_id`, `quantity`, `price`, `description`, `status`, `created_at`, `updated_at`) VALUES
(4, 'IS-000003', 6, 4, '4221', NULL, '33', '33333', 'dsadas', NULL, '2025-01-10 09:39:26', '2025-01-15 04:24:23'),
(6, 'IS-000005', 1, 3, '5422', NULL, '17', '444', 'assa', NULL, '2025-01-10 09:41:12', '2025-01-15 05:49:52'),
(7, 'IS-000006', 2, 1, '5422', NULL, '4', '4443143', 'dasd', NULL, '2025-01-10 09:42:08', '2025-05-22 07:27:12'),
(8, 'ITM-67878CEAEAEB8', 2, 1, '5422', NULL, '5', '333', 'weqwe', NULL, '2025-01-15 04:24:42', '2025-01-15 04:24:42'),
(9, 'ITM-67879076DFD3C', 6, 4, '6042', NULL, '20', '3339', 'sd', NULL, '2025-01-15 04:39:50', '2025-01-15 04:39:50'),
(10, 'ITM-6787A922CBB28', 7, 6, '6042', NULL, '16', '20', 'This person Stock this Item', NULL, '2025-01-15 06:25:06', '2025-12-29 03:16:49'),
(11, 'ITM-6832E585D0767', 7, 6, '2790', NULL, '2', '5000', NULL, NULL, '2025-05-25 03:40:21', '2025-05-27 03:38:36'),
(12, 'ITM-6832EA6619799', 7, 6, '6042', NULL, '99', '500000', 'fdfd', NULL, '2025-05-25 04:01:10', '2025-05-25 06:57:34'),
(13, 'ITM-6832EBAD70470', 7, 6, '6042', NULL, '5', '50000', '5 ti printer', NULL, '2025-05-25 04:06:37', '2025-05-25 04:06:37'),
(14, 'ITM-6832F21407327', 7, 6, '5422', NULL, '94', '100000', NULL, NULL, '2025-05-25 04:33:56', '2025-12-29 03:16:49'),
(15, 'ITM-6833147EECC79', 12, 7, '5422', NULL, '0', '10000', 'dasd', NULL, '2025-05-25 07:00:46', '2025-11-23 01:00:12'),
(16, 'ISC-68344598DF20B', 15, 8, '6042', NULL, '2', '5455', 'dasd', NULL, '2025-05-26 04:42:32', '2025-05-27 03:37:45'),
(17, 'ISC-6834595F670BC', 15, 9, '5422', NULL, '9', '1500', 'dasd', NULL, '2025-05-26 06:06:55', '2025-12-04 06:18:05'),
(18, 'ISC-691EAD3061E91', 21, 11, '6390', NULL, '0', '125', NULL, NULL, '2025-11-19 23:54:56', '2025-11-20 00:02:30'),
(22, 'ISC-6922B40609993', 12, 7, '2676', NULL, '55', '125', NULL, NULL, '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(23, 'ISC-6922B43782F00', 12, 7, '2676', NULL, '1', '125', NULL, NULL, '2025-11-23 01:13:59', '2025-11-23 01:13:59'),
(28, 'ISC-6922F27BBE884', 21, 11, '7865', NULL, '0', '8000', NULL, NULL, '2025-11-23 05:39:39', '2025-12-04 06:37:01'),
(29, 'ISC-6922F295C5B3F', 21, 13, '7865', NULL, '2', '5000', NULL, NULL, '2025-11-23 05:40:05', '2025-12-09 04:05:18'),
(32, 'ISC-6926A3EE65BA3', 56, 14, '7865', NULL, '3', '125', NULL, NULL, '2025-11-26 00:53:34', '2025-12-07 03:32:45'),
(39, 'ISC-693139250627F', 58, 15, '7865', NULL, '18', '45000', NULL, NULL, '2025-12-04 01:32:53', '2025-12-29 06:48:46'),
(40, 'ISC-6931394188308', 58, 16, '7865', NULL, '0', '38000', NULL, NULL, '2025-12-04 01:33:21', '2025-12-17 00:23:00'),
(43, 'ISC-6943F37047FEE', 58, 15, '8702', NULL, '8', '5000', NULL, NULL, '2025-12-18 06:28:32', '2025-12-28 04:30:00'),
(44, 'ISC-6947E7535DAFD', 7, 6, '8702', NULL, '9', '5000', 'sdasdasdasd', NULL, '2025-12-21 06:25:55', '2025-12-29 03:16:49'),
(45, 'ISC-6947E7D568930', 15, 9, '8702', 1, '10', '400', 'dawd', NULL, '2025-12-21 06:28:05', '2025-12-21 06:46:31'),
(46, 'ISC-695211E4AE158', 12, 7, '7865', 1, '10', '5000', NULL, NULL, '2025-12-28 23:30:12', '2025-12-28 23:30:12'),
(47, 'ISC-6952199EC061D', 15, 9, '7865', 1, '10', '5000', NULL, NULL, '2025-12-29 00:03:10', '2025-12-29 00:03:10'),
(48, 'ISC-69521AAD915AA', 7, 6, '7865', 1, '10', '5000', NULL, NULL, '2025-12-29 00:07:41', '2025-12-29 00:07:41'),
(49, 'ISC-695255EED7F7E', 62, 20, '7865', 1, '17', '45000', NULL, NULL, '2025-12-29 04:20:30', '2025-12-30 01:40:21'),
(50, 'ISC-69560C8804E4E', 64, 21, '7865', 8, '8', '5000', NULL, NULL, '2025-12-31 23:56:24', '2026-01-04 00:09:02');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_items`
--

CREATE TABLE `inventory_items` (
  `id` int(11) NOT NULL,
  `inventory_id` int(11) DEFAULT NULL,
  `item_number` varchar(255) DEFAULT NULL,
  `item_category_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `quantity` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory_items`
--

INSERT INTO `inventory_items` (`id`, `inventory_id`, `item_number`, `item_category_id`, `item_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 6, 'ITEM-001', 1, 3, '0', '2025-01-10 09:41:12', '2025-01-13 23:00:43'),
(2, 6, 'ITEM-002', 1, 3, '1', '2025-01-10 09:41:12', '2025-01-10 09:41:12'),
(3, 6, 'ITEM-003', 1, 3, '1', '2025-01-10 09:41:12', '2025-01-10 09:41:12'),
(4, 6, 'ITEM-004', 1, 3, '1', '2025-01-10 09:41:12', '2025-01-10 09:41:12'),
(10, 7, 'ITEM-006', 2, 1, '1', '2025-01-10 09:42:08', '2025-01-14 01:00:38'),
(11, 7, 'ITEM-007', 2, 1, '0', '2025-01-10 09:42:09', '2025-05-22 06:12:06'),
(12, 7, 'ITEM-008', 2, 1, '0', '2025-01-10 09:42:09', '2025-05-22 07:27:12'),
(13, 7, 'ITEM-009', 2, 1, '1', '2025-01-10 09:42:09', '2025-05-22 06:03:16'),
(14, 7, 'ITEM-010', 2, 1, '0', '2025-01-10 09:42:09', '2025-05-22 06:17:34'),
(15, 6, 'ITEM-005', 1, 3, '1', '2025-01-10 09:47:56', '2025-01-10 09:47:56'),
(16, 6, 'ITEM-006', 1, 3, '1', '2025-01-10 09:47:56', '2025-01-10 09:47:56'),
(20, 2, 'ITEM-001', 6, 4, '1', '2025-01-10 10:03:08', '2025-01-10 10:03:08'),
(21, 2, 'ITEM-002', 6, 4, '1', '2025-01-10 10:03:08', '2025-01-10 10:03:08'),
(22, 2, 'ITEM-003', 6, 4, '1', '2025-01-10 10:03:08', '2025-01-10 10:03:08'),
(23, 2, 'ITEM-004', 6, 4, '1', '2025-01-10 10:03:08', '2025-01-10 10:03:08'),
(24, 2, 'ITEM-005', 6, 4, '1', '2025-01-10 10:03:08', '2025-01-10 10:03:08'),
(25, 2, 'ITEM-006', 6, 4, '1', '2025-01-10 10:03:08', '2025-01-10 10:03:08'),
(26, 4, 'ITEM-001', 6, 5, '1', '2025-01-10 10:03:59', '2025-01-10 10:03:59'),
(27, 4, 'ITEM-002', 6, 5, '1', '2025-01-10 10:03:59', '2025-01-10 10:03:59'),
(28, 4, 'ITEM-003', 6, 5, '1', '2025-01-10 10:05:49', '2025-01-10 10:05:49'),
(29, 4, 'ITEM-004', 6, 5, '1', '2025-01-10 10:05:49', '2025-01-10 10:05:49'),
(30, 4, 'ITEM-005', 6, 5, '1', '2025-01-10 10:05:49', '2025-01-10 10:05:49'),
(31, 4, 'ITEM-001', 6, 4, '1', '2025-01-10 10:06:16', '2025-01-10 10:06:16'),
(32, 4, 'ITEM-002', 6, 4, '1', '2025-01-10 10:06:16', '2025-01-10 10:06:16'),
(33, 4, 'ITEM-003', 6, 4, '1', '2025-01-10 10:06:16', '2025-01-10 10:06:16'),
(34, 4, 'ITEM-004', 6, 4, '1', '2025-01-10 10:06:16', '2025-01-10 10:06:16'),
(35, 4, 'ITEM-005', 6, 4, '1', '2025-01-10 10:06:16', '2025-01-10 10:06:16'),
(36, 4, 'ITEM-006', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(37, 4, 'ITEM-007', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(38, 4, 'ITEM-008', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(39, 4, 'ITEM-009', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(40, 4, 'ITEM-010', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(41, 4, 'ITEM-011', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(42, 4, 'ITEM-012', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(43, 4, 'ITEM-013', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(44, 4, 'ITEM-014', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(45, 4, 'ITEM-015', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(46, 4, 'ITEM-016', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(47, 4, 'ITEM-017', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(48, 4, 'ITEM-018', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(49, 4, 'ITEM-019', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(50, 4, 'ITEM-020', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(51, 4, 'ITEM-021', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(52, 4, 'ITEM-022', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(53, 4, 'ITEM-023', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(54, 4, 'ITEM-024', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(55, 4, 'ITEM-025', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(56, 4, 'ITEM-026', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(57, 4, 'ITEM-027', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(58, 4, 'ITEM-028', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(59, 4, 'ITEM-029', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(60, 4, 'ITEM-030', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(61, 4, 'ITEM-031', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(62, 4, 'ITEM-032', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(63, 4, 'ITEM-033', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(64, 4, 'ITEM-034', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(65, 4, 'ITEM-035', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(66, 4, 'ITEM-036', 6, 4, '1', '2025-01-15 04:24:23', '2025-01-15 04:24:23'),
(67, 8, 'ITEM-001', 2, 1, '1', '2025-01-15 04:24:42', '2025-01-15 04:24:42'),
(68, 8, 'ITEM-002', 2, 1, '1', '2025-01-15 04:24:42', '2025-01-15 04:24:42'),
(69, 8, 'ITEM-003', 2, 1, '1', '2025-01-15 04:24:42', '2025-01-15 04:24:42'),
(70, 8, 'ITEM-004', 2, 1, '1', '2025-01-15 04:24:42', '2025-01-15 04:24:42'),
(71, 8, 'ITEM-005', 2, 1, '1', '2025-01-15 04:24:43', '2025-01-15 04:24:43'),
(72, 6, 'ITEM-007', 1, 3, '1', '2025-01-15 04:27:58', '2025-01-15 04:27:58'),
(73, 6, 'ITEM-008', 1, 3, '1', '2025-01-15 04:27:58', '2025-01-15 04:27:58'),
(74, 6, 'ITEM-009', 1, 3, '1', '2025-01-15 04:27:58', '2025-01-15 04:27:58'),
(75, 6, 'ITEM-010', 1, 3, '1', '2025-01-15 04:27:58', '2025-01-15 04:27:58'),
(76, 6, 'ITEM-011', 1, 3, '1', '2025-01-15 04:27:58', '2025-01-15 04:27:58'),
(77, 6, 'ITEM-012', 1, 3, '1', '2025-01-15 04:27:58', '2025-01-15 04:27:58'),
(78, 6, 'ITEM-013', 1, 3, '1', '2025-01-15 04:27:58', '2025-01-15 04:27:58'),
(79, 6, 'ITEM-014', 1, 3, '1', '2025-01-15 04:27:58', '2025-01-15 04:27:58'),
(80, 6, 'ITEM-015', 1, 3, '0', '2025-01-15 04:27:58', '2025-01-15 04:30:27'),
(81, 6, 'ITEM-016', 1, 3, '1', '2025-01-15 04:27:58', '2025-01-15 04:27:58'),
(82, 6, 'ITEM-017', 1, 3, '1', '2025-01-15 04:27:58', '2025-01-15 04:27:58'),
(83, 6, 'ITEM-018', 1, 3, '0', '2025-01-15 04:27:58', '2025-01-15 04:30:27'),
(84, 6, 'ITEM-019', 1, 3, '1', '2025-01-15 04:27:58', '2025-01-15 04:27:58'),
(85, 6, 'ITEM-020', 1, 3, '1', '2025-01-15 04:27:58', '2025-01-15 04:27:58'),
(86, 6, 'ITEM-021', 1, 3, '1', '2025-01-15 04:27:58', '2025-01-15 04:27:58'),
(87, 6, 'ITEM-022', 1, 3, '1', '2025-01-15 04:27:59', '2025-01-15 04:27:59'),
(88, 6, 'ITEM-023', 1, 3, '0', '2025-01-15 04:27:59', '2025-01-15 05:49:52'),
(89, 6, 'ITEM-024', 1, 3, '1', '2025-01-15 04:27:59', '2025-01-15 04:27:59'),
(90, 6, 'ITEM-025', 1, 3, '1', '2025-01-15 04:27:59', '2025-01-15 04:27:59'),
(91, 6, 'ITEM-026', 1, 3, '0', '2025-01-15 04:27:59', '2025-01-15 05:49:52'),
(92, 6, 'ITEM-027', 1, 3, '1', '2025-01-15 04:27:59', '2025-01-15 04:27:59'),
(93, 6, 'ITEM-028', 1, 3, '1', '2025-01-15 04:27:59', '2025-01-15 04:27:59'),
(94, 6, 'ITEM-029', 1, 3, '1', '2025-01-15 04:27:59', '2025-01-15 04:27:59'),
(95, 9, 'ITEM-001', 6, 4, '1', '2025-01-15 04:39:50', '2025-01-15 04:39:50'),
(96, 9, 'ITEM-002', 6, 4, '1', '2025-01-15 04:39:50', '2025-01-15 04:39:50'),
(97, 9, 'ITEM-003', 6, 4, '1', '2025-01-15 04:39:50', '2025-01-15 04:39:50'),
(98, 9, 'ITEM-004', 6, 4, '1', '2025-01-15 04:39:50', '2025-01-15 04:39:50'),
(99, 9, 'ITEM-005', 6, 4, '1', '2025-01-15 04:39:50', '2025-01-15 04:39:50'),
(100, 9, 'ITEM-006', 6, 4, '1', '2025-01-15 04:39:50', '2025-01-15 04:39:50'),
(101, 9, 'ITEM-007', 6, 4, '1', '2025-01-15 04:39:50', '2025-01-15 04:39:50'),
(102, 9, 'ITEM-008', 6, 4, '1', '2025-01-15 04:39:50', '2025-01-15 04:39:50'),
(103, 9, 'ITEM-009', 6, 4, '1', '2025-01-15 04:39:50', '2025-01-15 04:39:50'),
(104, 9, 'ITEM-010', 6, 4, '1', '2025-01-15 04:39:50', '2025-01-15 04:39:50'),
(105, 9, 'ITEM-011', 6, 4, '1', '2025-01-15 04:39:51', '2025-01-15 04:39:51'),
(106, 9, 'ITEM-012', 6, 4, '1', '2025-01-15 04:39:51', '2025-01-15 04:39:51'),
(107, 9, 'ITEM-013', 6, 4, '1', '2025-01-15 04:39:51', '2025-01-15 04:39:51'),
(108, 9, 'ITEM-014', 6, 4, '1', '2025-01-15 04:39:51', '2025-01-15 04:39:51'),
(109, 9, 'ITEM-015', 6, 4, '1', '2025-01-15 04:39:51', '2025-01-15 04:39:51'),
(110, 9, 'ITEM-016', 6, 4, '1', '2025-01-15 04:39:51', '2025-01-15 04:39:51'),
(111, 9, 'ITEM-017', 6, 4, '1', '2025-01-15 04:39:51', '2025-01-15 04:39:51'),
(112, 9, 'ITEM-018', 6, 4, '1', '2025-01-15 04:39:51', '2025-01-15 04:39:51'),
(113, 9, 'ITEM-019', 6, 4, '1', '2025-01-15 04:39:51', '2025-01-15 04:39:51'),
(114, 9, 'ITEM-020', 6, 4, '1', '2025-01-15 04:39:51', '2025-01-15 04:39:51'),
(115, 10, 'ITEM-001', 7, 6, '0', '2025-01-15 06:25:06', '2025-05-29 00:18:00'),
(116, 10, 'ITEM-002', 7, 6, '0', '2025-01-15 06:25:06', '2025-05-29 00:18:00'),
(117, 10, 'ITEM-003', 7, 6, '0', '2025-01-15 06:25:06', '2025-11-23 03:52:41'),
(118, 10, 'ITEM-004', 7, 6, '0', '2025-01-15 06:25:06', '2025-05-27 03:38:36'),
(119, 10, 'ITEM-005', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(120, 10, 'ITEM-006', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(121, 10, 'ITEM-007', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(122, 10, 'ITEM-008', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(123, 10, 'ITEM-009', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(124, 10, 'ITEM-010', 7, 6, '0', '2025-01-15 06:25:06', '2025-12-29 03:16:49'),
(125, 10, 'ITEM-011', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(126, 10, 'ITEM-012', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(127, 10, 'ITEM-013', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(128, 10, 'ITEM-014', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(129, 10, 'ITEM-015', 7, 6, '0', '2025-01-15 06:25:06', '2025-05-27 03:41:24'),
(130, 10, 'ITEM-016', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(131, 10, 'ITEM-017', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(132, 10, 'ITEM-018', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(133, 10, 'ITEM-019', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(134, 10, 'ITEM-020', 7, 6, '1', '2025-01-15 06:25:06', '2025-01-15 06:25:06'),
(135, 11, 'ITEM-001', 7, 6, '1', '2025-05-25 03:40:21', '2025-05-25 03:40:21'),
(136, 11, 'ITEM-002', 7, 6, '1', '2025-05-25 03:40:21', '2025-05-25 03:40:21'),
(137, 11, 'ITEM-003', 7, 6, '1', '2025-05-25 03:40:21', '2025-05-25 03:40:21'),
(138, 12, 'ITEM-001', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(139, 12, 'ITEM-002', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(140, 12, 'ITEM-003', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(141, 12, 'ITEM-004', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(142, 12, 'ITEM-005', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(143, 12, 'ITEM-006', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(144, 12, 'ITEM-007', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(145, 12, 'ITEM-008', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(146, 12, 'ITEM-009', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(147, 12, 'ITEM-010', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(148, 12, 'ITEM-011', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(149, 12, 'ITEM-012', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(150, 12, 'ITEM-013', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(151, 12, 'ITEM-014', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(152, 12, 'ITEM-015', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(153, 12, 'ITEM-016', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(154, 12, 'ITEM-017', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(155, 12, 'ITEM-018', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(156, 12, 'ITEM-019', 7, 6, '0', '2025-05-25 04:01:10', '2025-05-25 06:57:34'),
(157, 12, 'ITEM-020', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(158, 12, 'ITEM-021', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(159, 12, 'ITEM-022', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(160, 12, 'ITEM-023', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(161, 12, 'ITEM-024', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(162, 12, 'ITEM-025', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(163, 12, 'ITEM-026', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(164, 12, 'ITEM-027', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(165, 12, 'ITEM-028', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(166, 12, 'ITEM-029', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(167, 12, 'ITEM-030', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(168, 12, 'ITEM-031', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(169, 12, 'ITEM-032', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(170, 12, 'ITEM-033', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(171, 12, 'ITEM-034', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(172, 12, 'ITEM-035', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(173, 12, 'ITEM-036', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(174, 12, 'ITEM-037', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(175, 12, 'ITEM-038', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(176, 12, 'ITEM-039', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(177, 12, 'ITEM-040', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(178, 12, 'ITEM-041', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(179, 12, 'ITEM-042', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(180, 12, 'ITEM-043', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(181, 12, 'ITEM-044', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(182, 12, 'ITEM-045', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(183, 12, 'ITEM-046', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(184, 12, 'ITEM-047', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(185, 12, 'ITEM-048', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(186, 12, 'ITEM-049', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(187, 12, 'ITEM-050', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(188, 12, 'ITEM-051', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(189, 12, 'ITEM-052', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(190, 12, 'ITEM-053', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(191, 12, 'ITEM-054', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(192, 12, 'ITEM-055', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(193, 12, 'ITEM-056', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(194, 12, 'ITEM-057', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(195, 12, 'ITEM-058', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(196, 12, 'ITEM-059', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(197, 12, 'ITEM-060', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(198, 12, 'ITEM-061', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(199, 12, 'ITEM-062', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(200, 12, 'ITEM-063', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(201, 12, 'ITEM-064', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(202, 12, 'ITEM-065', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(203, 12, 'ITEM-066', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(204, 12, 'ITEM-067', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(205, 12, 'ITEM-068', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(206, 12, 'ITEM-069', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(207, 12, 'ITEM-070', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(208, 12, 'ITEM-071', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(209, 12, 'ITEM-072', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(210, 12, 'ITEM-073', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(211, 12, 'ITEM-074', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(212, 12, 'ITEM-075', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(213, 12, 'ITEM-076', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(214, 12, 'ITEM-077', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(215, 12, 'ITEM-078', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(216, 12, 'ITEM-079', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(217, 12, 'ITEM-080', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(218, 12, 'ITEM-081', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(219, 12, 'ITEM-082', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(220, 12, 'ITEM-083', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(221, 12, 'ITEM-084', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(222, 12, 'ITEM-085', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(223, 12, 'ITEM-086', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(224, 12, 'ITEM-087', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(225, 12, 'ITEM-088', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(226, 12, 'ITEM-089', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(227, 12, 'ITEM-090', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(228, 12, 'ITEM-091', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(229, 12, 'ITEM-092', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(230, 12, 'ITEM-093', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(231, 12, 'ITEM-094', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(232, 12, 'ITEM-095', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(233, 12, 'ITEM-096', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(234, 12, 'ITEM-097', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(235, 12, 'ITEM-098', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(236, 12, 'ITEM-099', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(237, 12, 'ITEM-100', 7, 6, '1', '2025-05-25 04:01:10', '2025-05-25 04:01:10'),
(238, 13, 'ITEM-001', 7, 6, '1', '2025-05-25 04:06:37', '2025-05-25 04:06:37'),
(239, 13, 'ITEM-002', 7, 6, '1', '2025-05-25 04:06:38', '2025-05-25 04:06:38'),
(240, 13, 'ITEM-003', 7, 6, '1', '2025-05-25 04:06:38', '2025-05-25 04:06:38'),
(241, 13, 'ITEM-004', 7, 6, '1', '2025-05-25 04:06:38', '2025-05-25 04:06:38'),
(242, 13, 'ITEM-005', 7, 6, '1', '2025-05-25 04:06:38', '2025-05-25 04:06:38'),
(243, 14, 'ITEM-001', 7, 6, '0', '2025-05-25 04:33:56', '2025-05-25 04:40:52'),
(244, 14, 'ITEM-002', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(245, 14, 'ITEM-003', 7, 6, '0', '2025-05-25 04:33:56', '2025-05-26 04:47:58'),
(246, 14, 'ITEM-004', 7, 6, '0', '2025-05-25 04:33:56', '2025-05-27 05:51:11'),
(247, 14, 'ITEM-005', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(248, 14, 'ITEM-006', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(249, 14, 'ITEM-007', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(250, 14, 'ITEM-008', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(251, 14, 'ITEM-009', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(252, 14, 'ITEM-010', 7, 6, '0', '2025-05-25 04:33:56', '2025-12-29 03:16:49'),
(253, 14, 'ITEM-011', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(254, 14, 'ITEM-012', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(255, 14, 'ITEM-013', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(256, 14, 'ITEM-014', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(257, 14, 'ITEM-015', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(258, 14, 'ITEM-016', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(259, 14, 'ITEM-017', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(260, 14, 'ITEM-018', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(261, 14, 'ITEM-019', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(262, 14, 'ITEM-020', 7, 6, '0', '2025-05-25 04:33:56', '2025-05-27 05:51:32'),
(263, 14, 'ITEM-021', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(264, 14, 'ITEM-022', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(265, 14, 'ITEM-023', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(266, 14, 'ITEM-024', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(267, 14, 'ITEM-025', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(268, 14, 'ITEM-026', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(269, 14, 'ITEM-027', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(270, 14, 'ITEM-028', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(271, 14, 'ITEM-029', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(272, 14, 'ITEM-030', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(273, 14, 'ITEM-031', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(274, 14, 'ITEM-032', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(275, 14, 'ITEM-033', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(276, 14, 'ITEM-034', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(277, 14, 'ITEM-035', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(278, 14, 'ITEM-036', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(279, 14, 'ITEM-037', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(280, 14, 'ITEM-038', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(281, 14, 'ITEM-039', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(282, 14, 'ITEM-040', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(283, 14, 'ITEM-041', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(284, 14, 'ITEM-042', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(285, 14, 'ITEM-043', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(286, 14, 'ITEM-044', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(287, 14, 'ITEM-045', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(288, 14, 'ITEM-046', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(289, 14, 'ITEM-047', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(290, 14, 'ITEM-048', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(291, 14, 'ITEM-049', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(292, 14, 'ITEM-050', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(293, 14, 'ITEM-051', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(294, 14, 'ITEM-052', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(295, 14, 'ITEM-053', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(296, 14, 'ITEM-054', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(297, 14, 'ITEM-055', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(298, 14, 'ITEM-056', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(299, 14, 'ITEM-057', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(300, 14, 'ITEM-058', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(301, 14, 'ITEM-059', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(302, 14, 'ITEM-060', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(303, 14, 'ITEM-061', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(304, 14, 'ITEM-062', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(305, 14, 'ITEM-063', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(306, 14, 'ITEM-064', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(307, 14, 'ITEM-065', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(308, 14, 'ITEM-066', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(309, 14, 'ITEM-067', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(310, 14, 'ITEM-068', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(311, 14, 'ITEM-069', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(312, 14, 'ITEM-070', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(313, 14, 'ITEM-071', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(314, 14, 'ITEM-072', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(315, 14, 'ITEM-073', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(316, 14, 'ITEM-074', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(317, 14, 'ITEM-075', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(318, 14, 'ITEM-076', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(319, 14, 'ITEM-077', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(320, 14, 'ITEM-078', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(321, 14, 'ITEM-079', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(322, 14, 'ITEM-080', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(323, 14, 'ITEM-081', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(324, 14, 'ITEM-082', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(325, 14, 'ITEM-083', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(326, 14, 'ITEM-084', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(327, 14, 'ITEM-085', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(328, 14, 'ITEM-086', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(329, 14, 'ITEM-087', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(330, 14, 'ITEM-088', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(331, 14, 'ITEM-089', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(332, 14, 'ITEM-090', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(333, 14, 'ITEM-091', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(334, 14, 'ITEM-092', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(335, 14, 'ITEM-093', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(336, 14, 'ITEM-094', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(337, 14, 'ITEM-095', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(338, 14, 'ITEM-096', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(339, 14, 'ITEM-097', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(340, 14, 'ITEM-098', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(341, 14, 'ITEM-099', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(342, 14, 'ITEM-100', 7, 6, '1', '2025-05-25 04:33:56', '2025-05-25 04:33:56'),
(343, 15, 'ITEM-001', 12, 7, '0', '2025-05-25 07:00:46', '2025-11-23 00:54:01'),
(344, 15, 'ITEM-002', 12, 7, '0', '2025-05-25 07:00:46', '2025-11-23 00:54:01'),
(345, 15, 'ITEM-003', 12, 7, '0', '2025-05-25 07:00:46', '2025-05-26 04:57:31'),
(346, 15, 'ITEM-004', 12, 7, '0', '2025-05-25 07:00:47', '2025-11-23 00:54:01'),
(347, 15, 'ITEM-005', 12, 7, '0', '2025-05-25 07:00:47', '2025-11-23 00:54:01'),
(348, 15, 'ITEM-006', 12, 7, '0', '2025-05-25 07:00:47', '2025-11-23 01:00:11'),
(349, 15, 'ITEM-007', 12, 7, '0', '2025-05-25 07:00:47', '2025-11-23 01:00:12'),
(350, 15, 'ITEM-008', 12, 7, '0', '2025-05-25 07:00:47', '2025-11-23 01:00:12'),
(351, 15, 'ITEM-009', 12, 7, '0', '2025-05-25 07:00:47', '2025-05-25 07:05:22'),
(352, 15, 'ITEM-010', 12, 7, '0', '2025-05-25 07:00:47', '2025-11-23 01:00:12'),
(353, 16, 'ITEM-001', 15, 8, '1', '2025-05-26 04:42:32', '2025-05-26 04:42:32'),
(354, 16, 'ITEM-002', 15, 8, '1', '2025-05-26 04:42:32', '2025-05-26 04:42:32'),
(355, 16, 'ITEM-003', 15, 8, '1', '2025-05-26 04:42:32', '2025-05-26 04:42:32'),
(356, 17, 'ITEM-001', 15, 9, '1', '2025-05-26 06:06:56', '2025-05-26 06:06:56'),
(357, 17, 'ITEM-002', 15, 9, '1', '2025-05-26 06:06:57', '2025-05-26 06:06:57'),
(358, 17, 'ITEM-003', 15, 9, '0', '2025-05-26 06:06:57', '2025-12-04 06:18:05'),
(359, 17, 'ITEM-004', 15, 9, '1', '2025-05-26 06:06:58', '2025-05-26 06:06:58'),
(360, 17, 'ITEM-005', 15, 9, '1', '2025-05-26 06:06:58', '2025-05-26 06:06:58'),
(361, 17, 'ITEM-006', 15, 9, '1', '2025-05-26 06:06:58', '2025-05-26 06:06:58'),
(362, 17, 'ITEM-007', 15, 9, '1', '2025-05-26 06:06:58', '2025-05-26 06:06:58'),
(363, 17, 'ITEM-008', 15, 9, '1', '2025-05-26 06:06:58', '2025-05-26 06:06:58'),
(364, 17, 'ITEM-009', 15, 9, '1', '2025-05-26 06:06:59', '2025-05-26 06:06:59'),
(365, 17, 'ITEM-010', 15, 9, '0', '2025-05-26 06:07:00', '2025-05-27 03:37:45'),
(366, 18, 'ITEM-001', 21, 11, '0', '2025-11-19 23:54:56', '2025-11-20 00:02:30'),
(367, 19, 'ITEM-001', 7, 6, '1', '2025-11-20 03:13:38', '2025-11-20 03:13:38'),
(368, 19, 'ITEM-001', 12, 7, '1', '2025-11-20 03:14:06', '2025-11-20 03:14:06'),
(369, 20, 'ITEM-001', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(370, 20, 'ITEM-002', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(371, 20, 'ITEM-003', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(372, 20, 'ITEM-004', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(373, 20, 'ITEM-005', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(374, 20, 'ITEM-006', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(375, 20, 'ITEM-007', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(376, 20, 'ITEM-008', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(377, 20, 'ITEM-009', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(378, 20, 'ITEM-010', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(379, 20, 'ITEM-011', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(380, 20, 'ITEM-012', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(381, 20, 'ITEM-013', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(382, 20, 'ITEM-014', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(383, 20, 'ITEM-015', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(384, 20, 'ITEM-016', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(385, 20, 'ITEM-017', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(386, 20, 'ITEM-018', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(387, 20, 'ITEM-019', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(388, 20, 'ITEM-020', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(389, 20, 'ITEM-021', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(390, 20, 'ITEM-022', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(391, 20, 'ITEM-023', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(392, 20, 'ITEM-024', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(393, 20, 'ITEM-025', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(394, 20, 'ITEM-026', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(395, 20, 'ITEM-027', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(396, 20, 'ITEM-028', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(397, 20, 'ITEM-029', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(398, 20, 'ITEM-030', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(399, 20, 'ITEM-031', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(400, 20, 'ITEM-032', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(401, 20, 'ITEM-033', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(402, 20, 'ITEM-034', 7, 6, '1', '2025-11-20 03:14:56', '2025-11-20 03:14:56'),
(403, 20, 'ITEM-035', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(404, 20, 'ITEM-036', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(405, 20, 'ITEM-037', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(406, 20, 'ITEM-038', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(407, 20, 'ITEM-039', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(408, 20, 'ITEM-040', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(409, 20, 'ITEM-041', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(410, 20, 'ITEM-042', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(411, 20, 'ITEM-043', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(412, 20, 'ITEM-044', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(413, 20, 'ITEM-045', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(414, 20, 'ITEM-046', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(415, 20, 'ITEM-047', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(416, 20, 'ITEM-048', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(417, 20, 'ITEM-049', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(418, 20, 'ITEM-050', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(419, 20, 'ITEM-051', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(420, 20, 'ITEM-052', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(421, 20, 'ITEM-053', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(422, 20, 'ITEM-054', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(423, 20, 'ITEM-055', 7, 6, '1', '2025-11-20 03:14:57', '2025-11-20 03:14:57'),
(424, 22, 'ITEM-001', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(425, 22, 'ITEM-002', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(426, 22, 'ITEM-003', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(427, 22, 'ITEM-004', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(428, 22, 'ITEM-005', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(429, 22, 'ITEM-006', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(430, 22, 'ITEM-007', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(431, 22, 'ITEM-008', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(432, 22, 'ITEM-009', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(433, 22, 'ITEM-010', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(434, 22, 'ITEM-011', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(435, 22, 'ITEM-012', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(436, 22, 'ITEM-013', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(437, 22, 'ITEM-014', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(438, 22, 'ITEM-015', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(439, 22, 'ITEM-016', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(440, 22, 'ITEM-017', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(441, 22, 'ITEM-018', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(442, 22, 'ITEM-019', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(443, 22, 'ITEM-020', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(444, 22, 'ITEM-021', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(445, 22, 'ITEM-022', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(446, 22, 'ITEM-023', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(447, 22, 'ITEM-024', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(448, 22, 'ITEM-025', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(449, 22, 'ITEM-026', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(450, 22, 'ITEM-027', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(451, 22, 'ITEM-028', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(452, 22, 'ITEM-029', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(453, 22, 'ITEM-030', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(454, 22, 'ITEM-031', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(455, 22, 'ITEM-032', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(456, 22, 'ITEM-033', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(457, 22, 'ITEM-034', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(458, 22, 'ITEM-035', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(459, 22, 'ITEM-036', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(460, 22, 'ITEM-037', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(461, 22, 'ITEM-038', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(462, 22, 'ITEM-039', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(463, 22, 'ITEM-040', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(464, 22, 'ITEM-041', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(465, 22, 'ITEM-042', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(466, 22, 'ITEM-043', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(467, 22, 'ITEM-044', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(468, 22, 'ITEM-045', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(469, 22, 'ITEM-046', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(470, 22, 'ITEM-047', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(471, 22, 'ITEM-048', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(472, 22, 'ITEM-049', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(473, 22, 'ITEM-050', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(474, 22, 'ITEM-051', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(475, 22, 'ITEM-052', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(476, 22, 'ITEM-053', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(477, 22, 'ITEM-054', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(478, 22, 'ITEM-055', 12, 7, '1', '2025-11-23 01:13:10', '2025-11-23 01:13:10'),
(479, 23, 'ITEM-001', 12, 7, '1', '2025-11-23 01:13:59', '2025-11-23 01:13:59'),
(481, 24, 'ITEM-002', 21, 11, '1', '2025-11-23 04:24:16', '2025-11-23 04:24:16'),
(482, 24, 'ITEM-003', 21, 11, '1', '2025-11-23 04:24:16', '2025-11-23 04:24:16'),
(483, 24, 'ITEM-004', 21, 11, '1', '2025-11-23 04:24:16', '2025-11-23 04:24:16'),
(484, 24, 'ITEM-005', 21, 11, '1', '2025-11-23 04:24:16', '2025-11-23 04:24:16'),
(485, 24, 'ITEM-006', 21, 11, '1', '2025-11-23 04:24:16', '2025-11-23 04:24:16'),
(486, 24, 'ITEM-007', 21, 11, '1', '2025-11-23 04:24:16', '2025-11-23 04:24:16'),
(487, 24, 'ITEM-008', 21, 11, '1', '2025-11-23 04:24:16', '2025-11-23 04:24:16'),
(488, 24, 'ITEM-009', 21, 11, '1', '2025-11-23 04:24:16', '2025-11-23 04:24:16'),
(489, 24, 'ITEM-010', 21, 11, '1', '2025-11-23 04:24:16', '2025-11-23 04:24:16'),
(490, 25, 'ITEM-001', 21, 13, '1', '2025-11-23 04:41:30', '2025-11-23 04:41:30'),
(491, 25, 'ITEM-002', 21, 13, '1', '2025-11-23 04:41:30', '2025-11-23 04:41:30'),
(492, 25, 'ITEM-003', 21, 13, '1', '2025-11-23 04:41:30', '2025-11-23 04:41:30'),
(493, 25, 'ITEM-004', 21, 13, '1', '2025-11-23 04:41:30', '2025-11-23 04:41:30'),
(494, 25, 'ITEM-005', 21, 13, '1', '2025-11-23 04:41:30', '2025-11-23 04:41:30'),
(495, 24, 'ITEM-011', 21, 11, '0', '2025-11-23 04:45:56', '2025-11-23 04:55:30'),
(496, 25, 'ITEM-006', 21, 13, '0', '2025-11-23 04:57:42', '2025-11-23 05:05:00'),
(497, 26, 'ITEM-001', 21, 11, '0', '2025-11-23 05:08:56', '2025-11-23 05:12:51'),
(498, 26, 'ITEM-002', 21, 11, '0', '2025-11-23 05:08:56', '2025-11-23 05:21:13'),
(499, 26, 'ITEM-003', 21, 11, '1', '2025-11-23 05:08:57', '2025-11-23 05:08:57'),
(500, 26, 'ITEM-004', 21, 11, '1', '2025-11-23 05:08:57', '2025-11-23 05:08:57'),
(501, 26, 'ITEM-005', 21, 11, '1', '2025-11-23 05:08:57', '2025-11-23 05:08:57'),
(502, 26, 'ITEM-006', 21, 11, '1', '2025-11-23 05:08:57', '2025-11-23 05:08:57'),
(503, 26, 'ITEM-007', 21, 11, '1', '2025-11-23 05:08:57', '2025-11-23 05:08:57'),
(504, 26, 'ITEM-008', 21, 11, '1', '2025-11-23 05:08:57', '2025-11-23 05:08:57'),
(505, 26, 'ITEM-009', 21, 11, '1', '2025-11-23 05:08:57', '2025-11-23 05:08:57'),
(506, 26, 'ITEM-010', 21, 11, '1', '2025-11-23 05:08:57', '2025-11-23 05:08:57'),
(507, 27, 'ITEM-001', 21, 13, '1', '2025-11-23 05:09:21', '2025-11-23 05:09:21'),
(508, 27, 'ITEM-002', 21, 13, '1', '2025-11-23 05:09:21', '2025-11-23 05:09:21'),
(509, 27, 'ITEM-003', 21, 13, '1', '2025-11-23 05:09:21', '2025-11-23 05:09:21'),
(510, 27, 'ITEM-004', 21, 13, '1', '2025-11-23 05:09:21', '2025-11-23 05:09:21'),
(511, 27, 'ITEM-005', 21, 13, '0', '2025-11-23 05:09:21', '2025-11-23 05:22:58'),
(512, 28, 'ITEM-001', 21, 11, '0', '2025-11-23 05:39:39', '2025-11-23 05:41:47'),
(513, 28, 'ITEM-002', 21, 11, '0', '2025-11-23 05:39:39', '2025-12-04 06:37:00'),
(514, 28, 'ITEM-003', 21, 11, '0', '2025-11-23 05:39:39', '2025-11-23 05:48:18'),
(515, 28, 'ITEM-004', 21, 11, '0', '2025-11-23 05:39:39', '2025-11-23 05:48:18'),
(516, 28, 'ITEM-005', 21, 11, '1', '2025-11-23 05:39:39', '2025-11-23 05:39:39'),
(517, 29, 'ITEM-001', 21, 13, '0', '2025-11-23 05:40:05', '2025-11-23 05:41:47'),
(518, 29, 'ITEM-002', 21, 13, '0', '2025-11-23 05:40:05', '2025-12-04 06:37:00'),
(519, 29, 'ITEM-003', 21, 13, '0', '2025-11-23 05:40:05', '2025-12-09 04:05:18'),
(520, 29, 'ITEM-004', 21, 13, '0', '2025-11-23 05:40:05', '2025-12-09 04:05:18'),
(521, 29, 'ITEM-005', 21, 13, '1', '2025-11-23 05:40:06', '2025-11-23 05:40:06'),
(522, 30, 'ITEM-001', 56, 14, '0', '2025-11-23 06:34:57', '2025-11-23 07:08:13'),
(523, 30, 'ITEM-002', 56, 14, '0', '2025-11-23 06:34:57', '2025-11-23 07:08:13'),
(524, 30, 'ITEM-003', 56, 14, '0', '2025-11-23 06:34:57', '2025-11-23 07:08:13'),
(525, 30, 'ITEM-004', 56, 14, '0', '2025-11-23 06:34:57', '2025-11-23 07:08:13'),
(526, 30, 'ITEM-005', 56, 14, '0', '2025-11-23 06:34:57', '2025-11-24 23:29:01'),
(527, 30, 'ITEM-006', 56, 14, '0', '2025-11-23 06:34:57', '2025-11-24 23:29:01'),
(528, 30, 'ITEM-007', 56, 14, '1', '2025-11-23 06:34:57', '2025-11-23 06:34:57'),
(529, 30, 'ITEM-008', 56, 14, '1', '2025-11-23 06:34:57', '2025-11-23 06:34:57'),
(530, 30, 'ITEM-009', 56, 14, '1', '2025-11-23 06:34:57', '2025-11-23 06:34:57'),
(531, 30, 'ITEM-010', 56, 14, '1', '2025-11-23 06:34:57', '2025-11-23 06:34:57'),
(532, 30, 'ITEM-011', 56, 14, '0', '2025-11-24 23:07:46', '2025-11-24 23:10:12'),
(533, 30, 'ITEM-012', 56, 14, '0', '2025-11-24 23:07:46', '2025-11-24 23:10:12'),
(534, 30, 'ITEM-013', 56, 14, '0', '2025-11-24 23:07:46', '2025-11-24 23:10:12'),
(535, 30, 'ITEM-014', 56, 14, '0', '2025-11-24 23:07:46', '2025-11-24 23:10:11'),
(536, 30, 'ITEM-015', 56, 14, '1', '2025-11-24 23:10:48', '2025-11-24 23:10:48'),
(537, 30, 'ITEM-016', 56, 14, '1', '2025-11-24 23:10:48', '2025-11-24 23:10:48'),
(538, 30, 'ITEM-017', 56, 14, '1', '2025-11-24 23:10:48', '2025-11-24 23:10:48'),
(539, 30, 'ITEM-018', 56, 14, '1', '2025-11-24 23:10:48', '2025-11-24 23:10:48'),
(540, 31, 'ITEM-001', 56, 14, '1', '2025-11-26 00:48:19', '2025-11-26 00:48:19'),
(541, 31, 'ITEM-002', 56, 14, '1', '2025-11-26 00:48:19', '2025-11-26 00:48:19'),
(542, 31, 'ITEM-003', 56, 14, '1', '2025-11-26 00:48:19', '2025-11-26 00:48:19'),
(543, 31, 'ITEM-004', 56, 14, '1', '2025-11-26 00:48:19', '2025-11-26 00:48:19'),
(544, 31, 'ITEM-005', 56, 14, '1', '2025-11-26 00:52:34', '2025-11-26 00:52:34'),
(545, 32, 'ITEM-001', 56, 14, '0', '2025-11-26 00:53:34', '2025-12-07 03:32:45'),
(546, 32, 'ITEM-002', 56, 14, '0', '2025-11-26 00:53:34', '2025-12-07 03:32:45'),
(547, 32, 'ITEM-003', 56, 14, '1', '2025-11-26 00:53:34', '2025-11-26 00:53:34'),
(548, 32, 'ITEM-004', 56, 14, '1', '2025-11-26 00:53:34', '2025-11-26 00:53:34'),
(549, 32, 'ITEM-005', 56, 14, '0', '2025-11-26 00:53:34', '2025-12-04 06:37:00'),
(550, 32, 'ITEM-006', 56, 14, '0', '2025-11-26 00:53:34', '2025-12-04 06:37:00'),
(551, 32, 'ITEM-007', 56, 14, '0', '2025-11-26 00:53:34', '2025-12-04 06:37:00'),
(552, 32, 'ITEM-008', 56, 14, '0', '2025-11-26 00:53:34', '2025-12-04 06:37:01'),
(553, 32, 'ITEM-009', 56, 14, '0', '2025-11-26 00:53:34', '2025-12-04 06:37:01'),
(554, 32, 'ITEM-010', 56, 14, '1', '2025-11-26 00:53:34', '2025-11-26 00:53:34'),
(555, 33, 'ITEM-001', 58, 15, '0', '2025-11-26 23:37:21', '2025-11-26 23:54:35'),
(556, 33, 'ITEM-002', 58, 15, '0', '2025-11-26 23:37:21', '2025-11-30 00:03:25'),
(557, 33, 'ITEM-003', 58, 15, '0', '2025-11-26 23:37:21', '2025-12-02 01:33:41'),
(558, 33, 'ITEM-004', 58, 15, '0', '2025-11-26 23:37:21', '2025-12-02 04:44:19'),
(559, 33, 'ITEM-005', 58, 15, '1', '2025-11-26 23:37:21', '2025-12-15 04:49:19'),
(560, 33, 'ITEM-006', 58, 15, '1', '2025-11-26 23:37:21', '2025-12-15 04:49:19'),
(561, 33, 'ITEM-007', 58, 15, '0', '2025-11-26 23:37:21', '2025-12-02 05:38:40'),
(562, 33, 'ITEM-008', 58, 15, '0', '2025-11-26 23:37:21', '2025-12-04 01:30:27'),
(563, 33, 'ITEM-009', 58, 15, '1', '2025-11-26 23:37:21', '2025-11-26 23:37:21'),
(564, 33, 'ITEM-010', 58, 15, '1', '2025-11-26 23:37:21', '2025-11-26 23:37:21'),
(565, 34, 'ITEM-001', 58, 16, '0', '2025-11-26 23:37:46', '2025-11-26 23:54:35'),
(566, 34, 'ITEM-002', 58, 16, '1', '2025-11-26 23:37:46', '2025-11-26 23:37:46'),
(567, 34, 'ITEM-003', 58, 16, '1', '2025-11-26 23:37:46', '2025-11-26 23:37:46'),
(568, 34, 'ITEM-004', 58, 16, '1', '2025-11-26 23:37:47', '2025-11-26 23:37:47'),
(569, 34, 'ITEM-005', 58, 16, '1', '2025-11-26 23:37:47', '2025-11-26 23:37:47'),
(570, 34, 'ITEM-006', 58, 16, '0', '2025-11-26 23:37:47', '2025-12-04 01:13:22'),
(571, 34, 'ITEM-007', 58, 16, '1', '2025-11-26 23:37:47', '2025-11-26 23:37:47'),
(572, 34, 'ITEM-008', 58, 16, '0', '2025-11-26 23:37:47', '2025-12-04 01:30:27'),
(573, 34, 'ITEM-009', 58, 16, '1', '2025-11-26 23:37:47', '2025-11-26 23:37:47'),
(574, 34, 'ITEM-010', 58, 16, '1', '2025-11-26 23:37:47', '2025-11-26 23:37:47'),
(575, 33, 'ITEM-011', 58, 15, '1', '2025-11-30 23:00:38', '2025-11-30 23:00:38'),
(576, 37, 'ITEM-001', 58, 15, '1', '2025-12-01 04:46:05', '2025-12-01 04:46:05'),
(578, 35, 'ITEM-002', 58, 15, '1', '2025-12-01 04:58:12', '2025-12-01 04:58:12'),
(579, 35, 'ITEM-003', 58, 15, '1', '2025-12-01 04:58:12', '2025-12-01 04:58:12'),
(580, 38, 'ITEM-001', 58, 16, '1', '2025-12-01 06:50:19', '2025-12-01 06:50:19'),
(581, 38, 'ITEM-002', 58, 16, '1', '2025-12-01 06:50:19', '2025-12-01 06:50:19'),
(582, 38, 'ITEM-003', 58, 16, '1', '2025-12-01 06:50:19', '2025-12-01 06:50:19'),
(583, 38, 'ITEM-004', 58, 16, '1', '2025-12-01 06:50:19', '2025-12-01 06:50:19'),
(584, 38, 'ITEM-005', 58, 16, '1', '2025-12-01 06:50:19', '2025-12-01 06:50:19'),
(585, 39, 'ITEM-001', 58, 15, '0', '2025-12-04 01:32:53', '2025-12-04 01:34:44'),
(586, 39, 'ITEM-002', 58, 15, '0', '2025-12-04 01:32:53', '2025-12-04 06:18:04'),
(587, 39, 'ITEM-003', 58, 15, '0', '2025-12-04 01:32:53', '2025-12-07 03:37:16'),
(588, 39, 'ITEM-004', 58, 15, '0', '2025-12-04 01:32:53', '2025-12-24 05:59:46'),
(589, 39, 'ITEM-005', 58, 15, '0', '2025-12-04 01:32:53', '2025-12-04 06:37:00'),
(590, 39, 'ITEM-006', 58, 15, '0', '2025-12-04 01:32:53', '2025-12-15 06:44:36'),
(591, 39, 'ITEM-007', 58, 15, '0', '2025-12-04 01:32:53', '2025-12-14 00:59:57'),
(592, 39, 'ITEM-008', 58, 15, '0', '2025-12-04 01:32:53', '2025-12-17 00:24:22'),
(593, 39, 'ITEM-009', 58, 15, '0', '2025-12-04 01:32:53', '2025-12-17 00:29:20'),
(594, 39, 'ITEM-010', 58, 15, '0', '2025-12-04 01:32:53', '2025-12-15 04:03:23'),
(595, 40, 'ITEM-001', 58, 16, '0', '2025-12-04 01:33:21', '2025-12-04 01:34:44'),
(596, 40, 'ITEM-002', 58, 16, '0', '2025-12-04 01:33:21', '2025-12-07 03:32:45'),
(597, 40, 'ITEM-003', 58, 16, '0', '2025-12-04 01:33:21', '2025-12-09 04:05:18'),
(598, 40, 'ITEM-004', 58, 16, '0', '2025-12-04 01:33:21', '2025-12-15 02:01:41'),
(599, 40, 'ITEM-005', 58, 16, '0', '2025-12-04 01:33:21', '2025-12-15 06:23:56'),
(600, 40, 'ITEM-006', 58, 16, '0', '2025-12-04 01:33:21', '2025-12-17 00:23:00'),
(601, 40, 'ITEM-007', 58, 16, '0', '2025-12-04 01:33:21', '2025-12-14 00:59:57'),
(602, 40, 'ITEM-008', 58, 16, '0', '2025-12-04 01:33:21', '2025-12-15 06:23:56'),
(603, 40, 'ITEM-009', 58, 16, '1', '2025-12-04 01:33:21', '2025-12-17 01:29:28'),
(604, 40, 'ITEM-010', 58, 16, '0', '2025-12-04 01:33:21', '2025-12-15 04:03:23'),
(605, 39, 'ITEM-011', 58, 15, '0', '2025-12-15 04:00:12', '2025-12-15 04:03:24'),
(606, 39, 'ITEM-012', 58, 15, '0', '2025-12-15 04:00:12', '2025-12-15 04:03:24'),
(607, 39, 'ITEM-013', 58, 15, '1', '2025-12-15 04:00:12', '2025-12-24 05:46:54'),
(608, 39, 'ITEM-014', 58, 15, '0', '2025-12-15 04:00:13', '2025-12-15 04:03:24'),
(609, 39, 'ITEM-015', 58, 15, '0', '2025-12-15 04:00:13', '2025-12-15 04:03:23'),
(610, 39, 'ITEM-016', 58, 15, '0', '2025-12-15 04:00:13', '2025-12-15 05:14:28'),
(611, 39, 'ITEM-017', 58, 15, '0', '2025-12-15 04:00:13', '2025-12-15 05:33:53'),
(612, 39, 'ITEM-018', 58, 15, '0', '2025-12-15 04:00:13', '2025-12-15 05:37:37'),
(613, 39, 'ITEM-019', 58, 15, '0', '2025-12-15 04:00:13', '2025-12-15 05:57:20'),
(614, 39, 'ITEM-020', 58, 15, '0', '2025-12-15 04:00:13', '2025-12-29 06:48:46'),
(615, 39, 'ITEM-021', 58, 15, '0', '2025-12-15 04:00:13', '2025-12-17 00:41:54'),
(616, 39, 'ITEM-022', 58, 15, '0', '2025-12-15 04:00:13', '2025-12-17 23:51:08'),
(617, 39, 'ITEM-023', 58, 15, '0', '2025-12-15 04:00:13', '2025-12-18 00:02:06'),
(618, 39, 'ITEM-024', 58, 15, '1', '2025-12-15 04:00:13', '2025-12-18 00:19:47'),
(619, 39, 'ITEM-025', 58, 15, '0', '2025-12-15 04:00:13', '2025-12-18 04:34:16'),
(620, 39, 'ITEM-026', 58, 15, '1', '2025-12-15 04:00:13', '2025-12-15 04:00:13'),
(621, 39, 'ITEM-027', 58, 15, '1', '2025-12-15 04:00:13', '2025-12-15 04:00:13'),
(622, 39, 'ITEM-028', 58, 15, '1', '2025-12-15 04:00:13', '2025-12-15 04:00:13'),
(623, 39, 'ITEM-029', 58, 15, '1', '2025-12-15 04:00:13', '2025-12-15 04:00:13'),
(624, 39, 'ITEM-030', 58, 15, '1', '2025-12-15 04:00:13', '2025-12-15 04:00:13'),
(625, 39, 'ITEM-031', 58, 15, '1', '2025-12-15 04:00:13', '2025-12-15 04:00:13'),
(626, 39, 'ITEM-032', 58, 15, '1', '2025-12-15 04:00:13', '2025-12-15 04:00:13'),
(627, 39, 'ITEM-033', 58, 15, '1', '2025-12-15 04:00:13', '2025-12-15 04:00:13'),
(628, 39, 'ITEM-034', 58, 15, '1', '2025-12-15 04:00:13', '2025-12-15 04:00:13'),
(629, 39, 'ITEM-035', 58, 15, '1', '2025-12-15 04:00:13', '2025-12-15 04:00:13'),
(630, 39, 'ITEM-036', 58, 15, '1', '2025-12-15 04:00:13', '2025-12-15 04:00:13'),
(631, 39, 'ITEM-037', 58, 15, '1', '2025-12-15 04:00:13', '2025-12-15 04:00:13'),
(632, 41, 'ITEM-001', NULL, 15, '1', '2025-12-18 05:12:45', '2025-12-18 05:12:45'),
(633, 41, 'ITEM-002', NULL, 15, '1', '2025-12-18 05:12:45', '2025-12-18 05:12:45'),
(634, 41, 'ITEM-003', NULL, 15, '1', '2025-12-18 05:12:45', '2025-12-18 05:12:45'),
(635, 41, 'ITEM-004', NULL, 15, '1', '2025-12-18 05:12:45', '2025-12-18 05:12:45'),
(636, 41, 'ITEM-005', NULL, 15, '1', '2025-12-18 05:12:45', '2025-12-18 05:12:45'),
(637, 42, 'ITEM-001', NULL, 15, '1', '2025-12-18 05:13:27', '2025-12-18 05:13:27'),
(638, 42, 'ITEM-002', NULL, 15, '1', '2025-12-18 05:13:27', '2025-12-18 05:13:27'),
(639, 42, 'ITEM-003', NULL, 15, '1', '2025-12-18 05:13:27', '2025-12-18 05:13:27'),
(640, 42, 'ITEM-004', NULL, 15, '1', '2025-12-18 05:13:27', '2025-12-18 05:13:27'),
(641, 42, 'ITEM-005', NULL, 15, '1', '2025-12-18 05:13:27', '2025-12-18 05:13:27'),
(642, 43, 'ITEM-001', 58, 15, '0', '2025-12-18 06:28:32', '2025-12-24 05:18:41'),
(643, 43, 'ITEM-002', 58, 15, '0', '2025-12-18 06:28:32', '2025-12-24 05:23:12'),
(644, 43, 'ITEM-003', 58, 15, '0', '2025-12-18 06:28:32', '2025-12-28 04:30:00'),
(645, 43, 'ITEM-004', 58, 15, '0', '2025-12-18 06:28:32', '2025-12-24 06:55:56'),
(646, 43, 'ITEM-005', 58, 15, '1', '2025-12-18 06:28:32', '2025-12-24 06:10:06');
INSERT INTO `inventory_items` (`id`, `inventory_id`, `item_number`, `item_category_id`, `item_id`, `quantity`, `created_at`, `updated_at`) VALUES
(647, 43, 'ITEM-006', 58, 15, '1', '2025-12-18 06:28:32', '2025-12-18 06:28:32'),
(648, 43, 'ITEM-007', 58, 15, '1', '2025-12-18 06:28:32', '2025-12-18 06:28:32'),
(649, 43, 'ITEM-008', 58, 15, '1', '2025-12-18 06:28:32', '2025-12-18 06:28:32'),
(650, 43, 'ITEM-009', 58, 15, '1', '2025-12-18 06:28:32', '2025-12-18 06:28:32'),
(651, 43, 'ITEM-010', 58, 15, '1', '2025-12-18 06:28:32', '2025-12-18 06:28:32'),
(652, 44, 'ITEM-001', 7, 6, '1', '2025-12-21 06:25:55', '2025-12-21 06:25:55'),
(653, 44, 'ITEM-002', 7, 6, '1', '2025-12-21 06:25:55', '2025-12-21 06:25:55'),
(654, 44, 'ITEM-003', 7, 6, '1', '2025-12-21 06:25:55', '2025-12-21 06:25:55'),
(655, 44, 'ITEM-004', 7, 6, '1', '2025-12-21 06:25:55', '2025-12-21 06:25:55'),
(656, 44, 'ITEM-005', 7, 6, '1', '2025-12-21 06:25:55', '2025-12-21 06:25:55'),
(657, 44, 'ITEM-006', 7, 6, '1', '2025-12-21 06:25:55', '2025-12-21 06:25:55'),
(658, 44, 'ITEM-007', 7, 6, '1', '2025-12-21 06:25:55', '2025-12-21 06:25:55'),
(659, 44, 'ITEM-008', 7, 6, '1', '2025-12-21 06:25:55', '2025-12-21 06:25:55'),
(660, 44, 'ITEM-009', 7, 6, '1', '2025-12-21 06:25:55', '2025-12-21 06:25:55'),
(661, 44, 'ITEM-010', 7, 6, '0', '2025-12-21 06:25:55', '2025-12-29 03:16:49'),
(662, 45, 'ITEM-001', 15, 9, '1', '2025-12-21 06:28:05', '2025-12-21 06:28:05'),
(663, 45, 'ITEM-002', 15, 9, '1', '2025-12-21 06:28:05', '2025-12-21 06:28:05'),
(664, 45, 'ITEM-003', 15, 9, '1', '2025-12-21 06:28:05', '2025-12-21 06:28:05'),
(665, 45, 'ITEM-004', 15, 9, '1', '2025-12-21 06:28:05', '2025-12-21 06:28:05'),
(666, 45, 'ITEM-005', 15, 9, '1', '2025-12-21 06:28:05', '2025-12-21 06:28:05'),
(667, 45, 'ITEM-006', 15, 9, '1', '2025-12-21 06:28:05', '2025-12-21 06:28:05'),
(668, 45, 'ITEM-007', 15, 9, '1', '2025-12-21 06:28:05', '2025-12-21 06:28:05'),
(669, 45, 'ITEM-008', 15, 9, '1', '2025-12-21 06:28:05', '2025-12-21 06:28:05'),
(670, 45, 'ITEM-009', 15, 9, '1', '2025-12-21 06:28:05', '2025-12-21 06:28:05'),
(671, 45, 'ITEM-010', 15, 9, '1', '2025-12-21 06:28:05', '2025-12-21 06:28:05'),
(672, 46, 'ITEM-001', 12, 7, '1', '2025-12-28 23:30:12', '2025-12-28 23:30:12'),
(673, 46, 'ITEM-002', 12, 7, '1', '2025-12-28 23:30:12', '2025-12-28 23:30:12'),
(674, 46, 'ITEM-003', 12, 7, '1', '2025-12-28 23:30:12', '2025-12-28 23:30:12'),
(675, 46, 'ITEM-004', 12, 7, '1', '2025-12-28 23:30:12', '2025-12-28 23:30:12'),
(676, 46, 'ITEM-005', 12, 7, '1', '2025-12-28 23:30:12', '2025-12-28 23:30:12'),
(677, 46, 'ITEM-006', 12, 7, '1', '2025-12-28 23:30:12', '2025-12-28 23:30:12'),
(678, 46, 'ITEM-007', 12, 7, '1', '2025-12-28 23:30:12', '2025-12-28 23:30:12'),
(679, 46, 'ITEM-008', 12, 7, '1', '2025-12-28 23:30:12', '2025-12-28 23:30:12'),
(680, 46, 'ITEM-009', 12, 7, '1', '2025-12-28 23:30:12', '2025-12-28 23:30:12'),
(681, 46, 'ITEM-010', 12, 7, '1', '2025-12-28 23:30:12', '2025-12-28 23:30:12'),
(682, 47, 'ITEM-001', 15, 9, '1', '2025-12-29 00:03:10', '2025-12-29 00:03:10'),
(683, 47, 'ITEM-002', 15, 9, '1', '2025-12-29 00:03:10', '2025-12-29 00:03:10'),
(684, 47, 'ITEM-003', 15, 9, '1', '2025-12-29 00:03:10', '2025-12-29 00:03:10'),
(685, 47, 'ITEM-004', 15, 9, '1', '2025-12-29 00:03:10', '2025-12-29 00:03:10'),
(686, 47, 'ITEM-005', 15, 9, '1', '2025-12-29 00:03:10', '2025-12-29 00:03:10'),
(687, 47, 'ITEM-006', 15, 9, '1', '2025-12-29 00:03:10', '2025-12-29 00:03:10'),
(688, 47, 'ITEM-007', 15, 9, '1', '2025-12-29 00:03:10', '2025-12-29 00:03:10'),
(689, 47, 'ITEM-008', 15, 9, '1', '2025-12-29 00:03:11', '2025-12-29 00:03:11'),
(690, 47, 'ITEM-009', 15, 9, '1', '2025-12-29 00:03:11', '2025-12-29 00:03:11'),
(691, 47, 'ITEM-010', 15, 9, '1', '2025-12-29 00:03:11', '2025-12-29 00:03:11'),
(692, 48, 'ITEM-001', 7, 6, '1', '2025-12-29 00:07:41', '2025-12-29 00:07:41'),
(693, 48, 'ITEM-002', 7, 6, '1', '2025-12-29 00:07:41', '2025-12-29 00:07:41'),
(694, 48, 'ITEM-003', 7, 6, '1', '2025-12-29 00:07:41', '2025-12-29 00:07:41'),
(695, 48, 'ITEM-004', 7, 6, '1', '2025-12-29 00:07:41', '2025-12-29 00:07:41'),
(696, 48, 'ITEM-005', 7, 6, '1', '2025-12-29 00:07:41', '2025-12-29 00:07:41'),
(697, 48, 'ITEM-006', 7, 6, '1', '2025-12-29 00:07:41', '2025-12-29 00:07:41'),
(698, 48, 'ITEM-007', 7, 6, '1', '2025-12-29 00:07:41', '2025-12-29 00:07:41'),
(699, 48, 'ITEM-008', 7, 6, '1', '2025-12-29 00:07:41', '2025-12-29 00:07:41'),
(700, 48, 'ITEM-009', 7, 6, '1', '2025-12-29 00:07:41', '2025-12-29 00:07:41'),
(701, 48, 'ITEM-010', 7, 6, '1', '2025-12-29 00:07:41', '2025-12-29 00:07:41'),
(702, 49, 'ITEM-001', 62, 20, '1', '2025-12-29 04:20:30', '2025-12-29 04:20:30'),
(703, 49, 'ITEM-002', 62, 20, '1', '2025-12-29 04:20:30', '2025-12-29 04:20:30'),
(704, 49, 'ITEM-003', 62, 20, '1', '2025-12-29 04:20:30', '2025-12-29 04:20:30'),
(705, 49, 'ITEM-004', 62, 20, '1', '2025-12-29 04:20:30', '2025-12-29 04:20:30'),
(706, 49, 'ITEM-005', 62, 20, '1', '2025-12-29 04:20:30', '2025-12-29 04:20:30'),
(707, 49, 'ITEM-006', 62, 20, '1', '2025-12-29 04:20:30', '2025-12-29 04:20:30'),
(708, 49, 'ITEM-007', 62, 20, '1', '2025-12-29 04:20:30', '2025-12-29 04:20:30'),
(709, 49, 'ITEM-008', 62, 20, '0', '2025-12-29 04:20:30', '2025-12-30 01:40:21'),
(710, 49, 'ITEM-009', 62, 20, '0', '2025-12-29 04:20:30', '2025-12-30 01:37:05'),
(711, 49, 'ITEM-010', 62, 20, '1', '2025-12-29 04:20:31', '2025-12-30 01:25:37'),
(712, 49, 'ITEM-011', 62, 20, '1', '2025-12-29 04:20:31', '2025-12-29 04:20:31'),
(713, 49, 'ITEM-012', 62, 20, '1', '2025-12-29 04:20:31', '2025-12-29 04:20:31'),
(714, 49, 'ITEM-013', 62, 20, '1', '2025-12-29 04:20:31', '2025-12-29 04:20:31'),
(715, 49, 'ITEM-014', 62, 20, '1', '2025-12-29 04:20:31', '2025-12-29 04:20:31'),
(716, 49, 'ITEM-015', 62, 20, '1', '2025-12-29 04:20:31', '2025-12-29 04:20:31'),
(717, 49, 'ITEM-016', 62, 20, '1', '2025-12-29 04:20:31', '2025-12-29 04:20:31'),
(718, 49, 'ITEM-017', 62, 20, '1', '2025-12-29 04:20:31', '2025-12-30 01:03:10'),
(719, 49, 'ITEM-018', 62, 20, '1', '2025-12-29 04:20:31', '2025-12-30 00:28:23'),
(720, 49, 'ITEM-019', 62, 20, '1', '2025-12-29 04:20:31', '2025-12-29 23:20:43'),
(721, 49, 'ITEM-020', 62, 20, '0', '2025-12-29 04:20:31', '2025-12-29 04:59:44'),
(723, 50, 'ITEM-002', 64, 21, '0', '2025-12-31 23:56:24', '2026-01-01 00:11:09'),
(724, 50, 'ITEM-003', 64, 21, '0', '2025-12-31 23:56:24', '2026-01-01 00:37:11'),
(725, 50, 'ITEM-004', 64, 21, '0', '2025-12-31 23:56:24', '2026-01-01 00:41:28'),
(726, 50, 'ITEM-005', 64, 21, '1', '2025-12-31 23:56:24', '2025-12-31 23:56:24'),
(727, 50, 'ITEM-006', 64, 21, '1', '2025-12-31 23:56:24', '2025-12-31 23:56:24'),
(728, 50, 'ITEM-007', 64, 21, '1', '2025-12-31 23:56:24', '2025-12-31 23:56:24'),
(729, 50, 'ITEM-008', 64, 21, '1', '2025-12-31 23:56:24', '2025-12-31 23:56:24'),
(730, 50, 'ITEM-009', 64, 21, '1', '2025-12-31 23:56:24', '2025-12-31 23:56:24'),
(731, 50, 'ITEM-010', 64, 21, '1', '2025-12-31 23:56:24', '2025-12-31 23:56:24'),
(733, 50, 'ITEM-010', 64, 21, '1', '2026-01-04 00:09:02', '2026-01-04 00:09:02');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `model` varchar(255) DEFAULT NULL,
  `item_category_id` int(11) DEFAULT NULL,
  `subcategory_id` int(11) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `model`, `item_category_id`, `subcategory_id`, `unit`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 'sad', NULL, 2, NULL, 'Gram', 'dasdsafsd', NULL, '2025-01-08 07:11:24', '2025-01-08 22:59:38'),
(3, 'dsdsdd', NULL, 1, NULL, 'PC', 'dasdsa', NULL, '2025-01-09 06:18:21', '2025-01-09 06:18:21'),
(4, 'dsgfdb', NULL, 6, NULL, 'PC', 'dasdas', NULL, '2025-01-09 06:18:32', '2025-01-09 06:18:32'),
(5, 'dsds11', NULL, 6, NULL, 'Gram', 'fdee', NULL, '2025-01-10 09:55:57', '2025-01-10 09:55:57'),
(6, 'HP_Printer_200', 'model pro', 7, 8, 'PC', 'This is HP Printer Model 2000', NULL, '2025-01-15 06:23:31', '2025-12-29 03:55:11'),
(7, 'Sony EW-03 Bluetooth Headphone', NULL, 12, 13, 'PC', 'Sony EW-03 Bluetooth Headphone', NULL, '2025-05-25 07:00:10', '2025-05-25 07:00:10'),
(8, 'Cathleen Hayden', NULL, 15, 17, 'KG', 'dsad', NULL, '2025-05-26 04:41:22', '2025-05-26 04:41:22'),
(9, 'A4tech Mechanical Keeyboard', NULL, 15, 18, 'PC', 'dsadsa dasd s', NULL, '2025-05-26 06:01:42', '2025-05-26 06:01:42'),
(10, 'Headphone', NULL, 20, NULL, 'PC', NULL, NULL, '2025-11-19 23:37:08', '2025-11-19 23:37:08'),
(11, 'Beats Headphone Pro', NULL, 21, 22, 'PC', NULL, NULL, '2025-11-19 23:53:22', '2025-11-23 04:21:24'),
(13, 'Anker Sound Pro 2025', NULL, 21, 55, 'PC', NULL, NULL, '2025-11-23 04:40:55', '2025-11-23 04:40:55'),
(14, 'New Pro', NULL, 56, 57, 'PC', NULL, 'uploads/product/695a1bc53ff6a_1767513029.png', '2025-11-23 06:34:18', '2026-01-04 01:50:29'),
(15, 'HP Elitebook', NULL, 58, 59, 'PC', NULL, NULL, '2025-11-26 23:35:40', '2025-11-26 23:35:40'),
(16, 'Dell Extreme', NULL, 58, 60, 'PC', NULL, NULL, '2025-11-26 23:36:37', '2025-11-26 23:36:37'),
(19, 'Perry Mcgowan', NULL, 1, 11, 'PC', 'Expedita voluptate d', 'uploads/product/6956465392077_1767261779.jpg', '2025-12-18 04:14:12', '2026-01-01 04:03:01'),
(20, 'Galaxy', 'A50 Pro', 62, 63, 'PC', NULL, 'uploads/product/695255ae0b406_1767003566.png', '2025-12-29 04:19:27', '2025-12-29 04:19:27'),
(21, 'Desk', 'model 2026', 64, 65, 'PC', NULL, 'uploads/product/69560c4ee6140_1767246926.jpg', '2025-12-31 23:55:28', '2025-12-31 23:55:28'),
(22, 'Beats Speaker', 'Lite 2026', 66, 67, 'PC', 'Perfect for auditorium', 'uploads/product/6959fdc9e5c99_1767505353.jpg', '2026-01-03 23:42:35', '2026-01-03 23:42:35'),
(23, 'Beats Mic', 'lite 2026', 66, 68, 'PC', 'best with beats speaker, wired, for auditorium', 'uploads/product/6959fec8b0d8f_1767505608.jpg', '2026-01-03 23:44:40', '2026-01-03 23:46:48'),
(24, 'test', 'test', 3, NULL, 'PC', NULL, 'uploads/product/695a1b046c21f_1767512836.png', '2026-01-04 01:47:19', '2026-01-04 01:47:19');

-- --------------------------------------------------------

--
-- Table structure for table `item_categories`
--

CREATE TABLE `item_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_categories`
--

INSERT INTO `item_categories` (`id`, `name`, `parent_id`, `created_at`, `updated_at`) VALUES
(1, 'dasd22', NULL, '2025-01-08 06:20:53', '2025-01-08 06:40:50'),
(2, 'dasd337777ww', NULL, '2025-01-08 06:22:10', '2025-01-08 06:41:30'),
(3, 'twase3334', NULL, '2025-01-08 06:31:24', '2025-01-08 06:41:24'),
(5, 'dsad22', NULL, '2025-01-08 06:44:19', '2025-01-08 06:44:19'),
(6, 'fdsfd', 2, '2025-01-08 22:59:58', '2025-01-08 22:59:58'),
(7, 'Printer', NULL, '2025-01-15 06:18:45', '2025-01-15 06:18:45'),
(8, 'HP', 7, '2025-01-15 06:20:57', '2025-01-15 06:20:57'),
(9, 'Sound Box', NULL, '2025-05-25 03:56:17', '2025-05-25 03:56:17'),
(10, 'Microlab', NULL, '2025-05-25 03:57:19', '2025-05-25 03:57:19'),
(11, 'Microlab', 9, '2025-05-25 03:57:56', '2025-05-25 03:57:56'),
(12, 'Sony', NULL, '2025-05-25 06:58:36', '2025-05-25 06:58:36'),
(13, 'Headphone', 12, '2025-05-25 06:58:59', '2025-05-25 06:58:59'),
(14, 'Mouse', NULL, '2025-05-26 04:28:35', '2025-05-26 04:28:35'),
(15, 'Keyboard', NULL, '2025-05-26 04:35:37', '2025-05-26 04:35:37'),
(16, 'Cathleen Hayden', NULL, '2025-05-26 04:36:46', '2025-05-26 04:36:46'),
(17, 'Logitec', 15, '2025-05-26 04:37:24', '2025-05-26 04:37:24'),
(18, 'A4Tech', 15, '2025-05-26 06:00:56', '2025-11-19 23:32:12'),
(21, 'Headphone', NULL, '2025-11-19 23:50:34', '2025-11-19 23:50:34'),
(22, 'Beats', 21, '2025-11-19 23:51:15', '2025-11-19 23:51:15'),
(55, 'Anker', 21, '2025-11-23 04:40:02', '2025-11-23 04:40:02'),
(56, 'Item', NULL, '2025-11-23 06:33:06', '2025-11-23 06:33:06'),
(57, 'Brand', 56, '2025-11-23 06:33:34', '2025-11-23 06:33:34'),
(58, 'Laptop', NULL, '2025-11-26 23:34:16', '2025-11-26 23:34:16'),
(59, 'HP', 58, '2025-11-26 23:34:52', '2025-11-26 23:34:52'),
(60, 'Dell', 58, '2025-11-26 23:35:06', '2025-11-26 23:35:06'),
(62, 'Phone', NULL, '2025-12-29 04:14:40', '2025-12-29 04:14:40'),
(63, 'Samsung', 62, '2025-12-29 04:15:01', '2025-12-29 04:15:01'),
(64, 'Furniture', NULL, '2025-12-31 23:52:40', '2025-12-31 23:52:40'),
(65, 'RFL', 64, '2025-12-31 23:54:09', '2025-12-31 23:54:09'),
(66, 'Sound System', NULL, '2026-01-03 23:39:29', '2026-01-03 23:39:29'),
(67, 'Speaker', 66, '2026-01-03 23:39:59', '2026-01-03 23:39:59'),
(68, 'Mic', 66, '2026-01-03 23:40:24', '2026-01-03 23:47:10');

-- --------------------------------------------------------

--
-- Table structure for table `item_stock_details`
--

CREATE TABLE `item_stock_details` (
  `id` int(11) NOT NULL,
  `item_stock_id` int(11) DEFAULT NULL,
  `item_category_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `quantity` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_stock_details`
--

INSERT INTO `item_stock_details` (`id`, `item_stock_id`, `item_category_id`, `item_id`, `quantity`, `price`, `status`, `created_at`, `updated_at`) VALUES
(3, 2, 2, 1, '33', '33', NULL, '2025-01-09 09:32:47', '2025-01-09 09:32:47');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_approveds`
--

CREATE TABLE `maintenance_approveds` (
  `id` int(11) NOT NULL,
  `serial_no` varchar(255) DEFAULT NULL,
  `requisitions_id` int(11) DEFAULT NULL,
  `inventory_id` int(11) DEFAULT NULL,
  `quantity` varchar(255) DEFAULT NULL,
  `inventory_items_id` int(11) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `maintenance_approveds`
--

INSERT INTO `maintenance_approveds` (`id`, `serial_no`, `requisitions_id`, `inventory_id`, `quantity`, `inventory_items_id`, `type`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'MAIN-6785F10D4BE96', 17, 6, '1', 1, 'Damage', 7379, 'Pendding', '2025-05-22 07:31:22', '2025-05-22 07:31:22'),
(21, 'EQP-682F067BA3DC4', 28, 7, '1', 10, 'Requisition', 6042, NULL, '2025-05-22 05:11:55', '2025-05-22 05:11:55'),
(22, 'EQP-682F06A0672B8', 28, 7, '1', 13, 'Requisition', 6042, NULL, '2025-05-22 05:12:32', '2025-05-22 05:12:32'),
(23, 'EQP-682F06C2325EA', 28, 7, '1', 13, 'Requisition', 6042, NULL, '2025-05-22 05:13:06', '2025-05-22 05:13:06'),
(24, 'EQP-682F09CEAB2C3', 28, 7, '1', 14, 'Requisition', 6042, NULL, '2025-05-22 05:26:06', '2025-05-22 05:26:06'),
(25, 'EQP-682F0F2A74B2C', 28, 7, '1', 11, 'Requisition', 6042, NULL, '2025-05-22 05:48:58', '2025-05-22 05:48:58'),
(26, 'EQP-682F0FA635E7C', 28, 7, '1', 12, 'Requisition', 6042, NULL, '2025-05-22 05:51:02', '2025-05-22 05:51:02'),
(27, 'EQP-682F12D3A7B4D', 28, 7, '1', 12, 'Requisition', 6042, NULL, '2025-05-22 06:04:35', '2025-05-22 06:04:35'),
(29, 'MAIN-682F2630463F2', 27, 7, '1', 12, 'Replace', 6042, NULL, '2025-05-22 07:27:12', '2025-05-22 07:27:12'),
(30, 'MAIN-6834491B4F732', 38, 15, '1', 345, 'Replace', 4221, NULL, '2025-05-26 04:57:31', '2025-05-26 04:57:31'),
(31, 'MAIN-6835A72F5F51F', 35, 14, '1', 246, 'Replace', 7379, NULL, '2025-05-27 05:51:11', '2025-05-27 05:51:11'),
(32, 'MAIN-6835A74480488', 35, 14, '1', 262, 'Replace', 7379, NULL, '2025-05-27 05:51:32', '2025-05-27 05:51:32'),
(33, 'MAIN-6922D969BF66A', 50, 10, '1', 117, 'Replace', 7379, NULL, '2025-11-23 03:52:41', '2025-11-23 03:52:41'),
(34, 'MAIN-6922F482119CB', 65, 28, '1', 514, 'Replace', 8702, NULL, '2025-11-23 05:48:18', '2025-11-23 05:48:18'),
(38, 'MAIN-692E965583F2D', 88, 33, '1', 557, 'Replace', 7865, NULL, '2025-12-02 01:33:41', '2025-12-02 01:33:41');

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_items`
--

CREATE TABLE `maintenance_items` (
  `id` int(11) NOT NULL,
  `inventory_id` int(11) DEFAULT NULL,
  `quantity` varchar(255) DEFAULT NULL,
  `requisition_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `maintenance_items`
--

INSERT INTO `maintenance_items` (`id`, `inventory_id`, `quantity`, `requisition_id`, `created_at`, `updated_at`) VALUES
(1, 8, '1', 9, '2025-01-12 00:33:06', '2025-01-12 00:33:06'),
(2, 8, '1', 10, '2025-01-12 00:39:24', '2025-01-12 00:39:24'),
(3, 8, '1', 11, '2025-01-12 00:44:38', '2025-01-12 00:44:38'),
(4, 12, '1', 13, '2025-01-12 00:48:03', '2025-01-12 00:48:03'),
(5, 14, '1', 18, '2025-01-12 04:07:34', '2025-01-12 04:07:34'),
(6, 6, '1', 20, '2025-01-13 23:11:49', '2025-01-13 23:11:49'),
(7, 15, '1', 21, '2025-01-13 23:12:10', '2025-01-13 23:12:10'),
(8, 15, '1', 22, '2025-01-13 23:16:22', '2025-01-13 23:16:22'),
(9, 15, '1', 23, '2025-01-13 23:19:58', '2025-01-13 23:19:58'),
(10, 24, '1', 25, '2025-01-13 23:21:55', '2025-01-13 23:21:55'),
(11, 24, '1', 26, '2025-01-13 23:25:01', '2025-01-13 23:25:01'),
(12, 24, '1', 27, '2025-01-14 00:31:19', '2025-01-14 00:31:19'),
(13, 24, '1', 28, '2025-01-14 00:39:18', '2025-01-14 00:39:18'),
(14, 6, '1', 29, '2025-01-15 00:55:15', '2025-01-15 00:55:15'),
(15, 34, '1', 35, '2025-05-25 04:43:49', '2025-05-25 04:43:49'),
(16, 36, '1', 38, '2025-05-25 07:08:06', '2025-05-25 07:08:06'),
(17, 49, '1', 50, '2025-05-29 00:18:56', '2025-05-29 00:18:56'),
(18, 52, NULL, 53, '2025-11-19 23:59:19', '2025-11-19 23:59:19'),
(19, 64, '2', 65, '2025-11-23 05:45:48', '2025-11-23 05:45:48'),
(20, 67, '2', 69, '2025-11-24 23:25:06', '2025-11-24 23:25:06'),
(21, 80, '1', 81, '2025-11-30 01:40:56', '2025-11-30 01:40:56'),
(22, 87, '1', 88, '2025-12-01 23:50:38', '2025-12-01 23:50:38');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2023_12_29_080216_create_content_categories_table', 1),
(2, '2023_12_29_080244_create_contents_table', 2),
(3, '2024_01_03_081239_create_truck_types_table', 3),
(4, '2024_01_03_110619_create_truck_type_details_table', 4),
(5, '2024_01_05_061653_create_orders_table', 5),
(6, '2024_01_05_113511_create_driver_histories_table', 6),
(7, '2024_01_08_112959_create_deposits_table', 7),
(8, '2024_01_11_075613_create_ratings_table', 8),
(9, '2024_01_16_063313_create_notifications_table', 9),
(10, '2024_01_19_091630_create_transaction_histories_table', 10),
(11, '2024_01_19_091815_create_trucks_table', 11),
(12, '2024_02_05_125228_create_dispatcher_activity_logs_table', 12),
(13, '2024_02_07_103931_create_order_truck_drivers_table', 13),
(14, '2024_02_13_061733_create_histories_table', 14),
(15, '2019_12_14_000001_create_personal_access_tokens_table', 15),
(16, '2024_06_06_061957_create_workflow_setups_table', 15),
(17, '2024_06_06_062331_create_workflows_table', 16),
(18, '2024_06_06_062428_create_jobs_table', 17),
(19, '2024_06_06_062912_create_job_reviewers_table', 18),
(20, '2024_06_06_063316_create_job_participants_table', 19),
(21, '2024_06_06_063600_create_job_outcomes_table', 20),
(22, '2024_06_06_095801_change_id_to_string_in_jobs_table', 21),
(23, '2024_06_06_105855_add_proposal_file_to_job_participants_table', 22),
(24, '2024_06_07_045832_add_file_to_jobs_table', 23),
(25, '2024_06_07_052125_change_id_to_string_in_job_participants_table', 24),
(26, '2024_06_07_053659_update_all_id_to_orrww_table', 25),
(27, '2024_06_07_110618_delete_and_rename_tables', 26),
(28, '2024_06_07_110825_add_order_and_job_id_to_workflows_table', 27),
(29, '2024_06_07_111347_create_assessments_table', 28),
(30, '2024_06_07_111713_create_assessment_criterias_table', 29),
(31, '2024_06_07_122048_modify_columns_in_assessment_criterias_table', 30),
(32, '2024_06_07_072757_create_events_table', 31),
(33, '2024_06_09_063721_create_assessment_criteria_results_table', 32),
(34, '2024_06_09_070311_add_criteria_id_to_assessment_criteria_results_table', 33),
(35, '2024_06_09_090531_add_assessment_id_to_job_reviewers_table', 34),
(36, '2024_06_09_094546_create_contracts_table', 35),
(37, '2024_06_10_094648_add_current_step_to_job_participants_table', 35),
(38, '2024_06_10_104239_change_current_step_to_string_in_job_participants_table', 36),
(39, '2024_06_10_092151_create_preferences_table', 37),
(40, '2018_08_08_100000_create_telescope_entries_table', 38),
(41, '2025_12_21_051629_create_companies_table', 39),
(42, '2025_12_21_052637_create_departments_table', 40),
(43, '2025_12_21_054840_create_suppliers_table', 41),
(44, '2025_12_22_072226_workflow_setup_table', 42),
(45, '2025_12_22_072247_workflows_table', 43),
(46, '2025_12_22_121540_status_table', 44),
(47, '2025_12_23_054620_add_workflow_tracking_to_requisitions_table', 45);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `printing_prices`
--

CREATE TABLE `printing_prices` (
  `id` int(10) UNSIGNED NOT NULL,
  `uuid` varchar(32) NOT NULL,
  `page_size_a5_price` double NOT NULL,
  `page_size_a4_price` double NOT NULL,
  `page_size_a3_price` double NOT NULL,
  `page_size_letter_price` double NOT NULL,
  `black_and_white_price` double NOT NULL,
  `colored_price` double NOT NULL,
  `single_side_price` double NOT NULL,
  `double_side_price` double NOT NULL,
  `anchestor_id` varchar(191) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `printing_prices`
--

INSERT INTO `printing_prices` (`id`, `uuid`, `page_size_a5_price`, `page_size_a4_price`, `page_size_a3_price`, `page_size_letter_price`, `black_and_white_price`, `colored_price`, `single_side_price`, `double_side_price`, `anchestor_id`, `created_at`, `updated_at`) VALUES
(1, '', 1, 0.5, 1, 0.2, 0.5, 1, 1, 0.7, NULL, '2025-12-18 07:14:49', '2026-01-01 05:22:32');

-- --------------------------------------------------------

--
-- Table structure for table `requisitions`
--

CREATE TABLE `requisitions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `requisition_no` varchar(255) DEFAULT NULL,
  `item_category_id` int(11) DEFAULT NULL,
  `inventory_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `quantity` varchar(255) DEFAULT NULL,
  `item_id_2` int(11) DEFAULT NULL,
  `maintence_quantity` varchar(255) DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `requisition_type` varchar(255) DEFAULT NULL,
  `service_type` varchar(255) DEFAULT NULL,
  `document_upload` varchar(255) DEFAULT NULL,
  `document_query` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `is_damaged` tinyint(1) DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT NULL,
  `current_step` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `total_steps` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `current_step_name` varchar(100) DEFAULT NULL,
  `current_step_roles` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requisitions`
--

INSERT INTO `requisitions` (`id`, `user_id`, `requisition_no`, `item_category_id`, `inventory_id`, `item_id`, `quantity`, `item_id_2`, `maintence_quantity`, `return_date`, `description`, `requisition_type`, `service_type`, `document_upload`, `document_query`, `status`, `is_damaged`, `is_approved`, `current_step`, `total_steps`, `current_step_name`, `current_step_roles`, `created_at`, `updated_at`) VALUES
(1, 4221, 'REQ-678187F38A0F3', 6, 4, 4, '2', NULL, NULL, NULL, 'fwefwe', 'Requisition', 'Product', NULL, NULL, 1, NULL, NULL, 1, 0, NULL, NULL, '2025-01-17 20:51:28', '2025-01-15 00:53:37'),
(2, 2790, 'REQ-67818F5B4EAAC', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dsad', 'Requisition', 'Product', NULL, NULL, 0, NULL, NULL, 1, 0, NULL, NULL, '2025-01-10 15:21:51', '2025-01-12 01:26:02'),
(3, 5422, 'REQ-67818F9C746D2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dsd', 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-10 15:22:52', '2025-01-10 15:22:52'),
(4, 4221, 'REQ-67818FCC0566C', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'acs', 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-10 15:23:44', '2025-01-10 15:23:44'),
(5, 2790, 'REQ-6781902FA8125', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dsad', 'Requisition', 'Product', NULL, NULL, 1, NULL, NULL, 1, 0, NULL, NULL, '2025-01-10 15:25:21', '2025-01-15 00:54:55'),
(6, 5422, 'REQ-678359272E1EE', NULL, 5, NULL, '1', NULL, NULL, NULL, 'sdas', 'Requisition', 'Product', NULL, NULL, 1, NULL, NULL, 1, 0, NULL, NULL, '2025-01-11 23:55:05', '2025-01-15 05:42:18'),
(7, 6042, 'REQ-6783593B386C6', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'asd', 'Requisition', 'Document', 'documents/WykUVBGDDxLJl9V5JuCHEsDkK9VUwb9ZScEMhAFO.pdf', '4', NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-11 23:55:52', '2025-01-11 23:55:52'),
(9, 4221, 'REQ-6783621552E67', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sdas', 'Maintenance', NULL, NULL, NULL, 1, NULL, NULL, 1, 0, NULL, NULL, '2025-01-12 00:33:06', '2025-01-12 00:33:06'),
(12, 2790, 'REQ-6783657BC3D1A', NULL, 6, NULL, '2', NULL, NULL, NULL, 'dsad', 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-12 00:47:38', '2025-01-13 23:11:49'),
(13, 2790, 'REQ-6783658B8700F', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dasd', 'Maintenance', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-12 00:48:03', '2025-01-12 00:48:03'),
(14, 6390, 'REQ-67836F22607EB', NULL, 6, NULL, '1', NULL, NULL, NULL, 'dsad', 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-12 01:28:46', '2025-01-12 01:28:46'),
(15, 6042, 'REQ-67837022C766D', NULL, 6, NULL, '0', NULL, NULL, NULL, 'dasd', 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-12 01:33:02', '2025-01-13 23:19:58'),
(16, 4221, 'REQ-67838C6D6666A', NULL, 6, NULL, '1', NULL, NULL, NULL, 'sada', 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-12 03:34:09', '2025-01-12 03:34:09'),
(17, 7379, 'REQ-67838CA93D5C9', NULL, 6, NULL, '2', NULL, NULL, NULL, 'sadsd', 'Requisition', 'Product', NULL, NULL, 3, NULL, NULL, 1, 0, NULL, NULL, '2025-01-12 03:34:46', '2025-01-12 03:35:05'),
(18, 6390, 'REQ-6783944F2F9B8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sdasd', 'Maintenance', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-12 04:07:34', '2025-01-12 04:07:34'),
(19, 4221, 'REQ-67849817D9CCC', NULL, 7, NULL, '1', NULL, NULL, NULL, 'gfdgd', 'Requisition', 'Product', NULL, NULL, 1, NULL, NULL, 1, 0, NULL, NULL, '2025-01-12 22:35:53', '2025-01-12 22:36:08'),
(20, 5422, 'REQ-6785F197F2B70', NULL, 6, NULL, NULL, NULL, NULL, NULL, NULL, 'Maintenance', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-13 23:11:49', '2025-01-13 23:11:49'),
(21, 6042, 'REQ-6785F21C2A9B2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'asd', 'Maintenance', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-13 23:12:10', '2025-01-13 23:12:10'),
(23, 6042, 'REQ-6785F21C2A9B2', NULL, 15, NULL, NULL, NULL, NULL, NULL, 'asd', 'Maintenance', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-13 23:19:58', '2025-01-13 23:19:58'),
(24, 6042, 'REQ-6785F43D516BC', NULL, 7, NULL, '1', NULL, NULL, NULL, 'werwerwerwewqeqw', 'Requisition', 'Product', NULL, NULL, NULL, NULL, 1, 1, 0, NULL, NULL, '2025-01-13 23:21:20', '2025-05-22 06:12:06'),
(26, 6042, 'REQ-6785F4D9EC630', NULL, 7, NULL, NULL, NULL, NULL, NULL, NULL, 'Maintenance', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-13 23:25:01', '2025-01-13 23:25:01'),
(27, 6042, 'REQ-678604AD3E858', NULL, 7, NULL, NULL, NULL, '1', NULL, 'dasd', 'Maintenance', NULL, NULL, NULL, NULL, 1, NULL, 1, 0, NULL, NULL, '2025-01-14 00:31:19', '2025-05-22 07:27:12'),
(28, 6042, 'REQ-6786068C335D3', NULL, 7, NULL, NULL, NULL, '1', NULL, 'dad', 'Maintenance', NULL, NULL, NULL, 0, 1, NULL, 1, 0, NULL, NULL, '2025-01-14 00:39:18', '2025-11-23 00:43:11'),
(29, 5422, 'REQ-67875BC8780A1', NULL, 5, NULL, NULL, NULL, '1', NULL, 'dasd', 'Maintenance', NULL, NULL, NULL, 1, NULL, NULL, 1, 0, NULL, NULL, '2025-01-15 00:55:15', '2025-05-29 00:08:31'),
(30, 6042, 'REQ-678774AC668A4', NULL, 5, NULL, '2', NULL, NULL, NULL, 'dasd', 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-01-15 02:41:31', '2025-01-15 02:41:31'),
(31, 6042, 'REQ-6832E776EBE9B', NULL, 11, NULL, '2', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-05-25 03:50:18', '2025-05-25 03:50:18'),
(32, 6042, 'REQ-6832E81BC9833', NULL, 11, NULL, '21', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-05-25 03:51:44', '2025-05-25 03:51:44'),
(33, 5422, 'REQ-6832EE9EB2D39', NULL, 12, NULL, '1', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, NULL, NULL, 1, 1, 0, NULL, NULL, '2025-05-25 04:19:46', '2025-05-25 06:57:34'),
(34, 7379, 'REQ-6832F2CEACFED', NULL, 14, NULL, '0', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-05-25 04:39:40', '2025-05-25 04:43:49'),
(35, 7379, 'REQ-6832F434EB6CB', NULL, 14, NULL, NULL, NULL, '1', NULL, NULL, 'Maintenance', NULL, NULL, NULL, 1, 1, NULL, 1, 0, NULL, NULL, '2025-05-25 04:43:49', '2025-05-27 05:51:32'),
(36, 4221, 'REQ-6833149505D23', NULL, 15, NULL, '0', NULL, NULL, NULL, 'dsd', 'Requisition', 'Product', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-05-25 07:01:26', '2025-05-25 07:08:06'),
(37, 7379, 'REQ-683315CF4F243', NULL, 15, NULL, '1', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 0, NULL, NULL, 1, 0, NULL, NULL, '2025-05-25 07:06:35', '2025-11-29 23:07:02'),
(38, 4221, 'REQ-683316239C6DA', NULL, 15, NULL, NULL, NULL, '1', NULL, NULL, 'Maintenance', NULL, NULL, NULL, 3, 1, NULL, 1, 0, NULL, NULL, '2025-05-25 07:08:06', '2025-05-26 04:57:31'),
(39, 4221, 'REQ-68340D1376F2C', NULL, 12, NULL, '5', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 3, NULL, NULL, 1, 0, NULL, NULL, '2025-05-26 00:42:46', '2025-05-29 03:09:26'),
(40, 7379, 'REQ-68341FDCA2397', NULL, 11, NULL, '1', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 3, NULL, 1, 1, 0, NULL, NULL, '2025-05-26 02:01:48', '2025-05-28 06:44:07'),
(41, 4221, 'REQ-68342228B9CCD', NULL, 14, NULL, '1', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 0, NULL, 1, 1, 0, NULL, NULL, '2025-05-26 02:12:04', '2025-11-12 02:04:11'),
(42, 4221, 'REQ-6834300794D8D', NULL, 13, NULL, '10', NULL, NULL, NULL, 'ok', 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-05-26 03:12:17', '2025-05-26 03:12:17'),
(43, 4221, 'REQ-683445D3BB082', NULL, 16, NULL, '100', NULL, NULL, NULL, 'dsads', 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-05-26 04:43:44', '2025-05-26 04:43:44'),
(44, 6042, 'REQ-68345A52476CD', NULL, 16, NULL, '1', NULL, NULL, NULL, 'eqweqe', 'Requisition', 'Product', NULL, NULL, NULL, NULL, 1, 1, 0, NULL, NULL, '2025-05-26 06:11:13', '2025-05-27 03:37:45'),
(45, 7379, 'REQ-6835888BE1EAB', NULL, 14, NULL, '1', NULL, NULL, NULL, 'das', 'Requisition', 'Product', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-05-27 03:40:44', '2025-05-27 03:41:24'),
(46, 6042, 'REQ-6835AC8F05F3B', NULL, 8, NULL, '25', NULL, NULL, NULL, 'dsd', 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-05-27 06:14:20', '2025-05-28 03:23:14'),
(47, 4221, 'REQ-6836B86470DD5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dasd', 'Requisition', 'Document', 'documents/V8eF2v7mfzMOL1uKQzJY4JWXruseL5bNmgN5NcvE.pdf', '4', 0, NULL, NULL, 1, 0, NULL, NULL, '2025-05-28 01:17:18', '2025-11-19 23:09:24'),
(48, 9873, 'REQ-6836B8B45A25D', NULL, 15, NULL, '3', NULL, NULL, NULL, 'dsad', 'Requisition', 'Product', NULL, NULL, 3, NULL, NULL, 1, 0, NULL, NULL, '2025-05-28 01:18:26', '2025-05-28 06:37:45'),
(50, 7379, 'REQ-6837FC3C8659F', NULL, 10, NULL, NULL, NULL, '1', NULL, 'dsa', 'Maintenance', NULL, NULL, NULL, 1, 1, NULL, 1, 0, NULL, NULL, '2025-05-29 00:18:56', '2025-11-23 03:52:41'),
(51, 4498, 'REQ-691EA65F076FB', NULL, 10, NULL, NULL, NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 3, NULL, NULL, 1, 0, NULL, NULL, '2025-11-19 23:26:06', '2025-11-19 23:26:41'),
(52, 6390, 'REQ-691EAD833D47C', NULL, 18, NULL, '1', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 3, NULL, 1, 1, 0, NULL, NULL, '2025-11-19 23:56:52', '2025-11-22 23:49:14'),
(54, 7865, 'REQ-6922A51B985BD', NULL, 15, NULL, '4', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 0, NULL, NULL, 1, 0, NULL, NULL, '2025-11-23 00:09:59', '2025-11-26 05:02:55'),
(55, 7865, 'REQ-6922A5C6E549B', NULL, 15, NULL, '4', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 0, NULL, 1, 1, 0, NULL, NULL, '2025-11-23 00:12:39', '2025-11-23 00:54:01'),
(56, 7865, 'REQ-6922AFCD1FB7F', NULL, 15, NULL, '4', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, NULL, NULL, 1, 1, 0, NULL, NULL, '2025-11-23 00:55:24', '2025-11-23 01:00:12'),
(64, 8702, 'REQ-6922F2A97BD17', NULL, 28, NULL, '0', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, NULL, NULL, 1, 1, 0, NULL, NULL, '2025-11-23 05:41:02', '2025-11-23 05:45:48'),
(65, 8702, 'REQ-6922F3BF3D3A2', NULL, 28, NULL, NULL, NULL, '2', NULL, NULL, 'Maintenance', NULL, NULL, NULL, NULL, 1, NULL, 1, 0, NULL, NULL, '2025-11-23 05:45:48', '2025-11-23 05:48:18'),
(66, 7865, 'REQ-6922FF7C56AA9', NULL, 30, NULL, '4', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, NULL, NULL, 1, 1, 0, NULL, NULL, '2025-11-23 06:35:31', '2025-11-24 23:10:12'),
(67, 8702, 'REQ-69230700E53BC', NULL, 30, NULL, '2', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, NULL, NULL, 1, 1, 0, NULL, NULL, '2025-11-23 07:07:29', '2025-11-24 23:25:06'),
(68, 8702, 'REQ-69253A65EAA4E', NULL, 30, NULL, '4', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-11-24 23:11:25', '2025-11-24 23:11:25'),
(69, 8702, 'REQ-69253D8FE42B9', NULL, 30, NULL, NULL, NULL, '2', NULL, NULL, 'Maintenance', NULL, NULL, NULL, NULL, 1, NULL, 1, 0, NULL, NULL, '2025-11-24 23:25:06', '2025-11-24 23:29:01'),
(70, 7865, 'REQ-69253F4A46E0A', NULL, 30, NULL, '4', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-11-24 23:32:13', '2025-11-24 23:32:13'),
(71, 7865, 'REQ-6927E75039F87', NULL, 33, NULL, '2', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, NULL, NULL, 1, 1, 0, NULL, NULL, '2025-11-26 23:53:44', '2025-11-26 23:54:35'),
(72, 7865, 'REQ-6927EC4D9611D', NULL, 4, NULL, '4', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-11-27 00:15:27', '2025-11-27 00:15:27'),
(73, 7865, 'REQ-692BDDEBCBC8C', NULL, 34, NULL, '1', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, NULL, NULL, 1, 1, 0, NULL, NULL, '2025-11-30 00:02:54', '2025-11-30 00:03:25'),
(74, 7865, 'REQ-692BE2B4713E2', NULL, 34, NULL, '1', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2025-11-30 00:23:14', '2025-11-30 00:23:14'),
(81, 7865, 'REQ-692BF4F150D42', NULL, 34, NULL, NULL, NULL, '1', NULL, NULL, 'Maintenance', 'Product', NULL, NULL, 0, NULL, NULL, 1, 0, NULL, NULL, '2025-11-30 01:40:56', '2025-12-01 05:18:04'),
(87, 7865, 'REQ-692D85EE16432', NULL, 33, NULL, '0', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 0, NULL, NULL, 1, 0, NULL, NULL, '2025-12-01 06:11:38', '2025-12-01 23:50:38'),
(88, 7865, 'REQ-692E7E1BAE9B5', NULL, 33, NULL, NULL, NULL, '1', NULL, NULL, 'Maintenance', NULL, NULL, NULL, 0, 1, NULL, 1, 0, NULL, NULL, '2025-12-01 23:50:38', '2025-12-02 01:33:41'),
(89, 8702, 'REQ-692EBAA83BA56', NULL, 33, NULL, '1', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-02 04:09:01', '2025-12-02 04:44:19'),
(90, 8702, 'REQ-692ECD80EC35C', NULL, 34, NULL, '1', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-02 05:29:20', '2025-12-02 05:38:41'),
(92, 7865, 'REQ-69311E80CFCB4', NULL, 38, NULL, '1', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 0, NULL, NULL, 1, 0, NULL, NULL, '2025-12-03 23:39:35', '2025-12-03 23:39:35'),
(95, 7865, 'REQ-6931250A6343B', 58, NULL, NULL, '1', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-04 00:07:29', '2025-12-04 01:08:26'),
(96, 7865, 'REQ-6931343FC2130', 58, NULL, NULL, '2', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-04 01:12:17', '2025-12-04 01:13:22'),
(97, 8702, 'REQ-693135CB68C66', 58, NULL, NULL, '2', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-04 01:18:57', '2025-12-04 01:30:27'),
(98, 8702, 'REQ-693139648CB25', 58, NULL, NULL, '2', NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-04 01:34:15', '2025-12-04 01:34:44'),
(99, 8702, 'REQ-69314EDB4D4A3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-04 03:11:25', '2025-12-04 03:11:25'),
(100, 7865, 'REQ-69315A8914A8A', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-04 03:55:48', '2025-12-04 03:55:48'),
(101, 8702, 'REQ-69315AF94E319', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-04 03:57:50', '2025-12-04 06:37:01'),
(102, 8702, 'REQ-69315F8AB9897', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-04 04:17:12', '2025-12-04 06:18:05'),
(103, 7865, 'REQ-69317F69E2DA9', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-04 06:33:50', '2025-12-04 06:33:50'),
(104, 7865, 'REQ-69318381962EF', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-04 06:50:36', '2025-12-04 06:50:36'),
(117, 8702, 'REQ-69352FDBD2265', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Requisition', 'Rent', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-07 01:42:57', '2025-12-07 03:32:45'),
(118, 8702, 'REQ-69354A9ACFC4D', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Requisition', 'Rent', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-07 03:36:50', '2025-12-07 03:37:16'),
(119, 7865, 'REQ-69354B349AE76', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Requisition', 'Rent', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-07 03:39:19', '2025-12-07 04:42:50'),
(120, 7865, 'REQ-69355D6D0EA58', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Requisition', 'Rent', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-07 04:57:06', '2025-12-07 04:58:03'),
(121, 7865, 'REQ-69355EA75D230', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Requisition', 'Rent', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-07 05:02:19', '2025-12-07 05:02:55'),
(124, 8702, 'REQ-6937CD5447D48', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-09 01:19:12', '2025-12-09 01:19:12'),
(125, 8702, 'REQ-6937CD8E50691', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-09 01:21:10', '2025-12-09 01:21:10'),
(126, 7865, 'REQ-6937CE1E65E31', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-09 01:22:51', '2025-12-09 01:22:51'),
(127, 7865, 'REQ-6937CE5AE3217', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-09 01:23:17', '2025-12-09 01:23:17'),
(132, 8702, 'REQ-6937F408355E3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Requisition', 'Product', NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-09 04:04:39', '2025-12-09 04:05:18'),
(133, 7865, 'REQ-693A8369B7D7F', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New Purchase', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-11 02:48:52', '2025-12-11 02:48:52'),
(134, 7865, 'REQ-693A8B4735282', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New Purchase', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-11 03:16:05', '2025-12-11 03:16:05'),
(135, 7865, 'REQ-693A8CE4241BA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New Purchase', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-11 03:20:46', '2025-12-11 03:20:46'),
(137, 7865, 'REQ-693A8EBA078D4', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Rental', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-11 03:29:17', '2025-12-11 03:29:17'),
(138, 7865, 'REQ-693A95238693C', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Rental', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-11 03:56:00', '2025-12-11 04:25:39'),
(141, 7865, 'REQ-693AAB125C659', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Printing Job', NULL, NULL, NULL, 2, NULL, 0, 1, 0, NULL, NULL, '2025-12-11 05:29:43', '2025-12-24 05:43:44'),
(142, 7865, 'REQ-693AB669B220B', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Printing Job', NULL, NULL, NULL, 2, NULL, 0, 1, 0, NULL, NULL, '2025-12-11 06:18:20', '2025-12-11 06:20:37'),
(143, 7865, 'REQ-693AB74F432A7', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New Purchase', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-11 06:24:12', '2025-12-11 06:24:12'),
(144, 7865, 'REQ-693E533EBF364', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New Purchase', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-14 00:04:47', '2025-12-14 00:05:29'),
(148, 8702, 'REQ-693E603D6A7C2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New Purchase', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-14 00:59:25', '2025-12-14 00:59:57'),
(159, 7865, 'REQ-693E7D80835E0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 1, NULL, 0, 1, 0, NULL, NULL, '2025-12-14 03:04:11', '2025-12-14 03:41:56'),
(160, 7865, 'REQ-693E86DA05572', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New Purchase', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-14 03:44:10', '2025-12-14 03:44:10'),
(161, 7865, 'REQ-693E89D467443', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 1, NULL, 0, 1, 0, NULL, NULL, '2025-12-14 03:57:09', '2025-12-14 03:58:16'),
(164, 8702, 'REQ-693E9BA4A5847', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-14 05:22:12', '2025-12-14 05:22:12'),
(169, 8702, 'REQ-693FB53785BD6', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'need a device with at least 16GB of RAM', 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 01:36:20', '2025-12-15 02:01:41'),
(170, 8702, 'REQ-693FC1005F0DE', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 02:04:33', '2025-12-15 02:05:30'),
(171, 8702, 'REQ-693FCEB830739', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 03:03:18', '2025-12-15 03:23:27'),
(172, 7865, 'REQ-693FDC6D12544', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New Purchase', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 04:01:32', '2025-12-15 04:03:24'),
(174, 7865, 'REQ-693FE822C5B9C', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 04:51:33', '2025-12-15 05:14:28'),
(175, 7865, 'REQ-693FEF5B09099', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 05:22:17', '2025-12-15 05:22:52'),
(176, 7865, 'REQ-693FF06504476', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 05:26:58', '2025-12-15 05:27:34'),
(177, 7865, 'REQ-693FF1FD22649', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 05:33:28', '2025-12-15 05:33:53'),
(178, 7865, 'REQ-693FF2B337675', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 05:36:30', '2025-12-15 05:37:37'),
(179, 7865, 'REQ-693FF3DBB2779', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-15 05:43:18', '2025-12-15 05:43:18'),
(180, 7865, 'REQ-693FF5C67F614', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Rental', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 05:49:37', '2025-12-15 05:52:56'),
(181, 7865, 'REQ-693FF77DB0B00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 05:57:03', '2025-12-15 05:57:20'),
(182, 7865, 'REQ-693FF7D417A7E', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 06:11:30', '2025-12-15 06:12:00'),
(183, 7865, 'REQ-693FFDC02D114', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 06:23:41', '2025-12-15 06:23:56'),
(184, 7865, 'REQ-6940028E753EA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-15 06:44:24', '2025-12-15 06:44:36'),
(185, 7865, 'REQ-6942421227942', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'new employee', 'Hiring Requisition', NULL, NULL, NULL, 1, NULL, 0, 1, 0, NULL, NULL, '2025-12-16 23:40:35', '2025-12-17 00:11:19'),
(186, 7865, 'REQ-69424BDEEA4B3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New Purchase', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-17 00:21:28', '2025-12-17 00:21:48'),
(187, 7865, 'REQ-69424C219A681', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New Purchase', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-17 00:22:39', '2025-12-17 00:23:00'),
(188, 7865, 'REQ-69424C797468E', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New Purchase', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-17 00:24:06', '2025-12-17 00:24:22'),
(189, 7865, 'REQ-69424D674ADC5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New Purchase', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-17 00:28:05', '2025-12-17 00:29:20'),
(190, 7865, 'REQ-694250065CDC8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New Purchase', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-17 00:39:13', '2025-12-17 00:41:54'),
(191, 7865, 'REQ-694250BD0D17E', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Hiring Requisition', NULL, NULL, NULL, 3, NULL, 0, 1, 0, NULL, NULL, '2025-12-17 00:42:24', '2025-12-23 02:33:56'),
(192, 7865, 'REQ-694255D1324CF', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 1, 0, NULL, NULL, '2025-12-17 01:04:29', '2025-12-23 23:24:44'),
(196, 7865, 'REQ-69425FF9647DD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-17 01:47:25', '2025-12-17 01:47:25'),
(197, 7865, 'REQ-6942615010293', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-17 01:55:58', '2025-12-17 01:55:58'),
(198, 7865, 'REQ-694273A72A075', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-17 03:11:13', '2025-12-17 03:11:13'),
(214, 7865, 'REQ-6942A96EA57DD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-17 07:00:41', '2025-12-17 23:21:17'),
(215, 7865, 'REQ-69438F633B1CD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Printing Job', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-17 23:34:37', '2025-12-17 23:34:37'),
(216, 7865, 'REQ-6943960FD6039', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-17 23:50:30', '2025-12-17 23:51:09'),
(217, 7865, 'REQ-6943985DEC69F', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-18 00:01:04', '2025-12-18 00:02:06'),
(218, 7865, 'REQ-69439B3BCDA28', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 1, NULL, 1, 1, 0, NULL, NULL, '2025-12-18 00:14:27', '2025-12-18 00:16:38'),
(219, 7865, 'REQ-69439CCD9A528', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 2, NULL, 1, 1, 0, NULL, NULL, '2025-12-18 00:19:19', '2025-12-24 06:55:02'),
(220, 7865, 'REQ-6943C441F3374', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Printing Job', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-18 03:08:16', '2025-12-18 03:08:16'),
(221, 7865, 'REQ-6943D59196757', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 0, NULL, 0, 1, 0, NULL, NULL, '2025-12-18 04:24:49', '2025-12-18 04:24:49'),
(222, 7865, 'REQ-6943D680C1F25', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 1, 0, NULL, NULL, '2025-12-18 04:28:27', '2025-12-23 23:22:37'),
(223, 7865, 'REQ-6943DBAA8A6B2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 2, NULL, 0, 1, 0, NULL, NULL, '2025-12-18 04:48:24', '2025-12-22 00:35:31'),
(224, 7865, 'REQ-69493E79CCE6F', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Printing Job', NULL, NULL, NULL, 2, NULL, 1, 1, 0, NULL, NULL, '2025-12-22 06:50:53', '2025-12-24 05:41:23'),
(225, 7865, 'REQ-694A2F0C3DD86', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'adfasfas', 'Product', NULL, NULL, NULL, 0, NULL, 0, 2, 4, 'Finance Review', '1', '2025-12-22 23:56:44', '2025-12-23 01:31:20'),
(226, 7865, 'REQ-694A3C4C01ACD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Hiring Requisition', NULL, NULL, NULL, 2, NULL, 1, 5, 5, 'Approved', NULL, '2025-12-23 00:53:22', '2025-12-23 02:33:08'),
(232, 7865, 'REQ-694A54EF811C8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-23 02:43:04', '2025-12-23 03:17:06'),
(239, 7865, 'REQ-694A7B4418E0B', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 0, NULL, 0, 1, 4, 'HR Approval', '1,11', '2025-12-23 05:21:49', '2025-12-23 05:21:49'),
(240, 8702, 'REQ-694A7E922F9B0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 0, NULL, 0, 1, 4, 'HR Approval', '1,11', '2025-12-23 05:36:23', '2025-12-23 05:36:23'),
(241, 7865, 'REQ-694A8D39555C3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 0, NULL, 0, 1, 4, 'HR Approval', '1,11', '2025-12-23 06:38:30', '2025-12-23 06:38:30'),
(243, 7865, 'REQ-694A8F4456382', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Rental', NULL, NULL, NULL, 5, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-23 06:48:18', '2025-12-24 00:24:20'),
(245, 7865, 'REQ-694B8ABCDE7F9', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-24 00:40:39', '2025-12-24 00:41:36'),
(248, 7865, 'REQ-694B9407B4D63', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 4, 4, 'Approved', NULL, '2025-12-24 01:22:15', '2025-12-24 05:18:41'),
(249, 7865, 'REQ-694B94D7869B3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Rental', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-24 01:23:20', '2025-12-24 05:23:12'),
(252, 7865, 'REQ-694B9537AEF56', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Printing Job', NULL, NULL, NULL, 2, NULL, 1, 2, 2, 'Approved', NULL, '2025-12-24 01:31:00', '2025-12-24 05:37:40'),
(256, 7865, 'REQ-694B99F01A2E8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-24 01:45:05', '2025-12-24 05:46:54'),
(257, 7865, 'REQ-694B9A33B71B1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-24 01:46:31', '2025-12-24 05:59:46'),
(261, 7865, 'REQ-694B9A7E459D9', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Hiring Requisition', NULL, NULL, NULL, 2, NULL, 1, 5, 5, 'Approved', NULL, '2025-12-24 01:49:44', '2025-12-24 06:38:47'),
(262, 7865, 'REQ-694BD2138BF09', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Printing Job', NULL, NULL, NULL, 2, NULL, 1, 2, 2, 'Approved', NULL, '2025-12-24 05:44:39', '2025-12-24 05:46:06'),
(263, 7865, 'REQ-694BD7E355B81', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-24 06:09:21', '2025-12-24 06:10:06'),
(264, 7865, 'REQ-694BD89979643', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-24 06:12:21', '2025-12-24 06:12:48'),
(265, 7865, 'REQ-694BDA850E3B2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-24 06:20:31', '2025-12-24 06:21:08'),
(266, 7865, 'REQ-694BDE16B2B42', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-24 06:35:44', '2025-12-24 06:36:10'),
(267, 7865, 'REQ-694BDE57841F1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-24 06:36:56', '2025-12-24 06:37:30'),
(268, 7865, 'REQ-694BDF74F2994', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-24 06:41:32', '2025-12-24 06:50:35'),
(269, 7865, 'REQ-694BE12028D2A', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Printing Job', NULL, NULL, NULL, 2, NULL, 1, 2, 2, 'Approved', NULL, '2025-12-24 06:48:44', '2025-12-24 06:49:14'),
(270, 7865, 'REQ-694BE2BA3E55D', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-24 06:55:30', '2025-12-24 06:55:56'),
(271, 8702, 'REQ-6950FDD48CD7E', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 4, 4, 'Approved', NULL, '2025-12-28 03:52:37', '2025-12-28 04:30:00'),
(272, 7865, 'REQ-695229B02A4A0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Hiring Requisition', NULL, NULL, NULL, 1, NULL, 1, 5, 5, 'Approved', NULL, '2025-12-29 01:12:10', '2025-12-29 01:12:54'),
(273, 7865, 'REQ-695245975A01F', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 1, 4, 'HR Approval', '1,11', '2025-12-29 03:11:08', '2025-12-29 03:16:49'),
(274, 7865, 'REQ-69525E82869EF', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 4, 4, 'Approved', NULL, '2025-12-29 04:58:50', '2025-12-29 04:59:44'),
(275, 7865, 'REQ-695278258AB6B', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 4, 4, 'Approved', NULL, '2025-12-29 06:46:39', '2025-12-29 06:48:46'),
(276, 8702, 'REQ-69535C6992D4D', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 4, 4, 'Approved', NULL, '2025-12-29 23:00:43', '2025-12-29 23:01:57'),
(277, 8702, 'REQ-69536025D5562', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-29 23:16:51', '2025-12-29 23:20:43'),
(278, 8702, 'REQ-69536622B5969', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 4, 4, 'Approved', NULL, '2025-12-29 23:42:07', '2025-12-29 23:42:48'),
(279, 8702, 'REQ-695366CEA12A5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-29 23:45:03', '2025-12-29 23:45:39'),
(280, 7865, 'REQ-69536AB064A30', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 4, 4, 'Approved', NULL, '2025-12-30 00:01:33', '2025-12-30 00:02:16'),
(281, 7865, 'REQ-695370B645F0F', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-30 00:27:22', '2025-12-30 00:28:23'),
(282, 7865, 'REQ-695378E193BD7', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-30 01:02:07', '2025-12-30 01:03:10'),
(283, 8702, 'REQ-69537D0F2367A', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 4, 4, 'Approved', NULL, '2025-12-30 01:20:00', '2025-12-30 01:20:40'),
(284, 8702, 'REQ-69537E37B078C', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-30 01:25:00', '2025-12-30 01:25:37'),
(285, 8702, 'REQ-695380911DBE5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-30 01:34:56', '2025-12-30 01:35:19'),
(286, 7865, 'REQ-695380F1E3BB9', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 4, 4, 'Approved', NULL, '2025-12-30 01:36:25', '2025-12-30 01:37:05'),
(287, 8702, 'REQ-695381A301A41', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Rental', NULL, NULL, NULL, 2, NULL, 1, 0, 0, 'Approved', NULL, '2025-12-30 01:39:44', '2025-12-30 01:40:21'),
(288, 7865, 'REQ-69560CBB3B5E3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 4, 4, 'Approved', NULL, '2025-12-31 23:57:31', '2026-01-01 00:11:09'),
(289, 7865, 'REQ-69560F31A5711', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 4, 4, 'Approved', NULL, '2026-01-01 00:07:59', '2026-01-01 00:10:44'),
(290, 7865, 'REQ-69561510C4956', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 4, 4, 'Approved', NULL, '2026-01-01 00:33:02', '2026-01-01 00:37:11'),
(291, 7865, 'REQ-695616DDEC1DF', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 2, NULL, 1, 4, 4, 'Approved', NULL, '2026-01-01 00:40:49', '2026-01-01 00:41:28'),
(292, 8702, 'REQ-6956180DA6B58', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Product', NULL, NULL, NULL, 1, NULL, 1, 4, 4, 'Approved', NULL, '2026-01-01 00:45:58', '2026-01-01 05:31:42'),
(293, 7865, 'REQ-695659645E06E', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Printing Job', NULL, NULL, NULL, 0, NULL, 0, 1, 1, 'Admin Approval', '1', '2026-01-01 05:24:59', '2026-01-01 05:24:59'),
(294, 7865, 'REQ-69565A04CCF67', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Rental', NULL, NULL, NULL, 0, NULL, 0, 1, 1, 'Admin Approval', '1', '2026-01-01 05:27:37', '2026-01-01 05:27:37'),
(295, 7865, 'REQ-69565A39B6655', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Replacement', NULL, NULL, NULL, 0, NULL, 0, 1, 1, 'Admin Approval', '1', '2026-01-01 05:28:18', '2026-01-01 05:28:18'),
(296, 7865, 'REQ-69565A6B616AD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 0, NULL, 0, 1, 1, 'Admin Approval', '1', '2026-01-01 05:29:13', '2026-01-01 05:29:13'),
(297, 7865, 'REQ-69565A9279E4C', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Hiring Requisition', NULL, NULL, NULL, 0, NULL, 0, 1, 5, 'HR Approval', '1,11', '2026-01-01 05:29:43', '2026-01-01 05:29:43'),
(298, 7865, 'REQ-69565D9E64977', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Return', NULL, NULL, NULL, 2, NULL, 1, 1, 1, 'Approved', NULL, '2026-01-01 05:42:38', '2026-01-01 05:44:22');

-- --------------------------------------------------------

--
-- Table structure for table `requisition_docs`
--

CREATE TABLE `requisition_docs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `requisition_id` bigint(20) UNSIGNED NOT NULL,
  `file_path` varchar(191) NOT NULL,
  `original_name` varchar(191) DEFAULT NULL,
  `pages` int(11) DEFAULT NULL,
  `paper_size` enum('A4','A3','Letter') NOT NULL DEFAULT 'A4',
  `is_color` tinyint(1) NOT NULL DEFAULT 0,
  `is_double_sided` tinyint(1) NOT NULL DEFAULT 0,
  `total_price` decimal(16,2) DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `requisition_docs`
--

INSERT INTO `requisition_docs` (`id`, `requisition_id`, `file_path`, `original_name`, `pages`, `paper_size`, `is_color`, `is_double_sided`, `total_price`, `instructions`, `created_at`, `updated_at`) VALUES
(1, 141, 'printing-documents/1765452583_Personal Tasklist.docx', 'Personal Tasklist.docx', 3, 'A4', 0, 0, NULL, NULL, '2025-12-11 05:29:43', '2025-12-11 05:29:43'),
(2, 142, 'printing-documents/1765455500_Personal Tasklist.docx', 'Personal Tasklist.docx', 3, 'A4', 0, 0, NULL, NULL, '2025-12-11 06:18:20', '2025-12-11 06:18:20'),
(3, 215, 'printing-documents/1766036077_Personal Tasklist.docx', 'Personal Tasklist.docx', 20, 'A4', 0, 0, NULL, NULL, '2025-12-17 23:34:38', '2025-12-17 23:34:38'),
(4, 220, 'printing-documents/1766048896_Personal Tasklist.docx', 'Personal Tasklist.docx', 25, 'A4', 0, 0, 25.00, NULL, '2025-12-18 03:08:16', '2025-12-18 03:08:16'),
(5, 224, 'printing-documents/1766407853_Personal Tasklist.docx', 'Personal Tasklist.docx', 2, 'A4', 1, 1, 3.00, NULL, '2025-12-22 06:50:55', '2025-12-22 06:50:55'),
(6, 250, 'printing-documents/1766561286_Personal Tasklist.docx', 'Personal Tasklist.docx', 20, 'A4', 0, 0, 20.00, NULL, '2025-12-24 01:28:07', '2025-12-24 01:28:07'),
(7, 251, 'printing-documents/1766561321_Personal Tasklist.docx', 'Personal Tasklist.docx', 20, 'A4', 0, 0, 20.00, NULL, '2025-12-24 01:28:41', '2025-12-24 01:28:41'),
(8, 252, 'printing-documents/1766561460_Personal Tasklist.docx', 'Personal Tasklist.docx', 20, 'A4', 0, 0, 20.00, NULL, '2025-12-24 01:31:00', '2025-12-24 01:31:00'),
(9, 262, 'printing-documents/1766576679_Personal Tasklist.docx', 'Personal Tasklist.docx', 20, 'A4', 0, 0, 20.00, NULL, '2025-12-24 05:44:39', '2025-12-24 05:44:39'),
(10, 269, 'printing-documents/1766580524_Personal Tasklist.docx', 'Personal Tasklist.docx', 10, 'A4', 0, 0, 10.00, NULL, '2025-12-24 06:48:44', '2025-12-24 06:48:44'),
(11, 293, 'printing-documents/1767266699_Personal Tasklist.docx', 'Personal Tasklist.docx', 20, 'A4', 0, 1, 34.00, NULL, '2026-01-01 05:25:01', '2026-01-01 05:25:01');

-- --------------------------------------------------------

--
-- Table structure for table `requisition_hirings`
--

CREATE TABLE `requisition_hirings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `requisition_id` bigint(20) UNSIGNED NOT NULL,
  `job_title` varchar(191) NOT NULL,
  `salary_min` decimal(16,2) DEFAULT NULL,
  `salary_max` decimal(16,2) DEFAULT NULL,
  `employment_type` enum('full-time','contract','intern','freelance') NOT NULL DEFAULT 'full-time',
  `laptop_required` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `requisition_hirings`
--

INSERT INTO `requisition_hirings` (`id`, `requisition_id`, `job_title`, `salary_min`, `salary_max`, `employment_type`, `laptop_required`, `created_at`, `updated_at`) VALUES
(1, 185, 'Developer', 20000.00, 35000.00, 'full-time', 1, '2025-12-16 23:40:35', '2025-12-16 23:40:35'),
(2, 191, 'Developer', 25000.00, 35000.00, 'full-time', 0, '2025-12-17 00:42:24', '2025-12-17 00:42:24'),
(3, 226, 'Developer', 35000.00, 45000.00, 'full-time', 1, '2025-12-23 00:53:22', '2025-12-23 00:53:22'),
(4, 258, 'Developer', 30000.00, 40000.00, 'full-time', 1, '2025-12-24 01:47:35', '2025-12-24 01:47:35'),
(5, 259, 'Developer', 30000.00, 40000.00, 'full-time', 1, '2025-12-24 01:48:09', '2025-12-24 01:48:09'),
(6, 260, 'Developer', 30000.00, 40000.00, 'full-time', 1, '2025-12-24 01:49:09', '2025-12-24 01:49:09'),
(7, 261, 'Developer', 30000.00, 40000.00, 'full-time', 1, '2025-12-24 01:49:45', '2025-12-24 01:49:45'),
(8, 272, 'Developer', 50000.00, 55000.00, 'contract', 1, '2025-12-29 01:12:10', '2025-12-29 01:12:10'),
(9, 297, 'Developer', 40000.00, 45000.00, 'full-time', 1, '2026-01-01 05:29:43', '2026-01-01 05:29:43');

-- --------------------------------------------------------

--
-- Table structure for table `requisition_items`
--

CREATE TABLE `requisition_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `requisition_id` bigint(20) UNSIGNED NOT NULL,
  `item_category_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `requisition_items`
--

INSERT INTO `requisition_items` (`id`, `requisition_id`, `item_category_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 99, 56, 1, '2025-12-04 03:11:25', '2025-12-04 03:11:25'),
(2, 99, 58, 1, '2025-12-04 03:11:25', '2025-12-04 03:11:25'),
(3, 100, 58, 1, '2025-12-04 03:55:48', '2025-12-04 03:55:48'),
(4, 100, 21, 1, '2025-12-04 03:55:48', '2025-12-04 03:55:48'),
(5, 101, 58, 1, '2025-12-04 03:57:50', '2025-12-04 03:57:50'),
(6, 101, 21, 2, '2025-12-04 03:57:50', '2025-12-04 03:57:50'),
(7, 101, 56, 5, '2025-12-04 03:57:50', '2025-12-04 03:57:50'),
(8, 102, 58, 1, '2025-12-04 04:17:12', '2025-12-04 04:17:12'),
(9, 102, 15, 1, '2025-12-04 04:17:12', '2025-12-04 04:17:12'),
(10, 103, 16, 1, '2025-12-04 06:33:50', '2025-12-04 06:33:50'),
(11, 103, 14, 1, '2025-12-04 06:33:50', '2025-12-04 06:33:50'),
(12, 104, 58, 2, '2025-12-04 06:50:36', '2025-12-04 06:50:36'),
(13, 104, 21, 2, '2025-12-04 06:50:36', '2025-12-04 06:50:36'),
(14, 105, 58, 1, '2025-12-07 00:12:53', '2025-12-07 00:12:53'),
(15, 132, 58, 2, '2025-12-09 04:04:39', '2025-12-09 04:04:39'),
(16, 132, 21, 2, '2025-12-09 04:04:39', '2025-12-09 04:04:39'),
(17, 135, 58, 1, '2025-12-11 03:20:46', '2025-12-11 03:20:46'),
(18, 143, 58, 2, '2025-12-11 06:24:12', '2025-12-11 06:24:12'),
(19, 143, 21, 1, '2025-12-11 06:24:12', '2025-12-11 06:24:12'),
(20, 144, 58, 2, '2025-12-14 00:04:47', '2025-12-14 00:04:47'),
(21, 148, 58, 2, '2025-12-14 00:59:25', '2025-12-14 00:59:25'),
(22, 160, 58, 1, '2025-12-14 03:44:11', '2025-12-14 03:44:11'),
(23, 172, 58, 10, '2025-12-15 04:01:32', '2025-12-15 04:01:32'),
(24, 186, 58, 1, '2025-12-17 00:21:28', '2025-12-17 00:21:28'),
(25, 187, 58, 1, '2025-12-17 00:22:39', '2025-12-17 00:22:39'),
(26, 188, 58, 1, '2025-12-17 00:24:06', '2025-12-17 00:24:06'),
(27, 189, 58, 1, '2025-12-17 00:28:05', '2025-12-17 00:28:05'),
(28, 190, 58, 1, '2025-12-17 00:39:13', '2025-12-17 00:39:13'),
(29, 192, 58, 1, '2025-12-17 01:04:29', '2025-12-17 01:04:29'),
(30, 198, 58, 1, '2025-12-17 03:11:13', '2025-12-17 03:11:13'),
(31, 221, 10, 1, '2025-12-18 04:24:49', '2025-12-18 04:24:49'),
(32, 222, 58, 1, '2025-12-18 04:28:27', '2025-12-18 04:28:27'),
(33, 225, 58, 1, '2025-12-22 23:56:44', '2025-12-22 23:56:44'),
(34, 233, 58, 1, '2025-12-23 05:09:13', '2025-12-23 05:09:13'),
(35, 234, 58, 1, '2025-12-23 05:09:54', '2025-12-23 05:09:54'),
(36, 235, 58, 1, '2025-12-23 05:12:35', '2025-12-23 05:12:35'),
(37, 236, 58, 1, '2025-12-23 05:15:18', '2025-12-23 05:15:18'),
(38, 237, 58, 1, '2025-12-23 05:17:13', '2025-12-23 05:17:13'),
(39, 238, 58, 1, '2025-12-23 05:18:13', '2025-12-23 05:18:13'),
(40, 239, 58, 1, '2025-12-23 05:21:49', '2025-12-23 05:21:49'),
(49, 240, 15, 1, '2025-12-23 06:37:52', '2025-12-23 06:37:52'),
(52, 241, 14, 1, '2025-12-23 06:39:52', '2025-12-23 06:39:52'),
(53, 241, 21, 1, '2025-12-23 06:39:52', '2025-12-23 06:39:52'),
(54, 246, 58, 1, '2025-12-24 01:19:56', '2025-12-24 01:19:56'),
(55, 247, 58, 1, '2025-12-24 01:20:38', '2025-12-24 01:20:38'),
(56, 248, 58, 1, '2025-12-24 01:22:16', '2025-12-24 01:22:16'),
(57, 271, 58, 1, '2025-12-28 03:52:37', '2025-12-28 03:52:37'),
(59, 273, 7, 3, '2025-12-29 03:15:27', '2025-12-29 03:15:27'),
(60, 274, 62, 1, '2025-12-29 04:58:50', '2025-12-29 04:58:50'),
(61, 275, 58, 1, '2025-12-29 06:46:39', '2025-12-29 06:46:39'),
(62, 276, 62, 1, '2025-12-29 23:00:43', '2025-12-29 23:00:43'),
(63, 278, 62, 1, '2025-12-29 23:42:07', '2025-12-29 23:42:07'),
(64, 280, 62, 1, '2025-12-30 00:01:33', '2025-12-30 00:01:33'),
(65, 283, 62, 1, '2025-12-30 01:20:00', '2025-12-30 01:20:00'),
(66, 286, 62, 1, '2025-12-30 01:36:25', '2025-12-30 01:36:25'),
(67, 288, 64, 1, '2025-12-31 23:57:31', '2025-12-31 23:57:31'),
(68, 289, 64, 1, '2026-01-01 00:07:59', '2026-01-01 00:07:59'),
(69, 290, 64, 1, '2026-01-01 00:33:02', '2026-01-01 00:33:02'),
(70, 291, 64, 1, '2026-01-01 00:40:49', '2026-01-01 00:40:49'),
(71, 292, 64, 1, '2026-01-01 00:45:58', '2026-01-01 00:45:58');

-- --------------------------------------------------------

--
-- Table structure for table `requisition_rents`
--

CREATE TABLE `requisition_rents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `requisition_id` bigint(20) UNSIGNED NOT NULL,
  `item_category_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) DEFAULT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `inventory_items_id` bigint(20) UNSIGNED DEFAULT NULL,
  `issued_at` timestamp NULL DEFAULT NULL,
  `returned_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `requisition_rents`
--

INSERT INTO `requisition_rents` (`id`, `requisition_id`, `item_category_id`, `quantity`, `from_date`, `to_date`, `status`, `inventory_items_id`, `issued_at`, `returned_at`, `created_at`, `updated_at`) VALUES
(4, 117, 58, 1, '2025-12-07', '2025-12-08', 0, NULL, NULL, NULL, '2025-12-07 01:42:57', '2025-12-07 01:42:57'),
(5, 117, 56, 2, '2025-12-07', '2025-12-08', 0, NULL, NULL, NULL, '2025-12-07 01:42:57', '2025-12-07 01:42:57'),
(6, 118, 58, 1, '2025-12-07', '2025-12-08', 3, NULL, NULL, '2025-12-07 04:24:26', '2025-12-07 03:36:50', '2025-12-07 04:24:26'),
(7, 119, 58, 1, '2025-12-07', '2025-12-08', 3, NULL, NULL, '2025-12-07 04:46:40', '2025-12-07 03:39:19', '2025-12-07 04:46:40'),
(8, 120, 58, 2, '2025-12-07', '2025-12-08', 3, NULL, NULL, '2025-12-07 04:59:33', '2025-12-07 04:57:06', '2025-12-07 04:59:33'),
(9, 121, 58, 2, '2025-12-07', '2025-12-08', 3, NULL, NULL, '2025-12-07 05:03:17', '2025-12-07 05:02:19', '2025-12-07 05:03:17'),
(10, 136, 58, 1, '2025-12-11', '2025-12-12', 0, NULL, NULL, NULL, '2025-12-11 03:28:05', '2025-12-11 03:28:05'),
(11, 137, 58, 1, '2025-12-11', '2025-12-12', 0, NULL, NULL, NULL, '2025-12-11 03:29:17', '2025-12-11 03:29:17'),
(12, 138, 58, 1, '2025-12-11', '2025-12-12', 3, NULL, NULL, '2025-12-11 04:27:40', '2025-12-11 03:56:00', '2025-12-11 04:27:40'),
(13, 180, 58, 1, '2025-12-15', '2025-12-16', 0, NULL, NULL, NULL, '2025-12-15 05:49:37', '2025-12-15 05:49:37'),
(14, 242, 58, 1, '2025-12-23', '2025-12-24', 0, NULL, NULL, NULL, '2025-12-23 06:47:19', '2025-12-23 06:47:19'),
(15, 243, 58, 1, '2025-12-23', '2025-12-24', 5, NULL, NULL, '2025-12-24 00:24:20', '2025-12-23 06:48:18', '2025-12-24 00:24:20'),
(16, 244, 58, 1, '2025-12-24', '2025-12-25', 5, NULL, NULL, '2025-12-24 00:18:46', '2025-12-23 23:21:14', '2025-12-24 00:18:46'),
(17, 249, 58, 1, '2025-12-24', '2025-12-25', 0, NULL, NULL, NULL, '2025-12-24 01:23:20', '2025-12-24 01:23:20'),
(18, 287, 62, 1, '2025-12-30', '2025-12-31', 0, NULL, NULL, NULL, '2025-12-30 01:39:44', '2025-12-30 01:39:44'),
(19, 294, 64, 1, '2026-01-01', '2026-01-02', 0, NULL, NULL, NULL, '2026-01-01 05:27:37', '2026-01-01 05:27:37');

-- --------------------------------------------------------

--
-- Table structure for table `requisition_replacements`
--

CREATE TABLE `requisition_replacements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `requisition_id` bigint(20) UNSIGNED NOT NULL,
  `equipment_approved_id` bigint(20) UNSIGNED NOT NULL,
  `item_category_id` int(11) DEFAULT NULL,
  `inventory_items_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `condition` enum('excellent','good','average','damaged') NOT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'pending',
  `new_equipment_issued_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `requisition_replacements`
--

INSERT INTO `requisition_replacements` (`id`, `requisition_id`, `equipment_approved_id`, `item_category_id`, `inventory_items_id`, `quantity`, `condition`, `status`, `new_equipment_issued_id`, `created_at`, `updated_at`) VALUES
(2, 169, 136, 58, NULL, 1, 'average', 'pending', NULL, '2025-12-15 01:36:20', '2025-12-15 01:36:20'),
(3, 170, 137, 58, NULL, 1, 'excellent', 'pending', NULL, '2025-12-15 02:04:33', '2025-12-15 02:04:33'),
(4, 171, 136, 58, NULL, 1, 'excellent', 'pending', NULL, '2025-12-15 03:03:18', '2025-12-15 03:03:18'),
(5, 173, 142, 58, NULL, 1, 'good', 'pending', NULL, '2025-12-15 04:04:41', '2025-12-15 04:04:41'),
(6, 173, 143, 58, NULL, 1, 'average', 'pending', NULL, '2025-12-15 04:04:41', '2025-12-15 04:04:41'),
(7, 174, 148, 58, NULL, 1, 'good', 'pending', NULL, '2025-12-15 04:51:33', '2025-12-15 04:51:33'),
(8, 175, 151, 58, NULL, 1, 'excellent', 'pending', NULL, '2025-12-15 05:22:17', '2025-12-15 05:22:17'),
(9, 176, 151, 58, NULL, 1, 'good', 'pending', NULL, '2025-12-15 05:26:58', '2025-12-15 05:26:58'),
(10, 177, 151, 58, NULL, 1, 'excellent', 'pending', NULL, '2025-12-15 05:33:28', '2025-12-15 05:33:28'),
(11, 178, 151, 58, NULL, 1, 'excellent', 'pending', NULL, '2025-12-15 05:36:30', '2025-12-15 05:36:30'),
(12, 179, 151, 58, NULL, 1, 'excellent', 'pending', NULL, '2025-12-15 05:43:18', '2025-12-15 05:43:18'),
(13, 181, 151, 58, NULL, 1, 'excellent', 'pending', NULL, '2025-12-15 05:57:03', '2025-12-15 05:57:03'),
(14, 182, 151, 58, NULL, 1, 'excellent', 'pending', NULL, '2025-12-15 06:11:30', '2025-12-15 06:11:30'),
(15, 183, 151, 58, NULL, 1, 'excellent', 'pending', NULL, '2025-12-15 06:23:41', '2025-12-15 06:23:41'),
(16, 184, 148, 58, NULL, 1, 'excellent', 'pending', NULL, '2025-12-15 06:44:24', '2025-12-15 06:44:24'),
(17, 193, 172, 58, NULL, 1, 'average', 'pending', NULL, '2025-12-17 01:28:53', '2025-12-17 01:28:53'),
(18, 194, 172, 58, NULL, 1, 'damaged', 'pending', NULL, '2025-12-17 01:30:42', '2025-12-17 01:30:42'),
(19, 195, 172, 58, NULL, 1, 'average', 'pending', NULL, '2025-12-17 01:34:44', '2025-12-17 01:34:44'),
(20, 196, 172, 58, NULL, 1, 'average', 'pending', NULL, '2025-12-17 01:47:25', '2025-12-17 01:47:25'),
(21, 197, 172, 58, NULL, 1, 'damaged', 'pending', NULL, '2025-12-17 01:55:59', '2025-12-17 01:55:59'),
(27, 213, 172, 58, NULL, 1, 'good', 'pending', NULL, '2025-12-17 06:59:38', '2025-12-17 06:59:38'),
(28, 214, 172, 58, 616, 1, 'damaged', 'pending', NULL, '2025-12-17 07:00:41', '2025-12-17 07:00:41'),
(29, 216, 174, 58, 617, 1, 'damaged', 'pending', NULL, '2025-12-17 23:50:30', '2025-12-17 23:50:30'),
(30, 217, 163, 58, 614, 1, 'good', 'pending', NULL, '2025-12-18 00:01:04', '2025-12-18 00:01:04'),
(31, 218, 163, 58, 614, 1, 'good', 'pending', NULL, '2025-12-18 00:14:28', '2025-12-18 00:14:28'),
(32, 219, 177, 58, 618, 1, 'good', 'pending', NULL, '2025-12-18 00:19:19', '2025-12-18 00:19:19'),
(33, 223, 178, 58, 614, 1, 'excellent', 'pending', NULL, '2025-12-18 04:48:24', '2025-12-18 04:48:24'),
(34, 253, 183, 58, 644, 1, 'good', 'pending', NULL, '2025-12-24 01:33:05', '2025-12-24 01:33:05'),
(35, 253, 156, 58, 607, 1, 'average', 'pending', NULL, '2025-12-24 01:33:05', '2025-12-24 01:33:05'),
(36, 255, 183, 58, 644, 1, 'average', 'pending', NULL, '2025-12-24 01:43:33', '2025-12-24 01:43:33'),
(37, 255, 156, 58, 607, 1, 'good', 'pending', NULL, '2025-12-24 01:43:33', '2025-12-24 01:43:33'),
(40, 257, 183, 58, 644, 1, 'good', 'pending', NULL, '2025-12-24 03:04:58', '2025-12-24 03:04:58'),
(41, 257, 164, 58, 599, 1, 'damaged', 'pending', NULL, '2025-12-24 03:04:58', '2025-12-24 03:04:58'),
(42, 263, 194, 58, 646, 1, 'good', 'pending', NULL, '2025-12-24 06:09:21', '2025-12-24 06:09:21'),
(43, 264, 195, 58, 644, 1, 'excellent', 'pending', NULL, '2025-12-24 06:12:21', '2025-12-24 06:12:21'),
(44, 265, 196, 58, 645, 1, 'excellent', 'pending', NULL, '2025-12-24 06:20:31', '2025-12-24 06:20:31'),
(45, 266, 197, 58, 644, 1, 'excellent', 'pending', NULL, '2025-12-24 06:35:44', '2025-12-24 06:35:44'),
(46, 267, 198, 58, 645, 1, 'excellent', 'pending', NULL, '2025-12-24 06:36:56', '2025-12-24 06:36:56'),
(47, 270, 200, 58, 644, 1, 'good', 'pending', NULL, '2025-12-24 06:55:30', '2025-12-24 06:55:30'),
(48, 281, 210, 62, 719, 1, 'damaged', 'pending', NULL, '2025-12-30 00:27:22', '2025-12-30 00:27:22'),
(49, 284, 212, 62, 711, 1, 'good', 'pending', NULL, '2025-12-30 01:25:00', '2025-12-30 01:25:00'),
(50, 295, 216, 64, 722, 1, 'good', 'pending', NULL, '2026-01-01 05:28:18', '2026-01-01 05:28:18');

-- --------------------------------------------------------

--
-- Table structure for table `requisition_returns`
--

CREATE TABLE `requisition_returns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `requisition_id` bigint(20) UNSIGNED NOT NULL,
  `equipment_approved_id` bigint(20) UNSIGNED NOT NULL,
  `return_quantity` int(11) NOT NULL,
  `condition` enum('excellent','good','average','damaged') NOT NULL DEFAULT 'good',
  `remarks` text DEFAULT NULL,
  `photo_path` varchar(191) DEFAULT NULL,
  `returned_by` bigint(20) UNSIGNED DEFAULT NULL,
  `returned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `requisition_returns`
--

INSERT INTO `requisition_returns` (`id`, `requisition_id`, `equipment_approved_id`, `return_quantity`, `condition`, `remarks`, `photo_path`, `returned_by`, `returned_at`, `created_at`, `updated_at`) VALUES
(11, 159, 134, 1, 'average', NULL, NULL, 7865, '2025-12-14 03:04:11', '2025-12-14 03:04:11', '2025-12-14 03:04:11'),
(12, 161, 135, 1, 'excellent', NULL, NULL, 7865, '2025-12-14 03:57:09', '2025-12-14 03:57:09', '2025-12-14 03:57:09'),
(13, 232, 180, 1, 'excellent', NULL, NULL, 7865, '2025-12-23 02:43:04', '2025-12-23 02:43:04', '2025-12-23 02:43:04'),
(14, 245, 155, 1, 'excellent', NULL, NULL, 7865, '2025-12-24 00:40:39', '2025-12-24 00:40:39', '2025-12-24 00:40:39'),
(15, 245, 184, 1, 'excellent', NULL, NULL, 7865, '2025-12-24 00:40:39', '2025-12-24 00:40:39', '2025-12-24 00:40:39'),
(16, 254, 179, 1, 'excellent', NULL, NULL, 7865, '2025-12-24 01:41:09', '2025-12-24 01:41:09', '2025-12-24 01:41:09'),
(17, 256, 156, 1, 'excellent', NULL, NULL, 7865, '2025-12-24 01:45:05', '2025-12-24 01:45:05', '2025-12-24 01:45:05'),
(18, 268, 199, 1, 'excellent', NULL, NULL, 7865, '2025-12-24 06:41:32', '2025-12-24 06:41:32', '2025-12-24 06:41:32'),
(19, 277, 208, 1, 'good', NULL, NULL, 7865, '2025-12-29 23:16:51', '2025-12-29 23:16:51', '2025-12-29 23:16:51'),
(20, 279, 209, 1, 'average', NULL, NULL, 7865, '2025-12-29 23:45:03', '2025-12-29 23:45:03', '2025-12-29 23:45:03'),
(21, 282, 211, 1, 'excellent', NULL, NULL, 7865, '2025-12-30 01:02:07', '2025-12-30 01:02:07', '2025-12-30 01:02:07'),
(22, 285, 213, 1, 'average', NULL, NULL, 7865, '2025-12-30 01:34:56', '2025-12-30 01:34:56', '2025-12-30 01:34:56'),
(23, 296, 214, 1, 'damaged', NULL, NULL, 7865, '2026-01-01 05:29:13', '2026-01-01 05:29:13', '2026-01-01 05:29:13'),
(24, 298, 216, 1, 'damaged', NULL, NULL, 7865, '2026-01-01 05:42:38', '2026-01-01 05:42:38', '2026-01-01 05:42:38');

-- --------------------------------------------------------

--
-- Table structure for table `right`
--

CREATE TABLE `right` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  `module` varchar(256) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `right`
--

INSERT INTO `right` (`id`, `name`, `module`, `created_at`, `updated_at`) VALUES
(1, 'role.view', 'role', '2023-05-09 22:11:19', '2023-05-09 22:17:58'),
(2, 'role.create', 'role', '2023-05-09 22:11:44', '2023-05-09 22:17:58'),
(3, 'role.edit', 'role', '2023-05-09 22:11:44', '2023-05-09 22:17:58'),
(4, 'role.delete', 'role', '2023-05-09 22:11:44', '2023-05-09 22:17:58'),
(5, 'user.view', 'user', '2023-05-09 22:12:49', '2023-05-09 22:18:12'),
(6, 'user.create', 'user', '2023-05-09 22:12:49', '2023-05-09 22:18:12'),
(7, 'user.edit', 'user', '2023-05-09 22:12:49', '2023-05-09 22:18:12'),
(8, 'user.delete', 'user', '2023-05-09 22:12:49', '2023-05-09 22:18:12'),
(9, 'dashboard.view', 'dashboard', '2023-05-09 22:13:06', '2023-05-09 22:18:25'),
(10, 'dashboard.create', 'dashboard', '2023-05-09 22:13:06', '2023-05-09 22:18:25'),
(11, 'dashboard.edit', 'dashboard', '2023-05-09 22:13:06', '2023-05-09 22:18:25'),
(23, 'right.view', 'right', '2023-05-16 06:21:07', '2023-05-16 06:21:07'),
(24, 'right.create', 'right', '2023-05-16 06:21:20', '2023-05-16 06:21:20'),
(25, 'right.edit', 'right', '2023-05-16 06:21:28', '2023-05-16 06:21:28'),
(26, 'right.delete', 'right', '2023-05-16 06:21:36', '2023-05-16 06:21:36'),
(35, 'setting.view', 'setting', '2023-05-21 23:31:21', '2023-05-21 23:31:21'),
(37, 'setting.edit', 'setting', '2023-05-21 23:32:15', '2023-05-21 23:32:15'),
(38, 'setting.general', 'setting', '2023-05-21 23:32:50', '2023-05-21 23:32:50'),
(39, 'setting.static-content', 'setting', '2023-05-21 23:51:51', '2023-05-21 23:51:51'),
(76, 'setting.legal-content', 'setting', '2023-07-03 01:10:19', '2023-07-03 01:10:19'),
(145, 'requisition.view', 'requisition', '2025-05-28 00:48:03', '2025-05-28 00:48:13'),
(146, 'requisition.create', 'requisition', '2025-05-28 00:48:33', '2025-05-28 00:48:33'),
(147, 'requisition.edit', 'requisition', '2025-05-28 00:48:41', '2025-05-28 00:48:41'),
(148, 'Item-categories.view', 'Item-categories', '2025-05-28 04:23:26', '2025-05-28 04:23:26'),
(149, 'Item-categories.create', 'Item-categories', '2025-05-28 04:23:48', '2025-05-28 04:23:48'),
(150, 'Item-categories.edit', 'Item-categories', '2025-05-28 04:23:57', '2025-05-28 04:23:57'),
(151, 'Item.view', 'Item', '2025-05-28 04:24:10', '2025-05-28 04:24:10'),
(152, 'Item.create', 'Item', '2025-05-28 04:24:23', '2025-05-28 04:24:23'),
(153, 'Item.edit', 'Item', '2025-05-28 04:24:44', '2025-05-28 04:24:44'),
(154, 'Item-stocks.view', 'Item-stocks', '2025-05-28 04:25:14', '2025-05-28 04:25:14'),
(155, 'Item-stocks.create', 'Item-stocks', '2025-05-28 04:25:20', '2025-05-28 04:25:20'),
(156, 'Item-stocks.edit', 'Item-stocks', '2025-05-28 04:27:53', '2025-05-28 04:27:53'),
(157, 'Item-issued.view', 'Item-issued', '2025-05-28 04:28:53', '2025-05-28 04:28:53'),
(158, 'Item-issued.create', 'Item-issued', '2025-05-28 04:29:06', '2025-05-28 04:29:06'),
(159, 'Item-issued.edit', 'Item-issued', '2025-05-28 04:31:44', '2025-05-28 04:31:44'),
(160, 'Item-maintenance.view', 'Item-maintenance', '2025-05-28 04:32:06', '2025-05-28 04:32:06'),
(161, 'Item-maintenance.create', 'Item-maintenance', '2025-05-28 04:32:20', '2025-05-28 04:32:20'),
(162, 'Item-maintenance.edit', 'Item-maintenance', '2025-05-28 04:32:30', '2025-05-28 04:32:30'),
(163, 'maintenance.view', 'maintenance', '2025-05-28 04:35:02', '2025-05-28 04:35:02'),
(164, 'maintenance.create', 'maintenance', '2025-05-28 04:35:08', '2025-05-28 04:35:08'),
(165, 'maintenance.edit', 'maintenance', '2025-05-28 04:35:15', '2025-05-28 04:35:15'),
(166, 'equipments store.view', 'equipments store', '2025-05-28 04:38:58', '2025-05-28 04:38:58'),
(167, 'assets management.view', 'assets management', '2025-05-28 04:41:09', '2025-05-28 04:41:09'),
(168, 'Item.delete', 'Item', '2025-12-14 07:11:49', '2025-12-14 07:11:49'),
(169, 'Asset.view', 'Asset', '2025-12-15 04:00:32', '2025-12-15 04:00:32'),
(170, 'Asset.create', 'Asset', '2025-12-15 04:00:42', '2025-12-15 04:00:42'),
(171, 'Asset.edit', 'Asset', '2025-12-15 04:00:49', '2025-12-15 04:00:49'),
(172, 'Asset.delete', 'Asset', '2025-12-15 04:00:58', '2025-12-15 04:00:58'),
(173, 'requisition.approve', 'requisition', '2025-12-15 05:19:23', '2025-12-15 05:19:23'),
(174, 'requisition.delete', 'requisition', '2025-12-15 05:19:33', '2025-12-15 05:19:33'),
(175, 'issue.view', 'issue', '2025-12-18 00:57:34', '2025-12-18 00:57:34'),
(176, 'issue.create', 'issue', '2025-12-18 00:57:58', '2025-12-18 00:57:58'),
(177, 'issue.edit', 'issue', '2025-12-18 00:58:11', '2025-12-18 00:58:11'),
(178, 'issue.delete', 'issue', '2025-12-18 00:58:21', '2025-12-18 00:58:21'),
(179, 'printing.view', 'printing', '2025-12-18 03:16:01', '2025-12-18 03:16:01'),
(180, 'printing.create', 'printing', '2025-12-18 03:16:13', '2025-12-18 03:16:13'),
(181, 'printing.edit', 'printing', '2025-12-18 03:16:23', '2025-12-18 03:16:23'),
(182, 'printing.delete', 'printing', '2025-12-18 03:16:32', '2025-12-18 03:16:32'),
(183, 'workflow.view', 'workflow', '2025-12-22 01:07:44', '2025-12-22 01:07:44'),
(184, 'workflow.create', 'workflow', '2025-12-22 01:07:56', '2025-12-22 01:07:56'),
(185, 'workflow.edit', 'workflow', '2025-12-22 01:08:08', '2025-12-22 01:08:08'),
(186, 'workflow.delete', 'workflow', '2025-12-22 01:08:18', '2025-12-22 01:08:18'),
(187, 'company.view', 'company', '2025-12-23 05:05:48', '2025-12-23 05:05:48'),
(188, 'company.create', 'company', '2025-12-23 05:05:57', '2025-12-23 05:05:57'),
(189, 'company.edit', 'company', '2025-12-23 05:06:06', '2025-12-23 05:06:06'),
(190, 'company.delete', 'company', '2025-12-23 05:06:12', '2025-12-23 05:06:12');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '2023-05-07 11:16:21', '2023-05-07 11:16:21'),
(2, 'User', '2023-05-07 11:16:21', '2023-05-07 11:16:21'),
(9, 'Store Manager', '2025-05-28 04:21:14', '2025-05-28 04:21:14'),
(11, 'HR-1', '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(12, 'HR-2', '2025-12-22 22:43:33', '2025-12-22 22:43:33');

-- --------------------------------------------------------

--
-- Table structure for table `role_right`
--

CREATE TABLE `role_right` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `right_id` int(11) NOT NULL,
  `permission` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_right`
--

INSERT INTO `role_right` (`id`, `role_id`, `right_id`, `permission`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2023-05-09 23:55:04', '2023-05-16 04:15:06'),
(2, 1, 2, 1, '2023-05-09 23:55:04', '2023-05-16 04:15:06'),
(3, 1, 3, 1, '2023-05-09 23:55:04', '2023-05-16 04:15:06'),
(4, 1, 4, 1, '2023-05-09 23:55:04', '2023-05-16 04:15:06'),
(5, 1, 5, 1, '2023-05-09 23:55:04', '2023-05-16 04:15:06'),
(6, 1, 6, 1, '2023-05-09 23:55:04', '2023-05-16 04:15:06'),
(7, 1, 7, 1, '2023-05-09 23:55:04', '2023-05-16 04:15:06'),
(8, 1, 8, 1, '2023-05-09 23:55:04', '2023-05-16 04:15:06'),
(9, 1, 9, 1, '2023-05-09 23:55:04', '2023-05-16 04:15:06'),
(10, 1, 10, 1, '2023-05-09 23:55:04', '2023-05-16 04:15:06'),
(11, 1, 11, 1, '2023-05-09 23:55:04', '2023-05-16 04:15:06'),
(12, 1, 12, 1, '2023-05-09 23:55:04', '2023-05-16 04:15:06'),
(81, 1, 23, 1, '2023-05-16 22:28:46', '2023-05-16 22:28:46'),
(82, 1, 24, 1, '2023-05-16 22:28:46', '2023-05-16 22:28:46'),
(83, 1, 25, 1, '2023-05-16 22:28:46', '2023-05-16 22:28:46'),
(84, 1, 26, 1, '2023-05-16 22:28:46', '2023-05-16 22:28:46'),
(93, 1, 35, 1, '2023-05-21 23:33:20', '2023-05-21 23:33:20'),
(94, 1, 37, 1, '2023-05-21 23:33:20', '2023-05-21 23:33:20'),
(95, 1, 38, 1, '2023-05-21 23:33:20', '2023-05-21 23:33:20'),
(96, 1, 39, 1, '2023-05-21 23:55:53', '2024-02-05 04:45:24'),
(133, 1, 76, 1, '2023-07-03 01:10:38', '2024-01-11 23:02:42'),
(316, 1, 79, 1, '2023-08-11 07:32:54', '2023-08-11 07:32:54'),
(317, 1, 80, 1, '2023-08-11 07:32:54', '2023-08-11 07:32:54'),
(318, 1, 81, 1, '2023-08-11 07:32:54', '2023-08-11 07:32:54'),
(319, 1, 82, 1, '2023-08-11 07:32:54', '2023-08-11 07:32:54'),
(326, 1, 89, 1, '2024-01-03 07:34:39', '2024-01-03 07:34:39'),
(327, 1, 90, 1, '2024-01-05 06:07:14', '2024-01-05 06:07:14'),
(328, 2, 1, 0, '2024-01-11 04:02:17', '2025-05-28 00:46:57'),
(329, 2, 2, 0, '2024-01-11 04:02:17', '2025-05-28 00:46:57'),
(330, 2, 3, 0, '2024-01-11 04:02:17', '2025-05-28 00:46:57'),
(331, 2, 4, 0, '2024-01-11 04:02:17', '2025-05-28 00:46:57'),
(332, 2, 5, 0, '2024-01-11 04:02:17', '2024-01-11 04:02:17'),
(333, 2, 6, 0, '2024-01-11 04:02:17', '2024-01-11 04:02:17'),
(334, 2, 7, 0, '2024-01-11 04:02:17', '2024-01-11 04:02:17'),
(335, 2, 8, 0, '2024-01-11 04:02:17', '2024-01-11 04:02:17'),
(336, 2, 9, 1, '2024-01-11 04:02:17', '2024-01-11 04:02:17'),
(337, 2, 10, 1, '2024-01-11 04:02:17', '2024-02-28 07:44:13'),
(338, 2, 11, 1, '2024-01-11 04:02:17', '2024-02-28 07:44:13'),
(339, 2, 12, 1, '2024-01-11 04:02:17', '2024-02-28 07:44:13'),
(340, 2, 23, 0, '2024-01-11 04:02:17', '2025-05-28 00:46:57'),
(341, 2, 24, 0, '2024-01-11 04:02:17', '2025-05-28 00:46:57'),
(342, 2, 25, 0, '2024-01-11 04:02:17', '2025-05-28 00:46:57'),
(343, 2, 26, 0, '2024-01-11 04:02:17', '2025-05-28 00:46:57'),
(344, 2, 35, 0, '2024-01-11 04:02:17', '2025-05-28 00:46:58'),
(345, 2, 37, 0, '2024-01-11 04:02:17', '2025-05-28 00:46:58'),
(346, 2, 38, 0, '2024-01-11 04:02:17', '2025-05-28 00:46:58'),
(347, 2, 39, 0, '2024-01-11 04:02:17', '2025-05-28 00:46:58'),
(348, 2, 76, 0, '2024-01-11 04:02:17', '2025-05-28 00:46:58'),
(349, 2, 89, 1, '2024-01-11 04:02:17', '2024-01-15 06:51:17'),
(350, 2, 90, 1, '2024-01-11 04:02:17', '2024-01-11 04:02:17'),
(351, 1, 91, 1, '2024-01-12 06:49:18', '2024-01-12 06:49:18'),
(352, 2, 91, 0, '2024-01-15 06:51:17', '2024-01-15 06:51:17'),
(353, 1, 92, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(354, 1, 93, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(355, 1, 94, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(356, 1, 95, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(357, 1, 96, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(358, 1, 97, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(359, 1, 98, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(360, 1, 99, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(361, 1, 100, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(362, 1, 101, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(363, 1, 102, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(364, 1, 103, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(365, 1, 104, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(366, 1, 105, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(367, 1, 106, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(368, 1, 107, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(369, 1, 108, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(370, 1, 109, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(371, 1, 110, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(372, 1, 111, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(373, 1, 112, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(374, 1, 113, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(375, 1, 114, 1, '2024-02-05 04:45:24', '2024-02-05 04:45:24'),
(376, 1, 115, 1, '2024-02-13 00:50:15', '2024-02-13 00:50:15'),
(377, 1, 116, 1, '2024-02-13 00:50:15', '2024-02-13 00:50:15'),
(378, 1, 117, 1, '2024-02-13 00:50:16', '2024-02-13 00:50:16'),
(379, 1, 118, 1, '2024-02-13 00:50:16', '2024-02-13 00:50:16'),
(380, 1, 119, 1, '2024-02-20 06:20:23', '2024-02-20 06:20:23'),
(381, 1, 120, 1, '2024-02-20 04:18:27', '2024-02-20 04:18:27'),
(382, 1, 121, 1, '2024-02-20 04:18:27', '2024-02-20 04:18:27'),
(383, 1, 122, 1, '2024-02-20 04:18:27', '2024-02-20 04:18:27'),
(384, 1, 123, 1, '2024-02-20 04:18:27', '2024-02-20 04:18:27'),
(385, 2, 92, 1, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(386, 2, 93, 1, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(387, 2, 94, 1, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(388, 2, 95, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(389, 2, 96, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(390, 2, 97, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(391, 2, 98, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(392, 2, 99, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(393, 2, 100, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(394, 2, 101, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(395, 2, 102, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(396, 2, 103, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(397, 2, 104, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(398, 2, 105, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(399, 2, 106, 0, '2024-02-28 07:44:13', '2024-04-04 12:22:14'),
(400, 2, 107, 0, '2024-02-28 07:44:13', '2024-04-04 12:22:14'),
(401, 2, 108, 0, '2024-02-28 07:44:13', '2024-04-04 12:22:14'),
(402, 2, 109, 0, '2024-02-28 07:44:13', '2024-04-04 12:22:14'),
(403, 2, 110, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(404, 2, 111, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(405, 2, 112, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(406, 2, 113, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(407, 2, 114, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(408, 2, 115, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(409, 2, 116, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(410, 2, 117, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(411, 2, 118, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(412, 2, 119, 1, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(413, 2, 120, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(414, 2, 121, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(415, 2, 122, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(416, 2, 123, 0, '2024-02-28 07:44:13', '2024-02-28 07:44:13'),
(417, 1, 124, 1, '2024-02-28 23:31:38', '2024-02-28 23:31:38'),
(418, 1, 125, 1, '2024-02-28 23:31:38', '2024-02-28 23:31:38'),
(419, 1, 126, 1, '2024-02-28 23:31:38', '2024-02-28 23:31:38'),
(420, 2, 124, 1, '2024-02-28 23:31:55', '2024-02-28 23:31:55'),
(421, 2, 125, 1, '2024-02-28 23:31:55', '2024-02-28 23:31:55'),
(422, 2, 126, 1, '2024-02-28 23:31:55', '2024-02-28 23:31:55'),
(423, 3, 1, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(424, 3, 2, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(425, 3, 3, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(426, 3, 4, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(427, 3, 5, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(428, 3, 6, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(429, 3, 7, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(430, 3, 8, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(431, 3, 9, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(432, 3, 10, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(433, 3, 11, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(434, 3, 12, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(435, 3, 23, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(436, 3, 24, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(437, 3, 25, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(438, 3, 26, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(439, 3, 35, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(440, 3, 37, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(441, 3, 38, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(442, 3, 39, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(443, 3, 76, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(444, 3, 89, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(445, 3, 90, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(446, 3, 91, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(447, 3, 92, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(448, 3, 93, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(449, 3, 94, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(450, 3, 95, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(451, 3, 96, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(452, 3, 97, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(453, 3, 98, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(454, 3, 99, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(455, 3, 100, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(456, 3, 101, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(457, 3, 102, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(458, 3, 103, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(459, 3, 104, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(460, 3, 105, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(461, 3, 106, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(462, 3, 107, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(463, 3, 108, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(464, 3, 109, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(465, 3, 110, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(466, 3, 111, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(467, 3, 112, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(468, 3, 113, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(469, 3, 114, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(470, 3, 115, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(471, 3, 116, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(472, 3, 117, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(473, 3, 118, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(474, 3, 119, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(475, 3, 120, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(476, 3, 121, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(477, 3, 122, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(478, 3, 123, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(479, 3, 124, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(480, 3, 125, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(481, 3, 126, 0, '2024-03-23 19:22:02', '2024-03-23 19:23:07'),
(541, 1, 127, 1, '2024-03-31 22:59:41', '2024-03-31 22:59:41'),
(542, 1, 128, 1, '2024-03-31 22:59:41', '2024-03-31 22:59:41'),
(543, 1, 129, 1, '2024-03-31 22:59:41', '2024-03-31 22:59:41'),
(544, 1, 130, 1, '2024-03-31 22:59:41', '2024-03-31 22:59:41'),
(545, 1, 131, 1, '2024-04-02 18:01:32', '2024-04-02 18:01:32'),
(546, 2, 127, 0, '2024-04-04 12:22:14', '2024-04-04 12:22:14'),
(547, 2, 128, 0, '2024-04-04 12:22:14', '2024-04-04 12:22:14'),
(548, 2, 129, 0, '2024-04-04 12:22:14', '2024-04-04 12:22:14'),
(549, 2, 130, 0, '2024-04-04 12:22:14', '2024-04-04 12:22:14'),
(550, 2, 131, 1, '2024-04-04 12:22:14', '2024-04-04 12:22:14'),
(551, 1, 132, 1, '2024-04-05 16:28:53', '2024-04-05 16:28:53'),
(552, 1, 133, 1, '2024-06-06 03:12:12', '2024-06-06 03:12:12'),
(553, 1, 134, 1, '2024-06-06 03:12:12', '2024-06-06 03:12:12'),
(554, 1, 135, 1, '2024-06-06 03:12:12', '2024-06-06 03:12:12'),
(555, 1, 136, 1, '2024-06-06 03:12:12', '2024-06-06 03:12:12'),
(556, 1, 137, 1, '2024-06-06 08:07:59', '2024-06-06 08:07:59'),
(557, 1, 138, 1, '2024-06-06 08:07:59', '2024-06-06 08:07:59'),
(558, 1, 139, 1, '2024-06-06 08:07:59', '2024-06-06 08:07:59'),
(559, 1, 140, 1, '2024-06-06 08:07:59', '2024-06-06 08:07:59'),
(560, 1, 141, 1, '2024-06-07 00:04:56', '2024-06-07 00:04:56'),
(561, 1, 142, 1, '2024-06-07 00:04:56', '2024-06-07 00:04:56'),
(562, 1, 143, 1, '2024-06-07 00:04:56', '2024-06-07 00:04:56'),
(563, 1, 144, 1, '2024-06-07 00:04:56', '2024-06-07 00:04:56'),
(564, 2, 133, 0, '2025-01-10 12:15:20', '2025-01-10 12:15:20'),
(565, 2, 134, 0, '2025-01-10 12:15:20', '2025-01-10 12:15:20'),
(566, 2, 135, 0, '2025-01-10 12:15:20', '2025-01-10 12:15:20'),
(567, 2, 136, 0, '2025-01-10 12:15:20', '2025-01-10 12:15:20'),
(568, 2, 137, 0, '2025-01-10 12:15:20', '2025-01-10 12:15:20'),
(569, 2, 138, 0, '2025-01-10 12:15:20', '2025-01-10 12:15:20'),
(570, 2, 139, 0, '2025-01-10 12:15:20', '2025-01-10 12:15:20'),
(571, 2, 140, 0, '2025-01-10 12:15:20', '2025-01-10 12:15:20'),
(572, 2, 141, 0, '2025-01-10 12:15:21', '2025-01-10 12:15:21'),
(573, 2, 142, 0, '2025-01-10 12:15:21', '2025-01-10 12:15:21'),
(574, 2, 143, 0, '2025-01-10 12:15:21', '2025-01-10 12:15:21'),
(575, 2, 144, 0, '2025-01-10 12:15:21', '2025-01-10 12:15:21'),
(576, 1, 145, 1, '2025-05-28 00:49:10', '2025-05-28 00:49:10'),
(577, 1, 146, 1, '2025-05-28 00:49:10', '2025-05-28 00:49:10'),
(578, 1, 147, 1, '2025-05-28 00:49:10', '2025-12-18 03:16:48'),
(579, 2, 145, 1, '2025-05-28 00:49:36', '2025-05-28 00:49:36'),
(580, 2, 146, 1, '2025-05-28 00:49:36', '2025-05-28 00:49:36'),
(581, 2, 147, 1, '2025-05-28 00:49:36', '2025-05-28 00:49:36'),
(582, 9, 1, 0, '2025-05-28 04:21:14', '2025-05-28 04:21:14'),
(583, 9, 2, 0, '2025-05-28 04:21:14', '2025-05-28 04:21:14'),
(584, 9, 3, 0, '2025-05-28 04:21:14', '2025-05-28 04:21:14'),
(585, 9, 4, 0, '2025-05-28 04:21:14', '2025-05-28 04:21:14'),
(586, 9, 5, 0, '2025-05-28 04:21:14', '2025-05-28 04:21:14'),
(587, 9, 6, 0, '2025-05-28 04:21:14', '2025-05-28 04:21:14'),
(588, 9, 7, 0, '2025-05-28 04:21:14', '2025-05-28 04:21:14'),
(589, 9, 8, 0, '2025-05-28 04:21:14', '2025-05-28 04:21:14'),
(590, 9, 9, 1, '2025-05-28 04:21:14', '2025-05-28 04:21:14'),
(591, 9, 10, 1, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(592, 9, 11, 1, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(593, 9, 23, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(594, 9, 24, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(595, 9, 25, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(596, 9, 26, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(597, 9, 35, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(598, 9, 37, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(599, 9, 38, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(600, 9, 39, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(601, 9, 76, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(602, 9, 133, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(603, 9, 134, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(604, 9, 135, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(605, 9, 136, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(606, 9, 137, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(607, 9, 138, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(608, 9, 139, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(609, 9, 140, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(610, 9, 141, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(611, 9, 142, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(612, 9, 143, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(613, 9, 144, 0, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(614, 9, 145, 1, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(615, 9, 146, 1, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(616, 9, 147, 1, '2025-05-28 04:21:15', '2025-05-28 04:21:15'),
(617, 1, 148, 1, '2025-05-28 04:35:32', '2025-05-28 04:35:32'),
(618, 1, 149, 1, '2025-05-28 04:35:33', '2025-05-28 04:35:33'),
(619, 1, 150, 1, '2025-05-28 04:35:34', '2025-05-28 04:35:34'),
(620, 1, 151, 1, '2025-05-28 04:35:34', '2025-05-28 04:35:34'),
(621, 1, 152, 1, '2025-05-28 04:35:34', '2025-05-28 04:35:34'),
(622, 1, 153, 1, '2025-05-28 04:35:34', '2025-05-28 04:35:34'),
(623, 1, 154, 1, '2025-05-28 04:35:35', '2025-05-28 04:35:35'),
(624, 1, 155, 1, '2025-05-28 04:35:35', '2025-05-28 04:35:35'),
(625, 1, 156, 1, '2025-05-28 04:35:35', '2025-05-28 04:35:35'),
(626, 1, 157, 1, '2025-05-28 04:35:35', '2025-05-28 04:35:35'),
(627, 1, 158, 1, '2025-05-28 04:35:35', '2025-05-28 04:35:35'),
(628, 1, 159, 1, '2025-05-28 04:35:35', '2025-05-28 04:35:35'),
(629, 1, 160, 1, '2025-05-28 04:35:35', '2025-05-28 04:35:35'),
(630, 1, 161, 1, '2025-05-28 04:35:35', '2025-05-28 04:35:35'),
(631, 1, 162, 1, '2025-05-28 04:35:35', '2025-05-28 04:35:35'),
(632, 1, 163, 1, '2025-05-28 04:35:35', '2025-05-28 04:35:35'),
(633, 1, 164, 1, '2025-05-28 04:35:35', '2025-05-28 04:35:35'),
(634, 1, 165, 1, '2025-05-28 04:35:35', '2025-05-28 04:35:35'),
(635, 1, 166, 1, '2025-05-28 04:42:38', '2025-05-28 04:42:50'),
(636, 1, 167, 1, '2025-05-28 04:42:38', '2025-05-28 04:42:38'),
(637, 9, 148, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(638, 9, 149, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(639, 9, 150, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(640, 9, 151, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(641, 9, 152, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(642, 9, 153, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(643, 9, 154, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(644, 9, 155, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(645, 9, 156, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(646, 9, 157, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(647, 9, 158, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(648, 9, 159, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(649, 9, 160, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(650, 9, 161, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(651, 9, 162, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(652, 9, 163, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(653, 9, 164, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(654, 9, 165, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(655, 9, 166, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(656, 9, 167, 0, '2025-05-28 04:49:52', '2025-05-28 04:49:52'),
(657, 2, 148, 0, '2025-05-28 04:50:03', '2025-05-28 04:50:03'),
(658, 2, 149, 0, '2025-05-28 04:50:03', '2025-05-28 04:50:03'),
(659, 2, 150, 0, '2025-05-28 04:50:03', '2025-05-28 04:50:03'),
(660, 2, 151, 0, '2025-05-28 04:50:03', '2025-05-28 04:50:03'),
(661, 2, 152, 0, '2025-05-28 04:50:03', '2025-05-28 04:50:03'),
(662, 2, 153, 0, '2025-05-28 04:50:03', '2025-05-28 04:50:03'),
(663, 2, 154, 0, '2025-05-28 04:50:03', '2025-05-29 04:12:49'),
(664, 2, 155, 0, '2025-05-28 04:50:03', '2025-05-29 04:12:50'),
(665, 2, 156, 0, '2025-05-28 04:50:03', '2025-05-28 04:50:03'),
(666, 2, 157, 0, '2025-05-28 04:50:03', '2026-01-01 00:44:24'),
(667, 2, 158, 0, '2025-05-28 04:50:03', '2025-05-28 04:51:21'),
(668, 2, 159, 0, '2025-05-28 04:50:03', '2025-05-28 04:51:21'),
(669, 2, 160, 0, '2025-05-28 04:50:03', '2025-05-28 04:51:21'),
(670, 2, 161, 0, '2025-05-28 04:50:03', '2025-05-28 04:51:21'),
(671, 2, 162, 0, '2025-05-28 04:50:03', '2025-05-28 04:51:21'),
(672, 2, 163, 0, '2025-05-28 04:50:03', '2025-05-28 04:50:03'),
(673, 2, 164, 0, '2025-05-28 04:50:03', '2025-05-28 04:50:03'),
(674, 2, 165, 0, '2025-05-28 04:50:03', '2025-05-28 04:50:03'),
(675, 2, 166, 0, '2025-05-28 04:50:03', '2025-05-28 04:51:21'),
(676, 2, 167, 0, '2025-05-28 04:50:03', '2025-05-28 04:50:03'),
(677, 1, 168, 1, '2025-12-14 07:12:09', '2025-12-14 07:12:09'),
(678, 1, 169, 1, '2025-12-15 04:01:41', '2025-12-15 04:01:41'),
(679, 1, 170, 1, '2025-12-15 04:01:41', '2025-12-15 04:01:41'),
(680, 1, 171, 1, '2025-12-15 04:01:41', '2025-12-15 04:01:41'),
(681, 1, 172, 1, '2025-12-15 04:01:41', '2025-12-15 04:21:08'),
(682, 1, 173, 1, '2025-12-15 05:21:55', '2025-12-15 05:21:55'),
(683, 1, 174, 1, '2025-12-15 05:21:55', '2025-12-15 05:21:55'),
(684, 1, 175, 1, '2025-12-18 00:58:49', '2025-12-18 00:58:49'),
(685, 1, 176, 1, '2025-12-18 00:58:49', '2025-12-18 00:58:49'),
(686, 1, 177, 1, '2025-12-18 00:58:49', '2025-12-18 00:58:49'),
(687, 1, 178, 1, '2025-12-18 00:58:49', '2025-12-18 00:58:49'),
(688, 1, 179, 1, '2025-12-18 03:16:48', '2025-12-18 03:16:48'),
(689, 1, 180, 1, '2025-12-18 03:16:48', '2025-12-18 03:16:48'),
(690, 1, 181, 1, '2025-12-18 03:16:48', '2025-12-18 03:16:48'),
(691, 1, 182, 1, '2025-12-18 03:16:48', '2025-12-18 03:16:48'),
(692, 1, 183, 1, '2025-12-22 01:08:55', '2025-12-22 01:08:55'),
(693, 1, 184, 1, '2025-12-22 01:08:55', '2025-12-22 01:08:55'),
(694, 1, 185, 1, '2025-12-22 01:08:55', '2025-12-22 01:08:55'),
(695, 1, 186, 1, '2025-12-22 01:08:55', '2025-12-22 01:08:55'),
(696, 10, 1, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(697, 10, 2, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(698, 10, 3, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(699, 10, 4, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(700, 10, 5, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(701, 10, 6, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(702, 10, 7, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(703, 10, 8, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(704, 10, 9, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(705, 10, 10, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(706, 10, 11, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(707, 10, 23, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(708, 10, 24, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(709, 10, 25, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(710, 10, 26, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(711, 10, 35, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(712, 10, 37, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(713, 10, 38, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(714, 10, 39, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(715, 10, 76, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(716, 10, 145, 0, '2025-12-22 05:23:03', '2025-12-22 05:23:03'),
(717, 10, 146, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(718, 10, 147, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(719, 10, 148, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(720, 10, 149, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(721, 10, 150, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(722, 10, 151, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(723, 10, 152, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(724, 10, 153, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(725, 10, 154, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(726, 10, 155, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(727, 10, 156, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(728, 10, 157, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(729, 10, 158, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(730, 10, 159, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(731, 10, 160, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(732, 10, 161, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(733, 10, 162, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(734, 10, 163, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(735, 10, 164, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(736, 10, 165, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(737, 10, 166, 0, '2025-12-22 05:23:04', '2025-12-22 05:23:04'),
(738, 10, 167, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(739, 10, 168, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(740, 10, 169, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(741, 10, 170, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(742, 10, 171, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(743, 10, 172, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(744, 10, 173, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(745, 10, 174, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(746, 10, 175, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(747, 10, 176, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(748, 10, 177, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(749, 10, 178, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(750, 10, 179, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(751, 10, 180, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(752, 10, 181, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(753, 10, 182, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(754, 10, 183, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(755, 10, 184, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(756, 10, 185, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(757, 10, 186, 0, '2025-12-22 05:23:05', '2025-12-22 05:23:05'),
(758, 11, 1, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(759, 11, 2, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(760, 11, 3, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(761, 11, 4, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(762, 11, 5, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(763, 11, 6, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(764, 11, 7, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(765, 11, 8, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(766, 11, 9, 1, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(767, 11, 10, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(768, 11, 11, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(769, 11, 23, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(770, 11, 24, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(771, 11, 25, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(772, 11, 26, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(773, 11, 35, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(774, 11, 37, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(775, 11, 38, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(776, 11, 39, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(777, 11, 76, 0, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(778, 11, 145, 1, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(779, 11, 146, 1, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(780, 11, 147, 1, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(781, 11, 148, 1, '2025-12-22 22:42:35', '2025-12-22 22:42:35'),
(782, 11, 149, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(783, 11, 150, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(784, 11, 151, 1, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(785, 11, 152, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(786, 11, 153, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(787, 11, 154, 1, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(788, 11, 155, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(789, 11, 156, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(790, 11, 157, 1, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(791, 11, 158, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(792, 11, 159, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(793, 11, 160, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(794, 11, 161, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(795, 11, 162, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(796, 11, 163, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(797, 11, 164, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(798, 11, 165, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(799, 11, 166, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(800, 11, 167, 1, '2025-12-22 22:42:36', '2025-12-22 22:43:51'),
(801, 11, 168, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(802, 11, 169, 1, '2025-12-22 22:42:36', '2025-12-22 22:43:51'),
(803, 11, 170, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(804, 11, 171, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(805, 11, 172, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(806, 11, 173, 1, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(807, 11, 174, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(808, 11, 175, 1, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(809, 11, 176, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(810, 11, 177, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(811, 11, 178, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(812, 11, 179, 1, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(813, 11, 180, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(814, 11, 181, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(815, 11, 182, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(816, 11, 183, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(817, 11, 184, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(818, 11, 185, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(819, 11, 186, 0, '2025-12-22 22:42:36', '2025-12-22 22:42:36'),
(820, 12, 1, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(821, 12, 2, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(822, 12, 3, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(823, 12, 4, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(824, 12, 5, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(825, 12, 6, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(826, 12, 7, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(827, 12, 8, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(828, 12, 9, 1, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(829, 12, 10, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(830, 12, 11, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(831, 12, 23, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(832, 12, 24, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(833, 12, 25, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(834, 12, 26, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(835, 12, 35, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(836, 12, 37, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(837, 12, 38, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(838, 12, 39, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(839, 12, 76, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(840, 12, 145, 1, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(841, 12, 146, 1, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(842, 12, 147, 1, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(843, 12, 148, 1, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(844, 12, 149, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(845, 12, 150, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(846, 12, 151, 1, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(847, 12, 152, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(848, 12, 153, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(849, 12, 154, 1, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(850, 12, 155, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(851, 12, 156, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(852, 12, 157, 1, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(853, 12, 158, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(854, 12, 159, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(855, 12, 160, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(856, 12, 161, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(857, 12, 162, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(858, 12, 163, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(859, 12, 164, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(860, 12, 165, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(861, 12, 166, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(862, 12, 167, 1, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(863, 12, 168, 0, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(864, 12, 169, 1, '2025-12-22 22:43:33', '2025-12-22 22:43:33'),
(865, 12, 170, 0, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(866, 12, 171, 0, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(867, 12, 172, 0, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(868, 12, 173, 1, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(869, 12, 174, 1, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(870, 12, 175, 1, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(871, 12, 176, 0, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(872, 12, 177, 0, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(873, 12, 178, 0, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(874, 12, 179, 1, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(875, 12, 180, 0, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(876, 12, 181, 0, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(877, 12, 182, 0, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(878, 12, 183, 0, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(879, 12, 184, 0, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(880, 12, 185, 0, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(881, 12, 186, 0, '2025-12-22 22:43:34', '2025-12-22 22:43:34'),
(882, 1, 187, 1, '2025-12-23 05:06:45', '2025-12-23 05:06:45'),
(883, 1, 188, 1, '2025-12-23 05:06:45', '2025-12-23 05:06:45'),
(884, 1, 189, 1, '2025-12-23 05:06:45', '2025-12-23 05:06:45'),
(885, 1, 190, 1, '2025-12-23 05:06:45', '2025-12-23 05:06:45'),
(886, 2, 168, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(887, 2, 169, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(888, 2, 170, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(889, 2, 171, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(890, 2, 172, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(891, 2, 173, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(892, 2, 174, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(893, 2, 175, 1, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(894, 2, 176, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(895, 2, 177, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(896, 2, 178, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(897, 2, 179, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(898, 2, 180, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(899, 2, 181, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(900, 2, 182, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(901, 2, 183, 0, '2026-01-01 00:44:24', '2026-01-01 00:44:24'),
(902, 2, 184, 0, '2026-01-01 00:44:25', '2026-01-01 00:44:25'),
(903, 2, 185, 0, '2026-01-01 00:44:25', '2026-01-01 00:44:25'),
(904, 2, 186, 0, '2026-01-01 00:44:25', '2026-01-01 00:44:25'),
(905, 2, 187, 0, '2026-01-01 00:44:25', '2026-01-01 00:44:25'),
(906, 2, 188, 0, '2026-01-01 00:44:25', '2026-01-01 00:44:25'),
(907, 2, 189, 0, '2026-01-01 00:44:25', '2026-01-01 00:44:25'),
(908, 2, 190, 0, '2026-01-01 00:44:25', '2026-01-01 00:44:25');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('cqEbzDUOKoAOFZKrCQnQWhp8hwFy3yCin3ks68EX', 7865, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiTHQ3TlRac1JkOVhYUEU2eW44WFRvbHdFeVU5UHNLalZaektuNWdyZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9zZXR0aW5nL2dlbmVyYWwiO3M6NToicm91dGUiO3M6MjE6ImFkbWluLnNldHRpbmcuZ2VuZXJhbCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtzOjQ6Ijc4NjUiO3M6MjI6IlBIUERFQlVHQkFSX1NUQUNLX0RBVEEiO2E6MDp7fX0=', 1767528064),
('mqgFdIipgEbeZ2Gx8Q5EWXkXYbzCo9kOWnaybRbx', 7865, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoid2k0N3N5cURvN0tNNWRXbXlucExNTlVuWXdmemJ5TWp2Y0tkSmEwYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtzOjQ6Ijc4NjUiO30=', 1768285532),
('vWzEnAmtzRwgOKqEqW1GnH6hXXkVVGOdSA8de4OS', 7865, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiS0NlVmp0Mlp3ak1YMUx6dXl3Sm9JaDBOSFBZNlc5d0V2dVo2V0tQVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6OTAwMC9hZG1pbi9pdGVtcyI7czo1OiJyb3V0ZSI7czoxNzoiYWRtaW4uaXRlbXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7czo0OiI3ODY1IjtzOjIyOiJQSFBERUJVR0JBUl9TVEFDS19EQVRBIjthOjA6e319', 1769075539),
('XinoPtcOzvXOnoJcYB6IcTqvgrhK8YYVR9Pi9ARO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiWktjaEcxRnRyaWVVQTZDQ1FLQWtMV1hydWZiRml4WjYyMTZPdW8ySSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769077883);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `key` varchar(191) NOT NULL,
  `value` text DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'application_name', 'Equipment - BPATC', 1, '2023-05-21 22:34:50', '2024-06-06 00:40:13'),
(2, 'site_logo', '1721272316669887fcebecfunnamed (1).png', 1, '2023-05-21 22:59:19', '2024-07-17 21:11:57'),
(3, 'site_favicon', '171765608366615a131b019bpatc.png', 1, '2023-05-21 23:09:36', '2024-06-06 00:41:23'),
(4, 'application_phone', '9567718314', 1, '2023-05-21 23:11:44', '2024-03-23 23:09:31'),
(5, 'application_email', 'bpatc@gmail.com', 1, '2023-05-21 23:12:29', '2024-06-06 00:41:23'),
(6, 'application_toll_free', '+880 1777777777', 1, '2023-05-21 23:20:49', '2024-06-06 00:41:23'),
(7, 'application_fax', '+880 1777777777', 1, '2023-05-21 23:20:49', '2024-06-06 00:41:23'),
(8, 'application_address', 'Bangladesh', 1, '2023-05-21 23:20:49', '2024-06-06 00:41:23'),
(9, 'about_us', '<h1 style=\"font-size: 1.625em; margin: 0.2em 0px 0.5em; padding: 0px; direction: ltr; font-family: Lato, helvetica, arial, sans-serif; font-weight: bold; text-rendering: optimizelegibility; line-height: 1.4;\"><br></h1>', 1, '2023-05-22 01:14:20', '2024-02-14 06:24:50'),
(10, 'about_image_1', '1684754453646b501513684about-1.jpg', 1, '2023-05-22 05:20:53', '2023-05-22 05:20:53'),
(11, 'about_image_2', '1684754453646b501513bc3about-3.jpg', 1, '2023-05-22 05:20:53', '2023-05-22 05:20:53'),
(12, 'about_image_3', '1684754453646b501513e3dabout-2.jpg', 1, '2023-05-22 05:20:53', '2023-05-22 05:20:53'),
(13, 'terms_and_conditions', '<div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">1. Acceptance of Terms</div><p>By using the BIFLE mobile application (\"the App\"), you agree to comply with and be bound by the following terms and conditions. If you do not agree to these terms, please do not use the App.</p></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">2. Use of the App</div><div class=\"ps-3\"><p>2.1. You must be at least 18 years old to use this App.</p><p>2.2. You agree to use the App only for lawful purposes and in accordance with these Terms and Conditions.</p><p>2.3. You are solely responsible for any data, charges, or fees associated with the use of the App through your mobile device.</p></div></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">3. Account Information</div><div class=\"ps-3\"><p>3.1. To access certain features of the App, you may be required to create an account. You are responsible for maintaining the confidentiality of your account information.</p><p>3.2. You agree to provide accurate, current, and complete information during the registration process and to update such information to keep it accurate, current, and complete.</p></div></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">4. Booking and Payment</div><div class=\"ps-3\"><p>4.1. The App facilitates the booking of trucks for transportation services.</p><p>4.2. Additional fees will be added if the carrier is delayed at the pickup or delivery place.</p><p>4.3. All Prices and Additional Fees are subject to change by the Company without notice to the Client, under certain conditions.</p><p>4.4. You agree to pay all fees associated with the services provided as per the applicable rates.</p></div></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">5. Cancellation and Refund Policy</div><p>5.1. Cancellation policies may vary depending on the service. Please review the cancellation policy associated with each booking.</p><p>5.2. Refunds, if applicable, will be processed in accordance with our Refund Policy.</p></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">6. Privacy Policy</div><div class=\"ps-3\"><p>6.1. Your use of the App is also governed by our Privacy Policy.</p></div></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">7. Intellectual Property</div><div class=\"ps-3\">7.1. The App and its original content, features, and functionality are owned by BIFLE and are protected by international copyright, trademark, patent, trade secret, and other intellectual property or proprietary rights laws.</div></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">8. Changes to Terms and Conditions</div><p>BIFLE reserves the right to modify or replace these Terms and Conditions at any time. The most current version of the terms will supersede all previous versions.</p></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">9. Contact Information</div><p>If you have any questions about these Terms and Conditions, please contact us at&nbsp;<a href=\"mailto:%20asaanaa1@gmail.com\" style=\"color: rgba(var(--bs-link-color-rgb),var(--bs-link-opacity,1)); text-decoration: underline;\">asaanaa1@gmail.com</a>&nbsp;By using the BIFLE mobile application, you agree to the company’s Terms and Conditions. If you do not agree to these terms, please do not use the App.</p></div>', 1, '2023-07-03 01:25:51', '2024-03-15 12:51:19'),
(14, 'privacy_policy', '<div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><p class=\"fw-bold\">1. Introduction</p><p>Welcome to&nbsp;<span style=\"font-weight: bolder;\">BIFLE</span>&nbsp;(\"the App\"). This Privacy Policy is designed to inform you about the types of information we collect, how we use it, and the circumstances under which we may disclose it to third parties.</p></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><p class=\"fw-bold\">2. Information We Collect</p><div class=\"ps-3\"><p>2.1. Personal Information: When you create an account, we may collect personal information such as your name, email address, phone number, and payment details.</p><p>2.2. Location Information: To provide our truck booking services, we may collect and process information about your location.</p><p>2.3. Usage Information: We collect information about how you interact with the App, including the pages you view, the features you use, and the actions you take.</p></div></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><p class=\"fw-bold\">3. How We Use Your Information</p><div class=\"ps-3\"><p>3.1. To Provide Services: We use the information we collect to provide, maintain, and improve our truck booking services, including processing bookings and facilitating communication between users.</p><p>3.2. Customer Support: We may use your information to respond to your inquiries, provide customer support, and resolve issues related to the App.</p><p>3.3. Marketing and Communications: With your consent, we may send you promotional and marketing communications. You can opt-out of these communications at any time.</p></div></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><p class=\"fw-bold\">4. Information Sharing</p><div class=\"ps-3\"><p>4.1. Service Providers: We may share your information with third-party service providers who assist us in delivering our services.</p><p>4.2. Legal Requirements: We may disclose your information if required by law or in response to valid requests by public authorities.</p></div></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><p class=\"fw-bold\">5. Security</p><p>We take reasonable measures to protect your personal information from unauthorized access, disclosure, alteration, and destruction. However, please be aware that no method of transmission over the internet or electronic storage is 100% secure, and we cannot guarantee absolute security.</p></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">6. Data Retention</div><p>We will retain your personal information for as long as necessary to fulfill the purposes outlined in this Privacy Policy, unless a longer retention period is required or permitted by law.</p></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">7. Your Choices and Rights</div><div class=\"ps-3\"><p>7.1. Access and Correction: You have the right to access and correct your personal information. You can update or correct your account information within the App.</p><p>7.2. Opt-Out: You can opt-out of receiving promotional and marketing communications by following the instructions provided in such communications.</p><p>7.3. Data Portability: You may request a copy of your data in a commonly used and machine-readable format.</p></div></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">8. Children\'s Privacy</div><p>The App is not intended for individuals under the age of 18. We do not knowingly collect personal information from children. If you are a parent or guardian and believe that your child has provided us with personal information, please contact us, and we will take steps to delete such information.</p></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">9. Changes to this Privacy Policy</div><p>We reserve the right to update or modify this Privacy Policy at any time. Changes will be effective immediately upon posting the updated Privacy Policy on the App. Please review this Privacy Policy periodically for changes.</p></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">10. Contact Information</div><p>If you have any questions or concerns about our Privacy Policy or the data practices of the App, please contact us at&nbsp;<a href=\"mailto:%20asaanaa1@gmail.com\" style=\"color: rgba(var(--bs-link-color-rgb),var(--bs-link-opacity,1)); text-decoration: underline;\">asaanaa1@gmail.com</a>.</p><p>By using the BIFLE mobile application, you signify your acceptance of this Privacy Policy. If you do not agree to this policy, please do not use the App.</p></div>', 1, '2023-07-03 01:25:51', '2024-03-15 12:51:19'),
(15, 'return_policy', '<div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><p class=\"fw-bold\">1. Introduction</p><p>Welcome to&nbsp;<span style=\"font-weight: bolder;\">BIFLE</span>&nbsp;(\"the App\"). This Privacy Policy is designed to inform you about the types of information we collect, how we use it, and the circumstances under which we may disclose it to third parties.</p></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><p class=\"fw-bold\">2. Information We Collect</p><div class=\"ps-3\"><p>2.1. Personal Information: When you create an account, we may collect personal information such as your name, email address, phone number, and payment details.</p><p>2.2. Location Information: To provide our truck booking services, we may collect and process information about your location.</p><p>2.3. Usage Information: We collect information about how you interact with the App, including the pages you view, the features you use, and the actions you take.</p></div></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><p class=\"fw-bold\">3. How We Use Your Information</p><div class=\"ps-3\"><p>3.1. To Provide Services: We use the information we collect to provide, maintain, and improve our truck booking services, including processing bookings and facilitating communication between users.</p><p>3.2. Customer Support: We may use your information to respond to your inquiries, provide customer support, and resolve issues related to the App.</p><p>3.3. Marketing and Communications: With your consent, we may send you promotional and marketing communications. You can opt-out of these communications at any time.</p></div></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><p class=\"fw-bold\">4. Information Sharing</p><div class=\"ps-3\"><p>4.1. Service Providers: We may share your information with third-party service providers who assist us in delivering our services.</p><p>4.2. Legal Requirements: We may disclose your information if required by law or in response to valid requests by public authorities.</p></div></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><p class=\"fw-bold\">5. Security</p><p>We take reasonable measures to protect your personal information from unauthorized access, disclosure, alteration, and destruction. However, please be aware that no method of transmission over the internet or electronic storage is 100% secure, and we cannot guarantee absolute security.</p></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">6. Data Retention</div><p>We will retain your personal information for as long as necessary to fulfill the purposes outlined in this Privacy Policy, unless a longer retention period is required or permitted by law.</p></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">7. Your Choices and Rights</div><div class=\"ps-3\"><p>7.1. Access and Correction: You have the right to access and correct your personal information. You can update or correct your account information within the App.</p><p>7.2. Opt-Out: You can opt-out of receiving promotional and marketing communications by following the instructions provided in such communications.</p><p>7.3. Data Portability: You may request a copy of your data in a commonly used and machine-readable format.</p></div></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">8. Children\'s Privacy</div><p>The App is not intended for individuals under the age of 18. We do not knowingly collect personal information from children. If you are a parent or guardian and believe that your child has provided us with personal information, please contact us, and we will take steps to delete such information.</p></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">9. Changes to this Privacy Policy</div><p>We reserve the right to update or modify this Privacy Policy at any time. Changes will be effective immediately upon posting the updated Privacy Policy on the App. Please review this Privacy Policy periodically for changes.</p></div><div class=\"mb-3\" style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;;\"><div class=\"fw-bold\">10. Contact Information</div><p>If you have any questions or concerns about our Privacy Policy or the data practices of the App, please contact us at&nbsp;<a href=\"mailto:%20asaanaa1@gmail.com\" style=\"color: rgba(var(--bs-link-color-rgb),var(--bs-link-opacity,1)); text-decoration: underline;\">asaanaa1@gmail.com</a>.</p><p>By using the BIFLE mobile application, you signify your acceptance of this Privacy Policy. If you do not agree to this policy, please do not use the App.</p></div>', 1, '2023-07-03 01:25:51', '2024-03-15 12:51:19'),
(16, 'facebook_link', 'https://www.facebook.com/', 1, '2023-07-03 05:45:16', '2023-12-21 05:54:55'),
(17, 'twitter_link', 'https://twitter.com/', 1, '2023-07-03 05:45:16', '2023-12-21 05:54:56'),
(18, 'instagram_link', 'https://www.instagram.com/', 1, '2023-07-03 05:45:16', '2023-12-21 05:54:56'),
(19, 'linkedin_link', 'https://www.linkedin.com/', 1, '2023-07-03 05:45:16', '2023-12-21 05:54:56'),
(20, 'youtube_link', 'https://www.youtube.com/', 1, '2023-07-03 05:45:16', '2023-12-21 05:54:56'),
(21, 'application_min_wallet_amount', '1000', 1, '2023-07-03 05:45:16', '2024-03-23 23:09:31'),
(22, 'application_timezone', 'GMT+3', 1, '2023-07-03 05:45:16', '2024-03-23 23:09:31');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `contact_person` varchar(191) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `logo` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact_person`, `email`, `phone`, `address`, `logo`, `created_at`, `updated_at`) VALUES
(1, 'new1', 'Sazzad', 'test@gmail.com', '+8801777777777', NULL, 'uploads/suppliers/1767088286_6953a09e9d971.png', '2025-12-21 05:08:06', '2025-12-30 03:51:26'),
(3, 'Vendor 1', 'Test', 'test1@gmail.com', '01546755456', NULL, 'uploads/suppliers/1767086636_69539a2c4c6c5.png', '2025-12-30 03:07:26', '2025-12-30 03:23:56'),
(8, 'Daria Bolton', 'Est in et libero ut', 'tibyteq@mailinator.com', '+1 (681) 193-2396', 'Ut hic ut doloremque', 'uploads/suppliers/1767088121_69539ff9337d2.png', '2025-12-30 03:48:41', '2025-12-30 03:48:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` varchar(40) NOT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `email` varchar(256) DEFAULT NULL,
  `name` varchar(256) NOT NULL,
  `user_name` text DEFAULT NULL,
  `gender` varchar(50) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `region` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` int(11) NOT NULL DEFAULT 2 COMMENT 'Admin = 1\r\nDispatcher = 2\r\nDriver = 3\r\nCustomer = 4',
  `password` text DEFAULT NULL,
  `visible_password` varchar(255) DEFAULT NULL,
  `profile_image` longtext DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 4,
  `otp` varchar(6) DEFAULT NULL,
  `otp_expiry` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `phone`, `email`, `name`, `user_name`, `gender`, `designation`, `company_id`, `department_id`, `region`, `country`, `state`, `city`, `address`, `role`, `password`, `visible_password`, `profile_image`, `date_of_birth`, `status`, `otp`, `otp_expiry`, `deleted_at`, `created_at`, `updated_at`) VALUES
('2676', '01345654442', 'test@gmail.com', 'test', 'asdas', 'male', 'asddas', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '$2y$10$v2v0Kvt.vR9QzSDAbhuaLu60ZYJPM8Hx3d1nOmwW414M2w/H7zER2', 'password', 'uploads/user-images/1763638869691efe55937db171765608366615a131b019bpatc.png', NULL, 1, NULL, '2025-11-20 11:41:09', NULL, '2025-11-20 05:41:09', '2025-11-20 05:41:09'),
('2790', '235324523', 'testuser1@gmail.com', 'testuser1', NULL, 'male', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'asdfasfdff', 2, '$2y$10$NIbPSx7PKfmhggWGe6BsL.wuCyyR3PJAx1Ituhp1uDpKNxlQjT2yG', NULL, 'uploads/user-images/17176819596661bf27aa85512.jpg', NULL, 1, NULL, '2024-06-06 13:52:39', NULL, '2024-06-06 07:52:39', '2024-06-06 07:54:33'),
('4221', 'myjyri@mailinator.com', 'qisuweti@mailinator.com', 'Rector 1', NULL, 'male', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Molestiae eligendi n', 2, '$2y$10$NIbPSx7PKfmhggWGe6BsL.wuCyyR3PJAx1Ituhp1uDpKNxlQjT2yG', 'mury@mailinator.com', 'uploads/user-images/172759227566f8f75302010unnamed (1).png', NULL, 1, NULL, '2024-09-29 06:44:35', NULL, '2024-09-29 00:44:35', '2024-09-29 00:44:35'),
('5422', 'erqwerqw', 'evaluator1@gmail.com', 'evaluator1', NULL, 'male', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'asdfasdf', 2, '$2y$10$NIbPSx7PKfmhggWGe6BsL.wuCyyR3PJAx1Ituhp1uDpKNxlQjT2yG', 'password', 'uploads/user-images/17176822576661c05182e8ddownload (1).jpg', NULL, 1, NULL, '2024-06-06 13:57:37', NULL, '2024-06-06 07:57:37', '2024-06-06 07:57:37'),
('5539', '01756776589', 'test@gmail.com', 'HR-2(Test)', 'HR-2 Test', 'male', 'HR', 1, 1, NULL, NULL, NULL, NULL, NULL, 12, '$2y$10$gmQU8oTnTl96Q/Jm97vzU.v8k2I7mvbK9hYS3QVSuPsbNvrSpFU6W', 'password', NULL, NULL, 1, NULL, '2025-12-23 04:46:51', NULL, '2025-12-22 22:46:51', '2025-12-22 22:46:51'),
('6042', '01628292015', 'developer.abusaid@gmail.com', 'Abusaid Sheikh', NULL, 'male', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Dhanmondi', 2, '$2y$10$NIbPSx7PKfmhggWGe6BsL.wuCyyR3PJAx1Ituhp1uDpKNxlQjT2yG', 'password', 'uploads/user-images/176293782069144bdcee68d1759757050_Screenshot_2025-09-15_181810.png', NULL, 1, NULL, '2024-09-26 12:49:20', NULL, '2024-09-26 06:49:20', '2025-11-12 02:57:00'),
('6390', NULL, 'testjk12@gmail.com', 'Test', 'test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '$2y$10$NIbPSx7PKfmhggWGe6BsL.wuCyyR3PJAx1Ituhp1uDpKNxlQjT2yG', NULL, NULL, NULL, 0, NULL, '2024-07-08 07:37:36', NULL, '2024-07-08 01:37:36', '2024-07-08 01:37:36'),
('7379', '3232', 'rabea@gmail.com', 'rabea', NULL, 'male', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'axa', 2, '$2y$10$9Y.d7hd7KemCqB7RLYf8.uZ9Qg0cNLzCJq8Lrj8rpetfmReZGjdZi', '1234', 'uploads/user-images/1736532688678162d04fa3aWhatsApp Image 2025-01-02 at 6.24.04 PM (1).jpeg', NULL, 1, NULL, '2025-01-10 18:11:28', NULL, '2025-01-10 12:11:28', '2025-01-10 12:11:28'),
('7865', '+880 1777777777', 'admin@gmail.com', 'Admin', 'admin', NULL, 'Developer', NULL, NULL, NULL, NULL, NULL, NULL, '2464 Royal Ln. Mesa, New Jersey 45463', 1, '$2y$12$fHihVq4PgMKwVvz.peGA1.BtbXe5nZLgBt7f1ExpthglTmM2Ux9We', NULL, 'uploads/user-images/171765724866615ea02532abpatc.png', '1970-01-01', 1, '', '2024-01-01 06:13:30', NULL, '2023-05-07 11:15:50', '2026-01-04 00:35:35'),
('8227', '01745676565', 'test@gmail.com', 'HR-1(Test)', 'HR-1 Test', 'male', 'HR', 1, 1, NULL, NULL, NULL, NULL, NULL, 11, '$2y$10$wwypxQzQyqh0eLYrxZT/CuVifxUuvjh.WNr3jX.CsIFgYPxfWUE6q', 'password', NULL, NULL, 1, NULL, '2025-12-23 04:45:40', NULL, '2025-12-22 22:45:40', '2025-12-22 22:45:40'),
('8702', '01345635642', 'sazzad.mzd@gmail.com', 'Sazzad', 'Zed', 'male', 'student', NULL, NULL, NULL, NULL, NULL, NULL, 'Dicta rem eligendi i', 2, '$2y$10$7u/UJ4Qslo3lUVVG.zlYaOnpxUsyRTpUabfyqTjvUKy22eYwn5iIa', 'password', 'uploads/user-images/1763638285691efc0dd5420thumb-1920-1379042.png', NULL, 1, NULL, '2025-11-20 11:31:25', NULL, '2025-11-20 05:31:25', '2025-11-29 23:23:07'),
('8930', '787878', 'razin.rejvan@gmail.com', 'sad', NULL, 'male', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'jkjkjk', 1, '$2y$10$NIbPSx7PKfmhggWGe6BsL.wuCyyR3PJAx1Ituhp1uDpKNxlQjT2yG', '1234', 'uploads/user-images/173653251367816221e2aabWhatsApp Image 2025-01-02 at 6.24.04 PM (1).jpeg', NULL, 1, NULL, '2025-01-10 18:08:33', NULL, '2025-01-10 12:08:33', '2025-01-10 12:08:33'),
('9174', 'piri@mailinator.com', 'hunaz@mailinator.com', 'duqo@mailinator.com', NULL, 'female', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Ullam saepe eligendi', 9, '$2y$10$NIbPSx7PKfmhggWGe6BsL.wuCyyR3PJAx1Ituhp1uDpKNxlQjT2yG', 'zerelamu@mailinator.com', 'uploads/user-images/17484296626836eb5eec912fdfd r ew.PNG', NULL, 1, NULL, '2025-05-28 10:54:22', NULL, '2025-05-28 04:54:22', '2025-05-28 04:54:22'),
('9338', '01345654345', 'test@gmail.com', 'Sazzad', 'Sazzad', 'male', 'Developer', 1, 2, NULL, NULL, NULL, NULL, 'sdfadsfasda', 1, '$2y$10$cOS/hBLugykbzlBrnmqe1O/rSpuT0lBGqVhghd424JTDpI.FYRaXe', NULL, NULL, NULL, 1, NULL, '2025-12-21 11:54:53', NULL, '2025-12-21 05:54:53', '2025-12-21 05:56:55'),
('9873', '+8801682597009', 'rashidahmadds@gmail.com', 'Rajin', NULL, 'male', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'rashidahmadds@gmail.com', 2, '$2y$10$QOP/Tfi6QKVXOeegVerKW.Wk7KWttllOHqzrg40TWwfc34B.rud/y', 'rashidahmadds@gmail.com', 'uploads/user-images/17483487286835af38d6e99choose_ur_resarch_area.PNG', NULL, 1, NULL, '2025-05-27 12:25:28', NULL, '2025-05-27 06:25:28', '2025-05-27 06:25:28');

-- --------------------------------------------------------

--
-- Table structure for table `workflows`
--

CREATE TABLE `workflows` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `workflows`
--

INSERT INTO `workflows` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'HR Approval', NULL, NULL),
(2, 'Finance Review', NULL, NULL),
(3, 'Manager Approval', NULL, NULL),
(4, 'Director Sign-off', NULL, NULL),
(5, 'Admin Approval', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `workflow_setup`
--

CREATE TABLE `workflow_setup` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `requisition_type` varchar(191) NOT NULL,
  `step_name` varchar(191) NOT NULL,
  `order` int(11) NOT NULL DEFAULT 1,
  `access_by_role` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `workflow_setup`
--

INSERT INTO `workflow_setup` (`id`, `requisition_type`, `step_name`, `order`, `access_by_role`, `created_at`, `updated_at`) VALUES
(61, 'Product', 'HR Approval', 1, '1,11', '2025-12-23 00:10:45', '2025-12-23 00:10:45'),
(62, 'Product', 'Finance Review', 2, '1', '2025-12-23 00:10:45', '2025-12-23 00:10:45'),
(63, 'Product', 'Manager Approval', 3, '1', '2025-12-23 00:10:45', '2025-12-23 00:10:45'),
(64, 'Product', 'Admin Approval', 4, '1', '2025-12-23 00:10:45', '2025-12-23 00:10:45'),
(70, 'Rental', 'Admin Approval', 1, '1', '2026-01-01 05:19:30', '2026-01-01 05:19:30'),
(72, 'Return', 'Admin Approval', 1, '1', '2026-01-01 05:20:03', '2026-01-01 05:20:03'),
(73, 'Replacement', 'Admin Approval', 1, '1', '2026-01-01 05:20:20', '2026-01-01 05:20:20'),
(74, 'Hiring Requisition', 'HR Approval', 1, '1,11', '2026-01-01 05:20:50', '2026-01-01 05:20:50'),
(75, 'Hiring Requisition', 'Finance Review', 2, '1,12', '2026-01-01 05:20:50', '2026-01-01 05:20:50'),
(76, 'Hiring Requisition', 'Manager Approval', 3, '1', '2026-01-01 05:20:50', '2026-01-01 05:20:50'),
(77, 'Hiring Requisition', 'Director Sign-off', 4, '1', '2026-01-01 05:20:50', '2026-01-01 05:20:50'),
(78, 'Hiring Requisition', 'Admin Approval', 5, '1', '2026-01-01 05:20:50', '2026-01-01 05:20:50'),
(79, 'Printing Job', 'Admin Approval', 1, '1', '2026-01-01 05:25:51', '2026-01-01 05:25:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `departments_company_id_foreign` (`company_id`);

--
-- Indexes for table `equipments_approveds`
--
ALTER TABLE `equipments_approveds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_items`
--
ALTER TABLE `inventory_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_categories`
--
ALTER TABLE `item_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_stock_details`
--
ALTER TABLE `item_stock_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `maintenance_approveds`
--
ALTER TABLE `maintenance_approveds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `maintenance_items`
--
ALTER TABLE `maintenance_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `printing_prices`
--
ALTER TABLE `printing_prices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `printing_prices_uuid_unique` (`uuid`);

--
-- Indexes for table `requisitions`
--
ALTER TABLE `requisitions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requisition_docs`
--
ALTER TABLE `requisition_docs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requisition_hirings`
--
ALTER TABLE `requisition_hirings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requisition_items`
--
ALTER TABLE `requisition_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requisition_rents`
--
ALTER TABLE `requisition_rents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requisition_replacements`
--
ALTER TABLE `requisition_replacements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requisition_returns`
--
ALTER TABLE `requisition_returns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `right`
--
ALTER TABLE `right`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_right`
--
ALTER TABLE `role_right`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_id` (`role_id`,`right_id`),
  ADD KEY `right_id` (`right_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role` (`role`);

--
-- Indexes for table `workflows`
--
ALTER TABLE `workflows`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `workflows_name_unique` (`name`);

--
-- Indexes for table `workflow_setup`
--
ALTER TABLE `workflow_setup`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `equipments_approveds`
--
ALTER TABLE `equipments_approveds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=220;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `inventory_items`
--
ALTER TABLE `inventory_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=734;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `item_categories`
--
ALTER TABLE `item_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `item_stock_details`
--
ALTER TABLE `item_stock_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=566;

--
-- AUTO_INCREMENT for table `maintenance_approveds`
--
ALTER TABLE `maintenance_approveds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `maintenance_items`
--
ALTER TABLE `maintenance_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `printing_prices`
--
ALTER TABLE `printing_prices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `requisitions`
--
ALTER TABLE `requisitions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=299;

--
-- AUTO_INCREMENT for table `requisition_docs`
--
ALTER TABLE `requisition_docs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `requisition_hirings`
--
ALTER TABLE `requisition_hirings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `requisition_items`
--
ALTER TABLE `requisition_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `requisition_rents`
--
ALTER TABLE `requisition_rents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `requisition_replacements`
--
ALTER TABLE `requisition_replacements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `requisition_returns`
--
ALTER TABLE `requisition_returns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `right`
--
ALTER TABLE `right`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=191;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `role_right`
--
ALTER TABLE `role_right`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=909;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `workflows`
--
ALTER TABLE `workflows`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `workflow_setup`
--
ALTER TABLE `workflow_setup`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
