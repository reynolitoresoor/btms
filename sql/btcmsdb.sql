-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 27, 2024 at 06:52 PM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.0.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `btcmsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `log` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `case_reports`
--

CREATE TABLE `case_reports` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `complaint_id` int(11) NOT NULL,
  `respondents` text NOT NULL,
  `complaint` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `case_reports`
--

INSERT INTO `case_reports` (`id`, `user_id`, `complaint_id`, `respondents`, `complaint`, `created_at`, `updated_at`) VALUES
(1, 16, 16, 'test', '<p>test rates</p>', '2024-01-26 17:46:58', '2024-01-26 22:11:15'),
(2, 16, 16, 'asdfasdfa', '<p>test ra nui.s</p>', '2024-01-27 04:03:05', '2024-01-26 22:11:48'),
(3, 16, 16, 'asdfasdfasdf', '<p>asdfasdfasdf</p>', '2024-01-27 07:03:24', '2024-01-27 07:03:24'),
(4, 16, 16, 'test only', '<p>test</p>', '2024-01-27 07:04:39', '2024-01-27 07:04:39');

-- --------------------------------------------------------

--
-- Table structure for table `case_resolutions`
--

CREATE TABLE `case_resolutions` (
  `id` int(11) NOT NULL,
  `complaint_id` int(11) NOT NULL,
  `officials` text NOT NULL,
  `resolution` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=ongoing, 1=resolved,2=unsolved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `case_resolutions`
--

INSERT INTO `case_resolutions` (`id`, `complaint_id`, `officials`, `resolution`, `status`, `created_at`, `updated_at`) VALUES
(4, 16, '18,21', '<p>test</p>', 1, '2024-01-27 06:14:43', '2024-01-27 06:14:43'),
(5, 16, '18,21', '<p>test</p>', 2, '2024-01-27 06:20:53', '2024-01-27 06:20:53'),
(6, 16, '18,21', '<p>tesafasdfas</p>', 0, '2024-01-27 06:21:44', '2024-01-27 06:21:44'),
(7, 16, '18,21', '<p>test</p>', 0, '2024-01-27 15:52:31', '2024-01-27 15:52:31'),
(8, 16, '18,21', '<p>test</p>', 0, '2024-01-27 15:53:06', '2024-01-27 15:53:06');

-- --------------------------------------------------------

--
-- Table structure for table `complaint`
--

CREATE TABLE `complaint` (
  `complaint_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `complaint` varchar(255) NOT NULL,
  `purok_id` int(11) NOT NULL,
  `complaint_type_id` int(11) NOT NULL,
  `description` text NOT NULL,
  `witness` varchar(255) NOT NULL,
  `remarks` text DEFAULT NULL,
  `file_upload` text NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) NOT NULL DEFAULT '0' COMMENT '1-accepted,0-pending,2-cancelled'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `complaint`
--

INSERT INTO `complaint` (`complaint_id`, `user_id`, `complaint`, `purok_id`, `complaint_type_id`, `description`, `witness`, `remarks`, `file_upload`, `created_at`, `updated_at`, `status`) VALUES
(6, 16, 'Marites ang silingan namo.', 1, 6, 'Marites kayo ang silingan namo.', '', 'tests', '../uploads/complaints/fover-love-logo.png', '2024-01-24', '2024-01-25 03:50:13', '1'),
(13, 24, 'Sige og video ning silingan namong yabag kayo mo kanta.', 3, 6, 'Alingogngog kayo ning silingan namo dri. Ako tang ireklamo Kap. Salamat.', '', '', '../uploads/complaints/brahman.jpg', '2024-01-25', '2024-01-25 10:42:03', '0'),
(16, 16, 'Test ra.', 3, 4, 'test', 'test witness', NULL, '', '2024-01-25', '2024-01-25 11:16:13', '1');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_type`
--

CREATE TABLE `complaint_type` (
  `id` int(11) NOT NULL,
  `type` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `complaint_type`
--

INSERT INTO `complaint_type` (`id`, `type`, `description`) VALUES
(1, 'Land Dispute', 'test'),
(3, 'Amuck', ''),
(4, 'Animals', ''),
(5, 'Trash', ''),
(6, 'Others', '');

-- --------------------------------------------------------

--
-- Table structure for table `details`
--

CREATE TABLE `details` (
  `details_id` int(10) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `age` int(10) NOT NULL,
  `user_type` varchar(50) NOT NULL,
  `user_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `hearing_schedules`
--

CREATE TABLE `hearing_schedules` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `remarks` text DEFAULT NULL,
  `schedule_date` datetime NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=pending,1=done,2=cancelled',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hearing_schedules`
--

INSERT INTO `hearing_schedules` (`id`, `user_id`, `name`, `description`, `remarks`, `schedule_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 16, 'Land Grabbing Hearing', 'Land grabbing schedule description.', 'Okay na.', '2024-01-24 16:17:20', 1, '2024-01-24 08:18:42', '2024-01-25 03:36:42'),
(2, 24, 'asdfasdfas', 'asdfasdf', '', '2024-01-25 05:03:00', 0, '2024-01-24 18:03:33', '2024-01-25 08:53:05'),
(3, 16, 'aaaddd', 'asdfasdfa', '', '2024-01-31 04:04:00', 2, '2024-01-24 18:04:25', '2024-01-25 01:54:43'),
(4, 16, 'test', 'asdfasdf', '', '2024-01-25 05:07:00', 2, '2024-01-24 18:07:22', '2024-01-25 08:53:05');

-- --------------------------------------------------------

--
-- Table structure for table `incident_reports`
--

CREATE TABLE `incident_reports` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `purok_id` int(11) NOT NULL,
  `incident_type_id` int(11) NOT NULL,
  `incident` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `remarks` text DEFAULT NULL,
  `status` tinyint(4) DEFAULT 0,
  `file_upload` text NOT NULL,
  `incident_date` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `incident_reports`
--

INSERT INTO `incident_reports` (`id`, `user_id`, `purok_id`, `incident_type_id`, `incident`, `description`, `remarks`, `status`, `file_upload`, `incident_date`, `created_at`, `updated_at`) VALUES
(4, 16, 3, 2, 'Sakyanan ga banggaanay', 'Nag dasmaganay ang sakyanan ganina sa purok 3 dapit.', NULL, 0, '../uploads/incidents/car incident.jpeg', NULL, '2024-01-25 17:32:44', '2024-01-25 17:32:44'),
(5, 16, 3, 1, 'Stabbing incident', 'Gi dunggab ni kano si kana.', NULL, 0, '', NULL, '2024-01-25 17:33:52', '2024-01-25 17:33:52'),
(8, 16, 1, 1, 'test', 'test', NULL, 0, '', '2024-01-27 04:00:00', '2024-01-27 14:39:56', '2024-01-27 14:39:56');

-- --------------------------------------------------------

--
-- Table structure for table `incident_type`
--

CREATE TABLE `incident_type` (
  `id` int(11) NOT NULL,
  `type` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `incident_type`
--

INSERT INTO `incident_type` (`id`, `type`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Stabbing Incident', 'test', '2024-01-25 15:05:24', '2024-01-25 15:05:24'),
(2, 'Vehicular Incident', 'tests', '2024-01-25 15:05:37', '2024-01-25 15:05:37');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `message_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `reply_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`message_id`, `user_id`, `reply_id`, `message`, `status`, `created_at`) VALUES
(10, 16, NULL, 'This is a test message.', 1, '2024-01-23 19:41:49'),
(11, 16, NULL, 'hahahhaha', 1, '2024-01-23 20:30:02'),
(18, 19, 11, 'asdfasdfasdf', 1, '2024-01-24 11:01:19'),
(19, 19, 11, 'asdfasdf', 1, '2024-01-24 11:07:44'),
(21, 19, 11, 'hahahaha naunsa na man na.', 1, NULL),
(22, 19, 11, 'okay ra pud dagay na siya? wa pud na nabuang?', 1, NULL),
(23, 19, 11, 'hahahaha sapata kayo.', 1, NULL),
(26, 16, NULL, 'hahahaha gane sapatang tawhana jud.', 1, '2024-01-23 21:43:17');

-- --------------------------------------------------------

--
-- Table structure for table `purok`
--

CREATE TABLE `purok` (
  `id` int(11) NOT NULL,
  `purok` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `purok`
--

INSERT INTO `purok` (`id`, `purok`, `description`) VALUES
(1, 'Purok 1', ''),
(2, 'Purok 2', ''),
(3, 'Purok 3', ''),
(4, 'Purok 4', ''),
(5, 'Purok 5', ''),
(6, 'Purok 6', ''),
(7, 'Purok 1', 'test'),
(8, 'test', 'test');

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `report_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` int(11) NOT NULL,
  `user_type` int(11) NOT NULL,
  `subject` int(11) NOT NULL,
  `details` int(11) NOT NULL,
  `dare_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `field` varchar(255) NOT NULL,
  `value` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `field`, `value`, `created_at`, `updated_at`) VALUES
(1, '1', '#feb236', '2024-01-26 05:19:14', '2024-01-26 05:19:14'),
(2, '2', '#2eca6a', '2024-01-26 05:20:23', '2024-01-26 05:20:23'),
(3, '3', '#e06377', '2024-01-26 05:21:14', '2024-01-26 05:21:14'),
(4, '4', '#ff771d', '2024-01-26 05:22:06', '2024-01-26 05:22:06'),
(5, '5', '#a2836e', '2024-01-26 05:22:44', '2024-01-26 05:22:44'),
(6, '7', '#6b5b95', '2024-01-26 05:23:49', '2024-01-26 05:23:49'),
(7, '6', '#fff', '2024-01-26 05:36:54', '2024-01-26 05:36:54');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(250) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) NOT NULL,
  `type` int(11) NOT NULL COMMENT '1=admin,2=captain,3=councilor,4=secretary,5=barangay police,6=resident,7=staff',
  `email` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `contact_no` varchar(255) NOT NULL,
  `profile` text NOT NULL,
  `online` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`, `first_name`, `last_name`, `middle_name`, `type`, `email`, `address`, `contact_no`, `profile`, `online`, `date_created`) VALUES
(16, 'test', '098f6bcd4621d373cade4e832627b4f6', 'tests', 'tests', 'tests', 6, 'test@gmail.com', 'test', 'test', '../uploads/images/brahman.jpg', 0, '2024-01-22 23:48:55'),
(18, 'captain', 'ab334feeb31c05124cb73fa12571c2f6', 'Captain', 'Captain', 'captain', 2, 'captain@gmail.com', 'dumaguete city', '097747274234', '', 0, '2024-01-24 10:33:11'),
(19, 'staff', '1253208465b1efa876f982d8a9e73eef', 'staff', 'staff', 'staff', 7, 'staff@gmail.com', 'dumaguete city', '097723646243', '../uploads/images/fover-love-logo.png', 0, '2024-01-24 10:33:47'),
(20, 'secretary', '889b2b111b4bc3adb722f0fcff480901', 'secretary', 'secretary', 'secretary', 4, 'secretary@gmail.com', 'dumaguete city', '09716236312', '', 1, '2024-01-24 10:34:35'),
(21, 'councilor', '1d2562eec5142e590984a7f0ad335ddf', 'councilor', 'councilor', 'coucilor', 3, 'coucilor@gmail.com', 'dumaguete city', '09727476464', '', 0, '2024-01-24 10:35:20'),
(22, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin', 'admin', 'admin', 1, 'admin@gmail.com', 'dumaguete city', '092342342', '', 0, '2024-01-24 11:27:59'),
(23, 'tanod', '66e79ea513264fe8e9518364426f1f1c', 'tanod', 'tanod', 'tanod', 5, 'tanod@gmail.com', 'dumaguete city', '096626244', '../uploads/images/wedding ring.png', 0, '2024-01-24 11:28:57'),
(24, 'johndoe', '098f6bcd4621d373cade4e832627b4f6', 'john', 'doe', 'miller', 6, 'johndoe@gmail.com', 'dumaguete city', '0987171272', '', 0, '2024-01-25 01:40:50'),
(26, 'afasdfads', '098f6bcd4621d373cade4e832627b4f6', 'sasdfaa', 'ress', 'asdfaa', 6, 'tech@xtar.biz', 'asfdasdf', '24234234', '', 0, '2024-01-26 03:01:10');

-- --------------------------------------------------------

--
-- Table structure for table `user_type`
--

CREATE TABLE `user_type` (
  `id` int(11) NOT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_type`
--

INSERT INTO `user_type` (`id`, `type`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '2024-01-26 05:29:28', '2024-01-26 05:29:28'),
(2, 'Barangay Captain', '2024-01-26 05:30:11', '2024-01-26 05:30:11'),
(3, 'Barangay Councilor', '2024-01-26 05:30:11', '2024-01-26 05:30:11'),
(4, 'Barangay Secretary', '2024-01-26 05:30:11', '2024-01-26 05:30:11'),
(5, 'Barangay Police', '2024-01-26 05:30:11', '2024-01-26 05:30:11'),
(6, 'Resident', '2024-01-26 05:30:11', '2024-01-26 05:30:11'),
(7, 'Barangay Staff', '2024-01-26 05:30:11', '2024-01-26 05:30:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `case_reports`
--
ALTER TABLE `case_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `case_resolutions`
--
ALTER TABLE `case_resolutions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaint`
--
ALTER TABLE `complaint`
  ADD PRIMARY KEY (`complaint_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `complaint_type`
--
ALTER TABLE `complaint_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `details`
--
ALTER TABLE `details`
  ADD PRIMARY KEY (`details_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `hearing_schedules`
--
ALTER TABLE `hearing_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `incident_reports`
--
ALTER TABLE `incident_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `incident_type`
--
ALTER TABLE `incident_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `staff_id` (`reply_id`);

--
-- Indexes for table `purok`
--
ALTER TABLE `purok`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_type`
--
ALTER TABLE `user_type`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `case_reports`
--
ALTER TABLE `case_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `case_resolutions`
--
ALTER TABLE `case_resolutions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `complaint`
--
ALTER TABLE `complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `complaint_type`
--
ALTER TABLE `complaint_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `details`
--
ALTER TABLE `details`
  MODIFY `details_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `hearing_schedules`
--
ALTER TABLE `hearing_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `incident_reports`
--
ALTER TABLE `incident_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `incident_type`
--
ALTER TABLE `incident_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `purok`
--
ALTER TABLE `purok`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `user_type`
--
ALTER TABLE `user_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaint`
--
ALTER TABLE `complaint`
  ADD CONSTRAINT `complaint_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `details`
--
ALTER TABLE `details`
  ADD CONSTRAINT `details_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `report`
--
ALTER TABLE `report`
  ADD CONSTRAINT `report_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
