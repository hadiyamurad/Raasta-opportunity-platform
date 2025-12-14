-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 04, 2025 at 08:12 AM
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
-- Database: `raasta_2`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `applicant_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `cinc` varchar(50) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` enum('male','female','other','prefer-not-to-say') DEFAULT NULL,
  `nationality` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `education_level` enum('high-school','associate','bachelor','master','doctorate','other') DEFAULT NULL,
  `institution` varchar(255) DEFAULT NULL,
  `field_of_study` varchar(255) DEFAULT NULL,
  `program_type` varchar(225) DEFAULT NULL,
  `annual_income` varchar(50) DEFAULT NULL,
  `household_size` int(11) DEFAULT NULL,
  `financial_need` text DEFAULT NULL,
  `id_document` varchar(255) DEFAULT NULL,
  `income_proof` varchar(255) DEFAULT NULL,
  `academic_records` varchar(255) DEFAULT NULL,
  `additional_info` text DEFAULT NULL,
  `program_id` int(11) NOT NULL,
  `organization_id` int(11) NOT NULL,
  `status` enum('pending','accepted','declined') DEFAULT 'pending',
  `registration_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `applicant_name`, `email`, `contact`, `cinc`, `dob`, `gender`, `nationality`, `address`, `city`, `state`, `zip_code`, `country`, `education_level`, `institution`, `field_of_study`, `program_type`, `annual_income`, `household_size`, `financial_need`, `id_document`, `income_proof`, `academic_records`, `additional_info`, `program_id`, `organization_id`, `status`, `registration_date`, `created_at`) VALUES
(1, NULL, 'ali@example.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 'pending', '2025-01-25', '2025-10-01 17:40:54'),
(4, NULL, 'ayesha@example.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 4, 'pending', '2025-01-10', '2025-10-01 17:40:54'),
(6, NULL, 'hina@example.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 6, 'accepted', '2025-02-22', '2025-10-01 17:40:54'),
(7, NULL, 'fahad@example.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, 7, 'pending', '2025-12-05', '2025-10-01 17:40:54'),
(8, NULL, 'kiran@example.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, 8, 'declined', '2025-06-03', '2025-10-01 17:40:54'),
(10, NULL, 'nida@example.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, 10, 'accepted', '2025-02-15', '2025-10-01 17:40:54'),
(11, 'Zoya Fatima', 'zoya08fatima@gmail.com', '03310277115', 'Eveniet velit vel a', '1989-03-03', 'other', 'Qui eveniet molliti', 'H#B/52 Bilal town, near shamsi society,malir halt,karachi', 'Karachi', 'Esse fugiat sunt ut', '73725', 'Pakistan', 'other', 'Quia velit est inve', 'Ut consequatur vel i', '', '816', 12, 'Ut voluptas in volup', '68e0b88153bd5_emberkeep-sorting-hat3.png', '68e0b88154015_emberkeep-sorting-hat2.png', '', 'Voluptate consectetu', 10, 10, 'pending', '2025-10-04', '2025-10-04 06:02:41'),
(12, 'Zoya Fatima', 'zoya08fatima@gmail.com', '03310277115', 'Cillum elit tempor ', '2004-02-21', 'other', 'Dicta dignissimos la', 'H#B/52 Bilal town, near shamsi society,malir halt,karachi', 'Karachi', 'Dolorem lorem earum ', '40845', 'Pakistan', 'other', 'Sit et architecto n', 'Voluptate ut quis do', 'Education', '42', 66, 'Ducimus quo eos of', '', '', '68e0ba4d4b2f9_emberkeep-logo-lock.png', 'Non non rerum error ', 4, 4, 'pending', '2025-10-04', '2025-10-04 06:10:21');

-- --------------------------------------------------------

--
-- Table structure for table `organizations`
--

CREATE TABLE `organizations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(100) NOT NULL,
  `reg_no` varchar(225) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(50) NOT NULL,
  `address` text DEFAULT NULL,
  `password` varchar(225) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `organizations`
--

INSERT INTO `organizations` (`id`, `name`, `type`, `reg_no`, `email`, `contact`, `address`, `password`, `created_at`) VALUES
(1, 'Helping Handss', 'Education', 'REG001', 'info@helpinghands.o', '03001234567', 'Lahore, Pakistan', '123456789', '2025-10-01 17:39:04'),
(3, 'Green Future', 'Environment', 'REG003', 'support@greenfuture.org', '03021234567', 'Islamabad, Pakistan', '', '2025-10-01 17:39:04'),
(4, 'Bright Minds', 'Education', 'REG004', 'hello@brightminds.org', '03031234567', 'Rawalpindi, Pakistan', '', '2025-10-01 17:39:04'),
(5, 'Health First', 'Healthcare', 'REG005', 'team@healthfirst.org', '03041234567', 'Faisalabad, Pakistan', '', '2025-10-01 17:39:04'),
(6, 'Food Relief', 'Social Welfare', 'REG006', 'relief@foodrelief.org', '03051234567', 'Multan, Pakistan', '', '2025-10-01 17:39:04'),
(7, 'Safe Shelter', 'Housing', 'REG007', 'admin@safeshelter.org', '03061234567', 'Peshawar, Pakistan', '', '2025-10-01 17:39:04'),
(8, 'Tech Access', 'Technology', 'REG008', 'info@techaccess.org', '03071234567', 'Quetta, Pakistan', '', '2025-10-01 17:39:04'),
(9, 'Youth Power', 'Youth Empowerment', 'REG009', 'contact@youthpower.org', '03081234567', 'Hyderabad, Pakistan', '', '2025-10-01 17:39:04'),
(10, 'Animal Care', 'Animal Welfare', 'REG010', 'help@animalcare.org', '03091234567', 'Sialkot, Pakistan', '', '2025-10-01 17:39:04'),
(11, 'Future Builders', 'Skills Training', 'REG011', 'info@futurebuilders.org', '1234567890', 'Gujranwala, Pakistan', '87654321', '2025-10-02 13:17:38');

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `organization_id` int(11) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `capacity` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `seats_filled` int(11) DEFAULT 0,
  `seats_left` int(11) GENERATED ALWAYS AS (`capacity` - `seats_filled`) STORED,
  `status` enum('upcoming','ongoing','completed','cancelled') DEFAULT 'upcoming',
  `request_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `eligibility_gpa_min` decimal(3,2) DEFAULT NULL,
  `eligibility_financial_status` enum('any','low','middle','high') DEFAULT 'any',
  `eligibility_location` varchar(255) DEFAULT NULL,
  `eligibility_experience` enum('any','none','some','extensive') DEFAULT 'any',
  `eligibility_gpa_max` decimal(3,2) DEFAULT NULL,
  `eligibility_household_min` int(11) DEFAULT NULL,
  `eligibility_household_max` int(11) DEFAULT NULL,
  `eligibility_income_min` decimal(10,2) DEFAULT NULL,
  `eligibility_income_max` decimal(10,2) DEFAULT NULL,
  `eligibility_medical_conditions` text DEFAULT NULL,
  `eligibility_housing_situation` enum('any','homeless','temporary','unstable','stable') DEFAULT 'any',
  `eligibility_family_size_min` int(11) DEFAULT NULL,
  `eligibility_family_size_max` int(11) DEFAULT NULL,
  `eligibility_animal_experience` enum('any','none','some','extensive') DEFAULT 'any',
  `eligibility_facility_type` varchar(255) DEFAULT NULL,
  `eligibility_field_of_study` varchar(255) DEFAULT NULL,
  `eligibility_age_min` int(11) DEFAULT NULL,
  `eligibility_age_max` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `name`, `organization_id`, `category`, `description`, `capacity`, `start_date`, `end_date`, `seats_filled`, `status`, `request_status`, `created_at`, `updated_at`, `eligibility_gpa_min`, `eligibility_financial_status`, `eligibility_location`, `eligibility_experience`, `eligibility_gpa_max`, `eligibility_household_min`, `eligibility_household_max`, `eligibility_income_min`, `eligibility_income_max`, `eligibility_medical_conditions`, `eligibility_housing_situation`, `eligibility_family_size_min`, `eligibility_family_size_max`, `eligibility_animal_experience`, `eligibility_facility_type`, `eligibility_field_of_study`, `eligibility_age_min`, `eligibility_age_max`) VALUES
(1, 'Literacy Drive', 1, 'Education', 'Basic literacy program for underprivileged kids.', 100, '2025-02-01', '2025-05-01', 20, 'ongoing', 'approved', '2025-10-01 17:40:19', '2025-10-03 18:20:48', 3.00, 'low', NULL, 'any', NULL, NULL, NULL, NULL, NULL, NULL, 'any', NULL, NULL, 'any', NULL, NULL, NULL, NULL),
(3, 'Tree Plantation Drive', 3, 'Environment', 'Planting 500 trees in urban areas.', 150, '2025-04-01', '2025-04-30', 40, 'upcoming', 'approved', '2025-10-01 17:40:19', '2025-10-01 17:40:19', NULL, 'any', NULL, 'any', NULL, NULL, NULL, NULL, NULL, NULL, 'any', NULL, NULL, 'any', NULL, NULL, NULL, NULL),
(4, 'STEM for Girls', 4, 'Education', 'Workshops to promote STEM among girls.', 80, '2025-01-15', '2025-02-15', 60, 'completed', 'approved', '2025-10-01 17:40:19', '2025-10-03 18:20:48', 3.00, 'low', NULL, 'any', NULL, NULL, NULL, NULL, NULL, NULL, 'any', NULL, NULL, 'any', NULL, NULL, NULL, NULL),
(5, 'Cancer Awareness', 5, 'Healthcare', 'Awareness campaign on cancer prevention.', 300, '2025-05-01', '2025-05-10', 0, 'upcoming', 'approved', '2025-10-01 17:40:19', '2025-10-02 19:12:26', NULL, 'any', NULL, 'any', NULL, NULL, NULL, NULL, NULL, NULL, 'any', NULL, NULL, 'any', NULL, NULL, NULL, NULL),
(6, 'Food Distribution', 6, 'Social Welfare', 'Food packages for flood victims.', 500, '2025-02-20', '2025-03-20', 200, 'ongoing', 'approved', '2025-10-01 17:40:19', '2025-10-01 17:40:19', NULL, 'any', NULL, 'any', NULL, NULL, NULL, NULL, NULL, NULL, 'any', NULL, NULL, 'any', NULL, NULL, NULL, NULL),
(7, 'Winter Shelter', 7, 'Housing', 'Temporary shelters for homeless.', 120, '2025-12-01', '2026-01-15', 90, 'upcoming', 'approved', '2025-10-01 17:40:19', '2025-10-02 19:08:58', NULL, 'any', NULL, 'any', NULL, NULL, NULL, NULL, NULL, NULL, 'any', NULL, NULL, 'any', NULL, NULL, NULL, NULL),
(8, 'Digital Skills Training', 8, 'Technology', 'Basic IT training for youth.', 100, '2025-06-01', '2025-07-15', 10, 'cancelled', 'rejected', '2025-10-01 17:40:19', '2025-10-02 19:02:37', NULL, 'any', NULL, 'any', NULL, NULL, NULL, NULL, NULL, NULL, 'any', NULL, NULL, 'any', NULL, NULL, NULL, NULL),
(10, 'Animal Rescue Drive', 10, 'Animal Welfare', 'Rescue and adoption campaign.', 50, '2025-02-10', '2025-02-28', 30, 'ongoing', 'approved', '2025-10-01 17:40:19', '2025-10-01 17:40:19', NULL, 'any', NULL, 'any', NULL, NULL, NULL, NULL, NULL, NULL, 'any', NULL, NULL, 'any', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','ngo','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', 'admin123', 'admin', '2025-10-03 16:51:17', '2025-10-03 16:51:17'),
(2, 'hadiya', 'hadiamurad144@gmail.com', '$2y$10$Om4HpGEJi/q2FP7C1D0Mx.Q8qNN.RVMHp62m7yg7XjsNgflamWssi', 'user', '2025-10-03 18:38:24', '2025-10-03 18:38:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_applications_programs` (`program_id`),
  ADD KEY `fk_applications_organizations` (`organization_id`);

--
-- Indexes for table `organizations`
--
ALTER TABLE `organizations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reg_no` (`reg_no`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_programs_ngos` (`organization_id`);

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
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `organizations`
--
ALTER TABLE `organizations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `fk_applications_organizations` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_applications_programs` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `programs`
--
ALTER TABLE `programs`
  ADD CONSTRAINT `fk_programs_ngos` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
