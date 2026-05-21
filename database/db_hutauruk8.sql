/*
SQLyog Community v13.2.0 (64 bit)
MySQL - 10.4.32-MariaDB : Database - db_hutauruk
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


/*Table structure for table `ref_status_reproduksi` */

DROP TABLE IF EXISTS `ref_status_reproduksi`;

CREATE TABLE `ref_status_reproduksi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 10,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `ref_status_reproduksi` */

insert  into `ref_status_reproduksi`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values 
(1,'HAMIL',NULL,NULL,NULL,NULL,10),
(2,'MELAHIRKAN',NULL,NULL,NULL,NULL,10),
(3,'NIFAS',NULL,NULL,NULL,NULL,10);

/*Table structure for table `tp_pkk_catatan_kelahiran_kematian` */

DROP TABLE IF EXISTS `tp_pkk_catatan_kelahiran_kematian`;

CREATE TABLE `tp_pkk_catatan_kelahiran_kematian` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `bulan` int(11) NOT NULL,
  `tahun` int(11) NOT NULL,
  `id_kelompok_dasawisma` bigint(20) NOT NULL,
  `id_warga_ibu` bigint(20) DEFAULT NULL,
  `id_warga_suami` bigint(20) DEFAULT NULL,
  `status_catatan_kelahiran` enum('YA','TIDAK') NOT NULL,
  `id_status_reproduksi` int(11) DEFAULT NULL,
  `kelahiran_nama_bayi` varchar(255) DEFAULT NULL,
  `kelahiran_jenis_kelamin` enum('L','P') DEFAULT NULL,
  `kelahiran_tanggal` date DEFAULT NULL,
  `kelahiran_status_akte` enum('ADA','TIDAK') DEFAULT NULL,
  `status_catatan_kematian` enum('YA','TIDAK') NOT NULL,
  `kematian_status` enum('BAYI','BALITA','IBU') DEFAULT NULL,
  `kematian_nama` varchar(255) DEFAULT NULL,
  `kematian_jenis_kelamin` enum('L','P') DEFAULT NULL,
  `kematian_tanggal` date DEFAULT NULL,
  `kematian_sebab` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 10,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;


/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
