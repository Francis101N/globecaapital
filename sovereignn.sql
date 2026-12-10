-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 25, 2025 at 05:58 PM
-- Server version: 10.1.40-MariaDB
-- PHP Version: 7.3.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `Sovereign Nexar Capital`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(10) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `user`, `pass`, `email`, `date_created`) VALUES
(1, 'TrustVault', '1122334455', 'Sovereign Nexar Capitals@com', '2025-11-06 21:33:46');

-- --------------------------------------------------------

--
-- Table structure for table `deposit`
--

CREATE TABLE `deposit` (
  `id` int(10) NOT NULL,
  `username` varchar(100) NOT NULL,
  `package` varchar(100) NOT NULL,
  `payment_method` varchar(100) NOT NULL,
  `amount` varchar(500) NOT NULL,
  `profit` varchar(100) NOT NULL,
  `wallet_address` varchar(300) NOT NULL,
  `status` varchar(100) NOT NULL,
  `created_at` varchar(100) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `deposit`
--

INSERT INTO `deposit` (`id`, `username`, `package`, `payment_method`, `amount`, `profit`, `wallet_address`, `status`, `created_at`, `date_created`) VALUES
(9, 'jojo', 'SILVER PLAN', 'BITCOIN', '15000', '4500', 'bc1qrzdnsecuv6j5yxapf2d879rt05hd52zltghc8n', 'Approved', '2025-11-09 07:30:52', '2025-11-09 07:30:52'),
(10, 'tbf', 'STANDARD PLAN', 'BITCOIN', '500', '75', 'bc1qrzdnsecuv6j5yxapf2d879rt05hd52zltghc8n', 'Approved', '2025-11-11 00:22:54', '2025-11-11 00:22:54'),
(11, 'kosi001', 'GOLD PLAN', 'USDT', '50000', '22500', 'TQGoQYn54VzUgB8RumRMuLnyAisS31yoqW', 'Rejected', '2025-11-14 06:34:08', '2025-11-14 06:34:08');

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `id` int(10) NOT NULL,
  `account_id` varchar(100) NOT NULL,
  `surname` varchar(200) NOT NULL,
  `firstname` varchar(200) NOT NULL,
  `middlename` varchar(200) NOT NULL,
  `sex` varchar(10) NOT NULL,
  `dob` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(200) NOT NULL,
  `passport` varchar(200) NOT NULL,
  `bitcoin_address` varchar(500) DEFAULT NULL,
  `usdt_address` varchar(500) DEFAULT NULL,
  `eth_address` varchar(500) DEFAULT NULL,
  `account_balance` varchar(500) DEFAULT NULL,
  `ref` varchar(500) DEFAULT NULL,
  `total_referral_bonus` varchar(50) DEFAULT NULL,
  `last_login` varchar(100) DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`id`, `account_id`, `surname`, `firstname`, `middlename`, `sex`, `dob`, `address`, `email`, `phone`, `username`, `password`, `passport`, `bitcoin_address`, `usdt_address`, `eth_address`, `account_balance`, `ref`, `total_referral_bonus`, `last_login`, `date_created`) VALUES
(2, 'NWA-1854-2025', 'Nwankwo', 'Francis', '', 'Male', '2025-11-07', 'No 30 EMMA Avenue', 'francisnwankwo1972@gmail.com', '07010010811', 'david', '123456', 'uploads/1762335645_bitcoin.jpg', '', '', '', '10700', NULL, NULL, '17th Nov, 2025 01:05am', '2025-11-05 01:40:45'),
(4, 'NWA-7401-2025', 'Nwankwo', 'Francis', 'Chidera', 'Male', '2025-11-20', 'Tttgg', 'francisnwankwo37@gmail.com', '07010010811', 'fran', '000000', 'uploads/1762335813_bitcoin.jpg', 'btc testing', 'usdt testing', 'eth testing', '49558995', 'tbf', '7', '10th Nov, 2025 08:06am', '2025-11-05 01:43:33'),
(6, 'NWA-2370-2025', 'Nwankwo', 'Francis', '', 'Male', '2025-11-20', 'No 30 EMMA Avenue', 'francisnwankwo1972@gmail.com', '07010010811', 'administrator', '123456', 'uploads/1762336431_bitcoin.jpg', NULL, NULL, NULL, NULL, 'tbf', '7', '5th Nov, 2025 05:01am', '2025-11-05 01:53:51'),
(7, 'NWA-1864-2025', 'Nwankwo', 'Francis', '', 'Male', '2025-11-20', 'No 30 EMMA Avenue', 'francisnwankwo1972@gmail.com', '07010010811', 'administrator', '000000', 'uploads/1762336530_bitcoin.jpg', NULL, NULL, NULL, NULL, NULL, NULL, '5th Nov, 2025 05:01am', '2025-11-05 01:55:30'),
(13, 'AJE-5292-2025', 'Ajeagbu', 'Chini', 'Zita', 'female', '2025-11-28', 'unical, nigeria', 'francisnwankwo101@yahoo.com', '07010010811', 'Hermosa', '123456', 'uploads/1762700565_german .jpg', NULL, NULL, NULL, NULL, 'self', NULL, '9th Nov, 2025 10:03am', '2025-11-09 07:02:45'),
(16, 'NWA-2473-2025', 'Nwankwo', 'Francis', 'Chidera', 'male', '2025-11-21', 'Tttgg', 'francisnwankwo101@yahoo.com', '07010010811', 'Sovereign Nexar Capital', '123456', 'uploads/1762712111_btc wallpapert.jpg', NULL, NULL, NULL, NULL, NULL, '7', NULL, '2025-11-09 10:15:11'),
(17, 'TES-8601-2025', 'testing', 'testing', 'testing', 'male', '2025-12-02', 'No50 ifite awka', 'francisnwankwo101@yahoo.com', '08069815240', 'testing', '123456', 'uploads/1762712179_chioma.jpg', NULL, NULL, NULL, '200', 'jojo', '7', '11th Nov, 2025 01:02am', '2025-11-09 10:16:19'),
(18, 'NWA-8628-2025', 'Nwankwo', 'Ebube', 'Francis', 'Male', '2025-11-12', 'No 30 EMMA Avenue', 'francisnwankwo1972@gmail.com', '07010010811', 'Ebube101', 'EE12345', 'uploads/1763027210_Gemini_Generated_Image_u3p6ylu3p6ylu3p6.png', NULL, NULL, NULL, NULL, 'techbyfrancis', '7', '13th Nov, 2025 04:59am', '2025-11-13 01:46:50'),
(19, 'NWA-6696-2025', 'Nwankwo', 'Francis', 'tbf', 'female', '2025-11-18', 'No 30 EMMA Avenue', 'francisnwankwo1972@gmail.com', '07010010811', 'Breezy', '123456', 'uploads/1763027616_logo-black-removebg-preview.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-13 01:53:36'),
(20, 'RAP-4544-2025', 'rapuluchukwu', 'joseph', 'kosiso', 'Male', '2025-11-10', 'Ago Palace , Lagos', 'francisnwankwo1972@gmail.com', '07043091569', 'kosi001', 'joseph001', 'uploads/1763130131_trust-icon.png', NULL, NULL, NULL, '50000', NULL, NULL, '15th Nov, 2025 01:36am', '2025-11-14 06:22:11');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(10) NOT NULL,
  `account_id` varchar(50) NOT NULL,
  `username` varchar(100) NOT NULL,
  `type` varchar(50) NOT NULL,
  `currency` varchar(50) NOT NULL,
  `amount` varchar(500) NOT NULL,
  `reference` varchar(100) NOT NULL,
  `description` varchar(500) NOT NULL,
  `show_module` varchar(50) NOT NULL,
  `created_at` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `account_id`, `username`, `type`, `currency`, `amount`, `reference`, `description`, `show_module`, `created_at`) VALUES
(1, 'NWA-7401-2025', 'fran', 'Deposit', 'Usdt', '5', '000664', 'profit for initial deposit', 'YES', '2025-11-10 08:59:08'),
(2, 'NWA-7401-2025', 'fran', 'Withdraw', 'Usdt', '5', '40000', 'withdrawal for November', 'YES', '2025-11-10 20:22:22'),
(3, 'NWA-7401-2025', 'fran', 'Withdraw', 'Usdt', '5', '40000', 'withdrawal for November', 'YES', '2025-11-10 20:37:04'),
(5, 'NWA-7401-2025', 'fran', 'Withdraw', 'Bitcoin', '40000', '0002837', 'testing', 'YES', '2025-11-10 20:45:01'),
(6, 'TES-8601-2025', 'testing', 'Deposit', 'Bitcoin', '50', '000839', 'testing', 'YES', '2025-11-10 20:47:44'),
(7, 'TES-8601-2025', 'testing', 'Withdraw', 'Bitcoin', '30', '000878', 'yo', 'YES', '2025-11-10 20:49:09'),
(8, 'TES-8601-2025', 'testing', 'Withdraw', 'Etheruim', '20', '000878', 'yo', 'YES', '2025-11-10 20:54:07'),
(9, 'TES-8601-2025', 'testing', 'Deposit', 'Bitcoin', '200', '000280', 'tshd', 'YES', '2025-11-10 21:00:09'),
(10, 'TBF-6503-2025', 'tbf', 'Deposit', 'Bitcoin', '0', '000566', 'welcome bonus', 'YES', '2025-11-11 00:25:26'),
(11, 'TBF-6503-2025', 'tbf', 'Deposit', 'Bitcoin', '5000', '000925', 'welcome bonus', 'YES', '2025-11-11 00:25:49'),
(12, 'TBF-6503-2025', 'tbf', 'Withdraw', 'Bitcoin', '4000', '000049', 'ww', 'YES', '2025-11-11 00:33:08'),
(13, 'TBF-6503-2025', 'tbf', 'Withdraw', 'Bitcoin', '900', '000460', '', 'YES', '2025-11-11 03:55:04'),
(14, 'NWA-1854-2025', 'david', 'Withdraw', 'Bitcoin', '4000', '000611', 'withdrawal successful', 'YES', '2025-11-11 07:10:11'),
(15, 'RAP-4544-2025', 'kosi001', 'Deposit', 'Usdt', '50000', '000701', 'your initial deposit.', 'YES', '2025-11-14 06:44:09'),
(16, 'NWA-1854-2025', 'david', 'DEPOSIT', 'Bitcoin', '2000', '', 'testing', '', '2025-11-16 11:38:46'),
(17, 'NWA-1854-2025', 'david', 'Withdraw', 'USDT', '2500', '000962', 'jdgga', '', '2025-11-16 11:45:47'),
(18, 'NWA-1854-2025', 'david', 'Deposit', 'Bitcoin', '200', '000200', 'mm', '', '2025-11-17 00:05:31'),
(19, 'NWA-1854-2025', 'david', 'Deposit', 'Bitcoin', '200', '000200', 'mm', '', '2025-11-17 00:08:13'),
(20, 'NWA-7401-2025', 'fran', 'Deposit', 'Bitcoin', '1000', '000295', 'w', '', '2025-11-17 00:09:13'),
(21, 'NWA-1854-2025', 'david', 'Deposit', 'USDT', '5000', '000571', 'n', '', '2025-11-17 00:14:06'),
(22, 'NWA-1854-2025', 'david', 'Deposit', 'USDT', '5000', '000571', 'n', '', '2025-11-17 00:14:41'),
(23, 'NWA-1854-2025', 'david', 'Deposit', 'Ethereum', '200', '000743', '20', '', '2025-11-17 00:43:41'),
(24, 'NWA-1854-2025', 'david', 'Deposit', 'Ethereum', '200', '000743', '20', '', '2025-11-17 00:44:41'),
(25, 'NWA-1854-2025', 'david', 'Deposit', 'Ethereum', '200', '000743', '20', '', '2025-11-17 00:46:04');

-- --------------------------------------------------------

--
-- Table structure for table `visitors`
--

CREATE TABLE `visitors` (
  `id` int(10) NOT NULL,
  `ip_address` varchar(100) NOT NULL,
  `operating_system` varchar(100) NOT NULL,
  `country` varchar(50) NOT NULL,
  `state/region` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `browser` varchar(100) NOT NULL,
  `token` varchar(500) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `visitors`
--

INSERT INTO `visitors` (`id`, `ip_address`, `operating_system`, `country`, `state/region`, `city`, `browser`, `token`, `date_created`) VALUES
(5, '99', '', '', '', '', '', '', '2025-11-15 04:10:18'),
(6, '90', '', '', '', 'oo', '', '', '2025-11-15 04:10:28'),
(7, '::1', 'Windows 10', 'Unknown', 'Unknown', 'Unknown', 'Chrome', 'bHBaR01JQmV2T3Nqb0hWT0VOSlZZQT09', '2025-11-15 04:18:30');

-- --------------------------------------------------------

--
-- Table structure for table `withdrawal`
--

CREATE TABLE `withdrawal` (
  `id` int(10) NOT NULL,
  `username` varchar(100) NOT NULL,
  `wallet_type` varchar(50) NOT NULL,
  `amount` varchar(500) NOT NULL,
  `reference` varchar(50) NOT NULL,
  `description` varchar(500) NOT NULL,
  `status` varchar(50) NOT NULL,
  `token` varchar(500) NOT NULL,
  `created_at` varchar(50) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `withdrawal`
--

INSERT INTO `withdrawal` (`id`, `username`, `wallet_type`, `amount`, `reference`, `description`, `status`, `token`, `created_at`, `date_created`) VALUES
(1, 'kosi001', 'Bitcoin', '50', '000777', 'please help me ', 'Approved', '1f5427461b98de4fad114b40871b57fc', '2025-11-14 22:52:40', '2025-11-14 22:52:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deposit`
--
ALTER TABLE `deposit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `withdrawal`
--
ALTER TABLE `withdrawal`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `deposit`
--
ALTER TABLE `deposit`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `visitors`
--
ALTER TABLE `visitors`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `withdrawal`
--
ALTER TABLE `withdrawal`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
