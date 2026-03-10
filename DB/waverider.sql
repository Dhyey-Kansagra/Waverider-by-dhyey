-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 07, 2025 at 09:12 PM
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
-- Database: `waverider`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `ID` int(10) NOT NULL,
  `AdminName` varchar(120) DEFAULT NULL,
  `UserName` varchar(120) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `Password` varchar(120) DEFAULT NULL,
  `AdminRegdate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`ID`, `AdminName`, `UserName`, `MobileNumber`, `Email`, `Password`, `AdminRegdate`) VALUES
(1, 'Dhyey Kansagra', 'dhyey', 7623079610, 'dk.patel.3007@gmail.com', 'b48053d7f826af82f7523b4cf90826f2', '2025-09-12 06:51:46');

-- --------------------------------------------------------

--
-- Table structure for table `tblbooking`
--

CREATE TABLE `tblbooking` (
  `ID` int(10) NOT NULL,
  `BookingID` int(10) DEFAULT NULL,
  `ServiceID` int(10) DEFAULT NULL,
  `Name` varchar(200) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `EventDate` varchar(200) DEFAULT NULL,
  `EventStartingtime` varchar(200) DEFAULT NULL,
  `EventEndingtime` varchar(200) DEFAULT NULL,
  `VenueAddress` mediumtext DEFAULT NULL,
  `EventType` varchar(200) DEFAULT NULL,
  `AdditionalInformation` mediumtext DEFAULT NULL,
  `BookingDate` timestamp NULL DEFAULT current_timestamp(),
  `Remark` varchar(200) DEFAULT NULL,
  `Status` varchar(200) DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblbooking`
--

INSERT INTO `tblbooking` (`ID`, `BookingID`, `ServiceID`, `Name`, `MobileNumber`, `Email`, `EventDate`, `EventStartingtime`, `EventEndingtime`, `VenueAddress`, `EventType`, `AdditionalInformation`, `BookingDate`, `Remark`, `Status`, `UpdationDate`) VALUES
(11, 130542108, 11, 'Kriha ', 9712454930, 'kpatel123@gmail.com', '2026-03-08', '9 a.m', '1 p.m', 'NCC RAJKOT', 'Birthday Party', 'MY BIRTHDAY PARTY SHOULD BE THE BEST', '2025-09-27 05:04:16', 'YES , i am bookking Approved', 'Approved', '2025-09-27 06:40:05'),
(12, 128079600, 21, 'Radha', 9265967022, 'radhapatel123@gmail.com', '2025-11-05', '1 a.m', '8 a.m', 'Law Garden Ahmedabad.', 'Sangeet', 'Make my event greatful and joyful', '2025-09-27 15:43:19', NULL, NULL, NULL),
(13, 164470433, 20, 'vihan', 9712659374, 'vihanbhimani13@gmail.com', '2025-12-25', '7 a.m', '3 p.m', 'Shree party lanws rajkot', 'Birthday Party', 'Birthday party guest is pm narendra modi', '2025-09-27 15:50:45', 'you order is booked', 'Approved', '2025-09-27 15:52:39'),
(14, 375778420, 23, 'Raj', 9712151507, 'rajbhatt90@gmail.com', '2025-10-30', '3 p.m', '6 p.m', 'Navlakhi Ground Vadodara', 'Concert', 'The concert is singing for student.', '2025-09-27 16:06:00', 'other event is booked', 'Cancelled', '2025-11-06 07:40:13'),
(15, 943914746, 21, 'Milanpatel', 9824054854, 'milan123@gmail.com', '2025-11-27', '10 a.m', '7 p.m', 'Speedwell Partyplot', 'Sangeet', 'plz book my booking', '2025-11-06 07:12:18', 'other event is booked', 'Cancelled', '2025-11-06 07:41:35'),
(16, 910191051, 23, 'Om Vaghela', 7096023724, 'om789@gmail.com', '2026-01-16', '2 a.m', '9 a.m', 'Vishwa Party Lawns & Banquet Hall, rajkot', 'Concert', 'BOOK MY ORDEER', '2025-11-06 07:15:44', NULL, NULL, NULL),
(17, 745865095, 20, 'Meet patel', 9824033780, 'm586@gmail.com', '2026-04-09', '6 a.m', '2 p.m', 'Shubh Aarambh Party Plot', 'Birthday Party', 'Extra event plz book', '2025-11-06 07:17:29', 'not coonform your booking', 'Cancelled', '2025-11-06 07:40:52'),
(18, 848838736, 19, 'TRUSHA BHIMANI', 7043132036, 'trushabhimani546@gmail.com', '2026-04-16', '9 a.m', '2 p.m', 'Royal Party Plot', 'Engagement', 'PERFECT PLANING DJ SYTUME', '2025-11-06 07:19:37', NULL, NULL, NULL),
(19, 650565735, 24, 'SAKSHI PATEL', 7048412359, 'sb.3007@gmail.com', '2026-07-30', '10 a.m', '12 p.m', 'Diamond Party Plot', 'Wedding', 'book my event', '2025-11-06 07:23:00', 'Conform your order', 'Approved', '2025-11-06 07:42:10'),
(20, 789206894, 20, 'ViVAN PATEL', 9714923116, 'vivo852@gmail.com', '2026-10-10', '1 p.m', '5 p.m', 'Karnavati Party Lawns', 'Birthday Party', 'MY Brithday party is the best party', '2025-11-06 07:26:13', 'conform your order', 'Approved', '2025-11-06 07:42:44'),
(21, 609999268, 21, 'KHUSHBU RAMANI', 9054682005, 'kramani258@gmail.com', '2026-02-12', '11 a.m', '6 p.m', 'Shaneshwar Party Plot', 'Pre Engagement', 'your service is best plz my event memrable', '2025-11-06 07:45:32', NULL, NULL, NULL),
(22, 422774605, 22, 'KHUSHI AGHERA', 9574896832, 'kaghera52@gmailcom', '2025-12-17', '10 a.m', '12 p.m', 'Carnival Party Lawns', 'Religious', 'plz come to 9 a.m.', '2025-11-06 07:53:36', NULL, NULL, NULL),
(23, 137054352, 19, 'Shrushti Bhatt', 9090910092, 'bhatt56@gmail.com', '2026-07-22', '8 a.m', '4 p.m', 'Rail-nagar Rajkot', 'Anniversary', 'Dj Wale Babu Mera Gana Baja Do !!!', '2025-11-07 12:14:27', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbleventtype`
--

CREATE TABLE `tbleventtype` (
  `ID` int(10) NOT NULL,
  `EventType` varchar(200) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbleventtype`
--

INSERT INTO `tbleventtype` (`ID`, `EventType`, `CreationDate`) VALUES
(19, 'Anniversary', '2025-09-27 12:00:11'),
(20, 'Birthday Party', '2025-09-27 12:07:39'),
(21, 'Charity', '2025-09-27 12:07:52'),
(22, 'Cocktail', '2025-09-27 12:08:04'),
(23, 'College', '2025-09-27 12:08:24'),
(24, 'Community', '2025-09-27 12:08:36'),
(25, 'Concert', '2025-09-27 12:08:51'),
(26, 'Engagement', '2025-09-27 12:09:02'),
(27, 'Get Together', '2025-09-27 12:09:21'),
(28, 'Government', '2025-09-27 12:09:33'),
(29, 'Night Club', '2025-09-27 12:09:48'),
(30, 'Post Wedding', '2025-09-27 12:10:11'),
(31, 'Pre Engagement', '2025-09-27 12:10:29'),
(32, 'Religious', '2025-09-27 12:10:40'),
(33, 'Sangeet', '2025-09-27 12:10:58'),
(34, 'Social', '2025-09-27 12:11:11'),
(35, 'Wedding', '2025-09-27 12:11:26');

-- --------------------------------------------------------

--
-- Table structure for table `tblpage`
--

CREATE TABLE `tblpage` (
  `ID` int(10) NOT NULL,
  `PageType` varchar(100) DEFAULT NULL,
  `PageTitle` mediumtext DEFAULT NULL,
  `PageDescription` mediumtext DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblpage`
--

INSERT INTO `tblpage` (`ID`, `PageType`, `PageTitle`, `PageDescription`, `Email`, `MobileNumber`, `UpdationDate`) VALUES
(1, 'aboutus', 'About Us', '<span style=\"color: rgb(254, 0, 197); font-family: Exo, sans-serif; font-size: 16px; font-weight: 700;\">POWERING THE BUSINESS OF FESTIVALS, EVENTS &amp; ENTERTAINMENT IN WORLD.</span><br><div><br><b style=\"color:#fff;\">&nbsp;&nbsp; Launched in 2014, WAVERIDER now into its Ten year, has established itself gradually as one of the leading shows for DJ Gear, Pro Audio, Lighting, Stage Gear, PA and LED Display. The Expo is held in Rajkot –INDIA.</b></div><div><b><br></b></div><div><b style=\"color:#fff;\">&nbsp;&nbsp; Under the impetus “INVEST INTO THE FUTURE”, WAVERIDER will enhance and grow the business for the Professionals in the Events & Entertainment industry in World, thus attracting to the platform the best quality products & technology offered by International Brands.\r\n</b></div>', NULL, NULL, '2025-09-23 09:03:57'),
(2, 'contactus', 'Contact Us', 'Harivandana Collage, Munjka, Rajkot, Gujrat, India - 360005.', 'dk.patel.3007@gmail.com', 7623079610, '2025-09-27 07:13:11');

-- --------------------------------------------------------

--
-- Table structure for table `tblservice`
--

CREATE TABLE `tblservice` (
  `ID` int(10) NOT NULL,
  `ServiceName` varchar(200) DEFAULT NULL,
  `SerDes` varchar(250) NOT NULL,
  `ServicePrice` varchar(200) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblservice`
--

INSERT INTO `tblservice` (`ID`, `ServiceName`, `SerDes`, `ServicePrice`, `CreationDate`) VALUES
(19, 'Wedding DJ', 'Wedding DJ to the your Marriage background Music provide and Enjoy your family to DJ .\r\n\r\n', '250000', '2025-09-27 11:35:07'),
(20, 'Party DJ', 'Enjoy Every people to fixed Party Song to Party DJ are all happy people.', '230000', '2025-09-27 11:47:12'),
(21, 'Garba', 'Festival to Enjoy to Garba rash to DJ sound to Hindu Religious Festival.', '220000', '2025-09-27 11:48:21'),
(22, 'Religious', 'Religious music to play to GOD your wish approved , GOD Prayer with Music.', '200000', '2025-09-27 11:50:02'),
(23, 'Concert', 'A Music to Concert to DB sound available to Play to Song a High Quality Music.', '180000', '2025-09-27 11:51:29'),
(24, 'Charity', 'DJ for your Charity Event to Create an Energetic Atmosphere while Supporting a Good cause.', '150000', '2025-09-27 11:52:52');

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--

CREATE TABLE `tbluser` (
  `ID` int(10) NOT NULL,
  `Name` varchar(200) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `Message` mediumtext DEFAULT NULL,
  `MsgDate` timestamp NULL DEFAULT current_timestamp(),
  `IsRead` int(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbluser`
--

INSERT INTO `tbluser` (`ID`, `Name`, `MobileNumber`, `Email`, `Message`, `MsgDate`, `IsRead`) VALUES
(12, 'Kriha ', 9712454930, 'kpatel123@gmail.com', 'your dj is greatful\r\n', '2025-09-27 05:12:57', 1),
(13, 'Radha', 9265967022, 'radhapatel123@gmail.com', 'My booking is conform?', '2025-09-27 15:53:47', 1),
(14, 'TRUSHA BHIMANI', 7043132036, 'trushabhimani546@gmail.com', 'MY ORDER IS CONFARM YA NOT CONFARM?', '2025-11-06 07:27:35', NULL),
(15, 'Om Vaghela', 7096023724, 'om789@gmail.com', 'MY Party is the best.', '2025-11-06 07:28:18', 1),
(16, 'DRASHTI PATEL', 9924871875, 'dpatel96@gmail.com', 'send u item price menu', '2025-11-06 07:38:28', 1),
(17, 'RUHANA', 9998667751, 'rback.7896@gmail.com', 'plz conform my event', '2025-11-06 07:50:40', NULL),
(18, 'Charmi  Vadodariya ', 6352411106, 'cvadodariya22@gmail.com', 'My  wedding in best perfomnce', '2025-11-07 16:39:57', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblbooking`
--
ALTER TABLE `tblbooking`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ServiceID` (`ServiceID`),
  ADD KEY `EventType` (`EventType`(191));

--
-- Indexes for table `tbleventtype`
--
ALTER TABLE `tbleventtype`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `EventType` (`EventType`(191));

--
-- Indexes for table `tblpage`
--
ALTER TABLE `tblpage`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblservice`
--
ALTER TABLE `tblservice`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ID` (`ID`);

--
-- Indexes for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblbooking`
--
ALTER TABLE `tblbooking`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tbleventtype`
--
ALTER TABLE `tbleventtype`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `tblpage`
--
ALTER TABLE `tblpage`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblservice`
--
ALTER TABLE `tblservice`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tbluser`
--
ALTER TABLE `tbluser`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
