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

/*Table structure for table `configs` */

DROP TABLE IF EXISTS `configs`;

CREATE TABLE `configs` (
  `year` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `configs` */

insert  into `configs`(`year`,`name`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (2025,'Tahun 2025','2025-06-18 10:46:12','2025-06-18 10:46:17',1,1,1);

/*Table structure for table `letter_archives` */

DROP TABLE IF EXISTS `letter_archives`;

CREATE TABLE `letter_archives` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL,
  `status` enum('PUBLIC','PRIVATE') NOT NULL,
  `date` date NOT NULL,
  `letter_type` enum('SURAT MASUK','SURAT KELUAR') NOT NULL,
  `config_year` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `config_year` (`config_year`),
  CONSTRAINT `letter_archives_ibfk_1` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `letter_archives` */

/*Table structure for table `ref_agama` */

DROP TABLE IF EXISTS `ref_agama`;

CREATE TABLE `ref_agama` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_agama` */

insert  into `ref_agama`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Islam',NULL,NULL,NULL,NULL,1),(2,'Kristen',NULL,NULL,NULL,NULL,1),(3,'Katholik',NULL,NULL,NULL,NULL,1),(4,'Hindu',NULL,NULL,NULL,NULL,1),(5,'Budha',NULL,NULL,NULL,NULL,1),(6,'Khonghuchu',NULL,NULL,NULL,NULL,1),(7,'Kepercayaan Lain',NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_dusun` */

DROP TABLE IF EXISTS `ref_dusun`;

CREATE TABLE `ref_dusun` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_dusun` */

insert  into `ref_dusun`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'DUSUN I',NULL,NULL,NULL,NULL,1),(2,'DUSUN II',NULL,NULL,NULL,NULL,1),(3,'DUSUN III',NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_jabatan_pkk` */

DROP TABLE IF EXISTS `ref_jabatan_pkk`;

CREATE TABLE `ref_jabatan_pkk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_jabatan_pkk` */

insert  into `ref_jabatan_pkk`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Ketua',NULL,NULL,NULL,NULL,1),(2,'Wakil Ketua',NULL,NULL,NULL,NULL,1),(3,'Sekretaris',NULL,NULL,NULL,NULL,1),(4,'Wakil Sekretaris',NULL,NULL,NULL,NULL,1),(5,'Bendahara',NULL,NULL,NULL,NULL,1),(6,'Wakil Bendahara',NULL,NULL,NULL,NULL,1),(7,'Ketua Pokja I',NULL,NULL,NULL,NULL,1),(8,'Anggota Pokja I',NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_jenis_akseptor_kb` */

DROP TABLE IF EXISTS `ref_jenis_akseptor_kb`;

CREATE TABLE `ref_jenis_akseptor_kb` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_jenis_akseptor_kb` */

insert  into `ref_jenis_akseptor_kb`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Pil',NULL,NULL,NULL,NULL,1),(2,'Spiral',NULL,NULL,NULL,NULL,1),(3,'Suntik',NULL,NULL,NULL,NULL,1),(4,'Susuk',NULL,NULL,NULL,NULL,1),(5,'Kondom',NULL,NULL,NULL,NULL,1),(6,'Vasektomi',NULL,NULL,NULL,NULL,1),(7,'Tubektomi',NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_jenis_kelompok_belajar` */

DROP TABLE IF EXISTS `ref_jenis_kelompok_belajar`;

CREATE TABLE `ref_jenis_kelompok_belajar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_jenis_kelompok_belajar` */

insert  into `ref_jenis_kelompok_belajar`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Paket A',NULL,NULL,NULL,NULL,1),(2,'Paket B',NULL,NULL,NULL,NULL,1),(3,'Paket C',NULL,NULL,NULL,NULL,1),(4,'KF',NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_jenis_koperasi` */

DROP TABLE IF EXISTS `ref_jenis_koperasi`;

CREATE TABLE `ref_jenis_koperasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_jenis_koperasi` */

insert  into `ref_jenis_koperasi`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Koperasi Simpan Pinjam (KSP)',NULL,NULL,NULL,NULL,1),(2,'Koperasi Serba Usaha (KSU)',NULL,NULL,NULL,NULL,1),(3,'Koperasi Unit Desa (KUD)',NULL,NULL,NULL,NULL,1);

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_jenis_makanan_pokok` */

insert  into `ref_jenis_makanan_pokok`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Beras Setra Ramos',NULL,NULL,NULL,NULL,1),(2,'BerasvR64',NULL,NULL,NULL,NULL,1),(3,'Beras Merah',NULL,NULL,NULL,NULL,1),(4,'Beras Hitam',NULL,NULL,NULL,NULL,1),(5,'Beras Coklat',NULL,NULL,NULL,NULL,1),(6,'Beras Pulen',NULL,NULL,NULL,NULL,1),(7,'Ketan Putih',NULL,NULL,NULL,NULL,1),(8,'Ketan Hitam',NULL,NULL,NULL,NULL,1),(9,'Beras Organik',NULL,NULL,NULL,NULL,1),(10,'Beras Jasmine',NULL,NULL,NULL,NULL,1),(11,'Beras Jepang',NULL,NULL,NULL,NULL,1),(12,'Beras Analog',NULL,NULL,NULL,NULL,1),(13,'Pandan Wangi',NULL,NULL,NULL,NULL,1),(14,'Beras Rojolele',NULL,NULL,NULL,NULL,1),(15,'Beras Cianjur',NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_jenis_usaha_up2k` */

DROP TABLE IF EXISTS `ref_jenis_usaha_up2k`;

CREATE TABLE `ref_jenis_usaha_up2k` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_jenis_usaha_up2k` */

insert  into `ref_jenis_usaha_up2k`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Produksi makanan ringan',NULL,NULL,NULL,NULL,1),(2,'Pembuatan kue tradisional',NULL,NULL,NULL,NULL,1),(3,'Jajanan pasar',NULL,NULL,NULL,NULL,1),(4,'Minuman herbal',NULL,NULL,NULL,NULL,1),(5,'Sambal kemasan / bumbu dapur',NULL,NULL,NULL,NULL,1),(6,'Menjahit dan masker kain',NULL,NULL,NULL,NULL,1),(7,'Rajut / sulam',NULL,NULL,NULL,NULL,1),(8,'Anyaman bambu / plastik',NULL,NULL,NULL,NULL,1),(9,'Souvenir desa',NULL,NULL,NULL,NULL,1),(10,'Warung PKK',NULL,NULL,NULL,NULL,1),(11,'Toko alat tulis dan jajanan anak',NULL,NULL,NULL,NULL,1),(12,'Kios sayur keliling',NULL,NULL,NULL,NULL,1),(13,'Jasa rias dan salon rumahan',NULL,NULL,NULL,NULL,1),(14,'Laundry / setrika rumahan',NULL,NULL,NULL,NULL,1),(15,'Jasa antar-jemput anak sekolah',NULL,NULL,NULL,NULL,1),(16,'Penitipan anak',NULL,NULL,NULL,NULL,1),(17,'Budidaya sayuran organik',NULL,NULL,NULL,NULL,1),(18,'Ternak ayam / bebek / lele',NULL,NULL,NULL,NULL,1),(19,'Tanaman obat keluarga (TOGA)',NULL,NULL,NULL,NULL,1),(20,'Hidroponik sederhana',NULL,NULL,NULL,NULL,1),(21,'Pelatihan digital marketing',NULL,NULL,NULL,NULL,1),(22,'Penjualan online produk lokal',NULL,NULL,NULL,NULL,1),(23,'Branding & kemasan produk',NULL,NULL,NULL,NULL,1),(24,'Arisan modal usaha',NULL,NULL,NULL,NULL,1),(25,'Simpan pinjam kelompok',NULL,NULL,NULL,NULL,1),(26,'Dana darurat keluarga',NULL,NULL,NULL,NULL,1),(27,'Lainnya',NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_jenjang_pendidikan` */

DROP TABLE IF EXISTS `ref_jenjang_pendidikan`;

CREATE TABLE `ref_jenjang_pendidikan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_jenjang_pendidikan` */

insert  into `ref_jenjang_pendidikan`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Tidak Tamat SD',NULL,NULL,NULL,NULL,1),(2,'SD/MI',NULL,NULL,NULL,NULL,1),(3,'SMP/Sederajat',NULL,NULL,NULL,NULL,1),(4,'SMU/SMK/Sederajat',NULL,NULL,NULL,NULL,1),(5,'Diploma',NULL,NULL,NULL,NULL,1),(6,'S1',NULL,NULL,NULL,NULL,1),(7,'S2',NULL,NULL,NULL,NULL,1),(8,'S3',NULL,NULL,NULL,NULL,1),(9,'Belum Sekolah',NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_kebutuhan_khusus` */

DROP TABLE IF EXISTS `ref_kebutuhan_khusus`;

CREATE TABLE `ref_kebutuhan_khusus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_kebutuhan_khusus` */

insert  into `ref_kebutuhan_khusus`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'A - Tuna Netra','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(2,'C - Tuna Grahita Ringan','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(3,'C1 - Tuna Grahita Sedang','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(5,'H - Hiperaktif','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(6,'K - Kesulitan Belajar','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(7,'O - Indigo','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(8,'P - Down Syndrome','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(9,'Q - Autis','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(10,'B - Tuna Rungu','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(11,'D - Tuna Daksa Ringan','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(12,'D1 - Tuna Daksa Sedang','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(13,'F - Tuna Wicara','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(14,'I - Cerdas Istimewa','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(15,'J - Bakat Istimewa','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(16,'N - Narkoba','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(17,'Lainnya','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(18,'Tidak Ada','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1);

/*Table structure for table `ref_kegiatan_penduduk` */

DROP TABLE IF EXISTS `ref_kegiatan_penduduk`;

CREATE TABLE `ref_kegiatan_penduduk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_kegiatan_penduduk` */

insert  into `ref_kegiatan_penduduk`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Penghayatan dan Pengamalan Pancasila',NULL,NULL,NULL,NULL,1),(2,'Kerjabakti',NULL,NULL,NULL,NULL,1),(3,'Rukun Kematian',NULL,NULL,NULL,NULL,1),(4,'Kegiatan Keagamaan',NULL,NULL,NULL,NULL,1),(5,'Jimpitan',NULL,NULL,NULL,NULL,1),(6,'Arisan',NULL,NULL,NULL,NULL,1),(7,'Lain Lain',NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_pekerjaan` */

DROP TABLE IF EXISTS `ref_pekerjaan`;

CREATE TABLE `ref_pekerjaan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_pekerjaan` */

insert  into `ref_pekerjaan`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Tidak Bekerja','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(2,'Mengurus Rumah Tangga','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(3,'Pelajar / Mahasiswa','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(4,'Pensiunan','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(5,'Pegawai Negeri Sipil','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(6,'Tentara Nasional Indonesia','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(7,'Kepolisian RI','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(8,'nama','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,0),(9,'Petani','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(10,'Peternak','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(11,'Nelayan / Perikanan','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(12,'Industri','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(13,'Konstruksi','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(14,'Transportasi','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(15,'Karyawan Swasta','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(16,'Karyawan BUMN','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(17,'Karyawan BUMD','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(18,'Karyawan Honorer','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(19,'Buruh Harian Lepas','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(20,'Buruh Tani / Perkebunan','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(21,'Buruh Nelayan / Perikanan','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(22,'Buruh Peternakan','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(23,'Pembantu Rumah Tangga','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(24,'Tukang Cukur','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(25,'Tukang Listrik','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(26,'Tukang Batu','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(27,'Tukang Kayu','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(28,'Tukang Sol Sepatu','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(29,'Tukang Las / Pandai Besi','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(30,'Tukang Jahit','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(31,'Penata Rambut','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(32,'Penata Rias','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(33,'Penata Busana','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(34,'Mekanik','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(35,'Tukang Gigi','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(36,'Seniman','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(37,'Tabib','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(38,'Paraji','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(39,'Perancang Busana','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(40,'Penterjemah','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(41,'Imam Masjid','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(42,'Pendeta','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(43,'Pastur','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(44,'Wartawan','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(45,'Ustadz / Mubaligh','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(46,'Juru Masak','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(47,'Promotor Acara','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(48,'Anggota DPR-RI','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(49,'Anggota DPD','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(50,'Anggota BPK','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(51,'Presiden','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(52,'Wakil Presiden','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(53,'Anggota Mahkamah Konstitusi','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(54,'Anggota Kabinet / Kementerian','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(55,'Duta Besar','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(56,'Gubernur','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(57,'Wakil Gubernur','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(58,'Bupati','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(59,'Wakil Bupati','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(60,'Walikota','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(61,'Wakil Walikota','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(62,'Anggota DPRD Propinsi','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(63,'Anggota DPRD Kabupaten / Kota','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(64,'Dosen','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(65,'Guru','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(66,'Pilot','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(67,'Pengacara','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(68,'Notaris','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(69,'Arsitek','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(70,'Akuntan','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(71,'Konsultan','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(72,'Dokter','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(73,'Bidan','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(74,'Perawat','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(75,'Apoteker','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(76,'Psikiater / Psikolog','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(77,'Penyiar Televisi','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(78,'Penyiar Radio','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(79,'Pelaut','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(80,'Peneliti','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(81,'Sopir','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(82,'Pialang','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(83,'Paranormal','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(84,'Pedagang','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(85,'Perangkat Desa','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(86,'Kepala Desa','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(87,'Biarawati','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(88,'Wiraswasta','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(89,'Anggota Lembaga Tinggi','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(90,'Artis','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(91,'Atlit','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(92,'Cheff','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(93,'Manajer','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(94,'Tenaga Tata Usaha','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(95,'Operator','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(96,'\"Pekerja Pengolahan','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,0),(97,'Teknisi','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(98,'Asisten Ahli','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(99,'Lainnya','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1),(100,'Sudah Meninggal','0000-00-00 00:00:00','0000-00-00 00:00:00',0,0,1);

/*Table structure for table `ref_peran_keluarga` */

DROP TABLE IF EXISTS `ref_peran_keluarga`;

CREATE TABLE `ref_peran_keluarga` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_peran_keluarga` */

insert  into `ref_peran_keluarga`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Kepala Rumah Tangga',NULL,NULL,NULL,NULL,1),(2,'Anggota Keluarga',NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_status_keluarga` */

DROP TABLE IF EXISTS `ref_status_keluarga`;

CREATE TABLE `ref_status_keluarga` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_status_keluarga` */

insert  into `ref_status_keluarga`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Istri',NULL,NULL,NULL,NULL,1),(2,'Suami',NULL,NULL,NULL,NULL,1),(3,'Anak',NULL,NULL,NULL,NULL,1),(4,'Cucu',NULL,NULL,NULL,NULL,1),(5,'Mertua',NULL,NULL,NULL,NULL,1),(6,'Menantu',NULL,NULL,NULL,NULL,1),(7,'Keponakan',NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_status_perkawinan` */

DROP TABLE IF EXISTS `ref_status_perkawinan`;

CREATE TABLE `ref_status_perkawinan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_status_perkawinan` */

insert  into `ref_status_perkawinan`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Menikah',NULL,NULL,NULL,NULL,1),(2,'Lajang',NULL,NULL,NULL,NULL,1),(3,'Janda',NULL,NULL,NULL,NULL,1),(4,'Duda',NULL,NULL,NULL,NULL,1),(5,'Belum Menikah',NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_sumber_air` */

DROP TABLE IF EXISTS `ref_sumber_air`;

CREATE TABLE `ref_sumber_air` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_sumber_air` */

insert  into `ref_sumber_air`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'PDAM',NULL,NULL,NULL,NULL,1),(2,'Sumur',NULL,NULL,NULL,NULL,1),(3,'Sungai',NULL,NULL,NULL,NULL,1),(4,'Lainnya',NULL,NULL,NULL,NULL,1);

/*Table structure for table `setting_desa` */

DROP TABLE IF EXISTS `setting_desa`;

CREATE TABLE `setting_desa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `value` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contacts_created_by_index` (`created_by`),
  KEY `contacts_updated_by_index` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `setting_desa` */

insert  into `setting_desa`(`id`,`key`,`title`,`value`,`created_by`,`updated_by`,`active`,`created_at`,`updated_at`) values (10,'kode_desa','Kode Desa','12.02.04.2002',NULL,NULL,1,NULL,NULL),(11,'nama_desa','Desa','Hutauruk',NULL,NULL,1,NULL,NULL),(12,'kecamatan','Kec.','Sipoholon',NULL,NULL,1,NULL,NULL),(13,'kabupaten','Kab.','Tapanuli Utara',NULL,NULL,1,NULL,NULL),(14,'provinsi','Prov.','Sumatera Utara',NULL,NULL,1,NULL,NULL),(15,'total_penduduk','Jumlah Penduduk','1060 KK',NULL,NULL,1,NULL,NULL),(16,'jumlah_kk_laki_laki','Kepala Keluarga Laki-Laki','777 KK',NULL,NULL,1,NULL,NULL),(17,'jumlah_kk_perempuan','Kepala Keluarga Perempuan','283 KK',NULL,NULL,1,NULL,NULL),(18,'total_jiwa','Jumlah Jiwa','3450 Jiwa',NULL,NULL,1,NULL,NULL),(19,'jumlah_jiwa_laki_laki','Laki-Laki','1698 Jiwa',NULL,NULL,1,NULL,NULL),(20,'jumlah_jiwa_perempuan','Perempuan','1752 Jiwa',NULL,NULL,1,NULL,NULL),(21,'jumlah_kk_dusun_1','DUSUN I SAROHA','468',NULL,NULL,1,NULL,NULL),(22,'jumlah_kk_dusun_2','DUSUN II SATAHI','336',NULL,NULL,1,NULL,NULL),(23,'jumlah_kk_dusun_3','DUSUN III SAURDOT','256',NULL,NULL,1,NULL,NULL);

/*Table structure for table `tp_pkk_anggota_keluarga` */

DROP TABLE IF EXISTS `tp_pkk_anggota_keluarga`;

CREATE TABLE `tp_pkk_anggota_keluarga` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `no_kk` varchar(25) NOT NULL,
  `nik` varchar(50) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `no_kk` (`no_kk`),
  KEY `nik` (`nik`),
  CONSTRAINT `tp_pkk_anggota_keluarga_ibfk_4` FOREIGN KEY (`no_kk`) REFERENCES `tp_pkk_keluarga` (`no_kk`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tp_pkk_anggota_keluarga_ibfk_5` FOREIGN KEY (`nik`) REFERENCES `tp_pkk_warga` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tp_pkk_anggota_keluarga` */

/*Table structure for table `tp_pkk_dasawisma_keluarga` */

DROP TABLE IF EXISTS `tp_pkk_dasawisma_keluarga`;

CREATE TABLE `tp_pkk_dasawisma_keluarga` (
  `no_kk` varchar(50) NOT NULL,
  `jumlah_kk` int(11) DEFAULT NULL,
  `jumlah_balita` int(11) NOT NULL,
  `jumlah_pus` int(11) NOT NULL,
  `jumlah_wus` int(11) NOT NULL,
  `jumlah_buta` int(11) NOT NULL,
  `jumlah_ibu_hamil` int(11) NOT NULL,
  `jumlah_ibu_menyusui` int(11) NOT NULL,
  `jumlah_lansia` int(11) NOT NULL,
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
  PRIMARY KEY (`no_kk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tp_pkk_dasawisma_keluarga` */

/*Table structure for table `tp_pkk_kegiatan_penduduk` */

DROP TABLE IF EXISTS `tp_pkk_kegiatan_penduduk`;

CREATE TABLE `tp_pkk_kegiatan_penduduk` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `id_penduduk` varchar(50) DEFAULT NULL,
  `id_kegiatan_penduduk` int(11) DEFAULT NULL,
  `status_aktivitas` enum('Ya','Tidak') DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tp_pkk_kegiatan_penduduk` */

/*Table structure for table `tp_pkk_kelompok_dasawisma` */

DROP TABLE IF EXISTS `tp_pkk_kelompok_dasawisma`;

CREATE TABLE `tp_pkk_kelompok_dasawisma` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `kader` varchar(50) NOT NULL,
  `id_dusun` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `id_penduduk` (`kader`),
  KEY `id_status_keluarga` (`nama`),
  KEY `id_dusun` (`id_dusun`),
  CONSTRAINT `tp_pkk_kelompok_dasawisma_ibfk_1` FOREIGN KEY (`kader`) REFERENCES `tp_pkk_warga` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tp_pkk_kelompok_dasawisma_ibfk_2` FOREIGN KEY (`id_dusun`) REFERENCES `ref_dusun` (`id`) ON DELETE SET NULL ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tp_pkk_kelompok_dasawisma` */

/*Table structure for table `tp_pkk_keluarga` */

DROP TABLE IF EXISTS `tp_pkk_keluarga`;

CREATE TABLE `tp_pkk_keluarga` (
  `no_kk` varchar(25) NOT NULL,
  `id_kepala_keluarga` varchar(50) NOT NULL,
  `id_kelompok_dasawisma` bigint(20) NOT NULL,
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
  PRIMARY KEY (`no_kk`),
  KEY `id_kepala_keluarga` (`id_kepala_keluarga`),
  KEY `id_kelompok_dasawisma` (`id_kelompok_dasawisma`),
  CONSTRAINT `tp_pkk_keluarga_ibfk_1` FOREIGN KEY (`id_kepala_keluarga`) REFERENCES `tp_pkk_warga` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tp_pkk_keluarga_ibfk_3` FOREIGN KEY (`id_kelompok_dasawisma`) REFERENCES `tp_pkk_kelompok_dasawisma` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tp_pkk_keluarga` */

/*Table structure for table `tp_pkk_warga` */

DROP TABLE IF EXISTS `tp_pkk_warga`;

CREATE TABLE `tp_pkk_warga` (
  `nik` varchar(50) NOT NULL,
  `no_registrasi` varchar(50) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `id_jabatan_tp_pkk` int(11) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tempat_lahir` varchar(255) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `id_status_perkawinan` int(11) NOT NULL,
  `id_peran_keluarga` int(11) NOT NULL,
  `id_status_keluarga` int(11) NOT NULL,
  `id_agama` int(11) NOT NULL,
  `alamat` varchar(1000) NOT NULL,
  `id_jenjang_pendidikan` int(11) NOT NULL,
  `id_pekerjaan` int(11) NOT NULL,
  `status_akseptor` enum('Ya','Tidak') NOT NULL,
  `id_jenis_akseptor` int(11) DEFAULT NULL,
  `status_posyandu` enum('Ya','Tidak') NOT NULL,
  `frekuensi_posyandu` int(11) DEFAULT NULL,
  `satuan_frekuensi_volume` varchar(255) DEFAULT NULL,
  `status_pbkb` enum('Ya','Tidak') NOT NULL,
  `status_tabungan` enum('Ya','Tidak') NOT NULL,
  `status_kelompok_belajar` enum('Ya','Tidak') NOT NULL,
  `id_jenis_kelompok_belajar` int(11) DEFAULT NULL,
  `status_paud` enum('Ya','Tidak') NOT NULL,
  `status_kegiatan_koperasi` enum('Ya','Tidak') NOT NULL,
  `id_jenis_koperasi` int(11) DEFAULT NULL,
  `status_kebutuhan_khusus` enum('Ya','Tidak') NOT NULL,
  `id_kebutuhan_khusus` int(11) DEFAULT NULL,
  `tanggal_pengisian` date DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tp_pkk_warga` */

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
