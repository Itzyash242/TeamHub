-- Database: `testdata`
CREATE DATABASE IF NOT EXISTS `testdata` DEFAULT CHARACTER SET utf8mb4;
USE `testdata`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- Table structure for table `employee`
CREATE TABLE `employee` (
  `emp_id` int(4) NOT NULL,
  `emp_name` varchar(30) NOT NULL,
  `area` varchar(60) NOT NULL,
  `city` varchar(40) NOT NULL,
  `email` varchar(40) NOT NULL,
  `contactno` bigint(10) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `employee` (`emp_id`, `emp_name`, `area`, `city`, `email`, `contactno`, `password`) VALUES
(1, 'sunil', 'karelibaug', 'vadodara', 'sunil@gmail.com', 8899778877, '1111'),
(2, 'amit', 'raopura', 'vadodara', 'amit@gmail.com', 8899889988, '1111'),
(3, 'karan', 'vip rd', 'vadodara', 'karan@gmail.com', 8877887788, '1111'),
(4, 'shiv', 'amitnagar', 'vadodara', 'shiv@gmail.com', 9999888888, '1111'),
(5, 'yogesh', 'karelibaug', 'vadodara', 'yougesh@gmail.com', 8877887788, '3333'),
(6, 'vinit', 'raopura', 'vadodara', 'vinit@gmail.com', 9988998899, '4444'),
(7, 'paresh', 'karelibaug', 'vadodara', 'paresh@gmail.com', 4444333322, '1111'),
(8, 'satyam', 'amitnagar', 'vadodara', 'satyam@gmail.com', 9988998899, '1111');

-- Table structure for table `login1`
-- password varchar(255): password_hash() output is 60+ characters long
CREATE TABLE `login1` (
  `User_Id` int(4) NOT NULL,
  `username` varchar(40) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- These 2 users have plain-text passwords; they will be hashed automatically on their first login
INSERT INTO `login1` (`User_Id`, `username`, `email`, `password`, `status`) VALUES
(2, 'parin', 'parin@gmail.com', '33445555', 'Enable'),
(3, 'jay', 'jay@gmail.com', '123456', 'Enable');

ALTER TABLE `employee` ADD PRIMARY KEY (`emp_id`);
ALTER TABLE `login1`   ADD PRIMARY KEY (`User_Id`), ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `employee` MODIFY `emp_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
ALTER TABLE `login1`   MODIFY `User_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

-- If the database already exists, run only these 2 lines:
-- ALTER TABLE login1 MODIFY password varchar(255) NOT NULL;
-- ALTER TABLE login1 ADD UNIQUE KEY email (email);
