-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.37 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.12.0.7122
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping data for table wisdom.grade: ~6 rows (approximately)
INSERT INTO `grade` (`id`, `grade`) VALUES
	(1, 'grade 06'),
	(2, 'grade 07'),
	(3, 'grade 08'),
	(4, 'grade 09'),
	(5, 'grade 10'),
	(6, 'grade 11');

-- Dumping data for table wisdom.status: ~2 rows (approximately)
INSERT INTO `status` (`id`, `status_type`) VALUES
	(1, 'Active'),
	(2, 'Deactive'),
	(3, 'Pending');

-- Dumping data for table wisdom.subject: ~8 rows (approximately)
INSERT INTO `subject` (`id`, `subject`) VALUES
	(1, 'maths'),
	(2, 'ict'),
	(3, 'history'),
	(4, 'science'),
	(5, 'japanese'),
	(6, 'tamil'),
	(7, 'english'),
	(8, 'sinhala');

-- Dumping data for table wisdom.user: ~1 rows (approximately)
INSERT INTO `user` (`id`, `first_name`, `last_name`, `dob`, `address`, `phone`, `gender`, `email`, `reg_date`, `status_id`, `grade_id`) VALUES
	(1, 'kamal', 'perera', '2012-10-19', 'kjkjk\\', ',mkjk', 'Male', 'sdfsd', '2025-10-19', 3, 4);

-- Dumping data for table wisdom.user_has_subject: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
