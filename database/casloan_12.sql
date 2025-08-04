-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 09, 2022 at 07:04 AM
-- Server version: 10.4.20-MariaDB
-- PHP Version: 8.0.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `casloan`
--

-- --------------------------------------------------------

--
-- Table structure for table `bank_transfers`
--

CREATE TABLE `bank_transfers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bank_transfer_id` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transfer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transfer_name` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `valid_id` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bank_transfers`
--

INSERT INTO `bank_transfers` (`id`, `bank_transfer_id`, `user_id`, `transfer_type`, `transfer_name`, `account_number`, `account_name`, `valid_id`, `created_at`, `updated_at`) VALUES
(1, '2021wQH2UfJbdLR7zN7RGaPcEqQ7H1WxL0iIu6EHItilknCGL3duDx', '3', '1', '2', '002120081480', 'Richie Moratalla', 'E0205046561', '2021-09-01 14:56:04', '2021-09-01 14:56:04'),
(2, '2021GEcb2AtHnEUPpkJDp4ZSoGnjhf2cZ1bjiW84h6NO0YE3XCrd5O', '4', '3', '09950096099', NULL, NULL, 'to follow', '2021-09-07 18:09:04', '2021-09-07 18:09:04'),
(3, '2021R3rKGBQMZs1gg3vQ2Y6NZP1brbdtvfxq5qNzxlHI63zvguENlL', '5', '3', '09957807614', NULL, NULL, 'to follow', '2021-09-07 18:34:32', '2021-09-07 18:34:32'),
(4, '2021Stxlsj1n69UT0Js0CfNAhRs0ELuWzBxrriNkohWI1I6glEAHao', '6', '1', '9', '2579041652', 'MARY ANN AMADOR', 'to follow', '2021-09-08 15:56:51', '2021-09-08 15:56:51'),
(5, '2021kyJJntJHmWDY3KnlyqEwvK6SUi8MqgpsVt2lxZY8DVq0oINFNS', '7', '1', '2', '002480313553', 'JASMIN MARIE MACALINO', 'to follow', '2021-09-08 17:58:13', '2021-09-08 17:58:13'),
(6, '2021Rplz9tAyvxM2hMDbDJStd10Ca05UWUMzM9dwlPS5vlkwuvofgo', '8', '1', '11', '231110019236', 'APRIL ROSE BUENAFE', 'to follow', '2021-09-08 18:07:50', '2021-09-08 18:07:50'),
(7, '2021JyOdrujMBa5BvBdKRUtsKRPZsbYehYwAUKkUQRojg6QFoOxw0S', '9', '1', '2', '002730372586', 'ENNA MARIE DIRAIN', 'to follow', '2021-09-08 21:04:26', '2021-09-08 21:04:26'),
(8, '2021i1ZUeaHJBxFT8gTk2vyQ6EOK8pgKr1ecidp9umWpxu8ipnjywn', '10', '1', '11', '122110000956', 'MARISSA ARCENAL', '3384760953', '2021-09-08 21:17:09', '2021-09-08 21:17:09'),
(9, '202173zdaZxc2rtXaon0sc8rQ0EXpjyo1kVzm709UC0h81tqTWQ4d7', '11', '1', '9', '1669244572', 'Odetha A. Sevila', 'to follow', '2021-10-06 12:56:17', '2021-10-06 12:56:17'),
(10, '2021dQ1pGfU1pOsEsODio98gsnVdQyKEDKYcdR1lC1SqzgNadk9ENq', '13', '1', '4', '220710447610', 'JAY CRIS DOLLENTE', '0053808', '2021-11-08 11:32:30', '2021-11-08 11:32:30'),
(11, '2021f66TmgH7vPM0ug6c1UnEkCWOGLaPaCDt0i43GKolmgme01gYSl', '14', '1', '9', '3209269337', 'SHEINHOWER ALFAD', 'N/A', '2021-11-08 11:43:46', '2021-11-08 11:43:46'),
(12, '2021gfP86zV5yVasHQF1E1ONfbv4vKli8u0H76RRFlXvrrd3cMsdD0', '15', '2', '3', NULL, NULL, 'N/A', '2021-11-08 11:48:46', '2021-11-08 11:48:46'),
(13, '2021wJtPeeYVfDhUdLGHdH98gxaPUxAHF2B70eZtGKsmsKDYZGBaQW', '16', '1', '3', '4066005548', 'GINA TORRES', 'N/A', '2021-11-08 12:07:54', '2021-11-08 12:07:54'),
(14, '2021SFshMM2BX5d7G3LH7qxdez2jBj4G3VW6CBz3SJgkJuVbIO8oDh', '17', '3', '09167277244', NULL, NULL, 'n/a', '2021-11-08 12:20:56', '2021-11-08 12:20:56'),
(15, '2021SCZ5vWKoRhjgZdtSh1SeUaebVV7bUjEISTqsLyD3fpuOhi7hJa', '18', '1', '4', '243610065256', 'APHRIL CANLAS', 'to follow', '2021-12-13 16:49:00', '2021-12-13 16:49:00'),
(16, '2021iAoDzbYSGfyxlbguRHQXMHEYY24CovYeHLuz3UCJkicLirwN5H', '19', '1', '7', '0000010945798', 'RANDY VINLUAN', '0003475', '2021-12-13 17:11:05', '2021-12-13 17:11:05');

-- --------------------------------------------------------

--
-- Table structure for table `capital_funds`
--

CREATE TABLE `capital_funds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `amount` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_deposit` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `capital_funds`
--

INSERT INTO `capital_funds` (`id`, `amount`, `date_of_deposit`, `created_at`, `updated_at`) VALUES
(1, '10000', '2021-09-03', '2021-09-03 17:57:06', '2021-09-03 17:57:06');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_contact_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_work` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_of_loan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `terms` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `requirements` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `application_loan_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_by` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `client_id`, `client_name`, `client_contact_no`, `client_address`, `client_work`, `type_of_loan`, `terms`, `requirements`, `application_loan_status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'ced165163e51e06e01dc44c35fea3eaf', 'Elmer Capinpin', '09635162370', 'Brgy. Killo Sison, Pangasinan', 'Security Guard', '3', '5', 'BRGY. CLEARANCE,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-10-11 10:07:43', '2021-10-15 15:01:26'),
(2, 'cc540920e91f05e4f6e4beb72dd441ac', 'Marie Fe Cenabre', '09073028387', 'Brgy. Ariston East Asingan, Urdaneta City', 'Banking', '2', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,COMPANY ID,ATM WITH PIC,PROOF OF PAYSLIP,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-10-11 10:10:32', '2021-10-15 15:02:11'),
(3, '82cf9fa647dd1b3fbd9de71bbfb83fb2', 'JENNETH BERGADO', '09217056636', '#15 Domagas St. Brgy. Bayaoas Urdaneta City, Pangasinan', 'Parking Attendant', '3', '4', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,SKETCH OF HOME ADDRESS,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-10-11 10:15:26', '2021-10-15 15:02:45'),
(4, 'a527173445d117cbf177084bd34e60f2', 'Bella Ferrer', '09563444028', '#382 Cafloresan Brgy. Nancamaliran West Urdaneta City', 'Vendor', '3', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,SKETCH OF HOME ADDRESS,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-10-11 10:41:19', '2021-10-15 15:03:10'),
(5, 'd438e94a39b7f7986e0cefb826801769', 'Abigail Quinto', '09272216322', '#05 3rd St. Gracia Village Urdaneta City', 'Call Center Agent', '2', '3', 'PHOTOCOPY OF ID,ATM WITH PIC,PROOF OF PAYSLIP,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-10-11 10:57:58', '2021-10-15 15:04:05'),
(6, 'e5b546a8f4ea5a329bf0879d4fa694ae', 'ARNEL BASALLO', '09100735691', '#1066 ZONE 7 SITIO TABUYOC URDANETA CITY', 'VENDOR', '3', '4', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,SKETCH OF HOME ADDRESS,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-10-11 13:23:20', '2021-10-15 15:07:04'),
(7, '400e70d06ac952d601f3c690f005628e', 'KRIZA MIKA MONDARES', '09982152269', 'Brgy. Balangobong Binalonan', 'TRAVEL AND TOURS EMPLOYEE', '2', '4', 'PHOTOCOPY OF ID,COMPANY ID,ATM WITH PIC,PROOF OF PAYSLIP,SKETCH OF HOME ADDRESS,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-10-11 13:30:04', '2021-10-15 15:08:28'),
(8, '0da8b50c79e264eef2fcb9856d22fe76', 'EDUARDO SABADO', '09752024308', '#295 BRGY. LABIT PROPER URDANETA CITY', 'COMPANY DRIVER', '2', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,PROOF OF PAYSLIP,SKETCH OF HOME ADDRESS,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-10-12 15:05:59', '2021-10-30 12:19:50'),
(9, 'bfd00edd436b5048006cd7a2c0753c40', 'JESTON ESPIRITU', '09165549524', '#360 ASAN NORTE, SISON PANGASINAN', 'TEACHER', '2', '4', 'PHOTOCOPY OF ID,COMPANY ID,PROOF OF PAYSLIP,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-10-12 15:11:15', '2021-10-15 15:15:08'),
(10, '6f7b6fc969e90609fe52d789b471cc22', 'SHERLYN GANANCIAL', '09185303216', 'BRGY. POBLACION URDANETA CITY', 'SERVICE CENTER', '1', '5', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,SKETCH OF HOME ADDRESS,EVIDENCE THAT YOU OWN A BUSINESS,PROOF OF INCOME,CO-MAKER WITH VALID ID', '1', 'Marga Louise', 'accounting', '2021-10-12 15:14:24', '2021-10-15 15:20:37'),
(11, '3d141acc069ac4650875bf290d585386', 'LAURO GUIRUELA', '09306346226', '#273 BRGY. MAASIN MANGALDAN PANGASINAN', 'FOODCART BUSINESS', '3', '4', 'PHOTOCOPY OF ID,SKETCH OF HOME ADDRESS,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-10-12 15:34:15', '2021-10-15 15:21:40'),
(12, '2f144d9b8c5c68d72b85f28de3be3d43', 'INJEMAR DEANG', '09152536056', 'BRGY SAN VICENTE CENTRO URDANETA CITY', 'SALON', '1', '5', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,SKETCH OF HOME ADDRESS,EVIDENCE THAT YOU OWN A BUSINESS', '1', 'Marga Louise', 'accounting', '2021-10-13 10:25:18', '2021-10-15 15:22:17'),
(13, '7d47dfe997ab64d66df5bfcebc582c61', 'REY HONRADO', '09154508420', 'BRGY. NANCAMALIRAN EAST URDANETA CITY', 'MANAGER', '3', '3', 'PHOTOCOPY OF ID,SKETCH OF HOME ADDRESS,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-10-13 10:27:55', '2021-10-15 15:22:55'),
(14, 'df512eeeb534603f898c6239f2cd2917', 'AIRA JIMENEZ', '00000000000', 'BRGY. STA. LUCIA URDANETA CITY', 'VENDOR', '2', '5', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,EVIDENCE THAT YOU OWN A BUSINESS,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-10-13 10:31:00', '2021-10-15 15:28:50'),
(15, '9432118da2fe26fea6c0ebaebbbded5b', 'ERIC DISMAYA', '00000000000', 'STO. DOMINGO URDANETA CITY', 'TRICYCLE DRIVER', '3', '4', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-10-13 10:33:29', '2021-10-15 15:35:02'),
(16, '770b5505bab85eb2e2b4793da0a4fa11', 'ALEJANDRO VILLANUEVA', '09661580259', 'Brgy. San Vicente East Urdaneta City', 'Driver', '2', '4', 'PHOTOCOPY OF ID,COMPANY ID,PROOF OF PAYSLIP,SKETCH OF HOME ADDRESS,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-10-13 13:09:46', '2021-10-15 15:38:15'),
(17, 'cdf91101b59a8c4dcb35d58c6f293d69', 'KARLA TRYSHA TAACA', '09568175078', '#319 PUROK MAHARLIKA BRGY. STO. DOMINGO URDANETA CITY', 'INSTRUCTOR', '2', '4', 'PHOTOCOPY OF ID,COMPANY ID,ATM WITH PIC,PROOF OF PAYSLIP,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-10-15 08:07:55', '2021-10-15 15:38:42'),
(18, '9ffaf8351cd571fabeb210c0170608ef', 'JONATHAN LAPENA', '00000000000', 'BRGY. STO. DOMINGO URDANETA CITY', 'SALES CLERK', '2', '6', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,PROOF OF PAYSLIP,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-10-15 08:17:07', '2021-10-15 15:41:26'),
(19, '1120bfa29a3a834428dc477b68e2c872', 'RONALDO SALAZAR', '09279553539', 'BRGY. PINMALUDPOD', 'SALON', '1', '5', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,EVIDENCE THAT YOU OWN A BUSINESS,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-10-15 08:20:20', '2021-10-15 15:41:57'),
(20, '480fbc32d20a27afb7776b33790ca355', 'JILLIAN RONDARIS', '09770291671', 'LAS VILLAS BLK 6 BRGY. CATABLAN URDANETA CITY', 'LGU URDANETA CITY', '2', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,COMPANY ID,ATM WITH PIC,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-10-15 08:45:40', '2021-10-15 15:42:29'),
(21, '0dcca3fa1b2fc28fc4b95fa41f258378', 'IRENEO BRAVO', '09122715490', 'BRGY. PALINA EAST URDANETA CITY', 'FARMER', '3', '1', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-10-15 08:51:31', '2021-10-30 12:18:48'),
(22, '694eb0dbf2862a890290ad783f954bf3', 'RODOLFO TUALLA', '00000000000', 'BRGY. PALINA WEST URDANETA CITY', 'TRICYCLE DRIVER', '3', '4', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-10-15 08:59:21', '2021-10-15 15:42:58'),
(23, '03980be0673822e07efde38055318ba3', 'RAMON JIMENEZ', '09151993255', 'BRGY. STA. LUCIA URDANETA CITY', 'TRICYCLE DRIVER', '3', '5', 'PHOTOCOPY OF ID,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-10-15 09:11:15', '2021-10-15 15:43:27'),
(24, '999bdf6ddb5ca37f9ff35e58a6fff47b', 'FLORDELUNA VALDE', '00000000000', 'BRGY. STO. DOMINGO URDANETA CITY', 'VENDOR', '3', '1', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-10-15 09:13:43', '2021-10-15 15:44:18'),
(25, '98ab5524446b359535c9517372b400d5', 'REX VELASCO', '09120312837', 'BRGY. SAN VICENTE CENTRO URDANETA CITY', 'CRA', '2', '4', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,COMPANY ID,PROOF OF PAYSLIP,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-10-20 08:09:23', '2021-10-30 12:19:10'),
(26, 'fdb0a69704dd748e6556bff80b2b94b0', 'Jonathan Andrada', '09271137902', 'Brgy. Labit Proper Urdaneta City', 'Security Guard', '2', '5', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,PROOF OF PAYSLIP', '1', 'Marga Louise', 'accounting', '2021-11-11 09:26:56', '2021-11-25 00:34:24'),
(27, '743e9333669617be882eead6ed4745d1', 'Eduardo Andrada', '09457451074', 'Brgy. Labit Proper Urdaneta City', 'BHF', '3', '5', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,SKETCH OF HOME ADDRESS,ORIGINAL COPY OF OR CR,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-11-11 09:31:49', '2021-11-25 00:32:08'),
(28, 'd201419a18160487fa03dfc1addd219a', 'Michelle Duque', '09129959167', 'Ambrocio St. Brgy. Poblacion Urdaneta City', 'Retail/Cashier', '2', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,COMPANY ID,ATM WITH PIC,PROOF OF PAYSLIP,SKETCH OF HOME ADDRESS,PROOF OF INCOME,CO-MAKER WITH VALID ID', '1', 'Marga Louise', 'accounting', '2021-11-11 09:37:22', '2021-11-25 00:30:32'),
(29, '08a3c25d2023eb83d2510fbf7b9e786d', 'Aljon Olinares', '09163019286', '#324 Brgy. Tombod Villasis Pangasinan', 'Stock Clerk', '2', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,COMPANY ID,ATM WITH PIC,PROOF OF PAYSLIP,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-11-11 09:40:22', '2021-11-25 00:29:52'),
(30, 'b5a14f0392a634c8291b2c76f3d662f4', 'Christopher Liberato', '09954085015', 'E-Jacinto St. Brgy. Bayaoas', 'Marketing Department', '2', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,COMPANY ID,PROOF OF PAYSLIP,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-11-11 09:42:49', '2021-11-25 00:28:48'),
(31, '79e5736527552ddc8fd871ef7cce3cfc', 'Paulo Eufemia', '09367856637', '#37 Zone 1 Brgy. Sta. Lucia Urdaneta City', 'Stockman', '2', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,COMPANY ID,ATM WITH PIC,PROOF OF PAYSLIP,SKETCH OF HOME ADDRESS,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-11-11 09:50:22', '2021-11-25 00:28:22'),
(32, 'b684c3e50210eefca8494574456dd36f', 'Herbert Arangorin', '09124258261', 'Sitio Tabuyoc Brgy. Cayambanan Urdaneta City', 'Tricycle Driver', '3', '4', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,COMPANY ID,SKETCH OF HOME ADDRESS,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-11-11 09:54:10', '2021-11-25 00:28:01'),
(33, '4ce34d579cf97c9cd75879d955eeea32', 'Jimhelyn Evangelista', '09612278462', 'Block 1 Lot 7 and 8 Dona Olympia Brgy. Sto. Domingo Urdaneta City', 'Secretary', '2', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,COMPANY ID,PROOF OF PAYSLIP,SKETCH OF HOME ADDRESS,PROOF OF INCOME,CO-MAKER WITH VALID ID', '1', 'Marga Louise', 'accounting', '2021-11-11 10:02:13', '2021-11-25 00:27:27'),
(34, '82dd49f7e245e54af9641fa00a0faba9', 'Aries Marquez', '09953505289', '#711 Zone 7 Brgy. Camanang Riverside Urdaneta City', 'Tricycle Driver', '3', '5', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-11-20 10:18:36', '2021-11-25 00:26:32'),
(35, '1baa4a4b7db229f48900fda334d79566', 'Raymund Mejillano', '09663202963', '#159 Zone 3 Brgy. Tabuyoc Binalonan Pangasinan', 'Warehouseman', '2', '5', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,COMPANY ID,ATM WITH PIC,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-11-20 10:33:07', '2021-11-25 00:26:02'),
(36, 'e97ad12b3a354424a7dc9e7fd5d9d50b', 'Freddie Magalong', '09304391190', 'Brgy. Palina East Urdaneta City', 'Tricycle Driver', '3', '4', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,SKETCH OF HOME ADDRESS,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-11-20 10:38:36', '2021-11-25 00:20:07'),
(37, 'fa1541aa11d2125557322b6792ab74df', 'Michael Angelo Maling', '09157640893', 'Zone 2 Brgy. Nancamaliran West Urdaneta City', 'Maintenance', '2', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,COMPANY ID,SKETCH OF HOME ADDRESS,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-11-20 10:42:53', '2021-11-25 00:19:31'),
(38, 'b172b209d3a74493af42b06963ed4b6b', 'Philip Niturada', '00000000000', 'Brgy. Palina East Urdaneta City', 'Tricycle Driver', '3', '4', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,SKETCH OF HOME ADDRESS,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-11-20 10:53:11', '2021-11-25 00:18:07'),
(39, '376f1a7f41835d2904eed419a0abcf09', 'Manny Casipit', '09517462569', 'BAyabas St. Brgy. San Vicente Centro Urdaneta City', 'Security Guard', '2', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,COMPANY ID,SKETCH OF HOME ADDRESS,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-11-20 13:22:55', '2021-11-25 00:17:00'),
(40, 'd185b1f39dcd439c1a2150406c923e8d', 'Manny Jimenez', '00000000000', 'Brgy. Sta. Lucia Urdaneta City', 'Tricycle Driver', '3', '4', NULL, '1', 'Marga Louise', 'accounting', '2021-11-20 13:47:44', '2021-11-24 19:41:58'),
(41, '79e26a0953a62ba3628de2435e153bd3', 'Alexander Jacob', '09613434159', '#82 Anonas West Urdaneta City', 'Financing', '3', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,COMPANY ID,PROOF OF PAYSLIP,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-11-20 14:08:54', '2021-11-24 19:37:55'),
(42, '9c5b9e83a10ca30fb7daf79ad439cc55', 'Peter John Tabion', '09636121657', '#122 Zone 2 Brgy. Sto. Domingo', 'Computer Technician', '3', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,SKETCH OF HOME ADDRESS,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-11-20 14:15:05', '2021-11-24 19:37:30'),
(43, 'f608dd3ff1d7ae65b0541c8f59bdc486', 'Dennis Ragasa', '09513086662', 'Brgy. Cayambanan Sitio Tabuyoc Urdaneta City', 'Pahenante', '3', '4', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,SKETCH OF HOME ADDRESS,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-11-20 14:23:39', '2021-11-24 19:36:53'),
(44, '6153a25fcd05b3cd04f5b5acf80acff8', 'Martin Cabais', '09753720378', '#515 Brgy. Nancayasan Urdaneta City', 'Sari Sari Store Owner', '1', '4', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,SKETCH OF HOME ADDRESS,EVIDENCE THAT YOU OWN A BUSINESS,PROOF OF INCOME', '1', 'Marga Louise', 'accounting', '2021-11-20 14:32:04', '2021-11-24 19:36:19'),
(45, '8842f56e1d416f60ef21419a3011328d', 'Virgillo Cuison', '09074301613', 'Fangon St. Bgry. Poblacion Urdaneta City', 'Teacher', '2', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,PROOF OF PAYSLIP', '1', 'Marga Louise', 'accounting', '2021-11-20 14:36:04', '2021-11-24 19:35:46'),
(46, '3ce4918dd6beee046b36480440cbbd33', 'Felix Daligdig', '09777739130', 'Brgy. Palina West Urdaneta City', 'Tricycle Driver', '3', '3', 'PHOTOCOPY OF ID,BRGY. CLEARANCE,ORIGINAL COPY OF OR CR', '1', 'Marga Louise', 'accounting', '2021-11-20 14:38:25', '2021-11-24 19:35:22');

-- --------------------------------------------------------

--
-- Table structure for table `collateral_reports`
--

CREATE TABLE `collateral_reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payments_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `loan_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount_approved` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `principal_interest` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `deposit_slips`
--

CREATE TABLE `deposit_slips` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_code` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `control_number` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deposit_status` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `deposit_slips`
--

INSERT INTO `deposit_slips` (`id`, `user_id`, `transaction_code`, `image`, `control_number`, `remarks`, `deposit_status`, `created_at`, `updated_at`) VALUES
(1, '3', '2021xrd1qHXZ8t8VQoYCzjtYEIug5yG7OHKNayvlx36Urhlsd10XBk', '2021DP5JD.png', 'undefined', 'PLEASE BE REMIND THAT P50.00 CHARGE BY THE BANK ARE ALREADY  DEDUCTED.', '3', '2021-09-01 14:56:05', '2021-11-29 12:23:24'),
(2, '4', '2021VEYX13ehczBdkfwt5TUYWeBDV56QeVsB9VLWjqYp5GrICCT5EA', '2021JYZIY.jpg', 'undefined', 'please mark as claimed after received for monitoring purposes in our end', '3', '2021-09-07 18:09:04', '2021-12-13 16:34:16'),
(3, '5', '2021dUaCDIAF4VGLtXtxK9kK6WoJBcDkGjH1y1hPANx6jOrWboEO4n', '2021J2R9A.jpg', 'undefined', 'Please click the Claim button once you receive your Cash Out Amount for our monitoring purposes.', '3', '2021-09-07 18:34:32', '2021-12-14 10:44:20'),
(4, '6', '2021jDAKNbzZDcLJ40VZjTyrbbhymmQPmnDcZ6pQuIBsd8QKzTbnAb', NULL, NULL, NULL, NULL, '2021-09-08 15:56:51', '2021-09-08 15:56:51'),
(5, '7', '2021zKiCJQgKXji6pDAcrqjMKIlsSKWwkoBv6nObavadrXhYYnxnxk', '20215P1KH.jpg', 'undefined', 'Reminders: lease click the Claim Button after received the Profit.', '3', '2021-09-08 17:58:13', '2021-12-13 20:26:42'),
(6, '8', '2021EnnRPe4amcqT82iwjRPkYxx4MdwiXKsintPqEXQ3Ao09KHTJ4a', '2021SYRDX.jpg', 'undefined', 'Please be remind that P15.00 are deducted to your Cash Out Request. \n\nKindly click as claim after checked', '3', '2021-09-08 18:07:50', '2021-12-14 10:10:33'),
(7, '9', '2021dxuG5yy3MVeqGK7kzp1acBrFI1Z9xsxRf7DKF2207U4qO0wxf2', NULL, NULL, NULL, NULL, '2021-09-08 21:04:26', '2021-09-08 21:04:26'),
(8, '10', '2021gOV3YdYnSx44s2qTnvtEsWIdVPUhZ2hn5hBmP59V53T5KjDLK4', NULL, NULL, NULL, NULL, '2021-09-08 21:17:09', '2021-09-08 21:17:09'),
(9, '11', '2021WH8RSYbOHARQsHKT8HRFXu9UEHZGTSg2tVGzIn5Bghu9Q4Dy3Y', '20212FJQS.jpg', 'undefined', NULL, '3', '2021-10-06 12:56:17', '2021-12-13 19:02:46'),
(10, '13', '2021JSSZYcuK83O2LAkMcI9GTt3KUzVXxrRiVAXm44AEOaErIblx0d', NULL, NULL, NULL, NULL, '2021-11-08 11:32:30', '2021-11-08 11:32:30'),
(11, '14', '2021HtNt0f55rXouag0e2yIf5vnUq6wyPjID99XEQ27Lct1D7zQ3XI', NULL, NULL, NULL, NULL, '2021-11-08 11:43:46', '2021-11-08 11:43:46'),
(12, '15', '2021scGcQjQO7ml5qKDUdVO7ynRTIEG5nvFIlFmj3K8jRyRsECwykc', '2021I7JK3.png', '1234567890', 'Please click the Claim button once you receive your Cash Out Amount for our monitoring purposes.', '3', '2021-11-08 11:48:46', '2021-12-14 11:10:11'),
(13, '16', '2021sfuw09b0KcsmyacTOzRzMt54PRxKD00xriWU795RnTq6QxMmDk', NULL, NULL, NULL, NULL, '2021-11-08 12:07:54', '2021-11-08 12:07:54'),
(14, '17', '2021Y9jDdVJ4CAqW3rKhr93FwMZFZnFF25Ybzl2Zy72AQ4MUpViLEn', NULL, NULL, NULL, NULL, '2021-11-08 12:20:56', '2021-11-08 12:20:56'),
(15, '18', '20213JtesyaRuIoHUPQ27S5KsyBFC5qMRDgv1yyXcmfx8RlZDubmbJ', NULL, NULL, NULL, NULL, '2021-12-13 16:49:00', '2021-12-13 16:49:00'),
(16, '19', '2021jkZi0G4WHAXAr1JJtrmrhtzRGdixgHs6rX83ZffVJ8ZbYH7ZRq', NULL, NULL, NULL, NULL, '2021-12-13 17:11:05', '2021-12-13 17:11:05');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int(11) NOT NULL,
  `date_expenses` date DEFAULT NULL,
  `type_expenses` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tin_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `invoice_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `name`, `description`, `amount`, `date_expenses`, `type_expenses`, `tin_no`, `invoice_no`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Marga Louise', 'Agent Commission', 140, '2021-05-21', '1', NULL, NULL, NULL, '2022-01-20 11:13:32', '2022-01-20 11:13:32'),
(2, 'Marga Louise', 'Gas Expense', 100, '2021-05-25', '1', NULL, NULL, NULL, '2022-01-20 11:15:40', '2022-01-20 11:15:40'),
(3, 'Marga Louise', 'Gas Expense', 50, '2021-06-02', '1', NULL, NULL, NULL, '2022-01-21 09:34:30', '2022-01-21 09:34:30'),
(4, 'Marga Louise', 'Fare Expense', 100, '2021-06-15', '1', NULL, NULL, NULL, '2022-01-21 09:35:34', '2022-01-21 09:35:34'),
(5, 'Marga Louise', 'Office Supply (Eraser)', 10, '2021-06-23', '1', NULL, NULL, NULL, '2022-01-21 09:36:18', '2022-01-21 09:36:18'),
(6, 'Marga Louise', 'Gas Expense', 40, '2021-06-26', '1', NULL, NULL, NULL, '2022-01-21 09:37:02', '2022-01-21 09:37:02'),
(7, 'Marga Louise', 'Office Supply', 50, '2021-06-29', '1', NULL, NULL, NULL, '2022-01-21 09:52:52', '2022-01-21 09:52:52'),
(8, 'Marga Louise', 'Gasoline Expense', 50, '2021-07-05', '1', NULL, NULL, NULL, '2022-01-21 09:56:06', '2022-01-21 09:56:06'),
(9, 'Marga Louise', 'Notary of Loan Agreement', 500, '2021-07-07', '1', NULL, NULL, NULL, '2022-01-21 09:57:13', '2022-01-21 09:57:13'),
(10, 'Marga Louise', 'Fare Expense', 80, '2021-07-15', '1', NULL, NULL, NULL, '2022-01-21 10:03:36', '2022-01-21 10:03:36'),
(11, 'Marga Louise', 'J&T Express Client Files', 1945, '2021-08-21', '2', '78522227861', 'n/a', NULL, '2022-01-21 10:16:37', '2022-01-21 10:16:37'),
(12, 'Marga Louise', '4 pcs. printer ink', 1070, '2021-08-25', '1', NULL, NULL, NULL, '2022-01-21 10:20:35', '2022-01-21 10:20:35'),
(13, 'Marga Louise', 'Office Supply', 44, '2021-08-28', '1', NULL, NULL, NULL, '2022-01-21 10:22:42', '2022-01-21 10:22:42'),
(14, 'Marga Louise', 'Office Supplies', 320, '2021-08-30', '1', NULL, NULL, NULL, '2022-01-21 10:23:37', '2022-01-21 10:23:37'),
(15, 'Marga Louise', 'Gas Expense', 50, '2021-09-03', '1', NULL, NULL, NULL, '2022-01-21 10:30:41', '2022-01-21 10:30:41'),
(16, 'Marga Louise', 'LBC Padala Investor Documents', 190, '2021-09-03', '2', 'UD9021000000', 'N/A', NULL, '2022-01-21 10:32:14', '2022-01-21 10:32:14'),
(17, 'Marga Louise', 'Air Humidifier', 1526, '2021-09-03', '2', '78522227861', 'n/a', NULL, '2022-01-21 10:33:19', '2022-01-21 10:33:19'),
(18, 'Marga Louise', 'LBC EXPESS', 155, '2021-09-04', '2', 'UDA021000000', 'UDA021000000', NULL, '2022-01-21 10:57:18', '2022-01-21 10:57:18'),
(19, 'Marga Louise', 'LBC EXPRESS', 190, '2021-09-04', '2', 'UDA02100000', 'N/A', NULL, '2022-01-21 10:59:05', '2022-01-21 10:59:05'),
(20, 'Marga Louise', 'JEA PRINTING SERVICES', 810, '2021-09-07', '2', '481-814-994', 'N/A', NULL, '2022-01-21 11:10:11', '2022-01-21 11:10:11'),
(21, 'Marga Louise', 'PRINT MY WORLD (CAS LOAN TSHIRT)', 4950, '2021-09-14', '2', '246-413-302-000', 'N/A', NULL, '2022-01-21 11:11:52', '2022-01-21 11:11:52'),
(22, 'Marga Louise', 'ROLAND DRY SEAL(CAS LOAN DRY SEALED)', 2900, '2021-09-18', '2', '000-056-694-207', 'N/A', NULL, '2022-01-21 11:16:04', '2022-01-21 11:16:04'),
(23, 'Marga Louise', 'J&T EXPRESS(LIENT DOCUMENTS)', 107, '2021-09-20', '2', '483-061-684-000', 'N/A', NULL, '2022-01-21 11:17:35', '2022-01-21 11:17:35'),
(24, 'Marga Louise', 'JL AUTO STAMP(CAS Loan Stamp (For Loan Approved and Loan Paid)', 4667, '2021-10-01', '2', '750-242-801', 'N/A', NULL, '2022-01-21 11:18:57', '2022-01-21 11:18:57'),
(25, 'Marga Louise', 'J&T (CLIENT DOCUMENT)', 1858, '2021-10-18', '2', '000-56-694-207', 'N/A', NULL, '2022-01-21 11:20:13', '2022-01-21 11:20:13'),
(26, 'Marga Louise', 'GAS EXPENSE', 50, '2021-10-04', '1', NULL, NULL, NULL, '2022-01-21 11:24:30', '2022-01-21 11:24:30'),
(27, 'Marga Louise', 'GAS EXPENSE', 50, '2021-10-05', '1', NULL, NULL, NULL, '2022-01-21 11:25:37', '2022-01-21 11:25:37'),
(28, 'Marga Louise', 'GAS EXPENSE', 50, '2021-10-08', '1', NULL, NULL, NULL, '2022-01-21 11:36:41', '2022-01-21 11:36:41'),
(29, 'Marga Louise', 'GAS EXPENSE', 40, '2021-10-13', '1', NULL, NULL, NULL, '2022-01-21 11:37:11', '2022-01-21 11:37:11'),
(30, 'Marga Louise', 'GAS EXPENSE', 40, '2021-10-13', '1', NULL, NULL, NULL, '2022-01-21 11:37:49', '2022-01-21 11:37:49'),
(31, 'Marga Louise', 'GAS EXPENSE', 50, '2021-10-15', '1', NULL, NULL, NULL, '2022-01-21 11:38:26', '2022-01-21 11:38:26'),
(32, 'Marga Louise', 'GAS EXPENSE', 50, '2021-10-16', '1', NULL, NULL, NULL, '2022-01-21 11:42:47', '2022-01-21 11:42:47'),
(33, 'Marga Louise', 'GAS EXPENSE', 150, '2021-11-05', '1', NULL, NULL, NULL, '2022-01-21 11:43:53', '2022-01-21 11:43:53'),
(34, 'Marga Louise', 'GAS EXPENSE', 50, '2021-11-10', '1', NULL, NULL, NULL, '2022-01-21 11:44:27', '2022-01-21 11:44:27'),
(35, 'Marga Louise', 'GAS EXPENSE', 100, '2021-11-12', '1', NULL, NULL, NULL, '2022-01-21 11:44:55', '2022-01-21 11:44:55'),
(36, 'Marga Louise', 'GAS EXPENSE', 100, '2021-11-18', '1', NULL, NULL, NULL, '2022-01-21 11:45:25', '2022-01-21 11:45:25'),
(37, 'Marga Louise', 'GAS EXPENSE', 50, '2021-11-20', '1', NULL, NULL, NULL, '2022-01-21 11:45:49', '2022-01-21 11:45:49'),
(38, 'Marga Louise', 'GAS EXPENSE', 100, '2021-11-24', '1', NULL, NULL, NULL, '2022-01-21 11:46:27', '2022-01-21 11:46:27'),
(39, 'Marga Louise', '003 BLK (FOR CAS LOAN)', 245, '2021-11-24', '2', '941-874-214-000', 'N/A', NULL, '2022-01-21 11:47:25', '2022-01-21 11:47:25'),
(40, 'Marga Louise', 'A4 BOND PAPER (CAS LOAN)', 190, '2021-11-26', '2', '941-874-214-000', 'N/A', NULL, '2022-01-21 11:48:13', '2022-01-21 11:48:13'),
(41, 'Marga Louise', 'GAS EXPENSE', 250, '2021-11-30', '1', NULL, NULL, NULL, '2022-01-21 11:48:40', '2022-01-21 11:48:40'),
(42, 'Marga Louise', 'GAS EXPENSE', 50, '2021-12-04', '1', NULL, NULL, NULL, '2022-01-21 11:49:20', '2022-01-21 11:49:20'),
(43, 'Marga Louise', 'GAS EXPENSE', 40, '2021-12-06', '1', NULL, NULL, NULL, '2022-01-21 11:49:40', '2022-01-21 11:49:40'),
(44, 'Marga Louise', 'GAS EXPENSE', 100, '2021-12-08', '1', NULL, NULL, NULL, '2022-01-21 11:50:08', '2022-01-21 11:50:08'),
(45, 'Marga Louise', 'GAS EXPENSE', 100, '2021-12-15', '1', NULL, NULL, NULL, '2022-01-21 11:50:32', '2022-01-21 11:50:32'),
(46, 'Marga Louise', 'LBC (LIENT DOCUMENT)', 155, '2021-12-16', '2', '000-782-140-0083', 'N/A', NULL, '2022-01-21 11:51:25', '2022-01-21 11:51:25'),
(47, 'Marga Louise', 'GAS EXPENSE', 100, '2021-12-17', '1', NULL, NULL, NULL, '2022-01-21 11:51:49', '2022-01-21 11:51:49');

-- --------------------------------------------------------

--
-- Table structure for table `e_wallets`
--

CREATE TABLE `e_wallets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ewallet_amount` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `profit_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `e_wallets`
--

INSERT INTO `e_wallets` (`id`, `user_id`, `ewallet_amount`, `profit_date`, `created_at`, `updated_at`) VALUES
(1, '3', '0', '2022-02-27', '2021-09-01 14:56:05', '2022-02-08 18:14:50'),
(2, '4', '0', '2022-03-01', '2021-09-07 18:09:04', '2022-02-08 18:13:10'),
(3, '5', '-56', '2022-03-01', '2021-09-07 18:34:32', '2021-12-14 10:36:06'),
(4, '6', '1028', '2022-03-01', '2021-09-08 15:56:51', '2021-12-03 13:41:17'),
(5, '7', '-28', '2022-03-01', '2021-09-08 17:58:13', '2021-12-02 11:09:45'),
(6, '8', '0', '2022-03-01', '2021-09-08 18:07:50', '2021-12-01 16:07:44'),
(7, '9', '1028', '2022-03-01', '2021-09-08 21:04:26', '2021-12-01 18:56:35'),
(8, '10', '2004', '2022-03-02', '2021-09-08 21:17:09', '2022-02-08 00:59:48'),
(9, '11', '7024', '2022-03-30', '2021-10-06 12:56:17', '2021-12-30 08:49:04'),
(10, '13', '2004', '2022-04-02', '2021-11-08 11:32:30', '2022-02-03 21:15:15'),
(11, '14', '0', '2022-03-01', '2021-11-08 11:43:46', '2021-12-16 20:27:29'),
(12, '15', '0', '2022-03-01', '2021-11-08 11:48:46', '2021-12-16 22:08:13'),
(13, '16', '1028', '2022-03-01', '2021-11-08 12:07:54', '2021-12-09 18:39:53'),
(14, '17', '1028', '2022-03-01', '2021-11-08 12:20:56', '2021-11-08 12:20:56'),
(15, '18', '0', '2022-03-02', '2021-12-13 16:49:00', '2021-12-13 16:49:00'),
(16, '19', '0', '2022-02-16', '2021-12-13 17:11:05', '2022-02-06 15:45:23');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `investments`
--

CREATE TABLE `investments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(100) NOT NULL,
  `slot_id` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `investor_code` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slot_amount` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `investment_amount` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_registration` date DEFAULT NULL,
  `invest_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `investments`
--

INSERT INTO `investments` (`id`, `user_id`, `slot_id`, `investor_code`, `address`, `slot_amount`, `investment_amount`, `date_registration`, `invest_status`, `created_at`, `updated_at`) VALUES
(1, 3, '2021ehgbOJxN8kFC5s7ZygE1RrImt7BA3rbixaHsHYr3pMF9BIoFnJ', 'INVSTR001', '08 Acacia Street Saint Martin Subdivisions, Mahogany Homes, Bagumbayan Taguig City', NULL, '250000', '2021-09-01', '1', '2021-09-01 14:56:04', '2021-09-16 14:13:35'),
(2, 4, '20217kESbwIGGIYjOMkyPbTZRYtINJYmgKRhmxMSWEpzFsDNnkHu3v', 'INVSTR002', '#50 1st sitio tibangan brgy. dolores taytay rizal', '10000.00', NULL, '2021-09-01', '1', '2021-09-07 18:09:04', '2021-09-07 18:09:04'),
(3, 5, '2021zGv0Y6HQDtnHmUc6YM33VSlvtSLepFNDK1AgqfzHUgxbygXx8L', 'INVSTR003', 'Sta. Maria Samon Pangasinan', '20000.00', NULL, '2021-09-01', '1', '2021-09-07 18:34:32', '2021-09-07 18:34:32'),
(4, 6, '2021tyPKvYk1K0rAi07jHklIyXSWzV912j6i0UntOxATctOx0t9hZ5', 'INVSTR004', '1673 Balic balic Sta Rita Olongapo City', '10000.00', NULL, '2021-09-01', '1', '2021-09-08 15:56:51', '2021-09-08 15:56:51'),
(5, 7, '20214gGH9kHILa5uIsseV0lA7qrMKP29V5BhgzxqmxqVha3Ih7Kuma', 'INVSTR005', 'San Isidro Sta Ana Pampanga', '10000.00', NULL, '2021-09-08', '1', '2021-09-08 17:58:13', '2021-09-08 17:58:13'),
(6, 8, '2021NZxZenqCcIgpKWpbnCLA0aGHiBGGO1mkjPqX5hzsrfj2XSVMQi', 'INVSTR006', 'B19 L14 Golden Hills Panorama Brgy. Loma De Gato, Marilao Bulacan', '10000.00', NULL, '2021-09-08', '1', '2021-09-08 18:07:49', '2021-09-08 18:07:49'),
(7, 9, '2021g0tYDMrNz7bgykW67C5w7lg7HcTKQs8GRz7pw0BlW4TWEeq1Wv', 'INVSTR007', 'Centro Lal-lo Cagayan', '10000.00', NULL, '2021-09-08', '1', '2021-09-08 21:04:26', '2021-09-08 21:04:26'),
(8, 10, '2021otlj8aFRrPqFH6NLmG5j2hb6KKioKDQcmLnKyYiP6XWM3lXC2N', 'INVSTR008', '2 Taff St. Green Hills West San Juan City Metro Manila Philippines', NULL, '20000', '2021-09-08', '1', '2021-09-08 21:17:09', '2021-09-08 21:17:09'),
(9, 11, '2021xdG1Hku4nQmQG0EY8zsYoBAiiNbqxhXCCtOxUMBagDHpFaRCya', 'INVSTR009', 'Brgy. Alinaay Cabugao Ilocos Sur', NULL, '50000', '2021-09-01', '1', '2021-10-06 12:56:17', '2021-10-06 12:56:17'),
(10, 13, '2021yg4fWq8eBhXYNnfNO37QwEcC0OnpH4DJLLJcK4xSsqlzRKcvnu', 'INVSTR0010', '#99 BRGY. BUGAYONG BINALONAN, PANGASINAN', NULL, '20000', '2021-11-08', '1', '2021-11-08 11:32:30', '2021-11-08 11:32:30'),
(11, 14, '2021bpap3bUO5X1IcqlYyHHF7JEbwysjbn29RGv551xyIb8x4OaKBJ', 'INVSTR0011', 'BLOCK 1 LOT 26 GROTTO VILLE HOMES, BRGY. GRACEVILLE, SAN JOSE DEL MONTE, BULACAN 3023', NULL, '300000', '2021-11-08', '1', '2021-11-08 11:43:46', '2021-11-08 11:43:46'),
(12, 15, '2021dmBZsOeazGYPDxR5bw7lg2LNwKVLKcHUvVKyk1DfFOIKAFMZuo', 'INVSTR0012', 'PUROK 2 BRGY. LAPSING MONCADA TARLAC', '10000.00', NULL, '2021-11-08', '1', '2021-11-08 11:48:46', '2021-11-08 11:48:46'),
(13, 16, '2021bqd7HB7fWyN7d8D6WfWpQVgaGDsNEvVqOcTv87O9PiQnHeJ7J7', 'INVSTR0013', 'IMBALBALATONG,POZORRUBIO PANGASINAN', '10000.00', NULL, '2021-11-08', '1', '2021-11-08 12:07:54', '2021-11-08 12:07:54'),
(14, 17, '2021jxzSkYH3imF0fHPAX1ZyF6fMHPQrCQiN12T09klBZS3lkRjiGn', 'INVSTR0014', 'Poblacion Urdaneta City, Pangasinan', '1300000.00', NULL, '2021-11-08', '1', '2021-11-08 12:20:56', '2021-11-08 12:20:56'),
(15, 18, '2021CE951SNfWk07LrjoUcIvfKtbhUbO5ncfRUzqYineVc3x5ndFwK', 'INVSTR0015', 'via Sicilia 42 Sesto san Giovanni Milan Italy', NULL, '100000', '2021-12-13', '1', '2021-12-13 16:49:00', '2021-12-13 16:49:00'),
(16, 19, '2021UnPpOiAtpz4FftFKjC1cXzrg3ecoAoFM073ozvcvi6k3QzIE7Q', 'INVSTR0016', '425 BANAOANG, STA. BARBARA PANGASINAN 2419', NULL, '50000', '2021-12-13', '1', '2021-12-13 17:11:05', '2021-12-13 17:11:05'),
(17, 3, '2021ehgbOJxN8kFC5s7ZygE1RrImt7BA3rbixaHsHYr3pMF9BIoFnJ', 'INVSTR001', '08 Acacia Street Saint Martin Subdivisions, Mahogany Homes, Bagumbayan Taguig City', NULL, '50000', '2021-09-03', '1', '2021-09-01 14:56:04', '2021-09-16 14:13:35'),
(18, 11, '2021xdG1Hku4nQmQG0EY8zsYoBAiiNbqxhXCCtOxUMBagDHpFaRCya', 'INVSTR009', 'Brgy. Alinaay Cabugao Ilocos Sur', NULL, '20000', '2021-10-01', '1', '2021-10-06 12:56:17', '2021-10-06 12:56:17'),
(19, 3, '2021ehgbOJxN8kFC5s7ZygE1RrImt7BA3rbixaHsHYr3pMF9BIoFnJ', 'INVSTR001', '08 Acacia Street Saint Martin Subdivisions, Mahogany Homes, Bagumbayan Taguig City', NULL, '300000', '2021-11-27', '1', '2022-01-05 19:51:24', '2022-01-05 19:51:24'),
(23, 13, 'hvh9z4QIM0zuC0FwkMaFN6KwmDkeWYv8INcueHW4ITf5TtfavA', 'INVSTR0010', '#99 BRGY. BUGAYONG BINALONAN, PANGASINAN', NULL, '30000', '2022-02-02', '1', '2022-02-03 00:17:37', '2022-02-03 00:17:37');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `loan_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `application_date` date NOT NULL,
  `reference_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `loan_amount` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_release` date DEFAULT NULL,
  `date_first_payment` date DEFAULT NULL,
  `date_end_loan` date DEFAULT NULL,
  `interest` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `interest_percentage` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penalty_count` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loan_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_ammortization` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_payment` date DEFAULT NULL,
  `every_cutoff` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cutoff` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_cutoff_payment` date DEFAULT NULL,
  `second_cutoff_payment` date DEFAULT NULL,
  `weekly_cutoff` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `weekday_cutoff` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weekly_cutoff_payment` date DEFAULT NULL,
  `monthly_cutoff` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `monthly_cutoff_payment` date DEFAULT NULL,
  `one_time_cutoff` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `one_time_cutoff_payment` date DEFAULT NULL,
  `month` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `year` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_by` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='2';

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `client_id`, `loan_id`, `application_date`, `reference_no`, `loan_amount`, `date_of_release`, `date_first_payment`, `date_end_loan`, `interest`, `interest_percentage`, `penalty_count`, `loan_status`, `remarks`, `total_ammortization`, `date_payment`, `every_cutoff`, `cutoff`, `first_cutoff_payment`, `second_cutoff_payment`, `weekly_cutoff`, `weekday_cutoff`, `weekly_cutoff_payment`, `monthly_cutoff`, `monthly_cutoff_payment`, `one_time_cutoff`, `one_time_cutoff_payment`, `month`, `year`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'ced165163e51e06e01dc44c35fea3eaf', 'd4b0a75b5f7f6b1179ca7dc8849a26d3', '2021-09-09', '00000001', '15000.00', '2021-09-09', '2021-10-10', '2022-02-15', '3000.00', '20%', '15.00', '1', '0', '15000.00', NULL, '1', '1500.00', '2021-10-30', '2021-11-15', '750.00', NULL, NULL, '3000.00', NULL, '15000.00', NULL, 'September', '2021', 'accounting', '2021-10-11 10:07:43', '2021-10-20 13:28:09'),
(2, 'cc540920e91f05e4f6e4beb72dd441ac', '8fa43f76236a04d09e33c8736e723cb4', '2021-09-06', '00000002', '10000.00', '2021-09-13', '2021-10-30', '2021-12-15', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2021-11-30', '2021-11-15', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'September', '2021', 'accounting', '2021-10-11 10:10:32', '2021-11-17 14:47:53'),
(3, '82cf9fa647dd1b3fbd9de71bbfb83fb2', 'ad2b6182b7ad563b045de77c3ce33c99', '2021-09-14', '00000003', '20000.00', '2021-09-14', '2021-10-01', '2022-01-15', '3600.00', '18%', '25.00', '1', '0', '20000.00', NULL, '1', '2500.00', '2021-10-30', '2021-10-15', '1250.00', NULL, NULL, '5000.00', NULL, '20000.00', NULL, 'September', '2021', 'accounting', '2021-10-11 10:15:26', '2021-10-20 13:34:23'),
(4, 'a527173445d117cbf177084bd34e60f2', '72c207ee88c6c79bebb98e4f3ffe5a78', '2021-09-16', '00000004', '10000.00', '2021-09-16', '2021-09-30', '2021-12-15', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2021-10-30', '2021-11-15', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'September', '2021', 'accounting', '2021-10-11 10:41:19', '2021-10-20 13:35:40'),
(5, 'd438e94a39b7f7986e0cefb826801769', '07a2021f1d87ae6ee6ec87a47d448e39', '2021-06-28', '00000005', '10000.00', '2021-09-17', '2021-09-30', '2021-12-15', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2021-10-30', '2021-11-15', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'September', '2021', 'accounting', '2021-10-11 10:57:58', '2021-10-20 13:43:43'),
(6, 'e5b546a8f4ea5a329bf0879d4fa694ae', 'f3d3c619bf0ff666a6e12a1259438672', '2021-09-17', '00000006', '15000.00', '2021-09-17', '2021-09-17', '2022-01-15', '2700.00', '18%', '18.75', '1', '0', '15000.00', NULL, '1', '1875.00', '2021-10-30', '2021-11-15', '937.50', NULL, NULL, '3750.00', NULL, '15000.00', NULL, 'September', '2021', 'accounting', '2021-10-11 13:23:20', '2021-10-20 13:47:23'),
(7, '400e70d06ac952d601f3c690f005628e', 'da4d259bdb7dc6a89a36bc9e84debd99', '2021-09-18', '00000007', '10000.00', '2021-09-18', '2021-10-05', '2022-01-20', '1800.00', '18%', '12.50', '1', '0', '10000.00', NULL, '1', '1250.00', '2021-11-05', '2021-11-20', '625.00', NULL, NULL, '2500.00', NULL, '10000.00', NULL, 'September', '2021', 'accounting', '2021-10-11 13:30:04', '2021-10-20 13:48:28'),
(8, '0da8b50c79e264eef2fcb9856d22fe76', 'd336954d6a21d8153496ed8439ce4e61', '2021-09-20', '00000008', '10000.00', '2021-09-21', NULL, '2021-12-15', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2021-09-30', '2021-10-15', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'September', '2021', 'accounting', '2021-10-12 15:05:59', '2021-10-30 12:19:50'),
(9, 'bfd00edd436b5048006cd7a2c0753c40', 'd60da78c113dc524c061001083bedd1d', '2021-08-21', '00000009', '20000.00', '2021-08-21', '2021-11-15', '2021-12-30', '3600.00', '18%', '25.00', '3', '0', '20000.00', NULL, '1', '2500.00', '2021-12-15', '2021-12-30', '1250.00', NULL, NULL, '5000.00', NULL, '20000.00', NULL, 'August', '2021', 'accounting', '2021-10-12 15:11:15', '2021-11-29 20:32:30'),
(10, '6f7b6fc969e90609fe52d789b471cc22', '51eb76fb6044119e52d8199e5f1b9112', '2021-08-23', '00000010', '35000.00', '2021-08-23', '2021-09-27', '2022-01-30', '7000.00', '20%', '35.00', '1', '0', '35000.00', '2021-10-15', '1', '3500.00', '2021-10-15', '2021-10-30', '1750.00', NULL, NULL, '7000.00', NULL, '35000.00', NULL, 'August', '2021', 'accounting', '2021-10-12 15:14:24', '2022-02-02 21:21:42'),
(11, '3d141acc069ac4650875bf290d585386', 'ec0dd5e427e3042dd3d2f596514e27fe', '2021-08-31', '00000011', '15000.00', '2021-08-31', '2021-09-15', '2021-12-30', '2700.00', '18%', '18.75', '1', '0', '15000.00', NULL, '1', '1875.00', '2021-10-15', '2021-10-30', '937.50', NULL, NULL, '3750.00', NULL, '15000.00', NULL, 'August', '2021', 'accounting', '2021-10-12 15:34:15', '2021-10-20 14:01:30'),
(12, '2f144d9b8c5c68d72b85f28de3be3d43', '508fa81239daa8dd99c6413e48932bf9', '2021-08-31', '00000012', '20000.00', '2021-08-31', '2021-09-18', '2022-01-30', '4000.00', '20%', '20.00', '1', '0', '20000.00', NULL, '1', '2000.00', '2021-10-15', '2021-09-30', '1000.00', NULL, NULL, '4000.00', NULL, '20000.00', NULL, 'August', '2021', 'accounting', '2021-10-13 10:25:18', '2021-10-20 14:07:46'),
(13, '7d47dfe997ab64d66df5bfcebc582c61', 'ab597641a1f8a65e1783658490116d60', '2021-08-17', '00000013', '10000.00', '2021-08-31', NULL, '2021-11-30', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2021-09-15', '2021-09-30', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'August', '2021', 'accounting', '2021-10-13 10:27:55', '2021-10-15 15:22:55'),
(14, 'df512eeeb534603f898c6239f2cd2917', '7e2a1407742ac7bdd88285ba85fdadc3', '2021-08-03', '00000014', '20000.00', '2021-08-02', '2021-09-18', '2021-12-30', '4000.00', '20%', '20.00', '1', '0', '20000.00', NULL, '1', '2000.00', '2021-10-15', '2021-09-30', '1000.00', NULL, NULL, '4000.00', NULL, '20000.00', NULL, 'August', '2021', 'accounting', '2021-10-13 10:31:00', '2021-10-23 15:04:10'),
(15, '9432118da2fe26fea6c0ebaebbbded5b', '5b6c3998dda4ec6a4da72dd7c8d9cd7b', '2021-07-01', '00000015', '15000.00', '2021-07-01', '2021-09-22', '2021-10-30', '2700.00', '18%', '18.75', '1', '0', '15000.00', NULL, '1', '1875.00', '2021-10-15', '2021-10-30', '937.50', NULL, NULL, '3750.00', NULL, '15000.00', NULL, 'July', '2021', 'accounting', '2021-10-13 10:33:29', '2021-10-25 15:23:27'),
(16, '770b5505bab85eb2e2b4793da0a4fa11', '38dfe2411c24fee9708ebee356f7ae47', '2021-06-30', '00000016', '15000.00', '2021-06-30', '2021-07-15', '2021-10-30', '2700.00', '18%', '18.75', '1', '0', '15000.00', NULL, '1', '1875.00', '2021-08-15', '2021-08-30', '937.50', NULL, NULL, '3750.00', NULL, '15000.00', NULL, 'June', '2021', 'accounting', '2021-10-13 13:09:46', '2021-11-17 13:51:59'),
(17, 'cdf91101b59a8c4dcb35d58c6f293d69', 'eb008d384921f1eca41bb3054a73e9f6', '2021-08-13', '00000017', '15000.00', '2021-08-18', '2021-08-27', '2021-12-15', '2700.00', '18%', '18.75', '1', '0', '15000.00', NULL, '1', '1875.00', '2021-09-30', '2021-09-15', '937.50', NULL, NULL, '3750.00', NULL, '15000.00', NULL, 'August', '2021', 'accounting', '2021-10-15 08:07:55', '2021-11-17 13:52:55'),
(18, '9ffaf8351cd571fabeb210c0170608ef', 'd7f8a6a07f6eabba7ad8acb30d9c85b4', '2021-06-28', '00000018', '50000.00', '2021-07-07', '2021-07-15', '2021-12-30', '5000.00', '10%', '41.67', '1', '0', '50000.00', NULL, '1', '4166.66', '2021-08-15', '2021-08-30', '2083.33', NULL, NULL, '8333.33', NULL, '50000.00', NULL, 'July', '2021', 'accounting', '2021-10-15 08:17:07', '2021-11-17 13:57:40'),
(19, '1120bfa29a3a834428dc477b68e2c872', 'b4fad134fe3902b816fab7aa272e86fd', '2021-08-09', '00000019', '20000.00', '2021-08-10', '2021-10-11', '2022-01-15', '4000.00', '20%', '20.00', '1', '0', '20000.00', NULL, '1', '2000.00', '2021-09-30', '2021-09-15', '1000.00', NULL, NULL, '4000.00', NULL, '20000.00', NULL, 'August', '2021', 'accounting', '2021-10-15 08:20:20', '2021-11-25 10:30:06'),
(20, '480fbc32d20a27afb7776b33790ca355', '59c85ef5df3b6a905e3b1d24b236c981', '2021-05-12', '00000020', '15000.00', '2021-05-12', NULL, '2021-08-15', '2100.00', '14%', '25.00', '1', '0', '15000.00', NULL, '1', '2500.00', '2021-05-30', '2021-06-15', '1250.00', NULL, NULL, '5000.00', NULL, '15000.00', NULL, 'May', '2021', 'accounting', '2021-10-15 08:45:40', '2021-10-15 15:42:29'),
(21, '0dcca3fa1b2fc28fc4b95fa41f258378', '8cef4d8a24580a497b5138122c0d40d8', '2021-08-27', '00000021', '15000.00', '2021-08-27', '2021-10-17', '2021-09-27', '2100.00', '14%', '150.00', '3', '0', '15000.00', NULL, '0', '7500.00', NULL, NULL, '3750.00', NULL, NULL, '15000.00', NULL, '15000.00', '2021-08-27', 'August', '2021', 'accounting', '2021-10-15 08:51:31', '2021-11-17 15:32:33'),
(22, '694eb0dbf2862a890290ad783f954bf3', 'c8451b356539a942ab3cf45bf1e3aa59', '2021-08-09', '00000022', '15000.00', '2021-08-09', '2021-10-18', '2021-12-15', '2700.00', '18%', '18.75', '1', '0', '15000.00', NULL, '1', '1875.00', '2021-10-30', '2021-10-15', '937.50', NULL, NULL, '3750.00', NULL, '15000.00', NULL, 'August', '2021', 'accounting', '2021-10-15 08:59:21', '2021-11-17 15:38:18'),
(23, '03980be0673822e07efde38055318ba3', '5882cbaf21d8037591d0bbf16530609c', '2021-06-04', '00000023', '40000.00', '2021-06-04', '2021-07-30', '2021-11-15', '8000.00', '20%', '40.00', '1', '0', '40000.00', NULL, '1', '4000.00', '2021-08-30', '2021-08-15', '2000.00', NULL, NULL, '8000.00', NULL, '40000.00', NULL, 'June', '2021', 'accounting', '2021-10-15 09:11:15', '2021-11-17 15:42:39'),
(24, '999bdf6ddb5ca37f9ff35e58a6fff47b', '9b0a75ef67f6a9d88721639f0e6217eb', '2021-10-28', '00000024', '20000.00', '2021-08-27', '2021-10-27', '2021-11-28', '2000.00', '10%', '200.00', '3', '0', '20000.00', NULL, '0', '10000.00', NULL, NULL, '5000.00', NULL, NULL, '20000.00', NULL, '20000.00', '2021-10-28', 'August', '2021', 'accounting', '2021-10-15 09:13:43', '2021-11-17 15:45:36'),
(25, '98ab5524446b359535c9517372b400d5', '3a6f5835302d76f8039e54a61d2446f9', '2021-09-06', '00000025', '15000.00', '2021-09-06', '2021-11-15', '2021-12-30', '2700.00', '18%', '18.75', '1', '0', '15000.00', NULL, '1', '1875.00', '2021-12-15', '2021-11-30', '937.50', NULL, NULL, '3750.00', NULL, '15000.00', NULL, 'September', '2021', 'accounting', '2021-10-20 08:09:23', '2021-11-17 15:48:24'),
(26, 'fdb0a69704dd748e6556bff80b2b94b0', 'cabbe8e88abe613ca39b8f78f6c55db8', '2021-09-22', '00000026', '22500.00', '2021-09-22', NULL, '2022-03-02', '4500.00', '20%', '22.50', '1', '0', '22500.00', NULL, '1', '2250.00', '2021-10-15', '2021-10-30', '1125.00', NULL, NULL, '4500.00', NULL, '22500.00', NULL, 'September', '2021', 'accounting', '2021-11-11 09:26:56', '2021-11-25 00:34:24'),
(27, '743e9333669617be882eead6ed4745d1', 'ac4b933609130ae36d6d92b65af1a519', '2021-11-03', '00000027', '20000.00', '2021-10-04', NULL, '2022-03-30', '4000.00', '20%', '20.00', '1', '0', '20000.00', NULL, '1', '2000.00', '2021-11-15', '2021-11-30', '1000.00', NULL, NULL, '4000.00', NULL, '20000.00', NULL, 'October', '2021', 'accounting', '2021-11-11 09:31:49', '2021-11-25 00:32:08'),
(28, 'd201419a18160487fa03dfc1addd219a', '84a85680c9b67c5a635bd1bc027b454b', '2021-10-18', '00000028', '10000.00', '2021-10-23', NULL, '2022-01-25', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2021-11-10', '2021-11-25', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'October', '2021', 'accounting', '2021-11-11 09:37:22', '2021-11-25 00:30:32'),
(29, '08a3c25d2023eb83d2510fbf7b9e786d', '2494323adaf437c5b879dbc63f20b972', '2021-10-11', '00000029', '10000.00', '2021-11-23', NULL, '2022-01-25', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2021-11-10', '2021-11-25', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'November', '2021', 'accounting', '2021-11-11 09:40:22', '2021-11-25 00:29:52'),
(30, 'b5a14f0392a634c8291b2c76f3d662f4', '1508e8b01001972f269bded2693275e2', '2021-10-28', '00000030', '10000.00', '2021-10-28', NULL, '2022-01-30', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2021-11-15', '2021-11-30', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'October', '2021', 'accounting', '2021-11-11 09:42:49', '2021-11-25 00:28:48'),
(31, '79e5736527552ddc8fd871ef7cce3cfc', 'af23bb7fee59ee9e95cc2f75063f9209', '2021-10-21', '00000031', '10000.00', '2021-10-21', NULL, '2022-01-21', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2021-11-06', '2021-11-21', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'October', '2021', 'accounting', '2021-11-11 09:50:22', '2021-11-25 00:28:22'),
(32, 'b684c3e50210eefca8494574456dd36f', '8e3a7b7e4fc576e4ef8f99b4c9c82b88', '2021-10-21', '00000032', '20000.00', '2021-10-21', NULL, '2022-02-15', '3600.00', '18%', '25.00', '1', '0', '20000.00', NULL, '1', '2500.00', '2021-10-30', '2021-11-15', '1250.00', NULL, NULL, '5000.00', NULL, '20000.00', NULL, 'October', '2021', 'accounting', '2021-11-11 09:54:10', '2021-11-25 00:28:01'),
(33, '4ce34d579cf97c9cd75879d955eeea32', '7206eaf63958d75194054132b55a83be', '2021-10-15', '00000033', '10000.00', '2021-10-22', NULL, '2022-01-15', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2021-10-30', '2021-11-15', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'October', '2021', 'accounting', '2021-11-11 10:02:13', '2021-11-25 00:27:27'),
(34, '82dd49f7e245e54af9641fa00a0faba9', '79f3013e592fa363eabb813c555b30eb', '2021-10-04', '00000034', '30000.00', '2021-11-04', NULL, '2022-03-30', '6000.00', '20%', '30.00', '1', '0', '30000.00', NULL, '1', '3000.00', '2021-11-15', '2021-11-30', '1500.00', NULL, NULL, '6000.00', NULL, '30000.00', NULL, 'November', '2021', 'accounting', '2021-11-20 10:18:36', '2021-11-25 00:26:32'),
(35, '1baa4a4b7db229f48900fda334d79566', 'd395bd37df9a5a4c10dcd7970e719390', '2021-07-12', '00000035', '20000.00', '2021-11-04', NULL, '2021-12-15', '4000.00', '20%', '20.00', '1', '0', '20000.00', NULL, '1', '2000.00', '2021-07-30', '2021-08-15', '1000.00', NULL, NULL, '4000.00', NULL, '20000.00', NULL, 'November', '2021', 'accounting', '2021-11-20 10:33:08', '2021-11-25 00:26:02'),
(36, 'e97ad12b3a354424a7dc9e7fd5d9d50b', '1878b2f73c622a313a868c35d203a892', '2021-04-24', '00000036', '15000.00', '2020-04-24', NULL, '2021-08-30', '2700.00', '18%', '18.75', '1', '0', '15000.00', NULL, '1', '1875.00', '2022-03-15', '2022-03-02', '937.50', NULL, NULL, '3750.00', NULL, '15000.00', NULL, 'April', '2020', 'accounting', '2021-11-20 10:38:36', '2022-01-20 18:48:02'),
(37, 'fa1541aa11d2125557322b6792ab74df', '9c43779874824cacc51579522750ce29', '2020-12-02', '00000037', '10000.00', '2020-02-12', NULL, '2021-03-05', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2020-12-20', '2021-01-05', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'February', '2020', 'accounting', '2021-11-20 10:42:53', '2021-11-25 00:19:31'),
(38, 'b172b209d3a74493af42b06963ed4b6b', 'af3737e719ce1167ea40f679d35ccd97', '2021-04-30', '00000038', '15000.00', '2021-04-30', NULL, '2021-08-30', '2700.00', '18%', '18.75', '1', '0', '15000.00', NULL, '1', '1875.00', '2021-05-15', '2021-05-30', '937.50', NULL, NULL, '3750.00', NULL, '15000.00', NULL, 'April', '2021', 'accounting', '2021-11-20 10:53:11', '2021-11-25 00:18:07'),
(39, '376f1a7f41835d2904eed419a0abcf09', 'e14ef56b0ac75abb9d14ad8fa1e9c85e', '2021-08-20', '00000039', '15000.00', '2021-08-20', NULL, '2021-11-17', '2100.00', '14%', '25.00', '1', '0', '15000.00', NULL, '1', '2500.00', '2021-09-02', '2021-09-17', '1250.00', NULL, NULL, '5000.00', NULL, '15000.00', NULL, 'August', '2021', 'accounting', '2021-11-20 13:22:55', '2021-11-25 00:17:00'),
(40, 'd185b1f39dcd439c1a2150406c923e8d', '7dc8dd487d9f4dc6f77940b9857e22cd', '2021-08-20', '00000040', '20000.00', '2021-08-20', NULL, '2021-12-15', '3600.00', '18%', '25.00', '1', '0', '20000.00', NULL, '1', '2500.00', '2021-08-30', '2021-09-15', '1250.00', NULL, NULL, '5000.00', NULL, '20000.00', NULL, 'August', '2021', 'accounting', '2021-11-20 13:47:44', '2021-11-24 19:41:58'),
(41, '79e26a0953a62ba3628de2435e153bd3', 'd749edcdf162cb8885478cfd7e403a5f', '2021-09-06', '00000041', '10000.00', '2021-09-06', NULL, '2021-12-05', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2021-09-20', '2021-10-05', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'September', '2021', 'accounting', '2021-11-20 14:08:54', '2021-11-24 19:37:55'),
(42, '9c5b9e83a10ca30fb7daf79ad439cc55', '6dd6c3b5eab1c9024d61787fcc73ef07', '2021-09-06', '00000042', '20000.00', '2021-09-06', NULL, '2021-12-15', '2800.00', '14%', '33.33', '1', '0', '20000.00', NULL, '1', '3333.34', '2021-09-30', '2021-10-15', '1666.67', NULL, NULL, '6666.67', NULL, '20000.00', NULL, 'September', '2021', 'accounting', '2021-11-20 14:15:05', '2021-11-24 19:37:30'),
(43, 'f608dd3ff1d7ae65b0541c8f59bdc486', '1106b0fde0f5e22a27008728d7b27996', '2021-09-28', '00000043', '10000.00', '2021-09-29', NULL, '2022-01-30', '1800.00', '18%', '12.50', '1', '0', '10000.00', NULL, '1', '1250.00', '2021-10-15', '2022-10-30', '625.00', NULL, NULL, '2500.00', NULL, '10000.00', NULL, 'September', '2021', 'accounting', '2021-11-20 14:23:39', '2022-01-20 19:13:33'),
(44, '6153a25fcd05b3cd04f5b5acf80acff8', 'c1db257fd0a05147feacd82f47ea6297', '2021-10-05', '00000044', '20000.00', '2021-10-04', NULL, '2022-01-30', '3600.00', '18%', '25.00', '1', '0', '20000.00', NULL, '1', '2500.00', '2021-10-15', '2021-10-30', '1250.00', NULL, NULL, '5000.00', NULL, '20000.00', NULL, 'October', '2021', 'accounting', '2021-11-20 14:32:04', '2021-11-24 19:36:19'),
(45, '8842f56e1d416f60ef21419a3011328d', 'd76a878fc460ee3658f8b42006d5b91a', '2021-10-04', '00000045', '10000.00', '2021-10-04', NULL, '2021-12-30', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2021-10-15', '2021-10-30', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'October', '2021', 'accounting', '2021-11-20 14:36:04', '2021-11-24 19:35:46'),
(46, '3ce4918dd6beee046b36480440cbbd33', '45dd94bf109d720f3cae020fc71031e2', '2021-09-29', '00000046', '10000.00', '2021-10-04', NULL, '2021-12-30', '1400.00', '14%', '16.67', '1', '0', '10000.00', NULL, '1', '1666.66', '2021-10-15', '2021-10-30', '833.33', NULL, NULL, '3333.33', NULL, '10000.00', NULL, 'October', '2021', 'accounting', '2021-11-20 14:38:25', '2021-11-24 19:35:22');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2021_06_19_020643_create_client_table', 2),
(5, '2021_06_19_134658_create_table_loans', 3),
(6, '2021_06_22_135733_create_payments', 4),
(7, '2021_06_23_020523_create_expenses', 5),
(8, '2021_06_23_065626_create_table_slots', 6),
(10, '2021_07_06_130029_create_payment_history', 7),
(11, '2021_07_21_060135_create_payment_histories', 8),
(12, '2021_08_10_071539_create_bank_transfers', 9),
(13, '2021_08_16_025252_create_e_wallet', 10),
(14, '2021_08_16_025823_create_deposit', 11),
(15, '2021_08_30_075113_create_table_capital_funds', 12);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('jasmin_macalino@yahoo.com', '$2y$10$8EQ5AeSonG3kR2ZdseUtRe/bBgv91FofNuXmkyGtMQ.QVLHpr4i4q', '2021-09-08 18:45:16'),
('aprilrosebuenafe@gmail.com', '$2y$10$J.p5s8CJLozbf7lSHUkwH.FYjPnyLcJ2jG2edeW.EQONb1I6ukf4i', '2021-09-13 10:55:29'),
('tiyanakme78@gmail.com', '$2y$10$U/fletj/9NAmSOZazPoxHO2R4FsYyDlKKPYgZoaTjxvkTpep549jy', '2021-10-06 16:20:28'),
('jasmin_macalino@yahoo.com', '$2y$10$8EQ5AeSonG3kR2ZdseUtRe/bBgv91FofNuXmkyGtMQ.QVLHpr4i4q', '2021-09-08 18:45:16'),
('aprilrosebuenafe@gmail.com', '$2y$10$J.p5s8CJLozbf7lSHUkwH.FYjPnyLcJ2jG2edeW.EQONb1I6ukf4i', '2021-09-13 10:55:29'),
('tiyanakme78@gmail.com', '$2y$10$U/fletj/9NAmSOZazPoxHO2R4FsYyDlKKPYgZoaTjxvkTpep549jy', '2021-10-06 16:20:28'),
('richie_moratalla@yahoo.com', '$2y$10$CmYHTU6Z0tzvfrtYEqzNL.k6gyXXU2KzlsmtGjuvTbGj5ZR7jQquq', '2021-11-23 14:47:13'),
('angellocsin1967@gmail.com', '$2y$10$QOcE6qE9npK3uwd2mMe7MumzJ/FUgB0m9R5jOk3Cq4P34bJ481miu', '2021-12-02 14:04:35'),
('jaycris777@gmail.com', '$2y$10$N.al.Lo9lWOeh6uy0o9qlevlhdsLd4VbkESbv04TWbdjHjvbAT92i', '2021-12-07 10:00:24'),
('jasmin_macalino@yahoo.com', '$2y$10$8EQ5AeSonG3kR2ZdseUtRe/bBgv91FofNuXmkyGtMQ.QVLHpr4i4q', '2021-09-08 18:45:16'),
('aprilrosebuenafe@gmail.com', '$2y$10$J.p5s8CJLozbf7lSHUkwH.FYjPnyLcJ2jG2edeW.EQONb1I6ukf4i', '2021-09-13 10:55:29'),
('tiyanakme78@gmail.com', '$2y$10$U/fletj/9NAmSOZazPoxHO2R4FsYyDlKKPYgZoaTjxvkTpep549jy', '2021-10-06 16:20:28'),
('jasmin_macalino@yahoo.com', '$2y$10$8EQ5AeSonG3kR2ZdseUtRe/bBgv91FofNuXmkyGtMQ.QVLHpr4i4q', '2021-09-08 18:45:16'),
('aprilrosebuenafe@gmail.com', '$2y$10$J.p5s8CJLozbf7lSHUkwH.FYjPnyLcJ2jG2edeW.EQONb1I6ukf4i', '2021-09-13 10:55:29'),
('tiyanakme78@gmail.com', '$2y$10$U/fletj/9NAmSOZazPoxHO2R4FsYyDlKKPYgZoaTjxvkTpep549jy', '2021-10-06 16:20:28'),
('richie_moratalla@yahoo.com', '$2y$10$CmYHTU6Z0tzvfrtYEqzNL.k6gyXXU2KzlsmtGjuvTbGj5ZR7jQquq', '2021-11-23 14:47:13'),
('angellocsin1967@gmail.com', '$2y$10$QOcE6qE9npK3uwd2mMe7MumzJ/FUgB0m9R5jOk3Cq4P34bJ481miu', '2021-12-02 14:04:35'),
('jaycris777@gmail.com', '$2y$10$N.al.Lo9lWOeh6uy0o9qlevlhdsLd4VbkESbv04TWbdjHjvbAT92i', '2021-12-07 10:00:24'),
('ravin1119@yahoo.com', '$2y$10$61emYnPG0sdcYLeaJdtgLuTvXdTNclEUjkT.yNkXZjJUUX/EXQv8G', '2022-02-06 15:38:38');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `client_id` varchar(255) NOT NULL,
  `payments_id` varchar(255) DEFAULT NULL,
  `loan_reference_no` varchar(255) DEFAULT NULL,
  `invoice_no` varchar(255) DEFAULT NULL,
  `date_of_payment` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `payment_amount` varchar(255) DEFAULT NULL,
  `penalty` varchar(255) DEFAULT NULL,
  `days_penalty` varchar(255) DEFAULT NULL,
  `created_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `client_id`, `payments_id`, `loan_reference_no`, `invoice_no`, `date_of_payment`, `due_date`, `payment_amount`, `penalty`, `days_penalty`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'ced165163e51e06e01dc44c35fea3eaf', '4053535051edaf0fee469e74b44003ae', '00000001', '00000', '2021-10-10', '2021-09-30', '1650.00', '150.00', '10', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(2, 'ced165163e51e06e01dc44c35fea3eaf', '89d903bc35dede724fd52c51437ff5fd', '00000001', '00000', '2021-10-14', '2021-10-15', '1500.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(3, 'cc540920e91f05e4f6e4beb72dd441ac', 'ad7234b703e94f21e644907a585dc97f', '00000002', '00000', '2021-09-30', '2021-09-30', '1667.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(4, 'cc540920e91f05e4f6e4beb72dd441ac', 'ff9cf2d690d888cb337f6bf4526b6130', '00000002', '00000', '2021-10-15', '2021-10-15', '1755.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(5, '82cf9fa647dd1b3fbd9de71bbfb83fb2', 'c54d281c2b2321192c399151a5b2ae05', '00000003', '00000', '2021-10-01', '2021-09-30', '2025.00', '25.00', '1', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(6, 'a527173445d117cbf177084bd34e60f2', '79369f78f7882c1baabbc7d45dc5daa0', '00000004', '00000', '2021-09-30', '2021-09-30', '1667.00', '0.00', '1', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(7, 'a527173445d117cbf177084bd34e60f2', '732160808412a20c3f0bfad2b3822d1b', '00000004', '00000', '2021-10-20', '2021-10-15', '1667.00', '83.35', '5', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(8, 'd438e94a39b7f7986e0cefb826801769', '014a94b8a87138295170f8f40e610376', '00000005', '00000', '2021-09-30', '2021-09-30', '1855.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(9, 'd438e94a39b7f7986e0cefb826801769', 'cd8e177a28c90b63d548464fa36b2a14', '00000005', '00000', '2021-10-19', '2021-10-15', '1848.68', '66.68', '3', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(10, 'e5b546a8f4ea5a329bf0879d4fa694ae', '2f43c92f046b6bda3edae9a4dde5c7a5', '00000006', '00000', '2021-09-17', '2021-09-30', '1875.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(11, 'e5b546a8f4ea5a329bf0879d4fa694ae', '78c5d69ee9c8aecbf63710a3733501f2', '00000006', '00000', '2021-10-12', '2021-10-15', '1875.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(12, '400e70d06ac952d601f3c690f005628e', '261ce64a21514bb0ef407f08b50694d3', '00000007', '00000', '2021-10-05', '2021-10-05', '1250.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(13, '400e70d06ac952d601f3c690f005628e', '4a7506e3aa540549299dbf459238f7be', '00000007', '00000', '2021-10-20', '2021-10-20', '1250.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(14, 'bfd00edd436b5048006cd7a2c0753c40', 'ac14558aa5adcf63d312ce66dfd53cb2', '00000009', '00000', '2021-09-15', '2021-09-15', '2500.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(15, 'bfd00edd436b5048006cd7a2c0753c40', 'c1e739549f7045ca51d24faee4d3f18d', '00000009', '00000', '2021-09-30', '2021-09-30', '2500.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(16, 'bfd00edd436b5048006cd7a2c0753c40', 'fc5f764fd223e02a85787099f2e51431', '00000009', '00000', '2021-10-15', '2021-10-15', '2500.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(17, 'bfd00edd436b5048006cd7a2c0753c40', '4185e70b3119116f8296a3f28e085ef2', '00000009', '00000', '2021-10-30', '2021-10-30', '2500.00', '0.00', '0', 'Mylene Cas', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(18, 'bfd00edd436b5048006cd7a2c0753c40', '69172d3fcd2bf45bd0ad4d4a48225c49', '00000009', '00000', '2021-11-15', '2021-11-15', '2500.00', '0.00', '0', 'Mylene Cas', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(19, 'bfd00edd436b5048006cd7a2c0753c40', 'c7fea20d0f7eb3ed3cfac5abddcd2535', '00000009', '00000', '2021-11-29', '2021-11-30', '2500.00', '0.00', '0', 'Mylene Cas', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(20, '6f7b6fc969e90609fe52d789b471cc22', '77be3d7db8ca21817051ddaec02e2f93', '00000010', '00000', '2021-09-27', '2021-09-15', '3920.00', '420.00', '12', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(23, '6f7b6fc969e90609fe52d789b471cc22', '0f2d419e902a4622f6669204cc416145', '00000010', '00000', '2021-10-28', '2021-09-30', '4000.00', '450.00', '22', 'Alexander Jacob', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(24, '1Kw5mLhdnhoj5t4dmrCttqy3LfZ4MaH181', '532c7c6c54bd10d3a4cc85a4d3826f77', '00000011', '00000', '2021-09-15', '2021-09-15', '1881.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(25, '1Kw5mLhdnhoj5t4dmrCttqy3LfZ4MaH181', 'ca1c2d5a42eb62ff35418c0ec2508efe', '00000011', '00000', '2021-09-30', '2021-09-30', '1875.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(26, '2f144d9b8c5c68d72b85f28de3be3d43', '1Kw5mLhdnhoj5t4dmrCttqy3LfZ4MaH181', '00000012', '00000', '2021-09-18', '2021-09-15', '2060.00', '0.00', '3', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(27, 'df512eeeb534603f898c6239f2cd2917', '519d3316759ca5688df3e6335422bc88', '00000014', '00000', '2021-08-14', '2021-08-15', '2000.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(28, 'df512eeeb534603f898c6239f2cd2917', '1Kw5mLhdnhoj5t4dmrCttqy3LfZ4MaH181', '00000014', '00000', '2021-08-30', '2021-08-30', '2000.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(29, 'df512eeeb534603f898c6239f2cd2917', '599e196857e3006ace2371e340632f51', '00000014', '00000', '2021-09-18', '2021-09-15', '2000.00', '60.00', '3', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(30, '9432118da2fe26fea6c0ebaebbbded5b', 'f568d817e0c441c5269d656d3bd8f8f5', '00000015', '00000', '2021-07-15', '2021-07-15', '1875.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(31, '9432118da2fe26fea6c0ebaebbbded5b', '9a1caa8a4b48f296a270d967eab45c29', '00000015', '00000', '2021-07-30', '2021-07-30', '1875.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(32, '9432118da2fe26fea6c0ebaebbbded5b', '55248411963c749f118f0a0e1ca63749', '00000015', '00000', '2021-08-15', '2021-08-15', '1875.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(33, '9432118da2fe26fea6c0ebaebbbded5b', 'b4ede795c429d3585f87c819bd0a90ac', '00000015', '00000', '2021-08-30', '2021-08-30', '1875.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(34, '9432118da2fe26fea6c0ebaebbbded5b', 'decd43313d7f701014b98dc18593a323', '00000015', '00000', '2021-09-22', '2021-09-15', '2006.25', '131.25', '7', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(35, '9432118da2fe26fea6c0ebaebbbded5b', '51f3adcc396e7add8a9bc576be044798', '00000015', '00000', '2021-10-05', '2021-09-30', '1968.75', '93.75', '7', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(36, '770b5505bab85eb2e2b4793da0a4fa11', 'b89dbc033002f98b45db94f2522ae78c', '00000016', '00000', '2021-07-15', '2021-07-15', '1875.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(37, '770b5505bab85eb2e2b4793da0a4fa11', 'f68f88957d8aec8895f86cdae31e56a7', '00000016', '00000', '2021-07-30', '2021-07-30', '1875.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49'),
(38, 'cdf91101b59a8c4dcb35d58c6f293d69', 'eced13e680377da40f96d8ecbbf82a6e', '00000017', '00000', '2021-08-27', '2021-08-30', '2000.00', '0.00', '0', 'Marga Louise', '2022-01-30 22:44:49', '2022-01-30 22:44:49');

-- --------------------------------------------------------

--
-- Table structure for table `profits`
--

CREATE TABLE `profits` (
  `id` int(155) NOT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `deposit_slip` varchar(255) DEFAULT NULL,
  `profit_date` date DEFAULT NULL,
  `date_of_deposit` date DEFAULT NULL,
  `time_of_deposit` varchar(255) DEFAULT NULL,
  `profit_amount` varchar(255) DEFAULT NULL,
  `cashout_date` date DEFAULT NULL,
  `cashout_time` varchar(255) DEFAULT NULL,
  `cashout_amount` varchar(255) DEFAULT NULL,
  `date_claim` date DEFAULT NULL,
  `time_claim` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `quarter` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `profits`
--

INSERT INTO `profits` (`id`, `transaction_id`, `user_id`, `deposit_slip`, `profit_date`, `date_of_deposit`, `time_of_deposit`, `profit_amount`, `cashout_date`, `cashout_time`, `cashout_amount`, `date_claim`, `time_claim`, `status`, `quarter`, `created_at`, `updated_at`) VALUES
(1, 'c4ca4238a0b923820dcc509a6f75849b', '11', NULL, '2021-06-30', '2021-06-30', '10:14:42am', '5010', '2021-06-30', '1:23:34pm', '5010', NULL, NULL, '2', '1st Quarter', NULL, '2021-12-15 17:32:05'),
(2, 'a87ff679a2f3e71d9181a67b7542122c', '3', '2021DP5JD.png', '2021-11-29', '2021-11-29', '02:14:10pm', '30060', '2021-11-29', '11:37:45am', '30060', '2021-11-30', '10:37:05am', '2', '1st Quarter', NULL, NULL),
(3, 'c81e728d9d4c2f636f067f89cc14862c', '11', '20212FJQS.jpg', '2021-09-30', '2021-10-08', '12:43:26pm', '5010', '2021-12-13', '07:10:22pm', '5000', '2021-12-14', '8:47:05am', '2', '2nd Quarter', NULL, NULL),
(4, '8f14e45fceea167a5a36dedd4bea2543', '4', '2021JYZIY.jpg', '2021-12-01', '2021-12-01', '1:09:10pm', '1028', '2021-12-01', '02:48:16pm', '1028', '2021-12-01', '03:23:06pm', '2', '1st Quarter', NULL, NULL),
(5, 'e4da3b7fbbce2345d7772b0674a318d5', '5', '2021J2R9A.jpg', '2021-12-01', '2021-12-01', '11:09:10am', '2056', '2021-12-13', '08:37:28pm', '2000', '2021-12-14', '1:03:09pm', '2', '1st Quarter', NULL, NULL),
(6, 'c20ad4d76fe97759aa27a0c99bff6710', '7', '20215P1KH.jpg', '2021-12-01', '2021-12-02', '10:27:16am', '1028', '2021-12-01', '12:24:42pm', '1000', '2021-12-02', '01:14:27pm', '2', '1st Quarter', NULL, NULL),
(7, 'c51ce410c124a10e0db5e4b97fc2af39', '8', '2021SYRDX.jpg', '2021-12-01', '2021-12-01', '4:05:09pm', '1028', '2021-12-01', '01:29:10pm', '1028', '2021-12-02', '01:14:27pm', '2', '1st Quarter', NULL, NULL),
(8, 'c74d97b01eae257e44aa9d5bade97baf', '15', '2021I7JK3.png', '2021-12-01', '2021-12-14', '10:12:09am', '1028', '2021-12-14', '9:39:10am', '1028', '2021-12-14', '01:14:27pm', '2', '1st Quarter', NULL, NULL),
(9, '7d5e02786294c7bd3e573304d117a8d0', '14', '2022TAB3B.jpg', '2022-01-23', '2022-02-01', '02:36:pm', '30060', '2022-01-31', '06:17:pm', '30000', NULL, NULL, '1', '1st Quarter', '2022-02-01 02:17:55', '2022-02-01 22:36:04'),
(10, '0ebd595486740686fac2b649f4fb3d10', '10', '2022QALNM.jpg', '2022-01-24', '2022-01-31', '05:02:pm', '2004', '2022-01-31', '04:49:pm', '2004', '2022-02-02', '04:28:pm', '2', '1st Quarter', '2022-02-01 16:49:23', '2022-02-03 00:28:55'),
(12, 'fd583bb5d4ce2a5a99fe387410e499f3', '13', '20228EOYN.jpg', '2022-01-02', '2022-02-02', '04:15:pm', '2004', '2022-02-02', '03:55:pm', '2004', NULL, NULL, '1', '1st Quarter', '2022-02-02 23:55:32', '2022-02-03 00:15:29');

-- --------------------------------------------------------

--
-- Table structure for table `slots`
--

CREATE TABLE `slots` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(100) NOT NULL,
  `slot_id` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `investor_code` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slot_amount` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `investment_amount` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_registration` date DEFAULT NULL,
  `terms` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_start_contract` date DEFAULT NULL,
  `end_of_contract` date DEFAULT NULL,
  `account_status` int(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `slots`
--

INSERT INTO `slots` (`id`, `user_id`, `slot_id`, `investor_code`, `address`, `slot_amount`, `investment_amount`, `date_registration`, `terms`, `date_of_start_contract`, `end_of_contract`, `account_status`, `created_at`, `updated_at`) VALUES
(1, 3, '2021ehgbOJxN8kFC5s7ZygE1RrImt7BA3rbixaHsHYr3pMF9BIoFnJ', 'INVSTR001', '08 Acacia Street Saint Martin Subdivisions, Mahogany Homes, Bagumbayan Taguig City', NULL, '250000', '2021-09-01', '15', '2021-08-27', '2036-08-27', 1, '2021-09-01 14:56:04', '2021-09-16 14:13:35'),
(2, 4, '20217kESbwIGGIYjOMkyPbTZRYtINJYmgKRhmxMSWEpzFsDNnkHu3v', 'INVSTR002', '#50 1st sitio tibangan brgy. dolores taytay rizal', '10000.00', NULL, '2021-09-01', '10', '2021-09-01', '2031-09-01', 1, '2021-09-07 18:09:04', '2021-09-07 18:09:04'),
(3, 5, '2021zGv0Y6HQDtnHmUc6YM33VSlvtSLepFNDK1AgqfzHUgxbygXx8L', 'INVSTR003', 'Sta. Maria Samon Pangasinan', '20000.00', NULL, '2021-09-01', '10', '2021-09-01', '2031-09-01', 1, '2021-09-07 18:34:32', '2021-09-07 18:34:32'),
(4, 6, '2021tyPKvYk1K0rAi07jHklIyXSWzV912j6i0UntOxATctOx0t9hZ5', 'INVSTR004', '1673 Balic balic Sta Rita Olongapo City', '10000.00', NULL, '2021-09-01', '10', '2021-09-01', '2031-09-01', 1, '2021-09-08 15:56:51', '2021-09-08 15:56:51'),
(5, 7, '20214gGH9kHILa5uIsseV0lA7qrMKP29V5BhgzxqmxqVha3Ih7Kuma', 'INVSTR005', 'San Isidro Sta Ana Pampanga', '10000.00', NULL, '2021-09-08', '10', '2021-09-01', '2031-09-01', 1, '2021-09-08 17:58:13', '2021-09-08 17:58:13'),
(6, 8, '2021NZxZenqCcIgpKWpbnCLA0aGHiBGGO1mkjPqX5hzsrfj2XSVMQi', 'INVSTR006', 'B19 L14 Golden Hills Panorama Brgy. Loma De Gato, Marilao Bulacan', '10000.00', NULL, '2021-09-08', '10', '2021-09-01', '2031-09-01', 1, '2021-09-08 18:07:49', '2021-09-08 18:07:49'),
(7, 9, '2021g0tYDMrNz7bgykW67C5w7lg7HcTKQs8GRz7pw0BlW4TWEeq1Wv', 'INVSTR007', 'Centro Lal-lo Cagayan', '10000.00', NULL, '2021-09-08', '10', '2021-09-01', '2031-09-01', 1, '2021-09-08 21:04:26', '2021-09-08 21:04:26'),
(8, 10, '2021otlj8aFRrPqFH6NLmG5j2hb6KKioKDQcmLnKyYiP6XWM3lXC2N', 'INVSTR008', '2 Taff St. Green Hills West San Juan City Metro Manila Philippines', NULL, '20000', '2021-09-08', '15', '2021-09-02', '2036-09-02', 1, '2021-09-08 21:17:09', '2021-09-08 21:17:09'),
(9, 11, '2021xdG1Hku4nQmQG0EY8zsYoBAiiNbqxhXCCtOxUMBagDHpFaRCya', 'INVSTR009', 'Brgy. Alinaay Cabugao Ilocos Sur', NULL, '70000', '2021-09-01', '5', '2021-03-30', '2026-03-30', 1, '2021-10-06 12:56:17', '2021-10-06 12:56:17'),
(10, 13, '2021yg4fWq8eBhXYNnfNO37QwEcC0OnpH4DJLLJcK4xSsqlzRKcvnu', 'INVSTR0010', '#99 BRGY. BUGAYONG BINALONAN, PANGASINAN', NULL, '20000', '2021-11-08', '15', '2021-11-02', '2036-11-02', 1, '2021-11-08 11:32:30', '2021-11-08 11:32:30'),
(11, 14, '2021bpap3bUO5X1IcqlYyHHF7JEbwysjbn29RGv551xyIb8x4OaKBJ', 'INVSTR0011', 'BLOCK 1 LOT 26 GROTTO VILLE HOMES, BRGY. GRACEVILLE, SAN JOSE DEL MONTE, BULACAN 3023', NULL, '300000', '2021-11-08', '5', '2021-10-23', '2026-10-23', 1, '2021-11-08 11:43:46', '2021-11-08 11:43:46'),
(12, 15, '2021dmBZsOeazGYPDxR5bw7lg2LNwKVLKcHUvVKyk1DfFOIKAFMZuo', 'INVSTR0012', 'PUROK 2 BRGY. LAPSING MONCADA TARLAC', '10000.00', NULL, '2021-11-08', '10', '2021-09-01', '2031-09-01', 1, '2021-11-08 11:48:46', '2021-11-08 11:48:46'),
(13, 16, '2021bqd7HB7fWyN7d8D6WfWpQVgaGDsNEvVqOcTv87O9PiQnHeJ7J7', 'INVSTR0013', 'IMBALBALATONG,POZORRUBIO PANGASINAN', '10000.00', NULL, '2021-11-08', '10', '2021-09-01', '2031-09-01', 1, '2021-11-08 12:07:54', '2021-11-08 12:07:54'),
(14, 17, '2021jxzSkYH3imF0fHPAX1ZyF6fMHPQrCQiN12T09klBZS3lkRjiGn', 'INVSTR0014', 'Poblacion Urdaneta City, Pangasinan', '1300000.00', NULL, '2021-11-08', '10', '2021-09-01', '2031-09-01', 1, '2021-11-08 12:20:56', '2021-11-08 12:20:56'),
(15, 18, '2021CE951SNfWk07LrjoUcIvfKtbhUbO5ncfRUzqYineVc3x5ndFwK', 'INVSTR0015', 'via Sicilia 42 Sesto san Giovanni Milan Italy', NULL, '100000', '2021-12-13', '15', '2021-11-30', '2036-11-30', 1, '2021-12-13 16:49:00', '2021-12-13 16:49:00'),
(16, 19, '2021UnPpOiAtpz4FftFKjC1cXzrg3ecoAoFM073ozvcvi6k3QzIE7Q', 'INVSTR0016', '425 BANAOANG, STA. BARBARA PANGASINAN 2419', NULL, '20000', '2021-12-13', '5', '2021-11-16', '2026-11-16', 1, '2021-12-13 17:11:05', '2021-12-13 17:11:05');

-- --------------------------------------------------------

--
-- Table structure for table `sub_bank_transfers`
--

CREATE TABLE `sub_bank_transfers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sub_bank_transfer_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_user_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_transfer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_transfer_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_account_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_account_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_bank_transfers`
--

INSERT INTO `sub_bank_transfers` (`id`, `sub_bank_transfer_id`, `sub_user_id`, `sub_transfer_type`, `sub_transfer_name`, `sub_account_number`, `sub_account_name`, `status`, `created_at`, `updated_at`) VALUES
(1, '2021eN37ScI0Vg1cSdJzIKyzeJ1n6gpnzyMpti9kvJSeWLqKzv9EHA', '6', '1', '9', '2579041652', 'MARY ANN AMADOR', '1', '2021-09-08 21:04:13', '2021-09-08 21:04:13'),
(2, '2021EGfqk7TU7GDppwTbvJcC4mRHcmSKL4oofpRvsuZqy9W5SKIowK', '9', '1', '2', '002730372586', 'ENNA MARIE DIRAIN', '1', '2021-09-05 15:11:06', '2021-09-05 15:11:06');

-- --------------------------------------------------------

--
-- Table structure for table `sub_receivers`
--

CREATE TABLE `sub_receivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_receiver_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_contact_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_address` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_valid_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_receivers`
--

INSERT INTO `sub_receivers` (`id`, `user_id`, `sub_receiver_name`, `sub_contact_no`, `sub_address`, `sub_valid_id`, `status`, `created_at`, `updated_at`) VALUES
(1, '6', 'MARY ANN AMADOR', '09176188325', '1673 Balic balic Sta Rita Olongapo City', 'WJ9ZA.jpg', '1', '2021-09-08 21:04:13', '2021-09-08 21:04:26'),
(2, '9', 'ENNA MARIE DIRAIN', '09159957609', 'Centro Lal-lo Cagayan', 'U0VLH.jpg', '1', '2021-09-08 21:04:13', '2021-09-08 21:04:26');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(155) NOT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) NOT NULL,
  `transfer_type` varchar(255) DEFAULT NULL,
  `transfer_name` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `account_name` varchar(255) DEFAULT NULL,
  `control_no` varchar(255) DEFAULT NULL,
  `gcash_no` varchar(255) DEFAULT NULL,
  `valid_id` varchar(255) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `transaction_id`, `user_id`, `transfer_type`, `transfer_name`, `account_number`, `account_name`, `control_no`, `gcash_no`, `valid_id`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'c4ca4238a0b923820dcc509a6f75849b', '11', '1', '9', '1669244572', 'Odetha A. Sevila', NULL, NULL, 'to follow', 'None', NULL, NULL),
(2, 'c81e728d9d4c2f636f067f89cc14862c', '11', '1', '9', '1669244572', 'Odetha A. Sevila', NULL, NULL, 'to follow', 'None', NULL, NULL),
(3, 'a87ff679a2f3e71d9181a67b7542122c', '3', '1', '2', '002120081480', 'Richie Moratalla', NULL, NULL, 'E0205046561', 'PLEASE BE REMIND THAT P50.00 CHARGE BY THE BANK ARE ALREADY  DEDUCTED.', NULL, NULL),
(4, 'e4da3b7fbbce2345d7772b0674a318d5', '5', '3', '09957807614', NULL, NULL, NULL, '09957807614', 'to follow', 'None', NULL, NULL),
(5, '8f14e45fceea167a5a36dedd4bea2543', '4', '3', '09950096099', NULL, NULL, NULL, '09950096099', 'to follow', 'Please mark as claimed after received for monitoring purposes in our end', NULL, NULL),
(6, 'c20ad4d76fe97759aa27a0c99bff6710', '7', '1', '2', '002480313553', 'JASMIN MARIE MACALINO', NULL, NULL, 'to follow', 'Please mark as claimed after received for monitoring purposes in our end', NULL, NULL),
(7, 'c51ce410c124a10e0db5e4b97fc2af39', '8', '1', '11', '231110019236', 'APRIL ROSE BUENAFE', NULL, NULL, 'to follow', 'Please mark as claimed after received for monitoring purposes in our end', NULL, NULL),
(8, 'c74d97b01eae257e44aa9d5bade97baf', '15', '2', '3', NULL, NULL, '1234567890', NULL, 'to follow', 'Please mark as claimed after received for monitoring purposes in our end', NULL, NULL),
(9, '7d5e02786294c7bd3e573304d117a8d0', '14', '1', '9', '3209269337', 'SHEINHOWER ALFAD', 'undefined', NULL, 'N/A', 'Hi Sir,\r\nattached photo is the proof of deposit of your cash out please remind that P10.00 transfer charge will be deducted on your e-wallet balance.', '2022-02-01 02:17:55', '2022-02-01 22:36:04'),
(10, '0ebd595486740686fac2b649f4fb3d10', '10', '1', '11', '122110000956', 'MARISSA ARCENAL', 'undefined', NULL, '3384760953', 'Hi Mam P25.00 are deducted for deposit charge via online transfer.', '2022-02-01 16:49:23', '2022-02-01 17:02:53'),
(11, 'fd583bb5d4ce2a5a99fe387410e499f3', '13', '1', '4', '220710447610', 'JAY CRIS DOLLENTE', 'undefined', NULL, '0053808', 'Hi Sir,\r\n\r\nAttached proof of deposit thru gcash.\r\nplease be advise that P15.00 ofdeposit transfer are deducted to your deposit request.\r\n\r\nkindly click claim after you received the deposit.', '2022-02-02 23:55:32', '2022-02-03 00:15:29');

-- --------------------------------------------------------

--
-- Table structure for table `upgrade_accounts`
--

CREATE TABLE `upgrade_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(100) NOT NULL,
  `slot_id` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `investor_code` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slot_amount` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `investment_amount` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `effective_date` date DEFAULT NULL,
  `date_requested` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `upgrade_accounts`
--

INSERT INTO `upgrade_accounts` (`id`, `user_id`, `slot_id`, `investor_code`, `slot_amount`, `investment_amount`, `effective_date`, `date_requested`, `created_at`, `updated_at`) VALUES
(1, 3, '2022QtUggUQU6j2kB26VL93mTofMWlVmTn7EiVXIZGJKpRWj61upwh', 'INVSTR001', NULL, '300000', '2021-11-27', '2022-01-05', '2022-01-05 19:51:24', '2022-01-05 19:51:24'),
(2, 11, '2021xdG1Hku4nQmQG0EY8zsYoBAiiNbqxhXCCtOxUMBagDHpFaRCya', 'INVSTR009', NULL, '20000', '2021-10-01', '2021-09-30', '2022-01-05 19:51:24', '2022-01-05 19:51:24');

-- --------------------------------------------------------

--
-- Table structure for table `upgrade_bank_transfers`
--

CREATE TABLE `upgrade_bank_transfers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bank_transfer_id` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transfer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transfer_name` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `valid_id` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `upgrade_bank_transfers`
--

INSERT INTO `upgrade_bank_transfers` (`id`, `bank_transfer_id`, `user_id`, `transfer_type`, `transfer_name`, `account_number`, `account_name`, `valid_id`, `created_at`, `updated_at`) VALUES
(1, '20225ymENn5OWaUx3CVUZZ6eQWWigA2qu1AbmV2DMTI8vshSbUWRm9', '3', '1', '2', '002120081480', 'Richie Moratalla', 'E0205046561', '2022-01-05 19:51:24', '2022-01-05 19:51:24'),
(2, '202173zdaZxc2rtXaon0sc8rQ0EXpjyo1kVzm709UC0h81tqTWQ4d7', '11', '1', '9', '1669244572', 'Odetha A. Sevila', 'E0205046561', '2022-01-05 19:51:24', '2022-01-05 19:51:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `investor_type` int(100) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `generated_password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_type`, `investor_type`, `name`, `email`, `phone_number`, `email_verified_at`, `password`, `generated_password`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 0, 'Mylene Cas', 'mylenecaschuan@yahoo.com', '09172371877', NULL, '$2y$10$tRXKNxg1Krmr29eD2nSDUOUbxXu8lBUC7eyswSw2MQ0iNkOBwZs6S', 'password', '1', 'QPrjdWQbsZASGSEWSFubyrs2Fsux2Diex71gMGNUmAdTcefum1ZhbJw6rWG3', '2021-06-18 17:40:16', '2021-09-07 17:24:34'),
(2, 'accounting', 0, 'Marga Louise', 'marga.accounting@gmail.com', '09172331828', NULL, '$2y$10$HdkAuyII9FpRVLdNh6pLCemuP/io.4S7piUGMu9M1MWOJ4tCOIpoK', 'password', '1', NULL, '2021-06-22 16:08:46', '2021-06-22 16:08:46'),
(3, 'investor', 2, 'RICHIE MORATALLA', 'richie_moratalla@yahoo.com', '09173077398', NULL, '$2y$10$Ypgl0t.uqcQtNCG4hZzdSucmVmraclyakB.S43FhnpKZ3pM6DZHWS', 'RichieNM36$$$', '1', NULL, '2021-09-01 14:56:04', '2021-09-01 14:56:04'),
(4, 'investor', 1, 'CECILIA GIGANTONE', 'cecilia.gigantone24@gmail.com', '09950096099', NULL, '$2y$10$FbbE3vAEoCYui47a3slDiOtEpYozo5wXIJTZ/tGPoqaU77aRzHK3e', 'wifecece1024', '1', 'vzRD2soP2DRElXGjnc6UZk6Algvh5ja8RVwueJP8NGkb0i300krDqXuVvIxP', '2021-09-07 18:09:04', '2021-09-07 18:28:39'),
(5, 'investor', 1, 'MAUREEN ODATO', 'maureenodato27@gmail.com', '09664388517', NULL, '$2y$10$NuVG63RnlakYnoTyQcpVmebWvh.8EcgGyMm3bomlBKkXDuBkDYJxC', 'maliyahysit27', '1', '6wiJS2jmL8Haog7JftznmH4NhSMrSELbmnaI9Agzj1MUW4KAm0V1GFpjynxq', '2021-09-07 18:34:32', '2021-09-07 19:17:18'),
(6, 'investor', 1, 'NELIA DELA CRUZ', 'angellocsin1967@gmail.com', '09176188325', NULL, '$2y$10$YXIuylGCzH15GNe2ng2COu0E1REBTXKu9jFtNWOBXIjcQi1GA0UxK', 'mashala', '1', NULL, '2021-09-08 15:56:51', '2021-09-08 15:56:51'),
(7, 'investor', 1, 'JASMIN MARIE ROQUE', 'jasmin_macalino@yahoo.com', '09617187272', NULL, '$2y$10$WCtznm6XNhP2CuR4OfnwyOstbEtz/BA3bkzULOQQvjxeAW9lLSm3S', '03251992', '1', NULL, '2021-09-08 17:58:13', '2021-09-08 17:58:13'),
(8, 'investor', 1, 'APRIL ROSE BUENAFE', 'aprilrosebuenafe@gmail.com', '09957514018', NULL, '$2y$10$C7i1tGPH4mX.YOY1kiMEB.IWm/4NvZCNP.q5TPxEaOa3xe6bG5.A6', 'Newyear2021', '1', NULL, '2021-09-08 18:07:49', '2021-09-08 18:07:49'),
(9, 'investor', 1, 'EDMAR DIRAIN', 'edmar.dirain1986@yahoo.com', '09159957609', NULL, '$2y$10$vhg/x8XdO2.nhQ5VnEEg9uRMP/O8jxonDvR.yuWBOAxC4Xri8hsHu', 'pWKNH05js', '1', NULL, '2021-09-08 21:04:26', '2021-09-08 21:04:26'),
(10, 'investor', 2, 'MARISSA ARCENAL', 'marissaarcenal7@gmail.com', '09159968719', NULL, '$2y$10$EV6toQDHShEfsZM4OWztg.ZiyvQnp1mx7A8Av6AG1RcBjTm.ophdO', 'YHhaoIhtf', '1', NULL, '2021-09-08 21:17:09', '2021-09-13 09:29:13'),
(11, 'investor', 2, 'ODETHA SEVILA', 'tiyanakme78@gmail.com', '66531934895', NULL, '$2y$10$noGOG90SFSr8Hy9Ygk.QY.3165g8J2WGDjTK3//ifs9hM.UCC4zUa', 'tawakalna78', '1', NULL, '2021-10-06 12:56:17', '2021-10-06 12:56:17'),
(12, 'accounting', 0, 'Alexander Jacob', 'alexjacobcasloan1982@gmail.com', '09171825391', NULL, '$2y$10$gdKOnV4NdR5GKhqPYKzc2el1C.rYhq.cFBN7ILNR.dbBFFt/Dtday', 'casloan_app', '1', NULL, NULL, NULL),
(13, 'investor', 2, 'JAY CRIS DOLLENTE', 'jaycris777@gmail.com', '09174050554', NULL, '$2y$10$vA0DciT2..ZrYX1m./zQ2eDj5Mb/0W14hmaVbaj5qrkfRIBF.SfRW', 'T0thehustle1', '1', NULL, '2021-11-08 11:32:30', '2021-11-08 11:32:30'),
(14, 'investor', 2, 'SHEINHOWER ALFAD', 'wowiebirowa@gmail.com', '00000000000', NULL, '$2y$10$LxQL2SIhYKLEkgwMIrNvte14hsm8mXxlAarp2wKRqgteUGVPSF6.u', 'JQhO4wjGpfuQ', '1', NULL, '2021-11-08 11:43:46', '2021-11-08 11:43:46'),
(15, 'investor', 1, 'MELANIE NALAPO', 'M@Yahoo.com', '09268449611', NULL, '$2y$10$yxflHA6zDydRdhLhzEA91.j/USiOe.K18C/ve.GxDgxfQ/NzdEbhC', 'G0vPWrRjKt1g', '1', NULL, '2021-11-08 11:48:46', '2021-11-08 11:48:46'),
(16, 'investor', 1, 'GINA DE GRACIA', 'degraciaalbren@gmail.com', '00000000000', NULL, '$2y$10$2kC58FbpnrEDhtchtH1pre33eGwFZmtZ5u5OkLDuKxqwVs8n0/zTi', 'Y4e3Sf693MFT', '1', NULL, '2021-11-08 12:07:54', '2021-11-08 12:07:54'),
(17, 'investor', 1, 'CAS LOAN & FINANCIAL SUPPORT SERVICES', 'clfss_urdanetamain@yahoo.com', '09156655526', NULL, '$2y$10$mATovUOltWj/Ine7lxYL6Oq5ATsa.qANU.2HbLHBXd3jTVDyr6OrO', 'FB1bAkQu2OCA', '1', NULL, '2021-11-08 12:20:56', '2021-11-08 12:20:56'),
(18, 'investor', 2, 'APHRIL CANLAS', 'kaiamoreping@gmail.com', '393274457739', NULL, '$2y$10$l3LyMunewZ9wVaVjW4jF7OyhXG8qnVJFn9oJ5uBSlsIVYPZRNvEyS', 'ghbRnflje4Vh', '1', NULL, '2021-12-13 16:49:00', '2021-12-13 17:11:46'),
(19, 'investor', 2, 'RANDY VINLUAN', 'ravin1119@yahoo.com', '09080850870', NULL, '$2y$10$IK94B/NSwwnht4Aoo2oOBei9ukHSLYpFAzrkQLOtj40.6Bt6Kd4uu', 'shtMD7UCwBVj', '1', NULL, '2021-12-13 17:11:05', '2021-12-13 17:11:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bank_transfers`
--
ALTER TABLE `bank_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `capital_funds`
--
ALTER TABLE `capital_funds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `collateral_reports`
--
ALTER TABLE `collateral_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deposit_slips`
--
ALTER TABLE `deposit_slips`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `e_wallets`
--
ALTER TABLE `e_wallets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `investments`
--
ALTER TABLE `investments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profits`
--
ALTER TABLE `profits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slots`
--
ALTER TABLE `slots`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_bank_transfers`
--
ALTER TABLE `sub_bank_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_receivers`
--
ALTER TABLE `sub_receivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `upgrade_accounts`
--
ALTER TABLE `upgrade_accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `upgrade_bank_transfers`
--
ALTER TABLE `upgrade_bank_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bank_transfers`
--
ALTER TABLE `bank_transfers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `capital_funds`
--
ALTER TABLE `capital_funds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `collateral_reports`
--
ALTER TABLE `collateral_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `deposit_slips`
--
ALTER TABLE `deposit_slips`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `e_wallets`
--
ALTER TABLE `e_wallets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `investments`
--
ALTER TABLE `investments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `profits`
--
ALTER TABLE `profits`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `slots`
--
ALTER TABLE `slots`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `sub_bank_transfers`
--
ALTER TABLE `sub_bank_transfers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sub_receivers`
--
ALTER TABLE `sub_receivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `upgrade_accounts`
--
ALTER TABLE `upgrade_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `upgrade_bank_transfers`
--
ALTER TABLE `upgrade_bank_transfers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
