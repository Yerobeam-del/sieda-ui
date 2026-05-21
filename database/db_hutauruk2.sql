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

/*Table structure for table `front_contacs` */

DROP TABLE IF EXISTS `front_contacs`;

CREATE TABLE `front_contacs` (
  `id` bigint(20) unsigned zerofill NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `value` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `front_contacs` */

/*Table structure for table `front_news` */

DROP TABLE IF EXISTS `front_news`;

CREATE TABLE `front_news` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `title` varchar(500) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  `news_category_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `front_news` */

insert  into `front_news`(`id`,`title`,`description`,`image`,`news_category_id`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (3,'Desa Hutauruk Tarutung Fokus Benahi Infrastruktur Pertanian','<p><strong>TAPANULI UTARA - Desa Hutauruk, Kecamatan Tarutung, Tapanuli Utara sedang memfokuskan pengunaan dana desa untuk pembenahan infrastruktur pertanian.&nbsp;</strong></p>\r\n\r\n<p>Kepala Desa Hutauruk mengatakan, dalam beberapa tahun terakhir sejak tahun 2016 lalu, pihaknya sedang membangun infrastruktur menuju lokasi lahan pertanian di kawasan Aek Siarga Manuk di desa tersebut.&nbsp;</p>\r\n\r\n<p>Saat ini, sambungnya, pihaknya sedang membuat dek atau tanggul pembatas lahan pertanian dengan aek (sungai-red) Siarga Manuk.&nbsp;</p>\r\n\r\n<p>&quot;Selama ini, tanggul alami pembatas lahan pertanian dengan sungai sering jebol ketika debit air naik pada saat musim hujan.Ketika jebol, tanaman di lahan seluas puluhan hektare pun terancam gagal panen. Makanya kita membuat dek tanggul aek siarga manuk ini,&quot; kata Sihar.</p>\r\n\r\n<p>Ia menjelaskan, jika tanggul pembatas sungai dan lahan pertanian sudah selesai, proyek itu selanjutnya ditarget menjadi jalan usaha tani dengan panjang sekitar 600 meter lebih. Nantinya, akan dibuat dek di sisi sebelah lahan pertanian dan selanjutnya merabat beton jalan tanah yang diapit dek.</p>\r\n\r\n<p>&quot;Masyarakat pemilik lahan kita harapkan membantu dengan memberikan sedikit lahannya untuk jalan. Karena dengan jalan usaha tani nantinya, akan memudahkan warga menuju lokasi pertanian dan juga mengangkut hasil pertaniannya,&quot; ucapnya.</p>\r\n\r\n<p>Sihar juga mengatakan, jika infrastruktur pertanian di Siarga Manuk sedang dibenahi melalui dana desa, maka pihaknya mengharapkan Pemkab Taput membantu pembuatan saluran irigasi untuk mengairi lahan pertanian di kawasan parbinongan yang ada di desa tersebut.&nbsp;</p>\r\n\r\n<p>&quot;Sebelumnya, pengairan lahan pertanian parbinongan dengan luas sekitar dua puluhan hektare itu bersumber dari sungai Sigeaon. Namun saat ini kondisi dasar sungai sudah lebih rendah dari permukaan lahan pertanian,&quot; terangnya.</p>\r\n\r\n<p>Dijelaskannya, dengan hanya mengharapkan air hujan, membuat lahan parbinongan tidak lagi maksimal dalam memprodukai hasil pertanian.</p>\r\n\r\n<p>&quot;Karena itu, pada saat Musrenbang di Tarurung, kita mengusulkan agar Pemkab membangun jaringan irigasi ke persawahan parbinongan dari sumber air Partobuan. Harapan kita, usulan itu dapat terealisasi tahun depan,&quot; katanya.&nbsp;</p>','1751426385.jpg',1,'2025-05-13 20:45:16','2025-07-02 03:19:45',NULL,NULL,1),(6,'Program Sadar Administrasi Kependudukan Dengan Desa Hutauruk','<p>SIPOHOLON, 24 JUNI 2025</p>\r\n\r\n<p>Dnas Kepedudukan dan pencatatn sipil (Disdukcapil) kabupaten Tapauli Utara kembali melaksanakan program Sadar Administrasi Kepedudukan (Adminduk) di Desa Hutauruk, Kecamatan Sipoholon pada tanggal 24 Juni 2025. kegiata ini dilaksanakan bekerjasama dengan Pemerintah Desa Hutauruk dan PKK setempat.</p>\r\n\r\n<p>Program ini bertujuan untuk meningkatkan kesadaran masyarakat akan pentingnya memiliki dokumen kependudukan yang lengkap dan akurat seperti Kartu Identitas Kependudukan (KIA), Akta Kelahiran, da Kartu Keluarga, serta melakukan perekaman. dalam kegiata ini, Disdukcapil juga menyerahkan dokumen kependudukan secara simbolis kepada masyarakat, termasuk kepada pelajar dan orang tua.</p>\r\n\r\n<p>Perwakilan Disdukcapil juga mengajak seluruh masyarakat untuk terus memperbaharui data kepedudukan agar pelayanan publik dapat berjalan lebih baik dan tepat sasaran. pelayanan ini diberikan secara gratis, sebagai bagian dari upaya pemerintah mewujudkan tertib administrasi kependudukan di seluruh wilayah kabupaten Tapanuli Utara.</p>\r\n\r\n<p>kegiatan ini disambut antusias oleh warga yang hadir. tampak pula kader PKK desa turut serta dalam mendampingi proses pelayanan, meunjukkan kolaborasi yang baik antara pemerintah daerah dan desa dalam mendukung program nasional ini.</p>','1751427756.jpg',1,'2025-07-02 03:29:10','2025-07-02 03:42:36',NULL,NULL,1),(7,'Pemdes Hutauruk Salurkan BLT DANA DESA Tahap I Tahun 2024,Terhadap 45 Warga KPM','<p>Pemerintah Desa Hutauruk,Kec Tarutung,Kab Tapanuli Utara,Provinsi Sumatera Utara realisasikan pemberian program Bantuan Langsung Tunai (BLT) Dana Desa tahun 2024 tahap I terhadap 45 warga (KPM) oleh Kepala desa Indra Hutauruk didampingi beberapa petugas perangkat desa disaksikan Bhabinkamtibmas Bripka Wesly MS Rajagukguk dan Babinsa Sertu R.D Hutagalung.Kamis;14 juni 2024 bertempat Dikantor desa Hutauruk.</p>\r\n\r\n<p>&ldquo;Pada kesempatannya Kepala Desa Hutauruk,Indra Hutauruk menerangkan pemberian program BLT Dana Desa tahun 2024 ini diserahkan untuk 45 KK KPM yang berada dari tiga dusun di wilayah Desa Hutauruk.</p>\r\n\r\n<p>Kini pemberian program BLT ini bertujuan untuk membantu keluarga penerima manfaat (KPM) yang terdampak ekonomi.</p>\r\n\r\n<p>Dan setiap KPM akan menerima bantuan sebesar Rp 300 ribu perbulan,selama 12 bulan.</p>\r\n\r\n<p>&ldquo;Penyaluran BLT ini dilaksanakan sesuai hasil musdes dan setelah melihat kondisi perekonomian dan sosial masyarakat desa yang membutuhkan.</p>\r\n\r\n<p>Kami pemdes sangat berharap bantuan ini dapat digunakan dengan bijak oleh keluarga penerima manfaat untuk kebutuhan sehari-hari.</p>\r\n\r\n<p>Lalu BLT Dana Desa tahun 2024 ini dapat membantu masyarakat desa Hutauruk untuk memenuhi kebutuhan sehari-hari dan meningkatkan taraf hidup mereka.</p>\r\n\r\n<p>Pemerintah Desa Hutauruk juga berkomitmen untuk terus melakukan program-program yang bermanfaat bagi masyarakat setempat.</p>\r\n\r\n<p>&ldquo;Pelaksanaan program pemberian BLT Dana Desa tahun 2024 tahap I desa Hutauruk turut mendapatkan apresiasi dari beberapa masyarakat setempat dengan mengungkapkan rasa terima kasihnya kepada Kepala desa dan perangkat desa hutauruk.</p>\r\n\r\n<p>Masyarakat desa juga mengutarakan bahwa sejak kepemimpinan Kepala desa Indra Hutauruk,pelayanan pemerintah Desa Hutauruk terhadap masyarakat selalu lancar dan baik dengan penuh perhatian.</p>\r\n\r\n<p>&ldquo;Maka untuk itu kami warga desa sangat berterima kasih kepada pemerintah desa yang telah memberikan bantuan ini.</p>\r\n\r\n<p>Bantuan BLT yang kami terima ini akan dimanfaatkan dengan baik,bagi keluarga kami,&rdquo;ungkap warga. (Amir Hutabarat)</p>','1751427052.jpg',1,'2025-07-02 03:30:52','2025-07-02 03:30:52',NULL,NULL,1);

/*Table structure for table `front_news_categories` */

DROP TABLE IF EXISTS `front_news_categories`;

CREATE TABLE `front_news_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `front_news_categories` */

insert  into `front_news_categories`(`id`,`name`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Berita Desa','2025-05-14 03:47:12','2025-05-14 03:47:14',1,1,1),(2,'Kegiatan PKK','2025-05-14 06:47:41','2025-05-14 06:47:43',1,1,1);

/*Table structure for table `front_organizations` */

DROP TABLE IF EXISTS `front_organizations`;

CREATE TABLE `front_organizations` (
  `id` bigint(20) unsigned zerofill NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `front_organizations` */

/*Table structure for table `front_potential_categories` */

DROP TABLE IF EXISTS `front_potential_categories`;

CREATE TABLE `front_potential_categories` (
  `id` bigint(20) unsigned zerofill NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `front_potential_categories` */

/*Table structure for table `front_potentials` */

DROP TABLE IF EXISTS `front_potentials`;

CREATE TABLE `front_potentials` (
  `id` bigint(20) unsigned zerofill NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `potential_category_id` bigint(20) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `front_potentials` */

/*Table structure for table `front_profiles` */

DROP TABLE IF EXISTS `front_profiles`;

CREATE TABLE `front_profiles` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `title` varchar(500) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(500) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `front_profiles` */

insert  into `front_profiles`(`id`,`title`,`description`,`image`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Tentang Kami','<p style=\"text-align:justify\"><span style=\"font-size:16px\"><span style=\"font-family:Arial,Helvetica,sans-serif\"><strong>Hutauruk</strong>&nbsp;adalah salah satu&nbsp;<a href=\"https://id.wikipedia.org/wiki/Desa\" title=\"Desa\">desa</a>&nbsp;yang berada di wilayah Kecamatan&nbsp;<a href=\"https://id.wikipedia.org/wiki/Tarutung,_Tapanuli_Utara\" title=\"Tarutung, Tapanuli Utara\">Tarutung</a>, Kabupaten&nbsp;<a href=\"https://id.wikipedia.org/wiki/Kabupaten_Tapanuli_Utara\" title=\"Kabupaten Tapanuli Utara\">Tapanuli Utara</a>, Provinsi&nbsp;<a href=\"https://id.wikipedia.org/wiki/Sumatera_Utara\" title=\"Sumatera Utara\">Sumatera Utara</a>,&nbsp;<a href=\"https://id.wikipedia.org/wiki/Indonesia\" title=\"Indonesia\">Indonesia</a>.</span></span></p>','1751429172.jpeg','2025-05-14 00:53:25','2025-07-02 04:13:00',NULL,NULL,1),(2,'Letak Geografis','<p>Desa Hutauruk terletak strategis di dataran tinggi Kabupaten Tapanuli Utara dengan iklim yang sejuk dan tanah yang subur mendukung sektor pertanian sebagai tulang punggung ekonomi desa.</p>','1751429234.jpg','2025-05-14 01:00:00','2025-07-02 04:07:14',NULL,NULL,1);

/*Table structure for table `front_sliders` */

DROP TABLE IF EXISTS `front_sliders`;

CREATE TABLE `front_sliders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `image` varchar(500) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `front_sliders` */

/*Table structure for table `front_structural_officials` */

DROP TABLE IF EXISTS `front_structural_officials`;

CREATE TABLE `front_structural_officials` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `positions` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `sequence` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `front_structural_officials` */

insert  into `front_structural_officials`(`id`,`full_name`,`positions`,`image`,`sequence`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Prisko Hutauruk','Kepala Desa','https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQXSjkWNYkyTK94NswJwN5f4kUJ7eQMn2GJ7w&s',1,'2025-05-25 15:47:00',NULL,1,1,1),(2,'Elsa Y. S. Simamora','Sekretaris Desa','1748188059.jpg',2,'2025-05-25 15:47:39',NULL,1,1,1),(4,'Heni S. Situmeang','Kaur Keuangan','1748190124.jpg',3,'2025-05-25 16:22:04',NULL,1,1,1),(5,'Cinta M. Siahaan','Kaur Umum & Perencanaan','1748190147.jpg',4,'2025-05-25 16:22:27',NULL,1,1,1),(6,'Mei F. Nainggolan','Kasi Kesejahteraan & Pelayanan','1748190178.jpg',5,'2025-05-25 16:22:58',NULL,1,1,1),(7,'Sihol P. Nababan','Kasi Pemerintahan','1748190178.jpg',6,'2025-07-02 09:58:38','2025-07-02 09:58:44',1,1,1);

/*Table structure for table `ref_bulan` */

DROP TABLE IF EXISTS `ref_bulan`;

CREATE TABLE `ref_bulan` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `ref_bulan` */

insert  into `ref_bulan`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'JANUARI',NULL,NULL,NULL,NULL,1),(2,'PEBRUARI',NULL,NULL,NULL,NULL,1),(3,'MARET',NULL,NULL,NULL,NULL,1),(4,'APRIL',NULL,NULL,NULL,NULL,1),(5,'MEI',NULL,NULL,NULL,NULL,1),(6,'JUNI',NULL,NULL,NULL,NULL,1),(7,'JULI',NULL,NULL,NULL,NULL,1),(8,'AGUSTUS',NULL,NULL,NULL,NULL,1),(9,'SEPTEMBER',NULL,NULL,NULL,NULL,1),(10,'OKTOBER',NULL,NULL,NULL,NULL,1),(11,'NOVEMBER',NULL,NULL,NULL,NULL,1),(12,'DESEMBER',NULL,NULL,NULL,NULL,1);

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
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `ref_dusun` */

insert  into `ref_dusun`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'DUSUN I SAROHA',NULL,NULL,NULL,NULL,1),(2,'DUSUN II SATAHI',NULL,NULL,NULL,NULL,1),(3,'DUSUN III SAURDOT',NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_kegiatan_pkk` */

DROP TABLE IF EXISTS `ref_kegiatan_pkk`;

CREATE TABLE `ref_kegiatan_pkk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `jenis_kegiatan` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `ref_kegiatan_pkk` */

insert  into `ref_kegiatan_pkk`(`id`,`nama`,`jenis_kegiatan`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'PENGHAYATAN DAN PENGAMALAN PANCASILA ',1,'2025-06-28 01:04:48','2025-06-28 01:04:50',1,1,1),(2,'GOTONG ROYONG',1,'2025-06-28 01:05:14','2025-06-28 01:05:16',1,1,1),(3,'PENDIDIKAN KETERAMPILAN',1,'2025-06-28 01:05:32','2025-06-28 01:05:35',1,1,1),(4,'PENGEMBANGAN KEHIDUPAN BERKOPERASI',1,'2025-06-28 01:07:56','2025-06-28 01:07:58',1,1,1),(5,'PEMANFAATAN PEKARANGAN/HATINYA PKK',2,'2025-06-28 01:07:56','2025-06-28 01:07:58',1,1,1),(6,'INDUSTRI RUMAH TANGGA',2,'2025-06-28 01:07:56','2025-06-28 01:07:58',1,1,1),(9,'KERJA BAKTI',2,'2025-06-28 02:48:05','2025-06-28 02:48:07',1,1,1);

/*Table structure for table `ref_kegiatan_pkk_detail` */

DROP TABLE IF EXISTS `ref_kegiatan_pkk_detail`;

CREATE TABLE `ref_kegiatan_pkk_detail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `id_kegiatan_pkk` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `id_kegiatan_pkk` (`id_kegiatan_pkk`),
  CONSTRAINT `ref_kegiatan_pkk_detail_ibfk_1` FOREIGN KEY (`id_kegiatan_pkk`) REFERENCES `ref_kegiatan_pkk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `ref_kegiatan_pkk_detail` */

insert  into `ref_kegiatan_pkk_detail`(`id`,`nama`,`id_kegiatan_pkk`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'PKBN',1,NULL,NULL,NULL,NULL,1),(2,'PKDRT',1,NULL,NULL,NULL,NULL,1),(3,'POLA ASUH',1,NULL,NULL,NULL,NULL,1),(4,'LANSIA',1,NULL,NULL,NULL,NULL,1),(5,'LAIN - LAIN',1,NULL,NULL,NULL,NULL,1),(9,'KERJA BHAKTI',2,NULL,NULL,NULL,NULL,1),(10,'RUKUN KEMATIAN',2,NULL,NULL,NULL,NULL,1),(11,'KEAGAMAAN',2,NULL,NULL,NULL,NULL,1),(12,'JIMPITAN',2,NULL,NULL,NULL,NULL,1),(13,'ARISAN',2,NULL,NULL,NULL,NULL,1),(14,'LAIN-LAIN',2,NULL,NULL,NULL,NULL,1),(15,'TAMAN BACAAN/ PERPUSTAKAAN',3,NULL,NULL,NULL,NULL,1),(16,'KELOMPOK PEMBACA',3,NULL,NULL,NULL,NULL,1),(17,'RUMAH DILAN',3,NULL,NULL,NULL,NULL,1),(18,'KAMPUNG MANDIRI',3,NULL,NULL,NULL,NULL,1),(19,'LAIN-LAIN',3,NULL,NULL,NULL,NULL,1),(20,'UP2K PKK - PEMULA',4,NULL,NULL,NULL,NULL,1),(21,'UP2K PKK - MADYA',4,NULL,NULL,NULL,NULL,1),(22,'UP2K PKK - UTAMA',4,NULL,NULL,NULL,NULL,1),(23,'UP2K PKK - MANDIRI',4,NULL,NULL,NULL,NULL,1),(24,'USAHA MIKRO',4,NULL,NULL,NULL,NULL,1),(26,'TOKO PKK',4,NULL,NULL,NULL,NULL,1),(27,'PRA KOPERASI/ KOPERASI BELUM BERBADAN HUKUM',4,NULL,NULL,NULL,NULL,1),(28,'KOPERASI BERBADAN HUKUM',4,NULL,NULL,NULL,NULL,1),(29,'LAIN-LAIN',4,NULL,NULL,NULL,NULL,1),(30,'PETERNAKAN',5,NULL,NULL,NULL,NULL,1),(32,'PERIKANAN',5,NULL,NULL,NULL,NULL,1),(33,'WARUNG HIDUP',5,NULL,NULL,NULL,NULL,1),(34,'LUMBUNG HIDUP',5,NULL,NULL,NULL,NULL,1),(35,'TOGA',5,NULL,NULL,NULL,NULL,1),(36,'TANAMAN KERAS',5,NULL,NULL,NULL,NULL,1),(37,'LAIN-LAIN',5,NULL,NULL,NULL,NULL,1),(38,'INDUSTRI RUMAH TANGGA - PANGAN',6,NULL,NULL,NULL,NULL,1),(40,'INDUSTRI RUMAH TANGGA - SANDANG',6,NULL,NULL,NULL,NULL,1),(41,'INDUSTRI RUMAH TANGGA - JASA',6,NULL,NULL,NULL,NULL,1),(42,'LAIN - LAIN',6,NULL,NULL,NULL,NULL,1);

/*Table structure for table `ref_status_aktivitas` */

DROP TABLE IF EXISTS `ref_status_aktivitas`;

CREATE TABLE `ref_status_aktivitas` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `ref_status_aktivitas` */

insert  into `ref_status_aktivitas`(`id`,`nama`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (0,'Tidak',NULL,NULL,NULL,NULL,1),(1,'Ya',NULL,NULL,NULL,NULL,1);

/*Table structure for table `tp_pkk_catatan_kelahiran` */

DROP TABLE IF EXISTS `tp_pkk_catatan_kelahiran`;

CREATE TABLE `tp_pkk_catatan_kelahiran` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `id_bulan` int(11) NOT NULL,
  `config_year` int(11) NOT NULL,
  `id_kelompok_dasawisma` bigint(11) NOT NULL,
  `id_ibu` varchar(50) NOT NULL,
  `id_suami` varchar(50) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `nama_bayi` varchar(255) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `status_akte_kelahiran` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tp_pkk_catatan_kelahiran` */

/*Table structure for table `tp_pkk_catatan_keluarga` */

DROP TABLE IF EXISTS `tp_pkk_catatan_keluarga`;

CREATE TABLE `tp_pkk_catatan_keluarga` (
  `no_kk` varchar(50) NOT NULL,
  `jumlah_kk` int(11) DEFAULT NULL,
  `jumlah_balita` int(11) NOT NULL,
  `jumlah_balita_laki_laki` int(11) NOT NULL,
  `jumlah_balita_perempuan` int(11) NOT NULL,
  `jumlah_pus` int(11) NOT NULL,
  `jumlah_wus` int(11) NOT NULL,
  `jumlah_buta` int(11) NOT NULL,
  `jumlah_ibu_hamil` int(11) NOT NULL,
  `jumlah_ibu_menyusui` int(11) NOT NULL,
  `jumlah_lansia` int(11) NOT NULL,
  `makanan_pokok` int(11) NOT NULL,
  `id_jenis_makanan_pokok` int(11) DEFAULT NULL,
  `status_jamban` int(11) NOT NULL,
  `jumlah_jamban` int(11) DEFAULT NULL,
  `id_sumber_air` int(11) NOT NULL,
  `status_tempat_pembuangan_sampah` int(11) NOT NULL,
  `status_saluran_pembuangan` int(11) NOT NULL,
  `status_sticker_p4k` int(11) NOT NULL,
  `kriteria_rumah` int(11) NOT NULL,
  `status_aktifitas_up2k` int(11) NOT NULL,
  `id_jenis_usaha_up2k` int(11) DEFAULT NULL,
  `status_aktifitas_kukl` int(11) NOT NULL,
  `config_year` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`no_kk`),
  KEY `config_year` (`config_year`),
  CONSTRAINT `tp_pkk_catatan_keluarga_ibfk_1` FOREIGN KEY (`no_kk`) REFERENCES `tp_pkk_keluarga` (`no_kk`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tp_pkk_catatan_keluarga_ibfk_2` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `tp_pkk_catatan_keluarga` */

/*Table structure for table `tp_pkk_catatan_kematian` */

DROP TABLE IF EXISTS `tp_pkk_catatan_kematian`;

CREATE TABLE `tp_pkk_catatan_kematian` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `id_bulan` int(11) NOT NULL,
  `config_year` int(11) NOT NULL,
  `id_kelompok_dasawisma` bigint(11) NOT NULL,
  `status` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tanggal_meninggal` date NOT NULL,
  `sebab_meninggal` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tp_pkk_catatan_kematian` */

/*Table structure for table `tp_pkk_kegiatan_keluarga` */

DROP TABLE IF EXISTS `tp_pkk_kegiatan_keluarga`;

CREATE TABLE `tp_pkk_kegiatan_keluarga` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `id_keluarga` varchar(50) NOT NULL,
  `id_kegiatan_pkk_detail` int(11) NOT NULL,
  `status_aktivitas` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `config_year` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_kegiatan_pkk_detail` (`id_kegiatan_pkk_detail`),
  KEY `config_year` (`config_year`),
  KEY `id_warga` (`id_keluarga`),
  CONSTRAINT `tp_pkk_kegiatan_keluarga_ibfk_1` FOREIGN KEY (`id_keluarga`) REFERENCES `tp_pkk_keluarga` (`no_kk`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tp_pkk_kegiatan_keluarga_ibfk_2` FOREIGN KEY (`id_kegiatan_pkk_detail`) REFERENCES `ref_kegiatan_pkk_detail` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tp_pkk_kegiatan_keluarga_ibfk_3` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `tp_pkk_kegiatan_keluarga` */

/*Table structure for table `tp_pkk_kegiatan_warga` */

DROP TABLE IF EXISTS `tp_pkk_kegiatan_warga`;

CREATE TABLE `tp_pkk_kegiatan_warga` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `id_warga` varchar(50) NOT NULL,
  `id_kegiatan_pkk` int(11) NOT NULL,
  `id_kegiatan_pkk_detail` int(11) DEFAULT NULL,
  `status_aktivitas` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `config_year` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `id_warga` (`id_warga`),
  KEY `config_year` (`config_year`),
  KEY `id_kegiatan_pkk` (`id_kegiatan_pkk`),
  KEY `status_aktivitas` (`status_aktivitas`),
  KEY `tp_pkk_kegiatan_warga_ibfk_2` (`id_kegiatan_pkk_detail`),
  CONSTRAINT `tp_pkk_kegiatan_warga_ibfk_1` FOREIGN KEY (`id_warga`) REFERENCES `tp_pkk_warga` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tp_pkk_kegiatan_warga_ibfk_2` FOREIGN KEY (`id_kegiatan_pkk_detail`) REFERENCES `ref_kegiatan_pkk_detail` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  CONSTRAINT `tp_pkk_kegiatan_warga_ibfk_3` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tp_pkk_kegiatan_warga_ibfk_4` FOREIGN KEY (`id_kegiatan_pkk`) REFERENCES `ref_kegiatan_pkk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tp_pkk_kegiatan_warga_ibfk_5` FOREIGN KEY (`status_aktivitas`) REFERENCES `ref_status_aktivitas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `tp_pkk_kegiatan_warga` */

insert  into `tp_pkk_kegiatan_warga`(`id`,`id_warga`,`id_kegiatan_pkk`,`id_kegiatan_pkk_detail`,`status_aktivitas`,`keterangan`,`config_year`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (13,'1202041110800001',1,1,1,NULL,2025,'2025-06-29 18:09:02','2025-06-29 18:09:02',1,1,1),(14,'1202041110800001',2,9,1,NULL,2025,'2025-06-29 18:09:02','2025-06-29 18:09:02',1,1,1),(15,'1202041110800001',3,NULL,0,NULL,2025,'2025-06-29 18:09:02','2025-06-29 18:09:02',1,1,1),(16,'1202041110800001',4,NULL,0,NULL,2025,'2025-06-29 18:09:02','2025-06-29 18:09:02',1,1,1);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
