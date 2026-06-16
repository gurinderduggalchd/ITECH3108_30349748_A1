-- phpMyAdmin SQL Dump
-- version 4.9.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2019 at 09:24 AM
-- Server version: 10.4.8-MariaDB
-- PHP Version: 7.3.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `itech3108_30349748_a1`
--

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `userid` varchar(50) NOT NULL DEFAULT '',
  `pencilid` varchar(50) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`userid`, `pencilid`) VALUES
('1001', 'p1'),
('1001', 'p2'),
('1001', 'p3'),
('1001', 'p5'),
('u0001', 'p2'),
('u0002', 'p1'),
('u0002', 'p5'),
('u0003', 'p1'),
('u0003', 'p5'),
('u0004', 'p5'),
('u0005', 'p1'),
('u0005', 'p3'),
('u0005', 'p5'),
('user1', 'p1'),
('user1', 'p2'),
('user1', 'p5'),
('user1001', 'p1'),
('user1001', 'p5'),
('user2', 'p1'),
('user2', 'p2'),
('user2', 'p3'),
('user3', 'p1'),
('user3', 'p2'),
('user3', 'p5'),
('user4', 'p2'),
('user4', 'p4'),
('user4', 'p5'),
('user5', 'p1'),
('user5', 'p3'),
('user5', 'p5');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `messageid` varchar(50) NOT NULL,
  `fromuserid` varchar(50) DEFAULT NULL,
  `touserid` varchar(50) DEFAULT NULL,
  `msgdttime` text DEFAULT NULL,
  `msgtxt` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`messageid`, `fromuserid`, `touserid`, `msgdttime`, `msgtxt`) VALUES
('m0001', 'u0002', 'u0003', '2019-12-22', 'hello tina\r\nI am a hb pencil lover'),
('m0002', 'u0003', 'u0002', '2019-12-23', 'hello tina'),
('m0003', 'u0004', 'u0002', '2019-12-19', 'hello thomas'),
('m0004', 'u0004', 'u0003', '2019-12-22', 'hi '),
('m0005', 'u0005', 'u0004', '2019-12-22', 'hello micky'),
('m0006', 'u0005', 'u0003', '2019-12-22', 'test message to tina');

-- --------------------------------------------------------

--
-- Table structure for table `messagelog`
--

CREATE TABLE `messagelog` (
  `frmusrid` varchar(50) DEFAULT NULL,
  `tousrid` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `messagelog`
--

INSERT INTO `messagelog` (`frmusrid`, `tousrid`) VALUES
('u0002', 'u0003'),
('u0003', 'u0002'),
('u0004', 'u0002'),
('u0004', 'u0003'),
('u0005', 'u0004'),
('u0005', 'u0003');

-- --------------------------------------------------------

--
-- Table structure for table `pencil`
--

CREATE TABLE `pencil` (
  `id` varchar(50) NOT NULL DEFAULT '',
  `title` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pencil`
--

INSERT INTO `pencil` (`id`, `title`) VALUES
('p1', 'HB pencil'),
('p2', 'B1 pencil'),
('p3', 'H1 pencil'),
('p4', 'H4 pencil'),
('p5', 'color pencil');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `ID` varchar(50) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Photo_url` varchar(100) NOT NULL,
  `profile` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`ID`, `Name`, `Email`, `Password`, `Photo_url`, `profile`) VALUES
('u0001', 'gsduggal', 'gsduggal@gmail.com', '$2y$10$ow3g.88.koQVeV4rtqCj1.mJH/FYGzFsxGkBEZTDV.VBOg3RX7XZ.', 'altafmasani.png', 'test profile'),
('u0002', 'Thomas Smith', 'thomassmith19@gmail.com', '$2y$10$RyJRd7RPBuPg7ZoV7.rT/.DsA0hNJEEfk6JgtTxmFj/uf8Omjy00m', '', 'i love hb pencil and color pencils'),
('u0003', 'tina ', 'tina@yahoo.com', '$2y$10$HYjjk4kAcuIPPtIX0KrsxeH7QCAtV2Du9aI6y0LlCQ2IjFa2RBnOa', '', 'i love color pencils'),
('u0004', 'micky', 'micky@gmail.com', '$2y$10$vIdzBLUJhIDDTDOvSdxCee1fBfI903DkoPbyurKt02GjJkq11TzGW', '', 'hello '),
('u0005', 'anna wills', 'annawills71@gmail.com', '$2y$10$G1YuviGxDSrQ4MUGTllS9./TfK.JnMUs2zn8utiL72dyNUk0gq/Me', '', 'test');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`userid`,`pencilid`),
  ADD KEY `pencilid` (`pencilid`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`messageid`),
  ADD KEY `frmidfk` (`fromuserid`),
  ADD KEY `toidfk` (`touserid`);

--
-- Indexes for table `pencil`
--
ALTER TABLE `pencil`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`ID`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `user` (`ID`),
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`userid`) REFERENCES `user` (`ID`),
  ADD CONSTRAINT `likes_ibfk_3` FOREIGN KEY (`pencilid`) REFERENCES `pencil` (`id`),
  ADD CONSTRAINT `penfk` FOREIGN KEY (`pencilid`) REFERENCES `pencil` (`id`),
  ADD CONSTRAINT `usrfk` FOREIGN KEY (`userid`) REFERENCES `user` (`ID`);

--
-- Constraints for table `message`
--
ALTER TABLE `message`
  ADD CONSTRAINT `frmidfk` FOREIGN KEY (`fromuserid`) REFERENCES `user` (`ID`),
  ADD CONSTRAINT `toidfk` FOREIGN KEY (`touserid`) REFERENCES `user` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
