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

/*Table structure for table `apbd_categories` */

DROP TABLE IF EXISTS `apbd_categories`;

CREATE TABLE `apbd_categories` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `apbd_categories` */

insert  into `apbd_categories`(`id`,`name`,`created_by`,`updated_by`,`created_at`,`updated_at`,`active`) values (1,'',NULL,NULL,NULL,NULL,NULL);

/*Table structure for table `apbd_detail_categories` */

DROP TABLE IF EXISTS `apbd_detail_categories`;

CREATE TABLE `apbd_detail_categories` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category_id` bigint(20) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `apbd_detail_categories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `apbd_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `apbd_detail_categories` */

/*Table structure for table `apbd_transactions` */

DROP TABLE IF EXISTS `apbd_transactions`;

CREATE TABLE `apbd_transactions` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `config_year` int(20) NOT NULL,
  `detail_categori_id` bigint(20) NOT NULL,
  `description` varchar(255) NOT NULL,
  `cost_plan` double DEFAULT NULL,
  `cost_realization` double NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `config_year` (`config_year`),
  KEY `detail_categori_id` (`detail_categori_id`),
  CONSTRAINT `apbd_transactions_ibfk_1` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `apbd_transactions_ibfk_2` FOREIGN KEY (`detail_categori_id`) REFERENCES `apbd_detail_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `apbd_transactions` */

/*Table structure for table `demography_categories` */

DROP TABLE IF EXISTS `demography_categories`;

CREATE TABLE `demography_categories` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `demography_categories` */

/*Table structure for table `demography_detail_categories` */

DROP TABLE IF EXISTS `demography_detail_categories`;

CREATE TABLE `demography_detail_categories` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category_id` bigint(20) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `demography_detail_categories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `demography_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `demography_detail_categories` */

/*Table structure for table `demography_recapitulation` */

DROP TABLE IF EXISTS `demography_recapitulation`;

CREATE TABLE `demography_recapitulation` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `detail_category_id` bigint(20) NOT NULL,
  `value` double NOT NULL,
  `config_year` int(20) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `config_year` (`config_year`),
  KEY `detail_category_id` (`detail_category_id`),
  CONSTRAINT `demography_recapitulation_ibfk_1` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `demography_recapitulation_ibfk_2` FOREIGN KEY (`detail_category_id`) REFERENCES `demography_detail_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `demography_recapitulation` */

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
