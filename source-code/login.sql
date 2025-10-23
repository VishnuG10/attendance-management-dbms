-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 06, 2022 at 07:42 PM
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
-- Database: `login`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adminid` varchar(10) NOT NULL,
  `adminname` varchar(20) NOT NULL,
  `adminpw` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminid`, `adminname`, `adminpw`) VALUES
('admin01', 'admin', 'admin01'),
('admin02', 'admin02', 'admin02');

-- --------------------------------------------------------

--
-- Table structure for table `attendence`
--

CREATE TABLE `attendence` (
  `usn` varchar(10) NOT NULL,
  `datetime` datetime NOT NULL,
  `subcode` varchar(10) NOT NULL,
  `status` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `attendence`
--

INSERT INTO `attendence` (`usn`, `datetime`, `subcode`, `status`) VALUES
('1GA19IS041', '2022-01-29 11:40:00', '1', 'p'),
('1GA19IS041', '2022-01-29 11:40:04', '1', 'p'),
('1GA19IS041', '2022-01-29 11:40:11', '1', 'a'),
('1GA19IS041', '2022-01-29 11:40:12', '1', 'p'),
('1GA19IS044', '2022-01-29 11:40:00', '1', 'p'),
('1GA19IS044', '2022-01-29 11:40:04', '1', 'a'),
('1GA19IS044', '2022-01-29 11:40:11', '1', 'a'),
('1GA19IS044', '2022-01-29 11:40:12', '1', 'a'),
('1GA19IS056', '2022-01-29 11:40:00', '1', 'p'),
('1GA19IS056', '2022-01-29 11:40:04', '1', 'p'),
('1GA19IS056', '2022-01-29 11:40:11', '1', 'p'),
('1GA19IS056', '2022-01-29 11:40:12', '1', 'p'),
('1GA19IS063', '2022-01-29 11:40:00', '1', 'p'),
('1GA19IS063', '2022-01-29 11:40:04', '1', 'p'),
('1GA19IS063', '2022-01-29 11:40:11', '1', 'p'),
('1GA19IS063', '2022-01-29 11:40:12', '1', 'p');

-- --------------------------------------------------------

--
-- Table structure for table `attendence_perc`
--

CREATE TABLE `attendence_perc` (
  `usn` varchar(10) NOT NULL,
  `subcode` varchar(10) NOT NULL,
  `percentage` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `attendence_perc`
--

INSERT INTO `attendence_perc` (`usn`, `subcode`, `percentage`) VALUES
('1GA19IS041', '1', 75),
('1GA19IS044', '1', 25),
('1GA19IS056', '1', 100),
('1GA19IS063', '1', 100);

--
-- Triggers `attendence_perc`
--
DELIMITER $$
CREATE TRIGGER `low_att_insert` BEFORE INSERT ON `attendence_perc` FOR EACH ROW insert into low_attendence(usn,subcode) SELECT new.usn,new.subcode where NEW.percentage<75.00 and not EXISTS(select * from low_attendence where usn=new.usn and subcode=new.subcode)
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `remov_low` AFTER UPDATE ON `attendence_perc` FOR EACH ROW delete from low_attendence where usn=new.usn and new.percentage>75
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `iamarks`
--

CREATE TABLE `iamarks` (
  `usn` varchar(10) NOT NULL,
  `subcode` varchar(10) NOT NULL,
  `ia1` int(30) NOT NULL,
  `ia2` int(30) NOT NULL,
  `ia3` int(30) NOT NULL,
  `avg` int(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `iamarks`
--

INSERT INTO `iamarks` (`usn`, `subcode`, `ia1`, `ia2`, `ia3`, `avg`) VALUES
('1GA19IS041', '1', 12, 26, 30, 23),
('1GA19IS044', '1', 25, 13, 28, 22),
('1GA19IS056', '1', 30, 27, 0, 19),
('1GA19IS063', '1', 0, 5, 0, 2);

--
-- Triggers `iamarks`
--
DELIMITER $$
CREATE TRIGGER `low_ia_marks` AFTER INSERT ON `iamarks` FOR EACH ROW insert into low_ia(usn,subcode) SELECT new.usn,new.subcode where NEW.avg<10.0 and not EXISTS(select * from low_ia where usn=new.usn and subcode=new.subcode)
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `remov_low_ia` AFTER UPDATE ON `iamarks` FOR EACH ROW delete from low_ia where usn=new.usn and new.avg>=10
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `low_attendence`
--

CREATE TABLE `low_attendence` (
  `usn` varchar(10) NOT NULL,
  `subcode` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `low_attendence`
--

INSERT INTO `low_attendence` (`usn`, `subcode`) VALUES
('1GA19IS041', '1'),
('1GA19IS044', '1');

--
-- Triggers `low_attendence`
--
DELIMITER $$
CREATE TRIGGER `remove_low` AFTER UPDATE ON `low_attendence` FOR EACH ROW delete from low_attendence where new.percentage>=75
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `low_ia`
--

CREATE TABLE `low_ia` (
  `usn` varchar(10) NOT NULL,
  `subcode` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `low_ia`
--

INSERT INTO `low_ia` (`usn`, `subcode`) VALUES
('1GA19IS063', '1');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `usn` varchar(10) NOT NULL,
  `sname` varchar(20) NOT NULL,
  `saddress` varchar(30) NOT NULL,
  `sphno` bigint(10) NOT NULL,
  `spw` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`usn`, `sname`, `saddress`, `sphno`, `spw`) VALUES
('1GA19IS041', 'Namith C', 'Vijaynagar', 1234567893, '041'),
('1GA19IS044', 'Rakshak G D', 'Saturday Market', 1234567892, '044'),
('1GA19IS056', 'Thanush S V', 'Girinagar', 1234567894, '056'),
('1GA19IS063', 'Vishnu G', 'Udupi', 1234567891, '063');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `tid` varchar(10) NOT NULL,
  `tname` varchar(20) NOT NULL,
  `subcode` varchar(10) NOT NULL,
  `tphno` bigint(10) NOT NULL,
  `tpw` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`tid`, `tname`, `subcode`, `tphno`, `tpw`) VALUES
('1', '1', '1', 1, '1'),
('abc1234', 'asd', 'abc1234', 0, '1234'),
('abc12345', '', 'abc12345', 0, '12345');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminid`);

--
-- Indexes for table `attendence`
--
ALTER TABLE `attendence`
  ADD PRIMARY KEY (`usn`,`datetime`,`subcode`),
  ADD KEY `subcode` (`subcode`);

--
-- Indexes for table `attendence_perc`
--
ALTER TABLE `attendence_perc`
  ADD PRIMARY KEY (`usn`,`subcode`),
  ADD KEY `attendence_perc_ibfk_1` (`subcode`);

--
-- Indexes for table `iamarks`
--
ALTER TABLE `iamarks`
  ADD PRIMARY KEY (`usn`,`subcode`),
  ADD KEY `subcode` (`subcode`);

--
-- Indexes for table `low_attendence`
--
ALTER TABLE `low_attendence`
  ADD PRIMARY KEY (`usn`,`subcode`),
  ADD KEY `low_attendence_ibfk_2` (`subcode`);

--
-- Indexes for table `low_ia`
--
ALTER TABLE `low_ia`
  ADD PRIMARY KEY (`usn`,`subcode`),
  ADD KEY `subcode` (`subcode`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`usn`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`subcode`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendence`
--
ALTER TABLE `attendence`
  ADD CONSTRAINT `attendence_ibfk_2` FOREIGN KEY (`usn`) REFERENCES `students` (`usn`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendence_ibfk_3` FOREIGN KEY (`subcode`) REFERENCES `teachers` (`subcode`) ON DELETE CASCADE;

--
-- Constraints for table `attendence_perc`
--
ALTER TABLE `attendence_perc`
  ADD CONSTRAINT `attendence_perc_ibfk_1` FOREIGN KEY (`subcode`) REFERENCES `teachers` (`subcode`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendence_perc_ibfk_2` FOREIGN KEY (`usn`) REFERENCES `students` (`usn`) ON DELETE CASCADE;

--
-- Constraints for table `iamarks`
--
ALTER TABLE `iamarks`
  ADD CONSTRAINT `iamarks_ibfk_1` FOREIGN KEY (`usn`) REFERENCES `students` (`usn`) ON DELETE CASCADE,
  ADD CONSTRAINT `iamarks_ibfk_2` FOREIGN KEY (`subcode`) REFERENCES `teachers` (`subcode`) ON DELETE CASCADE;

--
-- Constraints for table `low_attendence`
--
ALTER TABLE `low_attendence`
  ADD CONSTRAINT `low_attendence_ibfk_1` FOREIGN KEY (`usn`) REFERENCES `students` (`usn`) ON DELETE CASCADE,
  ADD CONSTRAINT `low_attendence_ibfk_2` FOREIGN KEY (`subcode`) REFERENCES `teachers` (`subcode`) ON DELETE CASCADE;

--
-- Constraints for table `low_ia`
--
ALTER TABLE `low_ia`
  ADD CONSTRAINT `low_ia_ibfk_1` FOREIGN KEY (`usn`) REFERENCES `students` (`usn`) ON DELETE CASCADE,
  ADD CONSTRAINT `low_ia_ibfk_2` FOREIGN KEY (`subcode`) REFERENCES `teachers` (`subcode`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
