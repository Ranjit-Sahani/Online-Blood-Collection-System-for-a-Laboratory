-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 28, 2026 at 09:17 PM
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
-- Database: `online blood collection system`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointements`
--

CREATE TABLE `appointements` (
  `APT_ID` int(11) NOT NULL,
  `P_ID` int(2) NOT NULL,
  `P_NAME` varchar(100) DEFAULT NULL,
  `APT_DATE` date NOT NULL,
  `APT_TIME` time NOT NULL,
  `P_ADDRESS` text NOT NULL,
  `GENDER` varchar(6) NOT NULL,
  `AGE` int(2) NOT NULL,
  `PHONE_NO` varchar(15) DEFAULT NULL,
  `TEST` varchar(50) NOT NULL,
  `apt_status` varchar(20) NOT NULL DEFAULT 'Pending',
  `ASSIGNED_TO` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointements`
--

INSERT INTO `appointements` (`APT_ID`, `P_ID`, `P_NAME`, `APT_DATE`, `APT_TIME`, `P_ADDRESS`, `GENDER`, `AGE`, `PHONE_NO`, `TEST`, `apt_status`, `ASSIGNED_TO`) VALUES
(8, 7, 'Krish', '2026-08-26', '22:23:00', 'Valsad', 'Male', 21, '7845684125', 'Blood Group Test', 'Completed', 3),
(11, 8, 'Sandeep', '2026-08-28', '14:45:00', 'Abrama', 'Male', 34, '6234543354', 'Blood Group Test', 'Cancelled', 6),
(13, 8, 'Sandeep', '2026-08-27', '09:00:00', 'VALSAD', 'Male', 34, '6234543354', 'Complete Blood Count (CBC)', 'Completed', 3),
(14, 9, 'Rahi Patel', '2026-08-26', '10:00:00', 'B - 302 Swati appartment, Vapi', 'Female', 25, '6947385960', 'Hemoglobin Test', 'Completed', 5),
(16, 10, 'Ranjit Sahani', '2026-08-27', '11:00:00', 'Valsad', 'Male', 19, '9328451070', 'Complete Blood Count (CBC)', 'completed', 2),
(17, 10, 'Ranjit Sahani', '2026-08-27', '15:00:00', 'Tithal Road, Valsad', 'Male', 19, '9328451070', 'Blood Sugar Test', 'completed', 2),
(18, 11, 'Yash Lad', '2026-08-28', '13:00:00', '302 - Garden Paradise, Abrama, Valsad', 'Male', 20, '6353891962', 'Hemoglobin Test', 'completed', 2),
(19, 11, 'Yash Lad', '2026-08-28', '12:00:00', 'Valsad', 'Male', 20, '6353891962', 'Complete Blood Count (CBC)', 'completed', 2),
(20, 11, 'Yash Lad', '2026-08-31', '09:00:00', 'Abrama', 'Male', 20, '6353891962', 'Blood Group Test', 'completed', 3),
(25, 11, 'Yash Lad', '2026-08-29', '09:00:00', 'Mograwadi', 'Male', 20, '6353891962', 'Blood Group Test', 'completed', 3),
(26, 11, 'Yash Lad', '2026-08-29', '10:00:00', 'Abrama', 'Male', 20, '6353891962', 'Blood Sugar Test', 'Pending', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bill`
--

CREATE TABLE `bill` (
  `BILL_ID` int(11) NOT NULL,
  `APT_ID` int(11) NOT NULL,
  `P_ID` int(11) NOT NULL,
  `TEST_NAME` varchar(100) NOT NULL,
  `AMOUNT` decimal(10,2) NOT NULL,
  `BILL_DATE` date NOT NULL,
  `BILL_STATUS` varchar(50) NOT NULL DEFAULT 'Generated'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bill`
--

INSERT INTO `bill` (`BILL_ID`, `APT_ID`, `P_ID`, `TEST_NAME`, `AMOUNT`, `BILL_DATE`, `BILL_STATUS`) VALUES
(1, 26, 11, 'Blood Sugar Test', 150.00, '2026-08-29', 'Generated');

-- --------------------------------------------------------

--
-- Table structure for table `lab_staff`
--

CREATE TABLE `lab_staff` (
  `S_ID` int(11) NOT NULL,
  `S_EMAIL` varchar(25) DEFAULT NULL,
  `S_NAME` varchar(100) NOT NULL,
  `S_DESIGNATION` varchar(15) DEFAULT NULL,
  `PASSWORD` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lab_staff`
--

INSERT INTO `lab_staff` (`S_ID`, `S_EMAIL`, `S_NAME`, `S_DESIGNATION`, `PASSWORD`) VALUES
(1, 'Raj01@gmail.com', 'Raj', 'Admin', 'Admin123'),
(2, 'Smit27@gmail.com', 'Smit Rathod', 'Lab Assistant', 'Smit01'),
(3, 'aarav.patel@gmail.com', 'Aarav Patel', 'Lab Assistant', 'Aarav123'),
(4, 'diya.shah@gmail.com', 'Diya Shah', 'Lab Assistant', 'Diya123'),
(5, 'rohan.mehta@gmail.com', 'Rohan Mehta', 'Lab Assistant', 'Rohan123'),
(6, 'ananya.desai@gmail.com', 'Ananya Desai', 'Lab Assistant', 'Ananya123');

-- --------------------------------------------------------

--
-- Table structure for table `paitents`
--

CREATE TABLE `paitents` (
  `P_ID` int(11) NOT NULL,
  `P_NAME` varchar(25) DEFAULT NULL,
  `GENDER` varchar(6) DEFAULT NULL,
  `AGE` int(2) DEFAULT NULL,
  `BLOOD_GROUP` varchar(5) DEFAULT NULL,
  `PHONE_NO` varchar(10) DEFAULT NULL,
  `E_MAIL` varchar(30) DEFAULT NULL,
  `PASSWORD` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paitents`
--

INSERT INTO `paitents` (`P_ID`, `P_NAME`, `GENDER`, `AGE`, `BLOOD_GROUP`, `PHONE_NO`, `E_MAIL`, `PASSWORD`) VALUES
(7, 'Krish Patel', 'Male', 21, 'B+', '7845684125', 'Krish@gmail.com', 'Krish123'),
(8, 'Sandeep Mali', 'Male', 34, 'A-', '6234543354', 'sandeep123@gmail.com', 'Sandeep123'),
(9, 'Rahi Patel', 'Female', 25, 'A+', '6947385960', 'Rahi123@gmail.com', 'Rahip123'),
(10, 'Ranjit Sahani', 'Male', 19, 'O+', '9328451070', 'ranjitsahani2007@gmail.com', 'Ranjit123'),
(11, 'Yash Lad', 'Male', 20, 'O+', '6353891962', 'yashlad2912@gmail.com', 'Yash123123');

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `REPORT_ID` int(11) NOT NULL,
  `SAMPLE_ID` int(11) NOT NULL,
  `APT_ID` int(11) NOT NULL,
  `P_ID` int(11) NOT NULL,
  `RESULT` text NOT NULL,
  `REPORT_DATE` date NOT NULL,
  `REPORT_STATUS` varchar(50) NOT NULL DEFAULT 'Generated'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `report`
--

INSERT INTO `report` (`REPORT_ID`, `SAMPLE_ID`, `APT_ID`, `P_ID`, `RESULT`, `REPORT_DATE`, `REPORT_STATUS`) VALUES
(6, 6, 13, 8, 'Hemoglobin: 342\r\nRBC: 234\r\nWBC: 432\r\nPlatelets: 675', '2026-08-26', 'Generated'),
(7, 8, 16, 10, 'Hemoglobin: 543\r\nRBC: 3454\r\nWBC: 2345\r\nPlatelets: 5765', '2026-08-27', 'Generated'),
(8, 9, 17, 10, 'Blood Sugar Level: 185', '2026-08-28', 'Generated'),
(9, 10, 18, 11, 'Hemoglobin Level: 500', '2026-08-28', 'Generated'),
(10, 11, 19, 11, 'Hemoglobin: 342\nRBC: 456\nWBC: 432\nPlatelets: 1000', '2026-08-28', 'Generated'),
(11, 12, 20, 11, 'Blood Group: O-', '2026-08-28', 'Generated'),
(16, 17, 25, 11, 'Blood Group: AB+', '0000-00-00', 'Generated');

-- --------------------------------------------------------

--
-- Table structure for table `sample`
--

CREATE TABLE `sample` (
  `SAMPLE_ID` int(11) NOT NULL,
  `APT_ID` int(11) NOT NULL,
  `P_ID` int(11) NOT NULL,
  `SAMPLE_DATE` date NOT NULL,
  `SAMPLE_TIME` time NOT NULL,
  `RESULT` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sample`
--

INSERT INTO `sample` (`SAMPLE_ID`, `APT_ID`, `P_ID`, `SAMPLE_DATE`, `SAMPLE_TIME`, `RESULT`) VALUES
(5, 8, 7, '2026-08-25', '06:55:00', 'Blood Group: B-'),
(6, 13, 8, '2026-08-26', '10:20:00', 'Hemoglobin: 342\r\nRBC: 234\r\nWBC: 432\r\nPlatelets: 675'),
(7, 14, 9, '2026-08-26', '13:16:00', 'Hemoglobin Level: 342'),
(8, 16, 10, '2026-08-27', '19:50:00', 'Hemoglobin: 543\r\nRBC: 3454\r\nWBC: 2345\r\nPlatelets: 5765'),
(9, 17, 10, '2026-08-27', '20:00:00', 'Blood Sugar Level: 185'),
(10, 18, 11, '2026-08-28', '09:23:00', 'Hemoglobin Level: 500'),
(11, 19, 11, '2026-08-28', '09:29:00', 'Hemoglobin: 342\nRBC: 456\nWBC: 432\nPlatelets: 1000'),
(12, 20, 11, '2026-08-28', '12:51:00', 'Blood Group: O-'),
(17, 25, 11, '2026-08-28', '20:54:00', 'Blood Group: AB+');

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `TEST_ID` int(2) NOT NULL,
  `TEST_NAME` varchar(100) NOT NULL,
  `PRICE` decimal(10,2) NOT NULL,
  `DESCRIPTION` text NOT NULL,
  `REPORT_TIME` varchar(50) NOT NULL,
  `STATUS` varchar(20) NOT NULL DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tests`
--

INSERT INTO `tests` (`TEST_ID`, `TEST_NAME`, `PRICE`, `DESCRIPTION`, `REPORT_TIME`, `STATUS`) VALUES
(1, 'Complete Blood Count (CBC)', 300.00, 'Measures red blood cells, white blood cells, hemoglobin, hematocrit and platelets to evaluate overall blood health.', '6 Hours', 'Available'),
(2, 'Blood Sugar Test', 150.00, 'Checks the glucose level in the blood to diagnose diabetes.', '6 Hours', 'Available'),
(3, 'Blood Group Test', 200.00, 'Determines the ABO blood group and Rh factor.', '2 Hours', 'Available'),
(4, 'Hemoglobin Test', 180.00, 'Measures the hemoglobin concentration in the blood.', '6 Hours', 'Available');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointements`
--
ALTER TABLE `appointements`
  ADD PRIMARY KEY (`APT_ID`),
  ADD KEY `appointment_patient` (`P_ID`),
  ADD KEY `fk_appointment_assistant` (`ASSIGNED_TO`);

--
-- Indexes for table `bill`
--
ALTER TABLE `bill`
  ADD PRIMARY KEY (`BILL_ID`),
  ADD KEY `fk_bill_appointment` (`APT_ID`),
  ADD KEY `fk_bill_patient` (`P_ID`);

--
-- Indexes for table `lab_staff`
--
ALTER TABLE `lab_staff`
  ADD PRIMARY KEY (`S_ID`),
  ADD UNIQUE KEY `S_EMAIL` (`S_EMAIL`);

--
-- Indexes for table `paitents`
--
ALTER TABLE `paitents`
  ADD PRIMARY KEY (`P_ID`),
  ADD UNIQUE KEY `E_MAIL` (`E_MAIL`),
  ADD UNIQUE KEY `PHONE_NO` (`PHONE_NO`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`REPORT_ID`),
  ADD KEY `fk_report_patient` (`P_ID`),
  ADD KEY `fk_report_appointment` (`APT_ID`),
  ADD KEY `fk_report_sample` (`SAMPLE_ID`);

--
-- Indexes for table `sample`
--
ALTER TABLE `sample`
  ADD PRIMARY KEY (`SAMPLE_ID`),
  ADD KEY `sample_appointment` (`APT_ID`),
  ADD KEY `sample_patient` (`P_ID`);

--
-- Indexes for table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`TEST_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointements`
--
ALTER TABLE `appointements`
  MODIFY `APT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `bill`
--
ALTER TABLE `bill`
  MODIFY `BILL_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lab_staff`
--
ALTER TABLE `lab_staff`
  MODIFY `S_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `paitents`
--
ALTER TABLE `paitents`
  MODIFY `P_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `REPORT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `sample`
--
ALTER TABLE `sample`
  MODIFY `SAMPLE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `TEST_ID` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointements`
--
ALTER TABLE `appointements`
  ADD CONSTRAINT `appointment_patient` FOREIGN KEY (`P_ID`) REFERENCES `paitents` (`P_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_appointment_assistant` FOREIGN KEY (`ASSIGNED_TO`) REFERENCES `lab_staff` (`S_ID`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `bill`
--
ALTER TABLE `bill`
  ADD CONSTRAINT `fk_bill_appointment` FOREIGN KEY (`APT_ID`) REFERENCES `appointements` (`APT_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bill_patient` FOREIGN KEY (`P_ID`) REFERENCES `paitents` (`P_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `report`
--
ALTER TABLE `report`
  ADD CONSTRAINT `fk_report_appointment` FOREIGN KEY (`APT_ID`) REFERENCES `appointements` (`APT_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_report_patient` FOREIGN KEY (`P_ID`) REFERENCES `paitents` (`P_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_report_sample` FOREIGN KEY (`SAMPLE_ID`) REFERENCES `sample` (`SAMPLE_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sample`
--
ALTER TABLE `sample`
  ADD CONSTRAINT `sample_appointment` FOREIGN KEY (`APT_ID`) REFERENCES `appointements` (`APT_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `sample_patient` FOREIGN KEY (`P_ID`) REFERENCES `paitents` (`P_ID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
