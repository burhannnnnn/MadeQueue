-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 28, 2026 at 03:37 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_si_klinik`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `queue_number` int(11) DEFAULT 0,
  `complaint` text DEFAULT NULL,
  `status` enum('PENDING','COMPLETED') DEFAULT 'PENDING',
  `diagnosis` text DEFAULT NULL,
  `prescription` text DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `date`, `time`, `queue_number`, `complaint`, `status`, `diagnosis`, `prescription`, `notes`) VALUES
(15, 24, 29, '2026-01-16', '04:03:00', 1, 'ketawa ketawa sendiri', 'PENDING', NULL, NULL, NULL),
(16, 24, 30, '2026-01-16', '03:03:00', 1, 'mata bengkak', 'PENDING', NULL, NULL, NULL),
(17, 26, 29, '2026-01-06', '14:12:00', 1, 'sakit', 'COMPLETED', 'bisul kamu ', 'paracetamol', NULL),
(18, 35, 34, '2026-01-24', '20:46:00', 1, 'belum sunat', 'PENDING', NULL, NULL, NULL),
(19, 35, 34, '2026-01-24', '14:55:00', 2, 'test', '', NULL, NULL, NULL),
(20, 35, 34, '2026-01-22', '20:57:00', 1, 'test', 'PENDING', NULL, NULL, NULL),
(21, 35, 34, '2026-01-22', '16:03:00', 2, 'test', 'PENDING', NULL, NULL, NULL),
(22, 35, 34, '2026-01-22', '15:03:00', 3, 'test', 'PENDING', NULL, NULL, NULL),
(23, 35, 34, '2026-01-21', '15:05:00', 1, 'test', 'COMPLETED', 'test', 'test', NULL),
(24, 35, 29, '2026-01-23', '06:11:00', 1, 'test', 'PENDING', NULL, NULL, NULL),
(25, 35, 34, '2026-01-21', '16:13:00', 2, 'test', 'COMPLETED', 'test', 'test', NULL),
(26, 37, 36, '2026-01-28', '09:26:00', 1, 'test', 'PENDING', NULL, NULL, NULL),
(27, 37, 36, '2026-01-21', '19:27:00', 1, 'test', 'COMPLETED', 'test', 'test', NULL),
(28, 35, 29, '2026-01-27', '13:27:00', 1, 'test', 'PENDING', NULL, NULL, NULL),
(29, 26, 29, '2026-01-27', '13:29:00', 2, 'test', 'PENDING', NULL, NULL, NULL),
(30, 26, 29, '2026-01-26', '15:04:00', 1, 'test', 'COMPLETED', 'aman', 'amin\r\n', NULL),
(31, 35, 29, '2026-01-26', '15:56:00', 2, 'test\r\n', 'COMPLETED', 'burut', 'nyoba', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `chats`
--

INSERT INTO `chats` (`id`, `sender_id`, `receiver_id`, `message`, `created_at`, `is_read`) VALUES
(1, 19, 1, 'P', '2025-12-23 11:30:02', 0),
(2, 1, 0, 'kunaon jang', '2025-12-23 11:30:41', 0),
(3, 20, 1, 'P', '2025-12-23 11:31:47', 0),
(4, 1, 19, 'gimana', '2025-12-23 11:54:55', 0),
(5, 1, 20, 'tes', '2025-12-23 11:55:01', 0),
(6, 22, 1, 'tes', '2025-12-23 13:15:18', 0),
(7, 1, 20, 'p', '2025-12-23 14:37:10', 0),
(8, 22, 1, 'min', '2025-12-24 01:48:34', 0),
(9, 1, 22, 'woyy', '2025-12-24 01:49:09', 0),
(10, 19, 1, 'bangke', '2025-12-24 06:57:10', 0),
(11, 1, 19, 'si anjing te sopan sia', '2025-12-24 07:05:50', 0),
(12, 24, 1, 'tes', '2025-12-24 14:40:30', 1),
(13, 24, 1, 'TES', '2025-12-24 15:04:44', 1),
(14, 24, 1, 'tes', '2025-12-24 15:10:05', 1),
(15, 1, 26, 'tes', '2025-12-24 17:16:26', 0),
(16, 26, 1, 'tus', '2025-12-24 17:17:03', 1),
(17, 26, 1, 'tes', '2025-12-24 17:21:21', 1),
(18, 27, 1, 'tes', '2025-12-24 17:21:46', 1),
(19, 27, 1, 'tes', '2025-12-24 17:21:49', 1),
(20, 24, 1, 'haloooo', '2025-12-24 17:27:25', 1),
(21, 27, 1, 'haloooo', '2025-12-24 17:27:44', 1),
(22, 27, 1, 'haloooo', '2025-12-24 17:27:50', 1),
(23, 26, 1, 'hai', '2025-12-24 17:28:48', 1),
(24, 26, 1, 'hai', '2025-12-24 17:28:52', 1),
(25, 1, 26, 'p', '2025-12-24 17:30:08', 0),
(26, 1, 26, 'p', '2025-12-24 17:30:12', 0),
(27, 1, 25, 'p', '2025-12-24 17:30:17', 0),
(28, 1, 25, 'p', '2025-12-24 17:30:20', 0),
(29, 1, 24, 'p', '2025-12-24 17:31:11', 0),
(30, 1, 24, 'p', '2025-12-24 17:31:14', 0),
(31, 1, 24, 'o', '2025-12-24 17:31:19', 0),
(32, 24, 1, 'tes', '2025-12-24 17:37:56', 1),
(33, 1, 25, 'tes', '2025-12-24 17:45:16', 0),
(34, 1, 25, 'p', '2025-12-24 17:45:20', 0),
(35, 1, 25, 'tes', '2025-12-24 17:45:23', 0),
(36, 25, 1, 'tes balik', '2025-12-24 17:46:03', 1),
(37, 1, 24, 'tes', '2025-12-24 17:56:08', 0),
(38, 25, 1, 'tes', '2025-12-24 17:56:32', 1),
(39, 24, 1, 'tes', '2025-12-24 17:56:53', 1),
(40, 1, 25, 'tes', '2025-12-24 17:57:28', 0),
(41, 1, 27, 'p', '2025-12-24 17:57:36', 0),
(42, 1, 27, 'p', '2025-12-24 17:57:41', 0),
(43, 1, 23, 'tes', '2025-12-24 18:37:08', 0),
(44, 1, 26, 'p', '2025-12-24 18:37:22', 0),
(45, 25, 1, 'halo', '2026-01-06 05:43:44', 1),
(46, 1, 29, 'tes', '2026-01-21 06:14:59', 0),
(47, 35, 1, 'test', '2026-01-21 09:21:28', 1),
(48, 1, 35, 'test', '2026-01-21 09:22:05', 0),
(49, 1, 35, 'test chat', '2026-01-21 09:23:12', 0),
(50, 1, 31, 'tes', '2026-01-26 07:22:38', 0),
(51, 1, 29, 'p', '2026-01-26 07:23:05', 0),
(52, 1, 29, 'p', '2026-01-26 07:23:13', 0),
(53, 1, 29, 'p', '2026-01-26 07:23:16', 0),
(54, 1, 29, 'p', '2026-01-26 07:23:19', 0),
(55, 1, 29, 'p', '2026-01-26 07:23:21', 0),
(56, 1, 29, 'p', '2026-01-26 07:23:38', 0),
(57, 1, 29, 'p', '2026-01-26 07:23:41', 0),
(58, 1, 29, 'test', '2026-01-26 07:30:03', 0),
(59, 1, 29, 'test', '2026-01-26 07:30:06', 0),
(60, 1, 26, 'p', '2026-01-26 07:31:58', 0),
(61, 1, 26, 'p', '2026-01-26 07:32:01', 0),
(62, 1, 26, 'p', '2026-01-26 07:32:06', 0),
(63, 1, 26, 'p', '2026-01-26 07:32:10', 0),
(64, 1, 26, 'p', '2026-01-26 07:32:25', 0),
(65, 1, 26, 'p', '2026-01-26 07:32:28', 0),
(66, 1, 26, 'p', '2026-01-26 07:32:32', 0),
(67, 1, 26, 'p\\', '2026-01-26 07:32:34', 0),
(68, 29, 1, 'tes', '2026-01-26 07:46:52', 1),
(69, 1, 29, 'tes', '2026-01-26 08:32:10', 0),
(70, 1, 29, 'test', '2026-01-26 08:45:10', 0),
(71, 1, 29, 'test', '2026-01-26 08:47:59', 0);

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `sender_role` enum('doctor','admin') NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0,
  `receiver_role` varchar(20) DEFAULT 'doctor'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `sender_id`, `receiver_id`, `sender_role`, `message`, `created_at`, `is_read`, `receiver_role`) VALUES
(1, 29, 1, 'doctor', 'tes', '2026-01-26 15:13:37', 0, 'doctor'),
(2, 29, 1, 'doctor', 'tes', '2026-01-26 15:31:51', 1, 'admin'),
(3, 29, 1, 'doctor', 'tes', '2026-01-26 15:39:02', 1, 'admin'),
(4, 29, 1, 'doctor', 'test', '2026-01-26 15:44:52', 1, 'admin'),
(5, 29, 1, 'doctor', 'tes', '2026-01-26 15:47:38', 1, 'admin'),
(6, 1, 34, 'admin', 'tes', '2026-01-26 15:54:31', 0, 'doctor'),
(7, 29, 1, 'doctor', 'test', '2026-01-26 15:54:57', 1, 'admin'),
(8, 29, 1, 'doctor', 'halo', '2026-01-26 15:55:00', 1, 'admin'),
(9, 1, 34, 'admin', 'halo ada gak', '2026-01-26 15:55:32', 0, 'doctor'),
(10, 1, 35, 'admin', 'test', '2026-01-28 20:13:37', 0, 'doctor'),
(11, 1, 35, 'admin', 'tes', '2026-01-28 20:13:42', 0, 'doctor'),
(12, 1, 35, 'admin', 'tees', '2026-01-28 20:13:46', 0, 'doctor'),
(13, 1, 35, 'admin', 'tes', '2026-01-28 20:13:50', 0, 'doctor'),
(14, 1, 35, 'admin', 'tes', '2026-01-28 20:13:53', 0, 'doctor'),
(15, 1, 35, 'admin', 'test', '2026-01-28 20:13:58', 0, 'doctor'),
(16, 1, 29, 'admin', 'tes', '2026-01-28 21:06:07', 1, 'doctor'),
(17, 1, 29, 'admin', 'ada apa', '2026-01-28 21:06:14', 1, 'doctor'),
(18, 1, 29, 'admin', 'tes', '2026-01-28 21:13:06', 0, 'doctor'),
(19, 1, 29, 'admin', 'test', '2026-01-28 21:13:11', 0, 'doctor'),
(20, 1, 29, 'admin', 'tes', '2026-01-28 21:14:39', 0, 'doctor'),
(21, 1, 29, 'admin', 'tes', '2026-01-28 21:34:22', 0, 'doctor');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('ADMIN','DOCTOR','PATIENT') DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `work_days` varchar(100) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT 'default.png',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `image`, `email`, `password`, `role`, `specialization`, `start_time`, `end_time`, `work_days`, `profile_pic`, `phone`, `address`) VALUES
(1, 'Admin Utama', NULL, 'admin@mail.com', 'admin123', 'ADMIN', NULL, NULL, NULL, NULL, 'default.png', NULL, NULL),
(23, 'Dylan Hafizh Z', NULL, 'dylan@mail.com', 'yuga123', 'ADMIN', NULL, NULL, NULL, NULL, 'default.png', NULL, NULL),
(24, 'Abdul Rafi Rasyid', NULL, 'abdul@mail.com', 'abdul123', 'PATIENT', '', '00:00:00', '00:00:00', '', 'user_24_1766585243.PNG', '', ''),
(26, 'Rafi Iqbal Maulana', NULL, 'rafi@mail.com', 'rafi123', 'PATIENT', '', '00:00:00', '00:00:00', '', 'user_26_1767698687.png', '', ''),
(27, 'Ilmi Rifki Ramadhan', NULL, 'ilmi@mail.com', 'ilmi123', 'PATIENT', '', '00:00:00', '00:00:00', '', 'default.png', NULL, NULL),
(29, 'Marvel', NULL, 'marvel97@mail.com', 'marvel97', 'DOCTOR', 'Dokter Mental', '15:00:00', '21:00:00', 'Senin, Selasa, Jumat', 'doc_29_1768983566.jpg', NULL, NULL),
(30, 'Arnold', NULL, 'arnold25@mail.com', 'yuga123', 'ADMIN', NULL, NULL, NULL, NULL, 'default.png', NULL, NULL),
(31, 'Raymond', NULL, 'raymond21@mail.com', 'raynond21', 'DOCTOR', 'Dokter Gigi', '09:00:00', '15:00:00', 'Senin, Kamis', 'default.png', NULL, NULL),
(32, 'Strange', NULL, 'strange57@mail.com', 'strange57', 'DOCTOR', 'Dokter Umum', '09:00:00', '15:00:00', 'Senin, Selasa, Rabu, Kamis, Jumat', 'doc_32_1769418825.webp', NULL, NULL),
(34, 'testing', NULL, 'doktertest@mail.com', 'test123', 'DOCTOR', 'dokter sunat', '08:00:00', '16:00:00', 'Senin, Selasa, Rabu, Kamis, Jumat', 'doc_34_1768981677.jpg', NULL, NULL),
(35, 'usertest', NULL, 'test@mail.com', 'test123', 'PATIENT', '', '00:00:00', '00:00:00', '', 'user_35_1768981540.jpg', '', ''),
(36, 'yuga', NULL, 'yuga@mail.com', 'yuga123', 'DOCTOR', 'bedah', '08:00:00', '21:00:00', 'Rabu', 'doc_36_1768991394.png', NULL, NULL),
(37, 'asep', NULL, 'asep@mail.com', 'asep123', 'PATIENT', '', '00:00:00', '00:00:00', '', 'default.png', NULL, NULL),
(38, '1', NULL, '1@mail.com', '1', 'PATIENT', '', '00:00:00', '00:00:00', '', 'default.png', NULL, NULL),
(39, '2', NULL, '2@mail.com', 'yuga123', 'DOCTOR', 'gigi', '21:34:00', '21:34:00', 'Minggu', 'default.png', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_ibfk_1` (`patient_id`),
  ADD KEY `appointments_ibfk_2` (`doctor_id`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sender_receiver` (`sender_id`,`receiver_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
