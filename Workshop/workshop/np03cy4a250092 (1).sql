-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 15, 2026 at 12:52 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cy4a250092`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcement`
--

CREATE TABLE `announcement` (
  `announcement_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `message` varchar(255) NOT NULL,
  `posted_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `announcement`
--

INSERT INTO `announcement` (`announcement_id`, `title`, `message`, `posted_date`) VALUES
(1, 'Workshop submissions', 'Upload your workshop to the student server before the next session.', '2026-12-08'),
(2, 'Quiz reminder', 'The HTML and CSS basics quiz will be held next week.', '2026-12-10'),
(3, 'New material', 'Networking course notes have been added.', '2026-12-12');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `course_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `image_alt` varchar(150) NOT NULL,
  `course_link` varchar(255) NOT NULL,
  `length_weeks` int(11) NOT NULL,
  `level_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`course_id`, `title`, `description`, `image_url`, `image_alt`, `course_link`, `length_weeks`, `level_id`) VALUES
(1, 'Web Development', 'Learn HTML, CSS and responsive design.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQc4lLGNoUHfPuzxjYs-fGHqAU4hPC3ilqQK-xYkp6TEA&s=10', 'Laptop showing website code', 'https://developer.mozilla.org/', 6, 1),
(2, 'Databases', 'Design tables and write SQL queries.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSTEEmwgGMamCLNv3DSFd12m5osedAdbotsdHo9_2WZgw_po-NLFm4s9SXv&s=10', 'Database servers in a data center', 'https://www.w3schools.com/sql/', 5, 2),
(3, 'Algorithms', 'Practise searching, sorting and problem solving.', 'https://cms.boardmix.com/images/articles/create-algorithm-flowchart-in-boardmix-step-2.png', 'Flowchart on a whiteboard showing an algorithm', 'https://www.freecodecamp.org/', 7, 2),
(4, 'Networking', 'Understand IP addresses, DNS and how data travels.', 'https://static.vecteezy.com/system/resources/thumbnails/073/975/330/small/network-switch-component-with-connected-fiber-ports-illuminated-in-blue-light-png.png', 'Network cables connected to a switch', 'https://developer.mozilla.org/', 4, 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`course_title` varchar(100)
,`level_name` varchar(30)
,`resource_title` varchar(100)
,`type_name` varchar(50)
,`url` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `deadline`
--

CREATE TABLE `deadline` (
  `deadline_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `due_date` date NOT NULL,
  `course_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `deadline`
--

INSERT INTO `deadline` (`deadline_id`, `title`, `due_date`, `course_id`) VALUES
(1, 'Workshop 1: Responsive website', '2026-12-20', 1),
(2, 'Quiz: HTML and CSS basics', '2026-12-22', 1);

-- --------------------------------------------------------

--
-- Table structure for table `level`
--

CREATE TABLE `level` (
  `level_id` int(11) NOT NULL,
  `level_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `level`
--

INSERT INTO `level` (`level_id`, `level_name`) VALUES
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `module`
--

CREATE TABLE `module` (
  `module_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `module_number` int(11) NOT NULL,
  `module_title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `module`
--

INSERT INTO `module` (`module_id`, `course_id`, `module_number`, `module_title`) VALUES
(1, 1, 1, 'HTML Basics'),
(2, 1, 2, 'CSS Styling'),
(3, 1, 3, 'Flexbox and Grid'),
(4, 1, 4, 'Responsive Design'),
(5, 1, 5, 'JavaScript Basics'),
(6, 1, 6, 'Final Project'),
(7, 2, 1, 'Introduction to Databases'),
(8, 2, 2, 'Designing Tables'),
(9, 2, 3, 'Writing SQL Queries'),
(10, 2, 4, 'Joins and Views'),
(11, 2, 5, 'Normalization'),
(12, 3, 1, 'Introduction to Algorithms'),
(13, 3, 2, 'Searching'),
(14, 3, 3, 'Sorting'),
(15, 3, 4, 'Recursion'),
(16, 3, 5, 'Data Structures'),
(17, 3, 6, 'Problem Solving'),
(18, 3, 7, 'Complexity'),
(19, 4, 1, 'Network Basics'),
(20, 4, 2, 'IP Addressing'),
(21, 4, 3, 'DNS'),
(22, 4, 4, 'How Data Travels');

-- --------------------------------------------------------

--
-- Table structure for table `resource`
--

CREATE TABLE `resource` (
  `resource_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `resource`
--

INSERT INTO `resource` (`resource_id`, `title`, `url`, `description`, `course_id`, `type_id`) VALUES
(1, 'MDN Web Docs', 'https://developer.mozilla.org/', 'HTML, CSS and JavaScript reference', 1, 1),
(2, 'W3C Validator', 'https://validator.w3.org/', 'Check your HTML for errors', 1, 2),
(3, 'Flexbox Froggy', 'https://flexboxfroggy.com/', 'Learn Flexbox with a game', 1, 3),
(4, 'Grid Garden', 'https://cssgridgarden.com/', 'Learn CSS Grid with a game', 1, 3),
(5, 'W3Schools SQL', 'https://www.w3schools.com/sql/', 'SQL tutorial with examples', 2, 5),
(6, 'freeCodeCamp', 'https://www.freecodecamp.org/', 'Free coding and algorithm practice', 3, 5),
(7, 'Khan Academy', 'https://www.khanacademy.org/', 'General learning resource for any subject', NULL, 5);

-- --------------------------------------------------------

--
-- Table structure for table `resource_type`
--

CREATE TABLE `resource_type` (
  `type_id` int(11) NOT NULL,
  `type_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `resource_type`
--

INSERT INTO `resource_type` (`type_id`, `type_name`) VALUES
(1, 'Documentation'),
(3, 'Game'),
(2, 'Tool'),
(5, 'Tutorial'),
(4, 'Video');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcement`
--
ALTER TABLE `announcement`
  ADD PRIMARY KEY (`announcement_id`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `level_id` (`level_id`);

--
-- Indexes for table `deadline`
--
ALTER TABLE `deadline`
  ADD PRIMARY KEY (`deadline_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`level_id`),
  ADD UNIQUE KEY `level_name` (`level_name`);

--
-- Indexes for table `module`
--
ALTER TABLE `module`
  ADD PRIMARY KEY (`module_id`),
  ADD UNIQUE KEY `course_id` (`course_id`,`module_number`);

--
-- Indexes for table `resource`
--
ALTER TABLE `resource`
  ADD PRIMARY KEY (`resource_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `type_id` (`type_id`);

--
-- Indexes for table `resource_type`
--
ALTER TABLE `resource_type`
  ADD PRIMARY KEY (`type_id`),
  ADD UNIQUE KEY `type_name` (`type_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcement`
--
ALTER TABLE `announcement`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `deadline`
--
ALTER TABLE `deadline`
  MODIFY `deadline_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `level`
--
ALTER TABLE `level`
  MODIFY `level_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `module`
--
ALTER TABLE `module`
  MODIFY `module_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `resource`
--
ALTER TABLE `resource`
  MODIFY `resource_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `resource_type`
--
ALTER TABLE `resource_type`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cy4a250092`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `c`.`title` AS `course_title`, `l`.`level_name` AS `level_name`, `r`.`title` AS `resource_title`, `rt`.`type_name` AS `type_name`, `r`.`url` AS `url` FROM (((`course` `c` join `level` `l` on(`c`.`level_id` = `l`.`level_id`)) join `resource` `r` on(`c`.`course_id` = `r`.`course_id`)) join `resource_type` `rt` on(`r`.`type_id` = `rt`.`type_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `course`
--
ALTER TABLE `course`
  ADD CONSTRAINT `course_ibfk_1` FOREIGN KEY (`level_id`) REFERENCES `level` (`level_id`);

--
-- Constraints for table `deadline`
--
ALTER TABLE `deadline`
  ADD CONSTRAINT `deadline_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `course` (`course_id`);

--
-- Constraints for table `module`
--
ALTER TABLE `module`
  ADD CONSTRAINT `module_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `course` (`course_id`);

--
-- Constraints for table `resource`
--
ALTER TABLE `resource`
  ADD CONSTRAINT `resource_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `course` (`course_id`),
  ADD CONSTRAINT `resource_ibfk_2` FOREIGN KEY (`type_id`) REFERENCES `resource_type` (`type_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
