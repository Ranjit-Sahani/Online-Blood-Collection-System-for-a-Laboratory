-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 12, 2026 at 01:19 PM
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
  `APT_ID` int(2) NOT NULL,
  `P_ID` int(2) NOT NULL,
  `APT_DATE` date NOT NULL,
  `APT_TIME` time NOT NULL,
  `P_ADDRESS` text NOT NULL,
  `GENDER` varchar(6) NOT NULL,
  `AGE` int(2) NOT NULL,
  `PHONE_NO` int(10) NOT NULL,
  `TEST` varchar(10) NOT NULL,
  `APT_STATUS` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointements`
--

INSERT INTO `appointements` (`APT_ID`, `P_ID`, `APT_DATE`, `APT_TIME`, `P_ADDRESS`, `GENDER`, `AGE`, `PHONE_NO`, `TEST`, `APT_STATUS`) VALUES
(1, 1, '2026-08-05', '09:00:00', 'Valsad, Gujarat', 'Male', 24, 2147483647, 'Complete B', 'Pending'),
(2, 2, '2026-08-05', '10:30:00', 'Atul, Gujarat', 'Female', 21, 2147483647, 'Blood Suga', 'Approved'),
(3, 3, '2026-08-06', '11:15:00', 'Pardi, Gujarat', 'Male', 28, 2147483647, 'Blood Grou', 'Pending'),
(4, 4, '2026-08-06', '01:00:00', 'Vapi, Gujarat', 'Female', 25, 2147483647, 'Lipid Prof', 'Completed'),
(5, 5, '2026-08-07', '09:45:00', 'Dharampur, Gujarat', 'Male', 32, 2147483647, 'Hemoglobin', 'Approved'),
(6, 1, '2026-08-07', '11:00:00', 'Valsad, Gujarat', 'Male', 24, 2147483647, 'CBC', 'Completed'),
(7, 2, '2026-08-08', '10:00:00', 'Atul, Gujarat', 'Female', 21, 2147483647, 'Platelet C', 'Pending'),
(8, 3, '2026-08-08', '02:30:00', 'Pardi, Gujarat', 'Male', 28, 2147483647, 'ESR Test', 'Approved'),
(9, 4, '2026-08-09', '12:00:00', 'Vapi, Gujarat', 'Female', 25, 2147483647, 'WBC Count', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `lab staff`
--

CREATE TABLE `lab staff` (
  `S_ID` int(2) NOT NULL,
  `S_EMAIL` varchar(25) DEFAULT NULL,
  `S_DESIGNATION` varchar(15) DEFAULT NULL,
  `PASSWORD` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lab staff`
--

INSERT INTO `lab staff` (`S_ID`, `S_EMAIL`, `S_DESIGNATION`, `PASSWORD`) VALUES
(1, 'Raj01@gmail.com', 'Admin', 'Admin123'),
(2, 'Smit27@gmail.com', 'Lab Assistant', 'Smit01'),
(3, 'aarav.patel@gmail.com', 'Lab Assistant', 'Aarav123'),
(4, 'diya.shah@gmail.com', 'Lab Assistant', 'Diya123'),
(5, 'rohan.mehta@gmail.com', 'Lab Assistant', 'Rohan123'),
(6, 'ananya.desai@gmail.com', 'Lab Assistant', 'Ananya123'),
(7, 'vivek.patel@gmail.com', 'Lab Assistant', 'Vivek123'),
(8, 'pooja.verma@gmail.com', 'Lab Assistant', 'Pooja123'),
(9, 'harsh.trivedi@gmail.com', 'Lab Assistant', 'Harsh123'),
(10, 'meera.joshi@gmail.com', 'Lab Assistant', 'Meera123'),
(11, 'yash.soni@gmail.com', 'Lab Assistant', 'Yash123'),
(12, 'krishna.patel@gmail.com', 'Lab Assistant', 'Krishna123');

-- --------------------------------------------------------

--
-- Table structure for table `paitents`
--

CREATE TABLE `paitents` (
  `P_ID` int(2) NOT NULL,
  `P_NAME` varchar(25) DEFAULT NULL,
  `GENDER` varchar(6) DEFAULT NULL,
  `AGE` int(2) DEFAULT NULL,
  `BLOOD GROUP` varchar(5) DEFAULT NULL,
  `PHONE_NO` varchar(10) DEFAULT NULL,
  `E_MAIL` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paitents`
--

INSERT INTO `paitents` (`P_ID`, `P_NAME`, `GENDER`, `AGE`, `BLOOD GROUP`, `PHONE_NO`, `E_MAIL`) VALUES
(1, 'Rahul Patel', 'Male', 25, 'B+', '9876543201', 'rahul.patel@gmail.com'),
(2, 'Priya Shah', 'Female', 22, 'O+', '9876543202', 'priya.shah@gmail.com'),
(3, 'Amit Kumar', 'Male', 30, 'AB+', '9876543203', 'amit.kumar@gmail.com'),
(4, 'Neha Verma', 'Female', 27, 'A-', '9876543204', 'neha.verma@gmail.com'),
(5, 'Rohan Mehta', 'Male', 35, 'O-', '9876543205', 'rohan.mehta@gmail.com'),
(6, 'Anjali Desai', 'Female', 24, 'A+', '9876543206', 'anjali.desai@gmail.com'),
(7, 'Vikram Singh', 'Male', 31, 'B-', '9876543207', 'vikram.singh@gmail.com'),
(8, 'Sneha Joshi', 'Female', 28, 'O-', '9876543208', 'sneha.joshi@gmail.com'),
(9, 'Karan Mehta', 'Male', 26, 'AB-', '9876543209', 'karan.mehta@gmail.com'),
(10, 'Pooja Sharma', 'Female', 29, 'A-', '9876543210', 'pooja.sharma@gmail.com'),
(11, 'Arjun Patel', 'Male', 23, 'A+', '9876543211', 'arjun.patel@gmail.com'),
(12, 'Kavya Shah', 'Female', 26, 'B+', '9876543212', 'kavya.shah@gmail.com'),
(13, 'Raj Malhotra', 'Male', 31, 'O+', '9876543213', 'raj.malhotra@gmail.com'),
(14, 'Meera Joshi', 'Female', 24, 'AB+', '9876543214', 'meera.joshi@gmail.com'),
(15, 'Suresh Patel', 'Male', 38, 'B-', '9876543215', 'suresh.patel@gmail.com'),
(16, 'Riya Mehta', 'Female', 22, 'O-', '9876543216', 'riya.mehta@gmail.com'),
(17, 'Nikhil Sharma', 'Male', 27, 'A-', '9876543217', 'nikhil.sharma@gmail.com'),
(18, 'Komal Desai', 'Female', 30, 'AB-', '9876543218', 'komal.desai@gmail.com'),
(19, 'Yash Patel', 'Male', 21, 'B+', '9876543219', 'yash.patel@gmail.com'),
(20, 'Isha Verma', 'Female', 29, 'A+', '9876543220', 'isha.verma@gmail.com'),
(21, 'Deepak Singh', 'Male', 35, 'O+', '9876543221', 'deepak.singh@gmail.com'),
(22, 'Pooja Patel', 'Female', 25, 'B-', '9876543222', 'pooja.patel@gmail.com'),
(23, 'Manish Kumar', 'Male', 28, 'AB+', '9876543223', 'manish.kumar@gmail.com'),
(24, 'Nisha Shah', 'Female', 32, 'O-', '9876543224', 'nisha.shah@gmail.com'),
(25, 'Rohan Patel', 'Male', 24, 'A+', '9876543225', 'rohan.patel@gmail.com'),
(26, 'Anita Mehta', 'Female', 27, 'B+', '9876543226', 'anita.mehta@gmail.com'),
(27, 'Harsh Trivedi', 'Male', 34, 'A-', '9876543227', 'harsh.trivedi@gmail.com'),
(28, 'Snehal Patel', 'Female', 23, 'AB-', '9876543228', 'snehal.patel@gmail.com'),
(29, 'Vivek Shah', 'Male', 29, 'O+', '9876543229', 'vivek.shah@gmail.com'),
(30, 'Bhavna Desai', 'Female', 33, 'A+', '9876543230', 'bhavna.desai@gmail.com'),
(31, 'Rahul Joshi', 'Male', 26, 'B+', '9876543231', 'rahul.joshi@gmail.com'),
(32, 'Neha Patel', 'Female', 31, 'O-', '9876543232', 'neha.patel@gmail.com'),
(33, 'Ketan Shah', 'Male', 37, 'AB+', '9876543233', 'ketan.shah@gmail.com'),
(34, 'Mansi Mehta', 'Female', 22, 'A-', '9876543234', 'mansi.mehta@gmail.com'),
(35, 'Chirag Patel', 'Male', 30, 'B-', '9876543235', 'chirag.patel@gmail.com'),
(36, 'Payal Sharma', 'Female', 25, 'O+', '9876543236', 'payal.sharma@gmail.com'),
(37, 'Ajay Kumar', 'Male', 36, 'A+', '9876543237', 'ajay.kumar@gmail.com'),
(38, 'Hetal Shah', 'Female', 28, 'AB-', '9876543238', 'hetal.shah@gmail.com'),
(39, 'Dhruv Patel', 'Male', 24, 'O+', '9876543239', 'dhruv.patel@gmail.com'),
(40, 'Krupa Desai', 'Female', 29, 'B+', '9876543240', 'krupa.desai@gmail.com'),
(41, 'Parth Mehta', 'Male', 32, 'A+', '9876543241', 'parth.mehta@gmail.com'),
(42, 'Jinal Shah', 'Female', 27, 'O-', '9876543242', 'jinal.shah@gmail.com'),
(43, 'Sagar Patel', 'Male', 39, 'AB+', '9876543243', 'sagar.patel@gmail.com'),
(44, 'Mitali Joshi', 'Female', 23, 'B-', '9876543244', 'mitali.joshi@gmail.com'),
(45, 'Ankit Sharma', 'Male', 28, 'A-', '9876543245', 'ankit.sharma@gmail.com'),
(46, 'Rupal Patel', 'Female', 34, 'O+', '9876543246', 'rupal.patel@gmail.com'),
(47, 'Mohit Verma', 'Male', 26, 'AB-', '9876543247', 'mohit.verma@gmail.com'),
(48, 'Divya Mehta', 'Female', 30, 'A+', '9876543248', 'divya.mehta@gmail.com'),
(49, 'Tushar Patel', 'Male', 33, 'B+', '9876543249', 'tushar.patel@gmail.com'),
(50, 'Aarti Shah', 'Female', 24, 'O-', '9876543250', 'aarti.shah@gmail.com');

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
(1, 'Complete Blood Count (CBC)', 350.00, 'Measures red blood cells, white blood cells, platelets and hemoglobin levels.', '24 Hours', 'Available'),
(2, 'Blood Sugar Test', 150.00, 'Checks the glucose level in the blood to diagnose diabetes.', '6 Hours', 'Available'),
(3, 'Blood Group Test', 200.00, 'Determines the ABO blood group and Rh factor.', '2 Hours', 'Available'),
(4, 'Hemoglobin Test', 180.00, 'Measures the hemoglobin concentration in the blood.', '6 Hours', 'Available'),
(5, 'Lipid Profile', 600.00, 'Measures cholesterol and triglyceride levels to assess heart health.', '24 Hours', 'Available'),
(6, 'Platelet Count', 220.00, 'Counts the number of platelets present in the blood.', '12 Hours', 'Available'),
(7, 'White Blood Cell (WBC) Count', 250.00, 'Measures the number of white blood cells to detect infections.', '12 Hours', 'Available'),
(8, 'ESR Test', 180.00, 'Measures the erythrocyte sedimentation rate to detect inflammation.', '8 Hours', 'Available'),
(9, 'Blood Culture', 850.00, 'Detects bacteria or fungi present in the bloodstream.', '72 Hours', 'Available'),
(10, 'Vitamin D Test', 1200.00, 'Measures the level of Vitamin D in the blood.', '48 Hours', 'Available');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointements`
--
ALTER TABLE `appointements`
  ADD PRIMARY KEY (`APT_ID`);

--
-- Indexes for table `lab staff`
--
ALTER TABLE `lab staff`
  ADD PRIMARY KEY (`S_ID`),
  ADD UNIQUE KEY `S_EMAIL` (`S_EMAIL`);

--
-- Indexes for table `paitents`
--
ALTER TABLE `paitents`
  ADD PRIMARY KEY (`P_ID`);

--
-- Indexes for table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`TEST_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `TEST_ID` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
