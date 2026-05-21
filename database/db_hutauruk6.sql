/*
SQLyog Enterprise v10.42 
MySQL - 5.5.5-10.4.32-MariaDB : Database - db_digital_desa_taput
*********************************************************************
*/


/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
-- CREATE DATABASE /*!32312 IF NOT EXISTS*/`db_digital_desa_taput` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

-- USE `db_digital_desa_taput`;

/*Table structure for table `front_organization_structural_officials` */

DROP TABLE IF EXISTS `front_organization_structural_officials`;

CREATE TABLE `front_organization_structural_officials` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `positions` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `sequence` int(11) NOT NULL,
  `structural_type` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `structural_type` (`structural_type`),
  CONSTRAINT `front_organization_structural_officials_ibfk_1` FOREIGN KEY (`structural_type`) REFERENCES `ref_jenis_lembaga` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `front_organization_structural_officials` */

insert  into `front_organization_structural_officials`(`id`,`full_name`,`positions`,`image`,`sequence`,`structural_type`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (8,'PRISKO HUTAUURUK','KEPALA DESA','organization-structure-official/G40wop23UcRh6vwQpH1pW2NC9KMmDGrvXS7BmIs5.jpg',1,1,'2025-07-24 04:35:55','2025-07-24 04:35:55',1,1,1),(10,'HERI SURIATI SITUMEANG','KAUR KEUANGAN','organization-structure-official/I15ggVI2HhvGWcenMgRftdcLQJiMT0j3l5UNEEo6.jpg',3,1,'2025-07-24 04:36:59','2025-07-24 04:36:59',1,1,1),(11,'CINTA MARIATI SIAHAAN','KAUR UMUM & PERENCANAAn','organization-structure-official/G98inIj8fpnlVasItlILwVt0Wjh8lFEaL01LoMvd.jpg',4,1,'2025-07-24 04:37:21','2025-07-24 04:37:21',1,1,1),(12,'MEI FRANSISKA NAINGGOLAN','KASI KESEJAHTERAAN & PELAYANAN','organization-structure-official/QIiL5cPGeagkGDnNfzKZsGhVpC8RAqwIpJ9lsJer.jpg',5,1,'2025-07-24 04:37:43','2025-07-24 04:37:43',1,1,1),(13,'SIHOL PARNINGOTAN NABABAN','KASI PEMERINTAHAN','organization-structure-official/CSaqOBlwzTWmYDtIgyqpLmHQZiz9Dtm0681oUWcU.jpg',6,1,'2025-07-24 05:28:54','2025-07-24 05:28:54',1,1,1),(14,'ELSA Y.S SIMAMORA','SEKRETARIS DESA','organization-structure-official/06dxNFOxofA1HyE4Hp7vTGSH9MiJTTDlK18tM8KR.jpg',2,1,'2025-07-24 05:30:01','2025-07-24 05:30:01',1,1,1);

/*Table structure for table `front_organization_structurals` */

DROP TABLE IF EXISTS `front_organization_structurals`;

CREATE TABLE `front_organization_structurals` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `structural_type` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `structural_type` (`structural_type`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `front_organization_structurals` */

insert  into `front_organization_structurals`(`id`,`title`,`description`,`image`,`structural_type`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (3,'STRUKTUR ORGANISASI PKK',NULL,'organization-structure/YmmniW6lqJ17JKDnS6FFXMHZRKBn7KBIgg4NePSp.jpg',2,'2025-07-24 00:55:17','2025-07-24 00:55:17',1,1,1),(4,'STRUKTUR ORGANISASI PEMERINTAHAN DESA HUTAURUK KECAMATAN SIPOHOLON',NULL,'organization-structure/btbQbFDlSDRNv7dkKlQAulnFsYHajlTqsqo1Qor3.jpg',1,'2025-07-24 03:12:30','2025-07-24 03:12:30',1,1,1);

/*Table structure for table `ref_jenis_lembaga` */

DROP TABLE IF EXISTS `ref_jenis_lembaga`;

CREATE TABLE `ref_jenis_lembaga` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `ref_jenis_lembaga` */

insert  into `ref_jenis_lembaga`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'PEMERINTAHAN DESA','2025-07-24 06:30:48','2025-07-24 06:30:50',1,1,1),(2,'PKK','2025-07-24 06:32:09','2025-07-24 06:32:15',1,1,1),(3,'BPD','2025-07-24 06:32:11','2025-07-24 06:32:17',1,1,1),(4,'LPM','2025-07-24 06:32:13','2025-07-24 06:32:19',1,1,1);

/*Table structure for table `ref_jenis_makanan_pokok` */

DROP TABLE IF EXISTS `ref_jenis_makanan_pokok`;

CREATE TABLE `ref_jenis_makanan_pokok` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `ref_jenis_makanan_pokok` */

insert  into `ref_jenis_makanan_pokok`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Jagung',NULL,NULL,NULL,NULL,1),(2,'Singkong',NULL,NULL,NULL,NULL,1),(3,'Ubi Jalar',NULL,NULL,NULL,NULL,1),(4,'Sagu',NULL,NULL,NULL,NULL,1),(5,'Gandum & Olahannya',NULL,NULL,NULL,NULL,1),(6,'Lainnya',NULL,NULL,NULL,NULL,1);

/*Table structure for table `tp_pkk_dasawisma_keluarga` */

DROP TABLE IF EXISTS `tp_pkk_dasawisma_keluarga`;

CREATE TABLE `tp_pkk_dasawisma_keluarga` (
  `no_kk` varchar(50) NOT NULL,
  `jumlah_kk` int(11) DEFAULT NULL,
  `jumlah_balita` int(11) NOT NULL,
  `jumlah_balita_laki_laki` int(11) DEFAULT NULL,
  `jumlah_balita_perempuan` int(11) DEFAULT NULL,
  `jumlah_pus` int(11) NOT NULL,
  `jumlah_wus` int(11) NOT NULL,
  `jumlah_buta` int(11) NOT NULL,
  `jumlah_ibu_hamil` int(11) NOT NULL,
  `jumlah_ibu_menyusui` int(11) NOT NULL,
  `jumlah_lansia` int(11) NOT NULL,
  `jumlah_gizi_kurang` int(11) DEFAULT NULL,
  `jumlah_gizi_buruk` int(11) DEFAULT NULL,
  `jumlah_stunting` int(11) DEFAULT NULL,
  `jumlah_disabilitas` int(11) DEFAULT NULL,
  `makanan_pokok` enum('Beras','Non Beras') NOT NULL,
  `id_jenis_makanan_pokok` int(11) DEFAULT NULL,
  `status_jamban` enum('Ya','Tidak') NOT NULL,
  `jumlah_jamban` int(11) DEFAULT NULL,
  `id_sumber_air` int(11) NOT NULL,
  `status_tempat_pembuangan_sampah` enum('Ýa','Tidak') NOT NULL,
  `status_saluran_pembuangan` enum('Ya','Tidak') NOT NULL,
  `status_sticker_p4k` enum('Ya','Tidak') NOT NULL,
  `kriteria_rumah` enum('Sehat','Kurang Sehat') NOT NULL,
  `status_aktifitas_up2k` enum('Ya','Tidak') NOT NULL,
  `id_jenis_usaha_up2k` int(11) DEFAULT NULL,
  `status_aktifitas_kukl` enum('Ya','Tidak') NOT NULL,
  `config_year` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`no_kk`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `tp_pkk_dasawisma_keluarga` */


/*Table structure for table `tp_pkk_keluarga` */

DROP TABLE IF EXISTS `tp_pkk_keluarga`;

CREATE TABLE `tp_pkk_keluarga` (
  `no_kk` varchar(25) NOT NULL,
  `id_kepala_keluarga` varchar(50) NOT NULL,
  `id_kelompok_dasawisma` bigint(20) NOT NULL,
  `config_year` int(11) NOT NULL,
  `alamat` text DEFAULT NULL,
  `rt` varchar(50) DEFAULT NULL,
  `rw` varchar(50) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `desa_id` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`no_kk`) USING BTREE,
  KEY `id_kepala_keluarga` (`id_kepala_keluarga`) USING BTREE,
  KEY `id_kelompok_dasawisma` (`id_kelompok_dasawisma`) USING BTREE,
  KEY `config_year` (`config_year`),
  CONSTRAINT `tp_pkk_keluarga_ibfk_1` FOREIGN KEY (`id_kepala_keluarga`) REFERENCES `tp_pkk_warga` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tp_pkk_keluarga_ibfk_3` FOREIGN KEY (`id_kelompok_dasawisma`) REFERENCES `tp_pkk_kelompok_dasawisma` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tp_pkk_keluarga_ibfk_4` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `tp_pkk_keluarga` */

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
